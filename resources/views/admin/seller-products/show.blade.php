@extends('layouts.admin')

@section('admin-title', 'Product Details')

@section('admin-content')
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin.seller-products.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-2"></i>Back to Products
            </a>
            <h4 class="mb-0">{{ $product->name }}</h4>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Product Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i>Product Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="img-fluid rounded"
                                    style="width: 100%;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                    style="height: 300px;">
                                    <i class="fas fa-image fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="text-muted small">Product Name</label>
                                <div class="fw-bold fs-5">{{ $product->name }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">SKU</label>
                                    <div class="fw-bold">{{ $product->sku ?? 'N/A' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Category</label>
                                    <div class="fw-bold">{{ $product->category ?? 'N/A' }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Brand</label>
                                    <div class="fw-bold">{{ $product->brand ?? 'N/A' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Stock</label>
                                    <div>
                                        @if($product->stock > 10)
                                            <span class="badge bg-success">{{ $product->stock }} in stock</span>
                                        @elseif($product->stock > 0)
                                            <span class="badge bg-warning">{{ $product->stock }} (Low Stock)</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="text-muted small">Price</label>
                                    <div class="fw-bold fs-4 text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</div>
                                </div>
                                @if($product->discount_price)
                                    <div class="col-md-6">
                                        <label class="text-muted small">Discount Price</label>
                                        <div class="fw-bold fs-4 text-success">{{ $currentCurrency ?? '$' }}{{ number_format($product->discount_price, 2) }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($product->short_description)
                        <hr class="my-4">
                        <div>
                            <label class="text-muted small">Short Description</label>
                            <p>{{ $product->short_description }}</p>
                        </div>
                    @endif

                    @if($product->description)
                        <hr class="my-4">
                        <div>
                            <label class="text-muted small">Full Description</label>
                            <p>{{ $product->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sales Statistics (if available) -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Sales Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="mb-2">
                                <i class="fas fa-shopping-cart fa-2x text-primary mb-2"></i>
                            </div>
                            <div class="fw-bold fs-4">{{ $product->order_items_count ?? 0 }}</div>
                            <div class="text-muted small">Total Orders</div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-2">
                                <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
                            </div>
                            <div class="fw-bold fs-4">{{ $currentCurrency ?? '$' }}{{ number_format(($product->order_items_sum_line_total ?? 0), 2) }}
                            </div>
                            <div class="text-muted small">Total Revenue</div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-2">
                                <i class="fas fa-star fa-2x text-warning mb-2"></i>
                            </div>
                            <div class="fw-bold fs-4">{{ number_format($product->reviews_avg_rating ?? 0, 1) }}</div>
                            <div class="text-muted small">Average Rating</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Seller Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-store me-2"></i>Seller Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Shop Name</label>
                        <div class="fw-bold">{{ $product->seller->shop_name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Email</label>
                        <div>{{ $product->seller->email }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Phone</label>
                        <div>{{ $product->seller->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Commission Rate</label>
                        <div>
                            <span class="badge bg-info fs-6">{{ $product->seller->commission_rate }}%</span>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($product->seller->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-warning">{{ ucfirst($product->seller->status) }}</span>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <a href="{{ route('admin.sellers.show', $product->seller->id) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-eye me-2"></i>View Seller Details
                    </a>
                </div>
            </div>

            <!-- Commission Calculation -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Commission Breakdown</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Product Price</label>
                        <div class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Platform Commission
                            ({{ $product->seller->commission_rate }}%)</label>
                        <div class="fw-bold text-danger">
                            {{ $currentCurrency ?? '$' }}{{ number_format($product->price * $product->seller->commission_rate / 100, 2) }}
                        </div>
                    </div>
                    <hr>
                    <div class="mb-0">
                        <label class="text-muted small">Seller Earnings</label>
                        <div class="fw-bold fs-5 text-success">
                            {{ $currentCurrency ?? '$' }}{{ number_format($product->price * (1 - $product->seller->commission_rate / 100), 2) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Metadata -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Metadata</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="text-muted small">Created</label>
                        <div>{{ $product->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small">Last Updated</label>
                        <div>{{ $product->updated_at->format('M d, Y h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection