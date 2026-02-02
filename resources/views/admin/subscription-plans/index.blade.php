@extends('layouts.admin')

@section('admin-title', 'Manage Subscription Plans')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Seller Subscription Plans</span>
            <a href="{{ route('admin.subscription-plans.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Plan
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Billing Cycle</th>
                            <th>Price</th>
                            <th>Features</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $plan->name }}</div>
                                    <small class="text-muted">{{ $plan->slug }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary px-3">
                                        @switch($plan->billing_cycle)
                                            @case('monthly') 1 Month @break
                                            @case('quarterly') 3 Months @break
                                            @case('semi_annual') 6 Months @break
                                            @case('annual') 1 Year @break
                                            @default {{ ucfirst($plan->billing_cycle) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">${{ number_format($plan->price, 2) }}</div>
                                </td>
                                <td>
                                    <div class="small">
                                        {{ is_array($plan->features) ? count($plan->features) : 0 }} Features
                                    </div>
                                    @if($plan->new_sellers_only)
                                        <span class="badge bg-info-subtle text-info" style="font-size: 0.7em;">New Seller
                                            Only</span>
                                    @endif
                                    @if($plan->one_time_use)
                                        <span class="badge bg-warning-subtle text-warning" style="font-size: 0.7em;">1-Time
                                            Use</span>
                                    @endif
                                </td>
                                <td>{{ $plan->sort_order }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $plan->is_active ? 'success' : 'danger' }}-subtle text-{{ $plan->is_active ? 'success' : 'danger' }}">
                                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.subscription-plans.edit', $plan->id) }}"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.subscription-plans.destroy', $plan->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this plan?');">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-3x mb-3"></i>
                                    <p>No subscription plans found. Create one to get started!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection