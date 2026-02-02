@extends('layouts.seller')

@section('title', 'Withdrawals')

@push('styles')
    <style>
        .balance-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .balance-label {
            font-size: 0.875rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .balance-amount {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .balance-info {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .withdrawal-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .withdrawal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .withdrawal-id {
            font-weight: 700;
            color: #1f2937;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Withdrawals</h2>
                <p class="text-muted mb-0">Manage your withdrawal requests</p>
            </div>
            <a href="{{ route('seller.withdrawals.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Request Withdrawal
            </a>
        </div>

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

        <!-- Balance Card -->
        <div class="row">
            <div class="col-md-4">
                <div class="balance-card">
                    <div class="balance-label">Total Balance</div>
                    <div class="balance-amount">{{ $currentCurrency ?? '$' }}{{ number_format($seller->balance, 2) }}</div>
                    <div class="balance-info">Your total earnings</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="balance-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <div class="balance-label">Ready to Withdraw Balance</div>
                    <div class="balance-amount">{{ $currentCurrency ?? '$' }}{{ number_format($availableBalance, 2) }}</div>
                    <div class="balance-info">Min. Withdrawal: {{ $currentCurrency ?? '$' }}{{ number_format($minWithdrawAmount, 2) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="balance-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="balance-label">Pending Balance</div>
                    <div class="balance-amount">{{ $currentCurrency ?? '$' }}{{ number_format($seller->pending_balance, 2) }}</div>
                    <div class="balance-info">Available Balance</div>
                </div>
            </div>
        </div>

        <!-- Withdrawals List -->
        @if($withdrawals->count() > 0)
            @foreach($withdrawals as $withdrawal)
                <div class="withdrawal-card">
                    <div class="withdrawal-header">
                        <div>
                            <div class="withdrawal-id">Withdrawal #{{ $withdrawal->id }}</div>
                            <small class="text-muted">{{ $withdrawal->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                        <span class="status-badge status-{{ $withdrawal->status }}">
                            {{ ucfirst($withdrawal->status) }}
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <small class="text-muted">Method</small>
                            <div class="fw-bold">{{ $withdrawal->withdrawalMethod->name }}</div>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted">Amount</small>
                            <div class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->amount, 2) }}</div>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted">Fee</small>
                            <div class="fw-bold text-danger">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->fee, 2) }}</div>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted">Net Amount</small>
                            <div class="fw-bold text-success">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->net_amount, 2) }}</div>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="{{ route('seller.withdrawals.show', $withdrawal->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>View Details
                            </a>
                        </div>
                    </div>

                    @if($withdrawal->admin_note && $withdrawal->status == 'rejected')
                        <div class="mt-3 p-3 bg-danger bg-opacity-10 rounded">
                            <strong class="text-danger">Rejection Reason:</strong>
                            <p class="mb-0 mt-1">{{ $withdrawal->admin_note }}</p>
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="mt-4">
                {{ $withdrawals->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-money-bill-wave fa-4x text-muted mb-4"></i>
                <h4>No Withdrawal Requests</h4>
                <p class="text-muted mb-4">You haven't made any withdrawal requests yet</p>
                <a href="{{ route('seller.withdrawals.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Request Your First Withdrawal
                </a>
            </div>
        @endif
    </div>
@endsection