@extends('layouts.seller')

@section('title', 'Dashboard')

@push('styles')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .dashboard-main {
            padding: 2rem;
            background: #f8f9fa;
            min-height: calc(100vh - 140px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 28px;
            height: 28px;
            stroke: white;
        }

        .stat-icon-blue {
            background: var(--primary-gradient);
        }

        .stat-icon-green {
            background: var(--success-gradient);
        }

        .stat-icon-purple {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .stat-icon-orange {
            background: var(--warning-gradient);
        }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.25rem;
            line-height: 1;
        }

        .stat-change {
            font-size: 0.875rem;
            font-weight: 500;
        }

        .stat-change.positive {
            color: #10b981;
        }

        .stat-change.negative {
            color: #ef4444;
        }

        .stat-change.neutral {
            color: #6b7280;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .dashboard-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f3f4f6;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .card-action {
            font-size: 0.875rem;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .card-action:hover {
            color: #764ba2;
        }

        /* Table Styles */
        .dashboard-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .dashboard-table thead th {
            background: #f9fafb;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            white-space: nowrap;
        }

        .dashboard-table thead th:first-child {
            border-top-left-radius: 8px;
        }

        .dashboard-table thead th:last-child {
            border-top-right-radius: 8px;
        }

        .dashboard-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #f3f4f6;
            color: #4b5563;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dashboard-table tbody tr:hover {
            background: #f9fafb;
        }

        /* Status Badges */
        .status-badge {
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-shipped {
            background: #e0e7ff;
            color: #3730a3;
        }

        .status-delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Product Item */
        .product-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
        }

        .product-image {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            background: #f3f4f6;
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .product-meta {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            color: #d1d5db;
            margin-bottom: 1rem;
        }

        .empty-state h4 {
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #9ca3af;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-main {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }

            .stat-value {
                font-size: 1.5rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-main">
        <!-- Welcome Section -->
        <div class="mb-4 d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <h2 class="mb-1" style="font-size: 1.875rem; font-weight: 700; color: #1f2937;">
                    Welcome back, {{ $seller->shop_name }}! 👋
                </h2>
                <p style="color: #6b7280; font-size: 1rem;">Here's what's happening with your store today.</p>
            </div>
            
            <form action="{{ route('seller.dashboard') }}" method="GET" class="d-flex gap-2 align-items-center flex-wrap">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-calendar text-muted"></i>
                    </span>
                    <input type="date" name="date_from" class="form-control border-start-0 ps-0" 
                           value="{{ $dateFrom }}" placeholder="From">
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-arrow-right text-muted"></i>
                    </span>
                    <input type="date" name="date_to" class="form-control border-start-0 ps-0" 
                           value="{{ $dateTo }}" placeholder="To">
                </div>
                <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                    Filter
                </button>
                <a href="{{ route('seller.dashboard.export', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                   class="btn btn-outline-secondary" style="white-space: nowrap;">
                    <i class="fas fa-download me-1"></i> Export
                </a>
            </form>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-green">
                    <i class="fas fa-wallet fa-2x text-white"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Available to Withdraw</p>
                    <h3 class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($availableBalance, 2) }}</h3>
                    <p class="stat-change positive">Net Earnings</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-orange">
                    <i class="fas fa-clock fa-2x text-white"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Withdrawal Pending</p>
                    <h3 class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($seller->pending_balance, 2) }}
                    </h3>
                    <p class="stat-change text-warning">Awaiting Approval</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">
                    <i class="fas fa-chart-line fa-2x text-white"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Lifetime Revenue</p>
                    <h3 class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($totalRevenue, 2) }}</h3>
                    <p class="stat-change positive">Net of Commission</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-green">
                    <i class="fas fa-shopping-bag fa-2x text-white"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Orders</p>
                    <h3 class="stat-value">{{ $totalOrders }}</h3>
                    <p class="stat-change positive">Lifetime sales</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-purple">
                    <i class="fas fa-cube fa-2x text-white"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Active Products</p>
                    <h3 class="stat-value">{{ $totalProducts }}</h3>
                    <p class="stat-change neutral">Published items</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-orange">
                    <i class="fas fa-exclamation-circle fa-2x text-white"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">New Orders</p>
                    <h3 class="stat-value">{{ $pendingOrders }}</h3>
                    <p class="stat-change {{ $pendingOrders > 0 ? 'text-danger fw-bold' : 'neutral' }}">
                        {{ $pendingOrders > 0 ? 'Action Required' : 'Up to date' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="dashboard-card mb-4">
            <div class="card-header">
                <h3 class="card-title">Sales Overview</h3>
            </div>
            <div style="height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <!-- Recent Orders -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3 class="card-title">Recent Orders</h3>
                    <a href="{{ route('seller.orders.index') }}" class="card-action">View All →</a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders->take(5) as $order)
                                    <tr>
                                        <td>
                                            <strong>#{{ $order->order_number }}</strong><br>
                                            <small style="color: #9ca3af;">{{ $order->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>{{ $order->user->name ?? 'Guest' }}</td>
                                        <td><strong>{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="status-badge status-{{ $order->order_status }}">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <h4>No orders yet</h4>
                        <p>Your orders will appear here</p>
                    </div>
                @endif
            </div>

            <!-- Top Products -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3 class="card-title">Top Selling Products</h3>
                    <a href="{{ route('seller.products.index') }}" class="card-action">Manage Products →</a>
                </div>

                @if($topProducts->count() > 0)
                    <div>
                        @foreach($topProducts as $product)
                            <div class="product-item">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="product-image">
                                @else
                                    <div class="product-image" style="display: flex; align-items: center; justify-content: center;">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                    </div>
                                @endif
                                <div class="product-info">
                                    <div class="product-name">{{ Str::limit($product->name, 40) }}</div>
                                    <div class="product-meta">
                                        {{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }} •
                                        {{ $product->order_items_count }} sold •
                                        Stock: {{ $product->stock }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                            </path>
                        </svg>
                        <h4>No products yet</h4>
                        <p>Add products to start selling</p>
                        <a href="{{ route('seller.products.create') }}" class="btn btn-primary mt-3">
                            Add Product
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Prepare data from PHP
        const chartData = @json($revenueData);
        const labels = chartData.map(item => item.date);
        const data = chartData.map(item => item.revenue);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue',
                    data: data,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#667eea',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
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
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += '{{ $currentCurrency ?? '$' }}' + context.parsed.y.toFixed(2);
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
                            borderDash: [5, 5],
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return '{{ $currentCurrency ?? '$' }}' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endpush