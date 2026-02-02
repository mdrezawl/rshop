<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\SellerWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $query = SellerWithdrawal::with(['seller', 'withdrawalMethod']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->latest()->paginate(20);

        // Statistics
        $stats = [
            'pending' => SellerWithdrawal::where('status', 'pending')->count(),
            'processing' => SellerWithdrawal::where('status', 'processing')->count(),
            'completed' => SellerWithdrawal::where('status', 'completed')->count(),
            'rejected' => SellerWithdrawal::where('status', 'rejected')->count(),
            'total_pending_amount' => SellerWithdrawal::where('status', 'pending')->sum('amount'),
        ];

        return view('admin.withdrawals.index', compact('withdrawals', 'stats'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'min_seller_withdrawal' => 'required|numeric|min:0',
        ]);

        $settings = \App\Models\Setting::getInstance();
        $settings->update([
            'min_seller_withdrawal' => $request->min_seller_withdrawal,
        ]);

        return back()->with('success', 'Withdrawal settings updated successfully!');
    }

    public function show($id)
    {
        $withdrawal = SellerWithdrawal::with(['seller', 'withdrawalMethod'])->findOrFail($id);

        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:processing,completed,rejected',
            'admin_note' => 'nullable|string|max:500',
            'transaction_id' => 'nullable|string|max:255',
        ]);

        $withdrawal = SellerWithdrawal::findOrFail($id);
        $seller = $withdrawal->seller;

        DB::beginTransaction();
        try {
            $oldStatus = $withdrawal->status;

            // Update withdrawal
            $withdrawal->update([
                'status' => $request->status,
                'admin_note' => $request->admin_note,
                'transaction_id' => $request->transaction_id,
                'processed_at' => now(),
                'processed_by' => auth()->id(),
            ]);

            // Update seller balance based on status
            // Calculate balance adjustments using state transitions
            $pendingChange = 0;
            $balanceChange = 0;
            $amount = $withdrawal->amount;

            // Revert old state effects
            if (in_array($oldStatus, ['pending', 'processing'])) {
                $pendingChange -= $amount;
            } elseif ($oldStatus === 'completed') {
                $balanceChange += $amount;
            }

            // Apply new state effects
            if (in_array($request->status, ['pending', 'processing'])) {
                $pendingChange += $amount;
            } elseif ($request->status === 'completed') {
                $balanceChange -= $amount;
            }

            // Apply changes
            if ($pendingChange > 0) {
                $seller->increment('pending_balance', $pendingChange);
            } elseif ($pendingChange < 0) {
                $seller->decrement('pending_balance', abs($pendingChange));
            }

            if ($balanceChange > 0) {
                $seller->increment('balance', $balanceChange);
            } elseif ($balanceChange < 0) {
                $seller->decrement('balance', abs($balanceChange));
            }

            DB::commit();

            return back()->with('success', 'Withdrawal status updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to update withdrawal status.');
        }
    }
}
