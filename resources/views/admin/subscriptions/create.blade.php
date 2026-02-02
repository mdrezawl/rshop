@extends('layouts.admin')

@section('admin-title', 'Assign Subscription')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Assign Manual Subscription</span>
                    <a href="{{ route('admin.seller-subscriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.seller-subscriptions.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Select Seller</label>
                            <select name="seller_id" class="form-select" required>
                                <option value="">-- Choose Seller --</option>
                                @foreach($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ old('seller_id') == $seller->id ? 'selected' : '' }}>
                                        {{ $seller->shop_name }} ({{ $seller->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('seller_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Plan</label>
                            <select name="plan_id" class="form-select" required onchange="updatePrice(this)">
                                <option value="">-- Choose Plan --</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" data-price="{{ $plan->price }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }} ({{ ucfirst($plan->billing_cycle) }} - ${{ $plan->price }})
                                    </option>
                                @endforeach
                            </select>
                            @error('plan_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" required
                                    value="{{ old('start_date', date('Y-m-d')) }}">
                                @error('start_date') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" required
                                    value="{{ old('end_date', date('Y-m-d', strtotime('+30 days'))) }}">
                                @error('end_date') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Amount Paid ($)</label>
                            <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control"
                                value="{{ old('amount_paid') }}">
                            @error('amount_paid') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Assign Subscription</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updatePrice(select) {
            var price = select.options[select.selectedIndex].getAttribute('data-price');
            if (price) {
                document.getElementById('amount_paid').value = price;
            }
        }
    </script>
@endsection