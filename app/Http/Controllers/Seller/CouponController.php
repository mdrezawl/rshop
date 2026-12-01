<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $seller = auth('seller')->user();
        $coupons = Coupon::where('seller_id', $seller->id)
            ->latest()
            ->paginate(15);

        return view('seller.coupons.index', compact('coupons'));
    }

    public function create()
    {
        $seller = auth('seller')->user();
        $products = $seller->products()->where('status', 'active')->get();

        return view('seller.coupons.create', compact('products'));
    }

    public function store(Request $request)
    {
        $seller = auth('seller')->user();

        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        $coupon = Coupon::create([
            'seller_id' => $seller->id,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'applicable_type' => 'all',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('seller.coupons.index')->with('success', "Coupon '{$coupon->code}' created successfully!");
    }

    public function edit($id)
    {
        $seller = auth('seller')->user();
        $coupon = Coupon::where('seller_id', $seller->id)->findOrFail($id);

        return view('seller.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $seller = auth('seller')->user();
        $coupon = Coupon::where('seller_id', $seller->id)->findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $coupon->update([
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('seller.coupons.index')->with('success', 'Coupon updated successfully!');
    }

    public function toggle($id)
    {
        $seller = auth('seller')->user();
        $coupon = Coupon::where('seller_id', $seller->id)->findOrFail($id);

        $coupon->is_active = !$coupon->is_active;
        $coupon->save();

        return redirect()->back()->with('success', 'Coupon status updated successfully.');
    }

    public function destroy($id)
    {
        $seller = auth('seller')->user();
        $coupon = Coupon::where('seller_id', $seller->id)->findOrFail($id);
        $coupon->delete();

        return redirect()->route('seller.coupons.index')->with('success', 'Coupon deleted successfully.');
    }
}
