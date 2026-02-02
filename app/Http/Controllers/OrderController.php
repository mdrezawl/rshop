<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->orderBy('created_at', 'desc')->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($order_number)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $order_number)
            ->with(['items.product', 'payment', 'shippingAddress'])
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    public function success($order_number)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $order_number)
            ->with(['items.product', 'payment', 'shippingAddress'])
            ->firstOrFail();

        return view('order-success', compact('order'));
    }

    public function downloadInvoice($order_number)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $order_number)
            ->with(['items.product', 'payment', 'shippingAddress', 'user'])
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.invoice', compact('order'));

        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }

    public function downloadHistory()
    {
        $orders = Auth::user()->orders()
            ->with(['payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('pdf.orders-history', [
            'orders' => $orders,
            'user' => Auth::user()
        ]);

        return $pdf->download('order-history-' . Auth::user()->name . '.pdf');
    }
}
