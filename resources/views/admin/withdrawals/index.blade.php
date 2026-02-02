@extends('layouts.admin')

@section('admin-title', 'Seller Withdrawals')

@section('admin-content')
    <div class="row mb-4">
        <div class="col-md-6">
            <h4 class="mb-0">Seller Withdrawal Requests</h4>
        </div>
        <div class="col-md-6 text-md-end">
            <!-- Settings Form -->
            <form action="{{ route('admin.withdrawals.update-settings') }}" method="POST"
                class="d-inline-flex align-items-center bg-white p-2 rounded shadow-sm border">
                @csrf
                <label class="me-2 text-nowrap small fw-bold">Min Withdrawal Limit:</label>
                <div class="input-group input-group-sm" style="max-width: 150px;">
                    <span class="input-group-text">{{ \App\Models\Setting::getInstance()->currency_symbol ?? '$' }}</span>
                    <input type="number" name="min_seller_withdrawal" class="form-control"
                        value="{{ \App\Models\Setting::getInstance()->min_seller_withdrawal ?? 0 }}" min="0" step="0.01"
                        required>
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Pending</div>
                        <div class="stat-value">{{ $stats['pending'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Processing</div>
                        <div class="stat-value">{{ $stats['processing'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Completed</div>
                        <div class="stat-value">{{ $stats['completed'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Pending Amount</div>
                        <div class="stat-value">
                            {{ $currentCurrency ?? '$' }}{{ number_format($stats['total_pending_amount'], 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.withdrawals.index') }}"
                    class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                    All
                </a>
                <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}"
                    class="btn {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                    Pending
                </a>
                <a href="{{ route('admin.withdrawals.index', ['status' => 'processing']) }}"
                    class="btn {{ request('status') == 'processing' ? 'btn-info' : 'btn-outline-info' }}">
                    Processing
                </a>
                <a href="{{ route('admin.withdrawals.index', ['status' => 'completed']) }}"
                    class="btn {{ request('status') == 'completed' ? 'btn-success' : 'btn-outline-success' }}">
                    Completed
                </a>
                <a href="{{ route('admin.withdrawals.index', ['status' => 'rejected']) }}"
                    class="btn {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                    Rejected
                </a>
            </div>
        </div>
    </div>

    <!-- Withdrawals Table -->
    <div class="card">
        <div class="card-body">
            @if($withdrawals->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Seller</th>
                                <th>Method</th>
                                <th>Amount</th>
                                <th>Fee</th>
                                <th>Net Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($withdrawals as $withdrawal)
                                <tr>
                                    <td><strong>#{{ $withdrawal->id }}</strong></td>
                                    <td>
                                        <div>{{ $withdrawal->seller->shop_name }}</div>
                                        <small class="text-muted">{{ $withdrawal->seller->email }}</small>
                                    </td>
                                    <td>{{ $withdrawal->withdrawalMethod->name }}</td>
                                    <td><strong>{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->amount, 2) }}</strong>
                                    </td>
                                    <td class="text-danger">{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->fee, 2) }}
                                    </td>
                                    <td class="text-success">
                                        <strong>{{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->net_amount, 2) }}</strong>
                                    </td>
                                    <td>
                                        @if($withdrawal->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($withdrawal->status == 'processing')
                                            <span class="badge bg-info">Processing</span>
                                        @elseif($withdrawal->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $withdrawal->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $withdrawal->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $withdrawals->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-money-bill-wave fa-4x text-muted mb-3"></i>
                    <h5>No Withdrawal Requests</h5>
                    <p class="text-muted">
                        @if(request('status'))
                            No {{ request('status') }} withdrawal requests found.
                        @else
                            No withdrawal requests have been made yet.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection