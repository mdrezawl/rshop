@extends('layouts.admin')

@section('admin-title', 'Manage Subscriptions')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Subscription Requests & History</span>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.seller-subscriptions.index') }}" method="GET" class="d-flex gap-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </form>
                <a href="{{ route('admin.seller-subscriptions.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Manual
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Seller</th>
                            <th>Plan</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $sub)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $sub->seller->shop_name }}</div>
                                    <div class="small text-muted">{{ $sub->seller->email }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $sub->plan->name }}</span>
                                </td>
                                <td>
                                    <div class="small">
                                        {{ $sub->start_date->format('M d, Y') }} <br>
                                        <span class="text-muted">to</span> {{ $sub->end_date->format('M d, Y') }}
                                    </div>
                                </td>
                                <td>
                                    {{ $currentCurrency ?? '$' }}{{ number_format($sub->amount_paid, 2) }}
                                    <div class="small text-muted">{{ $sub->payment_method }}</div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match ($sub->status) {
                                            'active' => 'success',
                                            'pending' => 'warning',
                                            'expired' => 'secondary',
                                            'cancelled' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }}">
                                        {{ ucfirst($sub->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.seller-subscriptions.edit', $sub->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit Validity & Status">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.seller-subscriptions.destroy', $sub->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-file-contract fa-3x mb-3"></i>
                                    <p>No subscription records found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($subscriptions->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $subscriptions->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection