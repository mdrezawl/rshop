<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AffiliateService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function downloadInvoice($id)
    {
        $seller = Auth::guard('seller')->user();

        $order = Order::where(function ($q) use ($seller) {
            $q->where('seller_id', $seller->id)
                ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
        })
            ->with(['user', 'items.product', 'items.variant', 'shippingAddress', 'payment'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.invoice', compact('order'));

        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }

    public function index(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        $query = Order::query()
            ->where(function ($q) use ($seller) {
                // Determine if order belongs to seller directly OR has items from seller
                $q->where('seller_id', $seller->id)
                    ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
            })
            ->with(['user', 'items.product', 'items.variant']);

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->latest()
            ->paginate(20);

        return view('seller.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $seller = Auth::guard('seller')->user();

        $order = Order::where(function ($q) use ($seller) {
            $q->where('seller_id', $seller->id)
                ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
        })
            ->with(['user', 'items.product', 'items.variant', 'shippingAddress', 'deliveryOption', 'trackingUpdates'])
            ->findOrFail($id);

        $deliveryOptions = \App\Models\DeliveryOption::where('is_active', true)->get();

        return view('seller.orders.show', compact('order', 'deliveryOptions'));
    }

    public function updateStatus(Request $request, $id)
    {
        $seller = Auth::guard('seller')->user();

        $order = Order::where(function ($q) use ($seller) {
            $q->where('seller_id', $seller->id)
                ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
        })
            ->findOrFail($id);

        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        // Auto approve affiliate commissions if delivered
        if ($request->order_status === 'delivered') {
            $order->update(['delivered_at' => now()]);
            $affiliateService = new AffiliateService();
            $affiliateService->approveOrderCommissions($order);
        }

        if ($request->order_status === 'shipped' && !$order->shipped_at) {
            $order->update(['shipped_at' => now()]);
        }

        // Cancel if cancelled
        if ($request->order_status === 'cancelled') {
            $affiliateService = new AffiliateService();
            $affiliateService->cancelOrderCommissions($order);
        }

        // Auto-dispatch order to courier dashboard if configured
        $deliveryOption = $order->deliveryOption;
        if ($deliveryOption && $deliveryOption->auto_send_order && in_array($request->order_status, ['processing', 'shipped'])) {
            if (!$order->consignment_id) {
                try {
                    $dispatchService = app(\App\Services\DeliveryDispatchService::class);
                    $dispatchService->dispatchOrder($order, $deliveryOption);
                } catch (\Exception $e) {
                    \Log::error('Seller courier auto-dispatch error on status update: ' . $e->getMessage());
                }
            }
        }

        // Add auto tracking event
        \App\Models\OrderTrackingUpdate::create([
            'order_id' => $order->id,
            'status' => $request->order_status,
            'title' => 'Order status updated to ' . ucfirst($request->order_status),
            'description' => 'Seller marked order as ' . ucfirst($request->order_status),
        ]);

        return redirect()->back()
            ->with('success', 'Order status updated successfully!');
    }

    public function dispatchCourier(Request $request, $id)
    {
        $seller = Auth::guard('seller')->user();

        $order = Order::where(function ($q) use ($seller) {
            $q->where('seller_id', $seller->id)
                ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
        })->with(['shippingAddress', 'user', 'items', 'deliveryOption'])->findOrFail($id);

        $deliveryOption = null;
        if ($request->filled('delivery_option_id')) {
            $deliveryOption = \App\Models\DeliveryOption::find($request->delivery_option_id);
        } else {
            $deliveryOption = $order->deliveryOption;
        }

        $dispatchService = app(\App\Services\DeliveryDispatchService::class);
        $result = $dispatchService->dispatchOrder($order, $deliveryOption);

        if (!empty($result['success'])) {
            $tracking = $result['tracking_code'] ?? ($result['consignment_id'] ?? 'Generated');
            return back()->with('success', "Order sent to courier dashboard! Consignment/Tracking: {$tracking}");
        }

        return back()->with('error', 'Failed to dispatch to courier: ' . ($result['message'] ?? 'Unknown error'));
    }

    public function updateTracking(Request $request, $id)
    {
        $seller = Auth::guard('seller')->user();

        $order = Order::where(function ($q) use ($seller) {
            $q->where('seller_id', $seller->id)
                ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
        })->findOrFail($id);

        $request->validate([
            'tracking_number' => 'nullable|string|max:100',
            'courier_name' => 'nullable|string|max:100',
            'tracking_url' => 'nullable|url|max:255',
            'shipping_notes' => 'nullable|string|max:500',
        ]);

        $order->update([
            'tracking_number' => $request->tracking_number,
            'courier_name' => $request->courier_name,
            'tracking_url' => $request->tracking_url,
            'shipping_notes' => $request->shipping_notes,
        ]);

        if ($request->filled('tracking_number')) {
            \App\Models\OrderTrackingUpdate::create([
                'order_id' => $order->id,
                'status' => 'shipped',
                'title' => 'Courier & Tracking Dispatched',
                'description' => "Shipped via {$request->courier_name} (Tracking: {$request->tracking_number})",
            ]);
        }

        return redirect()->back()->with('success', 'Order tracking details updated successfully!');
    }
}
