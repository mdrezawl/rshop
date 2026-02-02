@extends('layouts.seller')

@section('title', 'Request Withdrawal')

@push('styles')
    <style>
        .method-card {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }

        .method-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .method-card.selected {
            border-color: #667eea;
            background: #f5f7ff;
        }

        .method-card input[type="radio"] {
            display: none;
        }

        .fee-preview {
            background: #f9fafb;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-4">
                    <a href="{{ route('seller.withdrawals.index') }}" class="btn btn-outline-secondary mb-3">
                        <i class="fas fa-arrow-left me-2"></i>Back to Withdrawals
                    </a>
                    <h2>Request Withdrawal</h2>
                    <p class="text-muted">Available Balance: <strong
                            class="text-success">{{ $currentCurrency ?? '$' }}{{ number_format($availableBalance, 2) }}</strong>
                    </p>
                </div>

                @if($availableBalance <= 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        You don't have sufficient balance to request a withdrawal.
                    </div>
                    <a href="{{ route('seller.dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
                @elseif($methods->count() == 0)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No withdrawal methods are currently available. Please contact support.
                    </div>
                @else
                    <form action="{{ route('seller.withdrawals.store') }}" method="POST" id="withdrawalForm">
                        @csrf

                        <!-- Select Method -->
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Select Withdrawal Method</h5>
                            </div>
                            <div class="card-body">
                                @foreach($methods as $method)
                                    <label class="method-card" for="method_{{ $method->id }}">
                                        <input type="radio" name="withdrawal_method_id" id="method_{{ $method->id }}"
                                            value="{{ $method->id }}" data-min="{{ $method->min_amount }}"
                                            data-max="{{ $method->max_amount }}" data-fee-percent="{{ $method->fee_percentage }}"
                                            data-fee-fixed="{{ $method->fee_fixed }}"
                                            data-fields="{{ json_encode($method->required_fields) }}" required>
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">{{ $method->name }}</h6>
                                                <p class="text-muted mb-2 small">{{ $method->description }}</p>
                                                <div class="small">
                                                    <span class="badge bg-primary">Min:
                                                        {{ $currentCurrency ?? '$' }}{{ number_format($method->min_amount, 2) }}</span>
                                                    @if($method->max_amount)
                                                        <span class="badge bg-primary">Max:
                                                            {{ $currentCurrency ?? '$' }}{{ number_format($method->max_amount, 2) }}</span>
                                                    @endif
                                                    <span class="badge bg-info">Fee: {{ $method->fee_percentage }}% +
                                                        {{ $currentCurrency ?? '$' }}{{ number_format($method->fee_fixed, 2) }}</span>
                                                    <span class="badge bg-success">{{ $method->processing_days }} days</span>
                                                </div>
                                            </div>
                                            <i class="fas fa-check-circle text-primary"
                                                style="font-size: 1.5rem; display: none;"></i>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Enter Amount</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Withdrawal Amount</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                        <input type="number" name="amount" id="amount" class="form-control" step="0.01" 
                                            min="{{ $minWithdrawAmount ?? 1.00 }}"
                                            max="{{ $availableBalance }}" placeholder="Enter amount" required>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <small class="text-muted">Minimum: {{ $currentCurrency ?? '$' }}{{ number_format($minWithdrawAmount ?? 1.00, 2) }}</small>
                                        <small class="text-muted">Maximum: {{ $currentCurrency ?? '$' }}{{ number_format($availableBalance, 2) }}</small>
                                    </div>
                                </div>

                                <div id="feePreview" class="fee-preview" style="display: none;">
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted">Withdrawal Amount:</small>
                                            <div class="fw-bold" id="previewAmount">{{ $currentCurrency ?? '$' }}0.00</div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Processing Fee:</small>
                                            <div class="fw-bold text-danger" id="previewFee">{{ $currentCurrency ?? '$' }}0.00
                                            </div>
                                        </div>
                                        <div class="col-12 mt-2 pt-2 border-top">
                                            <small class="text-muted">You will receive:</small>
                                            <div class="fw-bold text-success fs-5" id="previewNet">
                                                {{ $currentCurrency ?? '$' }}0.00</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Details -->
                        <div class="card mb-4" id="paymentDetailsCard" style="display: none;">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Payment Details</h5>
                            </div>
                            <div class="card-body" id="paymentDetailsFields">
                                <!-- Dynamic fields will be inserted here -->
                            </div>
                        </div>

                        <!-- Note -->
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Additional Note (Optional)</h5>
                            </div>
                            <div class="card-body">
                                <textarea name="note" class="form-control" rows="3"
                                    placeholder="Add any additional information..."></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-paper-plane me-2"></i>Submit Request
                            </button>
                            <a href="{{ route('seller.withdrawals.index') }}" class="btn btn-outline-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const methodCards = document.querySelectorAll('.method-card');
                const amountInput = document.getElementById('amount');
                const feePreview = document.getElementById('feePreview');
                const paymentDetailsCard = document.getElementById('paymentDetailsCard');
                const paymentDetailsFields = document.getElementById('paymentDetailsFields');

                let selectedMethod = null;

                // Method selection
                methodCards.forEach(card => {
                    card.addEventListener('click', function () {
                        methodCards.forEach(c => {
                            c.classList.remove('selected');
                            c.querySelector('.fa-check-circle').style.display = 'none';
                        });
                        this.classList.add('selected');
                        this.querySelector('.fa-check-circle').style.display = 'block';

                        const radio = this.querySelector('input[type="radio"]');
                        radio.checked = true;
                        selectedMethod = {
                            min: parseFloat(radio.dataset.min),
                            max: parseFloat(radio.dataset.max) || Infinity,
                            feePercent: parseFloat(radio.dataset.feePercent),
                            feeFixed: parseFloat(radio.dataset.feeFixed),
                            fields: JSON.parse(radio.dataset.fields)
                        };

                        // Update amount limits
                        amountInput.min = selectedMethod.min;
                        amountInput.max = Math.min(selectedMethod.max, {{ $availableBalance }});

                        // Generate payment detail fields
                        generatePaymentFields(selectedMethod.fields);
                        calculateFee();
                    });
                });

                // Enforce max amount on input
                amountInput.addEventListener('input', function() {
                    if (this.value > parseFloat(this.max)) {
                         this.value = this.max;
                    }
                    calculateFee();
                });

                function calculateFee() {
                    if (!selectedMethod || !amountInput.value) {
                        feePreview.style.display = 'none';
                        return;
                    }

                    const amount = parseFloat(amountInput.value);
                    const fee = (amount * selectedMethod.feePercent / 100) + selectedMethod.feeFixed;
                    const net = amount - fee;

                    document.getElementById('previewAmount').textContent = '$' + amount.toFixed(2);
                    document.getElementById('previewFee').textContent = '$' + fee.toFixed(2);
                    document.getElementById('previewNet').textContent = '$' + net.toFixed(2);
                    feePreview.style.display = 'block';
                }

                function generatePaymentFields(fields) {
                    if (!fields || Object.keys(fields).length === 0) {
                        paymentDetailsCard.style.display = 'none';
                        return;
                    }

                    let html = '';
                    for (const [key, label] of Object.entries(fields)) {
                        html += `
                                <div class="mb-3">
                                    <label class="form-label">{{ $currentCurrency ?? '$' }}{label}</label>
                                    <input type="text" name="payment_details[${key}]" class="form-control" required>
                                </div>
                            `;
                    }
                    paymentDetailsFields.innerHTML = html;
                    paymentDetailsCard.style.display = 'block';
                }
            });
        </script>
    @endpush
@endsection