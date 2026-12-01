@extends('layouts.master')

@section('title', 'Track Your Order - ' . get_site_name())

@section('content')
<style>
    .track-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #fff;
        padding: 3.5rem 1rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
    }
    .track-timeline {
        position: relative;
        padding: 1.5rem 0;
    }
    .track-step {
        display: flex;
        align-items: center;
        position: relative;
        z-index: 2;
    }
    .track-step-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        font-weight: 700;
        transition: all 0.3s;
        border: 4px solid #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .track-step.completed .track-step-circle {
        background: #10b981;
        color: #fff;
    }
    .track-step.active .track-step-circle {
        background: #3b82f6;
        color: #fff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25);
    }
    .track-progress-bar {
        position: absolute;
        top: 24px;
        left: 5%;
        right: 5%;
        height: 4px;
        background: #e2e8f0;
        z-index: 1;
    }
    .track-progress-fill {
        height: 100%;
        background: #10b981;
        transition: width 0.4s ease;
    }
</style>

<div class="container py-5">
    
    <!-- Top Hero Banner -->
    <div class="track-hero text-center shadow-sm">
        <h1 class="fw-bold mb-2 text-white"><i class="fas fa-shipping-fast me-2 text-primary"></i> Live Order Tracking</h1>
        <p class="text-white-50 mb-4">Enter your Order Number and registered Phone or Email to check real-time shipment status.</p>
        
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <form action="{{ route('order.track') }}" method="GET" class="d-flex flex-wrap gap-2 justify-content-center">
                    <input type="text" name="order_number" class="form-control form-control-lg bg-white" placeholder="Order ID (e.g. ORD-12345)" value="{{ $orderNumber }}" required style="max-width: 260px;">
                    <input type="text" name="contact" class="form-control form-control-lg bg-white" placeholder="Phone or Email (Optional)" value="{{ $contact }}" style="max-width: 260px;">
                    <button type="submit" class="btn btn-primary btn-lg px-4 fw-bold">
                        <i class="fas fa-search me-1"></i> Track Order
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if($error)
        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center mb-4">
            <i class="fas fa-exclamation-triangle fs-4 me-3"></i>
            <div>{{ $error }}</div>
        </div>
    @endif

    @if($order)
        @php
            $statuses = ['pending' => 1, 'processing' => 2, 'shipped' => 3, 'delivered' => 4];
            $currentLevel = $statuses[$order->order_status] ?? 1;
            $percent = 0;
            if ($currentLevel === 1) $percent = 15;
            elseif ($currentLevel === 2) $percent = 45;
            elseif ($currentLevel === 3) $percent = 75;
            elseif ($currentLevel === 4) $percent = 100;
        @endphp

        <!-- Tracking Details Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Order #{{ $order->order_number }}</h5>
                    <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</small>
                </div>
                <div>
                    <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'shipped' ? 'info' : 'warning') }} fs-6 px-3 py-2 text-uppercase">
                        {{ $order->order_status }}
                    </span>
                </div>
            </div>

            <div class="card-body p-4">
                
                <!-- Visual Stepper Timeline -->
                <div class="track-timeline mb-5">
                    <div class="track-progress-bar">
                        <div class="track-progress-fill" style="width: {{ $percent }}%;"></div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Step 1 -->
                        <div class="track-step text-center flex-column {{ $currentLevel >= 1 ? ($currentLevel == 1 ? 'active' : 'completed') : '' }}">
                            <div class="track-step-circle mb-2">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <span class="fw-bold small text-dark">Order Placed</span>
                            <small class="text-muted">{{ $order->created_at->format('M d') }}</small>
                        </div>

                        <!-- Step 2 -->
                        <div class="track-step text-center flex-column {{ $currentLevel >= 2 ? ($currentLevel == 2 ? 'active' : 'completed') : '' }}">
                            <div class="track-step-circle mb-2">
                                <i class="fas fa-box"></i>
                            </div>
                            <span class="fw-bold small text-dark">Processing</span>
                            <small class="text-muted">Preparing item</small>
                        </div>

                        <!-- Step 3 -->
                        <div class="track-step text-center flex-column {{ $currentLevel >= 3 ? ($currentLevel == 3 ? 'active' : 'completed') : '' }}">
                            <div class="track-step-circle mb-2">
                                <i class="fas fa-truck"></i>
                            </div>
                            <span class="fw-bold small text-dark">In Transit</span>
                            <small class="text-muted">{{ $order->shipped_at ? $order->shipped_at->format('M d') : 'On the way' }}</small>
                        </div>

                        <!-- Step 4 -->
                        <div class="track-step text-center flex-column {{ $currentLevel >= 4 ? 'completed' : '' }}">
                            <div class="track-step-circle mb-2">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <span class="fw-bold small text-dark">Delivered</span>
                            <small class="text-muted">{{ $order->delivered_at ? $order->delivered_at->format('M d') : 'Final Destination' }}</small>
                        </div>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-truck me-2 text-primary"></i> Courier & Tracking</h6>
                            @if($order->tracking_number)
                                <p class="mb-1 text-secondary"><strong>Tracking ID:</strong> <code>{{ $order->tracking_number }}</code></p>
                                <p class="mb-1 text-secondary"><strong>Courier Partner:</strong> {{ $order->courier_name ?? 'Standard Courier' }}</p>
                                @if($order->tracking_url)
                                    <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="fas fa-external-link-alt me-1"></i> Track on Courier Site
                                    </a>
                                @endif
                            @else
                                <p class="text-muted small mb-0">Your package is being prepared for dispatch. Tracking details will appear once shipped.</p>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-map-marker-alt me-2 text-danger"></i> Shipping Address</h6>
                            <p class="text-secondary small mb-0">
                                {{ $order->delivery_address ?? ($order->shippingAddress ? $order->shippingAddress->line1 . ', ' . $order->shippingAddress->city : 'N/A') }}
                            </p>
                            @if($order->phone_number)
                                <div class="mt-2 text-muted small"><strong>Phone:</strong> {{ $order->phone_number }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-store me-2 text-info"></i> Sold By</h6>
                            @if($order->seller)
                                <p class="fw-bold text-dark mb-1">{{ $order->seller->shop_name }}</p>
                                <a href="{{ route('vendor.shop', $order->seller->id) }}" class="btn btn-sm btn-light border">
                                    <i class="fas fa-store me-1"></i> Visit Shop
                                </a>
                            @else
                                <p class="text-muted small mb-0">{{ get_site_name() }} Official Store</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <h6 class="fw-bold text-dark mb-3">Order Items</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->featured_image)
                                                <img src="{{ asset('storage/' . $item->product->featured_image) }}" alt="" class="rounded me-3" style="width: 48px; height: 48px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $item->name ?? ($item->product->name ?? 'Product') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $currentCurrency ?? '$' }}{{ number_format($item->unit_price ?? $item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format(($item->unit_price ?? $item->price) * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-top">
                            <tr>
                                <td colspan="3" class="text-end text-muted">Subtotal:</td>
                                <td class="text-end">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price - $order->delivery_cost + $order->coupon_discount, 2) }}</td>
                            </tr>
                            @if($order->coupon_discount > 0)
                                <tr>
                                    <td colspan="3" class="text-end text-success">Coupon Discount:</td>
                                    <td class="text-end text-success">-{{ $currentCurrency ?? '$' }}{{ number_format($order->coupon_discount, 2) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-end text-muted">Delivery Fee:</td>
                                <td class="text-end">{{ $currentCurrency ?? '$' }}{{ number_format($order->delivery_cost, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-6">Grand Total:</td>
                                <td class="text-end fw-bold fs-6 text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    @endif

</div>
@endsection
