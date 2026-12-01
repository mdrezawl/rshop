@extends('layouts.seller')

@section('title', 'Create Store Coupon')

@section('content')
<div class="container-fluid p-0">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Create Store Coupon</h3>
                    <p class="text-muted mb-0">Set up a new discount code for your shop customers.</p>
                </div>
                <a href="{{ route('seller.coupons.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Coupons
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('seller.coupons.store') }}" method="POST">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Coupon Code <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="code" id="couponCodeInput" class="form-control text-uppercase font-monospace fw-bold" placeholder="e.g. SUMMER20" value="{{ old('code') }}" required>
                                    <button type="button" class="btn btn-outline-primary" onclick="generateRandomCode()">Generate</button>
                                </div>
                                <small class="text-muted">Customers will enter this code at checkout.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Description</label>
                                <input type="text" name="description" class="form-control" placeholder="e.g. 20% discount on summer collection" value="{{ old('description') }}">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Discount Type <span class="text-danger">*</span></label>
                                <select name="discount_type" class="form-select" required>
                                    <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage Discount (%)</option>
                                    <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount Discount ($)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Discount Value <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="discount_value" class="form-control" placeholder="e.g. 15 for 15% or 10.00 for $10" value="{{ old('discount_value') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Minimum Order Amount ($)</label>
                                <input type="number" step="0.01" min="0" name="min_order_amount" class="form-control" placeholder="0.00" value="{{ old('min_order_amount', 0) }}">
                                <small class="text-muted">0 = No minimum purchase required.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Maximum Discount Cap ($)</label>
                                <input type="number" step="0.01" min="0" name="max_discount" class="form-control" placeholder="Optional" value="{{ old('max_discount') }}">
                                <small class="text-muted">Max discount limit for % coupons.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Usage Limit</label>
                                <input type="number" min="1" name="usage_limit" class="form-control" placeholder="e.g. 100" value="{{ old('usage_limit') }}">
                                <small class="text-muted">Leave empty for unlimited usage.</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', now()->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Expiry Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date', now()->addDays(30)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" id="isActiveSwitch" value="1" checked>
                            <label class="form-check-label fw-semibold" for="isActiveSwitch">Enable and activate this coupon immediately</label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('seller.coupons.index') }}" class="btn btn-light border px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="fas fa-check me-1"></i> Save Coupon
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function generateRandomCode() {
        const prefix = "SHOP";
        const randomNum = Math.floor(1000 + Math.random() * 9000);
        document.getElementById('couponCodeInput').value = prefix + randomNum;
    }
</script>
@endsection
