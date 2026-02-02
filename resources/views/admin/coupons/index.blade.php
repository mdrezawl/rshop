@extends('layouts.admin')

@section('admin-title', 'Manage Coupons')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Coupon List</span>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New Coupon
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Min. Order</th>
                            <th>Limits</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary">{{ $coupon->code }}</div>
                                    <div class="small text-muted">{{ Str::limit($coupon->description, 30) }}</div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $coupon->discount_type === 'percentage' ? 'info' : 'secondary' }}-subtle text-{{ $coupon->discount_type === 'percentage' ? 'info' : 'secondary' }}">
                                        {{ ucfirst($coupon->discount_type) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        {{ $coupon->discount_type === 'percentage' ? $coupon->discount_value . '%' : '$' . number_format($coupon->discount_value, 2) }}
                                    </div>
                                </td>
                                <td>{{ $currentCurrency ?? '$' }}{{ number_format($coupon->min_order_amount ?? 0, 2) }}</td>
                                <td>
                                    <div class="small">Limit: {{ $coupon->usage_limit ?? '∞' }}</div>
                                    <div class="small text-muted">Used: {{ $coupon->used_count }}</div>
                                </td>
                                <td>
                                    <div class="small text-success">S: {{ $coupon->start_date->format('M d, Y') }}</div>
                                    <div class="small text-danger">E: {{ $coupon->end_date->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <form action="{{ route('admin.coupons.toggle-status', $coupon->id) }}" method="POST">
                                        @csrf
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" onChange="this.form.submit()" {{ $coupon->is_active ? 'checked' : '' }}>
                                            <span
                                                class="badge bg-{{ $coupon->is_active ? 'success' : 'danger' }}-subtle text-{{ $coupon->is_active ? 'success' : 'danger' }}">
                                                {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')">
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
                                <td colspan="8" class="text-center py-4 text-muted">No coupons found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($coupons->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $coupons->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection