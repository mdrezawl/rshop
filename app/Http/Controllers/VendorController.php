<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Seller;
use App\Models\SellerBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function show(Request $request, $sellerId)
    {
        $seller = Seller::with('shopSetting')->where('id', $sellerId)
            ->where('status', 'approved')
            ->firstOrFail();

        // Product query builder
        $query = Product::where('seller_id', $seller->id)
            ->where('status', 'active');

        // Search within shop
        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', $searchTerm)
                  ->orWhere('description', 'LIKE', $searchTerm)
                  ->orWhere('short_description', 'LIKE', $searchTerm);
            });
        }

        // Category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', floatval($request->min_price));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', floatval($request->max_price));
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'best_selling':
                // Join or subquery with order_items or order by sales count
                $query->withCount(['orderItems as total_sold' => function ($q) {
                    $q->select(DB::raw('coalesce(sum(quantity), 0)'));
                }])->orderByDesc('total_sold')->orderByDesc('id');
                break;

            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'top_rated':
                $query->withAvg('reviews', 'rating')
                      ->orderByDesc('reviews_avg_rating');
                break;

            case 'oldest':
                $query->orderBy('id', 'asc');
                break;

            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        // Fetch distinct categories with count for this seller
        $sellerCategories = Product::where('seller_id', $seller->id)
            ->where('status', 'active')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $totalProductCount = Product::where('seller_id', $seller->id)->where('status', 'active')->count();

        // Fetch Active Banners for this seller
        $banners = SellerBanner::where('seller_id', $seller->id)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        // Fetch Active Coupons for this seller
        $coupons = Coupon::where('seller_id', $seller->id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->get();

        // Global Categories for Navigation
        $categories = Category::orderBy('name')->get();

        $isFollowing = false;
        if (Auth::check()) {
            $isFollowing = Auth::user()->followingSellers()->where('seller_id', $seller->id)->exists();
        }

        return view('vendor.shop', compact(
            'seller',
            'products',
            'sellerCategories',
            'totalProductCount',
            'banners',
            'coupons',
            'categories',
            'isFollowing',
            'sort'
        ));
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
