<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Affiliate Dashboard - {{ config('app.name') }}</title>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('admin-styles')

    <!-- Affiliate Styles (Matching Admin Section) -->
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

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            padding: 0.5rem 0.25rem;
            border-top: 1px solid #e5e7eb;
            padding-bottom: calc(0.5rem + env(safe-area-inset-bottom));
        }

        .mobile-bottom-nav-inner {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #6b7280;
            font-size: 0.75rem;
            gap: 0.25rem;
            padding: 0.25rem;
            transition: color 0.2s;
            flex: 1;
        }

        .mobile-nav-item i {
            font-size: 1.25rem;
        }

        .mobile-nav-item.active {
            color: #3b82f6;
        }

        @media (max-width: 768px) {
            .mobile-bottom-nav {
                display: block;
            }

            .main-content {
                padding-bottom: 4rem;
                /* For space for the fixed nav */
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex flex-column align-items-start justify-content-center py-3 px-4">
            <a href="{{ route('affiliate.dashboard') }}" class="text-decoration-none mb-1">
                <h4 class="mb-0 text-white"><i class="fas fa-handshake me-2"></i>Affiliate Panel</h4>
            </a>
            <a href="{{ route('home') }}" target="_blank"
                class="text-white-50 text-decoration-none small d-flex align-items-center hover-opacity">
                <i class="fas fa-external-link-alt me-1" style="font-size: 0.7rem;"></i>View Site
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                @auth('affiliate')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('affiliate.dashboard') ? 'active' : '' }}"
                            href="{{ route('affiliate.dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('affiliate.links') ? 'active' : '' }}"
                            href="{{ route('affiliate.links') }}">
                            <i class="fas fa-link"></i> Get Links
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('affiliate.commissions') ? 'active' : '' }}"
                            href="{{ route('affiliate.commissions') }}">
                            <i class="fas fa-dollar-sign"></i> Commissions
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('affiliate.payouts') ? 'active' : '' }}"
                            href="{{ route('affiliate.payouts') }}">
                            <i class="fas fa-money-bill-wave"></i> Payouts
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('affiliate.settings') ? 'active' : '' }}"
                            href="{{ route('affiliate.settings') }}">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('affiliate.logout') }}" method="POST">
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
                @auth('affiliate')
                    <div class="d-none d-md-block text-end me-2">
                        <span class="d-block text-dark fw-bold small">Welcome, {{ auth()->guard('affiliate')->user()->name }}</span>
                        <span class="d-block text-muted tiny" style="font-size: 0.7rem;">@ {{ auth()->guard('affiliate')->user()->username }}</span>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle no-caret"
                            data-bs-toggle="dropdown">
                            <img src="{{ auth()->guard('affiliate')->user()->getProfileImageUrl() }}" 
                                alt="Profile" class="rounded-circle shadow-sm border border-2 border-white" 
                                style="width: 40px; height: 40px; object-fit: cover;">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('affiliate.settings') }}">Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('affiliate.logout') }}" method="POST">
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

        <!-- Mobile Bottom Nav -->
        @auth('affiliate')
            <nav class="mobile-bottom-nav">
                <div class="mobile-bottom-nav-inner flex-nowrap">
                    <a href="{{ route('affiliate.dashboard') }}"
                        class="mobile-nav-item {{ request()->routeIs('affiliate.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('affiliate.links') }}"
                        class="mobile-nav-item {{ request()->routeIs('affiliate.links') ? 'active' : '' }}">
                        <i class="fas fa-link"></i>
                        <span>Links</span>
                    </a>
                    <a href="{{ route('affiliate.commissions') }}"
                        class="mobile-nav-item {{ request()->routeIs('affiliate.commissions') ? 'active' : '' }}">
                        <i class="fas fa-dollar-sign"></i>
                        <span>Earnings</span>
                    </a>
                    <a href="{{ route('affiliate.settings') }}"
                        class="mobile-nav-item {{ request()->routeIs('affiliate.settings') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </nav>
        @endauth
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