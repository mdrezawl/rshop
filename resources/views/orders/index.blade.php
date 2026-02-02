@extends('layouts.master')

@section('title', 'My Orders — ' . config('app.name'))

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-3">
                @include('components.user-sidebar', ['tab' => 'orders'])
            </div>
            <div class="col-md-9">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div
                        class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-bag-check me-2 text-primary"></i>My Orders</h5>
                        <a href="{{ route('orders.history.pdf') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Download History
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Order ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                                                <tr>
                                                                    <td class="ps-4">
                                                                        <span class="fw-semibold">#{{ $order->order_number }}</span>
                                                                    </td>
                                                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                                                    <td>{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                                                                    <td>
                                                                        <span
                                                                            class="badge rounded-pill 
                                                                                                                                            {{ $order->order_status === 'delivered' ? 'bg-success-subtle text-success' :
                                        ($order->order_status === 'pending' ? 'bg-warning-subtle text-warning' :
                                            ($order->order_status === 'cancelled' ? 'bg-danger-subtle text-danger' : 'bg-info-subtle text-info')) }} px-3">
                                                                            {{ ucfirst($order->order_status) }}
                                                                        </span>
                                                                    </td>
                                                                    <td class="text-end pe-4">
                                                                        <a href="{{ route('order.show', $order->order_number) }}"
                                                                            class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                                            View Details
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="py-4">
                                                    <i class="bi bi-bag-x display-4 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted lead">You haven't placed any orders yet.</p>
                                                    <a href="{{ route('home') }}"
                                                        class="btn btn-primary rounded-pill px-4">Start Shopping</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($orders->hasPages())
                        <div class="card-footer bg-white py-3 border-top-0">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-success-subtle {
            background-color: rgba(25, 135, 84, 0.1) !important;
        }

        .bg-warning-subtle {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .bg-danger-subtle {
            background-color: rgba(220, 53, 69, 0.1) !important;
        }

        .bg-info-subtle {
            background-color: rgba(13, 202, 240, 0.1) !important;
        }

        .text-warning {
            color: #856404 !important;
        }

        .table thead th {
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
            color: #64748b;
            border-top: none;
        }

        .card {
            transition: all 0.3s ease;
        }
    </style>
@endsection