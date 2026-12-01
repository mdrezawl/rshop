<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\SellerSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function history()
    {
        $seller = Auth::guard('seller')->user();
        $subscriptions = SellerSubscription::where('seller_id', $seller->id)
            ->with('plan')
            ->latest()
            ->paginate(10);

        return view('seller.subscription.history', compact('subscriptions'));
    }

    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $latestSubscription = $seller->subscription; // Gets latest via relationship

        // Check for Active or Pending subscription
        if ($latestSubscription) {
            // If Active and Valid
            if ($latestSubscription->status === 'active' && $latestSubscription->isValid()) {
                return view('seller.subscription.status', ['activeSubscription' => $latestSubscription]);
            }

            // If Pending
            if ($latestSubscription->status === 'pending') {
                // If they haven't chosen a payment method yet, redirect them to the payment page
                if ($latestSubscription->payment_method === 'pending_selection') {
                    return redirect()->route('seller.subscription.payment', $latestSubscription->id);
                }
                // Otherwise show status (Waiting for Admin)
                return view('seller.subscription.status', ['activeSubscription' => $latestSubscription]);
            }
        }

        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(function ($plan) use ($seller) {
                // Filter logic for view
                if ($plan->new_sellers_only) {
                    // Check if seller account is "new" (e.g., created less than 7 days ago, or has no previous orders/subs)
                    // Let's assume defined as: no prior subscriptions AND created within last 7 days? 
                    // Or simply: Must not have had any subscription before?
                    // User prompt: "if any user crate an account they can purchace this package" - implies newly created.
    
                    // Logic: If seller created_at is older than 7 days, hide it. 
                    if ($seller->created_at < now()->subDays(7)) {
                        return false;
                    }
                    // AND seller should not have any history? usually Free Trial is for fresh start.
                    if (SellerSubscription::where('seller_id', $seller->id)->exists()) {
                        return false;
                    }
                }

                if ($plan->one_time_use) {
                    // Check if seller ever used this specific plan
                    $used = SellerSubscription::where('seller_id', $seller->id)
                        ->where('plan_id', $plan->id)
                        ->exists();
                    if ($used)
                        return false;
                }

                return true;
            });

        return view('seller.subscription.index', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $seller = Auth::guard('seller')->user();

        // Prevent multiple pending/active subscriptions
        $existingSub = $seller->subscription;
        if ($existingSub) {
            if ($existingSub->status === 'active' && $existingSub->isValid()) {
                return redirect()->route('seller.subscription.index')
                    ->with('warning', 'You already have an active subscription.');
            }

            // If they have a pending one, let them continue or delete it to choose a new one
            if ($existingSub->status === 'pending') {
                if ($existingSub->plan_id == $request->plan_id) {
                    return redirect()->route('seller.subscription.payment', $existingSub->id);
                } else {
                    // They want a different plan? Delete the old pending one and create new
                    $existingSub->delete();
                }
            }
        }

        // --- VALIDATION FOR RESTRICTED PLANS --- //
        if ($plan->new_sellers_only) {
            // Check if seller created > 7 days ago
            if ($seller->created_at < now()->subDays(7)) {
                return back()->with('error', 'This plan is only available for new sellers (account created within 7 days).');
            }
            // Check if seller already has history
            if (SellerSubscription::where('seller_id', $seller->id)->exists()) {
                return back()->with('error', 'This starter plan is only valid for your first subscription.');
            }
        }

        if ($plan->one_time_use) {
            $usedParams = SellerSubscription::where('seller_id', $seller->id)
                ->where('plan_id', $plan->id)
                ->exists();
            if ($usedParams) {
                return back()->with('error', 'You have already used this one-time plan.');
            }
        }
        // --------------------------------------- //

        // Calculate end date
        $endDate = $this->calculateEndDate($plan->billing_cycle);

        // Create subscription as pending
        $subscription = SellerSubscription::create([
            'seller_id' => $seller->id,
            'plan_id' => $plan->id,
            'start_date' => now(), // Will be updated on activation if needed
            'end_date' => $endDate,
            'amount_paid' => $plan->price,
            'status' => 'pending',
            'payment_method' => 'pending_selection',
            'transaction_id' => null,
            'auto_renew' => true,
        ]);

        return redirect()->route('seller.subscription.payment', $subscription->id);
    }

    public function payment($id)
    {
        $seller = Auth::guard('seller')->user();
        $subscription = SellerSubscription::where('seller_id', $seller->id)->findOrFail($id);

        if ($subscription->status === 'active') {
            return redirect()->route('seller.dashboard');
        }

        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)->get();

        return view('seller.subscription.payment', compact('subscription', 'paymentMethods'));
    }

    public function processPayment(Request $request, $id)
    {
        $seller = Auth::guard('seller')->user();
        $subscription = SellerSubscription::where('seller_id', $seller->id)->findOrFail($id);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'payment_method' => 'required|exists:payment_methods,name',
            'transaction_id' => 'nullable|string',
        ]);

        $paymentMethod = \App\Models\PaymentMethod::where('name', $request->payment_method)->first();

        $validator->after(function ($validator) use ($request, $paymentMethod) {
            if ($paymentMethod && $paymentMethod->requires_transaction_details) {
                if (!$request->transaction_number) {
                    $validator->errors()->add('transaction_number', 'The transaction number is required.');
                }
            }
        });

        $validator->validate();

        // Stripe Logic
        if ($paymentMethod && str_contains(strtolower($paymentMethod->name), 'stripe')) {
            return $this->handleStripePayment($subscription, $paymentMethod);
        }

        // Manual Logic
        $subscription->update([
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_number,
            'status' => 'pending', // Waiting for admin approval
            'start_date' => now(),
        ]);

        return redirect()->route('seller.subscription.index')
            ->with('success', 'Payment details submitted! Waiting for Admin Approval.');
    }

    protected function handleStripePayment(SellerSubscription $subscription, \App\Models\PaymentMethod $paymentMethod)
    {
        try {
            \Stripe\Stripe::setApiKey($paymentMethod->client_secret);

            $lineItems = $this->prepareStripeLineItems($subscription);

            $subId = (string) $subscription->id;
            $baseUrl = (string) route('seller.subscription.payment.stripe.success');

            $fullSuccessUrl = $baseUrl . '?session_id={CHECKOUT_SESSION_ID}&sub_id=' . $subId;
            $cancelUrl = (string) route('seller.subscription.payment.stripe.cancel', ['sub_id' => $subId]);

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
        $options = $this->buildStripeSessionOptions($lineItems, $successUrl, $cancelUrl);
        return $this->executeStripeSessionCreation($clientSecret, $options);
    }

    /**
     * Initialize Stripe API with the provided secret key
     * 
     * @param string $clientSecret
     * @return void
     */
    private function initializeStripeApi(string $clientSecret): void
    {
        \Stripe\Stripe::setApiKey($clientSecret);
    }

    /**
     * Build Stripe session options array
     * 
     * @param array<int, array<string, mixed>> $lineItems
     * @param string $successUrl
     * @param string $cancelUrl
     * @return array<string, mixed>
     */
    private function buildStripeSessionOptions(array $lineItems, string $successUrl, string $cancelUrl): array
    {
        return [
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
        ];
    }

    private function executeStripeSessionCreation(string $clientSecret, array $options): string
    {
        $stripe = new \Stripe\StripeClient($clientSecret);
        $session = $stripe->checkout->sessions->create($options);
        return (string) ($session->url ?? '');
    }

    private function prepareStripeLineItems(SellerSubscription $subscription): array
    {
        return [
            [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Subscription: ' . $subscription->plan->name,
                    ],
                    'unit_amount' => (int) ($subscription->amount_paid * 100),
                ],
                'quantity' => 1,
            ]
        ];
    }

    public function stripeSuccess(Request $request)
    {
        $subId = $request->query('sub_id');
        $sessionId = $request->query('session_id');

        $subscription = SellerSubscription::findOrFail($subId);

        $subscription->update([
            'status' => 'active',
            'payment_method' => 'Stripe',
            'transaction_id' => $sessionId,
            'start_date' => now(),
            // Re-calculate end date from now since payment is just confirmed
            'end_date' => $this->calculateEndDate($subscription->plan->billing_cycle),
        ]);

        return redirect()->route('seller.dashboard')->with('success', 'Subscription activated successfully!');
    }

    public function stripeCancel(Request $request)
    {
        $subId = $request->query('sub_id');
        return redirect()->route('seller.subscription.payment', $subId)->with('error', 'Payment cancelled.');
    }

    public function cancel($id)
    {
        $seller = Auth::guard('seller')->user();
        $subscription = SellerSubscription::where('seller_id', $seller->id)->findOrFail($id);

        if ($subscription->status === 'cancelled') {
            return back()->with('warning', 'Subscription is already cancelled.');
        }

        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'auto_renew' => false
        ]);

        return redirect()->route('seller.subscription.index')->with('success', 'Subscription cancelled successfully.');
    }

    private function calculateEndDate($billingCycle)
    {
        $now = now();
        switch ($billingCycle) {
            case 'monthly':
                return $now->addMonth();
            case 'quarterly':
                return $now->addMonths(3);
            case 'semi_annual':
                return $now->addMonths(6);
            case 'annual':
                return $now->addYear();
            default:
                return $now->addMonth();
        }
    }
}
