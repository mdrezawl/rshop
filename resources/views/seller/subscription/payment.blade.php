@extends('layouts.seller')

@section('title', 'Payment')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
             <div class="card shadow-sm border-0 rounded-3">
                 <div class="card-header bg-white py-3">
                     <h4 class="mb-0 fw-bold">Select Payment Method</h4>
                 </div>
                 <div class="card-body p-4">
                     <div class="mb-4 p-3 bg-light rounded">
                         <div class="d-flex justify-content-between align-items-center mb-2">
                             <h5 class="mb-0">Subscription: {{ $subscription->plan->name }}</h5>
                             <span class="badge bg-primary">{{ ucfirst($subscription->plan->billing_cycle) }}</span>
                         </div>
                         <h3 class="mb-0 text-primary fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($subscription->amount_paid, 2) }}</h3>
                     </div>

                    <form action="{{ route('seller.subscription.processPayment', $subscription->id) }}" method="POST" id="payment-form">
                        @csrf

                        <h5 class="mb-4">Select Payment Method</h5>

                        @if($paymentMethods->isEmpty())
                            <div class="alert alert-warning">
                                No payment methods available. Please contact admin.
                            </div>
                        @else
                            <div class="row g-4">
                                <!-- Left Side: Method Selection -->
                                <div class="col-md-5">
                                    <div class="list-group gap-2 border-0">
                                        @foreach($paymentMethods as $method)
                                            <div class="payment-method-item list-group-item list-group-item-action border rounded-3 p-3 cursor-pointer {{ $loop->first ? 'active-method' : '' }}" 
                                                 onclick="selectMethod('{{ $method->id }}')" 
                                                 style="cursor: pointer; transition: all 0.2s ease;">
                                                
                                                <div class="d-flex align-items-center gap-3">
                                                    <input class="form-check-input" type="radio" name="payment_method" 
                                                           id="method_{{ $method->id }}" value="{{ $method->name }}" 
                                                           {{ $loop->first ? 'checked' : '' }}
                                                           data-title="{{ $method->label ?? $method->name }}"
                                                           data-requires-transaction="{{ $method->requires_transaction_details ? 'true' : 'false' }}"
                                                           data-instructions="{{ $method->instructions }}"
                                                           style="width: 20px; height: 20px;">
                                                           
                                                    <div class="d-flex align-items-center w-100 justify-content-between">
                                                        <span class="fw-bold text-dark">{{ $method->label ?? $method->name }}</span>
                                                        @if($method->image)
                                                            @php
                                                                $imagePath = $method->image;
                                                                if (!str_starts_with($imagePath, 'http')) {
                                                                    $imagePath = str_starts_with($imagePath, 'storage/') ? asset($imagePath) : asset('storage/' . $imagePath);
                                                                }
                                                            @endphp
                                                            <img src="{{ $imagePath }}" alt="{{ $method->name }}" style="height: 28px; object-fit: contain;">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Right Side: Payment Details Display -->
                                <div class="col-md-7">
                                    <div class="card border rounded-3 h-100 shadow-sm" style="background-color: #fcfcfc;">
                                        <div class="card-body p-4">
                                            <h5 id="selected-method-title" class="mb-3 fw-bold text-primary">Select a method</h5>
                                            
                                            <div id="payment-instructions-area" class="mb-4 p-3 bg-white border rounded small text-muted shadow-xs"></div>

                                            <!-- Transaction ID Input Area -->
                                            <div id="transaction-input-area" class="d-none">
                                                <div class="mb-4">
                                                    <label for="transaction_number" class="form-label fw-bold">Transaction ID / Reference Number <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-lg border-2" name="transaction_number" id="transaction_number" placeholder="Enter Transaction ID">
                                                    <div class="form-text mt-2 text-muted">
                                                        <i class="fas fa-info-circle me-1"></i> Please make the payment first, then enter the reference code provided by your bank/app.
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="stripe-info-area" class="d-none">
                                               <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4">
                                                   <i class="fas fa-shield-alt me-3 fs-3 text-info"></i>
                                                   <div>You will be redirected to <strong>Stripe Secure Checkout</strong> to complete your payment with Credit/Debit card.</div>
                                               </div>
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm rounded-pill" id="pay-button">
                                                Confirm Payment
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .active-method {
        border-color: #3f72af !important;
        background-color: rgba(63, 114, 175, 0.05) !important;
        box-shadow: 0 0 0 2px rgba(63, 114, 175, 0.1);
    }
    .payment-method-item:hover:not(.active-method) {
        border-color: #cbd5e0 !important;
        background-color: #f8fafc !important;
    }
    .shadow-xs {
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
</style>

@push('scripts')
<script>
    function selectMethod(id) {
        const radio = document.getElementById('method_' + id);
        if(radio) {
            radio.checked = true;
            updateUI();
        }
    }

    function updateUI() {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        if(!selected) return;

        // Visual highlight for the selected container
        document.querySelectorAll('.payment-method-item').forEach(item => {
            item.classList.remove('active-method');
        });
        selected.closest('.payment-method-item').classList.add('active-method');

        const name = selected.value;
        const title = selected.dataset.title;
        const instructions = selected.dataset.instructions;
        const requiresTransaction = selected.dataset.requiresTransaction === 'true';

        const titleArea = document.getElementById('selected-method-title');
        const instructionsArea = document.getElementById('payment-instructions-area');
        const transactionInputArea = document.getElementById('transaction-input-area');
        const stripeInfoArea = document.getElementById('stripe-info-area');
        const transactionInput = document.getElementById('transaction_number');
        const payButton = document.getElementById('pay-button');

        // Update Title
        titleArea.textContent = title;

        // Update Instructions
        if(instructions && instructions.trim() !== '') {
            instructionsArea.innerHTML = instructions.replace(/\n/g, '<br>');
            instructionsArea.classList.remove('d-none');
        } else {
            instructionsArea.innerHTML = 'Follow the payment instructions to complete your subscription.';
            instructionsArea.classList.remove('d-none');
        }

        // Toggle UI based on method type
        if(requiresTransaction) {
            transactionInputArea.classList.remove('d-none');
            if(transactionInput) transactionInput.required = true;
            stripeInfoArea.classList.add('d-none');
            payButton.innerHTML = '<i class="fas fa-check-circle me-2"></i> Submit Payment Details';
        } else if (name.toLowerCase().includes('stripe') || name.toLowerCase().includes('card')) {
            transactionInputArea.classList.add('d-none');
            if(transactionInput) transactionInput.required = false;
            stripeInfoArea.classList.remove('d-none');
            payButton.innerHTML = '<i class="fas fa-external-link-alt me-2"></i> Proceed to Stripe Payment';
        } else {
            transactionInputArea.classList.add('d-none');
            if(transactionInput) transactionInput.required = false;
            stripeInfoArea.classList.add('d-none');
            payButton.innerHTML = '<i class="fas fa-check-circle me-2"></i> Confirm Subscription';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="payment_method"]');
        radios.forEach(radio => {
            radio.addEventListener('change', updateUI);
        });

        // Initialize state
        updateUI();
    });
</script>
@endpush
@endsection
