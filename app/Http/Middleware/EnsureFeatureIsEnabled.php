<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureFeatureIsEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $feature
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $feature)
    {
        if (!is_feature_enabled($feature)) {
            $featureNames = [
                'ShippingMatrix' => 'Delivery Companies & Courier API Hub',
                'MultiVendor' => 'Multi-Vendor Marketplace (Seller System)',
                'Subscription' => 'Seller Subscriptions & Plans',
                'Affiliate' => 'Affiliate & Referral Partner Network',
                'LiveChat' => 'Real-Time Customer Live Chat',
                'CouponSystem' => 'Coupons, Promo Codes & Discounts',
                'FlashSales' => 'Flash Deals & Campaigns',
                'ProductReviews' => 'Customer Product Reviews',
                'SupportTickets' => 'Helpdesk & Support Tickets',
                'SeoEngine' => 'SEO & Meta OpenGraph Manager',
                'AiShopDesigner' => 'AI Storefront & Page Builder',
                'CustomerWallet' => 'Customer Wallet',
                'WishlistSystem' => 'Customer Wishlist',
                'ProductCompare' => 'Product Comparison System',
            ];

            $displayName = $featureNames[$feature] ?? $feature;

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "The '{$displayName}' plugin is currently deactivated.",
                ], 403);
            }

            return redirect()->route('admin.plugins.index')->with(
                'error',
                "The '{$displayName}' feature is currently deactivated. You can activate it anytime from Plugins & Features."
            );
        }

        return $next($request);
    }
}
