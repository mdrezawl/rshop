<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an admin login request.
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        try {
            // Attempt to log in using the "admin" guard.
            if (Auth::guard('admin')->attempt($this->credentials($request), $request->filled('remember'))) {
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Authentication service is temporarily unavailable.')->withInput($request->only('email', 'remember'));
        }

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Validate the admin login request.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
    }

    /**
     * Get the needed authentication credentials from the request.
     */
    protected function credentials(Request $request)
    {
        return $request->only('email', 'password');
    }

    /**
     * Throw a validation exception with a generic failed login message.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
        ]);
    }

    /**
     * Log the admin out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
