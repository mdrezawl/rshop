<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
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

    public function track(Request $request)
    {
        // Initial page load without search parameters
        if (!$request->has('order_number') && !$request->has('email')) {
            $adminPage = null;
            if (auth('admin')->check()) {
                $adminPage = \App\Models\Page::where('slug', 'track-order')->first();
            }
            $page = \App\Models\Page::where('slug', 'track-order')->where('is_active', true)->first();
            return view('track-order', compact('adminPage', 'page'));
        }

        $request->validate([
            'order_number' => 'required|string',
            'email' => 'required|email',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->with(['items.product', 'payment', 'shippingAddress', 'user'])
            ->first();

        if (!$order || strtolower($order->user->email ?? '') !== strtolower($request->email)) {
            return back()->with('error', 'No order found with the provided details.')->withInput();
        }

        return view('track-order', compact('order'));
    }
}
