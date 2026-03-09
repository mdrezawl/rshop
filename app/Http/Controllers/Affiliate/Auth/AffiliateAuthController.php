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
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'profile_image' => ['nullable', 'image', 'max:2048'],
            
            // Payment Info
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:255'],
            'routing_code' => ['nullable', 'string', 'max:255'],
            'paypal_email' => ['nullable', 'email', 'max:255'],
            'payoneer_email' => ['nullable', 'email', 'max:255'],
            
            // Address Info
            'country' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            
            'terms' => ['required', 'accepted'],
        ]);

        $username = \Illuminate\Support\Str::slug($validated['name']) . '-' . rand(1000, 9999);
        while (Affiliate::where('username', $username)->exists()) {
            $username = \Illuminate\Support\Str::slug($validated['name']) . '-' . rand(1000, 9999);
        }

        $data = [
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'bank_name' => $validated['bank_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'routing_code' => $validated['routing_code'] ?? null,
            'paypal_email' => $validated['paypal_email'] ?? null,
            'payoneer_email' => $validated['payoneer_email'] ?? null,
            'country' => $validated['country'] ?? null,
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
            'affiliate_code' => $username, // Use generated username as the unique affiliate ID/code
            'status' => 'pending', 
            'commission_rate' => 10.00, 
        ];

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('affiliates/profiles', 'public');
        }

        $affiliate = Affiliate::create($data);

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
