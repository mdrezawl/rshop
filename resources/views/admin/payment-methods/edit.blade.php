@extends('layouts.admin')

@section('admin-title', 'Edit Payment Method')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.payment-methods.update', $paymentMethod->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">Update Payment Gateway</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Gateway Type</label>
                                <select name="type" class="form-select" id="gatewayType" onchange="toggleGatewayFields()">
                                    <option value="manual" {{ $paymentMethod->type == 'manual' ? 'selected' : '' }}>Manual
                                        (Cash/Bank Transfer)</option>
                                    <option value="automated" {{ $paymentMethod->type == 'automated' ? 'selected' : '' }}>
                                        Automated (Stripe/PayPal)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Method Logo</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                @if($paymentMethod->image)
                                    <div class="mt-2">
                                        <img src="{{ asset($paymentMethod->image) }}" alt="Current Logo" style="height: 30px;">
                                        <span class="small text-muted ms-2">Current Logo</span>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Internal Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $paymentMethod->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Label for Customers <span class="text-danger">*</span></label>
                                <input type="text" name="label" class="form-control @error('label') is-invalid @enderror"
                                    value="{{ old('label', $paymentMethod->label) }}" required>
                                @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Manual Fields -->
                            <div class="manual-fields row g-3 {{ $paymentMethod->type == 'automated' ? 'd-none' : '' }}">
                                <div class="col-12">
                                    <label class="form-label">Payment Instructions</label>
                                    <textarea name="instructions"
                                        class="form-control @error('instructions') is-invalid @enderror"
                                        rows="3">{{ old('instructions', $paymentMethod->instructions) }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" name="account_number" class="form-control"
                                        value="{{ old('account_number', $paymentMethod->account_number) }}">
                                </div>

                                <label class="form-label">Bank/Provider Name</label>
                                <input type="text" name="bank_name" class="form-control"
                                    value="{{ old('bank_name', $paymentMethod->bank_name) }}">
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="requires_transaction_details"
                                        id="requiresTransactionDetails" {{ $paymentMethod->requires_transaction_details ? 'checked' : '' }}>
                                    <label class="form-check-label" for="requiresTransactionDetails">
                                        User must provide Transaction ID & Phone Number
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Automated Fields -->
                        <div class="automated-fields row g-3 {{ $paymentMethod->type != 'automated' ? 'd-none' : '' }}">
                            <div class="col-12">
                                <div class="alert alert-info py-2 small">
                                    <i class="fas fa-info-circle me-1"></i> Update credentials only if needed.
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Client ID / Public Key <span class="text-danger">*</span></label>
                                <input type="text" name="client_id" class="form-control"
                                    value="{{ old('client_id', $paymentMethod->client_id) }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Client Secret / Private Key <span
                                        class="text-danger">*</span></label>
                                <input type="password" name="client_secret" class="form-control"
                                    value="{{ old('client_secret', $paymentMethod->client_secret) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Environment Mode</label>
                                <select name="mode" class="form-select">
                                    <option value="sandbox" {{ $paymentMethod->mode == 'sandbox' ? 'selected' : '' }}>
                                        Sandbox (Test)</option>
                                    <option value="live" {{ $paymentMethod->mode == 'live' ? 'selected' : '' }}>Live
                                        (Production)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $paymentMethod->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">Enable usage at checkout</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-outline-secondary">Back to
                        List</a>
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
        </div>
        </form>
    </div>
    </div>

    <script>
        function toggleGatewayFields() {
            const type = document.getElementById('gatewayType').value;
            const manualFields = document.querySelector('.manual-fields');
            const automatedFields = document.querySelector('.automated-fields');

            if (type === 'automated') {
                manualFields.classList.add('d-none');
                automatedFields.classList.remove('d-none');
            } else {
                manualFields.classList.remove('d-none');
                automatedFields.classList.add('d-none');
            }
        }
    </script>
@endsection