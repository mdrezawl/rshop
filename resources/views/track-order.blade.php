@extends('layouts.master')

@section('title', 'Track Order - ' . config('app.name'))

@section('content')
    <style>
        :root {
            --step-active: #059669;
            --step-inactive: #e2e8f0;
            --primary-blue: #112D4E;
            --accent-blue: #3F72AF;
        }

        .track-hero {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            padding: 80px 0;
            color: white;
            text-align: center;
            border-radius: 0 0 40px 40px;
        }

        .track-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            margin-top: -60px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }

        .status-timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 3rem;
            padding: 0 1rem;
        }

        .status-timeline::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 50px;
            right: 50px;
            height: 4px;
            background: var(--step-inactive);
            z-index: 1;
        }

        .status-step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-icon {
            width: 54px;
            height: 54px;
            background: white;
            border: 4px solid var(--step-inactive);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.2rem;
            color: #94a3b8;
            transition: all 0.3s ease;
        }

        .status-step.active .step-icon {
            border-color: var(--step-active);
            color: var(--step-active);
            box-shadow: 0 0 0 8px rgba(5, 150, 105, 0.1);
        }

        .status-step.completed .step-icon {
            background: var(--step-active);
            border-color: var(--step-active);
            color: white;
        }

        .step-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #64748b;
        }

        .status-step.active .step-label {
            color: #1e293b;
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            padding: 30px;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-item label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .info-item span {
            font-weight: 800;
            color: #1e293b;
            font-size: 1.1rem;
        }

        .product-mini-list {
            padding: 30px;
        }

        .product-mini-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .product-mini-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            background: #f8fafc;
        }

        @media (max-width: 768px) {
            .track-hero {
                padding: 40px 0 60px;
                border-radius: 0 0 25px 25px;
            }

            .track-card {
                margin-top: -30px;
                border-radius: 15px;
            }

            .status-timeline {
                flex-direction: column;
                gap: 25px;
                align-items: flex-start;
                padding-left: 15px;
                margin-bottom: 2rem;
                position: relative;
            }

            .status-timeline::before {
                display: block;
                width: 2px;
                height: calc(100% - 36px);
                top: 18px;
                left: 33px;
                /* 15px padding + 18px half icon */
                right: auto;
                background: var(--step-inactive);
            }

            .status-step {
                display: flex;
                align-items: center;
                gap: 15px;
                text-align: left;
                width: 100%;
                z-index: 2;
            }

            .step-icon {
                margin: 0;
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
                flex-shrink: 0;
            }

            .order-info-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                padding: 20px;
            }

            .info-item span {
                font-size: 0.9rem;
            }

            .info-item label {
                font-size: 0.65rem;
            }

            .product-mini-list,
            .p-4.p-md-5 {
                padding: 15px !important;
            }

            .product-mini-item {
                flex-wrap: wrap;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .product-mini-item .fw-bold.ms-auto {
                margin-left: auto;
            }
        }
    </style>

    <main class="bg-light pb-5">
        <div class="track-hero">
            <div class="container">
                <h1 class="display-5 fw-bold mb-3">Order Tracking</h1>
                <p class="lead opacity-75 mb-0">Follow your package's journey from our warehouse to your door.</p>
            </div>
        </div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="track-card">
                        @if(!isset($order))
                            <div class="p-4 p-md-5">
                                <div class="row align-items-center">
                                    <div class="col-md-6 d-none d-md-block text-center border-end">
                                        <img src="{{ asset('assets/img/illustrations/order-tracking.png') }}" alt="Tracking"
                                            class="img-fluid" style="max-height: 300px;">
                                    </div>
                                    <div class="col-md-6 ps-md-5">
                                        <h3 class="fw-bold mb-4">Track Your Shipment</h3>

                                        @if(session('error'))
                                            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                                                <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
                                            </div>
                                        @endif

                                        <form action="{{ route('track-order') }}" method="GET">
                                            <div class="mb-4">
                                                <label class="form-label fw-bold small text-uppercase">Order Number</label>
                                                <div class="input-group input-group-lg no-border">
                                                    <span class="input-group-text bg-light border-0"><i
                                                            class="bi bi-hash"></i></span>
                                                    <input type="text" name="order_number"
                                                        class="form-control bg-light border-0" placeholder="e.g. ORD-12345"
                                                        required value="{{ old('order_number') }}">
                                                </div>
                                            </div>
                                            <div class="mb-4">
                                                <label class="form-label fw-bold small text-uppercase">Email Address</label>
                                                <div class="input-group input-group-lg no-border">
                                                    <span class="input-group-text bg-light border-0"><i
                                                            class="bi bi-envelope"></i></span>
                                                    <input type="email" name="email" class="form-control bg-light border-0"
                                                        placeholder="email@example.com" required value="{{ old('email') }}">
                                                </div>
                                            </div>
                                            <button type="submit"
                                                class="btn btn-primary w-100 btn-lg shadow-sm fw-bold rounded-pill py-3">
                                                Track Package <i class="bi bi-arrow-right ms-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Order Results -->
                            <div class="order-info-grid">
                                <div class="info-item">
                                    <label>Order Number</label>
                                    <span>#{{ $order->order_number }}</span>
                                </div>
                                <div class="info-item">
                                    <label>Status</label>
                                    <span class="text-capitalize">{{ $order->order_status }}</span>
                                </div>
                                <div class="info-item">
                                    <label>Order Date</label>
                                    <span>{{ $order->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="info-item">
                                    <label>Total Amount</label>
                                    <span>{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</span>
                                </div>
                            </div>

                            <div class="p-4 p-md-5">
                                @php
                                    $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                                    $currentStatus = strtolower($order->order_status);
                                    $statusIndex = array_search($currentStatus, $statuses);
                                    if ($statusIndex === false)
                                        $statusIndex = 0; // Default to pending
                                @endphp

                                <div class="status-timeline">
                                    <div
                                        class="status-step {{ $statusIndex >= 0 ? ($statusIndex == 0 ? 'active' : 'completed') : '' }}">
                                        <div class="step-icon"><i
                                                class="bi {{ $statusIndex > 0 ? 'bi-check-lg' : 'bi-card-list' }}"></i></div>
                                        <div class="step-label">Order Placed</div>
                                    </div>
                                    <div
                                        class="status-step {{ $statusIndex >= 1 ? ($statusIndex == 1 ? 'active' : 'completed') : '' }}">
                                        <div class="step-icon"><i
                                                class="bi {{ $statusIndex > 1 ? 'bi-check-lg' : 'bi-gear' }}"></i></div>
                                        <div class="step-label">Processing</div>
                                    </div>
                                    <div
                                        class="status-step {{ $statusIndex >= 2 ? ($statusIndex == 2 ? 'active' : 'completed') : '' }}">
                                        <div class="step-icon"><i
                                                class="bi {{ $statusIndex > 2 ? 'bi-check-lg' : 'bi-truck' }}"></i></div>
                                        <div class="step-label">Shipped</div>
                                    </div>
                                    <div
                                        class="status-step {{ $statusIndex >= 3 ? ($statusIndex == 3 ? 'active' : 'completed') : '' }}">
                                        <div class="step-icon"><i
                                                class="bi {{ $statusIndex > 3 ? 'bi-check-lg' : 'bi-house-check-fill' }}"></i>
                                        </div>
                                        <div class="step-label">Delivered</div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-7">
                                        <h5 class="fw-bold mb-3">Order Items</h5>
                                        <div class="product-mini-list border rounded-4 bg-white shadow-sm mb-4">
                                            @foreach($order->items as $item)
                                                @php
                                                    $img = $item->product->image;
                                                    $imgSrc = (strpos($img, 'http') === 0) ? $img : asset('uploads/' . $img);
                                                @endphp
                                                <div class="product-mini-item mx-3">
                                                    <img src="{{ $imgSrc }}" class="product-mini-img" alt="{{ $item->name }}"
                                                        onerror="this.src='https://via.placeholder.com/100x100?text=No+Image';">
                                                    <div class="flex-grow-1">
                                                        <p class="mb-0 fw-bold">{{ $item->name }}</p>
                                                        <small class="text-muted">Qty: {{ $item->quantity }} ×
                                                            {{ number_format($item->unit_price, 2) }}</small>
                                                    </div>
                                                    <span
                                                        class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($item->line_total, 2) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="card border-0 bg-light rounded-4 p-4 shadow-sm mb-4">
                                            <h5 class="fw-bold mb-3">Shipping & Courier</h5>

                                            @if($order->tracking_number)
                                                <div class="p-3 bg-white rounded-3 shadow-sm border mb-3">
                                                    <div class="text-uppercase small text-muted fw-bold">Courier Tracking</div>
                                                    <div class="fw-bold text-dark fs-6">{{ $order->courier_name ?? 'Courier' }}: {{ $order->tracking_number }}</div>
                                                    @if($order->shipping_notes)
                                                        <div class="text-secondary small mt-1"><i class="bi bi-info-circle me-1"></i> {{ $order->shipping_notes }}</div>
                                                    @endif
                                                    @if($order->tracking_url)
                                                        <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-primary btn-sm rounded-pill mt-2 px-3 fw-bold">
                                                            <i class="bi bi-box-arrow-up-right me-1"></i> Track with Courier
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif

                                            <p class="mb-1 fw-bold text-dark">
                                                {{ $order->shippingAddress->name ?? $order->user->name }}
                                            </p>
                                            <p class="text-muted small mb-3">
                                                {{ $order->shippingAddress->line1 ?? $order->delivery_address }}<br>
                                                {{ $order->shippingAddress->city ?? '' }},
                                                {{ $order->shippingAddress->postcode ?? '' }}<br>
                                                {{ $order->shippingAddress->country ?? '' }}
                                            </p>
                                            <hr class="opacity-10">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Payment:</span>
                                                <span class="fw-bold text-uppercase">{{ $order->payment_method }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">Total:</span>
                                                <span
                                                    class="fw-bold fs-5 text-success">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</span>
                                            </div>
                                        </div>

                                        @if(isset($order->trackingUpdates) && count($order->trackingUpdates) > 0)
                                            <div class="card border-0 bg-white rounded-4 p-4 shadow-sm">
                                                <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Live Tracking Log</h6>
                                                <div class="border-start border-2 border-primary ps-3 ms-1">
                                                    @foreach($order->trackingUpdates as $update)
                                                        <div class="mb-3 position-relative">
                                                            <div class="fw-bold small text-dark">{{ ucfirst($update->status) }}</div>
                                                            @if($update->notes)
                                                                <div class="text-secondary small">{{ $update->notes }}</div>
                                                            @endif
                                                            <div class="text-muted small" style="font-size: 0.75rem;">{{ $update->created_at->format('M d, Y - h:i A') }}</div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-center mt-5">
                                    <a href="{{ route('track-order') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                        <i class="bi bi-arrow-left me-2"></i> Track Another Order
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection