<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Affiliate\Auth\AffiliateAuthController;
use App\Http\Controllers\Affiliate\AffiliateDashboardController;

/*
|--------------------------------------------------------------------------
| Affiliate Routes
|--------------------------------------------------------------------------
*/

// Affiliate Authentication Routes (Public)
Route::prefix('affiliate')->name('affiliate.')->group(function () {
    // Login
    Route::get('/', [AffiliateAuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [AffiliateAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AffiliateAuthController::class, 'login'])->name('login.submit');

    // Register
    Route::get('/register', [AffiliateAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AffiliateAuthController::class, 'register'])->name('register.submit');
});

// Affiliate Dashboard Routes (Protected)
Route::middleware(['auth:affiliate'])->prefix('affiliate')->name('affiliate.')->group(function () {
    // Logout
    Route::post('/logout', [AffiliateAuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [AffiliateDashboardController::class, 'index'])->name('dashboard');

    // Commissions
    Route::get('/commissions', [AffiliateDashboardController::class, 'commissions'])->name('commissions');

    // Links
    Route::get('/links', [AffiliateDashboardController::class, 'links'])->name('links');

    // Payouts
    Route::get('/payouts', [AffiliateDashboardController::class, 'payouts'])->name('payouts');
    Route::post('/payouts/request', [AffiliateDashboardController::class, 'requestPayout'])->name('payouts.request');

    // Settings
    Route::get('/settings', [AffiliateDashboardController::class, 'settings'])->name('settings');
    Route::put('/settings', [AffiliateDashboardController::class, 'updateSettings'])->name('settings.update');
});
