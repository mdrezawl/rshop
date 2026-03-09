@extends('layouts.affiliate')

@section('title', 'Affiliate Dashboard')

@push('admin-styles')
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
            box-sizing: border-box;
            width: 100%;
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

        .stat-icon-green {
            background: var(--success-gradient);
        }

        .stat-icon-yellow {
            background: var(--warning-gradient);
        }

        .stat-icon-blue {
            background: var(--primary-gradient);
        }

        .stat-icon-purple {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .stat-icon-pink {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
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

        .stat-change.neutral {
            color: #6b7280;
        }

        /* Alert Banner */
        .alert-banner {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 4px solid #f59e0b;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-banner.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-left-color: #ef4444;
        }

        .alert-banner svg {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .action-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .action-icon svg {
            width: 24px;
            height: 24px;
            stroke: white;
        }

        .action-content h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .action-content p {
            font-size: 0.875rem;
            color: #6b7280;
            margin: 0;
        }

        /* Dashboard Cards */
        .dashboard-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            box-sizing: border-box;
            width: 100%;
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f3f4f6;
        }

        .card-title-custom {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        /* Affiliate Info */
        .affiliate-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .info-item label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .code-display {
            display: flex;
            align-items: center;
            gap: 0;
            width: 87%;
            box-sizing: border-box;
        }

        .code-display input {
            flex: 1;
            min-width: 0;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-right: none;
            border-radius: 0.5rem 0 0 0.5rem;
            background: #f9fafb;
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            box-sizing: border-box;
        }

        .code-display button {
            padding: 0.75rem 1.5rem;
            flex-shrink: 0;
            border: 1px solid #3b82f6;
            border-radius: 0 0.5rem 0.5rem 0;
            background: #3b82f6;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .code-display button:hover {
            background: #2563eb;
        }

        .rate-display {
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: #f9fafb;
            font-size: 1.125rem;
            font-weight: 700;
            color: #10b981;
            box-sizing: border-box;
            width: 87%;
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

        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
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

            .dashboard-card {
                padding: 1.25rem;
            }

            .stats-grid,
            .quick-actions,
            .affiliate-info-grid {
                grid-template-columns: 1fr;
            }

            .stat-value {
                font-size: 1.5rem;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-main">
        <!-- Welcome Section -->
        <div class="mb-4">
            <h2 class="mb-1" style="font-size: 1.875rem; font-weight: 700; color: #1f2937;">
                Welcome back, {{ $affiliate->name }}! 👋
            </h2>
            <p style="color: #6b7280; font-size: 1rem;">Here's your affiliate performance overview.</p>
        </div>

        <!-- Status Alert -->
        @if($affiliate->status === 'pending')
            <div class="alert-banner">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #f59e0b;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <p style="margin: 0; color: #92400e; font-weight: 500;">
                    Your affiliate account is pending approval. You'll be able to start earning once an admin approves
                    your application.
                </p>
            </div>
        @elseif($affiliate->status === 'suspended')
            <div class="alert-banner danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #ef4444;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p style="margin: 0; color: #991b1b; font-weight: 500;">
                    Your affiliate account has been suspended. Please contact support for more information.
                </p>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Earnings</p>
                    <h3 class="stat-value">${{ number_format($stats['total_earnings'], 2) }}</h3>
                    <p class="stat-change positive">All time earnings</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-yellow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Pending Earnings</p>
                    <h3 class="stat-value">${{ number_format($stats['pending_earnings'], 2) }}</h3>
                    <p class="stat-change neutral">Awaiting approval</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Paid Earnings</p>
                    <h3 class="stat-value">${{ number_format($stats['paid_earnings'], 2) }}</h3>
                    <p class="stat-change positive">Already paid out</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-purple">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122">
                        </path>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Clicks</p>
                    <h3 class="stat-value">{{ number_format($stats['total_clicks']) }}</h3>
                    <p class="stat-change neutral">Link clicks</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Conversions</p>
                    <h3 class="stat-value">{{ number_format($stats['total_conversions']) }}</h3>
                    <p class="stat-change positive">Successful sales</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-pink">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Conversion Rate</p>
                    <h3 class="stat-value">{{ number_format($stats['conversion_rate'], 2) }}%</h3>
                    <p class="stat-change neutral">Click to sale ratio</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="{{ route('affiliate.links') }}" class="action-card">
                <div class="action-icon" style="background: var(--primary-gradient);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                        </path>
                    </svg>
                </div>
                <div class="action-content">
                    <h3>Get Links</h3>
                    <p>Browse products & copy links</p>
                </div>
            </a>

            <a href="{{ route('affiliate.commissions') }}" class="action-card">
                <div class="action-icon" style="background: var(--success-gradient);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                </div>
                <div class="action-content">
                    <h3>View Commissions</h3>
                    <p>Track your earnings</p>
                </div>
            </a>

            <a href="{{ route('affiliate.payouts') }}" class="action-card">
                <div class="action-icon" style="background: var(--warning-gradient);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div class="action-content">
                    <h3>Request Payout</h3>
                    <p>Withdraw your earnings</p>
                </div>
            </a>
        </div>

        <!-- Affiliate Info Card -->
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h3 class="card-title-custom">Your Affiliate Information</h3>
            </div>
            <div class="affiliate-info-grid">
                <div class="info-item">
                    <label>Affiliate Code</label>
                    <div class="code-display">
                        <input type="text" value="{{ $affiliate->affiliate_code }}" readonly id="affiliateCode">
                        <button onclick="copyAffiliateCode()">Copy</button>
                    </div>
                </div>
                <div class="info-item">
                    <label>General Referral Link</label>
                    <div class="code-display">
                        <input type="text" value="{{ route('home', ['ref' => $affiliate->affiliate_code]) }}" readonly
                            id="referralLink">
                        <button onclick="copyToClipboard('referralLink', this)">Copy</button>
                    </div>
                </div>
                <div class="info-item">
                    <label>Commission Rate</label>
                    <div class="rate-display">
                        {{ number_format($affiliate->commission_rate, 2) }}%
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Commissions -->
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h3 class="card-title-custom">Recent Commissions</h3>
                @if($recentCommissions->count() > 0)
                    <a href="{{ route('affiliate.commissions') }}"
                        style="color: #667eea; text-decoration: none; font-weight: 600;">View All →</a>
                @endif
            </div>

            @if($recentCommissions->count() > 0)
                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Order</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Commission</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentCommissions as $commission)
                                <tr>
                                    <td>
                                        <strong>{{ $commission->created_at->format('M d, Y') }}</strong><br>
                                        <small style="color: #9ca3af;">{{ $commission->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td><strong>#{{ $commission->order->order_number }}</strong></td>
                                    <td>{{ $commission->product->name ?? 'N/A' }}</td>
                                    <td><strong>${{ number_format($commission->order_amount, 2) }}</strong></td>
                                    <td style="color: #10b981; font-weight: 700;">
                                        ${{ number_format($commission->commission_amount, 2) }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $commission->status }}">
                                            {{ ucfirst($commission->status) }}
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h4>No commissions yet</h4>
                    <p>Start sharing your affiliate links to earn!</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('admin-scripts')
    <script>
        function copyAffiliateCode() {
            copyToClipboard('affiliateCode', event.target);
        }

        function copyToClipboard(elementId, button) {
            const input = document.getElementById(elementId);
            input.select();
            document.execCommand('copy');

            const originalText = button.textContent;
            button.textContent = 'Copied!';
            button.style.background = '#10b981';

            setTimeout(() => {
                button.textContent = originalText;
                button.style.background = '#3b82f6';
            }, 2000);
        }
    </script>
@endpush