<?php

namespace App\Http\Controllers\Affiliate\Auth;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AffiliateAuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        if (Auth::guard('affiliate')->check()) {
            return redirect()->route('affiliate.dashboard');
        }

        return view('affiliate.auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('affiliate')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Check if affiliate is active
            $affiliate = Auth::guard('affiliate')->user();
            if ($affiliate->status !== 'active') {
                Auth::guard('affiliate')->logout();
                return back()->withErrors([
                    'email' => 'Your affiliate account is not active. Please contact support.',
                ]);
            }

            return redirect()->intended(route('affiliate.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form
     */
    public function showRegisterForm()
    {
        if (Auth::guard('affiliate')->check()) {
            return redirect()->route('affiliate.dashboard');
        }

        return view('affiliate.auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:affiliates'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'payment_details' => ['nullable', 'string'],
            'terms' => ['required', 'accepted'],
        ]);

        $affiliate = Affiliate::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'payment_details' => $validated['payment_details'] ?? null,
            'status' => 'pending', // Pending admin approval
            'commission_rate' => 10.00, // Default 10%
        ]);

        // Auto-login after registration
        Auth::guard('affiliate')->login($affiliate);

        return redirect()->route('affiliate.dashboard')->with('success', 'Your affiliate account has been created! Please wait for admin approval.');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::guard('affiliate')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('affiliate.login');
    }
}
