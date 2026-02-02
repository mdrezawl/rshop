<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Seller Routes
|--------------------------------------------------------------------------
*/

// Seller Authentication Routes (Guest)
Route::prefix('seller')->name('seller.')->group(function () {
    Route::middleware('guest:seller')->group(function () {
        Route::get('login', [App\Http\Controllers\Seller\Auth\LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [App\Http\Controllers\Seller\Auth\LoginController::class, 'login']);

        Route::get('register', [App\Http\Controllers\Seller\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('register', [App\Http\Controllers\Seller\Auth\RegisterController::class, 'register']);
    });

    // Seller Authenticated Routes
    Route::middleware('seller')->group(function () {

        Route::match(['get', 'post'], 'logout', [App\Http\Controllers\Seller\Auth\LoginController::class, 'logout'])->name('logout');

        // Subscription Logic
        Route::controller(App\Http\Controllers\Seller\SubscriptionController::class)->prefix('subscription')->name('subscription.')->group(function () {
            Route::get('/history', 'history')->name('history');
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/payment', 'payment')->name('payment');
            Route::post('/{id}/payment', 'processPayment')->name('processPayment');
            Route::get('/payment/stripe/success', 'stripeSuccess')->name('payment.stripe.success');
            Route::get('/payment/stripe/cancel', 'stripeCancel')->name('payment.stripe.cancel');
        });

        // Seller Chat (Allowed even without subscription)
        Route::get('chat', [App\Http\Controllers\Seller\ChatController::class, 'index'])->name('chat.index');
        Route::post('chat/support', [App\Http\Controllers\Seller\ChatController::class, 'contactSupport'])->name('chat.contact-support');
        Route::get('chat/{id}', [App\Http\Controllers\Seller\ChatController::class, 'show'])->name('chat.show');
        Route::post('chat/{id}/send', [App\Http\Controllers\Seller\ChatController::class, 'sendMessage'])->name('chat.send');

        // Routes requiring active subscription
        Route::middleware('seller.subscription')->group(function () {
            Route::get('dashboard/export', [App\Http\Controllers\Seller\DashboardController::class, 'exportOrderHistory'])->name('dashboard.export');
            Route::get('dashboard', [App\Http\Controllers\Seller\DashboardController::class, 'index'])->name('dashboard');

            // Seller Products
            Route::post('products/bulk-delete', [App\Http\Controllers\Seller\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
            Route::post('products/delete-image/{id}', [App\Http\Controllers\Seller\ProductController::class, 'deleteImage'])->name('products.delete-image');
            Route::get('product-tags/search', [App\Http\Controllers\Seller\ProductTagController::class, 'search'])->name('product-tags.search');
            Route::post('product-tags', [App\Http\Controllers\Seller\ProductTagController::class, 'store'])->name('product-tags.store');
            Route::get('categories/{id}/attributes', [App\Http\Controllers\Seller\CategoryController::class, 'getAttributes'])->name('categories.attributes');
            Route::resource('products', App\Http\Controllers\Seller\ProductController::class);

            // Seller Orders
            Route::get('orders', [App\Http\Controllers\Seller\OrderController::class, 'index'])->name('orders.index');
            Route::get('orders/{id}', [App\Http\Controllers\Seller\OrderController::class, 'show'])->name('orders.show');
            Route::get('orders/{id}/invoice', [App\Http\Controllers\Seller\OrderController::class, 'downloadInvoice'])->name('orders.invoice');
            Route::put('orders/{id}/status', [App\Http\Controllers\Seller\OrderController::class, 'updateStatus'])->name('orders.update-status');

            // Seller Withdrawals
            Route::get('withdrawals', [App\Http\Controllers\Seller\WithdrawalController::class, 'index'])->name('withdrawals.index');
            Route::get('withdrawals/create', [App\Http\Controllers\Seller\WithdrawalController::class, 'create'])->name('withdrawals.create');
            Route::post('withdrawals', [App\Http\Controllers\Seller\WithdrawalController::class, 'store'])->name('withdrawals.store');
            Route::get('withdrawals/{id}', [App\Http\Controllers\Seller\WithdrawalController::class, 'show'])->name('withdrawals.show');

            // Seller Profile
            Route::get('profile', [App\Http\Controllers\Seller\ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('profile', [App\Http\Controllers\Seller\ProfileController::class, 'update'])->name('profile.update');
        });
    });
});
