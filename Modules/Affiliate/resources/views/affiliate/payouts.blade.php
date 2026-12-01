@extends('layouts.affiliate')

@section('affiliate-title', 'Payouts')

@push('admin-styles')
    <style>
        .dashboard-main {
            padding: 2rem;
            background: #f8f9fa;
            min-height: calc(100vh - 140px);
        }

        /* Alert Messages */
        .alert {
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
        }

        .alert-success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
        }

        .alert svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-right: 0.75rem;
        }

        .alert-success svg {
            color: #10b981;
        }

        .alert-error svg {
            color: #ef4444;
        }

        .alert-success p {
            color: #065f46;
            font-size: 0.9375rem;
        }

        .alert-error p {
            color: #991b1b;
            font-size: 0.9375rem;
        }

        /* Balance Cards */
        .balance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .balance-card {
            border-radius: 16px;
            padding: 2rem;
            color: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.3s;
        }

        .balance-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .balance-card.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .balance-card.blue {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .balance-card.purple {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .balance-label {
            font-size: 0.875rem;
            opacity: 0.9;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .balance-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .balance-subtitle {
            font-size: 0.875rem;
            opacity: 0.75;
        }

        /* Request Payout Card */
        .payout-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .payout-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid transparent;
            background-color: #f7fafc !important;
            border-radius: 12px;
            font-size: 1rem;
            color: #2d3748;
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            background-color: #fff !important;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .input-with-icon .form-input {
            padding-left: 2.5rem;
        }

        .form-hint {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .form-error {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #ef4444;
        }

        .submit-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
        }

        /* Warning Box */
        .warning-box {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #fbbf24;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
        }

        .warning-box svg {
            width: 64px;
            height: 64px;
            color: #f59e0b;
            margin: 0 auto 1rem;
        }

        .warning-box h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #78350f;
            margin-bottom: 0.75rem;
        }

        .warning-box p {
            color: #92400e;
            margin-bottom: 0.5rem;
        }

        .warning-box .hint {
            font-size: 0.875rem;
            color: #b45309;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .payouts-table {
            width: 100%;
            border-collapse: collapse;
        }

        .payouts-table thead {
            background: #f9fafb;
        }

        .payouts-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e5e7eb;
        }

        .payouts-table td {
            padding: 1rem 1.5rem;
            font-size: 0.9375rem;
            color: #1f2937;
            border-bottom: 1px solid #f3f4f6;
        }

        .payouts-table tbody tr {
            transition: background 0.2s;
        }

        .payouts-table tbody tr:hover {
            background: #f9fafb;
        }

        .amount-cell {
            font-weight: 700;
        }

        .transaction-id {
            font-family: 'Courier New', monospace;
            color: #6b7280;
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

        .status-badge.processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.failed {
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
        }

        /* Pagination */
        .pagination-wrapper {
            background: #f9fafb;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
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

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-main {
                padding: 1rem;
            }

            .balance-grid {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .payout-card {
                padding: 1.5rem;
            }

            .payouts-table th,
            .payouts-table td {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }

            .submit-btn {
                width: 100%;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-main">
        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1" style="font-size: 1.875rem; font-weight: 700; color: #1f2937;">
                Payouts 💸
            </h2>
            <p style="color: #6b7280; font-size: 1rem;">Request withdrawals and track your payout history</p>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <svg viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <svg viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <!-- Balance Cards -->
        <div class="balance-grid">
            <div class="balance-card green">
                <div class="balance-label">Available Balance</div>
                <div class="balance-value">${{ number_format($affiliate->pending_earnings, 2) }}</div>
                <div class="balance-subtitle">Ready to withdraw</div>
            </div>

            <div class="balance-card blue">
                <div class="balance-label">Total Paid</div>
                <div class="balance-value">${{ number_format($affiliate->paid_earnings, 2) }}</div>
                <div class="balance-subtitle">All time payouts</div>
            </div>

            <div class="balance-card purple">
                <div class="balance-label">Total Earnings</div>
                <div class="balance-value">${{ number_format($affiliate->total_earnings, 2) }}</div>
                <div class="balance-subtitle">Lifetime earnings</div>
            </div>
        </div>

        <!-- Request Payout Form -->
        <div class="payout-card">
            <h2>Request Payout</h2>

            @if($affiliate->pending_earnings >= $minPayoutAmount)
                <form action="{{ route('affiliate.payouts.request') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="amount" class="form-label">Amount to Withdraw *</label>
                            <div class="input-with-icon">
                                <span class="input-icon">$</span>
                                <input type="number" id="amount" name="amount" step="0.01" min="{{ $minPayoutAmount }}"
                                    max="{{ $affiliate->pending_earnings }}" value="{{ old('amount', $minPayoutAmount) }}"
                                    required class="form-input">
                            </div>
                            <p class="form-hint">
                                Minimum: ${{ number_format($minPayoutAmount, 2) }} | Available:
                                ${{ number_format($affiliate->pending_earnings, 2) }}
                            </p>
                            @error('amount')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="payment_method" class="form-label">Payment Method *</label>
                            @if($activeMethods->count() > 0)
                                <select id="payment_method" name="payment_method" required class="form-select">
                                    <option value="">Select payment method</option>
                                    @foreach($activeMethods as $method)
                                        <option value="{{ $method->type }}">
                                            {{ $method->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div class="bg-red-50 text-red-600 p-3 rounded-lg border border-red-100 text-sm">
                                    <i class="fas fa-exclamation-circle me-1"></i> No payment methods are currently active. Please
                                    contact support.
                                </div>
                            @endif
                            @error('payment_method')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="payment_details" class="form-label">Payment Details *</label>
                        <textarea id="payment_details" name="payment_details" rows="4" required
                            placeholder="Enter your payment details (e.g., PayPal email, bank account number, etc.)"
                            class="form-textarea">{{ old('payment_details', $affiliate->payment_details) }}</textarea>
                        @error('payment_details')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="submit-btn">
                        Request Payout
                    </button>
                </form>
            @else
                <div class="warning-box">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3>Minimum Balance Not Reached</h3>
                    <p>
                        You need at least ${{ number_format($minPayoutAmount, 2) }} to request a payout.<br>
                        Current balance: ${{ number_format($affiliate->pending_earnings, 2) }}
                    </p>
                    <p class="hint">
                        Keep sharing your affiliate links to reach the minimum payout amount!
                    </p>
                </div>
            @endif
        </div>

        <!-- Payout History -->
        <div class="table-card">
            <div class="table-header">
                <h2>Payout History</h2>
            </div>

            <div class="table-responsive">
                <table class="payouts-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Processed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $payout)
                            <tr>
                                <td>{{ $payout->created_at->format('M d, Y') }}</td>
                                <td class="amount-cell">${{ number_format($payout->amount, 2) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $payout->payment_method)) }}</td>
                                <td>
                                    @if($payout->status === 'pending')
                                        <span class="status-badge pending">Pending</span>
                                    @elseif($payout->status === 'processing')
                                        <span class="status-badge processing">Processing</span>
                                    @elseif($payout->status === 'completed')
                                        <span class="status-badge completed">Completed</span>
                                    @else
                                        <span class="status-badge failed">Failed</span>
                                    @endif
                                </td>
                                <td class="transaction-id">{{ $payout->transaction_id ?? '-' }}</td>
                                <td style="color: #6b7280;">
                                    {{ $payout->processed_at ? $payout->processed_at->format('M d, Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <h3>No payout history yet</h3>
                                        <p>Your payout requests will appear here</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payouts->hasPages())
                <div class="pagination-wrapper">
                    {{ $payouts->links() }}
                </div>
            @endif
        </div>

        <!-- Back to Dashboard -->
        <a href="{{ route('affiliate.dashboard') }}" class="back-link">
            ← Back to Dashboard
        </a>
    </div>
@endsection