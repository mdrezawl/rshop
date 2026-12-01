<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:admin', 'admin'])->group(function () {

    // Dashboard - Only check login
    Route::post('logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');

    Route::middleware('admin.permission:dashboard')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    });

    // Products
    Route::middleware('admin.permission:products')->group(function () {
        Route::get('products/export', [App\Http\Controllers\Admin\ProductController::class, 'export'])->name('products.export');
        Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
        Route::post('products/import', [App\Http\Controllers\Admin\ProductController::class, 'import'])->name('products.import');
        Route::post('products/bulk-delete', [App\Http\Controllers\Admin\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
        Route::post('products/bulk-status', [App\Http\Controllers\Admin\ProductController::class, 'bulkStatus'])->name('products.bulk-status');
        Route::post('products/toggle-status/{id}', [App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
        Route::post('products/delete-image/{id}', [App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('products.delete-image');

        // Product Tags
        Route::get('product-tags/search', [App\Http\Controllers\Admin\ProductTagController::class, 'search'])->name('product-tags.search');
        Route::post('product-tags', [App\Http\Controllers\Admin\ProductTagController::class, 'store'])->name('product-tags.store');
    });

    // Categories
    Route::middleware('admin.permission:categories')->group(function () {
        Route::get('categories/{id}/attributes', [App\Http\Controllers\Admin\CategoryController::class, 'getAttributes'])->name('categories.attributes');
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::post('categories/toggle-status/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
    });

    // Orders
    Route::middleware('admin.permission:orders')->group(function () {
        Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::get('orders/{id}/invoice', [App\Http\Controllers\Admin\OrderController::class, 'downloadInvoice'])->name('orders.invoice.pdf');
        Route::put('orders/{id}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::delete('orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
        Route::post('orders/{id}/payment', [App\Http\Controllers\Admin\OrderController::class, 'updatePayment'])->name('orders.update-payment');
        Route::post('orders/{id}/add-bonus', [App\Http\Controllers\Admin\OrderController::class, 'addBonus'])->name('orders.add-bonus');
        Route::post('orders/{id}/dispatch-courier', [App\Http\Controllers\Admin\OrderController::class, 'dispatchCourier'])->name('orders.dispatch-courier');
        Route::post('orders/bulk-action', [App\Http\Controllers\Admin\OrderController::class, 'bulkAction'])->name('orders.bulk-action');
    });

    // Coupons
    Route::middleware(['admin.permission:coupons', 'feature:CouponSystem'])->group(function () {
        Route::resource('coupons', App\Http\Controllers\Admin\CouponController::class);
        Route::post('coupons/toggle-status/{id}', [App\Http\Controllers\Admin\CouponController::class, 'toggleStatus'])->name('coupons.toggle-status');
    });

    // Delivery Options (Courier API Hub)
    Route::middleware(['admin.permission:settings', 'feature:ShippingMatrix'])->group(function () {
        Route::post('delivery-options/test-connection/{id}', [App\Http\Controllers\Admin\DeliveryOptionController::class, 'testConnection'])->name('delivery-options.test-connection');
        Route::post('delivery-options/simulate-webhook', [App\Http\Controllers\Admin\DeliveryOptionController::class, 'simulateWebhook'])->name('delivery-options.simulate-webhook');
        Route::post('delivery-options/seed-presets', [App\Http\Controllers\Admin\DeliveryOptionController::class, 'seedPresets'])->name('delivery-options.seed-presets');
        Route::resource('delivery-options', App\Http\Controllers\Admin\DeliveryOptionController::class);
    });

    // Payment Methods
    Route::middleware('admin.permission:settings')->group(function () {
        Route::resource('payment-methods', App\Http\Controllers\Admin\PaymentMethodController::class);
    });

    // Hero Media
    Route::middleware('admin.permission:settings')->group(function () {
        Route::get('hero-media/banners', [App\Http\Controllers\Admin\HeroMediaController::class, 'banners'])->name('hero-media.banners');
        Route::put('hero-media/banners', [App\Http\Controllers\Admin\HeroMediaController::class, 'updateBanners'])->name('hero-media.banners.update');
        Route::resource('hero-media', App\Http\Controllers\Admin\HeroMediaController::class);
        Route::post('hero-media/toggle-status/{id}', [App\Http\Controllers\Admin\HeroMediaController::class, 'toggleStatus'])->name('hero-media.toggle-status');
        Route::post('hero-media/delete-image/{id}', [App\Http\Controllers\Admin\HeroMediaController::class, 'deleteImage'])->name('hero-media.delete-image');
        Route::post('hero-media/sort', [App\Http\Controllers\Admin\HeroMediaController::class, 'sort'])->name('hero-media.sort');
    });

    // Popups
    Route::middleware('admin.permission:settings')->group(function () {
        Route::resource('popups', App\Http\Controllers\Admin\PopupController::class);
        Route::post('popups/toggle-status/{id}', [App\Http\Controllers\Admin\PopupController::class, 'toggleStatus'])->name('popups.toggle-status');
    });

    // Flash Sales
    Route::middleware(['admin.permission:flash_sales', 'feature:FlashSales'])->group(function () {
        Route::post('flash-sales/toggle-status/{id}', [App\Http\Controllers\Admin\FlashSaleController::class, 'toggleStatus'])->name('flash-sales.toggle-status');
        Route::post('flash-sales/{id}/products', [App\Http\Controllers\Admin\FlashSaleController::class, 'addProducts'])->name('flash-sales.add-products');
        Route::delete('flash-sales/{saleId}/products/{productId}', [App\Http\Controllers\Admin\FlashSaleController::class, 'removeProduct'])->name('flash-sales.remove-product');
        Route::resource('flash-sales', App\Http\Controllers\Admin\FlashSaleController::class);
    });

    // Home Page Configuration
    Route::middleware(['admin.permission:settings', 'feature:AiShopDesigner'])->group(function () {
        Route::get('home-page', [App\Http\Controllers\Admin\HomePageController::class, 'index'])->name('home-page.index');
        Route::put('home-page', [App\Http\Controllers\Admin\HomePageController::class, 'update'])->name('home-page.update');
        Route::get('home-page/{id}/edit', [App\Http\Controllers\Admin\HomePageController::class, 'edit'])->name('home-page.edit');
        Route::put('home-page/{id}/update-products', [App\Http\Controllers\Admin\HomePageController::class, 'updateProducts'])->name('home-page.update-products');
    });

    // Reviews
    Route::middleware(['admin.permission:reviews', 'feature:ProductReviews'])->group(function () {
        Route::get('reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('reviews/{id}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('reviews/{id}/reject', [App\Http\Controllers\Admin\ReviewController::class, 'reject'])->name('reviews.reject');
        Route::delete('reviews/{id}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    });

    // Users
    Route::middleware('admin.permission:users')->group(function () {
        Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('users/{id}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
        Route::put('users/{id}/password', [App\Http\Controllers\Admin\UserController::class, 'updatePassword'])->name('users.update-password');
        Route::delete('users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    });

    // Sellers & Multi-Vendor
    Route::middleware(['admin.permission:sellers', 'feature:MultiVendor'])->group(function () {
        Route::get('sellers', [App\Http\Controllers\Admin\SellerController::class, 'index'])->name('sellers.index');
        Route::get('sellers/{id}', [App\Http\Controllers\Admin\SellerController::class, 'show'])->name('sellers.show');
        Route::put('sellers/{id}/status', [App\Http\Controllers\Admin\SellerController::class, 'updateStatus'])->name('sellers.update-status');
        Route::delete('sellers/{id}', [App\Http\Controllers\Admin\SellerController::class, 'destroy'])->name('sellers.destroy');
        Route::put('sellers/{id}/commission', [App\Http\Controllers\Admin\SellerController::class, 'updateCommission'])->name('sellers.update-commission');
        Route::put('sellers/{id}/password', [App\Http\Controllers\Admin\SellerController::class, 'updatePassword'])->name('sellers.update-password');

        // Seller Withdrawals
        Route::get('withdrawals', [App\Http\Controllers\Admin\WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::post('withdrawals/settings', [App\Http\Controllers\Admin\WithdrawalController::class, 'updateSettings'])->name('withdrawals.update-settings');
        Route::get('withdrawals/{id}', [App\Http\Controllers\Admin\WithdrawalController::class, 'show'])->where('id', '[0-9]+')->name('withdrawals.show');
        Route::put('withdrawals/{id}/status', [App\Http\Controllers\Admin\WithdrawalController::class, 'updateStatus'])->name('withdrawals.update-status');

        // Seller Products
        Route::get('seller-products', [App\Http\Controllers\Admin\SellerProductController::class, 'index'])->name('seller-products.index');
        Route::get('seller-products/{id}', [App\Http\Controllers\Admin\SellerProductController::class, 'show'])->name('seller-products.show');
    });

    // Seller Subscriptions
    Route::middleware(['admin.permission:sellers', 'feature:Subscription'])->group(function () {
        Route::resource('subscription-plans', App\Http\Controllers\Admin\SubscriptionPlanController::class);
        Route::resource('seller-subscriptions', App\Http\Controllers\Admin\SellerSubscriptionController::class);
    });

    // Affiliates
    Route::middleware(['admin.permission:affiliates', 'feature:Affiliate'])->group(function () {
        Route::get('affiliates', [App\Http\Controllers\Admin\AffiliateController::class, 'index'])->name('affiliates.index');
        Route::get('affiliates/commissions', [App\Http\Controllers\Admin\AffiliateController::class, 'commissions'])->name('affiliates.commissions');
        Route::get('affiliates/payouts', [App\Http\Controllers\Admin\AffiliateController::class, 'payouts'])->name('affiliates.payouts');
        Route::get('affiliates/settings', [App\Http\Controllers\Admin\AffiliateController::class, 'settings'])->name('affiliates.settings');
        Route::post('affiliates/settings', [App\Http\Controllers\Admin\AffiliateController::class, 'updateSettings'])->name('affiliates.settings.update');
        Route::get('affiliates/{id}', [App\Http\Controllers\Admin\AffiliateController::class, 'show'])->name('affiliates.show');
        Route::put('affiliates/{id}/status', [App\Http\Controllers\Admin\AffiliateController::class, 'updateStatus'])->name('affiliates.update-status');
        Route::put('affiliates/{id}/commission-rate', [App\Http\Controllers\Admin\AffiliateController::class, 'updateCommissionRate'])->name('affiliates.update-commission-rate');
        Route::put('affiliates/commissions/{id}/status', [App\Http\Controllers\Admin\AffiliateController::class, 'updateCommissionStatus'])->name('affiliates.update-commission-status');
        Route::post('affiliates/commissions/{id}/approve', [App\Http\Controllers\Admin\AffiliateController::class, 'approveCommission'])->name('affiliates.approve-commission');
        Route::post('affiliates/commissions/{id}/cancel', [App\Http\Controllers\Admin\AffiliateController::class, 'cancelCommission'])->name('affiliates.cancel-commission');
        Route::post('affiliates/payouts/{id}/process', [App\Http\Controllers\Admin\AffiliateController::class, 'processPayout'])->name('affiliates.process-payout');
        Route::post('affiliates/payouts/{id}/reject', [App\Http\Controllers\Admin\AffiliateController::class, 'rejectPayout'])->name('affiliates.reject-payout');
        Route::delete('affiliates/{id}', [App\Http\Controllers\Admin\AffiliateController::class, 'destroy'])->name('affiliates.destroy');
    });

    // Resellers (if needed to be separate or under sellers/users)
    Route::middleware('admin.permission:users')->group(function () {
        Route::get('resellers', [App\Http\Controllers\Admin\ResellerController::class, 'index'])->name('resellers.index');
        Route::get('resellers/{id}', [App\Http\Controllers\Admin\ResellerController::class, 'show'])->name('resellers.show');
        Route::post('resellers/{id}/status', [App\Http\Controllers\Admin\ResellerController::class, 'updateStatus'])->name('resellers.update-status');
        Route::get('resellers/{id}/wallet', [App\Http\Controllers\Admin\ResellerController::class, 'wallet'])->name('resellers.wallet');
    });

    // Settings
    Route::middleware('admin.permission:settings')->group(function () {
        Route::get('settings', [App\Http\Controllers\Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
        Route::get('settings/mail', [App\Http\Controllers\Admin\SettingsController::class, 'mailSettings'])->name('settings.mail');
        Route::put('settings/mail', [App\Http\Controllers\Admin\SettingsController::class, 'updateMailSettings'])->name('settings.mail.update');
        Route::post('settings/mail/test', [App\Http\Controllers\Admin\SettingsController::class, 'sendTestEmail'])->name('settings.mail.test');
        Route::get('settings/mail/test', function () {
            return redirect()->route('admin.settings.mail');
        });
        Route::get('settings/footer', [App\Http\Controllers\Admin\SettingsController::class, 'footerSettings'])->name('settings.footer');
        Route::put('settings/footer', [App\Http\Controllers\Admin\SettingsController::class, 'updateFooterSettings'])->name('settings.footer.update');
        Route::get('settings/contact', [App\Http\Controllers\Admin\SettingsController::class, 'contactSettings'])->name('settings.contact');
        Route::put('settings/contact', [App\Http\Controllers\Admin\SettingsController::class, 'updateContactSettings'])->name('settings.contact.update');
        Route::post('settings/logo/remove', [App\Http\Controllers\Admin\SettingsController::class, 'removeLogo'])->name('settings.remove-logo');

        // Pages
        Route::resource('pages', App\Http\Controllers\Admin\PageController::class);
    });

    // Media
    Route::middleware('admin.permission:products')->group(function () {
        Route::get('media', [App\Http\Controllers\Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('media/upload', [App\Http\Controllers\Admin\MediaController::class, 'upload'])->name('media.upload');
        Route::post('media/replace/{filename}', [App\Http\Controllers\Admin\MediaController::class, 'replace'])->name('media.replace')->where('filename', '.*');
        Route::post('media/bulk-delete', [App\Http\Controllers\Admin\MediaController::class, 'bulkDelete'])->name('media.bulk-delete');
        Route::delete('media/{filename}', [App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('media.destroy')->where('filename', '.*');
    });

    // Plugins & Features Manager
    Route::middleware('admin.permission:settings')->group(function () {
        Route::get('plugins', [App\Http\Controllers\Admin\PluginController::class, 'index'])->name('plugins.index');
        Route::get('plugins/add', [App\Http\Controllers\Admin\PluginController::class, 'add'])->name('plugins.add');
        Route::post('plugins/upload', [App\Http\Controllers\Admin\PluginController::class, 'upload'])->name('plugins.upload');
        Route::post('plugins/toggle/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'toggle'])->name('plugins.toggle');
        Route::post('plugins/install/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'install'])->name('plugins.install');
        Route::post('plugins/uninstall/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'destroy'])->name('plugins.uninstall');
        Route::post('plugins/bulk-action', [App\Http\Controllers\Admin\PluginController::class, 'bulkAction'])->name('plugins.bulk-action');
        Route::post('plugins/restore-defaults', [App\Http\Controllers\Admin\PluginController::class, 'restoreDefaults'])->name('plugins.restore');
        Route::delete('plugins/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'destroy'])->name('plugins.destroy');

        // Aliases for addons
        Route::get('addons', [App\Http\Controllers\Admin\PluginController::class, 'index'])->name('addons.index');
        Route::post('addons/upload', [App\Http\Controllers\Admin\PluginController::class, 'upload'])->name('addons.upload');
        Route::post('addons/toggle/{moduleName}', [App\Http\Controllers\Admin\PluginController::class, 'toggle'])->name('addons.toggle');
    });

    // Theme Management Engine & AI Studio
    Route::middleware('admin.permission:settings')->group(function () {
        Route::get('themes', [App\Http\Controllers\Admin\ThemeController::class, 'index'])->name('themes.index');
        Route::get('themes/create', [App\Http\Controllers\Admin\ThemeController::class, 'create'])->name('themes.create');
        Route::post('themes', [App\Http\Controllers\Admin\ThemeController::class, 'store'])->name('themes.store');
        Route::get('themes/{theme}/edit', [App\Http\Controllers\Admin\ThemeController::class, 'edit'])->name('themes.edit');
        Route::put('themes/{theme}', [App\Http\Controllers\Admin\ThemeController::class, 'update'])->name('themes.update');
        Route::post('themes/{theme}/activate', [App\Http\Controllers\Admin\ThemeController::class, 'activate'])->name('themes.activate');
        Route::post('themes/quick-switch', [App\Http\Controllers\Admin\ThemeController::class, 'quickSwitch'])->name('themes.quick-switch');
        Route::post('themes/rollback', [App\Http\Controllers\Admin\ThemeController::class, 'rollback'])->name('themes.rollback');
        Route::post('themes/{theme}/clone', [App\Http\Controllers\Admin\ThemeController::class, 'cloneTheme'])->name('themes.clone');
        Route::delete('themes/{theme}', [App\Http\Controllers\Admin\ThemeController::class, 'destroy'])->name('themes.destroy');

        // AI Theme Generator & Direct Claude Sync
        Route::post('themes/ai-generate', [App\Http\Controllers\Admin\ThemeController::class, 'aiGenerate'])->name('themes.ai-generate');
        Route::post('themes/quick-paste', [App\Http\Controllers\Admin\ThemeController::class, 'quickPaste'])->name('themes.quick-paste');
    });

    // Universal Multi-Purpose CMS Entities (Real Estate, Blog, Business Services, Inquiries, Comments)
    Route::middleware('admin.permission:settings')->group(function () {
        Route::get('properties', [App\Http\Controllers\Admin\UniversalCmsController::class, 'properties'])->name('properties.index');
        Route::post('properties', [App\Http\Controllers\Admin\UniversalCmsController::class, 'storeProperty'])->name('properties.store');
        Route::put('properties/{property}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'updateProperty'])->name('properties.update');
        Route::delete('properties/{property}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'destroyProperty'])->name('properties.destroy');

        Route::get('inquiries', [App\Http\Controllers\Admin\UniversalCmsController::class, 'inquiries'])->name('inquiries.index');
        Route::post('inquiries/{inquiry}/status', [App\Http\Controllers\Admin\UniversalCmsController::class, 'updateInquiryStatus'])->name('inquiries.status');
        Route::delete('inquiries/{inquiry}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'destroyInquiry'])->name('inquiries.destroy');

        Route::get('blog-posts', [App\Http\Controllers\Admin\UniversalCmsController::class, 'blogs'])->name('blog-posts.index');
        Route::post('blog-posts', [App\Http\Controllers\Admin\UniversalCmsController::class, 'storeBlog'])->name('blog-posts.store');
        Route::put('blog-posts/{blogPost}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'updateBlog'])->name('blog-posts.update');
        Route::delete('blog-posts/{blogPost}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'destroyBlog'])->name('blog-posts.destroy');

        Route::get('blog-comments', [App\Http\Controllers\Admin\UniversalCmsController::class, 'comments'])->name('blog-comments.index');
        Route::post('blog-comments/{comment}/toggle', [App\Http\Controllers\Admin\UniversalCmsController::class, 'toggleComment'])->name('blog-comments.toggle');
        Route::delete('blog-comments/{comment}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'destroyComment'])->name('blog-comments.destroy');

        Route::get('services', [App\Http\Controllers\Admin\UniversalCmsController::class, 'services'])->name('services.index');
        Route::post('services', [App\Http\Controllers\Admin\UniversalCmsController::class, 'storeService'])->name('services.store');
        Route::put('services/{service}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'updateService'])->name('services.update');
        Route::delete('services/{service}', [App\Http\Controllers\Admin\UniversalCmsController::class, 'destroyService'])->name('services.destroy');
    });

    // Managers / Sub-admins
    Route::resource('managers', App\Http\Controllers\Admin\AdminManagerController::class);
});

// Admin Authentication Routes
Route::middleware('guest:admin')->group(function () {
    Route::get('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login']);

});



