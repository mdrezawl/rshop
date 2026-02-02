@extends('layouts.admin')

@section('admin-title', 'Edit Subscription Plan')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Edit Plan: {{ $subscriptionPlan->name }}</span>
                    <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.subscription-plans.update', $subscriptionPlan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Plan Name</label>
                                <input type="text" name="name" class="form-control" required
                                    value="{{ old('name', $subscriptionPlan->name) }}">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Billing Cycle</label>
                                <select name="billing_cycle" class="form-select" required>
                                    <option value="monthly" {{ old('billing_cycle', $subscriptionPlan->billing_cycle) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="quarterly" {{ old('billing_cycle', $subscriptionPlan->billing_cycle) == 'quarterly' ? 'selected' : '' }}>Quarterly
                                    </option>
                                    <option value="semi_annual" {{ old('billing_cycle', $subscriptionPlan->billing_cycle) == 'semi_annual' ? 'selected' : '' }}>Semi-Annual
                                    </option>
                                    <option value="annual" {{ old('billing_cycle', $subscriptionPlan->billing_cycle) == 'annual' ? 'selected' : '' }}>Annual</option>
                                </select>
                                @error('billing_cycle') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="price" class="form-control" required
                                    value="{{ old('price', $subscriptionPlan->price) }}">
                            </div>
                            @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                rows="3">{{ old('description', $subscriptionPlan->description) }}</textarea>
                            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Plan Features (One per line)</label>
                            <textarea name="features_text" class="form-control" rows="5"
                                placeholder="Example:&#10;Unlimited Products&#10;Priority Support&#10;0% Commission">{{ old('features_text', is_array($subscriptionPlan->features) ? implode("\n", $subscriptionPlan->features) : '') }}</textarea>
                            @error('features') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control"
                                    value="{{ old('sort_order', $subscriptionPlan->sort_order) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $subscriptionPlan->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active Status</label>
                                </div>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="new_sellers_only"
                                        id="new_sellers_only" {{ old('new_sellers_only', $subscriptionPlan->new_sellers_only) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="new_sellers_only">New Sellers Only</label>
                                    <div class="form-text small">Only visible to sellers who have just created an account.
                                    </div>
                                </div>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="one_time_use" id="one_time_use" {{ old('one_time_use', $subscriptionPlan->one_time_use) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="one_time_use">One-Time Use Only</label>
                                    <div class="form-text small">Seller can only use this plan once (e.g., Free Trial).
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Update Plan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection