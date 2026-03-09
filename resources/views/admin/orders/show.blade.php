@extends('layouts.admin')

@section('admin-title', 'Order Details: #' . ($order->order_number ?? $order->id))

@section('admin-content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Order Items</span>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.orders.invoice.pdf', $order->id) }}" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-file-pdf me-1"></i>Download Invoice
                    </a>
                    <span class="badge bg-primary">#{{ $order->order_number ?? $order->id }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ strpos($item->product->image, 'http') === false ? asset('uploads/' . $item->product->image) : $item->product->image }}" alt="" style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-2">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold small">{{ $item->name ?? ($item->product->name ?? 'Product Deleted') }}</div>
                                            @if($item->variant)
                                                <div class="small text-muted">Variant: {{ $item->variant->name }}</div>
                                            @endif
                                            @if($item->selected_format)
                                                <div class="small text-info">
                                                    <i class="fas fa-book-open me-1"></i>Format: {{ $item->selected_format }}
                                                </div>
                                                @php $asset = $item->getFormatAsset(); @endphp
                                                @if($asset)
                                                    @if(isset($asset->type) && $asset->type === 'file' && isset($asset->file_url) && $asset->file_url)
                                                        <div class="mt-1">
                                                            <a href="{{ $asset->file_url }}" target="_blank" class="badge bg-success text-decoration-none">
                                                                <i class="fas fa-download me-1"></i> {{ $asset->file_name ?? 'Download Asset' }}
                                                            </a>
                                                        </div>
                                                    @elseif(isset($asset->type) && $asset->type === 'link' && isset($asset->link) && $asset->link)
                                                        <div class="mt-1">
                                                            <a href="{{ $asset->link }}" target="_blank" class="badge bg-info text-decoration-none">
                                                                <i class="fas fa-external-link-alt me-1"></i> External Link
                                                            </a>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $currentCurrency ?? '$' }}{{ number_format($item->unit_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end">Subtotal:</td>
                                <td class="text-end fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($order->items->sum('line_total'), 2) }}</td>
                            </tr>
                            @if($order->coupon_discount > 0)
                            <tr>
                                <td colspan="3" class="text-end text-danger">Discount:</td>
                                <td class="text-end text-danger">-{{ $currentCurrency ?? '$' }}{{ number_format($order->coupon_discount, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-end">Shipping:</td>
                                <td class="text-end fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($order->delivery_cost, 2) }}</td>
                            </tr>
                            @if($order->admin_bonus > 0)
                            <tr>
                                <td colspan="3" class="text-end text-success">Admin Bonus (to Seller):</td>
                                <td class="text-end text-success">+{{ $currentCurrency ?? '$' }}{{ number_format($order->admin_bonus, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="table-primary border-top">
                                <td colspan="3" class="text-end fw-bold">Grand Total:</td>
                                <td class="text-end fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-truck me-2"></i>Shipping Address</div>
                    <div class="card-body">
                        @if($order->shippingAddress)
                            <div class="fw-bold mb-1">{{ $order->shippingAddress->name }}</div>
                            <div class="small text-muted mb-1">{{ $order->shippingAddress->line1 }}</div>
                            <div class="small text-muted mb-1">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postcode }}</div>
                            <div class="small text-muted mb-1">{{ $order->shippingAddress->country }}</div>
                            <div class="small fw-bold mt-2"><i class="fas fa-phone me-1"></i> {{ $order->shippingAddress->phone }}</div>
                        @else
                            <div class="text-muted">{{ $order->delivery_address ?: 'No shipping address provided.' }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-credit-card me-2"></i>Payment Info</div>
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="text-muted small">Method:</span>
                            <span class="fw-bold ms-1">{{ strtoupper($order->payment_method) }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="text-muted small">Status:</span>
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}-subtle text-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} ms-1">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                        @if($order->deliveryOption)
                        <div class="mb-2">
                            <span class="text-muted small">Delivery Method:</span>
                            <span class="fw-bold ms-1">{{ $order->deliveryOption->title }}</span>
                        </div>
                        @endif
                        @if($order->transaction_id)
                        <div class="mb-2">
                            <span class="text-muted small">Transaction ID:</span>
                            <code class="ms-1">{{ $order->transaction_id }}</code>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Order Summary</div>
            <div class="card-body">
                @if($order->seller_id)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-1"></i>
                        This order belongs to a seller. Only the seller can update the order status.
                    </div>
                @else
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Order Status</label>
                        <select name="order_status" class="form-select border-primary-subtle">
                            @foreach(['pending', 'processing', 'shipped', 'delivered', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $order->order_status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Payment Status</label>
                        <select name="payment_status" class="form-select border-primary-subtle">
                            @foreach(['pending', 'paid', 'failed', 'refunded'] as $status)
                                <option value="{{ $status }}" {{ $order->payment_status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Add Bonus to Seller</div>
            <div class="card-body">
                @if($order->seller_id)
                    <form action="{{ route('admin.orders.add-bonus', $order->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">Bonus Amount ({{ $currentCurrency ?? '$' }})</label>
                            <input type="number" name="admin_bonus" step="0.01" min="0.01" class="form-control" placeholder="Enter amount">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Send Bonus</button>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">No seller associated with this order.</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Customer Info</div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $order->user->name ?? 'Guest Customer' }}</div>
                        <div class="small text-muted">{{ $order->user->email ?? 'N/A' }}</div>
                    </div>
                </div>
                <hr>
                <div class="small text-muted mb-1">Registered On: {{ $order->user ? $order->user->created_at->format('M d, Y') : 'N/A' }}</div>
                <div class="small text-muted">Total Orders: {{ $order->user ? $order->user->orders()->count() : 1 }}</div>
                
                <a href="{{ route('admin.users.index') }}?search={{ $order->user->email ?? '' }}" class="btn btn-sm btn-outline-info w-100 mt-3">View User Profile</a>
            </div>
        </div>
    </div>
</div>
@endsection
