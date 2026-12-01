<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Include Custom Functions (functions.php equivalent)
        if (file_exists(app_path('custom_functions.php'))) {
            require app_path('custom_functions.php');
        }

        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Skip view composers if running installer
        // This prevents DB connection errors before setup is complete
        try {
            if (request()->is('install') || request()->is('install/*')) {
                return;
            }
        } catch (\Exception $e) {
            // CLI or other context where request is not available
        }

        // Share cart count and basic settings with main layouts only
        \Illuminate\Support\Facades\View::composer(['layouts.master', 'layouts.admin', 'layouts.seller', 'layouts.affiliate'], function ($view) {
            if (request()->is('install*'))
                return;

            static $sharedData = null;

            if ($sharedData === null) {
                $cartCount = 0;
                try {
                    if (\Illuminate\Support\Facades\Auth::check()) {
                        $cart = \App\Models\Cart::where('user_id', \Illuminate\Support\Facades\Auth::id())->first();
                    } else {
                        $cart = \App\Models\Cart::where('guest_token', session()->getId())->first();
                    }

                    if ($cart) {
                        $cartCount = $cart->items()->sum('quantity');
                    }
                } catch (\Exception $e) {
                    // Silent fail
                }

                $currencySymbol = '$';
                try {
                    $currencySymbol = \App\Models\Setting::getInstance()->currency_symbol ?? '$';
                } catch (\Exception $e) {
                }

                $activeTheme = null;
                try {
                    $activeTheme = \App\Models\Theme::getActive();
                } catch (\Throwable $e) {
                }

                $sharedData = [
                    'sharedCartCount' => $cartCount,
                    'currentCurrency' => $currencySymbol,
                    'globalActiveTheme' => $activeTheme,
                ];
            }

            $view->with($sharedData);
        });

        // Share SEO Settings with master layout
        \Illuminate\Support\Facades\View::composer('layouts.master', function ($view) {
            if (request()->is('install*'))
                return;

            try {
                // Only proceed if DB is connected (simple check)
                if (!\Illuminate\Support\Facades\DB::connection()->getPdo()) {
                    return;
                }

                $seoSettings = \App\Models\Setting::getInstance();
                $view->with('seoSettings', $seoSettings);

                // Popup Logic
                $path = request()->path();
                // Ensure path has leading slash for matching logic if DB stores it that way
                // But DB might store '/' for root. request()->path() is '/' for root?
                // Actually request()->path() on root returns '/'.
                // If subpage: 'foo/bar'.
                // My data: '/' or '/foo/bar'.
                // So I need to match $path against stored routes.
                // Normalize: if $path doesn't start with /, add it.
                $normalizedPath = $path === '/' ? '/' : '/' . $path;

                $popup = \App\Models\Popup::where('is_active', true)
                    ->where(function ($query) use ($normalizedPath) {
                        $query->where('page_route', '*')
                            ->orWhere('page_route', $normalizedPath);
                    })
                    ->latest()
                    ->get(); // Get all matching active popups

                // Reset $activePopup
                $activePopup = null;

                foreach ($popup as $p) {
                    $shouldShow = true;

                    if (\Illuminate\Support\Facades\Auth::check()) {
                        // Check DB for last view
                        $lastView = \App\Models\UserPopupView::where('user_id', \Illuminate\Support\Facades\Auth::id())
                            ->where('popup_id', $p->id)
                            ->where('viewed_at', '>=', now()->subHours(24))
                            ->exists();
                        if ($lastView) {
                            $shouldShow = false;
                        }
                    } else {
                        // Check Cookie for last view
                        // Cookie name: popup_viewed_{id}
                        if (request()->hasCookie('popup_viewed_' . $p->id)) {
                            $shouldShow = false;
                        }
                    }

                    if ($shouldShow) {
                        $activePopup = $p;
                        break; // Show the first eligible popup
                    }
                }

                if ($activePopup) {
                    $view->with('activePopup', $activePopup);
                }

            } catch (\Exception $e) {
                // Should not happen, but safeguard
                $view->with('seoSettings', new \App\Models\Setting);
            }
        });

        // Share menu categories with header
        \Illuminate\Support\Facades\View::composer('components.header', function ($view) {
            if (request()->is('install*'))
                return;
            try {
                $menuCategories = \App\Models\Category::where('is_menu', true)->orderBy('name')->get();
                $view->with('menuCategories', $menuCategories);
            } catch (\Exception $e) {
                $view->with('menuCategories', collect());
            }
        });

        // Admin Unread Chat Count & Other Notifications
        \Illuminate\Support\Facades\View::composer('layouts.admin', function ($view) {
            $unreadCount = 0;
            $pendingOrders = 0;
            $pendingReviews = 0;
            $pendingSellers = 0;

            if (\Illuminate\Support\Facades\Auth::guard('admin')->check()) {
                try {
                    // Chat Count
                    $unreadCount = \Illuminate\Support\Facades\DB::table('chat_messages')
                        ->join('conversations', 'chat_messages.conversation_id', '=', 'conversations.id')
                        ->whereNull('conversations.user_id') // Support chats
                        ->where('chat_messages.sender_role', 'seller')
                        ->where('chat_messages.is_read', false)
                        ->count();

                    // Pending Orders Count
                    $pendingOrders = \Illuminate\Support\Facades\DB::table('orders')
                        ->where('order_status', 'pending')
                        ->count();

                    // Pending Reviews Count
                    $pendingReviews = \Illuminate\Support\Facades\DB::table('reviews')
                        ->where('status', 'pending')
                        ->count();

                    // Pending Sellers Count
                    $pendingSellers = \Illuminate\Support\Facades\DB::table('sellers')
                        ->where('status', 'pending')
                        ->count();

                    // Pending Tickets Count
                    $pendingTickets = \Illuminate\Support\Facades\DB::table('support_tickets')
                        ->where('status', 'pending')
                        ->count();

                } catch (\Exception $e) {
                }
            }
            $view->with('adminUnreadChatCount', $unreadCount);
            $view->with('adminPendingOrderCount', $pendingOrders);
            $view->with('adminPendingReviewCount', $pendingReviews);
            $view->with('adminPendingSellerCount', $pendingSellers ?? 0);
            $view->with('adminPendingTicketsCount', $pendingTickets ?? 0);
        });

        // Seller Unread Chat Count & Pending Orders
        \Illuminate\Support\Facades\View::composer('layouts.seller', function ($view) {
            $unreadCount = 0;
            $pendingOrderCount = 0;

            if (\Illuminate\Support\Facades\Auth::guard('seller')->check()) {
                try {
                    $sellerId = \Illuminate\Support\Facades\Auth::guard('seller')->id();

                    // Chat Count
                    $unreadCount = \Illuminate\Support\Facades\DB::table('chat_messages')
                        ->join('conversations', 'chat_messages.conversation_id', '=', 'conversations.id')
                        ->where('conversations.seller_id', $sellerId)
                        ->whereIn('chat_messages.sender_role', ['user', 'admin'])
                        ->where('chat_messages.is_read', false)
                        ->count();

                    // Pending Order Count
                    $pendingOrderCount = \App\Models\Order::where('order_status', 'pending')
                        ->where(function ($q) use ($sellerId) {
                            $q->where('seller_id', $sellerId)
                                ->orWhereHas('items.product', function ($subQ) use ($sellerId) {
                                    $subQ->where('seller_id', $sellerId);
                                });
                        })
                        ->count();

                } catch (\Exception $e) {
                }
            }
            $view->with('sellerUnreadChatCount', $unreadCount);
            $view->with('sellerPendingOrderCount', $pendingOrderCount);
        });

        // Dynamic Mail Config
        try {
            // Do not run if installing
            if (request()->is('install*'))
                return;

            // Only override if not in console (to avoid issues during migrations)
            // OR check if table exists first if we want it in console (e.g. for queue workers)
            // For now, simpler check:
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::getInstance();

                if ($settings->mail_host) {
                    config([
                        'mail.default' => $settings->mail_mailer ?? 'smtp',
                        'mail.mailers.smtp.host' => $settings->mail_host,
                        'mail.mailers.smtp.port' => (int) $settings->mail_port,
                        'mail.mailers.smtp.encryption' => $settings->mail_encryption ?: null,
                        'mail.mailers.smtp.username' => $settings->mail_username,
                        'mail.mailers.smtp.password' => $settings->mail_password,
                        'mail.from.address' => $settings->mail_from_address,
                        'mail.from.name' => $settings->mail_from_name,
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log or ignore if DB not ready
        }
    }
}
