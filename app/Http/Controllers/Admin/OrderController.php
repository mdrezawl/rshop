<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Services\AffiliateService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function downloadInvoice($id)
    {
        $order = Order::with(['user', 'items.product', 'items.variant', 'shippingAddress', 'payment'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.invoice', compact('order'));

        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product', 'seller'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate(20)->appends($request->query());

        return view('admin.orders.index', compact('orders'));
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'action' => 'required|in:delete,status_processing,status_shipped,status_delivered,status_cancelled',
        ]);

        $ids = $request->order_ids;
        $action = $request->action;

        if ($action === 'delete') {
            Order::whereIn('id', $ids)->delete();
            return back()->with('success', count($ids) . ' orders deleted successfully.');
        }

        // Handle Status Updates
        $statusMap = [
            'status_processing' => 'processing',
            'status_shipped' => 'shipped',
            'status_delivered' => 'delivered',
            'status_cancelled' => 'cancelled',
        ];

        if (array_key_exists($action, $statusMap)) {
            $newStatus = $statusMap[$action];
            $affiliateService = new AffiliateService();
            $updatedCount = 0;

            $orders = Order::whereIn('id', $ids)->whereNull('seller_id')->get();

            foreach ($orders as $order) {
                $oldStatus = $order->order_status;
                $order->update(['order_status' => $newStatus]);
                $updatedCount++;

                if ($newStatus === 'delivered' || $newStatus === 'completed') {
                    $affiliateService->approveOrderCommissions($order);
                } elseif ($newStatus === 'cancelled') {
                    $affiliateService->cancelOrderCommissions($order);
                }

                // Send email notification for each
                try {
                    Mail::to($order->user->email)->send(new OrderStatusUpdatedMail($order->load('user')));
                } catch (\Exception $e) {
                    \Log::error('Bulk Status Update Email Error: ' . $e->getMessage());
                }
            }

            $totalRequested = count($ids);

            if ($updatedCount < $totalRequested) {
                return back()->with('success', $updatedCount . ' orders updated to ' . ucfirst($newStatus) . '. Some orders were skipped because they belong to sellers.');
            }

            return back()->with('success', $updatedCount . ' orders updated to ' . ucfirst($newStatus) . '.');
        }

        return back()->with('error', 'Invalid action selected.');
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product', 'items.variant', 'shippingAddress', 'billingAddress', 'seller', 'deliveryOption', 'trackingUpdates'])
            ->findOrFail($id);

        $deliveryOptions = \App\Models\DeliveryOption::where('is_active', true)->get();

        return view('admin.orders.show', compact('order', 'deliveryOptions'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->seller_id) {
            return back()->with('error', 'This order belongs to a seller. Only the seller can change the status.');
        }

        $request->validate([
            'order_status' => 'required|string|in:pending,processing,shipped,delivered,completed,cancelled',
            'payment_status' => 'required|string|in:pending,paid,failed,refunded',
        ]);

        $oldPaymentStatus = $order->payment_status;

        $order->update([
            'order_status' => $request->order_status,
            'payment_status' => $request->payment_status,
        ]);

        $affiliateService = new AffiliateService();

        // Approve commissions if order is delivered/completed OR if paid
        if (
            ($request->order_status === 'delivered' || $request->order_status === 'completed') ||
            ($request->payment_status === 'paid' && $oldPaymentStatus !== 'paid')
        ) {

            if ($request->payment_status === 'paid' && $oldPaymentStatus !== 'paid') {
                $order->distributeRevenue();
            }

            $affiliateService->approveOrderCommissions($order);
        }

        // Cancel commissions if order is cancelled
        if ($request->order_status === 'cancelled') {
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
                    \Log::error('Courier auto-dispatch error on status update: ' . $e->getMessage());
                }
            }
        }

        // Send Email Notification
        try {
            Mail::to($order->user->email)->send(new OrderStatusUpdatedMail($order->load('user')));
        } catch (\Exception $e) {
            \Log::error('Order Status Update Email Error: ' . $e->getMessage());
        }

        return back()->with('success', 'Order status updated successfully!');
    }

    public function dispatchCourier(Request $request, $id)
    {
        $order = Order::with(['shippingAddress', 'user', 'items', 'deliveryOption'])->findOrFail($id);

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
            return back()->with('success', "Order successfully sent to courier dashboard! Consignment/Tracking: {$tracking}");
        }

        return back()->with('error', 'Failed to dispatch to courier: ' . ($result['message'] ?? 'Unknown error'));
    }

    public function addBonus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'admin_bonus' => 'required|numeric|min:0.01',
        ]);

        $bonusAmount = $request->admin_bonus;

        // Update Order
        $order->increment('admin_bonus', $bonusAmount);

        // Update Seller Balance
        if ($order->seller_id) {
            $seller = $order->seller;
            $seller->increment('balance', $bonusAmount);
        }

        return back()->with('success', 'Bonus added successfully!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
