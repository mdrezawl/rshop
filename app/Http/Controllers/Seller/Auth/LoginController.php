<?php

namespace App\Http\Controllers\Seller\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('seller.auth.login');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        try {
            if (Auth::guard('seller')->attempt($this->credentials($request), $request->filled('remember'))) {
                $request->session()->regenerate();

                // Check if seller is approved
                if (Auth::guard('seller')->user()->status !== 'approved') {
                    Auth::guard('seller')->logout();

                    return back()->with('error', 'Your seller account is pending approval. Please wait for admin approval.');
                }

                return redirect()->intended(route('seller.dashboard'));
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Authentication service is temporarily unavailable. Please try again later.')->withInput($request->only('email', 'remember'));
        }

        return $this->sendFailedLoginResponse($request);
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
    }

    protected function credentials(Request $request)
    {
        return $request->only('email', 'password');
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => ['These credentials do not match our records.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('seller.login');
    }
}
