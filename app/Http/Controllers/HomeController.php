<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FlashSale;
use App\Models\HeroMedia;
use App\Models\HomePageSection;
use App\Models\Popup;
use App\Models\Product;
use App\Models\Setting;
use App\Models\UserPopupView;
use App\Models\Cart;
use App\Models\Wishlist;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Get settings
            $settings = Setting::getInstance();

            // Get active popup
            $popup = Popup::where('is_active', true)->latest()->first();
            $showPopup = false;

            if ($popup) {
                if (auth()->check()) {
                    $hasViewed = UserPopupView::where('user_id', auth()->id())
                        ->where('popup_id', $popup->id)
                        ->where('viewed_at', '>=', now()->subHours(24))
                        ->exists();
                    $showPopup = !$hasViewed;
                } else {
                    $showPopup = !session()->has('popup_viewed_' . $popup->id);
                }
            }

            // Get hero media
            $heroMedia = HeroMedia::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $sliderImages = $heroMedia->where('slot', HeroMedia::SLOT_SLIDER);
            $leftBanners = $heroMedia->where('slot', HeroMedia::SLOT_LEFT);
            $centerSlides = $heroMedia->where('slot', HeroMedia::SLOT_CENTER);
            $rightBanners = $heroMedia->where('slot', HeroMedia::SLOT_RIGHT);

            // Get categories
            $categories = Category::where('is_menu', true)->orderBy('name')->get();
            $headerCategories = Category::where('is_header', true)->orderBy('name')->get();
            $sliderCategories = Category::where('is_under_slider', true)->orderBy('name')->get();

            // Get flash sale
            $flashSale = FlashSale::active()->first();
            $flashSaleProducts = collect();

            if ($flashSale) {
                $flashSaleProducts = $flashSale->products()
                    ->with('images')
                    ->where('stock', '>', 0)
                    ->latest()
                    ->limit(6)
                    ->get();
            }

            // Get new arrivals
            $newArrivalProducts = Product::where('stock', '>', 0)
                ->with('images')
                ->latest()
                ->limit(4)
                ->get();

            // Get shop today products
            $shopTodayProducts = Product::where('stock', '>', 0)
                ->with('images')
                ->latest()
                ->limit(12)
                ->get();

            // Get brands
            $brands = Product::whereNotNull('brand')
                ->where('brand', '!=', '')
                ->distinct()
                ->pluck('brand')
                ->take(12);
            // Get home page sections with products
            $sections = HomePageSection::with([
                'products' => function ($q) {
                    $q->with(['images', 'seller'])->where('stock', '>', 0)->limit(20);
                },
            ])->where('is_active', true)->get()->keyBy('identifier');

            // Only For You - Personalized Recommendations
            $onlyForYouProducts = collect();
            if (auth()->check()) {
                $userId = auth()->id();

                // Get Product IDs from Wishlist
                $wishlistProductIds = Wishlist::where('user_id', $userId)
                    ->with('items')
                    ->get()
                    ->pluck('items')
                    ->flatten()
                    ->pluck('product_id');

                // Get Product IDs from Cart
                $cartProductIds = Cart::where('user_id', $userId)
                    ->with('items')
                    ->get()
                    ->pluck('items')
                    ->flatten()
                    ->pluck('product_id');

                $interactedProductIds = $wishlistProductIds->concat($cartProductIds)->unique();

                if ($interactedProductIds->isNotEmpty()) {
                    // Find categories of interacted products
                    // We use the pivot table directly or relation to avoid N+1 if we loaded products
                    // But we have IDs. Let's query category IDs associated with these products.

                    // Assuming 'product_categories' table exists as per Product model
                    $relatedCategoryIds = \DB::table('product_categories')
                        ->whereIn('product_id', $interactedProductIds)
                        ->pluck('category_id')
                        ->unique();

                    if ($relatedCategoryIds->isNotEmpty()) {
                        $onlyForYouProducts = Product::where('stock', '>', 0)
                            ->whereHas('categories', function ($q) use ($relatedCategoryIds) {
                                $q->whereIn('categories.id', $relatedCategoryIds);
                            })
                            ->whereNotIn('id', $interactedProductIds) // Exclude products they already liked/carted
                            ->with('images')
                            ->inRandomOrder()
                            ->limit(32)
                            ->get();
                    }
                }
            }

            // Fallback strategy if specific recommendation is empty (or user not logged in)
            // User requested "Only For You", so ideally it should be specific. 
            // If empty, we can show "Trending" or "Random" as "Only For You" (simulated personalization)
            if ($onlyForYouProducts->isEmpty()) {
                $onlyForYouProducts = Product::where('stock', '>', 0)
                    ->with('images')
                    ->inRandomOrder()
                    ->limit(32)
                    ->get();
            }

        } catch (\Exception $e) {
            // Fallback for database errors
            $settings = new Setting;
            $popup = null;
            $showPopup = false;
            $heroMedia = collect();
            $sliderImages = collect();
            $leftBanners = collect();
            $centerSlides = collect();
            $rightBanners = collect();
            $categories = collect();
            $headerCategories = collect();
            $flashSale = null;
            $flashSaleProducts = collect();
            $newArrivalProducts = collect();
            $shopTodayProducts = collect();
            $brands = collect();
            $brands = collect();
            $sections = collect();
            $onlyForYouProducts = collect();
        }

        return view('home', compact(
            'settings',
            'popup',
            'showPopup',
            'heroMedia',
            'sliderImages',
            'leftBanners',
            'centerSlides',
            'rightBanners',
            'categories',
            'headerCategories',
            'flashSale',
            'flashSaleProducts',
            'newArrivalProducts',
            'shopTodayProducts',
            'brands',
            'sections',
            'sliderCategories',
            'onlyForYouProducts'
        ));
    }
}
