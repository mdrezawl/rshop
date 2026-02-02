<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function show($sellerId)
    {
        $seller = Seller::where('id', $sellerId)
            ->where('status', 'approved')
            ->firstOrFail();

        $products = Product::where('seller_id', $seller->id)
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        // Fetch distinct categories for this seller's products to show in sidebar
        $sellerCategories = Product::where('seller_id', $seller->id)
            ->where('status', 'active')
            ->distinct()
            ->pluck('category');

        // Fetch all categories for the main header menu
        $categories = Category::orderBy('name')->get();

        $isFollowing = false;
        if (Auth::check()) {
            $isFollowing = Auth::user()->followingSellers()->where('seller_id', $seller->id)->exists();
        }

        return view('vendor.shop', compact('seller', 'products', 'sellerCategories', 'categories', 'isFollowing'));
    }

    public function follow(Request $request, $sellerId)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'Please login to follow sellers.'], 401);
        }

        $seller = Seller::findOrFail($sellerId);
        $user = Auth::user();

        if ($user->followingSellers()->where('seller_id', $sellerId)->exists()) {
            $user->followingSellers()->detach($sellerId);
            $isFollowing = false;
            $message = 'Unfollowed successfully';
        } else {
            $user->followingSellers()->attach($sellerId);
            $isFollowing = true;
            $message = 'Followed successfully';
        }

        return response()->json([
            'status' => 'success',
            'isFollowing' => $isFollowing,
            'message' => $message
        ]);
    }
}
