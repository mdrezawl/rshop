@extends('layouts.seller')

@section('title', 'Subscription History')

@section('content')
    <div class="dashboard-main">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Subscription History</h5>
                <a href="{{ route('seller.subscription.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-gem me-1"></i> Current Plan
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 py-3 ps-4">Plan</th>
                                <th class="border-0 py-3">Start Date</th>
                                <th class="border-0 py-3">End Date</th>
                                <th class="border-0 py-3">Amount</th>
                                <th class="border-0 py-3">Status</th>
                                <th class="border-0 py-3">Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscriptions as $sub)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $sub->plan->name ?? 'Unknown' }}</div>
                                        <small class="text-muted">{{ ucfirst($sub->plan->billing_cycle ?? '') }}</small>
                                    </td>
                                    <td>{{ $sub->start_date ? $sub->start_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $sub->end_date ? $sub->end_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $currentCurrency ?? '$' }}{{ number_format($sub->amount_paid, 2) }}</td>
                                    <td>
                                        @php
                                            $statusClass = match ($sub->status) {
                                                'active' => 'success',
                                                'pending' => 'warning',
                                                'expired' => 'secondary',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }}">
                                            {{ ucfirst($sub->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $sub->payment_method }}</span>
                                        @if($sub->transaction_id)
                                            <div class="small text-muted" title="{{ $sub->transaction_id }}">
                                                ID: {{ Str::limit($sub->transaction_id, 10) }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-history fa-2x mb-3 text-secondary op-50"></i>
                                        <p>No subscription history found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($subscriptions->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    {{ $subscriptions->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection