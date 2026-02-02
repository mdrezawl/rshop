@extends('layouts.seller')

@section('title', 'Withdrawal Details')

@push('styles')
    <style>
        .detail-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .info-group {
            margin-bottom: 1.5rem;
        }

        .info-label {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
            font-weight: 500;
        }

        .info-value {
            font-size: 1rem;
            color: #1f2937;
            font-weight: 600;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Withdrawal #{{ $withdrawal->id }}</h2>
                        <span class="status-badge status-{{ $withdrawal->status }}">
                            {{ ucfirst($withdrawal->status) }}
                        </span>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group">
                                <div class="info-label">Request Date</div>
                                <div class="info-value">{{ $withdrawal->created_at->format('M d, Y h:i A') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <div class="info-label">Withdrawal Method</div>
                                <div class="info-value">{{ $withdrawal->withdrawalMethod->name }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-3">
                        <div class="col-md-4">
                            <div class="info-group">
                                <div class="info-label">Requested Amount</div>
                                <div class="info-value">
                                    {{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->amount, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-group">
                                <div class="info-label">Processing Fee</div>
                                <div class="info-value text-danger">
                                    {{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->fee, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-group">
                                <div class="info-label">Net Amount (To Receive)</div>
                                <div class="info-value text-success fs-5">
                                    {{ $currentCurrency ?? '$' }}{{ number_format($withdrawal->net_amount, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-group border-top pt-3">
                        <div class="info-label">Payment Details</div>
                        <div class="bg-light p-3 rounded">
                            @if(is_array($withdrawal->payment_details))
                                @foreach($withdrawal->payment_details as $key => $value)
                                    <div class="mb-1">
                                        <span class="text-muted fw-normal text-capitalize">{{ str_replace('_', ' ', $key) }}:</span>
                                        <span class="fw-semibold ms-1">{{ $value }}</span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-muted">No details available</span>
                            @endif
                        </div>
                    </div>

                    @if($withdrawal->note)
                        <div class="info-group">
                            <div class="info-label">Your Note</div>
                            <div class="info-value text-muted fst-italic">"{{ $withdrawal->note }}"</div>
                        </div>
                    @endif

                    @if($withdrawal->admin_note)
                        <div class="info-group border-top pt-3 mt-3">
                            <div class="info-label text-{{ $withdrawal->status == 'rejected' ? 'danger' : 'primary' }}">
                                Admin Note {{ $withdrawal->status == 'rejected' ? '(Rejection Reason)' : '' }}
                            </div>
                            <div class="alert alert-{{ $withdrawal->status == 'rejected' ? 'danger' : 'info' }} mb-0">
                                {{ $withdrawal->admin_note }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection