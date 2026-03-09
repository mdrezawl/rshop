@extends('layouts.seller')

@section('title', 'Dashboard')

@push('styles')
    <style>
        :root {
            --seller-primary: #3f72af;
            --seller-secondary: #112d4e;
            --seller-accent: #38b2ac;
            --seller-bg: #f8fafc;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            --card-hover-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .dashboard-main {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Welcome Banner */
        .welcome-card {
            background: linear-gradient(135deg, #112d4e 0%, #3f72af 100%);
            border-radius: 24px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 15px 30px rgba(17, 45, 78, 0.15);
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-text h2 {
            font-size: 2.25rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .welcome-text p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 0;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-hover-shadow);
            border-color: var(--seller-primary);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: transform 0.3s;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(-5deg);
        }

        .icon-earnings {
            background: rgba(56, 178, 172, 0.1);
            color: #38b2ac;
        }

        .icon-orders {
            background: rgba(237, 137, 54, 0.1);
            color: #ed8936;
        }

        .icon-products {
            background: rgba(66, 153, 225, 0.1);
            color: #4299e1;
        }

        .icon-revenue {
            background: rgba(159, 122, 234, 0.1);
            color: #9f7aea;
        }

        .stat-content .stat-label {
            font-size: 0.875rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .stat-content .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1a202c;
            margin-bottom: 0.25rem;
            letter-spacing: -0.5px;
        }

        .stat-footer {
            display: flex;
            align-items: center;
            font-size: 0.8rem;
            font-weight: 600;
            padding-top: 0.75rem;
            border-top: 1px solid #f1f5f9;
        }

        /* Charts & Tables */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .card-container {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(226, 232, 240, 0.8);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .card-header {
            padding: 1.5rem;
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a202c;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-header h3 i {
            color: var(--seller-primary);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Table Styled */
        .custom-table {
            width: 100%;
        }

        .custom-table th {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #a0aec0;
            padding: 0.75rem 1rem;
            background: #f8fafc;
        }

        .custom-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .status-pill {
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        /* Product List item */
        .top-product-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
            transition: background 0.2s;
        }

        .top-product-item:hover {
            background: #f8fafc;
        }

        .product-img-wrapper {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            overflow: hidden;
            background: #f1f5f9;
            flex-shrink: 0;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Filter Controls */
        .filter-wrapper {
            background: white;
            padding: 0.75rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .filter-input {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.4rem 0.75rem;
            font-size: 0.85rem;
            color: #4a5568;
            outline: none;
            transition: all 0.2s;
        }

        .filter-input:focus {
            border-color: var(--seller-primary);
            ring: 2px rgba(63, 114, 175, 0.2);
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .welcome-card {
                padding: 2rem 1.5rem;
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
                border-radius: 20px;
            }

            .welcome-text h2 {
                font-size: 1.75rem;
            }

            .welcome-text p {
                font-size: 0.95rem;
            }

            .filter-wrapper {
                width: 100%;
                background: rgba(255, 255, 255, 0.1);
                box-shadow: none;
                padding: 1rem;
            }

            .filter-wrapper .d-flex {
                flex-wrap: wrap;
                justify-content: center;
                width: 100%;
            }

            .filter-input {
                flex: 1 1 auto;
                width: 100%;
            }

            .filter-wrapper .btn {
                flex: 0 0 auto !important;
                width: auto !important;
                padding: 0.4rem 1rem;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .welcome-text h2 {
                font-size: 1.5rem;
            }

            .stat-value {
                font-size: 1.5rem !important;
            }

            .card-header {
                padding: 1.25rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .card-header .btn-link {
                padding: 0;
            }

            .top-product-item {
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
            }

            .top-product-item .text-end {
                text-align: left !important;
                width: 100%;
                margin-top: 0.25rem;
            }

            .filter-input {
                flex: 1 1 100%;
            }

            .filter-wrapper .d-flex {
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.5rem !important;
            }

            .filter-wrapper {
                padding: 1rem;
            }

            .filter-input {
                flex: 1 1 100%;
                font-size: 0.8rem;
                padding: 0.35rem 0.6rem;
            }

            .filter-wrapper .btn {
                padding: 0.35rem 1rem !important;
                font-size: 0.8rem !important;
                width: auto !important;
                flex: 0 0 auto !important;
                margin: 0 auto;
            }
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-main">
        <!-- Welcome Banner -->
        <div class="welcome-card shadow-lg animate__animated animate__fadeIn">
            <div class="welcome-text">
                <h2>Welcome back, {{ $seller->shop_name }}! 👋</h2>
                <p>Track your business growth and manage your store performance effortlessly.</p>
            </div>

            <form action="{{ route('seller.dashboard') }}" method="GET" class="filter-wrapper">
                <div class="d-flex gap-2">
                    <input type="date" name="date_from" class="filter-input" value="{{ $dateFrom }}">
                    <input type="date" name="date_to" class="filter-input" value="{{ $dateTo }}">
                    <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('seller.dashboard.export', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
                        class="btn btn-light btn-sm d-flex align-items-center gap-2">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="stat-header">
                    <div class="stat-icon icon-earnings">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Available</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Wallet Balance</p>
                    <h3 class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($availableBalance, 2) }}</h3>
                </div>
                <div class="stat-footer">
                    <span class="text-success"><i class="fas fa-arrow-up me-1"></i> Net Earnings</span>
                </div>
            </div>

            <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="stat-header">
                    <div class="stat-icon icon-orders">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Pending Payouts</p>
                    <h3 class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($seller->pending_balance, 2) }}
                    </h3>
                </div>
                <div class="stat-footer text-muted">Awaiting approval</div>
            </div>

            <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="stat-header">
                    <div class="stat-icon icon-revenue">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Revenue</p>
                    <h3 class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($totalRevenue, 2) }}</h3>
                </div>
                <div class="stat-footer text-muted">Lifetime earnings</div>
            </div>

            <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                <div class="stat-header">
                    <div class="stat-icon icon-products">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Active Listing</p>
                    <h3 class="stat-value">{{ $totalProducts }}</h3>
                </div>
                <div class="stat-footer">
                    <a href="{{ route('seller.products.index') }}" class="text-primary text-decoration-none">Manage Items <i
                            class="fas fa-chevron-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="card-container mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
            <div class="card-header">
                <h3><i class="fas fa-chart-area"></i> Revenue Forecast</h3>
                <div class="text-muted small">Real-time sales performance</div>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="dashboard-cards">
            <!-- Recent Orders -->
            <div class="card-container animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <h3><i class="fas fa-shopping-bag"></i> Recent Orders</h3>
                    <a href="{{ route('seller.orders.index') }}"
                        class="btn btn-link text-primary text-decoration-none fw-bold small">VIEW ALL</a>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="custom-table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders->take(5) as $order)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark">#{{ $order->order_number }}</div>
                                                <div class="small text-muted">{{ $order->created_at->format('M d, Y') }}</div>
                                            </td>
                                            <td>{{ $order->user->name ?? 'Guest User' }}</td>
                                            <td class="fw-bold">
                                                {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}
                                            </td>
                                            <td>
                                                <span
                                                    class="status-pill @if($order->order_status === 'delivered') bg-success-subtle text-success @elseif($order->order_status === 'pending') bg-warning-subtle text-warning @else bg-primary-subtle text-primary @endif">
                                                    {{ $order->order_status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130381-1800917.png"
                                height="120" class="mb-3 opacity-50">
                            <h5 class="text-muted">No orders found</h5>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Top Products -->
            <div class="card-container animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h3><i class="fas fa-crown"></i> Best Sellers</h3>
                    <a href="{{ route('seller.products.index') }}"
                        class="btn btn-link text-primary text-decoration-none fw-bold small">MANAGE</a>
                </div>
                <div class="card-body">
                    @if($topProducts->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($topProducts as $product)
                                <div class="top-product-item">
                                    <div class="product-img-wrapper shadow-sm border">
                                        @if($product->image)
                                            <img src="{{ $product->image }}" alt="">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold text-dark">{{ Str::limit($product->name, 35) }}</div>
                                        <div class="small text-muted">{{ $product->order_items_count }} items sold •
                                            {{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="small fw-bold @if($product->stock < 10) text-danger @else text-success @endif">
                                            {{ $product->stock }} LEFT
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-4444901-3702511.png"
                                height="120" class="mb-3 opacity-50">
                            <h5 class="text-muted">No products yet</h5>
                            <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm mt-3">Add First
                                Product</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
                                label: function (context) {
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
                                callback: function (value) {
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