<?php

namespace App\Http\Middleware;

use App\Models\Product;
use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LogVisit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ignore admin, api, debug bar, storage, etc.
        // Also skip installer routes and if not installed
        if (
            $request->is('admin*', 'api*', '_debugbar*', 'storage*', 'livewire*', 'install*') ||
            (!env('APP_INSTALLED', false) && !file_exists(storage_path('app/installed')) && !file_exists(storage_path('installed')))
        ) {
            return $next($request);
        }

        // Only log GET requests to avoid duplicate logging on post/ajax
        if (!$request->isMethod('GET')) {
            return $next($request);
        }

        try {
            // Log visit to Visits table
            Visit::create([
                'ip_address' => $request->ip(),
                'url' => $request->fullUrl(),
                'referer' => $request->header('referer'),
                'user_agent' => $request->header('User-Agent'),
                'user_id' => Auth::id(),
                'session_id' => Session::getId(),
            ]);

            // If it is a product page, increment view count
            if ($request->routeIs('product.show')) {
                // Assuming route parameter is 'slug' or 'id'
                $slug = $request->route('slug');
                if ($slug) {
                    Product::where('slug', $slug)->increment('views');
                }
            }

        } catch (\Exception $e) {
            // Fail silently to not impact user experience
        }

        return $next($request);
    }
}
