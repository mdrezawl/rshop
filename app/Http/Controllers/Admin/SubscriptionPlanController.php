<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('sort_order')->get();
        return view('admin.subscription-plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.subscription-plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'billing_cycle' => 'required|in:monthly,quarterly,semi_annual,annual',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'features_text' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name . '-' . $request->billing_cycle);
        $data['is_active'] = $request->has('is_active');
        $data['new_sellers_only'] = $request->has('new_sellers_only');
        $data['one_time_use'] = $request->has('one_time_use');

        if ($request->filled('features_text')) {
            $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $request->features_text))));
        } else {
            $data['features'] = [];
        }

        SubscriptionPlan::create($data);

        return redirect()->route('admin.subscription-plans.index')
            ->with('success', 'Plan created successfully.');
    }

    public function edit(SubscriptionPlan $subscriptionPlan)
    {
        return view('admin.subscription-plans.edit', compact('subscriptionPlan'));
    }

    public function update(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'billing_cycle' => 'required|in:monthly,quarterly,semi_annual,annual',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'features_text' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        // Regenerate slug if name or billing cycle changes
        if ($subscriptionPlan->name !== $request->name || $subscriptionPlan->billing_cycle !== $request->billing_cycle) {
            $data['slug'] = Str::slug($request->name . '-' . $request->billing_cycle);
        }

        $data['is_active'] = $request->has('is_active');
        $data['new_sellers_only'] = $request->has('new_sellers_only');
        $data['one_time_use'] = $request->has('one_time_use');

        if ($request->filled('features_text')) {
            $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $request->features_text))));
        } else {
            $data['features'] = [];
        }

        $subscriptionPlan->update($data);

        return redirect()->route('admin.subscription-plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $subscriptionPlan)
    {
        // Check if has subscriptions?
        if ($subscriptionPlan->subscriptions()->count() > 0) {
            return back()->with('error', 'Cannot delete plan with existing subscriptions. Deactivate it instead.');
        }

        $subscriptionPlan->delete();
        return redirect()->route('admin.subscription-plans.index')
            ->with('success', 'Plan deleted successfully.');
    }
}
