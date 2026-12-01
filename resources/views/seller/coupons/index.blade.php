@extends('layouts.seller')

@section('title', 'Store Coupons & Vouchers')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="h3 fw-bold text-dark mb-1">Store Coupons & Vouchers</h2>
            <p class="text-muted mb-0">Create and manage discount promo codes specifically for your shop products.</p>
        </div>
        <div>
            <a href="{{ route('seller.coupons.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Create New Coupon
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Coupon Code</th>
                            <th>Discount</th>
                            <th>Min. Purchase</th>
                            <th>Usage</th>
                            <th>Validity Period</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fw-bold fs-6 font-monospace me-2">
                                            {{ $coupon->code }}
                                        </div>
                                    </div>
                                    @if($coupon->description)
                                        <small class="text-muted d-block mt-1">{{ Str::limit($coupon->description, 40) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold fs-6 text-success">
                                        {{ $coupon->discount_type === 'percentage' ? $coupon->discount_value . '%' : '$' . number_format($coupon->discount_value, 2) }}
                                    </span>
                                    <small class="text-muted d-block">{{ ucfirst($coupon->discount_type) }} Off</small>
                                </td>
                                <td>
                                    <span class="fw-semibold">${{ number_format($coupon->min_order_amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }} Used
                                    </span>
                                </td>
                                <td>
                                    <div class="small text-secondary">
                                        <i class="fas fa-calendar-alt text-muted me-1"></i>
                                        {{ $coupon->start_date->format('M d, Y') }} - {{ $coupon->end_date->format('M d, Y') }}
                                    </div>
                                    @if(now()->gt($coupon->end_date))
                                        <span class="badge bg-danger-subtle text-danger mt-1">Expired</span>
                                    @elseif(now()->lt($coupon->start_date))
                                        <span class="badge bg-info-subtle text-info mt-1">Scheduled</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success mt-1">Active Now</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('seller.coupons.toggle', $coupon->id) }}" method="POST">
                                        @csrf
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" onchange="this.form.submit()" {{ $coupon->is_active ? 'checked' : '' }}>
                                        </div>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="{{ route('seller.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-light border" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('seller.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this coupon?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-ticket-alt fs-1 text-muted mb-2 d-block"></i>
                                    <h6>No store coupons created yet</h6>
                                    <p class="small">Create discount vouchers to boost your shop sales and conversions.</p>
                                    <a href="{{ route('seller.coupons.create') }}" class="btn btn-primary btn-sm mt-2">
                                        <i class="fas fa-plus me-1"></i> Create First Coupon
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($coupons->hasPages())
                <div class="p-3 border-top">
                    {{ $coupons->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
