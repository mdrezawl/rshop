<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Cart;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);

        $code = $request->coupon_code;
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code.'
            ]);
        }

        if (!$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon is expired or invalid.'
            ]);
        }

        // Calculate Cart Total
        $userId = auth()->id();
        $cart = null;

        if ($userId) {
            $cart = Cart::with('items')->where('user_id', $userId)->first();
        } else {
            $cart = Cart::with('items')->where('guest_token', session()->getId())->first();
        }

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.'
            ]);
        }

        $subtotal = $cart->items->sum(function ($item) {
            return $item->price_at_add * $item->quantity;
        });

        if ($coupon->min_order_amount > 0 && $subtotal < $coupon->min_order_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum purchase of $' . number_format((float) $coupon->min_order_amount, 2) . ' required.'
            ]);
        }

        // Calculate discount
        $discount = $coupon->calculateDiscount($subtotal);

        if ($discount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Coupon not applicable.'
            ]);
        }

        // Store in Session
        session()->put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $discount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully!',
            'discount' => $discount
        ]);
    }

    public function remove()
    {
        session()->forget('coupon');
        return back()->with('success', 'Coupon removed.');
    }
}
