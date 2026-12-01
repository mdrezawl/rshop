<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::name('api.')->group(function () {

    // App Config API
    Route::get('/app-settings', [App\Http\Controllers\Api\AppSettingController::class, 'index'])->name('app.settings');

    // Cart API
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\CartController::class, 'index'])->name('index');
        Route::post('/add', [App\Http\Controllers\Api\CartController::class, 'add'])->name('add');
        Route::post('/update/{id}', [App\Http\Controllers\Api\CartController::class, 'update'])->name('update');
        Route::delete('/remove/{id}', [App\Http\Controllers\Api\CartController::class, 'remove'])->name('remove');
        Route::post('/clear', [App\Http\Controllers\Api\CartController::class, 'clear'])->name('clear');
        Route::get('/count', [App\Http\Controllers\Api\CartController::class, 'count'])->name('count');
        Route::get('/total', [App\Http\Controllers\Api\CartController::class, 'total'])->name('total');
    });

    // Products API
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\ProductController::class, 'index'])->name('index');
        Route::get('/featured', [App\Http\Controllers\Api\ProductController::class, 'featured'])->name('featured');
        Route::get('/search', [App\Http\Controllers\Api\ProductController::class, 'search'])->name('search');
        Route::get('/{id}', [App\Http\Controllers\Api\ProductController::class, 'show'])->name('show');
    });

    // Categories API
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\CategoryController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Api\CategoryController::class, 'show'])->name('show');
    });

    // Coupon API
    Route::post('/coupon/apply', [App\Http\Controllers\Api\CouponController::class, 'apply'])->name('coupon.apply');
    Route::post('/coupon/remove', [App\Http\Controllers\Api\CouponController::class, 'remove'])->name('coupon.remove');

    // Compare API
    Route::prefix('compare')->name('compare.')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\CompareController::class, 'index'])->name('index');
        Route::post('/add/{productId}', [App\Http\Controllers\Api\CompareController::class, 'add'])->name('add');
        Route::delete('/remove/{productId}', [App\Http\Controllers\Api\CompareController::class, 'remove'])->name('remove');
        Route::post('/clear', [App\Http\Controllers\Api\CompareController::class, 'clear'])->name('clear');
    });

    // Wishlist API
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\WishlistController::class, 'index'])->name('index');
        Route::post('/add/{productId}', [App\Http\Controllers\Api\WishlistController::class, 'add'])->name('add');
        Route::delete('/remove/{productId}', [App\Http\Controllers\Api\WishlistController::class, 'remove'])->name('remove');
    });

    // Flash Sale API
    Route::get('/flash-sale', [App\Http\Controllers\Api\FlashSaleController::class, 'active'])->name('flash-sale.active');

    // Payment Instructions API
    Route::get('/payment-instructions/{method}', [App\Http\Controllers\Api\PaymentController::class, 'instructions'])->name('payment.instructions');

    // Delivery Options API
    Route::get('/delivery-options', [App\Http\Controllers\Api\DeliveryController::class, 'index'])->name('delivery.index');

    // Courier Inbound Webhook (Steadfast, Pathao, RedX, Paperfly, Custom API, etc.)
    Route::match(['get', 'head'], '/webhook/delivery/{provider?}', [App\Http\Controllers\Api\DeliveryWebhookController::class, 'verifyWebhook'])->name('delivery.webhook.verify');
    Route::post('/webhook/delivery/{provider?}', [App\Http\Controllers\Api\DeliveryWebhookController::class, 'handleWebhook'])->name('delivery.webhook');

    // Claude MCP & AI Direct Theme Sync Endpoint
    Route::match(['get', 'post', 'options'], '/mcp', [App\Http\Controllers\Api\McpController::class, 'handle'])->name('mcp');
    Route::post('/themes/claude-sync', [App\Http\Controllers\Admin\ThemeController::class, 'claudeWebhook'])->name('themes.claude-sync');
});
