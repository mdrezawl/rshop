@extends('layouts.master')

@section('title', 'Select Payment Method — ' . config('app.name'))

@push('styles')
    <style>
        .payment-card {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .payment-card:hover {
            border-color: #3b82f6 !important;
        }

        .payment-card.selected {
            border-color: #3b82f6 !important;
            background-color: rgba(59, 130, 246, 0.1);
        }

        .form-label {
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    <div class="container py-5" style="max-width: 800px;">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h4 class="mb-0">Payment Method</h4>
                <div class="small text-muted">Order #{{ $order->order_number }} • Total:
                    {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</div>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('checkout.processPayment', $order->order_number) }}" method="POST" id="paymentForm">
                    @csrf

                    <div class="row g-3 mb-4">
                        @foreach($paymentMethods as $method)
                            <div class="col-md-6">
                                <div class="card payment-card h-100"
                                    onclick="selectPaymentMethod(this)"
                                    data-value="{{ $method->name }}"
                                    data-type="{{ $method->type }}"
                                    data-requires-transaction="{{ $method->requires_transaction_details ? 'true' : 'false' }}"
                                    data-bank-name="{{ $method->bank_name }}"
                                    data-account-number="{{ $method->account_number }}"
                                    data-account-name="{{ $method->account_name }}">
                                    
                                    <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                                        @if($method->image)
                                            <img src="{{ asset($method->image) }}" alt="{{ $method->label }}" class="img-fluid mb-2"
                                                style="max-height: 40px; object-fit: contain;">
                                        @else
                                            @if(Str::contains(strtolower($method->name), 'stripe') || Str::contains(strtolower($method->label), 'card'))
                                                <i class="fas fa-credit-card fa-2x text-primary mb-2"></i>
                                            @elseif(Str::contains(strtolower($method->name), 'paypal'))
                                                <i class="fab fa-paypal fa-2x text-primary mb-2"></i>
                                            @else
                                                <i class="fas fa-money-bill-wave fa-2x text-primary mb-2"></i>
                                            @endif
                                        @endif
                                        <h6 class="card-title mb-0">{{ $method->label }}</h6>
                                        @if($method->type == 'manual')
                                             <p class="card-text small text-muted mt-1 mb-0">{{ $method->bank_name ?? 'Manual Payment' }}</p>
                                        @endif
                                    </div>
                                    
                                    <div class="d-none method-instructions-data">
                                        {{ $method->instructions }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="payment_method" id="payment_method_input" required>

                    <!-- Dynamic Payment Forms -->
                    <div id="payment_details_container" style="display: none;">
                        
                        <!-- Manual Payment Details -->
                        <div id="manual_details_section" class="p-4 border rounded bg-white shadow-sm mb-3" style="display: none;">
                            <h6 class="mb-3 border-bottom pb-2">Payment Instructions</h6>
                            <div class="alert alert-info py-2 small mb-3">
                                <i class="fas fa-info-circle me-1"></i> Please complete the transaction manually.
                            </div>
                            <!-- Instructions & Account Info -->
                            <div id="method_instructions" class="mb-4 small text-muted"></div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone_number" class="form-control" placeholder="e.g. 017xxxxxxxx">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Transaction ID <span class="text-danger">*</span></label>
                                    <input type="text" name="transaction_number" class="form-control" placeholder="TrxID...">
                                </div>
                            </div>
                        </div>

                        <!-- Stripe / Credit Card Mock Form -->
                        <div id="stripe_details_section" class="p-4 border rounded bg-white shadow-sm mb-3" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                                <h6 class="mb-0">Credit/Debit Card Details</h6>
                                <div>
                                    <i class="fab fa-cc-visa fa-lg text-secondary mx-1"></i>
                                    <i class="fab fa-cc-mastercard fa-lg text-secondary mx-1"></i>
                                    <i class="fab fa-cc-amex fa-lg text-secondary mx-1"></i>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Card Holder Name</label>
                                    <input type="text" class="form-control" placeholder="Name on card" id="card_holder_name">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Card Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        <input type="text" class="form-control" placeholder="0000 0000 0000 0000" id="card_number" maxlength="19">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control" placeholder="MM / YY" id="card_expiry" maxlength="5">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">CVC</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="123" id="card_cvc" maxlength="4">
                                        <span class="input-group-text"><i class="fas fa-question-circle"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-warning mt-3 py-2 small">
                                <i class="fas fa-lock me-1"></i> This is a secure demo payment simulation.
                            </div>
                        </div>

                        <!-- PayPal Info -->
                        <div id="paypal_details_section" class="p-4 border rounded bg-white shadow-sm mb-3" style="display: none;">
                            <div class="text-center">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" style="height: 40px;" class="mb-3">
                                <p class="lead mb-3">You will be redirected to PayPal to complete your purchase securely.</p>
                                <div class="alert alert-success d-inline-block py-2 px-4 rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> Secure Connection
                                </div>
                                <p class="small text-muted mt-3">Click 'Proceed to PayPal' below to continue.</p>
                            </div>
                        </div>

                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                            Proceed to Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function selectPaymentMethod(element) {
            // Update UI Selection
            document.querySelectorAll('.payment-card').forEach(card => card.classList.remove('selected'));
            element.classList.add('selected');

            // Get Data
            const methodName = element.dataset.value;
            const methodType = element.dataset.type; // manual or automated
            const requiresTransaction = element.dataset.requiresTransaction === 'true';
            
            // Set Input
            const input = document.getElementById('payment_method_input');
            input.value = methodName;

            // Reset Sections
            document.getElementById('payment_details_container').style.display = 'block';
            document.getElementById('manual_details_section').style.display = 'none';
            document.getElementById('stripe_details_section').style.display = 'none';
            document.getElementById('paypal_details_section').style.display = 'none';

            // Reset Required Fields
            document.querySelector('input[name="phone_number"]').required = false;
            document.querySelector('input[name="transaction_number"]').required = false;
            
            // Mock Card Fields
            document.getElementById('card_number').required = false;
            document.getElementById('card_expiry').required = false;
            document.getElementById('card_cvc').required = false;
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Confirm Payment';

            // Logic Switch
            if (requiresTransaction) {
                // MANUAL (Bkash/Nagad/etc)
                showManualDetails(element);
            } else {
                // AUTOMATED (Stripe / PayPal)
                if (methodName.toLowerCase().includes('stripe') || methodName.toLowerCase().includes('card')) {
                    showStripeDetails();
                    submitBtn.innerHTML = 'Pay Now';
                } else if (methodName.toLowerCase().includes('paypal')) {
                    showPayPalDetails();
                    submitBtn.innerHTML = 'Proceed to PayPal';
                } else {
                    // Generic Automated
                    // No extra info needs to be shown, just confirm button
                }
            }
        }

        function showManualDetails(element) {
            const section = document.getElementById('manual_details_section');
            section.style.display = 'block';

            // Required Fields
            document.querySelector('input[name="phone_number"]').required = true;
            document.querySelector('input[name="transaction_number"]').required = true;

            // Populate Instructions
            const instructions = element.querySelector('.method-instructions-data').innerHTML.trim();
            const bankName = element.dataset.bankName;
            const accountNumber = element.dataset.accountNumber;
            const accountName = element.dataset.accountName;

            let infoHtml = '';
            if(bankName) infoHtml += '<div><strong>Provider:</strong> ' + bankName + '</div>';
            if(accountName) infoHtml += '<div><strong>Account Name:</strong> ' + accountName + '</div>';
            if(accountNumber) infoHtml += '<div><strong>Account Number:</strong> ' + accountNumber + '</div>';
            if(instructions) infoHtml += '<div class="mt-2 pt-2 border-top">' + instructions + '</div>';

            document.getElementById('method_instructions').innerHTML = infoHtml || 'Please confirm details.';
        }

        function showStripeDetails() {
            const section = document.getElementById('stripe_details_section');
            section.style.display = 'block';
            
            // Setup Mock Validation Requirements (Client side only for demo)
            document.getElementById('card_number').required = true;
            document.getElementById('card_expiry').required = true;
            document.getElementById('card_cvc').required = true;
        }

        function showPayPalDetails() {
            const section = document.getElementById('paypal_details_section');
            section.style.display = 'block';
        }

        // Basic formatting for card inputs (visual only)
        document.getElementById('card_number').addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/\D/g, '').replace(/(.{4})/g, '$1 ').trim();
        });
        document.getElementById('card_expiry').addEventListener('input', function (e) {
             e.target.value = e.target.value.replace(/\D/g, '').replace(/(\d{2})(\d{1,2})/, '$1 / $2').slice(0, 7);
        });
    </script>
@endpush