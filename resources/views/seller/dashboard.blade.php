@extends('layouts.seller')

@section('title', 'Seller Dashboard')

@push('styles')
<style>
    .seller-dashboard-wrap {
        width: 100%;
    }

    .welcome-hero-card {
        background: linear-gradient(135deg, #112d4e 0%, #3f72af 100%);
        border-radius: 20px;
        padding: 2rem 2.5rem;
        color: #ffffff;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(17, 45, 78, 0.12);
        position: relative;
        overflow: hidden;
    }

    .welcome-hero-card::after {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 280px;
        height: 280px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        pointer-events: none;
    }

    .stat-card-modern {
        background: #ffffff;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .stat-card-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(63, 114, 175, 0.1);
        border-color: #3f72af;
    }

    .stat-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }

    .dashboard-panel-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .product-thumb-img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 10px;
        background: #f1f5f9;
    }

    .filter-pill-box {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 0.5rem 0.75rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>
@endpush

@section('content')
<div class="seller-dashboard-wrap">
    
    <!-- Welcome Header Banner -->
    <div class="welcome-hero-card">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold" style="background: rgba(255, 255, 255, 0.2); color: #ffffff; backdrop-filter: blur(4px);">
                    <i class="fas fa-store me-1"></i> Store Dashboard
                </span>
                <h2 class="fw-bold mb-1 text-white">Welcome back, {{ $seller->shop_name }}! 👋</h2>
                <p class="mb-0 text-white text-opacity-75 small">Track your live sales, recent orders, and grow your online business effortlessly.</p>
            </div>
            <div class="col-lg-6">
                <div class="d-flex justify-content-lg-end">
                    <form action="{{ route('seller.dashboard') }}" method="GET" class="filter-pill-box d-flex flex-wrap align-items-center gap-2">
                        <div class="d-flex align-items-center gap-1">
                            <span class="small text-white text-opacity-75 text-nowrap">From:</span>
                            <input type="date" name="date_from" class="form-control form-control-sm rounded-3 border-0" value="{{ $dateFrom }}">
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="small text-white text-opacity-75 text-nowrap">To:</span>
                            <input type="date" name="date_to" class="form-control form-control-sm rounded-3 border-0" value="{{ $dateTo }}">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3 fw-bold shadow-sm">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <a href="{{ route('seller.dashboard.export', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-light btn-sm rounded-3 px-2 text-dark" title="Export CSV">
                            <i class="fas fa-file-export"></i>
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Key Stat Metric Cards -->
    <div class="row g-3 mb-4">
        <!-- Wallet Balance -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase">Wallet Balance</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $currentCurrency ?? '$' }}{{ number_format($availableBalance, 2) }}</h3>
                    </div>
                    <div class="stat-icon-wrap bg-success-subtle text-success">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                    <span class="small text-success fw-semibold"><i class="fas fa-check-circle me-1"></i> Available Payout</span>
                    <a href="{{ route('seller.withdrawals.index') }}" class="small text-primary text-decoration-none fw-bold">Withdraw &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase">Total Sales Revenue</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $currentCurrency ?? '$' }}{{ number_format($totalRevenue, 2) }}</h3>
                    </div>
                    <div class="stat-icon-wrap bg-primary-subtle text-primary">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                    <span class="small text-muted"><i class="fas fa-receipt me-1"></i> Net Completed</span>
                    <span class="small text-muted">{{ $totalOrders }} Total Orders</span>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase">Pending Orders</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $pendingOrders }}</h3>
                    </div>
                    <div class="stat-icon-wrap bg-warning-subtle text-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                    <span class="small text-warning fw-semibold"><i class="fas fa-exclamation-circle me-1"></i> Action Required</span>
                    <a href="{{ route('seller.orders.index') }}" class="small text-primary text-decoration-none fw-bold">View Orders &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Active Products -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase">Listed Products</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalProducts }}</h3>
                    </div>
                    <div class="stat-icon-wrap bg-info-subtle text-info">
                        <i class="fas fa-box-open"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                    <span class="small text-info fw-semibold"><i class="fas fa-check me-1"></i> In Catalog</span>
                    <a href="{{ route('seller.products.create') }}" class="small text-primary text-decoration-none fw-bold">+ Add New</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Chart & Top Products Row -->
    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-lg-8">
            <div class="dashboard-panel-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Revenue Trends</h5>
                        <p class="text-muted small mb-0">Daily sales performance over selected period</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">Live Analytics</span>
                </div>
                <div style="height: 300px; position: relative;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="col-lg-4">
            <div class="dashboard-panel-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark">Top Products</h5>
                    <a href="{{ route('seller.products.index') }}" class="small text-primary text-decoration-none fw-bold">View All</a>
                </div>

                @if(isset($topProducts) && count($topProducts) > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach($topProducts as $p)
                            @php
                                $img = $p->main_image ?: $p->image;
                                if ($img && !str_starts_with($img, 'http')) {
                                    $img = asset('storage/' . $img);
                                } elseif (!$img) {
                                    $img = 'https://motobros.com/wp-content/uploads/2024/09/no-image.jpeg';
                                }
                            @endphp
                            <div class="d-flex align-items-center gap-3 p-2 rounded-3 border bg-light">
                                <img src="{{ $img }}" alt="{{ $p->name }}" class="product-thumb-img" onerror="this.src='https://motobros.com/wp-content/uploads/2024/09/no-image.jpeg'">
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-bold text-dark text-truncate mb-1" style="font-size: 0.85rem;">{{ $p->name }}</h6>
                                    <div class="small text-primary fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($p->price, 2) }}</div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <span class="badge bg-white text-dark border rounded-pill">{{ $p->order_items_count ?? 0 }} sold</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-box-open fs-1 text-muted opacity-50 mb-2"></i>
                        <p class="small mb-2">No top selling products yet.</p>
                        <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-primary rounded-pill px-3">Add Product</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Orders Table Panel -->
    <div class="dashboard-panel-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1 text-dark">Recent Customer Orders</h5>
                <p class="text-muted small mb-0">Latest transactions from your store</p>
            </div>
            <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                View All Orders <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3">Order Number</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="ps-3 fw-bold text-dark">#{{ $order->order_number }}</td>
                            <td>
                                <div class="fw-semibold text-dark small">{{ $order->user->name ?? 'Guest Buyer' }}</div>
                                <div class="text-muted small" style="font-size: 0.75rem;">{{ $order->user->email ?? '' }}</div>
                            </td>
                            <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="fw-bold text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Paid</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1">{{ ucfirst($order->payment_status ?? 'Pending') }}</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = match(strtolower($order->order_status)) {
                                        'delivered', 'completed' => 'bg-success-subtle text-success',
                                        'shipped' => 'bg-info-subtle text-info',
                                        'processing' => 'bg-primary-subtle text-primary',
                                        'cancelled' => 'bg-danger-subtle text-danger',
                                        default => 'bg-warning-subtle text-warning'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} rounded-pill px-2 py-1">{{ ucfirst($order->order_status) }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('seller.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted small">
                                <i class="fas fa-shopping-bag fs-2 text-muted opacity-50 mb-2"></i>
                                <div>No orders found yet. Once customers purchase from your store, they will appear here.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('salesChart');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        const chartData = @json($revenueData ?? []);
        const labels = chartData.map(item => item.date);
        const data = chartData.map(item => item.revenue);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue',
                    data: data,
                    borderColor: '#3f72af',
                    backgroundColor: 'rgba(63, 114, 175, 0.1)',
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3f72af',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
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
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection