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

    @stack('styles')

    <style>
        body {
            font-family: 'Inter', 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }


        .seller-navbar {
            background: #ffffff;
            padding: 1rem 0;
            box-shadow: 0 4px 6px rgba(17, 45, 78, 0.1);
            border-bottom: 1px solid #dbe2ef;
        }

        .seller-navbar .navbar-brand {
            color: #112d4e;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .seller-navbar .nav-link {
            color: #1e293b;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .seller-navbar .nav-link:hover {
            background: #f0f4ff;
            color: #3f72af;
        }

        .seller-navbar .nav-link.active {
            background: #f0f4ff;
            color: #3f72af;
        }

        .seller-sidebar {
            background: white;
            min-height: calc(100vh - 72px);
            border-right: 1px solid #e5e7eb;
            padding: 1.5rem 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: #374151;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            background: #f9fafb;
            color: #667eea;
        }

        .sidebar-link.active {
            background: #f0f4ff;
            color: #667eea;
            border-left-color: #667eea;
            font-weight: 600;
        }

        .sidebar-link i {
            width: 24px;
            margin-right: 12px;
        }

        .main-content {
            min-height: calc(100vh - 72px);
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-around;
            padding: 0.5rem 0;
            z-index: 1030;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #64748b;
            font-size: 0.7rem;
            width: 100%;
            padding: 0.25rem 0;
        }

        .mobile-nav-item i {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }

        .mobile-nav-item.active {
            color: #3f72af;
            font-weight: 600;
        }

        @media (min-width: 768px) {
            .mobile-bottom-nav {
                display: none;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-bottom: 70px;
                /* Height of bottom nav */
            }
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
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 seller-sidebar d-none d-md-block">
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
                    <a href="{{ route('seller.chat.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.chat.*') ? 'active' : '' }}">
                        <i class="fas fa-comments"></i>
                        <span>Chats</span>
                        @if(isset($sellerUnreadChatCount) && $sellerUnreadChatCount > 0)
                            <span class="badge bg-danger rounded-pill ms-auto">{{ $sellerUnreadChatCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('seller.subscription.index') }}"
                        class="sidebar-link {{ request()->routeIs('seller.subscription.*') ? 'active' : '' }}">
                        <i class="fas fa-file-contract"></i>
                        <span>Subscription</span>
                        @if(\App\Models\SubscriptionPlan::where('new_sellers_only', true)->where('is_active', true)->exists())
                            <span class="badge bg-success rounded-pill ms-auto">New Offer</span>
                        @endif
                    </a>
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
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                @yield('content')

                <footer class="py-3 text-center border-top mt-auto">
                    <div class="container-fluid">
                        <p class="mb-0 text-muted small">
                            &copy; {{ date('Y') }} {{ get_site_name() }}. All rights reserved.
                        </p>
                    </div>
                </footer>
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
    </nav>

    @stack('scripts')
</body>

</html>