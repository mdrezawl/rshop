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
            ->with(['user', 'items.product', 'items.variant'])
            ->findOrFail($id);

        return view('seller.orders.show', compact('order'));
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
            $affiliateService = new AffiliateService();
            $affiliateService->approveOrderCommissions($order);
        }

        // Cancel if cancelled
        if ($request->order_status === 'cancelled') {
            $affiliateService = new AffiliateService();
            $affiliateService->cancelOrderCommissions($order);
        }

        return redirect()->back()
            ->with('success', 'Order status updated successfully!');
    }
}
