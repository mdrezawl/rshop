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

            // Get AI customized content for home page
            $customPage = \App\Models\Page::where('slug', 'home')->where('is_active', true)->first();
            $customContent = $customPage ? $customPage->content : null;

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

            // Build clean curated storefront catalog (priced, in-stock, valid images, excluding test fixtures)
            $cleanCatalog = Product::where('stock', '>', 0)
                ->where('price', '>', 0)
                ->with(['images', 'seller'])
                ->withCount('reviews')
                ->orderByDesc('id')
                ->get()
                ->filter(function ($p) {
                    $name = trim((string) ($p->name ?? ''));
                    if ($name === '' || preg_match('/^(test|test\s|debug|affiliate\s*test|gallery\s*test|image\s*test|large\s*payload\s*test|premium\s*multimedia\s*test|the\s*art\s*of\s*agentic\s*coding)/i', $name)) {
                        return false;
                    }
                    return $p->hasValidDisplayImage();
                })
                ->values();

            // Get hero media (auto-seed rich default hero slides from top DB products if completely empty)
            $heroMedia = HeroMedia::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if ($heroMedia->isEmpty() && HeroMedia::count() === 0) {
                try {
                    $featuredImgs = $cleanCatalog->map(fn($p) => $p->mainImage)->unique()->values();

                    HeroMedia::create([
                        'slot' => HeroMedia::SLOT_SLIDER,
                        'title' => 'Discover Quality Products at Best Prices',
                        'subtitle' => 'Featured Marketplace',
                        'description' => 'Shop verified brands, trending electronics, fashion & essentials with fast nationwide delivery.',
                        'badge_1_text' => 'Verified Sellers',
                        'badge_2_text' => 'Fast Express Delivery',
                        'link_url' => route('products.index'),
                        'image' => $featuredImgs->get(0),
                        'image_2' => $featuredImgs->get(1),
                        'image_3' => $featuredImgs->get(2),
                        'bg_color' => '#112d4e',
                        'sort_order' => 1,
                        'is_active' => true,
                    ]);

                    $heroMedia = HeroMedia::where('is_active', true)->orderBy('sort_order')->get();
                } catch (\Throwable $he) {
                    // ignore if schema differs
                }
            } elseif ($cleanCatalog->isNotEmpty()) {
                // Heal any auto-seeded HeroMedia slide whose images point to placeholder or duplicate images
                foreach ($heroMedia->where('slot', HeroMedia::SLOT_SLIDER) as $hm) {
                    $needsFix = str_contains((string) $hm->image_2, 'via.placeholder.com')
                        || str_contains((string) $hm->image, 'via.placeholder.com')
                        || ($hm->image_2 && $hm->image_3 && $hm->image_2 === $hm->image_3);
                    if ($needsFix) {
                        $featuredImgs = $cleanCatalog->map(fn($p) => $p->mainImage)->unique()->values();
                        $hm->update([
                            'image' => $featuredImgs->get(0),
                            'image_2' => $featuredImgs->get(1),
                            'image_3' => $featuredImgs->get(2),
                        ]);
                    }
                }
            }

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
                ->limit(12)
                ->pluck('brand');
                
            // Get home page sections with products (and reviews count)
            $sections = HomePageSection::with([
                'products' => function ($q) {
                    $q->with(['images', 'seller'])->withCount('reviews')->where('stock', '>', 0)->limit(24);
                },
            ])->where('is_active', true)->orderBy('sort_order')->get();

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
                            ->latest()
                            ->take(100)
                            ->get()
                            ->shuffle()
                            ->take(32);
                    }
                }
            }

            // Fallback strategy if specific recommendation is empty (or user not logged in)
            if ($onlyForYouProducts->isEmpty()) {
                $onlyForYouProducts = $cleanCatalog->shuffle()->take(32)->values();
            }

            $fallbackCatalog = $cleanCatalog;

        } catch (\Exception $e) {
            // Fallback for database errors
            $customContent = null;
            $sliderCategories = collect();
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
            $fallbackCatalog = collect();
        }

        try {
            $activeTheme = \App\Models\Theme::getActive();
        } catch (\Throwable $e) {
            $activeTheme = null;
        }

        // Load real Universal CMS content from database
        $blogPosts = collect();
        $cmsServices = collect();
        $cmsProperties = collect();
        try {
            \App\Services\UniversalCmsSeedService::ensureSeeded();
            $blogPosts = \App\Models\BlogPost::where('status', 'Published')
                ->with(['comments' => function ($q) {
                    $q->where('status', 'Approved')->latest();
                }])
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->latest()
                ->get();
            $cmsServices = \App\Models\CmsService::where('status', 'Active')->orderBy('sort_order')->latest()->get();
            $cmsProperties = \App\Models\CmsProperty::where('status', '!=', 'Sold')->latest()->get();
        } catch (\Throwable $e) {
            // Safe fallback
        }

        return view('home', compact(
            'activeTheme',
            'blogPosts',
            'cmsServices',
            'cmsProperties',
            'customContent',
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
            'onlyForYouProducts',
            'fallbackCatalog'
        ));
    }
    public function helpCenter()
    {
        $adminPage = null;
        if (auth('admin')->check()) {
            $adminPage = \App\Models\Page::where('slug', 'help-center')->first();
        }
        $page = \App\Models\Page::where('slug', 'help-center')->where('is_active', true)->first();

        // Fetch FAQs grouped by category
        $faqs = \App\Models\Faq::where('is_active', true)
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('help-center', compact('adminPage', 'page', 'faqs'));
    }

    public function helpCategory($slug)
    {
        $page = \App\Models\Page::where('slug', 'help-center-' . $slug)->first();

        if (!$page) {
            abort(404);
        }

        // We can extract icon from the hidden div if it exists, or just fallback
        preg_match('/<div data-icon=[\'"](.*?)[\'"] class=[\'"]d-none[\'"]><\/div>/', $page->content, $matches);
        $icon = $matches[1] ?? 'ℹ️';

        $data = [
            'title' => $page->title,
            'icon' => $icon,
            'content' => $page->content,
            'description' => ''
        ];

        $adminPage = null;
        $categoryPage = null;

        $pageSlug = $slug == 'returns' ? 'returns-refunds' : $slug;
        if (auth('admin')->check()) {
            $adminPage = \App\Models\Page::where('slug', $pageSlug)->first();
        }
        $categoryPage = \App\Models\Page::where('slug', $pageSlug)->where('is_active', true)->first();

        // In blade we overwrite $page with $categoryPage if it exists. Let's pass $categoryPage explicitly.
        return view('help-category', compact('data', 'page', 'adminPage', 'categoryPage'));
    }

    public function rubbyNwonye()
    {
        return view('rubby-nwonye');
    }
}
