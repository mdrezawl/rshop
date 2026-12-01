<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RedirectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for admin/assets/api/livewire routes to avoid loops or breaking dashboard
        // Also skip installer routes and if not installed
        if (
            $request->is('admin*', 'storage*', 'livewire*', 'api*', 'install*') ||
            (!env('APP_INSTALLED', false) && !file_exists(storage_path('app/installed')) && !file_exists(storage_path('installed')))
        ) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/');

        try {
            // Cache lookups for performance
            $redirect = Cache::remember("redirect:{$path}", 60 * 60, function () use ($path) {
                return Redirect::where('from_path', $path)
                    ->where('enabled', true)
                    ->first();
            });

            if ($redirect) {
                // Increment hits asynchronously or directly
                // We'll do it directly but catch exceptions to not break flow if DB is busy
                try {
                    $redirect->increment('hits_count');
                    $redirect->update(['last_hit_at' => now()]);
                } catch (\Exception $e) {
                    // log error but continue
                }

                return redirect($redirect->to_url, (int) $redirect->type);
            }
        } catch (\Exception $e) {
            // If DB connection fails (common during install), just continue to the next middleware
            return $next($request);
        }

        return $next($request);
    }
}
