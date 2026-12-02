<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// Temporary Fix for Storage Link and APP_URL online

Route::get('/fix-storage', function () {
    // 1. Fix Storage Link
    $publicStorage = public_path('storage');
    $targetStorage = storage_path('app/public');
    
    $output = "";
    
    if (file_exists($publicStorage)) {
        if (is_link($publicStorage)) {
            unlink($publicStorage);
            $output .= "Old symlink removed.<br>";
        } else {
            // It's a directory? Rename it
            rename($publicStorage, $publicStorage . '_backup_' . time());
            $output .= "Existing storage directory renamed to backup.<br>";
        }
    }

    try {
        if (!function_exists('symlink')) {
            throw new \RuntimeException('symlink() is disabled on this server.');
        }
        symlink($targetStorage, $publicStorage);
        $output .= "1. Storage Link created successfully (Relative).<br>";
    } catch (\Throwable $e) {
        try {
            if (!function_exists('symlink')) {
                throw new \RuntimeException('symlink() disabled');
            }
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            $output .= "1. Storage Link created via Artisan.<br>";
        } catch (\Throwable $e2) {
            try {
                \Illuminate\Support\Facades\File::copyDirectory($targetStorage, $publicStorage);
                $output .= "1. Copied storage/app/public into public/storage cleanly (symlink disabled on shared host).<br>";
            } catch (\Throwable $e3) {
                $output .= "1. Storage Link FAILED: " . $e3->getMessage() . "<br>";
            }
        }
    }

    // 2. Fix APP_URL in .env
    $envPath = base_path('.env');
    if (file_exists($envPath)) {
        $content = file_get_contents($envPath);
        $actualUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
        
        if (!str_contains($content, "APP_URL=" . $actualUrl)) {
            $newContent = preg_replace('/^APP_URL=(.*)$/m', "APP_URL=" . $actualUrl, $content);
            file_put_contents($envPath, $newContent);
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            $output .= "2. APP_URL updated to $actualUrl and cache cleared.<br>";
        } else {
            $output .= "2. APP_URL was already correct.<br>";
        }
    }

    return $output . "<br><b style='color:green'>All fixes attempted!</b> Please <a href='/'>click here</a> to go back to homepage.";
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

Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('/robots.txt', [App\Http\Controllers\Admin\SeoController::class, 'robotsTxt'])->name('robots.txt');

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

// Redirect bare /admin to admin dashboard or login instead of 404
Route::get('/admin', function () {
    return auth('admin')->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('admin.login');
});

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [App\Http\Controllers\Admin\DashboardController::class, 'analytics'])->name('analytics');

    // Home Page Settings
    Route::get('/home-page', [App\Http\Controllers\Admin\HomePageController::class, 'index'])->name('home-page.index');
    Route::post('/home-page/section', [App\Http\Controllers\Admin\HomePageController::class, 'store'])->name('home-page.section.store');
    Route::delete('/home-page/section/{id}', [App\Http\Controllers\Admin\HomePageController::class, 'destroy'])->name('home-page.section.destroy');
    Route::post('/home-page/run-migrations', [App\Http\Controllers\Admin\HomePageController::class, 'runMigrations'])->name('home-page.run-migrations');
    Route::post('/home-page/ai', [App\Http\Controllers\Admin\HomePageController::class, 'aiUpdate'])->name('home-page.ai');
    Route::put('/home-page', [App\Http\Controllers\Admin\HomePageController::class, 'update'])->name('home-page.update');

    // Hero Media Routes
    Route::controller(App\Http\Controllers\Admin\HeroMediaController::class)->prefix('hero-media')->name('hero-media.')->group(function () {
        Route::get('/banners', 'banners')->name('banners');
        Route::put('/banners', 'updateBanners')->name('banners.update');
        Route::post('/{id}/toggle-status', 'toggleStatus')->name('toggle-status');
        Route::post('/sort', 'sort')->name('sort');
    });
    Route::resource('hero-media', App\Http\Controllers\Admin\HeroMediaController::class);

    // SEO Settings
    Route::middleware('feature:SeoEngine')->group(function () {
        Route::get('/seo', [App\Http\Controllers\Admin\SeoController::class, 'index'])->name('seo.index');
        Route::put('/seo', [App\Http\Controllers\Admin\SeoController::class, 'update'])->name('seo.update');
        Route::post('/seo/page/{id}', [App\Http\Controllers\Admin\SeoController::class, 'updatePageMeta'])->name('seo.page.update');
    });

    // System Settings
    Route::post('/clear-cache', [App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('clear-cache');

    // Plugins & Addon Manager
    Route::get('/plugins', [App\Http\Controllers\Admin\PluginController::class, 'index'])->name('plugins.index');
    Route::get('/features', [App\Http\Controllers\Admin\PluginController::class, 'index'])->name('features.index');
    Route::post('/features/toggle/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'toggle'])->name('features.toggle');
    Route::post('/plugins/upload', [App\Http\Controllers\Admin\PluginController::class, 'upload'])->name('plugins.upload');
    Route::post('/plugins/toggle/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'toggle'])->name('plugins.toggle');
    Route::post('/plugins/install/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'install'])->name('plugins.install');
    Route::post('/plugins/bulk-action', [App\Http\Controllers\Admin\PluginController::class, 'bulkAction'])->name('plugins.bulk-action');
    Route::post('/plugins/restore-defaults', [App\Http\Controllers\Admin\PluginController::class, 'restoreDefaults'])->name('plugins.restore');
    Route::delete('/plugins/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'destroy'])->name('plugins.destroy');

    Route::get('/addons', [App\Http\Controllers\Admin\PluginController::class, 'index'])->name('addons.index');
    Route::post('/addons/upload', [App\Http\Controllers\Admin\PluginController::class, 'upload'])->name('addons.upload');
    Route::post('/addons/toggle/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'toggle'])->name('addons.toggle');
    Route::get('/settings/ai', [App\Http\Controllers\Admin\SettingsController::class, 'aiSettings'])->name('settings.ai');
    Route::post('/settings/ai', [App\Http\Controllers\Admin\SettingsController::class, 'updateAiSettings'])->name('settings.ai.update');
    Route::get('/settings/custom-code', [App\Http\Controllers\Admin\SettingsController::class, 'customCode'])->name('settings.custom-code');
    Route::post('/settings/custom-code', [App\Http\Controllers\Admin\SettingsController::class, 'updateCustomCode'])->name('settings.custom-code.update');
    
    // Custom Style & Header
    Route::get('/settings/style', [App\Http\Controllers\Admin\SettingsController::class, 'styleSettings'])->name('settings.style');
    Route::post('/settings/style/ai', [App\Http\Controllers\Admin\SettingsController::class, 'updateStyleAi'])->name('settings.style.ai');
    Route::post('/settings/style/rollback', [App\Http\Controllers\Admin\SettingsController::class, 'rollbackStyle'])->name('settings.style.rollback');
    Route::post('/settings/style/reset', [App\Http\Controllers\Admin\SettingsController::class, 'resetStyle'])->name('settings.style.reset');
    
    Route::get('/settings/header', [App\Http\Controllers\Admin\SettingsController::class, 'headerSettings'])->name('settings.header');
    Route::post('/settings/header', [App\Http\Controllers\Admin\SettingsController::class, 'updateHeaderSettings'])->name('settings.header.update');
    Route::post('/settings/remove-logo', [App\Http\Controllers\Admin\SettingsController::class, 'removeLogo'])->name('settings.remove-logo');
    Route::post('/settings/style', [App\Http\Controllers\Admin\SettingsController::class, 'updateStyle'])->name('settings.style.update');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'edit'])->name('settings.edit');

    // SEO Settings & Redirects
    Route::middleware('feature:SeoEngine')->group(function () {
        Route::get('/seo/redirects', [App\Http\Controllers\Admin\RedirectController::class, 'index'])->name('seo.redirects.index');
        Route::post('/seo/redirects', [App\Http\Controllers\Admin\RedirectController::class, 'store'])->name('seo.redirects.store');
        Route::put('/seo/redirects/{redirect}', [App\Http\Controllers\Admin\RedirectController::class, 'update'])->name('seo.redirects.update');
        Route::delete('/seo/redirects/{redirect}', [App\Http\Controllers\Admin\RedirectController::class, 'destroy'])->name('seo.redirects.destroy');
    });

    // Admin Chat
    Route::middleware('feature:LiveChat')->group(function () {
        Route::get('/chat', [App\Http\Controllers\Admin\ChatController::class, 'index'])->name('chat.index');
        Route::post('/chat/start', [App\Http\Controllers\Admin\ChatController::class, 'start'])->name('chat.start');
        Route::get('/chat/{id}', [App\Http\Controllers\Admin\ChatController::class, 'show'])->name('chat.show');
        Route::post('/chat/{id}/send', [App\Http\Controllers\Admin\ChatController::class, 'sendMessage'])->name('chat.send');
    });

    // Support Ticket Admin Routes
    Route::middleware('feature:SupportTickets')->group(function () {
        Route::get('/support-tickets', [App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('support-tickets.index');
        Route::get('/support-tickets/{id}', [App\Http\Controllers\Admin\SupportTicketController::class, 'show'])->name('support-tickets.show');
        Route::put('/support-tickets/{id}', [App\Http\Controllers\Admin\SupportTicketController::class, 'update'])->name('support-tickets.update');
    });

    // Page Management
    Route::post('/pages/{page}/rollback', [App\Http\Controllers\Admin\PageController::class, 'rollback'])->name('pages.rollback');
    Route::resource('pages', App\Http\Controllers\Admin\PageController::class);

    // AI Generation
    Route::post('/pages/ai-generate', [App\Http\Controllers\Admin\PageController::class, 'aiGenerate'])->name('pages.ai.generate');
    Route::post('/pages/ai-update-directly', [App\Http\Controllers\Admin\PageController::class, 'aiUpdateDirectly'])->name('pages.ai.update-directly');
});
Route::post('popup/view', [App\Http\Controllers\PopupController::class, 'recordView'])->name('popup.view');

require __DIR__ . '/auth.php';

if (\Nwidart\Modules\Facades\Module::has('MultiVendor') && \Nwidart\Modules\Facades\Module::isEnabled('MultiVendor')) {
    require __DIR__ . '/seller.php';
}

// User Chat Routes
if (\Nwidart\Modules\Facades\Module::has('LiveChat') && \Nwidart\Modules\Facades\Module::isEnabled('LiveChat')) {
    Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
        Route::get('/chat', [App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
        Route::get('/chat/{id}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
        Route::post('/chat/start', [App\Http\Controllers\ChatController::class, 'start'])->name('chat.start');
        Route::post('/chat/{id}/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    });
}

// Affiliate Routes
if (\Nwidart\Modules\Facades\Module::has('Affiliate') && \Nwidart\Modules\Facades\Module::isEnabled('Affiliate')) {
    // Affiliate Authentication Routes (Public)
    Route::prefix('affiliate')->name('affiliate.')->group(function () {
        Route::get('/', [App\Http\Controllers\Affiliate\Auth\AffiliateAuthController::class, 'showLoginForm'])->name('login');
        Route::get('/login', [App\Http\Controllers\Affiliate\Auth\AffiliateAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [App\Http\Controllers\Affiliate\Auth\AffiliateAuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [App\Http\Controllers\Affiliate\Auth\AffiliateAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [App\Http\Controllers\Affiliate\Auth\AffiliateAuthController::class, 'register'])->name('register.submit');
    });

    // Affiliate Dashboard Routes (Protected)
    Route::middleware(['auth:affiliate'])->prefix('affiliate')->name('affiliate.')->group(function () {
        Route::post('/logout', [App\Http\Controllers\Affiliate\Auth\AffiliateAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'index'])->name('dashboard');
        Route::get('/commissions', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'commissions'])->name('commissions');
        Route::get('/links', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'links'])->name('links');
        Route::get('/payouts', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'payouts'])->name('payouts');
        Route::post('/payouts/request', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'requestPayout'])->name('payouts.request');
        Route::get('/settings', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'settings'])->name('settings');
        Route::put('/settings', [App\Http\Controllers\Affiliate\AffiliateDashboardController::class, 'updateSettings'])->name('settings.update');
    });
}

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

// Universal CMS Public Interaction Routes (Inquiries, Blog Views/Comments, Newsletter, Property Views)
Route::post('/cms/inquiry', [App\Http\Controllers\CmsPublicController::class, 'submitInquiry'])->name('cms.inquiry.store');
Route::post('/cms/newsletter', [App\Http\Controllers\CmsPublicController::class, 'subscribeNewsletter'])->name('cms.newsletter.subscribe');
Route::post('/cms/blog/{blogPost}/view', [App\Http\Controllers\CmsPublicController::class, 'recordBlogView'])->name('cms.blog.view');
Route::post('/cms/blog/{blogPost}/comment', [App\Http\Controllers\CmsPublicController::class, 'storeBlogComment'])->name('cms.blog.comment');
Route::post('/cms/property/{property}/view', [App\Http\Controllers\CmsPublicController::class, 'recordPropertyView'])->name('cms.property.view');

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
if (\Nwidart\Modules\Facades\Module::has('MultiVendor') && \Nwidart\Modules\Facades\Module::isEnabled('MultiVendor')) {
    Route::get('/vendor/{sellerId}', [App\Http\Controllers\VendorController::class, 'show'])->name('vendor.shop');
    Route::post('/vendor/{sellerId}/follow', [App\Http\Controllers\VendorController::class, 'follow'])->name('vendor.follow');
}

// Manager Setup Route (Alias for Admin Manager)
Route::middleware(['auth:admin'])->group(function () {
    Route::resource('manager', App\Http\Controllers\Admin\AdminManagerController::class);
});

Route::get('/dump-db', function() {
    if (!app()->environment('local')) abort(403);
    
    $database = config('database.connections.mysql.database');
    $fp = fopen(base_path('final.sql'), 'w');
    fwrite($fp, "-- Database Dump: $database\n");
    fwrite($fp, "SET FOREIGN_KEY_CHECKS=0;\n\n");

    $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
    $db_key = "Tables_in_" . $database;
    
    foreach ($tables as $table) {
        $tableName = $table->$db_key;
        $createTable = \Illuminate\Support\Facades\DB::select("SHOW CREATE TABLE `$tableName`")[0]->{'Create Table'};
        fwrite($fp, "\n\nDROP TABLE IF EXISTS `$tableName`;\n");
        fwrite($fp, "$createTable;\n\n");
        
        \Illuminate\Support\Facades\DB::table($tableName)->chunk(100, function($rows) use ($fp, $tableName) {
            foreach ($rows as $row) {
                $rowArray = (array)$row;
                $columns = array_keys($rowArray);
                $values = array_values($rowArray);
                
                $sql = sprintf(
                    "INSERT INTO `%s` (`%s`) VALUES (%s);\n",
                    $tableName,
                    implode("`, `", $columns),
                    implode(", ", array_map(function($v) {
                        if ($v === null) return 'NULL';
                        return "'" . addslashes($v) . "'";
                    }, $values))
                );
                fwrite($fp, $sql);
            }
        });
    }
    
    fwrite($fp, "\nSET FOREIGN_KEY_CHECKS=1;\n");
    fclose($fp);
    return "Success! final.sql created.";
});
