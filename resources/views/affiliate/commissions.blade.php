@extends('layouts.affiliate')

@section('affiliate-title', 'My Commissions')

@push('admin-styles')
    <style>
        .dashboard-main {
            padding: 2rem;
            background: #f8f9fa;
            min-height: calc(100vh - 140px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .stat-value.green {
            color: #10b981;
        }

        .stat-value.yellow {
            color: #f59e0b;
        }

        .stat-value.blue {
            color: #3b82f6;
        }

        /* Filter Tabs */
        .filter-tabs {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .tabs-nav {
            display: flex;
            border-bottom: 2px solid #f3f4f6;
        }

        .tab-link {
            padding: 1rem 1.5rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #6b7280;
            text-decoration: none;
            border-bottom: 3px solid transparent;
            transition: all 0.2s;
            position: relative;
            top: 2px;
        }

        .tab-link:hover {
            color: #3b82f6;
            background: #f9fafb;
        }

        .tab-link.active {
            color: #3b82f6;
            border-bottom-color: #3b82f6;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .commissions-table {
            width: 100%;
            border-collapse: collapse;
        }

        .commissions-table thead {
            background: #f9fafb;
        }

        .commissions-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e5e7eb;
        }

        .commissions-table td {
            padding: 1rem 1.5rem;
            font-size: 0.9375rem;
            color: #1f2937;
            border-bottom: 1px solid #f3f4f6;
        }

        .commissions-table tbody tr {
            transition: background 0.2s;
        }

        .commissions-table tbody tr:hover {
            background: #f9fafb;
        }

        .order-link {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
        }

        .order-link:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        .product-name {
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .commission-amount {
            font-weight: 700;
            color: #10b981;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Empty State */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            color: #d1d5db;
            margin: 0 auto 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .empty-state p {
            color: #9ca3af;
            margin-bottom: 1.5rem;
        }

        .empty-state a {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .empty-state a:hover {
            color: #2563eb;
        }

        /* Back Link */
        .back-link {
            display: inline-flex;
            align-items: center;
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
            margin-top: 2rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #2563eb;
        }

        /* Pagination */
        .pagination-wrapper {
            background: #f9fafb;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-main {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .tabs-nav {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .tab-link {
                white-space: nowrap;
            }

            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }

            .commissions-table th,
            .commissions-table td {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-main">
        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1" style="font-size: 1.875rem; font-weight: 700; color: #1f2937;">
                My Commissions 💰
            </h2>
            <p style="color: #6b7280; font-size: 1rem;">Track all your earnings and commission history</p>
        </div>

        <!-- Summary Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Commissions</div>
                <div class="stat-value">${{ number_format($affiliate->total_earnings, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pending</div>
                <div class="stat-value yellow">${{ number_format($affiliate->pending_earnings, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Paid</div>
                <div class="stat-value green">${{ number_format($affiliate->paid_earnings, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Sales</div>
                <div class="stat-value blue">{{ number_format($affiliate->total_conversions) }}</div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <nav class="tabs-nav">
                <a href="{{ route('affiliate.commissions', ['status' => 'all']) }}"
                    class="tab-link {{ $status === 'all' ? 'active' : '' }}">
                    All
                </a>
                <a href="{{ route('affiliate.commissions', ['status' => 'pending']) }}"
                    class="tab-link {{ $status === 'pending' ? 'active' : '' }}">
                    Pending
                </a>
                <a href="{{ route('affiliate.commissions', ['status' => 'approved']) }}"
                    class="tab-link {{ $status === 'approved' ? 'active' : '' }}">
                    Approved
                </a>
                <a href="{{ route('affiliate.commissions', ['status' => 'paid']) }}"
                    class="tab-link {{ $status === 'paid' ? 'active' : '' }}">
                    Paid
                </a>
                <a href="{{ route('affiliate.commissions', ['status' => 'cancelled']) }}"
                    class="tab-link {{ $status === 'cancelled' ? 'active' : '' }}">
                    Cancelled
                </a>
            </nav>
        </div>

        <!-- Commissions Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="commissions-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Order</th>
                            <th>Product</th>
                            <th>Order Amount</th>
                            <th>Rate</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th>Approved</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($commissions as $commission)
                            <tr>
                                <td>
                                    <div>{{ $commission->created_at->format('M d, Y') }}</div>
                                    <div style="font-size: 0.75rem; color: #9ca3af;">
                                        {{ $commission->created_at->format('h:i A') }}
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('account.index', ['tab' => 'orders']) }}" class="order-link">
                                        #{{ $commission->order->order_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="product-name" title="{{ $commission->product->name ?? 'N/A' }}">
                                        {{ $commission->product->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>${{ number_format($commission->order_amount, 2) }}</td>
                                <td style="color: #6b7280;">{{ number_format($commission->commission_rate, 2) }}%</td>
                                <td class="commission-amount">${{ number_format($commission->commission_amount, 2) }}</td>
                                <td>
                                    @if($commission->status === 'pending')
                                        <span class="status-badge pending">Pending</span>
                                    @elseif($commission->status === 'approved')
                                        <span class="status-badge approved">Approved</span>
                                    @elseif($commission->status === 'paid')
                                        <span class="status-badge paid">Paid</span>
                                    @else
                                        <span class="status-badge cancelled">Cancelled</span>
                                    @endif
                                </td>
                                <td style="color: #6b7280;">
                                    @if($commission->approved_at)
                                        {{ $commission->approved_at->format('M d, Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <h3>No commissions found</h3>
                                        <p>Start sharing your affiliate links to earn commissions!</p>
                                        <a href="{{ route('affiliate.links') }}">
                                            Get Your Affiliate Links →
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($commissions->hasPages())
                <div class="pagination-wrapper">
                    {{ $commissions->links() }}
                </div>
            @endif
        </div>

        <!-- Back to Dashboard -->
        <a href="{{ route('affiliate.dashboard') }}" class="back-link">
            ← Back to Dashboard
        </a>
    </div>
@endsection