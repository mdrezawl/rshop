@extends('layouts.admin')

@section('title', 'Affiliate Payouts')

@section('admin-content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Affiliate Payouts</h1>
                <p class="text-muted mb-0">Process and manage affiliate payout requests</p>
            </div>
            <div>
                <a href="{{ route('admin.affiliates.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-users"></i> Affiliates
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Total Paid</p>
                                <h3 class="mb-0">${{ number_format($stats['total'], 2) }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Pending Payouts</p>
                                <h3 class="mb-0 text-warning">${{ number_format($stats['pending'], 2) }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-clock text-warning fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Processing</p>
                                <h3 class="mb-0 text-info">${{ number_format($stats['processing'], 2) }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-spinner text-info fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'all' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.payouts', ['status' => 'all']) }}">
                            All
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.payouts', ['status' => 'pending']) }}">
                            Pending
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'processing' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.payouts', ['status' => 'processing']) }}">
                            Processing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'completed' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.payouts', ['status' => 'completed']) }}">
                            Completed
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'failed' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.payouts', ['status' => 'failed']) }}">
                            Failed
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Payouts Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Affiliate</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Payment Details</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payouts as $payout)
                                <tr>
                                    <td>
                                        <div>{{ $payout->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $payout->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $payout->affiliate->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $payout->affiliate->affiliate_code }}</small>
                                    </td>
                                    <td class="fw-semibold">${{ number_format($payout->amount, 2) }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $payout->payment_method)) }}</td>
                                    <td>
                                        <small class="text-muted">{{ Str::limit($payout->payment_details, 30) }}</small>
                                    </td>
                                    <td>
                                        @if($payout->transaction_id)
                                            <code class="bg-light px-2 py-1 rounded">{{ $payout->transaction_id }}</code>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payout->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($payout->status === 'processing')
                                            <span class="badge bg-info">Processing</span>
                                        @elseif($payout->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-danger">Failed</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payout->status === 'pending' || $payout->status === 'processing')
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#processModal{{ $payout->id }}">
                                                <i class="fas fa-check"></i> Process
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#rejectModal{{ $payout->id }}">
                                                <i class="fas fa-times"></i> Reject
                                            </button>

                                            <!-- Process Modal -->
                                            <div class="modal fade" id="processModal{{ $payout->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('admin.affiliates.processPayout', $payout->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Process Payout</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Transaction ID</label>
                                                                    <input type="text" name="transaction_id" class="form-control"
                                                                        placeholder="Enter transaction ID">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Notes (Optional)</label>
                                                                    <textarea name="notes" class="form-control" rows="3"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-success">Process
                                                                    Payout</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Reject Modal -->
                                            <div class="modal fade" id="rejectModal{{ $payout->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('admin.affiliates.rejectPayout', $payout->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Reject Payout</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Reason for Rejection</label>
                                                                    <textarea name="reason" class="form-control" rows="3"
                                                                        required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-danger">Reject Payout</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No payout requests found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($payouts->hasPages())
                    <div class="mt-3">
                        {{ $payouts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection