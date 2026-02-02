@extends('layouts.admin')

@section('admin-title', 'Withdrawal Details')

@section('admin-content')
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-2"></i>Back to Withdrawals
            </a>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h4 class="mb-1">Withdrawal #{{ $withdrawal->id }}</h4>
                    <p class="text-muted mb-0">Requested on {{ $withdrawal->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <div>
                    @if($withdrawal->status == 'pending')
                        <span class="badge bg-warning fs-6">Pending</span>
                    @elseif($withdrawal->status == 'processing')
                        <span class="badge bg-info fs-6">Processing</span>
                    @elseif($withdrawal->status == 'completed')
                        <span class="badge bg-success fs-6">Completed</span>
                    @else
                        <span class="badge bg-danger fs-6">Rejected</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Withdrawal Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Withdrawal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Withdrawal Method</label>
                            <div class="fw-bold">{{ $withdrawal->withdrawalMethod->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Processing Time</label>
                            <div class="fw-bold">{{ $withdrawal->withdrawalMethod->processing_days }} business days</div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Requested Amount</label>
                            <div class="fw-bold fs-5">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->amount, 2) }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Processing Fee</label>
                            <div class="fw-bold fs-5 text-danger">-{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->fee, 2) }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Net Amount</label>
                            <div class="fw-bold fs-5 text-success">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->net_amount, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Details</h5>
                </div>
                <div class="card-body">
                    @if($withdrawal->payment_details)
                        <div class="row g-3">
                            @foreach($withdrawal->payment_details as $key => $value)
                                <div class="col-md-6">
                                    <label class="text-muted small">{{ ucwords(str_replace('_', ' ', $key)) }}</label>
                                    <div class="fw-bold">{{ $value }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">No payment details provided</p>
                    @endif
                </div>
            </div>

            <!-- Seller Note -->
            @if($withdrawal->note)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-comment me-2"></i>Seller Note</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $withdrawal->note }}</p>
                    </div>
                </div>
            @endif

            <!-- Admin Note -->
            @if($withdrawal->admin_note)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Admin Note</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $withdrawal->admin_note }}</p>
                        @if($withdrawal->processed_at)
                            <small class="text-muted">
                                Processed on {{ $withdrawal->processed_at->format('M d, Y h:i A') }}
                            </small>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Seller Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-store me-2"></i>Seller Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Shop Name</label>
                        <div class="fw-bold">{{ $withdrawal->seller->shop_name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Email</label>
                        <div>{{ $withdrawal->seller->email }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Phone</label>
                        <div>{{ $withdrawal->seller->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Current Balance</label>
                        <div class="fw-bold text-success">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->seller->balance, 2) }}</div>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small">Pending Balance</label>
                        <div class="fw-bold text-warning">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->seller->pending_balance, 2) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            @if($withdrawal->status == 'pending' || $withdrawal->status == 'processing')
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Status</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.withdrawals.update-status', $withdrawal->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="">Select Status</option>
                                    <option value="processing" {{ $withdrawal->status == 'processing' ? 'selected' : '' }}>
                                        Processing</option>
                                    <option value="completed">Completed</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control"
                                    value="{{ $withdrawal->transaction_id }}" placeholder="Enter transaction ID">
                                <small class="text-muted">Payment gateway transaction reference</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Admin Note</label>
                                <textarea name="admin_note" class="form-control" rows="3"
                                    placeholder="Add a note (required for rejection)">{{ $withdrawal->admin_note }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-check me-2"></i>Update Status
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Transaction Info (if completed) -->
            @if($withdrawal->status == 'completed' && $withdrawal->transaction_id)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Transaction Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="text-muted small">Transaction ID</label>
                            <div class="fw-bold">{{ $withdrawal->transaction_id }}</div>
                        </div>
                        <div>
                            <label class="text-muted small">Completed On</label>
                            <div>{{ $withdrawal->processed_at->format('M d, Y h:i A') }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection