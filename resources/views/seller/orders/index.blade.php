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
    <div class="dashboard-main">
        <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
            <div>
                <h3 class="fw-bold text-dark mb-1">Order Management</h3>
                <p class="text-muted small mb-0">Monitor and fulfill your customer orders efficiently.</p>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-wrapper mb-4 animate__animated animate__fadeIn">
            <div class="d-flex gap-2 overflow-auto pb-2">
                <a href="{{ route('seller.orders.index') }}"
                    class="btn @if(!request('status')) btn-primary @else btn-light @endif rounded-pill px-4 text-nowrap">
                    All Orders
                </a>
                <a href="{{ route('seller.orders.index', ['status' => 'pending']) }}"
                    class="btn @if(request('status') == 'pending') btn-primary @else btn-light @endif rounded-pill px-4 text-nowrap">
                    Pending
                </a>
                <a href="{{ route('seller.orders.index', ['status' => 'processing']) }}"
                    class="btn @if(request('status') == 'processing') btn-primary @else btn-light @endif rounded-pill px-4 text-nowrap">
                    Processing
                </a>
                <a href="{{ route('seller.orders.index', ['status' => 'shipped']) }}"
                    class="btn @if(request('status') == 'shipped') btn-primary @else btn-light @endif rounded-pill px-4 text-nowrap">
                    Shipped
                </a>
                <a href="{{ route('seller.orders.index', ['status' => 'delivered']) }}"
                    class="btn @if(request('status') == 'delivered') btn-primary @else btn-light @endif rounded-pill px-4 text-nowrap">
                    Delivered
                </a>
            </div>
        </div>

        @if($orders->count() > 0)
            <div class="row g-4">
                @foreach($orders as $order)
                    <div class="col-12 animate__animated animate__fadeInUp">
                        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                            <div
                                class="card-header bg-white py-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center border-bottom gap-2">
                                <div class="d-flex align-items-center gap-3 w-100">
                                    <div class="bg-primary-subtle text-primary rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 45px; height: 45px;">
                                        <i class="fas fa-receipt fw-bold"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <div class="fw-bold text-dark fs-5 text-truncate"
                                            style="word-break: break-all; white-space: normal;">#{{ $order->order_number }}</div>
                                        <div class="small text-muted">{{ $order->created_at->format('M d, Y • h:i A') }}</div>
                                    </div>
                                </div>
                                <span
                                    class="status-pill px-3 py-2 ms-sm-auto mt-2 mt-sm-0 align-self-start align-self-sm-center @if($order->order_status === 'delivered') bg-success-subtle text-success @elseif($order->order_status === 'pending') bg-warning-subtle text-warning @else bg-primary-subtle text-primary @endif"
                                    style="border-radius: 20px;">
                                    {{ $order->order_status }}
                                </span>
                            </div>
                            <div class="card-body px-4 py-3">
                                <div class="row g-3">
                                    <div class="col-md-3 col-6">
                                        <div class="small text-muted uppercase fw-bold mb-1">Customer</div>
                                        <div class="fw-bold text-dark">{{ $order->user->name ?? 'Guest User' }}</div>
                                    </div>
                                    <div class="col-md-2 col-6 text-md-center">
                                        <div class="small text-muted uppercase fw-bold mb-1">Items</div>
                                        <div class="fw-bold text-dark">{{ $order->items->count() }} Pcs</div>
                                    </div>
                                    <div class="col-md-3 col-6 text-md-center">
                                        <div class="small text-muted uppercase fw-bold mb-1">Total Amount</div>
                                        <div class="fw-bold text-dark fs-5">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 text-md-center">
                                        <div class="small text-muted uppercase fw-bold mb-1">Payment</div>
                                        <div class="badge bg-light text-dark border px-3 mt-1">{{ ucfirst($order->payment_method) }}
                                        </div>
                                    </div>
                                    <div
                                        class="col-md-2 col-12 d-flex align-items-center justify-content-md-end gap-2 mt-md-0 mt-3">
                                        <a href="{{ route('seller.orders.invoice', $order->id) }}"
                                            class="btn btn-light btn-sm rounded-3 px-3 border shadow-sm" title="Invoice">
                                            <i class="fas fa-file-invoice text-primary"></i>
                                        </a>
                                        <a href="{{ route('seller.orders.show', $order->id) }}"
                                            class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                                            Details <i class="fas fa-chevron-right ms-1 small"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @else
            <div class="card border-0 rounded-4 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="fas fa-box-open text-muted opacity-50 mb-3" style="font-size: 6rem;"></i>
                    <h4 class="fw-bold text-dark">No Orders Found</h4>
                    <p class="text-muted small mx-auto" style="max-width: 300px;">
                        @if(request('status'))
                            There are no orders with status "{{ request('status') }}" matching your selection.
                        @else
                            Your orders will appear here once customers start purchasing your amazing products.
                        @endif
                    </p>
                    <a href="{{ route('seller.orders.index') }}" class="btn btn-primary rounded-pill px-4 mt-3">Reset
                        Filters</a>
                </div>
            </div>
        @endif
    </div>
@endsection