<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// Temporary Fix for Storage Link and APP_URL online
Route::get('/fix-storage', function () {
    // 1. Create storage link
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    $output = "1. Storage Link Attempted.<br>";

    // 2. Fix APP_URL in .env if it's localhost
    $envPath = base_path('.env');
    if (file_exists($envPath)) {
        $content = file_get_contents($envPath);
        $currentUrl = env('APP_URL');
        
        // If it's localhost or IP, try to guess from request
        if (str_contains($currentUrl, '127.0.0.1') || str_contains($currentUrl, 'localhost')) {
            $actualUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
            $newContent = preg_replace('/^APP_URL=(.*)$/m', "APP_URL=" . $actualUrl, $content);
            file_put_contents($envPath, $newContent);
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            $output .= "2. APP_URL updated from $currentUrl to $actualUrl.<br>";
        } else {
            $output .= "2. APP_URL looks fine: $currentUrl<br>";
        }
    }

    return $output . "<br>All fixes attempted. Please reload your homepage.";
});

// Installer Routes (Disabled - Application is installed)
// Installer Routes
Route::group(['prefix' => 'install', 'as' => 'installer.'], function () {
    Route::get('/', function () {
        return redirect()->route('installer.requirements');
    });
    Route::get('/requirements', [App\Http\Controllers\InstallerController::class, 'requirements'])->name('requirements');
    Route::get('/environment', [App\Http\Controllers\InstallerController::class, 'environment'])->name('environment');
    Route::post('/environment/save', [App\Http\Controllers\InstallerController::class, 'saveEnvironment'])->name('environment.save');
    Route::get('/database', [App\Http\Controllers\InstallerController::class, 'database'])->name('database');
    Route::post('/database/migrate', [App\Http\Controllers\InstallerController::class, 'migrateDatabase'])->name('database.migrate');
    Route::get('/admin', [App\Http\Controllers\InstallerController::class, 'adminSetup'])->name('admin');
    Route::post('/admin', [App\Http\Controllers\InstallerController::class, 'saveAdmin'])->name('admin.save');
});

// Home Page
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/support-ticket-store', [App\Http\Controllers\SupportTicketController::class, 'store'])->name('support-ticket.store');

// Product Routes
Route::get('/product/{slug}', [App\Http\Controllers\ProductController::class, 'show'])->name('product.show');
Route::get('/product-quick-view/{id}', [App\Http\Controllers\ProductController::class, 'quickView'])->name('product.quickview');
Route::post('/product/{id}/review', [App\Http\Controllers\ProductController::class, 'storeReview'])->name('product.review.store');
Route::post('/review/{id}/vote', [App\Http\Controllers\ProductController::class, 'voteReview'])->name('review.vote');

// Products Listing
Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
Route::get('/category/{id}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category.show');
Route::get('/ajax-search', [App\Http\Controllers\ProductController::class, 'ajaxSearch'])->name('products.ajax-search');

// Cart Routes
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');

