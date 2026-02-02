<?php

namespace App\Http\Middleware;

use App\Models\Affiliate;
use App\Models\AffiliateClick;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAffiliateClick
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if there's an affiliate code in the request
        if ($request->has('ref')) {
            $affiliateCode = $request->get('ref');

            // Find the affiliate
            $affiliate = Affiliate::where('affiliate_code', $affiliateCode)
                ->where('status', 'active')
                ->first();

            if ($affiliate) {
                // Store affiliate code in session and cookie for 30 days
                session(['affiliate_code' => $affiliateCode]);
                \Illuminate\Support\Facades\Cookie::queue('affiliate_code', $affiliateCode, 60 * 24 * 30);

                // Track the click
                AffiliateClick::create([
                    'affiliate_id' => $affiliate->id,
                    'product_id' => $this->getProductIdFromRequest($request),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'referrer' => $request->header('referer'),
                    'clicked_at' => now(),
                ]);

                // Increment click count
                $affiliate->incrementClicks();
            }
        }

        return $next($request);
    }

    /**
     * Try to extract product ID from the request
     */
    private function getProductIdFromRequest(Request $request): ?int
    {
        // If it's a product page, try to get the product ID
        if ($request->route() && $request->route()->getName() === 'product.show') {
            $slug = $request->route('slug');
            if ($slug) {
                $product = \App\Models\Product::where('slug', $slug)->first();
                return $product ? $product->id : null;
            }
        }

        return null;
    }
}
