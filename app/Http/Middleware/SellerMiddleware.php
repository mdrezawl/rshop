<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::guard('seller')->check()) {
            return redirect()->route('seller.login')->with('error', 'Please login to access seller dashboard.');
        }

        // Check if seller is approved
        if (Auth::guard('seller')->user()->status !== 'approved') {
            Auth::guard('seller')->logout();

            return redirect()->route('seller.login')->with('error', 'Your account is not approved yet. Please wait for admin approval.');
        }

        return $next($request);
    }
}
