<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\SellerSubscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SellerSubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = SellerSubscription::with(['seller', 'plan'])->latest();

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $subscriptions = $query->paginate(20);

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $sellers = Seller::where('status', 'approved')->orderBy('shop_name')->get();
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.subscriptions.create', compact('sellers', 'plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:sellers,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,pending,cancelled,expired',
            'amount_paid' => 'nullable|numeric|min:0',
        ]);

        $plan = SubscriptionPlan::find($request->plan_id);

        SellerSubscription::create([
            'seller_id' => $request->seller_id,
            'plan_id' => $request->plan_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'amount_paid' => $request->amount_paid ?? $plan->price,
            'payment_method' => 'manual_admin',
            'transaction_id' => 'ADMIN-' . strtoupper(uniqid()),
            'auto_renew' => false,
        ]);

        return redirect()->route('admin.seller-subscriptions.index')
            ->with('success', 'Subscription assigned successfully.');
    }

    public function edit($id)
    {
        $subscription = SellerSubscription::with(['seller', 'plan'])->findOrFail($id);
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('admin.subscriptions.edit', compact('subscription', 'plans'));
    }

    public function update(Request $request, $id)
    {
        $subscription = SellerSubscription::findOrFail($id);

        $request->validate([
            'status' => 'required|in:active,pending,cancelled,expired,suspended',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $subscription->update([
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.seller-subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy($id)
    {
        $subscription = SellerSubscription::findOrFail($id);
        $subscription->delete();

        return back()->with('success', 'Subscription deleted successfully.');
    }
}
