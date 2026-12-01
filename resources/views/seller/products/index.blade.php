@extends('layouts.seller')

@section('title', 'My Products')

@section('content')
    <style>
        .dashboard-main {
            width: 100%;
            flex-grow: 1;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table th {
            padding: 1.25rem 1rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .custom-table td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .product-img-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            overflow: hidden;
            background: #f8fafc;
            flex-shrink: 0;
            border: 1px solid #e2e8f0;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .status-pill {
            padding: 0.4rem 1rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .uppercase {
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        @media (max-width: 991.98px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1.5rem;
            }

            .card-header div:last-child {
                width: 100%;
            }

            .card-header .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 767.98px) {
            .table-responsive {
                border: none;
                padding: 0.75rem;
                background: #f8fafc;
            }

            .custom-table, .custom-table thead, .custom-table tbody, .custom-table th, .custom-table td, .custom-table tr {
                display: block;
            }

            .custom-table thead {
                display: none;
            }

            .custom-table tr {
                background: #fff;
                border-radius: 24px;
                padding: 1.5rem;
                margin-bottom: 1.5rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
                border: 1px solid rgba(226, 232, 240, 0.8);
                position: relative;
                overflow: hidden;
            }

            .custom-table td {
                padding: 0.85rem 0;
                border-bottom: 1px solid #f1f5f9;
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
            }

            /* Checkbox positioning */
            .custom-table td:first-child {
                position: absolute;
                top: 1.5rem;
                right: 1.5rem;
                border: none;
                padding: 0;
                z-index: 10;
                width: auto;
            }

            /* Information (Image + Text) */
            .custom-table td:nth-child(2) {
                display: block;
                text-align: left;
                padding-top: 0;
                padding-bottom: 1.25rem;
                border-bottom: 2px solid #f8fafc;
                margin-bottom: 0.5rem;
                width: 100%;
            }

            .custom-table td:nth-child(2) .d-flex {
                flex-direction: row !important;
                align-items: center !important;
                gap: 1.25rem !important;
                width: 100%;
            }

            .custom-table td:nth-child(2) .product-img-wrapper {
                width: 70px !important;
                height: 70px !important;
                border-radius: 16px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            }

            .custom-table td:nth-child(2) .fw-bold.text-dark {
                font-size: 1rem !important;
                max-width: 180px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .custom-table td:last-child {
                border-bottom: none;
                padding-bottom: 0;
                margin-top: 0.75rem;
            }

            .custom-table td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #a0aec0;
                font-size: 0.65rem;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                text-align: left;
            }

            .custom-table td[data-label="Information"]::before,
            .custom-table td[data-label="Select"]::before {
                display: none;
            }

            .progress {
                width: 100px !important;
            }
            
            .status-pill {
                padding: 0.35rem 0.75rem;
                font-size: 0.7rem;
            }
        }
    </style>
    <div class="dashboard-main">
        <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeIn">
            <div class="card-header bg-white py-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div>
                    <h4 class="mb-1 fw-bold text-dark">Inventory Management</h4>
                    <p class="text-muted small mb-0">Manage your product catalog and stock levels.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('seller.dashboard.export') }}" class="btn btn-outline-success px-3 shadow-sm">
                        <i class="fas fa-file-export me-2"></i>Export
                    </a>
                    <button type="button" class="btn btn-outline-primary px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                        <i class="fas fa-file-import me-2"></i>Import
                    </button>
                    <a href="{{ route('seller.products.create') }}" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-plus-circle me-2"></i>New Product
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Bulk Actions Bar -->
                <div class="p-3 border-top border-bottom bg-light shadow-sm" id="bulkActionsBar" style="display: none;">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <span class="badge bg-primary rounded-pill px-3 py-2 me-2" id="selectedCount">0</span>
                                <span class="fw-bold text-dark small uppercase">Products Selected</span>
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-sm btn-danger px-3 shadow-sm" onclick="bulkDelete()">
                                    <i class="fas fa-trash-alt me-2"></i>Delete Selection
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="overflow: visible;">
                    <table class="custom-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="px-4">
                                    <div class="form-check">
                                        <input type="checkbox" id="selectAll" class="form-check-input border-secondary-subtle">
                                    </div>
                                </th>
                                <th class="text-muted small uppercase fw-bold">Information</th>
                                <th class="text-muted small uppercase fw-bold">Stock Status</th>
                                <th class="text-muted small uppercase fw-bold">Pricing</th>
                                <th class="text-muted small uppercase fw-bold">Visibility</th>
                                <th class="text-end px-4 text-muted small uppercase fw-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td class="px-4" data-label="Select">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input product-checkbox border-secondary-subtle" 
                                                value="{{ $product->id }}" onchange="updateBulkActions()">
                                        </div>
                                    </td>
                                    <td data-label="Information">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="product-img-wrapper border shadow-sm">
                                                @if($product->image)
                                                    <img src="{{ $product->image }}" alt="">
                                                @else
                                                    <img src="https://motobros.com/wp-content/uploads/2024/09/no-image.jpeg" alt="No Image">
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark fs-6">{{ $product->name }}</div>
                                                <div class="d-flex gap-2 align-items-center mt-1">
                                                    <span class="badge bg-light text-secondary border small">{{ $product->category ?? 'General' }}</span>
                                                    <span class="text-muted small">SKU: {{ $product->sku ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Stock Status">
                                        <div class="d-flex flex-column">
                                            <div class="fw-bold @if($product->stock < 10) text-danger @else text-success @endif">
                                                {{ $product->stock }} in stock
                                            </div>
                                            <div class="progress mt-1" style="height: 4px; width: 80px;">
                                                <div class="progress-bar @if($product->stock < 10) bg-danger @else bg-success @endif" 
                                                     role="progressbar" style="width: {{ min(($product->stock / 50) * 100, 100) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Pricing">
                                        @if($product->discount_price)
                                            <div class="fw-bold text-dark fs-5">{{ $currentCurrency ?? '$' }}{{ number_format($product->discount_price, 2) }}</div>
                                            <span class="text-muted text-decoration-line-through small">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</span>
                                        @else
                                            <div class="fw-bold text-dark fs-5">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</div>
                                        @endif
                                    </td>
                                    <td data-label="Visibility">
                                        <span class="status-pill @if(($product->status ?? 'active') === 'active') bg-success-subtle text-success @else bg-secondary-subtle text-secondary @endif">
                                            {{ $product->status ?? 'active' }}
                                        </span>
                                    </td>
                                    <td class="text-end px-4" data-label="Actions">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm rounded-circle shadow-sm p-0 d-flex align-items-center justify-content-center" 
                                                    style="width: 32px; height: 32px;" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 rounded-3">
                                                <li>
                                                    <a class="dropdown-item rounded-2" href="{{ route('seller.products.show', $product->id) }}">
                                                        <i class="fas fa-eye me-2 text-primary"></i>View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-2" href="{{ route('seller.products.edit', $product->id) }}">
                                                        <i class="fas fa-edit me-2 text-info"></i>Edit Product
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item rounded-2 text-danger" 
                                                            onclick="if(confirm('Are you sure? This cannot be undone.')) { document.getElementById('delete-product-{{ $product->id }}').submit(); }">
                                                        <i class="fas fa-trash-alt me-2"></i>Delete Product
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                        <form id="delete-product-{{ $product->id }}" action="{{ route('seller.products.destroy', $product->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-box-open text-muted opacity-50 mb-3" style="font-size: 6rem;"></i>
                                        <h5 class="text-muted fw-bold">Inventory is empty</h5>
                                        <p class="text-muted small mb-4">Start showcasing your products to millions of customers.</p>
                                        <a href="{{ route('seller.products.create') }}" class="btn btn-primary px-4">
                                            <i class="fas fa-plus me-2"></i>Add First Product
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($products->hasPages())
                <div class="card-footer bg-white border-top-0 py-4 d-flex justify-content-center">
                    {{ $products->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Import CSV Modal -->
    <div class="modal fade" id="importCsvModal" tabindex="-1" aria-labelledby="importCsvModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('seller.products.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="importCsvModalLabel">Import Products</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Upload CSV File</label>
                            <input class="form-control" type="file" id="csv_file" name="csv_file" accept=".csv" required>
                            <small class="form-text text-muted">The CSV file must contain at minimum: name, price, description, category. Other columns will be imported if available.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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