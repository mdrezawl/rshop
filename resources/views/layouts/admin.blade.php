<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - {{ config('app.name') }}</title>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('admin-styles')

    <!-- Admin Styles -->
    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 60px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f3f4f6;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100%;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h4 {
            margin: 0;
            font-weight: 700;
        }

        .sidebar-brand a {
            color: #fff;
            text-decoration: none;
        }

        .sidebar-nav {
            padding: 1rem 0;
            height: calc(100% - var(--header-height));
            overflow-y: auto;
        }

        .sidebar-nav .nav-item {
            margin: 0.25rem 0.75rem;
        }

        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sidebar-nav .nav-link.active {
            background: #3b82f6;
            color: #fff;
        }

        .sidebar-nav .nav-link i {
            width: 20px;
            text-align: center;
        }

        .sidebar-nav .nav-submenu {
            padding-left: 3rem;
            display: none;
        }

        .sidebar-nav .nav-submenu.show {
            display: block;
        }

        .sidebar-nav .nav-submenu .nav-link {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            height: var(--header-height);
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
        }

        .header-toggle:hover {
            background: #f3f4f6;
        }

        .page-content {
            padding: 1.5rem;
        }

        .stat-card {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        .table th {
            font-weight: 600;
            color: #374151;
            background-color: #f9fafb;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .table td {
            vertical-align: middle;
            padding: 1rem 1.5rem;
            color: #4b5563;
        }

        .badge-status {
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }

        /* Laravel Native Pagination Styling */
        nav.d-flex.justify-items-center.justify-content-between {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }

        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .page-item .page-link {
            border: 1px solid #e5e7eb;
            padding: 8px 14px;
            border-radius: 8px !important;
            color: #4b5563;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .page-item.active .page-link {
            background-color: #3b82f6;
            border-color: #3b82f6;
            color: #fff;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.4);
        }

        .page-item:not(.active) .page-link:hover {
            background-color: #f3f4f6;
            border-color: #d1d5db;
            color: #1f2937;
        }

        .page-item.disabled .page-link {
            background-color: #f9fafb;
            color: #9ca3af;
            border-color: #e5e7eb;
        }

        p.small.text-muted {
            margin-bottom: 0;
            color: #6b7280 !important;
            font-size: 0.875rem !important;
        }

        p.small.text-muted .fw-semibold {
            color: #1f2937;
            font-weight: 600;
        }

        /* Enhanced Card and Header Styling */
        .card {
            border: 1px solid #e5e7eb;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #3b82f6;
            border-color: #3b82f6;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex flex-column align-items-start justify-content-center py-3 px-4">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none mb-1">
                <h4 class="mb-0 text-white"><i class="fas fa-cube me-2"></i>Admin Panel</h4>
            </a>
            <a href="{{ route('home') }}" target="_blank"
                class="text-white-50 text-decoration-none small d-flex align-items-center hover-opacity">
                <i class="fas fa-external-link-alt me-1" style="font-size: 0.7rem;"></i>View Site
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                @auth('admin')
                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('dashboard'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('products'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                href="{{ route('admin.products.index') }}">
                                <i class="fas fa-box"></i> Products
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('dashboard'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                href="{{ route('admin.pages.index') }}">
                                <i class="fas fa-file-alt"></i> Pages
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('categories'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                href="{{ route('admin.categories.index') }}">
                                <i class="fas fa-th-large"></i> Categories
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('orders'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                href="{{ route('admin.orders.index') }}">
                                <i class="fas fa-shopping-cart"></i> Orders
                                @if(isset($adminPendingOrderCount) && $adminPendingOrderCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto">{{ $adminPendingOrderCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('coupons'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
                                href="{{ route('admin.coupons.index') }}">
                                <i class="fas fa-tag"></i> Coupons
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('users'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                href="{{ route('admin.users.index') }}">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('sellers'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.sellers.*') ? 'active' : '' }}"
                                href="{{ route('admin.sellers.index') }}">
                                <i class="fas fa-store"></i> Sellers
                                @if(isset($adminPendingSellerCount) && $adminPendingSellerCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto">{{ $adminPendingSellerCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('withdrawals'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}"
                                href="{{ route('admin.withdrawals.index') }}">
                                <i class="fas fa-money-bill-wave"></i> Seller Withdrawals
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.subscription-plans.*') || request()->routeIs('admin.seller-subscriptions.*') ? 'active' : '' }}"
                                href="#subsSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-file-contract"></i> Subscriptions
                                @php
                                    $pendingSubsParent = \App\Models\SellerSubscription::where('status', 'pending')->count();
                                @endphp
                                @if($pendingSubsParent > 0)
                                    <span class="badge bg-danger rounded-pill ms-2">{{ $pendingSubsParent }}</span>
                                @endif
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ request()->routeIs('admin.subscription-plans.*') || request()->routeIs('admin.seller-subscriptions.*') ? 'show' : '' }}"
                                id="subsSubmenu">
                                <a class="nav-link {{ request()->routeIs('admin.seller-subscriptions.*') ? 'active' : '' }}"
                                    href="{{ route('admin.seller-subscriptions.index') }}">
                                    Requests & History
                                    @php
                                        $pendingSubs = \App\Models\SellerSubscription::where('status', 'pending')->count();
                                    @endphp
                                    @if($pendingSubs > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto">{{ $pendingSubs }}</span>
                                    @endif
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.subscription-plans.*') ? 'active' : '' }}"
                                    href="{{ route('admin.subscription-plans.index') }}">
                                    Plans & Packages
                                </a>
                            </ul>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('chat'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}"
                                href="{{ route('admin.chat.index') }}">
                                <i class="fas fa-comments"></i> Support Chat
                                @if(isset($adminUnreadChatCount) && $adminUnreadChatCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto">{{ $adminUnreadChatCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif



                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}"
                            href="{{ route('admin.support-tickets.index') }}">
                            <i class="fas fa-ticket-alt"></i> Support Tickets
                            @if(isset($adminPendingTicketsCount) && $adminPendingTicketsCount > 0)
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $adminPendingTicketsCount }}</span>
                            @endif
                        </a>
                    </li>


                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('affiliates'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.affiliates.*') ? 'active' : '' }}"
                                href="#affiliatesSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-handshake"></i> Affiliates
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ request()->routeIs('admin.affiliates.*') ? 'show' : '' }}"
                                id="affiliatesSubmenu">
                                <a class="nav-link {{ request()->routeIs('admin.affiliates.index') || request()->routeIs('admin.affiliates.show') ? 'active' : '' }}"
                                    href="{{ route('admin.affiliates.index') }}">
                                    <i class="fas fa-users"></i> Manage Affiliates
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.affiliates.commissions') ? 'active' : '' }}"
                                    href="{{ route('admin.affiliates.commissions') }}">
                                    <i class="fas fa-check-circle"></i> Approve Commissions
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.affiliates.payouts') ? 'active' : '' }}"
                                    href="{{ route('admin.affiliates.payouts') }}">
                                    <i class="fas fa-hand-holding-usd"></i> Process Payouts
                                </a>
                            </ul>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('sellers'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.seller-products.*') ? 'active' : '' }}"
                                href="{{ route('admin.seller-products.index') }}">
                                <i class="fas fa-boxes"></i> Seller Products
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('reviews'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
                                href="{{ route('admin.reviews.index') }}">
                                <i class="fas fa-star"></i> Reviews
                                @if(isset($adminPendingReviewCount) && $adminPendingReviewCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto">{{ $adminPendingReviewCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))


                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.home-page.*') ? 'active' : '' }}"
                                href="{{ route('admin.home-page.index') }}">
                                <i class="fas fa-home"></i> Home Page Setup
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.hero-media.*') && !request()->routeIs('admin.hero-media.banners') ? 'active' : '' }}"
                                href="{{ route('admin.hero-media.index') }}">
                                <i class="fas fa-images"></i> Hero Banners
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.hero-media.banners') ? 'active' : '' }}"
                                href="{{ route('admin.hero-media.banners') }}">
                                <i class="fas fa-layer-group"></i> Promo Banners
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('products'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}"
                                href="{{ route('admin.media.index') }}">
                                <i class="fas fa-photo-video"></i> Gallery
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.popups.*') ? 'active' : '' }}"
                                href="{{ route('admin.popups.index') }}">
                                <i class="fas fa-bullhorn"></i> Popups
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.delivery-options.*') ? 'active' : '' }}"
                                href="{{ route('admin.delivery-options.index') }}">
                                <i class="fas fa-truck"></i> Delivery
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}"
                                href="{{ route('admin.payment-methods.index') }}">
                                <i class="fas fa-credit-card"></i> Payment Methods
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}" href="#seoSubmenu"
                                data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-search-dollar"></i> SEO Manager
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ request()->routeIs('admin.seo.*') ? 'show' : '' }}"
                                id="seoSubmenu">
                                <a class="nav-link {{ request()->routeIs('admin.seo.index') ? 'active' : '' }}"
                                    href="{{ route('admin.seo.index') }}">
                                    Settings
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.seo.redirects.*') ? 'active' : '' }}"
                                    href="{{ route('admin.seo.redirects.index') }}">
                                    Redirects (301/302)
                                </a>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                                href="{{ route('admin.settings.edit') }}">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.managers.*') || request()->routeIs('manager.*') ? 'active' : '' }}"
                                href="{{ route('admin.managers.index') }}">
                                <i class="fas fa-users-cog"></i> Managers & Roles
                            </a>
                        </li>
                    @endif


                    <li class="nav-item">
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link text-danger w-100"
                                style="border: none; background: none;">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="d-flex align-items-center">
                <button class="header-toggle me-3" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0">@yield('admin-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                @auth('admin')
                    <form action="{{ route('admin.clear-cache') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Clear System Cache">
                            <i class="fas fa-sync-alt me-1"></i> Clear Cache
                        </button>
                    </form>
                    <span class="text-muted">Welcome, {{ auth()->guard('admin')->user()->name ?? 'Admin' }}</span>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                            data-bs-toggle="dropdown">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 36px; height: 36px;">
                                <i class="fas fa-user"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Page Content -->
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('admin-content')
        </div>

        <footer class="py-3 text-center border-top bg-white mt-auto">
            <div class="container-fluid">
                <p class="mb-0 text-muted small">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </p>
            </div>
        </footer>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>

    @stack('admin-scripts')
</body>

</html>