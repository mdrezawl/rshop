@extends('layouts.admin')

@section('admin-title', 'Edit Subscription')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Edit Subscription #{{ $subscription->id }}</span>
                    <a href="{{ route('admin.seller-subscriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
                <div class="card-body">
                    <div class="mb-4 p-3 bg-light rounded">
                        <strong>Seller:</strong> {{ $subscription->seller->shop_name }}<br>
                        <strong>Current Plan:</strong> {{ $subscription->plan->name }}<br>
                        <strong>Payment:</strong> {{ $subscription->transaction_id }} ({{ $subscription->payment_method }})
                    </div>

                    <form action="{{ route('admin.seller-subscriptions.update', $subscription->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ $subscription->status == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="pending" {{ $subscription->status == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="expired" {{ $subscription->status == 'expired' ? 'selected' : '' }}>Expired
                                </option>
                                <option value="cancelled" {{ $subscription->status == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled</option>
                                <option value="suspended" {{ $subscription->status == 'suspended' ? 'selected' : '' }}>
                                    Suspended</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" required
                                    value="{{ old('start_date', $subscription->start_date->format('Y-m-d')) }}">
                                @error('start_date') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" required
                                    value="{{ old('end_date', $subscription->end_date->format('Y-m-d')) }}">
                                @error('end_date') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Subscription</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection