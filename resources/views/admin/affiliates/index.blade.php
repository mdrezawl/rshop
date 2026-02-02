@extends('layouts.admin')

@section('title', 'Affiliate Management')

@section('admin-content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Affiliate Management</h1>
                <p class="text-muted mb-0">Manage affiliate partners and their performance</p>
            </div>
            <div>
                <a href="{{ route('admin.affiliates.commissions') }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-dollar-sign"></i> Commissions
                </a>
                <a href="{{ route('admin.affiliates.payouts') }}" class="btn btn-outline-success">
                    <i class="fas fa-money-bill-wave"></i> Payouts
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Total Affiliates</p>
                                <h3 class="mb-0">{{ number_format($stats['total']) }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-users text-primary fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Active Affiliates</p>
                                <h3 class="mb-0 text-success">{{ number_format($stats['active']) }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-user-check text-success fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Pending Approval</p>
                                <h3 class="mb-0 text-warning">{{ number_format($stats['pending']) }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-clock text-warning fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Total Commissions</p>
                                <h3 class="mb-0 text-info">${{ number_format($stats['total_commissions'], 2) }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-dollar-sign text-info fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- General Affiliate Settings -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="mb-0 fs-6 fw-bold text-dark">
                            <i class="fas fa-cog me-2"></i>General Affiliate Settings
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <form action="{{ route('admin.affiliates.settings.update') }}" method="POST"
                            class="row align-items-end g-3">
                            @csrf
                            <div class="col-auto">
                                <label class="form-label small text-muted fw-semibold">Default Commission (%)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="default_affiliate_commission_rate" class="form-control"
                                        value="{{ $settings->default_affiliate_commission_rate ?? 10.00 }}" step="0.01"
                                        min="0" max="100">
                                    <span class="input-group-text bg-light">%</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-muted fw-semibold">Min Affiliate Withdraw</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">$</span>
                                    <input type="number" name="min_affiliate_withdrawal" class="form-control"
                                        value="{{ $settings->min_affiliate_withdrawal ?? 50.00 }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-muted fw-semibold">Min Seller Withdraw</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">$</span>
                                    <input type="number" name="min_seller_withdrawal" class="form-control"
                                        value="{{ $settings->min_seller_withdrawal ?? 1.00 }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-dark px-3">Save Settings</button>
                            </div>
                        </form>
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
                            href="{{ route('admin.affiliates.index', ['status' => 'all']) }}">
                            All
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'active' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.index', ['status' => 'active']) }}">
                            Active
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.index', ['status' => 'pending']) }}">
                            Pending
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'suspended' ? 'active' : '' }}"
                            href="{{ route('admin.affiliates.index', ['status' => 'suspended']) }}">
                            Suspended
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Affiliates Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Affiliate</th>
                                <th>Code</th>
                                <th>Commission Rate</th>
                                <th>Total Earnings</th>
                                <th>Pending</th>
                                <th>Conversions</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($affiliates as $affiliate)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary text-white me-2">
                                                {{ strtoupper(substr($affiliate->name ?? 'A', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $affiliate->name ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $affiliate->email ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded">{{ $affiliate->affiliate_code }}</code>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span
                                                class="badge bg-success me-2">{{ number_format($affiliate->commission_rate, 2) }}%</span>
                                            <button type="button" class="btn btn-link btn-sm p-0 text-primary"
                                                data-bs-toggle="modal" data-bs-target="#editRateModal{{ $affiliate->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>

                                        <!-- Edit Commission Rate Modal -->
                                        <div class="modal fade" id="editRateModal{{ $affiliate->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-sm">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fs-6 fw-bold">Update Rate</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <form
                                                        action="{{ route('admin.affiliates.updateCommissionRate', $affiliate->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="input-group">
                                                                <input type="number" name="commission_rate" class="form-control"
                                                                    value="{{ $affiliate->commission_rate }}" step="0.01"
                                                                    min="0" max="100">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                            <small class="text-muted mt-2 d-block">This only affects this
                                                                specific
                                                                affiliate.</small>
                                                        </div>
                                                        <div class="modal-footer border-0 pt-0">
                                                            <button type="button" class="btn btn-sm btn-light"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-sm btn-dark">Update</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-semibold">${{ number_format($affiliate->total_earnings, 2) }}</td>
                                    <td class="text-warning fw-semibold">${{ number_format($affiliate->pending_earnings, 2) }}
                                    </td>
                                    <td>{{ number_format($affiliate->total_conversions) }}</td>
                                    <td>
                                        @if($affiliate->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($affiliate->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($affiliate->status === 'suspended')
                                            <span class="badge bg-danger">Suspended</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($affiliate->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $affiliate->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.affiliates.show', $affiliate->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.affiliates.destroy', $affiliate->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this affiliate? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete Affiliate">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No affiliates found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($affiliates->hasPages())
                    <div class="mt-3">
                        {{ $affiliates->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
    </style>
@endsection