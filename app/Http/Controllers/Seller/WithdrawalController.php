<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerWithdrawal;
use App\Models\WithdrawalMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index()
    {
        $seller = Auth::guard('seller')->user();

        // Calculate Real Data for Withdrawals

        // 1. Total Earnings from Delivered Orders
        $deliveredItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->whereIn('orders.order_status', ['delivered', 'completed'])
            ->where('orders.payment_status', 'paid')
            ->select('order_items.line_total')
            ->get();

        $totalEarnings = 0;
        $commissionRate = 0;
        if ($seller->is_commission_enabled) {
            $commissionRate = $seller->commission_rate ?? 0;
        } else {
            $settings = DB::table('settings')->first();
            $commissionRate = $settings->default_seller_commission ?? 0;
        }

        foreach ($deliveredItems as $item) {
            $amount = $item->line_total;
            if ($commissionRate > 0) {
                $commission = $amount * ($commissionRate / 100);
                $amount -= $commission;
            }
            $totalEarnings += $amount;
        }

        // 2. Total Withdrawn (Completed)
        $totalWithdrawn = SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'completed')
            ->sum('amount');

        // 3. Pending Withdrawals
        $pendingWithdrawalAmount = SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'pending')
            ->sum('amount');

        // Derived Balances
        $currentWalletBalance = $totalEarnings - $totalWithdrawn;
        $availableBalance = $currentWalletBalance - $pendingWithdrawalAmount;

        // Override seller object properties for view display
        // Note: This does not save to DB, just for display.
        $seller->balance = $currentWalletBalance;
        $seller->available_balance_display = $availableBalance; // Use custom attribute or pass separately
        $seller->pending_balance = $pendingWithdrawalAmount;


        $withdrawals = SellerWithdrawal::where('seller_id', $seller->id)
            ->with('withdrawalMethod')
            ->latest()
            ->paginate(20);

        $settings = DB::table('settings')->first();
        $minWithdrawAmount = $settings->min_seller_withdrawal ?? 1.00;

        return view('seller.withdrawals.index', compact('withdrawals', 'seller', 'availableBalance', 'minWithdrawAmount'));
    }

    public function create()
    {
        $seller = Auth::guard('seller')->user();

        // Calculate Available Balance (Shared logic with index)
        $deliveredItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->whereIn('orders.order_status', ['delivered', 'completed'])
            ->where('orders.payment_status', 'paid')
            ->select('order_items.line_total')
            ->get();

        $totalEarnings = 0;
        $commissionRate = 0;
        if ($seller->is_commission_enabled) {
            $commissionRate = $seller->commission_rate ?? 0;
        } else {
            $settings = DB::table('settings')->first();
            $commissionRate = $settings->default_seller_commission ?? 0;
        }

        foreach ($deliveredItems as $item) {
            $amount = $item->line_total;
            if ($commissionRate > 0) {
                $commission = $amount * ($commissionRate / 100);
                $amount -= $commission;
            }
            $totalEarnings += $amount;
        }

        $totalWithdrawn = SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'completed')
            ->sum('amount');

        $pendingWithdrawalAmount = SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'pending')
            ->sum('amount');

        $availableBalance = $totalEarnings - $totalWithdrawn - $pendingWithdrawalAmount;

        $settings = DB::table('settings')->first();
        $minWithdrawAmount = $settings->min_seller_withdrawal ?? 1.00;

        $methods = WithdrawalMethod::where('is_active', true)->get();

        return view('seller.withdrawals.create', compact('methods', 'seller', 'availableBalance', 'minWithdrawAmount'));
    }

    public function store(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        $settings = DB::table('settings')->first();
        $minWithdraw = $settings->min_seller_withdrawal ?? 1.00;

        $request->validate([
            'withdrawal_method_id' => 'required|exists:withdrawal_methods,id',
            'amount' => 'required|numeric|min:' . $minWithdraw,
            'payment_details' => 'required|array',
            'note' => 'nullable|string|max:500',
        ]);

        // Calculate Available Balance for Validation
        $deliveredItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->whereIn('orders.order_status', ['delivered', 'completed'])
            ->where('orders.payment_status', 'paid')
            ->select('order_items.line_total')
            ->get();

        $totalEarnings = 0;
        $commissionRate = 0;
        if ($seller->is_commission_enabled) {
            $commissionRate = $seller->commission_rate ?? 0;
        } else {
            $settings = DB::table('settings')->first();
            $commissionRate = $settings->default_seller_commission ?? 0;
        }

        foreach ($deliveredItems as $item) {
            $amount = $item->line_total;
            if ($commissionRate > 0) {
                $commission = $amount * ($commissionRate / 100);
                $amount -= $commission;
            }
            $totalEarnings += $amount;
        }

        $totalWithdrawn = SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'completed')
            ->sum('amount');

        $pendingWithdrawalAmount = SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'pending')
            ->sum('amount');

        $availableBalance = $totalEarnings - $totalWithdrawn - $pendingWithdrawalAmount;

        $method = WithdrawalMethod::findOrFail($request->withdrawal_method_id);

        // Validate amount against method limits
        if ($request->amount < $method->min_amount) {
            return back()->with('error', 'Minimum withdrawal amount is $' . number_format((float) $method->min_amount, 2));
        }

        if ($method->max_amount && $request->amount > $method->max_amount) {
            return back()->with('error', 'Maximum withdrawal amount is $' . number_format((float) $method->max_amount, 2));
        }

        // Check available balance
        if ($request->amount > $availableBalance) {
            return back()->with('error', 'Insufficient balance. Available balance: $' . number_format((float) $availableBalance, 2));
        }

        // Calculate fee and net amount
        $fee = $method->calculateFee($request->amount);
        $netAmount = $request->amount - $fee;

        DB::beginTransaction();
        try {
            // Create withdrawal request
            SellerWithdrawal::create([
                'seller_id' => $seller->id,
                'withdrawal_method_id' => $method->id,
                'amount' => $request->amount,
                'fee' => $fee,
                'net_amount' => $netAmount,
                'status' => 'pending',
                'payment_details' => $request->payment_details,
                'note' => $request->note,
            ]);

            // Update seller's pending balance
            $seller->increment('pending_balance', $request->amount);

            DB::commit();

            return redirect()->route('seller.withdrawals.index')
                ->with('success', 'Withdrawal request submitted successfully! It will be processed within ' . $method->processing_days . ' business days.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to submit withdrawal request. Please try again.');
        }
    }

    public function show($id)
    {
        $seller = Auth::guard('seller')->user();
        $withdrawal = SellerWithdrawal::where('seller_id', $seller->id)
            ->with('withdrawalMethod')
            ->findOrFail($id);

        return view('seller.withdrawals.show', compact('withdrawal'));
    }
}
