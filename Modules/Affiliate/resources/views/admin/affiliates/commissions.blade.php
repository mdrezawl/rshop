@extends('layouts.admin')

@section('title', 'Affiliate Commissions')

@section('admin-content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Affiliate Commissions</h1>
                <p class="text-muted mb-0">Manage and approve affiliate commissions</p>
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
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Total Commissions</p>
                                <h3 class="mb-0">${{ number_format($stats['total'], 2) }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-dollar-sign text-primary fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Pending</p>
                                <h3 class="mb-0 text-warning">${{ number_format($stats['pending'], 2) }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-clock text-warning fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Approved</p>
                                <h3 class="mb-0 text-info">${{ number_format($stats['approved'], 2) }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check text-info fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Paid</p>
                                <h3 class="mb-0 text-success">${{ number_format($stats['paid'], 2) }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-double text-success fa-2x"></i>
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
                            href="{{ route('admin.affiliates.commissions', ['status' => 'all']) }}">
                            All
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.commissions', ['status' => 'pending']) }}">
                            Pending
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'approved' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.commissions', ['status' => 'approved']) }}">
                            Approved
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'paid' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.commissions', ['status' => 'paid']) }}">
                            Paid
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'cancelled' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.commissions', ['status' => 'cancelled']) }}">
                            Cancelled
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Commissions Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Affiliate</th>
                                <th>Order</th>
                                <th>Product</th>
                                <th>Order Amount</th>
                                <th>Rate</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($commissions as $commission)
                                <tr>
                                    <td>
                                        <div>{{ $commission->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $commission->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $commission->affiliate->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $commission->affiliate->affiliate_code }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $commission->order_id) }}"
                                            class="text-decoration-none">
                                            #{{ $commission->order->order_number ?? 'N/A' }}
                                        </a>
                                    </td>
                                    <td>{{ Str::limit($commission->product->name ?? 'N/A', 40) }}</td>
                                    <td>${{ number_format($commission->order_amount, 2) }}</td>
                                    <td>{{ number_format($commission->commission_rate, 2) }}%</td>
                                    <td class="fw-semibold text-success">${{ number_format($commission->commission_amount, 2) }}
                                    </td>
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
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                Change Status
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li>
                                                    <form
                                                        action="{{ route('admin.affiliates.commissions.updateStatus', $commission->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="pending">
                                                        <button type="submit"
                                                            class="dropdown-item {{ $commission->status === 'pending' ? 'active' : '' }}">
                                                            <i class="fas fa-clock me-2 text-warning"></i>Pending
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form
                                                        action="{{ route('admin.affiliates.commissions.updateStatus', $commission->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="approved">
                                                        <button type="submit"
                                                            class="dropdown-item {{ $commission->status === 'approved' ? 'active' : '' }}">
                                                            <i class="fas fa-check me-2 text-info"></i>Approved
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form
                                                        action="{{ route('admin.affiliates.commissions.updateStatus', $commission->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="paid">
                                                        <button type="submit"
                                                            class="dropdown-item {{ $commission->status === 'paid' ? 'active' : '' }}"
                                                            onclick="return confirm('Marking as Paid should only be done if the affiliate has actually been paid. Proceed?')">
                                                            <i class="fas fa-check-double me-2 text-success"></i>Paid
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <form
                                                        action="{{ route('admin.affiliates.commissions.updateStatus', $commission->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button type="submit"
                                                            class="dropdown-item {{ $commission->status === 'cancelled' ? 'active' : '' }}">
                                                            <i class="fas fa-times me-2 text-danger"></i>Cancelled
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-dollar-sign fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No commissions found</p>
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
    </div>
@endsection