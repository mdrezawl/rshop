<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserAccountController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login');
            }
            $tab = $request->get('tab', 'dashboard');

            // Initialize variables with defaults
            $stats = ['total_orders' => 0, 'total_spent' => 0, 'pending_cnt' => 0, 'delivered_cnt' => 0];
            $orders = collect();
            $allOrders = collect(); // We will use pagination for this
            $addresses = collect();
            $wishlistItems = collect();
            $followedSellers = collect();
            $downloadableItems = collect();

            // Conditional Fetching based on Tab
            if ($tab == 'dashboard') {
                $stats = [
                    'total_orders' => $user->orders()->count(),
                    'total_spent' => $user->orders()->where('payment_status', 'paid')->sum('total_price'),
                    'pending_cnt' => $user->orders()->where('order_status', 'pending')->count(),
                    'delivered_cnt' => $user->orders()->where('order_status', 'delivered')->count(),
                ];
                $orders = $user->orders()->with('items')->orderBy('created_at', 'desc')->limit(5)->get();
            } elseif ($tab == 'orders') {
                $allOrders = $user->orders()->with('items')->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());
            } elseif ($tab == 'addresses') {
                $addresses = $user->addresses()->orderBy('created_at', 'desc')->get();
            } elseif ($tab == 'wishlist') {
                $wishlist = $user->wishlist;
                $wishlistItems = $wishlist ? $wishlist->items()->with('product')->orderBy('created_at', 'desc')->get() : collect();
            } elseif ($tab == 'following') {
                $followedSellers = $user->followingSellers()->paginate(12)->appends($request->query());
            } elseif ($tab == 'downloads') {
                $downloadableItems = \App\Models\OrderItem::whereHas('order', function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->whereIn('order_status', ['delivered', 'completed']);
                })->whereHas('product', function ($query) {
                    $query->whereIn('product_type', ['digital', 'subscription']);
                })->with(['product.files', 'order'])->paginate(10)->appends($request->query());
            }

        } catch (\Exception $e) {
            $user = Auth::user() ?: new \App\Models\User(['name' => 'Guest']);
            $tab = $request->get('tab', 'dashboard');
            // Defaults are already set above, but to be safe in catch block if error occurred before init:
            if (!isset($stats)) {
                $stats = ['total_orders' => 0, 'total_spent' => 0, 'pending_cnt' => 0, 'delivered_cnt' => 0];
            }
            if (!isset($orders)) {
                $orders = collect();
            }
            if (!isset($allOrders)) {
                $allOrders = collect();
            }
            if (!isset($addresses)) {
                $addresses = collect();
            }
            if (!isset($wishlistItems)) {
                $wishlistItems = collect();
            }
            if (!isset($followedSellers)) {
                $followedSellers = collect();
            }
            if (!isset($downloadableItems)) {
                $downloadableItems = collect();
            }
        }

        return view('account', compact(
            'tab',
            'stats',
            'orders',
            'allOrders',
            'addresses',
            'wishlistItems',
            'followedSellers',
            'downloadableItems'
        ));
    }

    public function updateProfile(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                return redirect()->route('account.index', ['tab' => 'profile'])
                    ->withErrors($validator)
                    ->withInput();
            }

            Auth::user()->update([
                'name' => $request->name,
                'phone' => $request->phone,
            ]);

            return redirect()->route('account.index', ['tab' => 'profile'])
                ->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not update profile. ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'old_password' => 'required',
                'new_password' => 'required|string|min:8|different:old_password',
                'repeat_password' => 'required|same:new_password',
            ]);

            if ($validator->fails()) {
                return redirect()->route('account.index', ['tab' => 'password'])
                    ->withErrors($validator)
                    ->withInput();
            }

            $user = Auth::user();

            if (!Hash::check($request->old_password, $user->password)) {
                return redirect()->route('account.index', ['tab' => 'password'])
                    ->with('error', 'Old password is incorrect.')
                    ->withInput();
            }

            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            return redirect()->route('account.index', ['tab' => 'password'])
                ->with('success', 'Password changed successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not update password. ' . $e->getMessage());
        }
    }

    public function storeAddress(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'addr_name' => 'required|string|max:255',
                'addr_phone' => 'required|string|max:20',
                'addr_line1' => 'required|string|max:500',
                'addr_line2' => 'nullable|string|max:500',
                'addr_city' => 'required|string|max:100',
                'addr_state' => 'nullable|string|max:100',
                'addr_postcode' => 'nullable|string|max:20',
                'addr_country' => 'nullable|string|max:100',
            ]);

            if ($validator->fails()) {
                return redirect()->route('account.index', ['tab' => 'addresses'])
                    ->withErrors($validator)
                    ->withInput();
            }

            Auth::user()->addresses()->create([
                'name' => $request->addr_name,
                'phone' => $request->addr_phone,
                'line1' => $request->addr_line1,
                'line2' => $request->addr_line2,
                'city' => $request->addr_city,
                'state' => $request->addr_state,
                'postcode' => $request->addr_postcode,
                'country' => $request->addr_country ?: 'Bangladesh',
            ]);

            return redirect()->route('account.index', ['tab' => 'addresses'])
                ->with('success', 'Address added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not save address. ' . $e->getMessage());
        }
    }

    public function deleteAddress($id)
    {
        try {
            $address = Auth::user()->addresses()->findOrFail($id);
            $address->delete();

            return redirect()->route('account.index', ['tab' => 'addresses'])
                ->with('success', 'Address deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not delete address.');
        }
    }

    // Generic update method for PUT /account route
    public function update(Request $request)
    {
        try {
            return $this->index($request);
        } catch (\Exception $e) {
            return redirect()->route('home');
        }
    }
}
