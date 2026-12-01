<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlacedMail;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\DeliveryOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\AffiliateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!is_feature_enabled('EcommerceCore', true)) {
            return redirect()->route('home')->with('info', 'E-Commerce cart & ordering is currently running in Catalog Showcase Mode.');
        }

        // Get AI customized content
        $customPage = \App\Models\Page::where('slug', 'checkout')->where('is_active', true)->first();
        $customContent = $customPage ? $customPage->content : null;

        $cart = $this->getOrCreateCart();
        $items = $cart->items()->with(['product', 'variant'])->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = $items->sum(function ($item) {
            return $item->price_at_add * $item->quantity;
        });

        // Get saved addresses for logged in user
        $savedAddresses = collect();
        if (auth()->check()) {
            $savedAddresses = Address::where('user_id', auth()->id())->get();
        }

        $deliveryOptions = DeliveryOption::where('is_active', true)->get();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('checkout', compact(
            'customContent',
            'items',
            'subtotal',
            'savedAddresses',
            'deliveryOptions',
            'paymentMethods'
        ));
    }

    public function store(Request $request)
    {
        if (!is_feature_enabled('EcommerceCore', true)) {
            return redirect()->route('home')->with('info', 'E-Commerce cart & ordering is currently running in Catalog Showcase Mode.');
        }

        $request->validate([
            'address_type' => 'required|in:saved,new',
            'saved_address_id' => 'required_if:address_type,saved|exists:addresses,id',
            'name' => 'nullable|string|max:255|required_if:address_type,new',
            'phone' => 'nullable|string|max:255|required_if:address_type,new',
            'line1' => 'nullable|string|required_if:address_type,new',
            'city' => 'nullable|string|max:255|required_if:address_type,new',
            'state' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:20',
            'delivery_location' => 'required|in:inside,outside',
            'delivery_option_id' => 'nullable|exists:delivery_options,id',
            'delivery_address' => 'nullable|string',
            'coupon_code' => 'nullable|string',
        ]);

        $cart = $this->getOrCreateCart();
        $items = $cart->items()->with(['product', 'variant', 'deliveryOption'])->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
            // Handle address
            $addressId = null;
            if ($request->address_type === 'saved' && $request->saved_address_id) {
                $addressId = $request->saved_address_id;
            } else {
                $address = Address::create([
                    'user_id' => auth()->id(),
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'line1' => $request->line1,
                    'city' => $request->city,
                    'state' => $request->state,
                    'postcode' => $request->postcode,
                    'country' => 'United States',
                ]);
                $addressId = $address->id;
            }

            // Get delivery cost
            // Get delivery cost
            $deliveryOptionId = $request->delivery_option_id;
            $deliveryOption = null;

            if ($deliveryOptionId) {
                $deliveryOption = DeliveryOption::where('id', $deliveryOptionId)
                    ->where('is_active', true)
                    ->first();
            }

            // If no option selected, check if any exist. If not, maybe use default logic or 0 cost.
            if (!$deliveryOption) {
                // Try to get default if exists, else ignore
                $deliveryOption = DeliveryOption::where('is_active', true)->first();
            }

            $defaultInside = 0; // Changed to 0 as fallback if no option exists
            $defaultOutside = 0;

            if ($deliveryOption) {
                $deliveryCost = ($request->delivery_location === 'inside' ? $deliveryOption->inside_price : $deliveryOption->outside_price);
            } else {
                // If absolutely no delivery option exists in DB or selected, assume 0 or rely on defaults
                // Since user said "not required", we can set cost to 0.
                $deliveryCost = 0;
            }

            // Calculate subtotal
            $subtotal = $items->sum(function ($item) {
                return $item->price_at_add * $item->quantity;
            });

            // Apply coupon
            $couponDiscount = 0;
            $couponId = null;
            $coupon = null;
            if ($request->coupon_code) {
                $coupon = Coupon::where('code', $request->coupon_code)->first();
                if ($coupon && $coupon->isValid()) {
                    $couponId = $coupon->id;
                    $couponDiscount = $coupon->calculateDiscount($subtotal + $deliveryCost);
                }
            }

            // Calculate total
            $total = $subtotal + $deliveryCost - $couponDiscount;

            // Create order with pending_payment status and temporary placeholder for payment_method
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'total_price' => $total,
                'shipping_cost' => $deliveryCost,
                'discount_total' => $couponDiscount,
                'payment_method' => 'pending_selection', // Placeholder
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'delivery_address' => $request->delivery_address,
                'shipping_address_id' => $addressId,
                'coupon_id' => $couponId,
                'coupon_discount' => $couponDiscount,
                'delivery_option_id' => $deliveryOption?->id,
                'delivery_cost' => $deliveryCost,
            ]);

            // Check if all items belong to the same seller
            $sellerIds = $items->pluck('product.seller_id')->unique()->filter();
            if ($sellerIds->count() === 1) {
                $order->update(['seller_id' => $sellerIds->first()]);
            }

            // Create order items
            foreach ($items as $item) {
                $lineSubtotal = $item->price_at_add * $item->quantity;
                $lineTotal = $lineSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'selected_format' => $item->selected_format,
                    'name' => $item->product->name . ($item->variant ? ' - ' . $item->variant->name : '') . ($item->selected_format ? ' (' . $item->selected_format . ')' : ''),
                    'sku' => $item->variant?->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->price_at_add,
                    'line_subtotal' => $lineSubtotal,
                    'line_total' => $lineTotal,
                ]);
            }

            // Update coupon usage
            if ($coupon) {
                $coupon->increment('used_count');
            }

            // Process affiliate commission
            $affiliateService = new AffiliateService();
            $affiliateService->processOrderCommission($order);

            // Clear cart
            $cart->items()->delete();

            DB::commit();

            // Redirect to payment selection page
            return redirect()->route('checkout.payment', $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function payment($order_number)
    {
        $order = Order::where('user_id', auth()->id())->where('order_number', $order_number)->firstOrFail();

        if ($order->payment_status !== 'pending' && $order->payment_method !== 'pending_selection') {
            return redirect()->route('order.success', $order->order_number);
        }

        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('payment', compact('order', 'paymentMethods'));
    }

    public function processPayment(Request $request, $order_number)
    {
        $order = Order::where('user_id', auth()->id())->where('order_number', $order_number)->firstOrFail();

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'payment_method' => 'required|exists:payment_methods,name',
            'phone_number' => 'nullable|string|max:255',
            'transaction_number' => 'nullable|string|max:255',
        ]);

        $paymentMethod = PaymentMethod::where('name', $request->payment_method)->first();

        $validator->after(function ($validator) use ($request, $paymentMethod) {
            if ($paymentMethod && $paymentMethod->requires_transaction_details) {
                if (!$request->phone_number) {
                    $validator->errors()->add('phone_number', 'The phone number field is required for this payment method.');
                }
                if (!$request->transaction_number) {
                    $validator->errors()->add('transaction_number', 'The transaction number field is required for this payment method.');
                }
            }
        });

        $validator->validate();

        // Check for Automated Payment
        if ($paymentMethod && $paymentMethod->type === 'automated') {
            if (str_contains(strtolower($paymentMethod->name), 'stripe')) {
                return $this->handleStripePayment($order, $paymentMethod);
            }
            if (str_contains(strtolower($paymentMethod->name), 'paypal')) {
                // For now, simulating PayPal redirect or use similar logic if SDK added
                // Redirecting to success directly for demo unless SDK is ready
                // Ideally: return $this->handlePayPalPayment($order, $paymentMethod);
            }
        }

        DB::beginTransaction();

        try {
            $order->update([
                'payment_method' => $request->payment_method,
                'phone_number' => $request->phone_number,
                'transaction_id' => $request->transaction_number,
                'payment_status' => 'pending', // Or paid if online payment success
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => $request->payment_method,
                'amount' => $order->total_price,
                'status' => 'pending',
                'details' => json_encode([
                    'phone' => $request->phone_number,
                    'transaction_id' => $request->transaction_number
                ]),
            ]);



            DB::commit();

            // Auto-dispatch to delivery company if configured
            try {
                $deliveryOption = $order->deliveryOption;
                if ($deliveryOption && $deliveryOption->auto_send_order && in_array($deliveryOption->auto_send_status, ['on_placement', 'confirmed'])) {
                    $dispatchService = app(\App\Services\DeliveryDispatchService::class);
                    $dispatchService->dispatchOrder($order, $deliveryOption);
                }
            } catch (\Exception $e) {
                \Log::error('Auto dispatch on order payment error: ' . $e->getMessage());
            }

            // Send Email Notification
            /*
            try {
                Mail::to($order->user->email)->send(new OrderPlacedMail($order->load('items', 'user', 'payment', 'shippingAddress')));
            } catch (\Exception $e) {
                \Log::error('Order Confirmation Email Error: ' . $e->getMessage());
            }
            */

            return redirect()->route('order.success', $order->order_number)
                ->with('success', 'Payment confirmed! Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Payment processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle Stripe Payment Process
     *
     * @param Order $order
     * @param PaymentMethod $paymentMethod
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function handleStripePayment(Order $order, PaymentMethod $paymentMethod)
    {
        try {
            $lineItems = $this->prepareStripeLineItems($order);

            $orderNumber = (string) $order->order_number;
            $baseUrl = (string) route('payment.stripe.callback.success');

            $fullSuccessUrl = $baseUrl . '?session_id={CHECKOUT_SESSION_ID}&order_id=' . $orderNumber;
            $cancelUrl = (string) route('payment.stripe.callback.cancel', ['order_id' => $orderNumber]);

            $sessionUrl = $this->createStripeSession($paymentMethod->client_secret, $lineItems, $fullSuccessUrl, $cancelUrl);
            return redirect($sessionUrl);
        } catch (\Exception $e) {
            return back()->with('error', 'Stripe Error: ' . $e->getMessage());
        }
    }

    /**
     * Create Stripe Session
     * 
     * @param string $clientSecret
     * @param array $lineItems
     * @param string $successUrl
     * @param string $cancelUrl
     * @return string
     */
    private function createStripeSession(
        string $clientSecret,
        array $lineItems,
        string $successUrl,
        string $cancelUrl
    ): string {
        if (empty($clientSecret)) {
            throw new \Exception('Stripe API Key (Client Secret) is missing for this payment method.');
        }

        Stripe::setApiKey($clientSecret);

        $sessionOptions = [
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'locale' => 'auto',
        ];

        /** @var Session $session */
        $session = Session::create($sessionOptions);

        return $session->url ?? '';
    }

    /**
     * Initialize Stripe API with the provided secret key
     * 
     * @param string $clientSecret
     * @return void
     */
    private function initializeStripeApi(string $clientSecret): void
    {
        Stripe::setApiKey($clientSecret);
    }





    private function prepareStripeLineItems(Order $order): array
    {
        $lineItems = [];
        
        // If there is a discount, the safest method without a Stripe Coupon Object 
        // is to charge the single grand total as one line item.
        if ($order->discount_total > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Order #' . $order->order_number . ' (Discounted)',
                    ],
                    'unit_amount' => (int) round($order->total_price * 100),
                ],
                'quantity' => 1,
            ];
            return $lineItems;
        }

        /** @var OrderItem $item */
        foreach ($order->items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd', // Adjust as needed
                    'product_data' => [
                        'name' => $item->name,
                    ],
                    'unit_amount' => (int) round($item->unit_price * 100),
                ],
                'quantity' => $item->quantity,
            ];
        }

        // Add shipping as line item
        if ($order->shipping_cost > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Shipping Cost',
                    ],
                    'unit_amount' => (int) round($order->shipping_cost * 100),
                ],
                'quantity' => 1,
            ];
        }

        return $lineItems;
    }

    public function stripeSuccess(Request $request)
    {
        $orderId = $request->query('order_id');
        $sessionId = $request->query('session_id');

        $order = Order::where('order_number', $orderId)->firstOrFail();

        // Verify session logic
        if ($sessionId) {
            try {
                $paymentMethod = PaymentMethod::where('type', 'automated')
                    ->where(function ($q) {
                        $q->where('name', 'like', '%stripe%')->orWhere('name', 'like', '%Stripe%');
                    })->first();

                if ($paymentMethod && $paymentMethod->client_secret) {
                    \Stripe\Stripe::setApiKey($paymentMethod->client_secret);
                    $session = \Stripe\Checkout\Session::retrieve($sessionId);
                    
                    if ($session->payment_status !== 'paid') {
                        return redirect()->route('checkout.payment', $orderId)->with('error', 'Payment was not completely successful. Please try again.');
                    }
                }
            } catch (\Exception $e) {
                return redirect()->route('checkout.payment', $orderId)->with('error', 'Could not verify payment session.');
            }
        }

        $order->update([
            'payment_status' => 'paid',
            'payment_method' => 'Stripe',
            'transaction_id' => $sessionId
        ]);

        $order->distributeRevenue();

        // Approve affiliate commissions
        $affiliateService = new AffiliateService();
        $affiliateService->approveOrderCommissions($order);

        Payment::create([
            'order_id' => $order->id,
            'method' => 'Stripe',
            'amount' => $order->total_price,
            'status' => 'paid',
            'details' => json_encode(['session_id' => $sessionId])
        ]);

        // Auto-dispatch to delivery company if configured
        try {
            $deliveryOption = $order->deliveryOption;
            if ($deliveryOption && $deliveryOption->auto_send_order && in_array($deliveryOption->auto_send_status, ['on_placement', 'confirmed', 'processing'])) {
                $dispatchService = app(\App\Services\DeliveryDispatchService::class);
                $dispatchService->dispatchOrder($order, $deliveryOption);
            }
        } catch (\Exception $e) {
            \Log::error('Auto dispatch on Stripe success error: ' . $e->getMessage());
        }

        // Send Email Notification
        /*
        try {
            Mail::to($order->user->email)->send(new OrderPlacedMail($order->load('items', 'user', 'payment', 'shippingAddress')));
        } catch (\Exception $e) {
            \Log::error('Order Confirmation Email Error: ' . $e->getMessage());
        }
        */

        return redirect()->route('order.success', $order->order_number)->with('success', 'Payment Successful!');
    }

    public function stripeCancel(Request $request)
    {
        $orderId = $request->query('order_id');
        return redirect()->route('checkout.payment', $orderId)->with('error', 'Payment was cancelled.');
    }

    public function success($order_number)
    {
        // Get AI customized content
        $customPage = \App\Models\Page::where('slug', 'checkout-success')->where('is_active', true)->first();
        $customContent = $customPage ? $customPage->content : null;

        $order = Order::where('user_id', auth()->id())
            ->where('order_number', $order_number)
            ->with(['items.product', 'payment', 'shippingAddress'])
            ->firstOrFail();

        return view('order-success', compact('customContent', 'order'));
    }

    protected function getOrCreateCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()], []);
        }

        return Cart::firstOrCreate(['guest_token' => session()->getId()], []);
    }
}
