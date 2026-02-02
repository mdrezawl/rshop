@extends('layouts.admin')

@section('admin-title', 'Seller Products')

@section('admin-content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Seller Products Management</h4>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Total Products</div>
                        <div class="stat-value">{{ $stats['total_products'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Active Sellers</div>
                        <div class="stat-value">{{ $stats['total_sellers'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-label">Low Stock</div>
                        <div class="stat-value">{{ $stats['low_stock'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.seller-products.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Filter by Seller</label>
                    <select name="seller_id" class="form-select">
                        <option value="">All Sellers</option>
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                {{ $seller->shop_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Search Products</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by product name..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-body">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->image)
                                                <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                                    style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                                    class="me-3">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center me-3"
                                                    style="width: 50px; height: 50px; border-radius: 8px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ Str::limit($product->name, 40) }}</div>
                                                <small class="text-muted">SKU: {{ $product->sku ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $product->seller->shop_name }}</div>
                                        <small class="text-muted">{{ $product->seller->email }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</div>
                                        @if($product->discount_price)
                                            <small class="text-success">
                                                <del class="text-muted">{{ $currentCurrency ?? '$' }}{{ number_format($product->discount_price, 2) }}</del>
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($product->stock > 10)
                                            <span class="badge bg-success">{{ $product->stock }}</span>
                                        @elseif($product->stock > 0)
                                            <span class="badge bg-warning">{{ $product->stock }}</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $product->seller->commission_rate }}%</span>
                                    </td>
                                    <td>
                                        @if($product->is_active ?? true)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.seller-products.show', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-boxes fa-4x text-muted mb-3"></i>
                    <h5>No Products Found</h5>
                    <p class="text-muted">
                        @if(request('seller_id') || request('search'))
                            No products match your filters.
                        @else
                            No seller products have been added yet.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection