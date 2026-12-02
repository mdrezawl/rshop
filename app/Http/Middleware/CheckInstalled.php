<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the application is already installed
        // We look for APP_INSTALLED=true in env or a file in storage
        $isInstalled = env('APP_INSTALLED', false) ||
            file_exists(storage_path('app/installed')) ||
            file_exists(storage_path('installed'));

        // Define routes that should be accessible during installation
        $installerRoutes = [
            'install',
            'install/requirements',
            'install/permissions',
            'install/environment',
            'install/environment/save',
            'install/database',
            'install/database/migrate',
            'install/final',
            'install/finish'
        ];

        // Current route path
        $currentPath = $request->path();

        // If NOT installed...
        if (!$isInstalled) {
            // ...and trying to access an installer route, allow it.
            if ($request->is('install') || $request->is('install/*')) {
                return $next($request);
            }

            // If pre-seeded SQLite database is present, jump directly to 1-step Admin Email/Password setup
            if (file_exists(database_path('database.sqlite')) && env('DB_CONNECTION', 'sqlite') === 'sqlite') {
                return redirect()->route('installer.admin');
            }

            // ...otherwise, redirect to installer
            return redirect()->route('installer.requirements');
        }

        // If INSTALLED...
        if ($isInstalled) {
            // ...and trying to access installer routes, redirect to home.
            if ($request->is('install') || $request->is('install/*')) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
