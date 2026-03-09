@extends('layouts.master')

@section('title', 'Order Details — ' . config('app.name'))

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('components.user-sidebar', ['tab' => 'orders'])
        </div>
        <div class="col-md-9">
            <div class="order-header d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Order #{{ $order->order_number }}</h4>
                <div class="header-actions d-flex gap-2">
                    <a href="{{ route('order.invoice', $order->order_number) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 action-btn">
                        <i class="bi bi-download me-1"></i>Invoice
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 action-btn">
                        <i class="bi bi-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <h6 class="text-muted small text-uppercase fw-bold mb-3">Order Status</h6>
                        <div class="d-flex align-items-center mb-2">
                             <div class="badge rounded-pill 
                                {{ $order->order_status === 'delivered' ? 'bg-success' : 
                                   ($order->order_status === 'pending' ? 'bg-warning text-dark' : 
                                   ($order->order_status === 'cancelled' ? 'bg-danger' : 'bg-info')) }} px-3 py-2 fs-6">
                                {{ ucfirst($order->order_status) }}
                            </div>
                        </div>
                        <p class="text-muted small mb-0">Placed on {{ $order->created_at->format('M d, Y') }} at {{ $order->created_at->format('h:i A') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <h6 class="text-muted small text-uppercase fw-bold mb-3">Shipping Strategy</h6>
                        <p class="fw-medium mb-1">Standard Shipping</p>
                        <p class="text-muted small mb-0">Delivery within 3-5 business days.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <h6 class="text-muted small text-uppercase fw-bold mb-3">Payment Info</h6>
                        <p class="fw-medium mb-1">Method: {{ strtoupper($order->payment_method) }}</p>
                        <p class="mb-0">
                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} rounded-pill px-3">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="mb-0 fw-bold">Order Items</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th class="text-center">Price</th>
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
                                                <a href="{{ route('product.show', $item->product->slug ?? $item->product->id) }}">
                                                    <img src="{{ $item->product->mainImage }}" alt="{{ $item->name }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                </a>
                                            @endif
                                            <div>
                                                @if($item->product)
                                                    <a href="{{ route('product.show', $item->product->slug ?? $item->product->id) }}" class="text-decoration-none text-dark">
                                                        <div class="fw-medium">{{ $item->name }}</div>
                                                    </a>
                                                @else
                                                    <div class="fw-medium text-dark">{{ $item->name }}</div>
                                                @endif
                                                @if($item->sku)
                                                    <small class="text-muted">SKU: {{ $item->sku }}</small>
                                                @endif

                                                @if(in_array($order->order_status, ['delivered', 'completed']) && $item->product && $item->product->product_type == 'digital' && $item->product->files->count() > 0)
                                                    <div class="mt-3">
                                                        <h6 class="small fw-bold text-success mb-2"><i class="bi bi-cloud-download me-1"></i> Digital Access:</h6>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            @foreach($item->product->files as $file)
                                                                <a href="{{ $file->file_path }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                                    @if($file->file_type == 'link')
                                                                        <i class="bi bi-link-45deg"></i> Open Link
                                                                    @else
                                                                        <i class="bi bi-download"></i> Download {{ $file->file_name }}
                                                                    @endif
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @elseif($item->product && $item->product->product_type == 'digital' && !in_array($order->order_status, ['delivered', 'completed']))
                                                    <div class="mt-2 small text-muted italic">
                                                        <i class="bi bi-lock me-1"></i> Digital files will be available after order is delivered.
                                                    </div>
                                                @endif

                                                {{-- Subscription Access --}}
                                                @if(in_array($order->order_status, ['delivered', 'completed']) && $item->product && $item->product->product_type == 'subscription')
                                                    <div class="mt-3">
                                                        <h6 class="small fw-bold text-primary mb-2"><i class="bi bi-shield-check me-1"></i> Subscription Active:</h6>
                                                        @if(isset($item->product->custom_attributes['billing_cycle']))
                                                            <div class="small text-muted mb-2">Cycle: {{ ucfirst($item->product->custom_attributes['billing_cycle']) }}</div>
                                                        @endif
                                                        @if(isset($item->product->custom_attributes['analysis_url']))
                                                            <a href="{{ $item->product->custom_attributes['analysis_url'] }}" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 py-1 mb-2" style="font-size: 0.75rem;">
                                                                <i class="bi bi-box-arrow-up-right me-1"></i> Access Analysis Tool
                                                            </a>
                                                        @endif
                                                        
                                                        @if(isset($item->product->custom_attributes['plan_features']))
                                                            <div class="mt-2">
                                                                <div class="small fw-bold text-muted mb-1">Included Features:</div>
                                                                <ul class="list-unstyled mb-0 mt-1">
                                                                    @foreach(explode(',', $item->product->custom_attributes['plan_features']) as $feature)
                                                                        <li class="small text-muted mb-1">
                                                                            <i class="bi bi-check-circle-fill text-primary me-2" style="font-size: 0.7rem;"></i>{{ trim($feature) }}
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @elseif($item->product && $item->product->product_type == 'subscription' && !in_array($order->order_status, ['delivered', 'completed']))
                                                    <div class="mt-2 small text-muted italic">
                                                        <i class="bi bi-lock me-1"></i> Subscription will be activated after order is confirmed.
                                                    </div>
                                                @endif

                                                {{-- Book Asset Access --}}
                                                @php $bookAsset = $item->getFormatAsset(); @endphp
                                                @if((in_array($order->order_status, ['delivered', 'completed']) || $order->payment_status === 'paid') && $bookAsset)
                                                    <div class="mt-3">
                                                        <h6 class="small fw-bold text-success mb-2"><i class="bi bi-journal-check me-1"></i> {{ $item->selected_format }} Asset:</h6>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            @if(isset($bookAsset->type) && $bookAsset->type === 'link')
                                                                <a href="{{ $bookAsset->link }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                                    <i class="bi bi-link-45deg"></i> Open Asset
                                                                </a>
                                                            @elseif(isset($bookAsset->file_url) && $bookAsset->file_url)
                                                                <a href="{{ $bookAsset->file_url }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                                    <i class="bi bi-download"></i> Download {{ $bookAsset->file_name ?: 'File' }}
                                                                </a>
                                                            @elseif(isset($bookAsset->link) && $bookAsset->link)
                                                                <a href="{{ $bookAsset->link }}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                                    <i class="bi bi-link-45deg"></i> Open Asset
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @elseif($bookAsset && !in_array($order->order_status, ['delivered', 'completed']) && $order->payment_status !== 'paid')
                                                    <div class="mt-2 small text-muted italic">
                                                        <i class="bi bi-lock me-1"></i> {{ $item->selected_format }} will be available after payment is confirmed.
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $currentCurrency ?? '$' }}{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end pe-4 fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light border-top">
                                <tr>
                                    <td colspan="3" class="ps-4 py-2">Subtotal</td>
                                    <td class="text-end pe-4 py-2">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price - $order->shipping_cost + $order->discount_total, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="ps-4 py-2">Shipping</td>
                                    <td class="text-end pe-4 py-2">{{ $currentCurrency ?? '$' }}{{ number_format($order->shipping_cost, 2) }}</td>
                                </tr>
                                @if($order->discount_total > 0)
                                <tr class="text-danger">
                                    <td colspan="3" class="ps-4 py-2">Discount</td>
                                    <td class="text-end pe-4 py-2">-{{ $currentCurrency ?? '$' }}{{ number_format($order->discount_total, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="fw-bold fs-5">
                                    <td colspan="3" class="ps-4 py-3 border-top-0">Total</td>
                                    <td class="text-end pe-4 py-3 border-top-0 text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Shipping Address</h6>
                        @if($order->shippingAddress)
                            <p class="mb-1 fw-bold">{{ $order->shippingAddress->name }}</p>
                            <p class="mb-1 text-muted">{{ $order->shippingAddress->line1 }}</p>
                            <p class="mb-1 text-muted">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postcode }}</p>
                            <p class="mb-0 text-muted"><i class="bi bi-telephone me-1"></i> {{ $order->shippingAddress->phone }}</p>
                        @else
                            <p class="mb-0 text-muted">{{ $order->delivery_address }}</p>
                            @if($order->phone_number)
                                <p class="mb-0 text-muted"><br><i class="bi bi-telephone me-1"></i> {{ $order->phone_number }}</p>
                            @endif
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Need Help?</h6>
                        <p class="text-muted small mb-3">If you have any questions or issues with your order, please don't hesitate to contact our support team.</p>
                        <div class="d-grid">
                            <a href="{{ route('contact') }}" class="btn btn-outline-primary rounded-pill">Contact Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-subtle { background-color: rgba(25, 135, 84, 0.1) !important; }
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.1) !important; }
    .text-warning { color: #856404 !important; }
    .table thead th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05rem;
        color: #64748b;
        border-top: none;
    }

    @media (max-width: 576px) {
        .order-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: var(--spacing-sm);
        }
        
        .header-actions {
            width: 100%;
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 10px !important;
        }
        
        .action-btn {
            width: 100%;
            padding-left: 5px !important;
            padding-right: 5px !important;
            font-size: 0.75rem !important;
            justify-content: center;
            display: flex;
            align-items: center;
        }

        .fs-5 {
            font-size: 1rem !important;
        }

        .card {
            padding: 1.5rem !important;
        }
    }
</style>
@endsection
