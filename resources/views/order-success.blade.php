@extends('layouts.master')

@section('title', 'Order Success — ' . config('app.name'))

@section('content')
    <div class="container py-5">
        @if(isset($customContent) && $customContent)
          <div class="custom-checkout-success-content mb-4 text-center">
            {!! $customContent !!}
          </div>
        @endif
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="mb-4">
                    <div class="display-1 text-success mb-3">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Thank you for your order!</h2>
                    <p class="text-muted lead">Your order has been placed successfully. Your order number is
                        <strong>#{{ $order->order_number }}</strong>.
                    </p>
                </div>

                <div class="card shadow-sm border-0 mb-4 overflow-hidden">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    @if($item->product && $item->product->mainImage)
                                                        <img src="{{ $item->product->mainImage }}" alt="{{ $item->name }}"
                                                            class="rounded me-3"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <div class="fw-medium">{{ $item->name }}</div>
                                                        @if($item->sku)
                                                            <small class="text-muted">SKU: {{ $item->sku }}</small>
                                                        @endif

                                                        @php
                                                            $isDigitalProduct = ($item->product && ($item->product->product_type == 'digital' || $item->product->is_digital));
                                                            $isPaid = ($order->payment_status === 'paid' || in_array($order->order_status, ['delivered', 'completed']));
                                                        @endphp
                                                        @if($isPaid && $isDigitalProduct && $item->product->files->count() > 0)
                                                            <div class="mt-2 text-start">
                                                                <div class="fw-bold small text-success mb-1 ml-1"><i class="bi bi-download me-1"></i> Download Links:</div>
                                                                <div class="d-flex flex-wrap gap-2">
                                                                    @foreach($item->product->files as $file)
                                                                        <a href="{{ $file->file_path }}" target="_blank"
                                                                            class="btn btn-success btn-sm rounded-pill px-3 py-1"
                                                                            style="font-size: 0.75rem;">
                                                                            @if($file->file_type == 'link')
                                                                                <i class="bi bi-link-45deg me-1"></i> {{ $file->file_name ?: 'Access Link' }}
                                                                            @else
                                                                                <i class="bi bi-file-earmark-arrow-down me-1"></i> {{ $file->file_name ?: 'Download Asset' }}
                                                                            @endif
                                                                        </a>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif

                                                        {{-- Book Asset Access --}}
                                                        @php $bookAsset = $item->getFormatAsset(); @endphp
                                                        @if($isPaid && $bookAsset)
                                                            <div class="mt-2 text-start">
                                                                <div class="fw-bold small text-success mb-1 ml-1"><i class="bi bi-journal-check me-1"></i> {{ $item->selected_format }} Asset:</div>
                                                                <div class="d-flex flex-wrap gap-2">
                                                                    @if(isset($bookAsset->type) && $bookAsset->type === 'link')
                                                                        <a href="{{ $bookAsset->link }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                                            <i class="bi bi-link-45deg me-1"></i> Access Asset
                                                                        </a>
                                                                    @elseif(isset($bookAsset->file_url) && $bookAsset->file_url)
                                                                        <a href="{{ $bookAsset->file_url }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                                            <i class="bi bi-file-earmark-arrow-down me-1"></i> {{ $bookAsset->file_name ?: 'Download Asset' }}
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif

                                                        {{-- Subscription Access --}}
                                                        @if(in_array($order->order_status, ['delivered', 'completed']) && $item->product && $item->product->product_type == 'subscription')
                                                            <div class="mt-2 text-start">
                                                                @if(isset($item->product->custom_attributes['billing_cycle']))
                                                                    <div class="badge bg-soft-primary text-primary border border-primary-subtle rounded-pill px-2 py-0 mb-1"
                                                                        style="font-size: 0.65rem;">
                                                                        {{ ucfirst($item->product->custom_attributes['billing_cycle']) }}
                                                                    </div>
                                                                @endif
                                                                @if(isset($item->product->custom_attributes['analysis_url']))
                                                                    <div class="d-block mb-1">
                                                                        <a href="{{ $item->product->custom_attributes['analysis_url'] }}"
                                                                            target="_blank"
                                                                            class="btn btn-primary btn-sm rounded-pill px-2 py-0"
                                                                            style="font-size: 0.7rem;">
                                                                            <i class="bi bi-box-arrow-up-right me-1"></i> Analysis Tool
                                                                        </a>
                                                                    </div>
                                                                @endif

                                                                @if(isset($item->product->custom_attributes['plan_features']))
                                                                    <div class="mt-1 small">
                                                                        @foreach(array_slice(explode(',', $item->product->custom_attributes['plan_features']), 0, 3) as $feature)
                                                                            <div class="text-muted" style="font-size: 0.65rem; line-height: 1.2;">
                                                                                <i class="bi bi-check text-success"></i> {{ trim($feature) }}
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">{{ $item->quantity }}</td>
                                            <td class="text-end pe-4 align-middle">
                                                {{ $currentCurrency ?? '$' }}{{ number_format($item->line_total, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light border-top">
                                    <tr>
                                        <td colspan="2" class="ps-4 py-2">Subtotal</td>
                                        <td class="text-end pe-4 py-2">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price - $order->shipping_cost + $order->discount_total, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="ps-4 py-2">Shipping</td>
                                        <td class="text-end pe-4 py-2">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($order->shipping_cost, 2) }}
                                        </td>
                                    </tr>
                                    @if($order->discount_total > 0)
                                        <tr class="text-danger">
                                            <td colspan="2" class="ps-4 py-2">Discount</td>
                                            <td class="text-end pe-4 py-2">
                                                -{{ $currentCurrency ?? '$' }}{{ number_format($order->discount_total, 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr class="fw-bold fs-5">
                                        <td colspan="2" class="ps-4 py-3">Total</td>
                                        <td class="text-end pe-4 py-3 text-primary">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row g-4 text-start mb-5">
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <h6 class="fw-bold mb-3">Shipping Address</h6>
                            @if($order->shippingAddress)
                                <p class="mb-1 fw-medium">{{ $order->shippingAddress->name }}</p>
                                <p class="mb-1 text-muted">{{ $order->shippingAddress->line1 }}</p>
                                <p class="mb-1 text-muted">{{ $order->shippingAddress->city }},
                                    {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postcode }}
                                </p>
                                <p class="mb-0 text-muted">Phone: {{ $order->shippingAddress->phone }}</p>
                            @else
                                <p class="mb-0 text-muted">{{ $order->delivery_address }}</p>
                                @if($order->phone_number)
                                    <p class="mb-0 text-muted">Phone: {{ $order->phone_number }}</p>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <h6 class="fw-bold mb-3">Payment Info</h6>
                            <p class="mb-1 text-muted"><span class="fw-medium text-dark">Method:</span>
                                {{ strtoupper($order->payment_method) }}</p>
                            <p class="mb-1 text-muted"><span class="fw-medium text-dark">Status:</span>
                                <span
                                    class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                            @if($order->transaction_id)
                                <p class="mb-0 text-muted small"><span class="fw-medium text-dark">Transaction ID:</span>
                                    {{ $order->transaction_id }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-house-door me-2"></i>Back to Home
                    </a>
                    <a href="{{ route('order.invoice', $order->order_number) }}" class="btn btn-outline-primary px-4 py-2">
                        <i class="bi bi-download me-2"></i>Download Invoice
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-info px-4 py-2">
                        <i class="bi bi-list-ul me-2"></i>Order History
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-cart me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bi-check-circle-fill {
            font-size: 5rem;
        }

        .card {
            border-radius: 1rem;
        }

        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05rem;
        }
    </style>
@endsection