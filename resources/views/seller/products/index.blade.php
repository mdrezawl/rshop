@extends('layouts.seller')

@section('title', 'My Products')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">My Product List</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('seller.products.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus me-2"></i>Add New Product
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Bulk Actions Bar -->
                <div class="p-3 border-bottom bg-light" id="bulkActionsBar" style="display: none;">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <span class="fw-semibold">
                                <span id="selectedCount">0</span> product(s) selected
                            </span>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="bulkDelete()">
                                    <i class="fas fa-trash me-1"></i>Delete Selected
                                </button>
                                <!-- Potentially add more bulk actions later -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 40px;" class="ps-3">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td class="ps-3">
                                        <input type="checkbox" class="form-check-input product-checkbox" 
                                            value="{{ $product->id }}" onchange="updateBulkActions()">
                                    </td>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ $product->image }}" alt=""
                                                style="width: 50px; height: 50px; object-fit: cover;" class="rounded border">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center border"
                                                style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $product->name }}</div>
                                        <div class="small text-muted">SKU: {{ $product->sku ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $product->category ?? 'Uncategorized' }}</span>
                                    </td>
                                    <td>
                                        @if($product->discount_price)
                                            <span class="fw-bold text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($product->discount_price, 2) }}</span>
                                            <div class="small text-muted text-decoration-line-through">
                                                {{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</div>
                                        @else
                                            <span class="fw-bold text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $product->stock > 10 ? 'success-subtle text-success' : ($product->stock > 0 ? 'warning-subtle text-warning' : 'danger-subtle text-danger') }} border px-2 py-1">
                                            {{ $product->stock }} in stock
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ ($product->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($product->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group shadow-sm">
                                            <a href="{{ route('seller.products.show', $product->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('seller.products.edit', $product->id) }}"
                                                class="btn btn-sm btn-outline-info" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="if(confirm('Are you sure you want to delete this product?')) { document.getElementById('delete-product-{{ $product->id }}').submit(); }">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-product-{{ $product->id }}" action="{{ route('seller.products.destroy', $product->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-box-open fa-3x mb-3 text-secondary"></i>
                                        <p class="mb-0">No products found. Start by adding one!</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($products->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    {{ $products->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('seller-scripts')
<script>
    // Select All functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.product-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkActions();
    });

    // Update bulk actions bar visibility and count
    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.product-checkbox:checked');
        const count = checkboxes.length;
        const bulkBar = document.getElementById('bulkActionsBar');
        const countSpan = document.getElementById('selectedCount');
        
        if (count > 0) {
            bulkBar.style.display = 'block';
            countSpan.textContent = count;
        } else {
            bulkBar.style.display = 'none';
        }
        
        // Update select all checkbox state
        const allCheckboxes = document.querySelectorAll('.product-checkbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = count === allCheckboxes.length && count > 0;
        }
    }

    // Get selected product IDs
    function getSelectedIds() {
        const checkboxes = document.querySelectorAll('.product-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }

    // Bulk Delete
    function bulkDelete() {
        const ids = getSelectedIds();
        if (ids.length === 0) return;
        
        if (!confirm(`Are you sure you want to delete ${ids.length} product(s)?`)) {
            return;
        }
        
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        // Needs a bulk delete route specifically for sellers if desired, 
        // fallback to individual loop or build the route. 
        // For now, let's assume we might need to add this route or just use individual delete calls.
        // Actually, let's just make it call a dedicated bulk route that we'll add to ProductController.
        form.action = '{{ route("seller.products.bulk-delete") }}';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'ids';
        idsInput.value = JSON.stringify(ids);
        form.appendChild(idsInput);
        
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endpush