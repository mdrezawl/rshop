<?php

namespace App\Http\Controllers;

class WishlistController extends Controller
{
    public function index()
    {
        try {
            if (!auth()->check()) {
                // For guests, we could use session, but let's redirect to login for now
                // or just show an empty wishlist.
                $products = collect();

                return view('wishlist', compact('products'));
            }

            $user = auth()->user();
            $wishlist = \App\Models\Wishlist::firstOrCreate(
                ['user_id' => $user->id],
                ['name' => 'Default Wishlist']
            );

            $products = \App\Models\Product::whereIn('id', $wishlist->items->pluck('product_id'))
                ->with('images')
                ->get();

        } catch (\Exception $e) {
            $products = collect();
        }

        return view('wishlist', compact('products'));
    }

    public function add($productId)
    {
        try {
            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to add items to your wishlist.',
                ], 401);
            }

            $user = auth()->user();
            $wishlist = \App\Models\Wishlist::firstOrCreate(
                ['user_id' => $user->id],
                ['name' => 'Default Wishlist']
            );

            $exists = \App\Models\WishlistItem::where('wishlist_id', $wishlist->id)
                ->where('product_id', $productId)
                ->exists();

            $wasAdded = false;
            if (!$exists) {
                \App\Models\WishlistItem::create([
                    'wishlist_id' => $wishlist->id,
                    'product_id' => $productId,
                ]);
                $wasAdded = true;
            }

            return response()->json([
                'success' => true,
                'message' => $wasAdded ? 'Product added to wishlist!' : 'Product is already in your wishlist',
                'was_added' => $wasAdded,
                'count' => $wishlist->items()->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not add to wishlist. ' . $e->getMessage(),
            ], 500);
        }
    }

    public function remove($productId)
    {
        try {
            if (!auth()->check()) {
                return back()->with('error', 'Please login first.');
            }

            $user = auth()->user();
            $wishlist = \App\Models\Wishlist::where('user_id', $user->id)->first();

            if ($wishlist) {
                \App\Models\WishlistItem::where('wishlist_id', $wishlist->id)
                    ->where('product_id', $productId)
                    ->delete();
            }

            return back()->with('success', 'Product removed from wishlist.');

        } catch (\Exception $e) {
            return back()->with('error', 'Could not remove item from wishlist.');
        }
    }
}
