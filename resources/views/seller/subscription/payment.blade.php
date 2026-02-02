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
                             <div class="row g-3">
                                 <!-- Left Side: Method Selection -->
                                 <div class="col-md-5">
                                     <div class="list-group">
                                         @foreach($paymentMethods as $method)
                                             <label class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3 cursor-pointer" style="cursor: pointer;">
                                                 <input class="form-check-input flex-shrink-0" type="radio" name="payment_method" id="method_{{ $method->id }}" value="{{ $method->name }}" {{ $loop->first ? 'checked' : '' }}
                                                     data-title="{{ $method->label ?? $method->name }}"
                                                     data-requires-transaction="{{ $method->requires_transaction_details ? 'true' : 'false' }}"
                                                     data-instructions="{{ $method->instructions }}"
                                                     data-image="{{ $method->image ? (str_starts_with($method->image, 'http') ? $method->image : asset('storage/' . $method->image)) : '' }}"
                                                     style="transform: scale(1.2);">
                                                     
                                                 <div class="d-flex align-items-center w-100 justify-content-between">
                                                     <span class="fw-semibold">{{ $method->label ?? $method->name }}</span>
                                                     @if($method->image)
                                                         @php
                                                             $imagePath = $method->image;
                                                             if (!str_starts_with($imagePath, 'http')) {
                                                                 $imagePath = str_starts_with($imagePath, 'storage/') ? asset($imagePath) : asset('storage/' . $imagePath);
                                                             }
                                                         @endphp
                                                         <img src="{{ $imagePath }}" alt="{{ $method->name }}" style="height: 24px; object-fit: contain;">
                                                     @endif
                                                 </div>
                                             </label>
                                         @endforeach
                                     </div>
                                 </div>

                                 <!-- Right Side: Payment Details Display -->
                                 <div class="col-md-7">
                                     <div class="card bg-light border-0 h-100">
                                         <div class="card-body p-4">
                                             <h5 id="selected-method-title" class="mb-3 fw-bold">Select a method</h5>
                                             
                                             <div id="payment-instructions-area" class="mb-4 text-muted small"></div>

                                             <!-- Transaction ID Input Area -->
                                             <div id="transaction-input-area" class="d-none">
                                                 <div class="mb-3">
                                                     <label for="transaction_number" class="form-label fw-bold">Transaction ID / Proof of Payment <span class="text-danger">*</span></label>
                                                     <input type="text" class="form-control" name="transaction_number" id="transaction_number" placeholder="Enter Transaction ID">
                                                     <div class="form-text">Please make the payment and enter the reference number here.</div>
                                                 </div>
                                             </div>

                                             <div id="stripe-info-area" class="d-none">
                                                <div class="alert alert-info border-0 d-flex align-items-center">
                                                    <i class="fas fa-credit-card me-2 fs-4"></i>
                                                    <div>You will be redirected to the secure payment page to complete your purchase.</div>
                                                </div>
                                             </div>

                                             <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" id="pay-button">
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="payment_method"]');
        const titleArea = document.getElementById('selected-method-title');
        const instructionsArea = document.getElementById('payment-instructions-area');
        const transactionInputArea = document.getElementById('transaction-input-area');
        const stripeInfoArea = document.getElementById('stripe-info-area');
        const transactionInput = document.getElementById('transaction_number');
        const payButton = document.getElementById('pay-button');

        function updateUI() {
            const selected = document.querySelector('input[name="payment_method"]:checked');
            if(!selected) return;

            const name = selected.value;
            const title = selected.dataset.title;
            const instructions = selected.dataset.instructions;
            const requiresTransaction = selected.dataset.requiresTransaction === 'true';

            // Update Title
            titleArea.textContent = title;

            // Update Instructions
            if(instructions) {
                instructionsArea.innerHTML = instructions.replace(/\n/g, '<br>');
                instructionsArea.classList.remove('d-none');
            } else {
                instructionsArea.innerHTML = '';
                instructionsArea.classList.add('d-none');
            }

            // Toggle Transaction Input
            if(requiresTransaction) {
                transactionInputArea.classList.remove('d-none');
                if(transactionInput) transactionInput.required = true;
                stripeInfoArea.classList.add('d-none');
                payButton.textContent = 'Submit Payment Details';
            } else if (name.toLowerCase().includes('stripe') || name.toLowerCase().includes('card')) {
                transactionInputArea.classList.add('d-none');
                if(transactionInput) transactionInput.required = false;
                stripeInfoArea.classList.remove('d-none');
                payButton.textContent = 'Proceed to Payment';
            } else {
                // Cash on Delivery or other auto methods
                transactionInputArea.classList.add('d-none');
                if(transactionInput) transactionInput.required = false;
                stripeInfoArea.classList.add('d-none');
                payButton.textContent = 'Confirm Subscription';
            }
        }

        radios.forEach(radio => {
            radio.addEventListener('change', updateUI);
            // Also add click event to containing label for better UX
            radio.closest('label').addEventListener('click', function() {
                radio.checked = true;
                updateUI();
            });
        });

        // Initialize state
        updateUI();
    });
</script>
@endpush
@endsection
