@extends('layouts.seller')

@section('title', 'Order Details')

@push('styles')
    <style>
        .order-detail-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #6b7280;
            font-weight: 500;
        }

        .info-value {
            color: #1f2937;
            font-weight: 600;
        }

        .product-item {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            background: #f3f4f6;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .product-meta {
            font-size: 0.875rem;
            color: #6b7280;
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
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">
        <div class="mb-4">
            <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2>Order #{{ $order->order_number }}</h2>
                    <p class="text-muted mb-0">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <div class="d-flex flex-column align-items-end gap-2">
                    <span class="status-badge status-{{ $order->order_status }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                    <a href="{{ route('seller.orders.invoice', $order->id) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-file-invoice me-1"></i>Download Invoice
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="order-detail-card">
                    <h5 class="section-title">Order Items</h5>
                    @foreach($order->items as $item)
                        <div class="product-item">
                            @if($item->product && $item->product->image)
                                <img src="{{ $item->product->image }}" alt="{{ $item->name }}" class="product-image">
                            @else
                                <div class="product-image d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                            <div class="product-details">
                                <div class="product-name">{{ $item->name }}</div>
                                <div class="product-meta">
                                    SKU: {{ $item->sku ?? 'N/A' }} |
                                    Quantity: {{ $item->quantity }} |
                                    Price: {{ $currentCurrency ?? '$' }}{{ number_format($item->unit_price, 2) }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($item->line_total, 2) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Shipping Address -->
                <div class="order-detail-card">
                    <h5 class="section-title">Shipping Information</h5>

                    @if($order->shippingAddress)
                        <div class="mb-3">
                            <div class="fw-bold">{{ $order->shippingAddress->name }}</div>
                            <div>{{ $order->shippingAddress->line1 }}</div>
                            <div>
                                {{ $order->shippingAddress->city }},
                                {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postcode }}
                            </div>
                            <div>{{ $order->shippingAddress->country }}</div>
                            <div class="mt-2"><i class="fas fa-phone me-1 text-muted"></i> {{ $order->shippingAddress->phone }}
                            </div>
                        </div>
                    @endif

                    @if($order->delivery_address)
                        <div class="{{ $order->shippingAddress ? 'border-top pt-3 mt-3' : '' }}">
                            <label class="small text-muted fw-bold text-uppercase">Delivery Notes</label>
                            <p class="mb-0">{{ $order->delivery_address }}</p>
                        </div>
                    @endif

                    @if(!$order->shippingAddress && !$order->delivery_address)
                        <p class="text-muted fst-italic">No shipping information available.</p>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Customer Information -->
                <div class="order-detail-card">
                    <h5 class="section-title">Customer Information</h5>
                    <div class="info-row">
                        <span class="info-label">Name</span>
                        <span class="info-value">{{ $order->user->name ?? 'Guest' }}</span>
                    </div>
                    @if($order->user && $order->user->email)
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $order->user->email }}</span>
                        </div>
                    @endif
                    @if($order->phone_number)
                        <div class="info-row">
                            <span class="info-label">Phone</span>
                            <span class="info-value">{{ $order->phone_number }}</span>
                        </div>
                    @endif
                </div>

                <!-- Order Summary -->
                <div class="order-detail-card">
                    <h5 class="section-title">Order Summary</h5>
                    <div class="info-row">
                        <span class="info-label">Subtotal</span>
                        <span
                            class="info-value">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price - $order->shipping_cost, 2) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Shipping</span>
                        <span
                            class="info-value">{{ $currentCurrency ?? '$' }}{{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    @if($order->discount_total > 0)
                        <div class="info-row">
                            <span class="info-label">Discount</span>
                            <span
                                class="info-value text-success">-{{ $currentCurrency ?? '$' }}{{ number_format($order->discount_total, 2) }}</span>
                        </div>
                    @endif
                    <div class="info-row">
                        <span
                            class="info-value"><strong>{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</strong></span>
                    </div>
                    @if($order->admin_bonus > 0)
                        <div class="info-row rounded p-2 mt-2 bg-success text-white">
                            <span class="info-label text-white">Admin Bonus</span>
                            <span
                                class="info-value text-white">+{{ $currentCurrency ?? '$' }}{{ number_format($order->admin_bonus, 2) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Payment Information -->
                <div class="order-detail-card">
                    <h5 class="section-title">Payment Information</h5>
                    <div class="info-row">
                        <span class="info-label">Method</span>
                        <span class="info-value">{{ ucfirst($order->payment_method) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </span>
                    </div>
                    @if($order->transaction_id)
                        <div class="info-row">
                            <span class="info-label">Transaction ID</span>
                            <span class="info-value">{{ $order->transaction_id }}</span>
                        </div>
                    @endif
                </div>

                <!-- Update Status -->
                <div class="order-detail-card">
                    <h5 class="section-title">Update Order Status</h5>
                    <form action="{{ route('seller.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <select name="order_status" class="form-select rounded-3" required>
                                <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">
                            <i class="fas fa-check me-2"></i>Update Status
                        </button>
                    </form>
                </div>

                <!-- Courier & Live Tracking Management -->
                <div class="order-detail-card">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="p-2 bg-info-subtle text-info rounded-3"><i class="fas fa-truck"></i></span>
                        <h5 class="section-title mb-0">Courier & Live Tracking</h5>
                    </div>

                    @if($order->tracking_number)
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <div class="small text-muted fw-bold">CURRENT TRACKING</div>
                            <div class="fw-bold text-dark fs-6">{{ $order->courier_name ?? 'Courier' }}: {{ $order->tracking_number }}</div>
                            @if($order->tracking_url)
                                <a href="{{ $order->tracking_url }}" target="_blank" class="small text-primary text-decoration-none">
                                    <i class="fas fa-external-link-alt me-1"></i> Track on Courier Site
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Automated Dispatch Form -->
                    <form action="{{ route('seller.orders.dispatch-courier', $order->id) }}" method="POST" class="mb-3 p-3 bg-light rounded-3 border">
                        @csrf
                        <div class="small fw-bold text-dark mb-1"><i class="fas fa-robot text-primary me-1"></i> Auto-Push to Delivery Company Dashboard</div>
                        <div class="small text-muted mb-2">Book parcel and receive live consignment ID directly via API.</div>
                        <div class="mb-2">
                            <select name="delivery_option_id" class="form-select form-select-sm rounded-3">
                                @foreach($deliveryOptions ?? [] as $opt)
                                    <option value="{{ $opt->id }}" {{ ($order->delivery_option_id == $opt->id || $loop->first) ? 'selected' : '' }}>
                                        {{ $opt->title }} ({{ $opt->provider_label }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill fw-bold">
                            <i class="fas fa-paper-plane me-1"></i> Send to Company Dashboard (API)
                        </button>
                    </form>

                    <div class="d-flex align-items-center my-3">
                        <hr class="flex-grow-1 my-0">
                        <span class="px-2 text-muted small">OR MANUAL TRACKING</span>
                        <hr class="flex-grow-1 my-0">
                    </div>

                    <form action="{{ route('seller.orders.update-tracking', $order->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary mb-1">Courier Service</label>
                            <input type="text" name="courier_name" class="form-control form-control-sm rounded-3" placeholder="e.g. Steadfast, Pathao, RedX" value="{{ old('courier_name', $order->courier_name) }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary mb-1">Tracking / Consignment #</label>
                            <input type="text" name="tracking_number" class="form-control form-control-sm rounded-3" placeholder="e.g. ST1029384" value="{{ old('tracking_number', $order->tracking_number) }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary mb-1">Courier Tracking URL (Optional)</label>
                            <input type="url" name="tracking_url" class="form-control form-control-sm rounded-3" placeholder="https://courier.com/track/..." value="{{ old('tracking_url', $order->tracking_url) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary mb-1">Status Note / Current Location</label>
                            <input type="text" name="shipping_notes" class="form-control form-control-sm rounded-3" placeholder="e.g. Package handed over to courier" value="{{ old('shipping_notes', $order->shipping_notes) }}">
                        </div>

                        <button type="submit" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold">
                            <i class="fas fa-save me-1"></i> Save Tracking Info
                        </button>
                    </form>

                    @if(isset($order->trackingUpdates) && count($order->trackingUpdates) > 0)
                        <hr class="my-3 opacity-25">
                        <div class="small fw-bold text-secondary mb-2">Tracking History Log:</div>
                        <div class="timeline-sm ps-2 border-start border-2 border-primary-subtle ms-2">
                            @foreach($order->trackingUpdates as $update)
                                <div class="mb-2 ps-2 position-relative">
                                    <div class="fw-bold small text-dark">{{ ucfirst($update->status) }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $update->notes ?? 'Status update' }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $update->created_at->format('M d, h:i A') }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection