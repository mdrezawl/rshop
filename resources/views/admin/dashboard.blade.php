@extends('layouts.admin')

@section('admin-title', 'Dashboard')

@section('admin-content')
    <div class="row g-4 mb-4">
        <!-- Total Sales -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($totalSales, 0) }}</div>
                        <div class="stat-label">Total Sales</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    <i class="fas fa-arrow-up text-success"></i>
                    <span class="text-success">12%</span> from last month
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
                        <div class="stat-value">{{ $activeOrders }}</div>
                        <div class="stat-label">Active Orders</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="fas fa-spinner"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    Processing & Pending
                </div>
            </div>
        </div>

        <!-- Real Visitors -->
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.analytics') }}" class="text-decoration-none">
                <div class="stat-card h-100 transition-hover">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value">{{ number_format($visitors) }}</div>
                            <div class="stat-label">Total Visits</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small d-flex align-items-center">
                        <span>Click for detailed analytics</span>
                        <i class="fas fa-arrow-right ms-2 small"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Pending Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning-subtle text-warning rounded-circle p-3 me-3">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">{{ $pendingOrders }}</h5>
                        <div class="text-muted small">Pending Orders</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancelled Orders -->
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

        <!-- Total Sellers -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-store fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">{{ $totalSellers }}</h5>
                        <div class="text-muted small">Total Sellers</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sellers Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-secondary-subtle text-secondary rounded-circle p-3 me-3">
                        <i class="fas fa-file-invoice fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">{{ $sellerOrders }}</h5>
                        <div class="text-muted small">Seller Orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seller Stats Row -->
    <h6 class="mb-3 text-muted fw-bold text-uppercase small">Seller Statistics</h6>
    <div class="row g-4 mb-4">
        <!-- Total Seller Sales -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-primary">
                            {{ $currentCurrency ?? '$' }}{{ number_format($totalSellerSales, 0) }}</div>
                        <div class="stat-label">Total Seller Sales</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Earnings from Sellers -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-success">
                            {{ $currentCurrency ?? '$' }}{{ number_format($totalSellerEarnings, 2) }}</div>
                        <div class="stat-label">Earnings from Sellers</div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    Commission Revenue
                </div>
            </div>
        </div>

        <!-- Total Seller Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-info">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value">{{ number_format($sellerOrders) }}</div>
                        <div class="stat-label">Total Seller Orders</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Seller Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value">{{ number_format($pendingSellerOrders) }}</div>
                        <div class="stat-label">Pending Seller Orders</div>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    Needs Attention
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i>Sales Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0 fw-bold">Recent Orders</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">View All</a>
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
                                            <td class="ps-4 fw-semibold">#{{ $order->order_number ?? $order->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                                        style="width: 32px; height: 32px;">
                                                        <i class="fas fa-user text-muted small"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold small">{{ $order->user->name ?? 'Guest' }}</div>
                                                        <div class="small text-muted" style="font-size: 0.75rem;">
                                                            {{ $order->user->phone ?? '' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold">
                                                {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}
                                            </td>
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
                                                <span
                                                    class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} border border-{{ $statusClass }}-subtle rounded-pill px-3">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-muted small">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                                    class="btn btn-sm btn-light text-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No recent orders</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Top Selling Products</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($topProducts as $product)
                            <div class="list-group-item d-flex align-items-center px-4 py-3 border-bottom-0">
                                @if($product->image)
                                    <img src="{{ Str::startsWith($product->image, ['http', 'https']) ? $product->image : asset('uploads/' . $product->image) }}"
                                        alt="" style="width: 50px; height: 50px; object-fit: cover;" class="rounded me-3 border">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3 border"
                                        style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-semibold text-truncate">{{ $product->name }}</div>
                                    <div class="small text-muted d-flex align-items-center mt-1">
                                        <span
                                            class="badge bg-success-subtle text-success me-2">{{ $product->order_items_count }}
                                            sold</span>
                                        <span
                                            class="text-secondary">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                No products yet
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 text-center pb-3">
                    <a href="{{ route('admin.products.index') }}" class="text-decoration-none small fw-bold">View All
                        Products <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Active User Carts & Most Viewed -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-shopping-cart me-2"></i>Live Cart Activity</h6>
                    <span class="badge bg-primary-subtle text-primary">{{ $cartActivity->count() }} active</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">User Info</th>
                                    <th>Cart Items</th>
                                    <th>Potential Value</th>
                                    <th>Last Updated</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cartActivity as $cart)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="fas fa-{{ $cart->user ? 'user' : 'user-secret' }} text-muted"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $cart->user->name ?? 'Guest User' }}</div>
                                                    <div class="small text-muted" style="font-size: 0.75rem;">
                                                        {{ $cart->user->email ?? 'ID: ' . Str::limit($cart->guest_token, 8) }}
                                                    </div>
                                                    @if($cart->user && $cart->user->phone)
                                                        <div class="small text-muted" style="font-size: 0.75rem;"><i
                                                                class="fas fa-phone me-1"></i>{{ $cart->user->phone }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($cart->items->take(4) as $item)
                                                    <div class="position-relative"
                                                        title="{{ $item->product->name ?? 'Unknown Product' }} (x{{ $item->quantity }})"
                                                        data-bs-toggle="tooltip">
                                                        @if($item->product && $item->product->image)
                                                            <img src="{{ Str::startsWith($item->product->image, ['http', 'https']) ? $item->product->image : asset('uploads/' . $item->product->image) }}"
                                                                class="rounded border"
                                                                style="width: 40px; height: 40px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                                style="width: 40px; height: 40px;">
                                                                <i class="fas fa-box text-muted small"></i>
                                                            </div>
                                                        @endif
                                                        <span
                                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark border border-white p-0 d-flex align-items-center justify-content-center"
                                                            style="width: 16px; height: 16px; font-size: 0.6rem;">
                                                            {{ $item->quantity }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                                @if($cart->items->count() > 4)
                                                    <div class="bg-light rounded border d-flex align-items-center justify-content-center small text-muted fw-bold"
                                                        style="width: 40px; height: 40px;">
                                                        +{{ $cart->items->count() - 4 }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($cart->total_price, 2) }}
                                        </td>
                                        <td class="text-muted small">
                                            {{ $cart->updated_at->diffForHumans() }}
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($cart->user)
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#userModal{{ $cart->id }}" title="View User Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                            @else
                                                <button class="btn btn-sm btn-outline-secondary" disabled title="Guest User">
                                                    <i class="fas fa-eye-slash"></i>
                                                </button>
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

        <!-- Most Viewed Products -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Most Viewed</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($mostViewedProducts as $viewedProduct)
                            <div class="list-group-item d-flex align-items-center px-4 py-3 border-bottom-0">
                                @if($viewedProduct->image)
                                    <img src="{{ Str::startsWith($viewedProduct->image, ['http', 'https']) ? $viewedProduct->image : asset('uploads/' . $viewedProduct->image) }}"
                                        style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-3 border">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3 border"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-eye text-muted"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-semibold text-truncate">{{ $viewedProduct->name }}</div>
                                    <div class="small text-muted d-flex align-items-center mt-1">
                                        <span class="badge bg-info-subtle text-info">
                                            <i class="fas fa-eye me-1"></i>{{ number_format($viewedProduct->views) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">No views yet</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modals -->
    @foreach($cartActivity as $cart)
        @if($cart->user)
            <div class="modal fade text-start" id="userModal{{ $cart->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold">Customer Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 80px; height: 80px;">
                                    <i class="fas fa-user fa-3x"></i>
                                </div>
                                <h5 class="fw-bold mb-1">{{ $cart->user->name }}</h5>
                                <p class="text-muted small mb-0">Customer ID: #{{ $cart->user->id }}</p>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <div class="small text-muted mb-1">Email</div>
                                        <div class="fw-semibold text-break" style="font-size: 0.9rem;">{{ $cart->user->email }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <div class="small text-muted mb-1">Phone</div>
                                        <div class="fw-semibold">{{ $cart->user->phone ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h5 mb-0 fw-bold text-primary">{{ $cart->user->orders_count }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Total Orders</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h5 mb-0 fw-bold text-success">{{ $cart->user->completed_orders_count }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Received</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h5 mb-0 fw-bold text-danger">{{ $cart->user->cancelled_orders_count }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Cancelled</small>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-grid">
                                <a href="{{ route('admin.users.show', $cart->user->id) }}" class="btn btn-outline-primary btn-sm">
                                    View Full Profile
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
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesData = @json($sales);
            const dates = @json($dates);

            // Gradient for chart
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
            gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Daily Sales (' + @json($currentCurrency ?? '$') + ')',
                        data: salesData,
                        borderColor: '#3b82f6',
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#3b82f6',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255, 255, 255, 0.9)',
                            titleColor: '#1f2937',
                            bodyColor: '#1f2937',
                            borderColor: '#e5e7eb',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false,
                            },
                            ticks: {
                                font: {
                                    size: 11
                                },
                                callback: function (value) {
                                    return '$' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        });
    </script>
@endpush