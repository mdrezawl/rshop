<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $seller = Auth::guard('seller')->user();

        return view('seller.profile.edit', compact('seller'));
    }

    public function update(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        $request->validate([
            'shop_name' => 'required|string|max:255',
            'email' => 'required|email|unique:sellers,email,'.$seller->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'shop_name' => $request->shop_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'description' => $request->description,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $seller->update($data);

        return redirect()->back()
            ->with('success', 'Profile updated successfully!');
    }
}
