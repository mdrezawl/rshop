@extends('layouts.admin')

@section('admin-title', 'Create Payment Method')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.payment-methods.store') }}" method="POST" id="paymentForm"
                enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">Payment Gateway Details</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Gateway Type</label>
                                <select name="type" class="form-select" id="gatewayType" onchange="toggleGatewayFields()">
                                    <option value="manual" selected>Manual (Cash/Bank Transfer)</option>
                                    <option value="automated">Automated (Stripe/PayPal)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Quick Select (Preset)</label>
                                <select class="form-select" id="quickSelect" onchange="applyPreset()">
                                    <option value="">-- Select a Preset --</option>
                                    <optgroup label="Credit/Debit Cards">
                                        <option value="visa_manual">Visa (Manual/Terminal)</option>
                                        <option value="mastercard_manual">Mastercard (Manual/Terminal)</option>
                                        <option value="stripe">Visa/Mastercard (via Stripe)</option>
                                    </optgroup>
                                    <optgroup label="Wallets & Digital">
                                        <option value="paypal">PayPal</option>
                                        <option value="google_pay">Google Pay</option>
                                        <option value="amazon_pay">Amazon Pay</option>
                                        <option value="payoneer">Payoneer</option>
                                    </optgroup>
                                    <optgroup label="Local/Offline">
                                        <option value="cod">Cash on Delivery</option>
                                        <option value="bank">Bank Transfer</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Method Logo</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Internal Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="e.g. Bkash Personal or Stripe" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Label for Customers <span class="text-danger">*</span></label>
                                <input type="text" name="label" class="form-control @error('label') is-invalid @enderror"
                                    value="{{ old('label') }}" placeholder="e.g. Pay with Card" required>
                                @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Manual Fields -->
                            <div class="manual-fields row g-3">
                                <div class="col-12">
                                    <label class="form-label">Payment Instructions</label>
                                    <textarea name="instructions"
                                        class="form-control @error('instructions') is-invalid @enderror" rows="3"
                                        placeholder="e.g. Please send money to...">{{ old('instructions') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" name="account_number" class="form-control"
                                        value="{{ old('account_number') }}" placeholder="017xxxxxxxx">
                                </div>

                                <label class="form-label">Bank/Provider Name</label>
                                <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}"
                                    placeholder="e.g. bKash, DBBL">
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="requires_transaction_details"
                                        id="requiresTransactionDetails">
                                    <label class="form-check-label" for="requiresTransactionDetails">
                                        User must provide Transaction ID & Phone Number
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Automated Fields -->
                        <div class="automated-fields row g-3 d-none">
                            <div class="col-12">
                                <div class="alert alert-info py-2 small">
                                    <i class="fas fa-info-circle me-1"></i> Ensure you have entered valid API
                                    credentials.
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Client ID / Public Key <span class="text-danger">*</span></label>
                                <input type="text" name="client_id" class="form-control" value="{{ old('client_id') }}"
                                    placeholder="pk_test_...">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Client Secret / Private Key <span
                                        class="text-danger">*</span></label>
                                <input type="password" name="client_secret" class="form-control"
                                    value="{{ old('client_secret') }}" placeholder="sk_test_...">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Environment Mode</label>
                                <select name="mode" class="form-select">
                                    <option value="sandbox">Sandbox (Test)</option>
                                    <option value="live">Live (Production)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                <label class="form-check-label" for="isActive">Enable usage at checkout</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Payment Method</button>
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

        function applyPreset() {
            const preset = document.getElementById('quickSelect').value;
            const nameInput = document.querySelector('input[name="name"]');
            const labelInput = document.querySelector('input[name="label"]');
            const typeSelect = document.getElementById('gatewayType');
            const methodInstructions = document.querySelector('textarea[name="instructions"]');

            let data = {};

            switch (preset) {
                case 'visa_manual':
                    data = { name: 'Visa (Manual)', label: 'Pay with Visa Card', type: 'manual', instructions: 'Please use the POS terminal upon delivery or visit our office to pay via Visa.' };
                    break;
                case 'mastercard_manual':
                    data = { name: 'Mastercard (Manual)', label: 'Pay with Mastercard', type: 'manual', instructions: 'Please use the POS terminal upon delivery to pay via Mastercard.' };
                    break;
                case 'stripe':
                    data = { name: 'Stripe', label: 'Credit / Debit Card (Visa/Mastercard)', type: 'automated', instructions: '' };
                    break;
                case 'paypal':
                    data = { name: 'PayPal', label: 'Pay via PayPal', type: 'automated', instructions: '' };
                    break;
                case 'google_pay': // Typically handled by Stripe, but can be distinct
                    data = { name: 'Google Pay', label: 'Google Pay', type: 'automated', instructions: '' };
                    break;
                case 'amazon_pay':
                    data = { name: 'Amazon Pay', label: 'Amazon Pay', type: 'automated', instructions: '' };
                    break;
                case 'payoneer':
                    data = { name: 'Payoneer', label: 'Payoneer Transfer', type: 'manual', instructions: 'Please transfer to Payoneer Email: ...' };
                    break;
                case 'cod':
                    data = { name: 'Cash On Delivery', label: 'Cash On Delivery', type: 'manual', instructions: 'Pay cash upon receiving your order.' };
                    break;
                case 'bank':
                    data = { name: 'Bank Transfer', label: 'Direct Bank Transfer', type: 'manual', instructions: 'Please transfer to Account: ...' };
                    break;
            }

            if (data.name) {
                nameInput.value = data.name;
                labelInput.value = data.label;
                typeSelect.value = data.type;
                if (data.instructions && methodInstructions) methodInstructions.value = data.instructions;
                toggleGatewayFields();
            }
        }
    </script>
@endsection