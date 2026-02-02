@extends('layouts.seller')

@section('title', 'Orders')

@push('styles')
    <style>
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
        }

        .order-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .order-id {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1f2937;
        }

        .order-date {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .order-body {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .order-info {
            display: flex;
            flex-direction: column;
        }

        .order-label {
            font-size: 0.75rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        .order-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-shipped {
            background: #e0e7ff;
            color: #3730a3;
        }

        .status-delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.3s;
        }

        .filter-tab:hover {
            background: #f9fafb;
            color: #1f2937;
        }

        .filter-tab.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Orders</h2>
                <p class="text-muted mb-0">Manage your customer orders</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="{{ route('seller.orders.index') }}" class="filter-tab {{ !request('status') ? 'active' : '' }}">
                All Orders
            </a>
            <a href="{{ route('seller.orders.index', ['status' => 'pending']) }}"
                class="filter-tab {{ request('status') == 'pending' ? 'active' : '' }}">
                Pending
            </a>
            <a href="{{ route('seller.orders.index', ['status' => 'processing']) }}"
                class="filter-tab {{ request('status') == 'processing' ? 'active' : '' }}">
                Processing
            </a>
            <a href="{{ route('seller.orders.index', ['status' => 'shipped']) }}"
                class="filter-tab {{ request('status') == 'shipped' ? 'active' : '' }}">
                Shipped
            </a>
            <a href="{{ route('seller.orders.index', ['status' => 'delivered']) }}"
                class="filter-tab {{ request('status') == 'delivered' ? 'active' : '' }}">
                Delivered
            </a>
        </div>

        @if($orders->count() > 0)
            @foreach($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #{{ $order->order_number }}</div>
                            <div class="order-date">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                        </div>
                        <span class="status-badge status-{{ $order->order_status }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </div>

                    <div class="order-body">
                        <div class="order-info">
                            <span class="order-label">Customer</span>
                            <span class="order-value">{{ $order->user->name ?? 'Guest' }}</span>
                        </div>
                        <div class="order-info">
                            <span class="order-label">Items</span>
                            <span class="order-value">{{ $order->items->count() }} item(s)</span>
                        </div>
                        <div class="order-info">
                            <span class="order-label">Total Amount</span>
                            <span
                                class="order-value">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</span>
                        </div>
                        <div class="order-info">
                            <span class="order-label">Payment</span>
                            <span class="order-value">{{ ucfirst($order->payment_method) }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('seller.orders.invoice', $order->id) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-file-invoice me-1"></i>Invoice
                        </a>
                        <a href="{{ route('seller.orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h4>No Orders Found</h4>
                <p class="text-muted">
                    @if(request('status'))
                        No {{ request('status') }} orders at the moment.
                    @else
                        You haven't received any orders yet.
                    @endif
                </p>
            </div>
        @endif
    </div>
@endsection