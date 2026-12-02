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
    @stack('styles')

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
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            flex-shrink: 0;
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
            padding: 1rem 0 2rem 0;
            flex: 1;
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
            padding-left: 1.25rem;
            list-style: none;
            margin: 0.25rem 0.5rem 0.5rem 1rem;
            border-left: 2px solid rgba(255, 255, 255, 0.12);
        }

        .sidebar-nav .nav-submenu.show {
            display: block;
        }

        .sidebar-nav .nav-submenu .nav-link {
            font-size: 0.82rem;
            padding: 0.4rem 0.75rem;
            color: rgba(255, 255, 255, 0.65);
            display: flex;
            align-items: center;
        }

        .sidebar-nav .nav-submenu .nav-link:hover,
        .sidebar-nav .nav-submenu .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-accordion-btn {
            cursor: pointer;
            user-select: none;
        }

        .sidebar-accordion-btn .chevron-icon {
            transition: transform 0.2s ease;
        }

        .sidebar-accordion-btn[aria-expanded="true"] .chevron-icon {
            transform: rotate(180deg);
        }

        .sidebar-mode-pill {
            font-size: 0.68rem;
            letter-spacing: 0.5px;
            font-weight: 700;
            text-transform: uppercase;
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

        .dropdown-menu {
            z-index: 1060;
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

        /* Sidebar Interactive Mode & Theme Switcher */
        .sidebar-mode-switcher-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            background: rgba(15, 23, 42, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 30px;
            padding: 4px 6px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.35);
        }

        .sidebar-mode-switcher-pill:hover,
        .dropdown.show .sidebar-mode-switcher-pill {
            background: rgba(30, 41, 59, 0.95);
            border-color: rgba(255, 255, 255, 0.28);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
            transform: translateY(-1px);
        }

        .mode-pill-active {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 4px 10px;
            border-radius: 20px;
            transition: all 0.2s ease;
        }

        .mode-pill-active.active-ecommerce {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.45);
        }

        .mode-pill-active.active-business {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: #0f172a;
            box-shadow: 0 2px 8px rgba(6, 182, 212, 0.45);
        }

        .mode-pill-active.active-blog {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.45);
        }

        .mode-pill-active.active-portal {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #0f172a;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.45);
        }

        .mode-pill-action {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.08);
            font-size: 0.72rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            transition: all 0.2s ease;
        }

        .sidebar-mode-switcher-pill:hover .mode-pill-action,
        .dropdown.show .mode-pill-action {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }

        .switcher-chevron {
            font-size: 0.6rem;
            transition: transform 0.25s ease;
        }

        .dropdown.show .switcher-chevron {
            transform: rotate(180deg);
            color: #f59e0b !important;
        }

        .sidebar-theme-dropdown-menu {
            min-width: 236px;
            width: 100%;
            background: #1e293b !important;
            border: 1px solid rgba(255, 255, 255, 0.16) !important;
            border-radius: 14px !important;
            margin-top: 8px !important;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.05) !important;
            overflow: hidden;
            animation: switcherMenuFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 1060 !important;
        }

        .sidebar-theme-dropdown-menu .dropdown-item {
            color: #cbd5e1;
            padding: 8px 14px;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .sidebar-theme-dropdown-menu .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar-theme-dropdown-menu .dropdown-item.active {
            background: rgba(13, 110, 253, 0.22) !important;
            color: #93c5fd !important;
        }

        @keyframes switcherMenuFadeIn {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>

<body>
    @php
        try {
            $sidebarTheme = $activeTheme ?? ($globalActiveTheme ?? \App\Models\Theme::getActive());
        } catch (\Throwable $e) {
            $sidebarTheme = null;
        }
        $sidebarArchetype = $sidebarTheme ? $sidebarTheme->archetype : 'ecommerce';
        $isStoreRoute = request()->routeIs('admin.products.*') || 
                        request()->routeIs('admin.categories.*') || 
                        request()->routeIs('admin.orders.*') || 
                        request()->routeIs('admin.coupons.*') || 
                        request()->routeIs('admin.flash-sales.*') || 
                        request()->routeIs('admin.sellers.*') || 
                        request()->routeIs('admin.seller-products.*') || 
                        request()->routeIs('admin.withdrawals.*') || 
                        request()->routeIs('admin.subscription-plans.*') || 
                        request()->routeIs('admin.delivery-options.*') || 
                        request()->routeIs('admin.payment-methods.*');
        $isUniversalCmsRoute = request()->routeIs('admin.properties.*') || 
                               request()->routeIs('admin.inquiries.*') || 
                               request()->routeIs('admin.blog-posts.*') || 
                               request()->routeIs('admin.services.*');
        try {
            $globalActiveTheme = \App\Models\Theme::getActive();
            $globalAllThemes = \App\Models\Theme::all();
        } catch(\Throwable $e) {
            $globalActiveTheme = null;
            $globalAllThemes = collect();
        }
        try {
            $sidebarNewInquiriesCount = \App\Models\CmsInquiry::where('status', 'New')->count();
            $sidebarBlogCommentsCount = \App\Models\BlogComment::count();
        } catch (\Throwable $e) {
            $sidebarNewInquiriesCount = 0;
            $sidebarBlogCommentsCount = 0;
        }
    @endphp

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex flex-column align-items-start justify-content-center px-3 py-3" style="height: auto; min-height: 80px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
            <div class="d-flex align-items-center justify-content-between w-100 mb-2">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-flex align-items-center">
                    <div class="rounded-2 d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; background: rgba(59, 130, 246, 0.22); color: #60a5fa; border: 1px solid rgba(96, 165, 250, 0.3);">
                        <i class="fas fa-cube" style="font-size: 0.9rem;"></i>
                    </div>
                    <span class="fs-5 text-white fw-bold">Admin Panel</span>
                </a>
                <a href="{{ route('home') }}" target="_blank"
                    class="text-white-50 text-decoration-none small hover-opacity p-1 rounded" title="Open Frontend in New Tab">
                    <i class="fas fa-arrow-up-right-from-square" style="font-size: 0.75rem;"></i>
                </a>
            </div>
            
            {{-- Mode & Theme Interactive Switcher Pill --}}
            <div class="dropdown w-100 position-relative" id="sidebarThemeDropdownWrapper">
                <div class="sidebar-mode-switcher-pill" data-bs-toggle="dropdown" aria-expanded="false" role="button" title="Click to quick switch theme or mode">
                    {{-- Left Segment: Active Mode Pill --}}
                    @if($sidebarArchetype === 'ecommerce')
                        <div class="mode-pill-active active-ecommerce">
                            <i class="fas fa-shopping-cart"></i>
                            <span>E-COMMERCE</span>
                        </div>
                    @elseif($sidebarArchetype === 'business')
                        <div class="mode-pill-active active-business">
                            <i class="fas fa-briefcase"></i>
                            <span>CORPORATE</span>
                        </div>
                    @elseif($sidebarArchetype === 'blog')
                        <div class="mode-pill-active active-blog">
                            <i class="fas fa-feather-alt"></i>
                            <span>BLOG</span>
                        </div>
                    @else
                        <div class="mode-pill-active active-portal">
                            <i class="fas fa-city"></i>
                            <span>PORTAL</span>
                        </div>
                    @endif
                    
                    {{-- Right Segment: Theme Switch Trigger --}}
                    <div class="mode-pill-action">
                        <i class="fas fa-sliders-h text-warning"></i>
                        <span>Themes</span>
                        <i class="fas fa-chevron-down switcher-chevron text-white-50 ms-0.5"></i>
                    </div>
                </div>

                {{-- Interactive Dropdown Menu --}}
                <div class="dropdown-menu dropdown-menu-dark shadow-lg sidebar-theme-dropdown-menu">
                    <div class="dropdown-header px-3 py-2 border-bottom border-secondary border-opacity-25 d-flex align-items-center justify-content-between">
                        <span class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.8px; color: #94a3b8;">
                            <i class="fas fa-sliders-h text-warning me-1"></i> Quick Switch Mode
                        </span>
                        <a href="{{ route('admin.themes.index') }}" class="text-info text-decoration-none small" style="font-size: 0.68rem;">
                            Studio &rarr;
                        </a>
                    </div>
                    
                    <div class="py-1" style="max-height: 260px; overflow-y: auto;">
                        @foreach($globalAllThemes as $themeItem)
                            @php
                                $isThActive = $globalActiveTheme && $globalActiveTheme->id == $themeItem->id;
                                $archIcons = [
                                    'ecommerce' => 'fas fa-shopping-cart text-primary',
                                    'business' => 'fas fa-briefcase text-info',
                                    'blog' => 'fas fa-feather-alt text-success',
                                    'custom' => 'fas fa-city text-warning',
                                    'real_estate' => 'fas fa-city text-warning',
                                ];
                                $archIcon = $archIcons[$themeItem->archetype] ?? 'fas fa-palette text-secondary';
                            @endphp
                            <a class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $isThActive ? 'active fw-bold' : '' }}" 
                               href="javascript:void(0)" 
                               onclick="adminGlobalThemeSwitch({{ $themeItem->id }})">
                                <div class="d-flex align-items-center gap-2 overflow-hidden me-2">
                                    <i class="{{ $archIcon }}" style="font-size: 0.8rem; width: 14px;"></i>
                                    <span class="text-truncate" style="font-size: 0.78rem;">{{ $themeItem->name }}</span>
                                </div>
                                <div>
                                    @if($isThActive)
                                        <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.6rem;">
                                            <i class="fas fa-check me-1"></i> Active
                                        </span>
                                    @else
                                        <span class="badge rounded-pill text-uppercase px-2 py-1" style="background: rgba(148, 163, 184, 0.2); color: #cbd5e1; font-size: 0.55rem; letter-spacing: 0.3px;">
                                            {{ $themeItem->archetype }}
                                        </span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="p-2" style="border-top: 1px solid rgba(255, 255, 255, 0.12); background: rgba(0, 0, 0, 0.25);">
                        <a href="{{ route('admin.themes.index') }}" class="btn btn-sm btn-outline-warning w-100 fw-semibold d-flex align-items-center justify-content-center gap-1" style="font-size: 0.72rem; border-radius: 6px;">
                            <i class="fas fa-palette"></i> All Themes & AI Studio
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                @auth('admin')
                    {{-- 1. GLOBAL DASHBOARD & THEME STUDIO --}}
                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('dashboard'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-th-large"></i> Dashboard
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.themes.*') ? 'active' : '' }}"
                            href="{{ route('admin.themes.index') }}">
                            <i class="fas fa-palette text-warning"></i> Themes & AI Studio
                            <span class="badge bg-primary-subtle text-primary rounded-pill ms-auto" style="font-size: 0.68rem;">AI</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.plugins.index') || request()->routeIs('admin.features.*') ? 'active' : '' }}"
                            href="{{ route('admin.plugins.index') }}">
                            <i class="fas fa-sliders text-info"></i> CMS Features & Modules
                            @php
                                try {
                                    $activeModuleCount = count(array_filter(\Nwidart\Modules\Facades\Module::all(), fn($m) => $m->isEnabled()));
                                } catch(\Throwable $e) {
                                    $activeModuleCount = 0;
                                }
                            @endphp
                            <span class="badge bg-success-subtle text-success rounded-pill ms-auto" style="font-size: 0.68rem;">{{ $activeModuleCount }} Active</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.plugins.add') ? 'active' : '' }}"
                            href="{{ route('admin.plugins.add') }}" style="padding-left: 2.1rem; font-size: 0.85rem;">
                            <i class="fas fa-plus-circle text-primary"></i> Add Plugin
                            <span class="badge bg-primary-subtle text-primary rounded-pill ms-auto" style="font-size: 0.65rem;">Store</span>
                        </a>
                    </li>

                    {{-- 2. ARCHETYPE CONDITIONAL MENU --}}
                    @if($sidebarArchetype === 'ecommerce' && is_feature_enabled('Ecommerce', true))
                        {{-- ================= E-COMMERCE PRIMARY ================= --}}
                        <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                            Store & Products
                        </li>

                        @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('products'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                    href="{{ route('admin.products.index') }}">
                                    <i class="fas fa-box"></i> Products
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

                        @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('dashboard'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                    href="{{ route('admin.pages.index') }}">
                                    <i class="fas fa-file-alt"></i> Store Pages
                                </a>
                            </li>
                        @endif

                        @if(is_feature_enabled('CouponSystem') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('coupons')))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
                                    href="{{ route('admin.coupons.index') }}">
                                    <i class="fas fa-tag"></i> Coupons
                                </a>
                            </li>
                        @endif

                        @if(is_feature_enabled('FlashSales') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('products')))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.flash-sales.*') ? 'active' : '' }}"
                                    href="{{ route('admin.flash-sales.index') }}">
                                    <i class="fas fa-bolt"></i> Flash Sales
                                </a>
                            </li>
                        @endif

                        @if(is_feature_enabled('ShippingMatrix') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings')))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.delivery-options.*') ? 'active' : '' }}"
                                    href="{{ route('admin.delivery-options.index') }}">
                                    <i class="fas fa-truck"></i> Delivery Options
                                </a>
                            </li>
                        @endif

                        @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}"
                                    href="{{ route('admin.payment-methods.index') }}">
                                    <i class="fas fa-credit-card"></i> Payment Methods
                                </a>
                            </li>
                        @endif

                        {{-- Multi-Vendor / Sellers --}}
                        @if(is_feature_enabled('MultiVendor'))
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
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.seller-products.*') ? 'active' : '' }}"
                                        href="{{ route('admin.seller-products.index') }}">
                                        <i class="fas fa-boxes"></i> Seller Products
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
                        @endif

                        {{-- Collapsed Universal CMS Accordion for E-Commerce --}}
                        <li class="nav-item mt-2">
                            <a class="nav-link sidebar-accordion-btn {{ $isUniversalCmsRoute ? 'active' : '' }}"
                                href="#otherCmsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isUniversalCmsRoute ? 'true' : 'false' }}">
                                <i class="fas fa-cubes text-info"></i> Other CMS Modules
                                <i class="fas fa-chevron-down ms-auto chevron-icon" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ $isUniversalCmsRoute ? 'show' : '' }}" id="otherCmsSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"
                                        href="{{ route('admin.properties.index') }}">
                                        <i class="fas fa-city me-2 text-info"></i> Properties
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}"
                                        href="{{ route('admin.inquiries.index') }}">
                                        <i class="fas fa-envelope-open-text me-2 text-danger"></i> Inquiries & Leads
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"
                                        href="{{ route('admin.blog-posts.index') }}">
                                        <i class="fas fa-newspaper me-2 text-success"></i> Blog & Articles
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
                                        href="{{ route('admin.services.index') }}">
                                        <i class="fas fa-briefcase me-2 text-secondary"></i> Services
                                    </a>
                                </li>
                            </ul>
                        </li>

                    @elseif($sidebarArchetype === 'ecommerce' && !is_feature_enabled('Ecommerce', true))
                        {{-- ================= NON-COMMERCE CMS PRIMARY (ECOMMERCE DISABLED) ================= --}}
                        <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                            CMS Content & Modules
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
                                href="{{ route('admin.services.index') }}">
                                <i class="fas fa-briefcase text-info"></i> Services & Solutions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}"
                                href="{{ route('admin.inquiries.index') }}">
                                <i class="fas fa-envelope-open-text text-danger"></i> Inquiries & Leads
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                href="{{ route('admin.pages.index') }}">
                                <i class="fas fa-file-alt text-warning"></i> CMS Pages
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"
                                href="{{ route('admin.blog-posts.index') }}">
                                <i class="fas fa-newspaper text-success"></i> Blog & Articles
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"
                                href="{{ route('admin.properties.index') }}">
                                <i class="fas fa-city text-primary"></i> Properties & Listings
                            </a>
                        </li>

                    @elseif($sidebarArchetype === 'business')
                        {{-- ================= BUSINESS / CORPORATE PRIMARY ================= --}}
                        <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                            Corporate & Services
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
                                href="{{ route('admin.services.index') }}">
                                <i class="fas fa-briefcase text-info"></i> Services & Solutions
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}"
                                href="{{ route('admin.inquiries.index') }}">
                                <i class="fas fa-envelope-open-text text-danger"></i> Inquiries &amp; Leads
                                @if($sidebarNewInquiriesCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.65rem;">{{ $sidebarNewInquiriesCount }} New</span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                href="{{ route('admin.pages.index') }}">
                                <i class="fas fa-file-alt text-warning"></i> Corporate Pages
                            </a>
                        </li>

                        @if(is_feature_enabled('ProductReviews') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('reviews')))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
                                    href="{{ route('admin.reviews.index') }}">
                                    <i class="fas fa-star text-warning"></i> Client Reviews
                                </a>
                            </li>
                        @endif

                        {{-- Collapsed E-Commerce Accordion for Business --}}
                        @if(is_feature_enabled('Ecommerce', true))
                        <li class="nav-item mt-2">
                            <a class="nav-link sidebar-accordion-btn {{ $isStoreRoute ? 'active' : '' }}"
                                href="#storeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isStoreRoute ? 'true' : 'false' }}">
                                <i class="fas fa-shopping-bag text-primary"></i> Store & Catalog (Optional)
                                <i class="fas fa-chevron-down ms-auto chevron-icon" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ $isStoreRoute ? 'show' : '' }}" id="storeSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                        href="{{ route('admin.products.index') }}">
                                        <i class="fas fa-box me-2"></i> Products
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                        href="{{ route('admin.categories.index') }}">
                                        <i class="fas fa-th-large me-2"></i> Categories
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                        href="{{ route('admin.orders.index') }}">
                                        <i class="fas fa-shopping-cart me-2"></i> Orders
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.delivery-options.*') ? 'active' : '' }}"
                                        href="{{ route('admin.delivery-options.index') }}">
                                        <i class="fas fa-truck me-2"></i> Delivery
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}"
                                        href="{{ route('admin.payment-methods.index') }}">
                                        <i class="fas fa-credit-card me-2"></i> Payment Methods
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        {{-- Other CMS Modules for Business --}}
                        <li class="nav-item">
                            <a class="nav-link sidebar-accordion-btn {{ request()->routeIs('admin.blog-posts.*') || request()->routeIs('admin.properties.*') ? 'active' : '' }}"
                                href="#editorialSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('admin.blog-posts.*') || request()->routeIs('admin.properties.*') ? 'true' : 'false' }}">
                                <i class="fas fa-layer-group text-success"></i> Articles & Portfolios
                                <i class="fas fa-chevron-down ms-auto chevron-icon" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ request()->routeIs('admin.blog-posts.*') || request()->routeIs('admin.properties.*') ? 'show' : '' }}" id="editorialSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"
                                        href="{{ route('admin.blog-posts.index') }}">
                                        <i class="fas fa-newspaper me-2"></i> Blog & Articles
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"
                                        href="{{ route('admin.properties.index') }}">
                                        <i class="fas fa-city me-2"></i> Properties
                                    </a>
                                </li>
                            </ul>
                        </li>

                    @elseif($sidebarArchetype === 'blog')
                        {{-- ================= BLOG / MAGAZINE PRIMARY ================= --}}
                        <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                            Editorial & Publications
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"
                                href="{{ route('admin.blog-posts.index') }}">
                                <i class="fas fa-newspaper text-success"></i> Blog Articles
                                <span class="badge bg-success-subtle text-success rounded-pill ms-auto" style="font-size: 0.65rem;">Active</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                href="{{ route('admin.categories.index') }}">
                                <i class="fas fa-tags text-info"></i> Topics & Categories
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                href="{{ route('admin.pages.index') }}">
                                <i class="fas fa-file-alt text-warning"></i> Editorial Pages
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.blog-comments.*') ? 'active' : '' }}"
                                href="{{ route('admin.blog-comments.index') }}">
                                <i class="fas fa-comments text-primary"></i> Reader Comments
                                @if($sidebarBlogCommentsCount > 0)
                                    <span class="badge bg-primary-subtle text-primary rounded-pill ms-auto" style="font-size: 0.65rem;">{{ $sidebarBlogCommentsCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}"
                                href="{{ route('admin.inquiries.index') }}">
                                <i class="fas fa-envelope-open-text text-danger"></i> Reader Inquiries
                            </a>
                        </li>

                        {{-- Collapsed Merchandise Store for Blog --}}
                        <li class="nav-item mt-2">
                            <a class="nav-link sidebar-accordion-btn {{ $isStoreRoute ? 'active' : '' }}"
                                href="#storeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isStoreRoute ? 'true' : 'false' }}">
                                <i class="fas fa-tshirt text-primary"></i> Merchandise Store
                                <i class="fas fa-chevron-down ms-auto chevron-icon" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ $isStoreRoute ? 'show' : '' }}" id="storeSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                        href="{{ route('admin.products.index') }}">
                                        <i class="fas fa-box me-2"></i> Merch Products
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                        href="{{ route('admin.orders.index') }}">
                                        <i class="fas fa-shopping-cart me-2"></i> Store Orders
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.delivery-options.*') ? 'active' : '' }}"
                                        href="{{ route('admin.delivery-options.index') }}">
                                        <i class="fas fa-truck me-2"></i> Delivery
                                    </a>
                                </li>
                            </ul>
                        </li>

                    @else
                        {{-- ================= REAL ESTATE / CUSTOM PRIMARY ================= --}}
                        <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                            Real Estate & Properties
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"
                                href="{{ route('admin.properties.index') }}">
                                <i class="fas fa-city text-info"></i> Properties Catalog
                                <span class="badge bg-info-subtle text-info rounded-pill ms-auto" style="font-size: 0.65rem;">Active</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}"
                                href="{{ route('admin.inquiries.index', ['archetype' => 'custom']) }}">
                                <i class="fas fa-envelope-open-text text-danger"></i> Tour Inquiries &amp; Leads
                                @if($sidebarNewInquiriesCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.65rem;">{{ $sidebarNewInquiriesCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                href="{{ route('admin.pages.index') }}">
                                <i class="fas fa-file-alt text-warning"></i> Property Landing Pages
                            </a>
                        </li>

                        @if(is_feature_enabled('ProductReviews') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('reviews')))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
                                    href="{{ route('admin.reviews.index') }}">
                                    <i class="fas fa-star text-warning"></i> Client Testimonials
                                </a>
                            </li>
                        @endif

                        {{-- Collapsed Store Accordion for Real Estate --}}
                        <li class="nav-item mt-2">
                            <a class="nav-link sidebar-accordion-btn {{ $isStoreRoute ? 'active' : '' }}"
                                href="#storeSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isStoreRoute ? 'true' : 'false' }}">
                                <i class="fas fa-store text-primary"></i> Merchandise & Store
                                <i class="fas fa-chevron-down ms-auto chevron-icon" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ $isStoreRoute ? 'show' : '' }}" id="storeSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                        href="{{ route('admin.products.index') }}">
                                        <i class="fas fa-box me-2"></i> Products
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                        href="{{ route('admin.orders.index') }}">
                                        <i class="fas fa-shopping-cart me-2"></i> Orders
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Other CMS Modules --}}
                        <li class="nav-item">
                            <a class="nav-link sidebar-accordion-btn {{ request()->routeIs('admin.blog-posts.*') || request()->routeIs('admin.services.*') ? 'active' : '' }}"
                                href="#extraCmsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('admin.blog-posts.*') || request()->routeIs('admin.services.*') ? 'true' : 'false' }}">
                                <i class="fas fa-cubes text-secondary"></i> Articles & Services
                                <i class="fas fa-chevron-down ms-auto chevron-icon" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ request()->routeIs('admin.blog-posts.*') || request()->routeIs('admin.services.*') ? 'show' : '' }}" id="extraCmsSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"
                                        href="{{ route('admin.blog-posts.index') }}">
                                        <i class="fas fa-newspaper me-2"></i> Blog & Articles
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
                                        href="{{ route('admin.services.index') }}">
                                        <i class="fas fa-briefcase me-2"></i> Services
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    {{-- 3. INTERACTIVE COMMUNICATIONS (SUPPORT & CHAT) --}}
                    @if(is_feature_enabled('LiveChat') || is_feature_enabled('SupportTickets'))
                        <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                            Communication & Leads
                        </li>
                        @if(is_feature_enabled('LiveChat') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('chat')))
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
                        @if(is_feature_enabled('SupportTickets'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}"
                                    href="{{ route('admin.support-tickets.index') }}">
                                    <i class="fas fa-ticket-alt"></i> Support Tickets
                                    @if(isset($adminPendingTicketsCount) && $adminPendingTicketsCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto">{{ $adminPendingTicketsCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endif

                    {{-- 4. GENERAL SYSTEM CONFIGURATION (FOR ALL ARCHETYPES) --}}
                    <li class="nav-heading text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 1px; font-weight: 700;">
                        System & Settings
                    </li>

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('users'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                href="{{ route('admin.users.index') }}">
                                <i class="fas fa-users"></i> Users & Clients
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('products'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}"
                                href="{{ route('admin.media.index') }}">
                                <i class="fas fa-photo-video"></i> Media Gallery
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.popups.*') ? 'active' : '' }}"
                                href="{{ route('admin.popups.index') }}">
                                <i class="fas fa-bullhorn"></i> Popups & Alerts
                            </a>
                        </li>
                    @endif

                    @if(is_feature_enabled('SeoEngine') && (auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings')))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}" href="#seoSubmenu"
                                data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-search-dollar"></i> SEO Engine
                                <i class="fas fa-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                            </a>
                            <ul class="collapse nav-submenu {{ request()->routeIs('admin.seo.*') ? 'show' : '' }}" id="seoSubmenu">
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.seo.index') ? 'active' : '' }}"
                                        href="{{ route('admin.seo.index') }}">
                                        General SEO
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link {{ request()->routeIs('admin.seo.redirects.*') ? 'active' : '' }}"
                                        href="{{ route('admin.seo.redirects.index') }}">
                                        Redirects (301/302)
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin || auth()->guard('admin')->user()->hasPermission('settings'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.plugins.*') || request()->routeIs('admin.addons.*') ? 'active' : '' }}"
                                href="{{ route('admin.plugins.index') }}">
                                <i class="fas fa-puzzle-piece"></i> Plugins & Modules
                                @php
                                    $activeModuleCount = count(array_filter(\Nwidart\Modules\Facades\Module::all(), fn($m) => $m->isEnabled()));
                                @endphp
                                <span class="badge bg-primary-subtle text-primary rounded-pill ms-auto">{{ $activeModuleCount }}</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                                href="{{ route('admin.settings.edit') }}">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.custom-code') ? 'active' : '' }}"
                                href="{{ route('admin.settings.custom-code') }}">
                                <i class="fas fa-code"></i> Custom Code
                            </a>
                        </li>
                    @endif

                    @if(auth()->guard('admin')->user()->is_super_admin)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.managers.*') ? 'active' : '' }}"
                                href="{{ route('admin.managers.index') }}">
                                <i class="fas fa-user-shield"></i> Admin Staff
                            </a>
                        </li>
                    @endif

                    <li class="nav-item mt-3 mb-4">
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
        <header class="header bg-white border-bottom px-4 d-flex align-items-center justify-content-between" style="min-height: 64px;">
            <div class="d-flex align-items-center">
                <button class="header-toggle me-3 text-secondary p-2 rounded-2 border-0" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('admin-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                @auth('admin')
                    <form action="{{ route('admin.clear-cache') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light border text-secondary fw-semibold px-3 py-1 rounded-2 d-flex align-items-center gap-2 shadow-none" title="Clear System Cache">
                            <i class="fas fa-rotate text-warning" style="font-size: 0.75rem;"></i>
                            <span class="d-none d-md-inline small">Clear Cache</span>
                        </button>
                    </form>

                    @php
                        try {
                            $globalActiveTheme = \App\Models\Theme::getActive();
                            $globalAllThemes = \App\Models\Theme::all();
                        } catch(\Throwable $e) {
                            $globalActiveTheme = null;
                            $globalAllThemes = collect();
                        }
                    @endphp
                    @if(!request()->routeIs('admin.themes.*') && $globalAllThemes->count() > 0)
                        <div class="d-none d-xl-flex align-items-center border-start ps-3">
                            <label for="adminGlobalThemeSelect" class="me-2 text-muted small fw-semibold text-nowrap" style="font-size: 0.78rem;">
                                <i class="fas fa-palette text-primary"></i> Theme:
                            </label>
                            <select id="adminGlobalThemeSelect" class="form-select form-select-sm border-secondary-subtle" style="min-width: 170px; border-radius: 8px; font-weight: 500; font-size: 0.8rem;" onchange="adminGlobalThemeSwitch(this.value)">
                                @foreach($globalAllThemes as $gt)
                                    <option value="{{ $gt->id }}" {{ $globalActiveTheme && $globalActiveTheme->id == $gt->id ? 'selected' : '' }}>
                                        {{ $gt->name }} ({{ ucfirst($gt->archetype) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="vr mx-1 text-muted opacity-25 d-none d-sm-block" style="height: 22px;"></div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-secondary small fw-medium d-none d-md-inline" style="font-size: 0.82rem;">
                            {{ auth()->guard('admin')->user()->name ?? 'Super Admin' }}
                        </span>
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle p-1 rounded-circle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                    style="width: 34px; height: 34px; font-size: 0.85rem;">
                                    <i class="fas fa-user"></i>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 mt-2" style="min-width: 180px; border-radius: 10px;">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <div class="fw-bold text-dark small">{{ auth()->guard('admin')->user()->name ?? 'Admin' }}</div>
                                    <div class="text-muted small" style="font-size: 0.72rem;">Administrator</div>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('admin.settings.edit') }}">
                                        <i class="fas fa-cog me-2 text-muted"></i>Settings
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('home') }}" target="_blank">
                                        <i class="fas fa-external-link-alt me-2 text-muted"></i>View Live Site
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('admin.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger rounded-2 py-2 small fw-semibold">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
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

        // Global Admin Quick Theme Switcher
        function adminGlobalThemeSwitch(themeId) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Switching Theme...',
                    text: 'Updating website styling and layout',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
            }

            fetch('{{ route('admin.themes.quick-switch') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ theme_id: themeId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Theme Activated!',
                            text: data.message,
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        window.location.reload();
                    }
                }
            })
            .catch(err => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error', err.message, 'error');
                } else {
                    alert('Error: ' + err.message);
                }
            });
        }
    </script>

    @stack('admin-scripts')
    @stack('scripts')
</body>

</html>