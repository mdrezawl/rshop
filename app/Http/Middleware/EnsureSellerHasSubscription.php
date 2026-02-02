<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerHasSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $seller = Auth::guard('seller')->user();

        // If seller is logged in
        if ($seller) {
            // Check if user has active subscription
            if (!$seller->hasActiveSubscription()) {
                // Allow access to subscription routes, logout, and chat
                if (
                    !$request->routeIs('seller.subscription.*') &&
                    !$request->routeIs('seller.chat.*') &&
                    !$request->routeIs('seller.logout')
                ) {
                    return redirect()->route('seller.subscription.index')
                        ->with('warning', 'Please subscribe to a plan to continue selling. You can still access Chat Support.');
                }
            }
        }

        return $next($request);
    }
}
