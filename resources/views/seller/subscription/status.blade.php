@extends('layouts.seller')

@section('title', 'My Subscription')

@push('styles')
    <style>
        .subscription-details-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 100%;
            margin: 2rem auto;
        }

        .status-badge {
            font-size: 1rem;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
        }

        .status-active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #f3f4f6;
        }

        .info-item label {
            display: block;
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .info-item .value {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-main">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-4 fw-bold text-gray-800">My Subscription</h2>

                <div class="subscription-details-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold mb-1">{{ $activeSubscription->plan->name ?? 'Unknown Plan' }}</h3>
                            <p class="text-muted mb-0">{{ ucfirst($activeSubscription->plan->billing_cycle ?? '') }} Plan
                            </p>
                            @if($activeSubscription->status === 'active' && $activeSubscription->end_date)
                                @php
                                    $daysLeft = now()->diffInDays($activeSubscription->end_date, false);
                                @endphp
                                @if($daysLeft > 0)
                                    <small class="text-primary fw-bold">
                                        <i class="fas fa-clock me-1"></i> {{ ceil($daysLeft) }} days remaining
                                    </small>
                                @elseif($daysLeft == 0)
                                    <small class="text-warning fw-bold">Expires Today!</small>
                                @else
                                    <small class="text-danger fw-bold">Expired</small>
                                @endif
                            @endif

                            @if($activeSubscription->status === 'pending')
                                <div class="alert alert-warning mt-2 small p-2">
                                    <i class="fas fa-hourglass-half me-1"></i> Waiting for Admin Approval.
                                </div>
                            @endif
                        </div>
                        <span class="status-badge status-{{ $activeSubscription->status }}">
                            {{ ucfirst($activeSubscription->status) }}
                        </span>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <label>Start Date</label>
                            <div class="value">{{ $activeSubscription->start_date->format('M d, Y') }}</div>
                        </div>
                        <div class="info-item">
                            <label>Next Billing Date</label>
                            <div class="value">{{ $activeSubscription->end_date->format('M d, Y') }}</div>
                            <small
                                class="text-muted">{{ $activeSubscription->auto_renew ? 'Auto-renews' : 'Expires' }}</small>
                        </div>
                        <div class="info-item">
                            <label>Amount Paid</label>
                            <div class="value">${{ number_format($activeSubscription->amount_paid, 2) }}</div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold">Manage Subscription</h5>
                                <p class="text-muted small mb-0">Update payment method or cancel subscription.</p>
                            </div>
                            <div>
                                <form action="{{ route('seller.subscription.cancel', $activeSubscription->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger">Cancel Subscription</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Plan Features Recap -->
                <div class="mt-5 text-center">
                    <h4 class="mb-4 fw-bold">Current Plan Features</h4>
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <div class="bg-white p-4 rounded-3 shadow-sm text-start">
                                <ul class="list-unstyled mb-0 row">
                                    @if($activeSubscription->plan && is_array($activeSubscription->plan->features))
                                        @foreach($activeSubscription->plan->features as $feature)
                                            <li class="col-md-4 mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i> {{ $feature }}
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection