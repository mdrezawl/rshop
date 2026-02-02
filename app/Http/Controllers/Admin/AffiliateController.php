<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\AffiliateCommission;
use App\Models\AffiliatePayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AffiliateController extends Controller
{
    /**
     * Display a listing of affiliates
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Affiliate::query();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $affiliates = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => Affiliate::count(),
            'active' => Affiliate::where('status', 'active')->count(),
            'pending' => Affiliate::where('status', 'pending')->count(),
            'total_commissions' => AffiliateCommission::sum('commission_amount'),
            'pending_payouts' => AffiliatePayout::where('status', 'pending')->sum('amount'),
        ];

        $settings = \App\Models\Setting::getInstance();

        return view('admin.affiliates.index', compact('affiliates', 'stats', 'status', 'settings'));
    }

    /**
     * Show affiliate details
     */
    public function show($id)
    {
        $affiliate = Affiliate::findOrFail($id);

        $commissions = AffiliateCommission::where('affiliate_id', $id)
            ->with(['order', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $payouts = AffiliatePayout::where('affiliate_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.affiliates.show', compact('affiliate', 'commissions', 'payouts'));
    }

    /**
     * Update affiliate status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,active,suspended,rejected',
        ]);

        $affiliate = Affiliate::findOrFail($id);

        $affiliate->update([
            'status' => $request->status,
            'approved_at' => $request->status === 'active' ? now() : null,
        ]);

        return back()->with('success', 'Affiliate status updated successfully.');
    }

    /**
     * Update commission rate
     */
    public function updateCommissionRate(Request $request, $id)
    {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        $affiliate = Affiliate::findOrFail($id);

        $affiliate->update([
            'commission_rate' => $request->commission_rate,
        ]);

        return back()->with('success', 'Commission rate updated successfully.');
    }

    /**
     * Show commissions page
     */
    public function commissions(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = AffiliateCommission::with(['affiliate', 'order', 'product']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $commissions = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => AffiliateCommission::sum('commission_amount'),
            'pending' => AffiliateCommission::where('status', 'pending')->sum('commission_amount'),
            'approved' => AffiliateCommission::where('status', 'approved')->sum('commission_amount'),
            'paid' => AffiliateCommission::where('status', 'paid')->sum('commission_amount'),
        ];

        return view('admin.affiliates.commissions', compact('commissions', 'stats', 'status'));
    }

    /**
     * Update commission status
     */
    public function updateCommissionStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,paid,cancelled',
        ]);

        $commission = AffiliateCommission::findOrFail($id);
        $oldStatus = $commission->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return back()->with('info', 'Status is already ' . $newStatus . '.');
        }

        // If shifting FROM approved TO something else (except paid), deduct earnings
        if ($oldStatus === 'approved' && $newStatus !== 'paid') {
            $affiliate = $commission->affiliate;
            $affiliate->decrement('total_earnings', $commission->commission_amount);
            $affiliate->decrement('pending_earnings', $commission->commission_amount);
        }

        // If shifting TO approved FROM something else (including cancelled/pending)
        if ($newStatus === 'approved' && $oldStatus !== 'paid') {
            $affiliate = $commission->affiliate;
            $affiliate->addEarnings($commission->commission_amount, 'pending');
            $commission->approved_at = now();
        }

        // Handle 'paid' status manually if transitioning TO paid
        if ($newStatus === 'paid' && $oldStatus === 'approved') {
            $commission->paid_at = now();
        }

        $commission->status = $newStatus;
        $commission->save();

        return back()->with('success', 'Commission status updated to ' . ucfirst($newStatus) . '.');
    }

    /**
     * Approve commission
     */
    public function approveCommission($id)
    {
        return $this->updateCommissionStatus(new Request(['status' => 'approved']), $id);
    }

    /**
     * Cancel commission
     */
    public function cancelCommission($id)
    {
        return $this->updateCommissionStatus(new Request(['status' => 'cancelled']), $id);
    }

    /**
     * Show payouts page
     */
    public function payouts(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = AffiliatePayout::with('affiliate');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $payouts = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => AffiliatePayout::where('status', 'completed')->sum('amount'),
            'pending' => AffiliatePayout::where('status', 'pending')->sum('amount'),
            'processing' => AffiliatePayout::where('status', 'processing')->sum('amount'),
        ];

        return view('admin.affiliates.payouts', compact('payouts', 'stats', 'status'));
    }

    /**
     * Process payout
     */
    public function processPayout(Request $request, $id)
    {
        $request->validate([
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $payout = AffiliatePayout::findOrFail($id);
        $affiliate = $payout->affiliate;

        // Move pending to paid
        $affiliate->movePendingToPaid($payout->amount);

        // Mark payout as completed
        $payout->markAsCompleted($request->transaction_id);

        // Update related commissions
        AffiliateCommission::where('affiliate_id', $affiliate->id)
            ->where('status', 'approved')
            ->update(['status' => 'paid', 'paid_at' => now()]);

        return back()->with('success', 'Payout processed successfully.');
    }

    /**
     * Reject payout
     */
    public function rejectPayout(Request $request, $id)
    {
        $request->validate([
            'reason' => 'nullable|string',
        ]);

        $payout = AffiliatePayout::findOrFail($id);
        $payout->markAsFailed($request->reason);

        return back()->with('success', 'Payout rejected.');
    }

    /**
     * Show settings page
     */
    public function settings()
    {
        $settings = [
            'default_commission_rate' => 10.00,
            'min_payout_amount' => 50.00,
            'cookie_duration' => 30, // days
        ];

        return view('admin.affiliates.settings', compact('settings'));
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'default_affiliate_commission_rate' => 'required|numeric|min:0|max:100',
            'min_affiliate_withdrawal' => 'required|numeric|min:0',
            'min_seller_withdrawal' => 'required|numeric|min:0',
        ]);

        $settings = \App\Models\Setting::getInstance();
        $settings->update([
            'default_affiliate_commission_rate' => $request->default_affiliate_commission_rate,
            'min_affiliate_withdrawal' => $request->min_affiliate_withdrawal,
            'min_seller_withdrawal' => $request->min_seller_withdrawal,
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }
    /**
     * Delete affiliate
     */
    public function destroy($id)
    {
        $affiliate = Affiliate::findOrFail($id);

        // Delete related commissions and payouts if necessary, or let database handle it via cascade
        $affiliate->delete();

        return redirect()->route('admin.affiliates.index')->with('success', 'Affiliate deleted successfully.');
    }
}
