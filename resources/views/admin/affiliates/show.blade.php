@extends('layouts.admin')

@section('title', 'Affiliate Details')

@section('admin-content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Affiliate Details</h1>
                <p class="text-muted mb-0">{{ $affiliate->name ?? 'N/A' }}</p>
            </div>
            <div>
                <a href="{{ route('admin.affiliates.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <form action="{{ route('admin.affiliates.destroy', $affiliate->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this affiliate? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-4">
                <!-- Affiliate Info Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="avatar-circle-lg bg-primary text-white mx-auto mb-3">
                                {{ strtoupper(substr($affiliate->name ?? 'A', 0, 1)) }}
                            </div>
                            <h5 class="mb-1">{{ $affiliate->name ?? 'N/A' }}</h5>
                            <p class="text-muted small">{{ $affiliate->email ?? 'N/A' }}</p>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="text-muted small">Affiliate Code</label>
                            <div>
                                <code class="bg-light px-2 py-1 rounded">{{ $affiliate->affiliate_code }}</code>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Commission Rate</label>
                            <div>
                                <span
                                    class="badge bg-success fs-6">{{ number_format($affiliate->commission_rate, 2) }}%</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Status</label>
                            <div>
                                @if($affiliate->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($affiliate->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($affiliate->status === 'suspended')
                                    <span class="badge bg-danger">Suspended</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($affiliate->status) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Member Since</label>
                            <div>{{ $affiliate->created_at->format('M d, Y') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Update Status Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Update Status</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.affiliates.updateStatus', $affiliate->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ $affiliate->status === 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="active" {{ $affiliate->status === 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="suspended" {{ $affiliate->status === 'suspended' ? 'selected' : '' }}>
                                        Suspended</option>
                                    <option value="rejected" {{ $affiliate->status === 'rejected' ? 'selected' : '' }}>
                                        Rejected</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Update Status</button>
                        </form>
                    </div>
                </div>

                <!-- Update Commission Rate Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Update Commission Rate</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.affiliates.updateCommissionRate', $affiliate->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <div class="input-group">
                                    <input type="number" name="commission_rate" class="form-control"
                                        value="{{ $affiliate->commission_rate }}" step="0.01" min="0" max="100" required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Update Rate</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-8">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small mb-1">Total Clicks</div>
                                <h4 class="mb-0">{{ number_format($affiliate->total_clicks) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small mb-1">Conversions</div>
                                <h4 class="mb-0">{{ number_format($affiliate->total_conversions) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small mb-1">Total Earnings</div>
                                <h4 class="mb-0 text-success">${{ number_format($affiliate->total_earnings, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small mb-1">Pending</div>
                                <h4 class="mb-0 text-warning">${{ number_format($affiliate->pending_earnings, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commissions Table -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Commission History</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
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
                                    @forelse($commissions as $commission)
                                        <tr>
                                            <td>{{ $commission->created_at->format('M d, Y') }}</td>
                                            <td>#{{ $commission->order->order_number ?? 'N/A' }}</td>
                                            <td>{{ Str::limit($commission->product->name ?? 'N/A', 30) }}</td>
                                            <td>${{ number_format($commission->order_amount, 2) }}</td>
                                            <td class="fw-semibold text-success">
                                                ${{ number_format($commission->commission_amount, 2) }}</td>
                                            <td>
                                                @if($commission->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($commission->status === 'approved')
                                                    <span class="badge bg-info">Approved</span>
                                                @elseif($commission->status === 'paid')
                                                    <span class="badge bg-success">Paid</span>
                                                @else
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-3">
                                                <p class="text-muted mb-0">No commissions yet</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($commissions->hasPages())
                            <div class="mt-3">
                                {{ $commissions->links() }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payouts Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Payout History</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Transaction ID</th>
                                        <th>Status</th>
                                        <th>Processed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payouts as $payout)
                                        <tr>
                                            <td>{{ $payout->created_at->format('M d, Y') }}</td>
                                            <td class="fw-semibold">${{ number_format($payout->amount, 2) }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $payout->payment_method)) }}</td>
                                            <td><code>{{ $payout->transaction_id ?? '-' }}</code></td>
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
                                            <td>{{ $payout->processed_at ? $payout->processed_at->format('M d, Y') : '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-3">
                                                <p class="text-muted mb-0">No payouts yet</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .avatar-circle-lg {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 2rem;
        }
    </style>
@endsection