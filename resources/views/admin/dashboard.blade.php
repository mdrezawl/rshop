@extends('layouts.admin')

@section('admin-title', 'Dashboard')

@section('admin-content')
    <style>
        .dash-banner-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
        }
        @media (max-width: 991.98px) {
            .dash-banner-actions {
                justify-content: flex-start;
            }
        }
        .dash-banner-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 7px !important;
            height: 36px !important;
            padding: 0 14px !important;
            border-radius: 8px !important;
            font-size: 0.8rem !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
            text-decoration: none !important;
            transition: all 0.2s ease !important;
        }
        .dash-banner-btn:hover {
            transform: translateY(-1px);
        }
        .dash-btn-switch {
            background: rgba(15, 23, 42, 0.9) !important;
            border: 1px solid rgba(255, 255, 255, 0.28) !important;
            color: #ffffff !important;
        }
        .dash-btn-switch:hover {
            background: #0f172a !important;
            border-color: rgba(255, 255, 255, 0.5) !important;
            color: #ffffff !important;
        }
        .dash-btn-rollback {
            background: rgba(245, 158, 11, 0.22) !important;
            border: 1px solid rgba(251, 191, 36, 0.55) !important;
            color: #fcd34d !important;
        }
        .dash-btn-rollback:hover {
            background: rgba(245, 158, 11, 0.35) !important;
            color: #fef3c7 !important;
        }
        .dash-btn-features {
            background: rgba(14, 165, 233, 0.24) !important;
            border: 1px solid rgba(56, 189, 248, 0.55) !important;
            color: #e0f2fe !important;
        }
        .dash-btn-features:hover {
            background: rgba(14, 165, 233, 0.4) !important;
            color: #ffffff !important;
        }
        .dash-btn-preview {
            background: rgba(255, 255, 255, 0.14) !important;
            border: 1px solid rgba(255, 255, 255, 0.32) !important;
            color: #ffffff !important;
        }
        .dash-btn-preview:hover {
            background: rgba(255, 255, 255, 0.24) !important;
            color: #ffffff !important;
        }
    </style>

    {{-- 🌟 1. WORKSPACE CONTEXT & ACTIVE THEME SWITCHER BANNER --}}
    <div class="card border-0 shadow-sm mb-4 text-white position-relative" 
         style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%); border-radius: 1rem; border: 1px solid rgba(255, 255, 255, 0.08); z-index: 25;">
        
        {{-- Subtle Background Watermark Icon (isolated in its own clipped layer so card doesn't need overflow-hidden) --}}
        <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="border-radius: 1rem; z-index: 0; pointer-events: none;">
            <div class="position-absolute end-0 top-50 translate-middle-y d-none d-lg-block" 
                 style="font-size: 11rem; opacity: 0.04; color: #ffffff; right: 2rem; line-height: 1;">
                @if($activeArchetype === 'ecommerce')
                    <i class="fas fa-shopping-bag"></i>
                @elseif($activeArchetype === 'business')
                    <i class="fas fa-briefcase"></i>
                @elseif($activeArchetype === 'blog')
                    <i class="fas fa-newspaper"></i>
                @else
                    <i class="fas fa-city"></i>
                @endif
            </div>
        </div>

        <div class="card-body p-4 position-relative" style="z-index: 1;">
            <div class="row align-items-center g-3">
                <div class="col-xl-6 col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        @if($activeArchetype === 'ecommerce')
                            <span class="badge bg-primary px-3 py-2 rounded-pill fw-semibold shadow-sm" style="font-size: 0.75rem;">
                                <i class="fas fa-shopping-cart me-1"></i> E-Commerce Mode Active
                            </span>
                        @elseif($activeArchetype === 'business')
                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold shadow-sm" style="font-size: 0.75rem;">
                                <i class="fas fa-briefcase me-1"></i> Corporate &amp; Agency Mode Active
                            </span>
                        @elseif($activeArchetype === 'blog')
                            <span class="badge bg-success px-3 py-2 rounded-pill fw-semibold shadow-sm" style="font-size: 0.75rem;">
                                <i class="fas fa-feather-alt me-1"></i> Editorial &amp; Blog Mode Active
                            </span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm" style="font-size: 0.75rem;">
                                <i class="fas fa-city me-1"></i> Luxury Real Estate Mode Active
                            </span>
                        @endif

                        <span class="badge rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2" 
                              style="background: rgba(16, 185, 129, 0.2) !important; color: #6ee7b7 !important; border: 1px solid rgba(52, 211, 153, 0.4); font-size: 0.75rem; font-weight: 600;">
                            <i class="fas fa-circle text-success" style="font-size: 0.45rem;"></i> Live on Frontend
                        </span>
                    </div>

                    <h3 class="fw-bold mb-1 text-white text-break">
                        {{ $activeTheme->name ?? 'Default Store' }}
                    </h3>
                    <p class="text-white-50 mb-0 small" style="max-width: 600px; line-height: 1.5;">
                        {{ $activeTheme->description ?? 'Universal Multi-Purpose CMS Engine active. Dashboard and navigation dynamically tailored to your current theme mode.' }}
                    </p>
                </div>

                <div class="col-xl-6 col-lg-7">
                    <div class="dash-banner-actions">
                        {{-- 1-Click Theme Switcher Dropdown --}}
                        <div class="dropdown">
                            <button class="btn dash-banner-btn dash-btn-switch dropdown-toggle shadow-sm" 
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-layer-group text-warning"></i>
                                <span>Switch Mode</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-2 mt-2" 
                                style="min-width: 270px; border-radius: 12px; background: #ffffff; z-index: 1060; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.2) !important;">
                                <li class="dropdown-header text-uppercase small fw-bold text-muted px-2 py-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                    Installed Theme Archetypes
                                </li>
                                @foreach($allThemes as $themeOption)
                                    <li>
                                        <form action="{{ route('admin.themes.quick-switch') }}" method="POST" class="m-0 p-0">
                                            @csrf
                                            <input type="hidden" name="theme_id" value="{{ $themeOption->id }}">
                                            <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2 my-1 {{ ($activeTheme && $activeTheme->id == $themeOption->id) ? 'bg-primary text-white fw-bold' : '' }}">
                                                <span class="d-flex align-items-center gap-2">
                                                    <i class="fas {{ $themeOption->archetype === 'ecommerce' ? 'fa-shopping-cart text-primary' : ($themeOption->archetype === 'business' ? 'fa-briefcase text-info' : ($themeOption->archetype === 'blog' ? 'fa-newspaper text-success' : 'fa-city text-warning')) }} {{ ($activeTheme && $activeTheme->id == $themeOption->id) ? 'text-white' : '' }}"></i>
                                                    <span class="small">{{ $themeOption->name }}</span>
                                                </span>
                                                @if($activeTheme && $activeTheme->id == $themeOption->id)
                                                    <i class="fas fa-check small text-white ms-2"></i>
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a href="{{ route('admin.themes.index') }}" class="dropdown-item small text-primary fw-semibold py-2 px-2 rounded-2 d-flex align-items-center gap-2">
                                        <i class="fas fa-palette"></i>
                                        <span>Manage All in AI Studio</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        @php
                            $previousTheme = \App\Models\Theme::getPreviousTheme();
                        @endphp
                        @if($previousTheme)
                            <form action="{{ route('admin.themes.rollback') }}" method="POST" class="d-inline m-0">
                                @csrf
                                <button type="submit" class="btn dash-banner-btn dash-btn-rollback shadow-sm"
                                        title="Pull Back (Revert) to: {{ $previousTheme->name }} ({{ ucfirst($previousTheme->archetype) }})">
                                    <i class="fas fa-rotate-left"></i>
                                    <span>Pull Back</span>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.themes.index') }}" class="btn btn-primary dash-banner-btn shadow-sm">
                            <i class="fas fa-wand-magic-sparkles"></i>
                            <span>AI Studio</span>
                        </a>

                        <a href="{{ route('admin.plugins.index') }}" class="btn dash-banner-btn dash-btn-features shadow-sm"
                           title="Manage CMS Modular Features &amp; Plugins">
                            <i class="fas fa-sliders"></i>
                            <span>Features</span>
                        </a>

                        <a href="{{ route('home') }}" target="_blank" class="btn dash-banner-btn dash-btn-preview shadow-sm">
                            <i class="fas fa-arrow-up-right-from-square" style="font-size: 0.75rem;"></i>
                            <span>Preview</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 🌟 2. ARCHETYPE-SPECIFIC DASHBOARD SECTIONS                               --}}
    {{-- ========================================================================= --}}

    @if($activeArchetype === 'ecommerce')
        {{-- ======================= [A] E-COMMERCE MODE ======================= --}}
        
        <!-- Primary KPI Stat Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Sales -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($totalSales, 0) }}</div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <i class="fas {{ $salesGrowthPercent >= 0 ? 'fa-arrow-up text-success' : 'fa-arrow-down text-danger' }}"></i>
                        <span class="{{ $salesGrowthPercent >= 0 ? 'text-success' : 'text-danger' }} fw-semibold">{{ $salesGrowthPercent >= 0 ? '+' : '' }}{{ $salesGrowthPercent }}%</span> from last month
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value">{{ $totalOrders }}</div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <span class="text-muted">Total processed orders</span>
                    </div>
                </div>
            </div>

            <!-- Active Orders -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-warning">{{ $activeOrders }}</div>
                            <div class="stat-label">Active Orders</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Processing & Pending Dispatch
                    </div>
                </div>
            </div>

            <!-- Real Visitors -->
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('admin.analytics') }}" class="text-decoration-none">
                    <div class="stat-card h-100 transition-hover">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-value text-info">{{ number_format($visitors) }}</div>
                                <div class="stat-label">Store Visits</div>
                            </div>
                            <div class="stat-icon bg-info-subtle text-info">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                        <div class="mt-2 text-muted small d-flex align-items-center">
                            <span>Detailed Traffic Analytics</span>
                            <i class="fas fa-arrow-right ms-2 small"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Secondary Metrics Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning-subtle text-warning rounded-circle p-3 me-3">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $pendingOrders }}</h5>
                            <div class="text-muted small">Pending Approval</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-danger-subtle text-danger rounded-circle p-3 me-3">
                            <i class="fas fa-times-circle fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $cancelledOrders }}</h5>
                            <div class="text-muted small">Cancelled Orders</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3">
                            <i class="fas fa-store fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $totalSellers }}</h5>
                            <div class="text-muted small">Registered Sellers</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-secondary-subtle text-secondary rounded-circle p-3 me-3">
                            <i class="fas fa-file-invoice fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $sellerOrders }}</h5>
                            <div class="text-muted small">Seller Vendor Orders</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Multi-Vendor Seller Stats -->
        @if(is_feature_enabled('MultiVendor'))
            <h6 class="mb-3 text-muted fw-bold text-uppercase small"><i class="fas fa-store me-1"></i> Multi-Vendor Operations</h6>
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100 border-start border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-value text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($totalSellerSales, 0) }}</div>
                                <div class="stat-label">Total Seller Sales</div>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100 border-start border-4 border-success">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-value text-success">{{ $currentCurrency ?? '$' }}{{ number_format($totalSellerEarnings, 2) }}</div>
                                <div class="stat-label">Platform Commissions</div>
                            </div>
                            <div class="stat-icon bg-success-subtle text-success">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100 border-start border-4 border-info">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-value">{{ number_format($sellerOrders) }}</div>
                                <div class="stat-label">Seller Items Sold</div>
                            </div>
                            <div class="stat-icon bg-info-subtle text-info">
                                <i class="fas fa-boxes"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100 border-start border-4 border-warning">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-value">{{ number_format($pendingSellerOrders) }}</div>
                                <div class="stat-label">Seller Items Pending</div>
                            </div>
                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Sales Chart -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i>Sales & Revenue Trend</h5>
                        <span class="badge bg-primary-subtle text-primary">Last 30 Days</span>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Top Selling Products -->
        <div class="row g-4 mb-4">
            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-receipt me-2 text-primary"></i>Recent Store Orders</h6>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">View All Orders</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $order)
                                        <tr>
                                            <td class="ps-4 fw-semibold text-primary">#{{ $order->order_number ?? $order->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                        <i class="fas fa-user text-muted small"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold small">{{ $order->user->name ?? 'Guest Customer' }}</div>
                                                        <div class="small text-muted" style="font-size: 0.75rem;">{{ $order->user->phone ?? '' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                                            <td>
                                                @php
                                                    $statusClass = match ($order->order_status) {
                                                        'completed', 'delivered' => 'success',
                                                        'pending' => 'warning',
                                                        'cancelled' => 'danger',
                                                        'processing' => 'info',
                                                        default => 'secondary'
                                                    };
                                                @endphp
                                                <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} border border-{{ $statusClass }}-subtle rounded-pill px-3">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-muted small">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-light text-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No recent orders found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-crown me-2 text-warning"></i>Top Selling Products</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($topProducts as $product)
                                <div class="list-group-item d-flex align-items-center px-4 py-3 border-bottom-0">
                                    @if($product->image)
                                        <img src="{{ Str::startsWith($product->image, ['http', 'https']) ? $product->image : asset('uploads/' . $product->image) }}"
                                             alt="" style="width: 48px; height: 48px; object-fit: cover;" class="rounded me-3 border">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-3 border" style="width: 48px; height: 48px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="fw-semibold text-truncate">{{ $product->name }}</div>
                                        <div class="small text-muted d-flex align-items-center mt-1">
                                            <span class="badge bg-success-subtle text-success me-2">{{ $product->order_items_count }} sold</span>
                                            <span class="text-secondary fw-semibold">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 0) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">No products sold yet</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center pb-3">
                        <a href="{{ route('admin.products.index') }}" class="text-decoration-none small fw-bold">
                            View All Products <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Cart Activity & Most Viewed -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-shopping-cart me-2"></i>Live Abandoned/Active Carts</h6>
                        <span class="badge bg-primary-subtle text-primary">{{ $cartActivity->count() }} active</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">User</th>
                                        <th>Cart Items</th>
                                        <th>Value</th>
                                        <th>Updated</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cartActivity as $cart)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                                        <i class="fas fa-{{ $cart->user ? 'user' : 'user-secret' }} text-muted"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold small">{{ $cart->user->name ?? 'Guest User' }}</div>
                                                        <div class="small text-muted" style="font-size: 0.72rem;">{{ $cart->user->email ?? 'Guest Session' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($cart->items->take(3) as $item)
                                                        <div class="position-relative" title="{{ $item->product->name ?? 'Product' }}">
                                                            @if($item->product && $item->product->image)
                                                                <img src="{{ Str::startsWith($item->product->image, ['http', 'https']) ? $item->product->image : asset('uploads/' . $item->product->image) }}"
                                                                     class="rounded border" style="width: 32px; height: 32px; object-fit: cover;">
                                                            @else
                                                                <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                                    <i class="fas fa-box text-muted" style="font-size: 0.7rem;"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                    @if($cart->items->count() > 3)
                                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center small text-muted px-1" style="height: 32px; font-size: 0.7rem;">
                                                            +{{ $cart->items->count() - 3 }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="fw-bold text-success">{{ $currentCurrency ?? '$' }}{{ number_format($cart->total_price, 2) }}</td>
                                            <td class="text-muted small">{{ $cart->updated_at->diffForHumans() }}</td>
                                            <td class="text-end pe-4">
                                                @if($cart->user)
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal{{ $cart->id }}" title="View Customer Profile">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                @else
                                                    <span class="badge bg-light text-muted border">Guest</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No active carts at the moment</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-eye me-2 text-info"></i>Most Viewed Products</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($mostViewedProducts as $viewedProduct)
                                <div class="list-group-item d-flex align-items-center px-4 py-3 border-bottom-0">
                                    @if($viewedProduct->image)
                                        <img src="{{ Str::startsWith($viewedProduct->image, ['http', 'https']) ? $viewedProduct->image : asset('uploads/' . $viewedProduct->image) }}"
                                             style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-3 border">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-3 border" style="width: 40px; height: 40px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="fw-semibold text-truncate small">{{ $viewedProduct->name }}</div>
                                        <div class="small text-muted d-flex align-items-center mt-1">
                                            <span class="badge bg-info-subtle text-info me-2">
                                                <i class="fas fa-eye me-1"></i>{{ number_format($viewedProduct->views) }} views
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">No product views recorded yet</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif($activeArchetype === 'business')
        {{-- ======================= [B] CORPORATE & SERVICES MODE ======================= --}}

        <!-- Business Primary KPI Stat Cards (Real DB Data) -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-danger">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-danger">{{ $businessTotalInquiriesCount }}</div>
                            <div class="stat-label">Inquiries &amp; Client Leads</div>
                        </div>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <span class="badge bg-danger rounded-pill me-1">{{ $businessNewInquiriesCount }} New</span> Awaiting consultation
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-info">{{ $servicesData->count() }}</div>
                            <div class="stat-label">Active Capabilities</div>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Published on Corporate Showcase
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-warning">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-warning">{{ $approvedReviewAvg > 0 ? number_format($approvedReviewAvg, 1) . ' / 5.0' : 'N/A' }}</div>
                            <div class="stat-label">Client Trust &amp; Reviews</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <span class="text-success fw-bold">{{ $approvedReviewsCount }}</span> verified database reviews
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-primary">{{ number_format($visitors) }}</div>
                            <div class="stat-label">Corporate Inbound Traffic</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Verified potential clients &amp; visitors
                    </div>
                </div>
            </div>
        </div>

        <!-- Corporate Leads Table & Capabilities Showcase -->
        <div class="row g-4 mb-4">
            <!-- Client Leads / Inquiries -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-inbox me-2 text-danger"></i>Recent Client Proposals &amp; Inquiries</h6>
                        <a href="{{ route('admin.inquiries.index', ['archetype' => 'business']) }}" class="btn btn-sm btn-outline-danger">Open Lead Inbox</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Client / Prospect</th>
                                        <th>Inquiry Topic</th>
                                        <th>Interest Area</th>
                                        <th>Status</th>
                                        <th>Received</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($inquiriesData as $inq)
                                        @php
                                            $inqBadge = $inq->status === 'New' ? 'danger' : ($inq->status === 'In Progress' ? 'warning' : 'success');
                                        @endphp
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $inq->name }}</div>
                                                <div class="text-muted small" style="font-size: 0.75rem;">{{ $inq->email }}</div>
                                            </td>
                                            <td class="fw-semibold text-secondary">{{ $inq->subject }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border">{{ $inq->reference_title ?? 'General' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $inqBadge }}-subtle text-{{ $inqBadge === 'warning' ? 'dark' : $inqBadge }} rounded-pill px-3">
                                                    {{ $inq->status }}
                                                </span>
                                            </td>
                                            <td class="text-muted small">{{ $inq->created_at->diffForHumans() }}</td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.inquiries.index', ['archetype' => 'business']) }}" class="btn btn-sm btn-light text-primary">
                                                    <i class="fas fa-reply me-1"></i> Respond
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No corporate inquiries yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Corporate Services / Capabilities List -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-briefcase me-2 text-info"></i>Active Capabilities</h6>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-primary">+ Add Service</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($servicesData as $srv)
                                <div class="list-group-item px-4 py-3">
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="bg-info-subtle text-info rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                            <i class="{{ $srv->icon }}"></i>
                                        </div>
                                        <div class="fw-bold text-dark">{{ $srv->title }}</div>
                                    </div>
                                    <p class="text-muted small mb-0 ps-5">{{ $srv->summary }}</p>
                                </div>
                            @empty
                                <div class="p-4 text-center text-muted small">No active services yet.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center pb-3">
                        <a href="{{ route('admin.services.index') }}" class="text-decoration-none small fw-bold">
                            Manage All Capabilities &amp; Portfolio <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optional Collapsible E-Commerce Section for Business -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center cursor-pointer" 
                 data-bs-toggle="collapse" data-bs-target="#ecommerceAccordionCard" aria-expanded="false">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-store text-primary"></i>
                    <h6 class="mb-0 fw-bold">E-Commerce & Merch Store Metrics (Optional)</h6>
                    <span class="badge bg-secondary-subtle text-secondary small">Click to Expand</span>
                </div>
                <i class="fas fa-chevron-down text-muted"></i>
            </div>
            <div class="collapse" id="ecommerceAccordionCard">
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="stat-card border bg-light">
                                <div class="stat-value text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($totalSales, 0) }}</div>
                                <div class="stat-label">Total Store Sales</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card border bg-light">
                                <div class="stat-value">{{ $totalOrders }}</div>
                                <div class="stat-label">Product Orders</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card border bg-light">
                                <div class="stat-value text-success">{{ $totalProducts }}</div>
                                <div class="stat-label">Catalog Products</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif($activeArchetype === 'blog')
        {{-- ======================= [C] BLOG / EDITORIAL MODE ======================= --}}

        <!-- Blog Primary KPI Stat Cards (Real DB Data) -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-success">{{ $publishedArticlesCount }}</div>
                            <div class="stat-label">Published Articles</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <span class="badge bg-success-subtle text-success rounded-pill">{{ $draftArticlesCount }} Drafts</span> in editorial review
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-info">{{ number_format($totalArticleViews) }}</div>
                            <div class="stat-label">Total Article Reads</div>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="fas fa-book-reader"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <i class="fas fa-envelope-open text-info me-1"></i> {{ $newsletterSubscribersCount }} newsletter subscribers
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-warning">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-warning">{{ $readerCommentsCount }}</div>
                            <div class="stat-label">Reader Comments</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-comments"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Active community discussions
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-primary">{{ $averageReadTime }} min</div>
                            <div class="stat-label">Average Read Time</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Across published articles ({{ number_format($visitors) }} site visits)
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Articles & Reader Letters -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-feather me-2 text-success"></i>Latest Published Editorial Stories</h6>
                        <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-sm btn-success">+ New Article</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Article Title</th>
                                        <th>Category</th>
                                        <th>Read Time</th>
                                        <th>Reads</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blogsData as $blog)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $blog->title }}</div>
                                                <small class="text-muted">{{ $blog->author }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ $blog->category }}</span>
                                            </td>
                                            <td class="text-muted small">{{ $blog->read_time }}</td>
                                            <td class="fw-bold text-success">{{ number_format($blog->views) }}</td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-sm btn-light text-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No articles published yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-envelope me-2 text-danger"></i>Reader Comments &amp; Letters</h6>
                        <a href="{{ route('admin.inquiries.index', ['archetype' => 'blog']) }}" class="btn btn-sm btn-outline-secondary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($latestCommentsData as $cmt)
                                <div class="list-group-item px-4 py-3">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="fw-bold text-dark">{{ $cmt->author_name }}</div>
                                        <span class="badge bg-info-subtle text-info small">Comment</span>
                                    </div>
                                    <div class="text-muted small mb-1">{{ \Illuminate\Support\Str::limit($cmt->comment, 75) }}</div>
                                    <div class="text-muted small" style="font-size: 0.72rem;">On: {{ \Illuminate\Support\Str::limit($cmt->post->title ?? 'Article', 36) }} &bull; {{ $cmt->created_at->diffForHumans() }}</div>
                                </div>
                            @endforeach
                            @foreach($inquiriesData as $inq)
                                @php $inqBadge = $inq->status === 'New' ? 'danger' : 'success'; @endphp
                                <div class="list-group-item px-4 py-3">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="fw-bold text-dark">{{ $inq->name }}</div>
                                        <span class="badge bg-{{ $inqBadge }}-subtle text-{{ $inqBadge }} small">{{ $inq->status }}</span>
                                    </div>
                                    <div class="text-muted small mb-1">{{ $inq->subject }}</div>
                                    <div class="text-muted small" style="font-size: 0.72rem;">{{ $inq->created_at->diffForHumans() }}</div>
                                </div>
                            @endforeach
                            @if($latestCommentsData->isEmpty() && $inquiriesData->isEmpty())
                                <div class="p-4 text-center text-muted small">No reader comments or editorial letters yet.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- ======================= [D] REAL ESTATE / CUSTOM ARCHETYPE (Real DB Data) ======================= --}}

        <!-- Real Estate KPI Stat Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-warning">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-warning">{{ $activePropertiesCount }} Active</div>
                            <div class="stat-label">Luxury Property Listings</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-city"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Prime residential &amp; commercial
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-success">${{ number_format($portfolioAssetValue, 0) }}</div>
                            <div class="stat-label">Portfolio Asset Value</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Combined listed inventory
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-danger">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-danger">{{ $propertyTourBookingsCount }}</div>
                            <div class="stat-label">Private Tour Bookings</div>
                        </div>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        <span class="badge bg-danger rounded-pill me-1">{{ $propertyVipLeadsCount }} New</span> Pending confirmation
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card h-100 border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value text-info">{{ number_format($visitors) }}</div>
                            <div class="stat-label">Buyer Inbound Traffic</div>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        Targeted high-net-worth visitors
                    </div>
                </div>
            </div>
        </div>

        <!-- Real Estate Listings & Mortgage Calculator Preview -->
        <div class="row g-4 mb-4">
            <!-- Properties Showcase Table -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-home me-2 text-warning"></i>Exclusive Real Estate Portfolio</h6>
                        <a href="{{ route('admin.properties.index') }}" class="btn btn-sm btn-outline-primary">+ Add New Property</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Property</th>
                                        <th>Listing Price</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Views</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($propertiesData as $prop)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $prop->title }}</div>
                                            </td>
                                            <td class="fw-bold text-success">${{ number_format($prop->price, 0) }}</td>
                                            <td class="text-muted small"><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $prop->location }}</td>
                                            <td>
                                                <span class="badge bg-{{ $prop->status === 'Available' ? 'success' : 'warning' }}-subtle text-{{ $prop->status === 'Available' ? 'success' : 'dark' }} rounded-pill px-3">
                                                    {{ $prop->status }}
                                                </span>
                                            </td>
                                            <td class="text-muted small">{{ number_format($prop->views) }}</td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.properties.index') }}" class="btn btn-sm btn-light text-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No properties listed yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interactive Mortgage Calculator Tool (UltimaPress Demo Feature) -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-calculator me-2 text-primary"></i>Live Mortgage Calculator</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Property Price ($)</label>
                            <input type="number" id="calcPrice" class="form-control" value="1295000" oninput="calculateMortgage()">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Down Payment ($)</label>
                            <input type="number" id="calcDown" class="form-control" value="259000" oninput="calculateMortgage()">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Interest Rate (%)</label>
                                <input type="number" step="0.1" id="calcRate" class="form-control" value="4.5" oninput="calculateMortgage()">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Loan Term (Yrs)</label>
                                <select id="calcTerm" class="form-select" onchange="calculateMortgage()">
                                    <option value="15">15 Years</option>
                                    <option value="25">25 Years</option>
                                    <option value="30" selected>30 Years</option>
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded text-center border">
                            <div class="text-muted small mb-1">Estimated Monthly Payment</div>
                            <h3 class="fw-bold text-primary mb-0" id="calcMonthlyResult">$5,249 / mo</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endif

    {{-- Modals for Live Carts --}}
    @foreach($cartActivity as $cart)
        @if($cart->user)
            <div class="modal fade text-start" id="userModal{{ $cart->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold">Customer Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 70px; height: 70px;">
                                    <i class="fas fa-user fa-2x"></i>
                                </div>
                                <h5 class="fw-bold mb-1">{{ $cart->user->name }}</h5>
                                <p class="text-muted small mb-0">Customer ID: #{{ $cart->user->id }}</p>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <div class="small text-muted mb-1">Email</div>
                                        <div class="fw-semibold text-break" style="font-size: 0.85rem;">{{ $cart->user->email }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <div class="small text-muted mb-1">Phone</div>
                                        <div class="fw-semibold">{{ $cart->user->phone ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <a href="{{ route('admin.users.show', $cart->user->id) }}" class="btn btn-outline-primary btn-sm">
                                    View Full User Account
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

@endsection

@push('admin-scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Sales Chart if canvas exists
            const chartElem = document.getElementById('salesChart');
            if (chartElem) {
                const ctx = chartElem.getContext('2d');
                const salesData = @json($sales ?? []);
                const dates = @json($dates ?? []);

                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(59, 130, 246, 0.25)');
                gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Daily Revenue (' + @json($currentCurrency ?? '$') + ')',
                            data: salesData,
                            borderColor: '#3b82f6',
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#3b82f6',
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.35
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f3f4f6' }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });

        // Interactive Mortgage Calculator Function for Real Estate Mode
        function calculateMortgage() {
            const price = parseFloat(document.getElementById('calcPrice')?.value || 0);
            const down = parseFloat(document.getElementById('calcDown')?.value || 0);
            const rate = parseFloat(document.getElementById('calcRate')?.value || 0) / 100 / 12;
            const years = parseInt(document.getElementById('calcTerm')?.value || 30);
            const n = years * 12;
            const principal = Math.max(0, price - down);

            if (principal > 0 && rate > 0 && n > 0) {
                const monthly = (principal * rate * Math.pow(1 + rate, n)) / (Math.pow(1 + rate, n) - 1);
                const elem = document.getElementById('calcMonthlyResult');
                if (elem) {
                    elem.innerText = '$' + Math.round(monthly).toLocaleString() + ' / mo';
                }
            }
        }
    </script>
@endpush
