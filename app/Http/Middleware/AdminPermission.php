<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        if (! auth()->guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $admin = auth()->guard('admin')->user();

        // Super Admin has all permissions
        if ($admin->is_super_admin) {
            return $next($request);
        }

        // Check if admin has specific permission
        // Permission format usually "module_name"
        // In DB permissions is likely a simple array or key-value like ['orders' => true]
        // Model logic says: isset($this->permissions[$permission]) && $this->permissions[$permission]

        // Let's assume permissions are stored as array of strings in JSON e.g. ["orders", "products"]
        // OR key value e.g. {"orders": true}
        // The model implementation: isset($this->permissions[$permission]) && $this->permissions[$permission] implies key-value.

        if ($admin->hasPermission($permission)) {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}
