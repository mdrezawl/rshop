<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (!is_feature_enabled('UserAuth', true)) {
            return redirect()->route('home')->with('info', 'Customer sign-in is currently deactivated.');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (!is_feature_enabled('UserAuth', true)) {
            return redirect()->route('home')->with('info', 'Customer sign-in is currently deactivated.');
        }

        $this->validateLogin($request);

        $guestSessionId = session()->getId();

        try {
            if (Auth::attempt($this->credentials($request), $request->filled('remember'))) {

                // Merge Cart Logic
                if ($guestSessionId) {
                    $guestCart = \App\Models\Cart::where('guest_token', $guestSessionId)->first();

                    if ($guestCart) {
                        $userCart = \App\Models\Cart::firstOrCreate(['user_id' => auth()->id()]);

                        foreach ($guestCart->items as $guestItem) {
                            $existingItem = \App\Models\CartItem::where('cart_id', $userCart->id)
                                ->where('product_id', $guestItem->product_id)
                                ->where('variant_id', $guestItem->variant_id)
                                ->first();

                            if ($existingItem) {
                                $existingItem->quantity += $guestItem->quantity;
                                $existingItem->save();
                                $guestItem->delete(); // Remove from guest cart as it's merged
                            } else {
                                $guestItem->cart_id = $userCart->id;
                                $guestItem->save();
                            }
                        }

                        // Delete the old guest cart
                        $guestCart->delete();
                    }
                }

                $request->session()->regenerate();

                return redirect()->intended(route('home'));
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
            'email' => [trans('auth.failed')],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
