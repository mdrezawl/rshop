@extends('layouts.admin')

@section('admin-title', 'Manage Orders')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Order List</span>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" name="search" class="form-control" placeholder="Search Order # or Name..."
                            value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-danger">Clear</a>
                    @endif
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <!-- Bulk Action Form -->
            <form action="{{ route('admin.orders.bulk-action') }}" method="POST" id="bulkActionForm">
                @csrf
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom bg-light">
                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                        </div>
                        <small class="text-muted">Select All</small>
                    </div>
                    <div class="d-flex gap-2">
                        <select name="action" class="form-select form-select-sm" style="width: 200px;" required>
                            <option value="">Bulk Actions</option>
                            <option value="status_processing">Mark as Processing</option>
                            <option value="status_shipped">Mark as Shipped</option>
                            <option value="status_delivered">Mark as Delivered</option>
                            <option value="status_cancelled">Mark as Cancelled</option>
                            <option value="delete">Delete Orders</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-dark"
                            onclick="return confirm('Are you sure you want to perform this action on selected orders?')">Apply</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 40px;"></th>
                                <th style="width: 60px;">Img</th>
                                <th>Order ID</th>
                                <th>Items</th>
                                <th>Seller</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <div class="form-check m-0">
                                            <input class="form-check-input order-checkbox" type="checkbox" name="order_ids[]"
                                                value="{{ $order->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $firstItem = $order->items->first();
                                            $imgSrc = null;
                                            if ($firstItem && $firstItem->product && $firstItem->product->image) {
                                                $imgSrc = str_starts_with($firstItem->product->image, 'http') ? $firstItem->product->image : asset('uploads/' . $firstItem->product->image);
                                            }
                                        @endphp

                                        @if($imgSrc)
                                            <img src="{{ $imgSrc }}" alt="Product" class="rounded border"
                                                style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted"
                                                style="width: 40px; height: 40px;">
                                                <i class="fas fa-box"></i>
                                            </div>
                                        @endif

                                        @if($order->items->count() > 1)
                                            <span class="badge bg-dark rounded-pill position-absolute"
                                                style="font-size: 0.6rem; margin-left: -10px; margin-top: -5px;">+{{ $order->items->count() - 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold text-primary">#{{ $order->order_number ?? $order->id }}</span>
                                    </td>
                                    <td>
                                        <div class="small text-truncate" style="max-width: 180px;"
                                            title="{{ $firstItem ? $firstItem->name : '' }}">
                                            {{ $firstItem ? Str::limit($firstItem->name, 30) : 'No items' }}
                                        </div>
                                        @if($order->items->count() > 1)
                                            <div class="small text-muted">+{{ $order->items->count() - 1 }} others</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                                style="width: 32px; height: 32px;">
                                                <i class="fas fa-store text-muted"></i>
                                            </div>
                                            <div>
                                                @if($order->seller)
                                                    <div class="fw-semibold">{{ $order->seller->shop_name ?? $order->seller->name }}
                                                    </div>
                                                    <div class="small text-muted text-nowrap">ID: #{{ $order->seller->id }}</div>
                                                @else
                                                    <div class="fw-semibold text-info">Admin</div>
                                                    <div class="small text-muted text-nowrap">Official Store</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}
                                        </div>
                                        <div class="small text-muted">{{ $order->items_count ?? $order->items()->count() }}
                                            items
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match ($order->order_status) {
                                                'pending' => 'warning',
                                                'processing' => 'info',
                                                'shipped' => 'primary',
                                                'delivered', 'completed' => 'success',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge-status bg-{{ $statusClass }}-subtle text-{{ $statusClass }}">
                                            <i class="fas fa-circle me-1 small"></i>
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}-subtle text-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small">{{ $order->created_at->format('M d, Y') }}</div>
                                        <div class="small text-muted">{{ $order->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="if(confirm('Delete this order?')) { document.getElementById('delete-{{ $order->id }}').submit(); }">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <!-- Hidden delete forms for individual actions -->
            @foreach($orders as $order)
                <form id="delete-{{ $order->id }}" action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                    style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>

        @push('admin-scripts')
            <script>
                document.getElementById('selectAll').addEventListener('change', function () {
                    const checkboxes = document.querySelectorAll('.order-checkbox');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            </script>
        @endpush
        @if($orders->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $orders->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection