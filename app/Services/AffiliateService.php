<?php

namespace App\Services;

use App\Models\Affiliate;
use App\Models\AffiliateCommission;
use App\Models\Order;

class AffiliateService
{
    /**
     * Process affiliate commission for an order
     */
    public function processOrderCommission(Order $order): void
    {
        // Check if there's an affiliate code in session or cookie
        $affiliateCode = session('affiliate_code') ?? request()->cookie('affiliate_code');

        if (!$affiliateCode) {
            return;
        }

        // Find the affiliate
        $affiliate = Affiliate::where('affiliate_code', $affiliateCode)
            ->where('status', 'active')
            ->first();

        if (!$affiliate) {
            return;
        }

        // Don't allow affiliates to earn commission on their own orders
        if ($affiliate->email === $order->user->email) {
            return;
        }

        // Update order with affiliate information
        $order->update([
            'affiliate_id' => $affiliate->id,
            'affiliate_code' => $affiliateCode,
        ]);

        // Calculate commission for each product in the order
        foreach ($order->items as $item) {
            $commissionAmount = ($item->line_total * $affiliate->commission_rate) / 100;

            // Create commission record
            AffiliateCommission::create([
                'affiliate_id' => $affiliate->id,
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'order_amount' => $item->line_total,
                'commission_rate' => $affiliate->commission_rate,
                'commission_amount' => $commissionAmount,
                'status' => 'pending', // Will be approved when order is confirmed
            ]);
        }

        // Increment conversion count
        $affiliate->incrementConversions();

        // Clear affiliate code from session (optional - you might want to keep it for repeat purchases)
        // session()->forget('affiliate_code');
    }

    /**
     * Approve commissions when order is confirmed
     */
    public function approveOrderCommissions(Order $order): void
    {
        $commissions = AffiliateCommission::where('order_id', $order->id)
            ->where('status', 'pending')
            ->get();

        foreach ($commissions as $commission) {
            $commission->approve();

            // Add to affiliate earnings
            $commission->affiliate->addEarnings($commission->commission_amount, 'pending');
        }
    }

    /**
     * Cancel commissions when order is cancelled
     */
    public function cancelOrderCommissions(Order $order): void
    {
        $commissions = AffiliateCommission::where('order_id', $order->id)
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        foreach ($commissions as $commission) {
            // Deduct from affiliate earnings if already added
            if ($commission->status === 'approved') {
                $commission->affiliate->decrement('total_earnings', $commission->commission_amount);
                $commission->affiliate->decrement('pending_earnings', $commission->commission_amount);
            }

            $commission->cancel();
        }
    }
}