// Compare & Wishlist
Route::get('/compare', [App\Http\Controllers\CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/add/{productId}', [App\Http\Controllers\CompareController::class, 'add'])->name('compare.add');
Route::post('/compare/remove/{productId}', [App\Http\Controllers\CompareController::class, 'remove'])->name('compare.remove');

Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/add/{productId}', [App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove/{productId}', [App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');

Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index']);

// Checkout Routes
Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index')->middleware('auth');
Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store')->middleware('auth');
Route::get('/checkout/payment/{order_number}', [App\Http\Controllers\CheckoutController::class, 'payment'])->name('checkout.payment')->middleware('auth');
Route::get('/checkout/payment/stripe/success', [App\Http\Controllers\CheckoutController::class, 'stripeSuccess'])->name('payment.stripe.callback.success');
Route::get('/checkout/payment/stripe/cancel', [App\Http\Controllers\CheckoutController::class, 'stripeCancel'])->name('payment.stripe.callback.cancel');
Route::post('/checkout/payment/{order_number}', [App\Http\Controllers\CheckoutController::class, 'processPayment'])->name('checkout.processPayment')->middleware('auth');

// Coupon Routes
Route::post('/coupon/apply', [App\Http\Controllers\CouponController::class, 'apply'])->name('coupon.apply');
Route::post('/coupon/remove', [App\Http\Controllers\CouponController::class, 'remove'])->name('coupon.remove');

// Order Routes
Route::get('/order/success/{order_number}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('order.success');
Route::get('/order/{order_number}', [App\Http\Controllers\OrderController::class, 'show'])->name('order.show');
Route::get('/order/{order_number}/invoice', [App\Http\Controllers\OrderController::class, 'downloadInvoice'])->name('order.invoice');
Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/history/download', [App\Http\Controllers\OrderController::class, 'downloadHistory'])->name('orders.history.pdf');

// Authentication Routes

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [App\Http\Controllers\Admin\DashboardController::class, 'analytics'])->name('analytics');

    // Home Page Settings
    Route::get('/home-page', [App\Http\Controllers\Admin\HomePageSettingsController::class, 'index'])->name('home-page.index');
    Route::put('/home-page', [App\Http\Controllers\Admin\HomePageSettingsController::class, 'update'])->name('home-page.update');

    // Hero Media Routes
    Route::controller(App\Http\Controllers\Admin\HeroMediaController::class)->prefix('hero-media')->name('hero-media.')->group(function () {
        Route::get('/banners', 'banners')->name('banners');
        Route::put('/banners', 'updateBanners')->name('banners.update');
        Route::post('/{id}/toggle-status', 'toggleStatus')->name('toggle-status');
        Route::post('/sort', 'sort')->name('sort');
    });
    Route::resource('hero-media', App\Http\Controllers\Admin\HeroMediaController::class);

    // SEO Settings
    // SEO
    Route::get('/seo', [App\Http\Controllers\Admin\SeoController::class, 'index'])->name('seo.index');
    Route::put('/seo', [App\Http\Controllers\Admin\SeoController::class, 'update'])->name('seo.update');

    // System Settings
    Route::post('/clear-cache', [App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('clear-cache');

    // Redirects
    Route::get('/seo/redirects', [App\Http\Controllers\Admin\RedirectController::class, 'index'])->name('seo.redirects.index');
    Route::post('/seo/redirects', [App\Http\Controllers\Admin\RedirectController::class, 'store'])->name('seo.redirects.store');
    Route::put('/seo/redirects/{redirect}', [App\Http\Controllers\Admin\RedirectController::class, 'update'])->name('seo.redirects.update');
    Route::delete('/seo/redirects/{redirect}', [App\Http\Controllers\Admin\RedirectController::class, 'destroy'])->name('seo.redirects.destroy');

    // Affiliate Management
    Route::prefix('affiliates')->name('affiliates.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\AffiliateController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\AffiliateController::class, 'show'])->name('show');
        Route::put('/{id}/status', [App\Http\Controllers\Admin\AffiliateController::class, 'updateStatus'])->name('updateStatus');
        Route::put('/{id}/commission-rate', [App\Http\Controllers\Admin\AffiliateController::class, 'updateCommissionRate'])->name('updateCommissionRate');

        // Commissions
        Route::get('/commissions/list', [App\Http\Controllers\Admin\AffiliateController::class, 'commissions'])->name('commissions');
        Route::post('/commissions/{id}/status', [App\Http\Controllers\Admin\AffiliateController::class, 'updateCommissionStatus'])->name('commissions.updateStatus');
        Route::post('/commissions/{id}/approve', [App\Http\Controllers\Admin\AffiliateController::class, 'approveCommission'])->name('approveCommission');
        Route::post('/commissions/{id}/cancel', [App\Http\Controllers\Admin\AffiliateController::class, 'cancelCommission'])->name('cancelCommission');

        // Payouts
        Route::get('/payouts/list', [App\Http\Controllers\Admin\AffiliateController::class, 'payouts'])->name('payouts');
        Route::post('/payouts/{id}/process', [App\Http\Controllers\Admin\AffiliateController::class, 'processPayout'])->name('processPayout');
        Route::post('/payouts/{id}/reject', [App\Http\Controllers\Admin\AffiliateController::class, 'rejectPayout'])->name('rejectPayout');

        // Settings
        Route::get('/settings/edit', [App\Http\Controllers\Admin\AffiliateController::class, 'settings'])->name('settings');
        Route::post('/settings', [App\Http\Controllers\Admin\AffiliateController::class, 'updateSettings'])->name('settings.update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\AffiliateController::class, 'destroy'])->name('destroy');
    });



    // Admin Chat
    Route::get('/chat', [App\Http\Controllers\Admin\ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/start', [App\Http\Controllers\Admin\ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{id}', [App\Http\Controllers\Admin\ChatController::class, 'show'])->name('chat.show');
    // Support Ticket Admin Routes
    Route::get('/support-tickets', [App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('support-tickets.index');
    Route::get('/support-tickets/{id}', [App\Http\Controllers\Admin\SupportTicketController::class, 'show'])->name('support-tickets.show');
    Route::put('/support-tickets/{id}', [App\Http\Controllers\Admin\SupportTicketController::class, 'update'])->name('support-tickets.update');

    Route::post('/chat/{id}/send', [App\Http\Controllers\Admin\ChatController::class, 'sendMessage'])->name('chat.send');
});
Route::post('popup/view', [App\Http\Controllers\PopupController::class, 'recordView'])->name('popup.view');

require __DIR__ . '/auth.php';
require __DIR__ . '/affiliate.php';
require __DIR__ . '/seller.php';

// User Chat Routes
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/chat', [App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/start', [App\Http\Controllers\ChatController::class, 'start'])->name('chat.start');
    Route::post('/chat/{id}/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
});

// Static Pages
Route::get('/track-order', [App\Http\Controllers\OrderController::class, 'track'])->name('track-order');

Route::get('/contact', function () {
    $adminPage = null;
    if (auth('admin')->check()) {
        $adminPage = \App\Models\Page::where('slug', 'contact')->first();
    }
    $page = \App\Models\Page::where('slug', 'contact')->where('is_active', true)->first();
    return view('contact', compact('adminPage', 'page'));
})->name('contact');

Route::post('/contact', function () {
    return back()->with('success', 'Message sent successfully!');
})->name('contact.store');

Route::get('/rubby-nwonye', [App\Http\Controllers\HomeController::class, 'rubbyNwonye'])->name('rubby-nwonye');

Route::get('/help-center', [App\Http\Controllers\HomeController::class, 'helpCenter'])->name('help-center');
Route::get('/help-center/{slug}', [App\Http\Controllers\HomeController::class, 'helpCategory'])->name('help-center.category');
Route::post('/faq/{id}/helpful', [App\Http\Controllers\FaqController::class, 'helpful'])->name('faq.helpful');

// Dynamic Pages Route Catch-all
Route::get('/{slug}', function ($slug) {
    $page = \App\Models\Page::where('slug', $slug)->where('is_active', true)->first();
    if ($page) {
        return view('page', compact('page'));
    }
    // Fallback if static view exists for legacy hardcoded pages
    if (in_array($slug, ['about', 'privacy-policy', 'terms-of-service', 'cookie-policy'])) {
        if (view()->exists($slug)) {
            return view($slug);
        }
    }
    abort(404);
})->name('page.show');

// Vendor Shop
Route::get('/vendor/{sellerId}', [App\Http\Controllers\VendorController::class, 'show'])->name('vendor.shop');
Route::post('/vendor/{sellerId}/follow', [App\Http\Controllers\VendorController::class, 'follow'])->name('vendor.follow');

// Manager Setup Route (Alias for Admin Manager)
Route::middleware(['auth:admin'])->group(function () {
    Route::resource('manager', App\Http\Controllers\Admin\AdminManagerController::class);
});


