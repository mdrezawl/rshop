<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\AffiliateCommission;
use App\Models\AffiliatePayout;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class AffiliateDashboardController extends Controller
{
    /**
     * Show affiliate dashboard
     */
    public function index()
    {
        $affiliate = Auth::guard('affiliate')->user();

        if (!$affiliate) {
            // If no affiliate is logged in, redirect to login or an error page
            // Assuming 'affiliate.login' is the correct route for affiliate login
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to view this page.');
        }

        // Get statistics
        $stats = [
            'total_earnings' => $affiliate->total_earnings,
            'pending_earnings' => $affiliate->pending_earnings,
            'paid_earnings' => $affiliate->paid_earnings,
            'total_clicks' => $affiliate->total_clicks,
            'total_conversions' => $affiliate->total_conversions,
            'conversion_rate' => $affiliate->conversion_rate,
        ];

        // Get recent commissions
        $recentCommissions = AffiliateCommission::where('affiliate_id', $affiliate->id)
            ->with(['order', 'product'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get monthly earnings chart data
        $monthExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at) as month"
            : 'DATE_FORMAT(created_at, "%Y-%m") as month';

        $monthlyEarnings = AffiliateCommission::where('affiliate_id', $affiliate->id)
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw($monthExpr),
                DB::raw('SUM(commission_amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get top products
        $topProducts = AffiliateCommission::where('affiliate_id', $affiliate->id)
            ->where('status', '!=', 'cancelled')
            ->select('product_id', DB::raw('SUM(commission_amount) as total_commission'), DB::raw('COUNT(*) as sales_count'))
            ->groupBy('product_id')
            ->orderBy('total_commission', 'desc')
            ->limit(5)
            ->with('product')
            ->get();

        return view('affiliate.dashboard', compact(
            'affiliate',
            'stats',
            'recentCommissions',
            'monthlyEarnings',
            'topProducts'
        ));
    }

    /**
     * Show commissions page
     */
    public function commissions(Request $request)
    {
        $affiliate = Auth::guard('affiliate')->user();
        if (!$affiliate)
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to view this page.');

        $status = $request->get('status', 'all');

        $query = AffiliateCommission::where('affiliate_id', $affiliate->id)
            ->with(['order', 'product']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $commissions = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('affiliate.commissions', compact('affiliate', 'commissions', 'status'));
    }

    /**
     * Show links page
     */
    public function links(Request $request)
    {
        $affiliate = Auth::guard('affiliate')->user();
        if (!$affiliate)
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to view this page.');

        $search = $request->get('search');
        $category = $request->get('category');

        $query = Product::where('status', 'active')->with('images');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($category) {
            $query->whereHas('categories', function ($q) use ($category) {
                $q->where('categories.id', $category);
            });
        }

        $products = $query->orderBy('name')->paginate(20);

        return view('affiliate.links', compact('affiliate', 'products'));
    }

    /**
     * Show payouts page
     */
    public function payouts()
    {
        $affiliate = Auth::guard('affiliate')->user();
        if (!$affiliate)
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to view this page.');

        $payouts = AffiliatePayout::where('affiliate_id', $affiliate->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $settings = Setting::getInstance();
        $minPayoutAmount = $settings->min_affiliate_withdrawal ?? 50.00;

        $activeMethods = DB::table('payment_methods')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('affiliate.payouts', compact('affiliate', 'payouts', 'minPayoutAmount', 'activeMethods'));
    }

    /**
     * Request payout
     */
    public function requestPayout(Request $request)
    {
        $settings = Setting::getInstance();
        $minPayout = $settings->min_affiliate_withdrawal ?? 50.00;

        $request->validate([
            'amount' => 'required|numeric|min:' . $minPayout,
            'payment_method' => 'required|string',
            'payment_details' => 'required|string',
        ]);

        $affiliate = Auth::guard('affiliate')->user();
        if (!$affiliate)
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to perform this action.');

        if (!$affiliate->isActive()) {
            return back()->with('error', 'Your affiliate account is not active.');
        }

        // Check if affiliate has enough balance
        if ($affiliate->pending_earnings < $request->amount) {
            return back()->with('error', 'Insufficient balance for payout.');
        }

        // Create payout request
        AffiliatePayout::create([
            'affiliate_id' => $affiliate->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Payout request submitted successfully. Please wait for admin approval.');
    }

    /**
     * Show settings page
     */
    public function settings()
    {
        $affiliate = Auth::guard('affiliate')->user();
        if (!$affiliate)
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to view this page.');

        return view('affiliate.settings', compact('affiliate'));
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $affiliate = Auth::guard('affiliate')->user();
        if (!$affiliate)
            return redirect()->route('affiliate.login')->with('error', 'You must be logged in as an affiliate to perform this action.');

        $request->validate([
            'username' => 'required|string|max:255|unique:affiliates,username,' . $affiliate->id,
            'phone' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'routing_code' => 'nullable|string|max:255',
            'paypal_email' => 'nullable|email|max:255',
            'payoneer_email' => 'nullable|email|max:255',
            'country' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'username', 'phone', 'bank_name', 'account_number', 'routing_code', 
            'paypal_email', 'payoneer_email', 'country', 'city', 'address'
        ]);

        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($affiliate->profile_image && Storage::disk('public')->exists($affiliate->profile_image)) {
                Storage::disk('public')->delete($affiliate->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('affiliates/profiles', 'public');
        }

        $affiliate->update($data);

        return back()->with('success', 'Settings updated successfully.');
    }
}
