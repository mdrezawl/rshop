<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seller Dashboard') - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    @stack('styles')

    <style>
        body {
            font-family: 'Outfit', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f0f2f5;
            color: #2d3748;
        }


        .seller-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 0.75rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .seller-navbar .navbar-brand {
            color: #1a202c;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
        }

        .seller-navbar .nav-link {
            color: #4a5568;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .seller-navbar .nav-link:hover {
            background: rgba(63, 114, 175, 0.08);
            color: #3f72af;
            transform: translateY(-1px);
        }

        .seller-navbar .nav-link.active {
            background: #3f72af;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(63, 114, 175, 0.25);
        }

        .seller-sidebar {
            background: #ffffff;
            min-height: calc(100vh - 72px);
            border-right: 1px solid #e2e8f0;
            padding: 1.5rem 1rem;
            position: sticky;
            top: 72px;
            width: 250px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1.25rem;
            color: #718096;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 14px;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .sidebar-link:hover {
            background: #f7fafc;
            color: #3f72af;
            padding-left: 1.5rem;
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #3f72af 0%, #2c5282 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(63, 114, 175, 0.3);
        }

        .sidebar-link i {
            width: 24px;
            margin-right: 14px;
            font-size: 1.1rem;
        }

        .main-content {
            min-height: calc(100vh - 72px);
            padding: 1.5rem 2rem;
            display: flex;
            flex-direction: column;
            background-color: #f8fafc;
            flex-grow: 1;
            min-width: 0;
            overflow-x: hidden;
        }

        .content-wrapper {
            width: 100%;
            max-width: 100%;
            margin: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0px;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0.5rem;
            z-index: 1050;
            box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.08);
            border-radius: 24px 24px 0 0;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #a0aec0;
            font-size: 0.65rem;
            font-weight: 600;
            transition: all 0.3s;
            flex: 1;
        }

        .mobile-nav-item i {
            font-size: 1.4rem;
            margin-bottom: 4px;
            transition: transform 0.3s;
        }

        .mobile-nav-item.active {
            color: #3f72af;
        }

        .mobile-nav-item.active i {
            transform: translateY(-5px);
        }

        @media (min-width: 768px) {
            .mobile-bottom-nav {
                display: none;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-bottom: 90px;
                /* Height of bottom nav */
            }

            .main-content {
                padding: 1.25rem;
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, #3f72af 0%, #2c5282 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(63, 114, 175, 0.2);
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            border-radius: 12px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(63, 114, 175, 0.3);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg seller-navbar navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('seller.dashboard') }}">
                @if(get_logo())
                    <img src="{{ get_logo() }}" alt="{{ get_site_name() }}" style="height: 40px;" class="me-2">
                @else
                    <span class="me-2">{{ get_site_name() }}</span>
                @endif
                <span class="badge bg-primary-subtle text-primary rounded-pill fw-normal"
                    style="font-size: 0.75rem;">Seller</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sellerNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="sellerNav">
                <!-- Mobile Only Menu -->
                <ul class="navbar-nav d-md-none mb-3 border-bottom pb-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}"
                            href="{{ route('seller.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}"
                            href="{{ route('seller.products.index') }}">
                            <i class="fas fa-box me-2"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}"
                            href="{{ route('seller.orders.index') }}">
                            <i class="fas fa-shopping-cart me-2"></i>Orders
                            @if(isset($sellerPendingOrderCount) && $sellerPendingOrderCount > 0)
                                <span class="badge bg-danger rounded-pill ms-2">{{ $sellerPendingOrderCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.chat.*') ? 'active' : '' }}"
                            href="{{ route('seller.chat.index') }}">
                            <i class="fas fa-comments me-2"></i>Chats
                            @if(isset($sellerUnreadChatCount) && $sellerUnreadChatCount > 0)
                                <span class="badge bg-danger rounded-pill ms-2">{{ $sellerUnreadChatCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.withdrawals.*') ? 'active' : '' }}"
                            href="{{ route('seller.withdrawals.index') }}">
                            <i class="fas fa-money-bill-wave me-2"></i>Withdrawals
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.profile.*') ? 'active' : '' }}"
                            href="{{ route('seller.profile.edit') }}">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.banners.*') ? 'active' : '' }}"
                            href="{{ route('seller.banners.index') }}">
                            <i class="fas fa-image me-2"></i>Shop Banners
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.coupons.*') ? 'active' : '' }}"
                            href="{{ route('seller.coupons.index') }}">
                            <i class="fas fa-tags me-2"></i>Coupons
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.shipping.*') ? 'active' : '' }}"
                            href="{{ route('seller.shipping.index') }}">
                            <i class="fas fa-truck me-2"></i>Shipping & Delivery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.shop-design.*') ? 'active' : '' }}"
                            href="{{ route('seller.shop-design.index') }}">
                            <i class="fas fa-paint-brush me-2"></i>Shop Design
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vendor.shop', Auth::guard('seller')->id()) }}"
                            target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>View Store
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>{{ Auth::guard('seller')->user()->shop_name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('seller.profile.edit') }}">
                                    <i class="fas fa-user-edit me-2"></i>Edit Profile
                                </a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('seller.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Layout -->
    <div class="container-fluid p-0">
        <div class="d-flex flex-row">
            <!-- Sidebar -->
            <div class="seller-sidebar d-none d-md-block flex-shrink-0" style="width: 250px;">
                <nav>
                    <a href="{{ route('seller.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('seller.products.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        <span>Products</span>
                    </a>
                    <a href="{{ route('seller.orders.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Orders</span>
                        @if(isset($sellerPendingOrderCount) && $sellerPendingOrderCount > 0)
                            <span class="badge bg-danger rounded-pill ms-auto">{{ $sellerPendingOrderCount }}</span>
                        @endif
                    </a>
                    @if(is_feature_enabled('LiveChat'))
                        <a href="{{ route('seller.chat.index') }}"
                            class="sidebar-link {{ request()->routeIs('seller.chat.*') ? 'active' : '' }}">
                            <i class="fas fa-comments"></i>
                            <span>Chats</span>
                            @if(isset($sellerUnreadChatCount) && $sellerUnreadChatCount > 0)
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $sellerUnreadChatCount }}</span>
                            @endif
                        </a>
                    @endif

                    @if(is_feature_enabled('Subscription'))
                        <a href="{{ route('seller.subscription.index') }}"
                            class="sidebar-link {{ request()->routeIs('seller.subscription.*') ? 'active' : '' }}">
                            <i class="fas fa-file-contract"></i>
                            <span>Subscription</span>
                            @if(\App\Models\SubscriptionPlan::where('new_sellers_only', true)->where('is_active', true)->exists())
                                <span class="badge bg-success rounded-pill ms-auto">New Offer</span>
                            @endif
                        </a>
                    @endif

                    <a href="{{ route('seller.withdrawals.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.withdrawals.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Withdrawals</span>
                    </a>
                    <a href="{{ route('seller.profile.edit') }}"
                        class="sidebar-link {{ request()->routeIs('seller.profile.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                    <a href="{{ route('seller.banners.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.banners.*') ? 'active' : '' }}">
                        <i class="fas fa-image"></i>
                        <span>Shop Banners</span>
                    </a>

                    @if(is_feature_enabled('CouponSystem'))
                        <a href="{{ route('seller.coupons.index') }}"
                            class="sidebar-link {{ request()->routeIs('seller.coupons.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            <span>Coupons</span>
                        </a>
                    @endif

                    @if(is_feature_enabled('ShippingMatrix'))
                        <a href="{{ route('seller.shipping.index') }}"
                            class="sidebar-link {{ request()->routeIs('seller.shipping.*') ? 'active' : '' }}">
                            <i class="fas fa-truck"></i>
                            <span>Shipping & Delivery</span>
                        </a>
                    @endif

                    @if(is_feature_enabled('AiShopDesigner'))
                        <a href="{{ route('seller.shop-design.index') }}"
                            class="sidebar-link {{ request()->routeIs('seller.shop-design.*') ? 'active' : '' }}">
                            <i class="fas fa-paint-brush"></i>
                            <span>Shop Design</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Main Content -->
            <div class="main-content flex-grow-1" style="min-width: 0;">
                <div class="content-wrapper">
                    @yield('content')

                    <footer class="py-4 text-center border-top mt-auto">
                        <div class="container-fluid">
                            <p class="mb-0 text-muted small">
                                &copy; {{ date('Y') }} {{ get_site_name() }}. All rights reserved.
                            </p>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="app-toast" class="toast align-items-center text-bg-success border-0" role="status" aria-live="polite"
            aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toast-body">Done.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showToast('{{ session('success') }}', 'success');
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showToast('{{ session('error') }}', 'error');
            });
        </script>
    @endif

    <script>
        function showToast(message, type = 'success') {
            const toastEl = document.getElementById('app-toast');
            const body = document.getElementById('toast-body');
            body.textContent = message;
            toastEl.classList.remove('text-bg-success', 'text-bg-danger');
            toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3000 }).show();
        }
    </script>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-bottom-nav d-md-none">
        <a href="{{ route('seller.dashboard') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('seller.products.index') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
            <i class="fas fa-box"></i>
            <span>Products</span>
        </a>
        <a href="{{ route('seller.orders.index') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.orders.*') ? 'active' : '' }} position-relative">
            <i class="fas fa-shopping-cart"></i>
            <span>Orders</span>
            @if(isset($sellerPendingOrderCount) && $sellerPendingOrderCount > 0)
                <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger"
                    style="font-size: 0.5rem; padding: 0.25em 0.4em;">
                    {{ $sellerPendingOrderCount }}
                </span>
            @endif
        </a>
        <a href="{{ route('seller.chat.index') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.chat.*') ? 'active' : '' }} position-relative">
            <i class="fas fa-comments"></i>
            <span>Chats</span>
            @if(isset($sellerUnreadChatCount) && $sellerUnreadChatCount > 0)
                <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger"
                    style="font-size: 0.5rem; padding: 0.25em 0.4em;">
                    {{ $sellerUnreadChatCount }}
                </span>
            @endif
        </a>
        <a href="{{ route('seller.withdrawals.index') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.withdrawals.*') ? 'active' : '' }}">
            <i class="fas fa-money-bill-wave"></i>
            <span>Withdrawals</span>
        </a>
        <a href="{{ route('seller.profile.edit') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.profile.*') ? 'active' : '' }}">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
        <a href="{{ route('seller.shop-design.index') }}"
            class="mobile-nav-item {{ request()->routeIs('seller.shop-design.*') ? 'active' : '' }}">
            <i class="fas fa-paint-brush"></i>
            <span>Design</span>
        </a>
    </nav>

    @stack('scripts')
</body>

</html>