<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Seller;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? now()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');

        // Stats
        $totalSales = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->sum('total_price');

        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        $totalSellers = Seller::count();
        $totalUsers = User::count();
        $totalProducts = Product::count();

        $monthlySales = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('total_price');

        $weeklySales = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(7))
            ->sum('total_price');

        $dailySales = Order::where('payment_status', 'paid')
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_price');

        $completedOrders = Order::whereIn('order_status', ['delivered', 'completed'])
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        $pendingOrders = Order::whereIn('order_status', ['pending', 'processing'])
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        // New Metrics
        $activeOrders = Order::whereIn('order_status', ['pending', 'processing', 'picked', 'shipped'])
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        $cancelledOrders = Order::where('order_status', 'cancelled')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        $sellerOrders = Order::whereNotNull('seller_id')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        // Recalculate Seller Stats (Admin Earnings from Sellers)
        $deliveredSellerItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('sellers', 'products.seller_id', '=', 'sellers.id')
            ->whereNotNull('products.seller_id')
            ->where('orders.order_status', 'delivered') // Only count delivered for earnings
            ->whereBetween('orders.created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select(
                'order_items.line_total',
                'sellers.id as seller_id',
                'sellers.is_commission_enabled',
                'sellers.commission_rate'
            )
            ->get();

        $totalSellerSales = 0;
        $totalSellerEarnings = 0; // This is Admin's commission from sellers
        $globalCommissionSetting = DB::table('settings')->value('default_seller_commission') ?? 0;

        foreach ($deliveredSellerItems as $item) {
            $amount = $item->line_total;
            $totalSellerSales += $amount;

            // Determine commission rate for this specific item's seller
            $rate = 0;
            if ($item->is_commission_enabled) {
                $rate = $item->commission_rate ?? 0;
            } else {
                $rate = $globalCommissionSetting;
            }

            if ($rate > 0) {
                $commission = $amount * ($rate / 100);
                $totalSellerEarnings += $commission;
            }
        }

        $pendingSellerOrders = Order::whereNotNull('seller_id') // This might need refinement if orders have mixed items, but keeping simple for now
            // Better: Count orders that HAVE seller items
            ->whereHas('items.product', function ($q) {
                $q->whereNotNull('seller_id');
            })
            ->where('order_status', 'pending')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->count();

        // Real Visitors from database
        $visitors = Visit::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->count();

        // Top Products by Order Items
        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->limit(5)
            ->get();

        // Most Viewed Products
        $mostViewedProducts = Product::where('status', 'active')
            ->orderBy('views', 'desc')
            ->take(8)
            ->get();

        // Recent Reviews
        $recentReviews = Review::with(['user', 'product'])
            ->latest()
            ->limit(5)
            ->get();

        // Best selling products
        $bestSelling = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->with('product')
            ->get()
            ->groupBy('product_id')
            ->map(function ($items) {
                return [
                    'product' => $items->first()->product,
                    'sold' => $items->sum('quantity'),
                ];
            })
            ->sortByDesc('sold')
            ->take(8);

        // Low stock products
        $lowStock = Product::where('stock', '<', 5)
            ->orderBy('stock')
            ->limit(6)
            ->get();

        // Recent orders
        $recentOrders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->with(['user', 'product'])
            ->latest()
            ->limit(6)
            ->get();

        // Sales data for chart
        $salesData = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->orderBy('date')
            ->get();

        $dates = $salesData->pluck('date');
        $sales = $salesData->pluck('total');

        // Cart Activity (Users with items in cart)
        $cartActivity = \App\Models\Cart::has('items')
            ->with([
                'user' => function ($query) {
                    $query->withCount([
                        'orders',
                        'orders as completed_orders_count' => function ($q) {
                            $q->whereIn('order_status', ['delivered', 'completed']);
                        },
                        'orders as cancelled_orders_count' => function ($q) {
                            $q->where('order_status', 'cancelled');
                        },
                    ]);
                },
                'items.product',
                'items',
            ])
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Active Theme & Archetype Context for Adaptive Dashboard
        try {
            $activeTheme = \App\Models\Theme::getActive();
            $allThemes = \App\Models\Theme::all();
        } catch (\Throwable $e) {
            $activeTheme = null;
            $allThemes = collect();
        }
        $activeArchetype = $activeTheme ? $activeTheme->archetype : 'ecommerce';

        // Real E-Commerce Sales Month-over-Month Growth %
        $thisMonthSales = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('total_price');
        $lastMonthSales = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->sum('total_price');
        $salesGrowthPercent = $lastMonthSales > 0
            ? round((($thisMonthSales - $lastMonthSales) / $lastMonthSales) * 100, 1)
            : ($thisMonthSales > 0 ? 100 : 0);

        // Real Universal CMS Data from Database (Zero Hardcoded Demo Arrays)
        \App\Services\UniversalCmsSeedService::ensureSeeded();

        $allInquiries = \App\Models\CmsInquiry::latest()->get();
        $inquiriesData = $activeArchetype === 'business'
            ? \App\Models\CmsInquiry::whereIn('archetype', ['business', 'general'])->latest()->take(6)->get()
            : ($activeArchetype === 'blog'
                ? \App\Models\CmsInquiry::whereIn('archetype', ['blog', 'general'])->latest()->take(6)->get()
                : \App\Models\CmsInquiry::where('archetype', 'custom')->latest()->take(6)->get());

        $newInquiriesCount = \App\Models\CmsInquiry::where('status', 'New')->count();
        $businessNewInquiriesCount = \App\Models\CmsInquiry::whereIn('archetype', ['business', 'general'])->where('status', 'New')->count();
        $businessTotalInquiriesCount = \App\Models\CmsInquiry::whereIn('archetype', ['business', 'general'])->count();

        $propertiesData = \App\Models\CmsProperty::latest()->take(6)->get();
        $activePropertiesCount = \App\Models\CmsProperty::where('status', '!=', 'Sold')->count();
        $portfolioAssetValue = \App\Models\CmsProperty::where('status', '!=', 'Sold')->sum('price');
        $propertyTourBookingsCount = \App\Models\CmsInquiry::where('archetype', 'custom')->count();
        $propertyVipLeadsCount = \App\Models\CmsInquiry::where('archetype', 'custom')->where('status', 'New')->count();

        $blogsData = \App\Models\BlogPost::withCount('comments')->orderByDesc('published_at')->latest()->take(6)->get();
        $publishedArticlesCount = \App\Models\BlogPost::where('status', 'Published')->count();
        $draftArticlesCount = \App\Models\BlogPost::where('status', 'Draft')->count();
        $totalArticleViews = \App\Models\BlogPost::sum('views');
        $readerCommentsCount = \App\Models\BlogComment::count();
        $latestCommentsData = \App\Models\BlogComment::with('post')->latest()->take(5)->get();
        $averageReadTime = round(\App\Models\BlogPost::where('status', 'Published')->avg('read_minutes') ?? 0, 1);
        $newsletterSubscribersCount = \App\Models\NewsletterSubscriber::where('status', 'Subscribed')->count();

        $servicesData = \App\Models\CmsService::where('status', 'Active')->orderBy('sort_order')->latest()->get();
        $approvedReviewAvg = round(\App\Models\Review::avg('rating') ?? 0, 1);
        $approvedReviewsCount = \App\Models\Review::count();

        return view('admin.dashboard', compact(
            'activeTheme',
            'allThemes',
            'activeArchetype',
            'salesGrowthPercent',
            'inquiriesData',
            'allInquiries',
            'newInquiriesCount',
            'businessNewInquiriesCount',
            'businessTotalInquiriesCount',
            'propertiesData',
            'activePropertiesCount',
            'portfolioAssetValue',
            'propertyTourBookingsCount',
            'propertyVipLeadsCount',
            'blogsData',
            'publishedArticlesCount',
            'draftArticlesCount',
            'totalArticleViews',
            'readerCommentsCount',
            'latestCommentsData',
            'averageReadTime',
            'newsletterSubscribersCount',
            'servicesData',
            'approvedReviewAvg',
            'approvedReviewsCount',
            'startDate',
            'endDate',
            'totalSales',
            'totalOrders',
            'totalSellers',
            'totalUsers',
            'totalProducts',
            'monthlySales',
            'weeklySales',
            'dailySales',
            'completedOrders',
            'pendingOrders',
            'activeOrders',
            'cancelledOrders',
            'sellerOrders',
            'visitors',
            'bestSelling',
            'topProducts',
            'recentReviews',
            'lowStock',
            'recentOrders',
            'cartActivity',
            'dates',
            'sales',
            'mostViewedProducts',
            'totalSellerSales',
            'totalSellerEarnings',
            'pendingSellerOrders'
        ));
    }

    public function analytics(Request $request)
    {
        $startDate = $request->start_date ?? now()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');

        // Visitor Sources (Referers)
        $sources = Visit::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('referer', DB::raw('count(*) as total'))
            ->groupBy('referer')
            ->orderByDesc('total')
            ->limit(20)
            ->get()
            ->map(function ($visit) {
                // Parse domain from referer
                if (empty($visit->referer)) {
                    $visit->domain = 'Direct / Unknown';
                } else {
                    $parsed = parse_url($visit->referer);
                    $visit->domain = $parsed['host'] ?? 'Unknown';
                }

                return $visit;
            });

        // Top Pages
        // Group by URL, but maybe strip query params for cleaner view?
        // For simplicity, grouping by full URL for now
        $topPages = Visit::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('url', DB::raw('count(*) as visits'))
            ->groupBy('url')
            ->orderByDesc('visits')
            ->limit(20)
            ->get();

        return view('admin.analytics', compact('sources', 'topPages', 'startDate', 'endDate'));
    }
}
