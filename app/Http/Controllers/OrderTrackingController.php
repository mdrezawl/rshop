<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        $orderNumber = $request->input('order_number');
        $contact = $request->input('contact'); // phone or email

        $order = null;
        $error = null;

        if ($orderNumber) {
            $query = Order::where('order_number', trim($orderNumber))
                ->with(['items.product', 'seller', 'shippingAddress', 'trackingUpdates']);

            if ($contact) {
                $contact = trim($contact);
                $query->where(function ($q) use ($contact) {
                    $q->where('phone_number', 'like', "%{$contact}%")
                      ->orWhereHas('user', function ($uq) use ($contact) {
                          $uq->where('email', $contact)->orWhere('phone', 'like', "%{$contact}%");
                      });
                });
            }

            $order = $query->first();

            if (!$order) {
                $error = 'No order found matching the provided Order Number and verification details. Please double-check and try again.';
            }
        }

        return view('orders.track', compact('order', 'error', 'orderNumber', 'contact'));
    }
}
