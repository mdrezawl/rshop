@extends('layouts.seller')

@section('title', 'Product Details - ' . $product->name)

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('seller.products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">{{ Str::limit($product->name, 30) }}</li>
                    </ol>
                </nav>
                <h3 class="fw-bold mb-0 mt-2">Product Details</h3>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('seller.products.edit', $product->id) }}"
                    class="btn btn-primary shadow-sm d-flex align-items-center">
                    <i class="fas fa-edit me-2"></i> Edit Product
                </a>
                <a href="{{ route('product.show', $product->slug) }}" target="_blank"
                    class="btn btn-outline-primary shadow-sm d-flex align-items-center">
                    <i class="fas fa-external-link-alt me-2"></i> View on Site
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Main Info -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <div class="position-relative h-100 min-vh-20 bg-light rounded-start overflow-hidden">
                                    <img src="{{ $product->image ?? asset('assets/images/no-image.png') }}"
                                        class="img-fluid w-100 h-100 object-fit-cover" alt="{{ $product->name }}"
                                        style="min-height: 300px;">
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <span
                                            class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }} px-3 py-2 rounded-pill">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7 p-4">
                                <div class="mb-2">
                                    <span
                                        class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ ucfirst($product->product_type) }}</span>
                                    <span class="text-muted ms-2 small">SKU: {{ $product->sku ?? 'N/A' }}</span>
                                </div>
                                <h2 class="fw-bold mb-3">{{ $product->name }}</h2>
                                <p class="text-muted mb-4">{{ $product->short_description }}</p>

                                <div class="row g-3 mb-4">
                                    <div class="col-6 col-sm-4">
                                        <div class="p-3 bg-light rounded-3">
                                            <div class="small text-muted mb-1">Price</div>
                                            <div class="h4 fw-bold mb-0 text-primary">
                                                {{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}
                                            </div>
                                            @if($product->discount_price)
                                                <div class="small text-decoration-line-through text-muted">
                                                    {{ $currentCurrency ?? '$' }}{{ number_format($product->discount_price, 2) }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-4">
                                        <div class="p-3 bg-light rounded-3">
                                            <div class="small text-muted mb-1">Inventory</div>
                                            <div
                                                class="h4 fw-bold mb-0 {{ $product->stock <= 5 ? 'text-danger' : 'text-dark' }}">
                                                {{ $product->stock }}
                                            </div>
                                            <div class="small text-muted">Items In Stock</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="p-3 bg-light rounded-3">
                                            <div class="small text-muted mb-1">Sales</div>
                                            <div class="h4 fw-bold mb-0 text-dark">0</div>
                                            <div class="small text-muted">Total Units Sold</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Detailed Description</h5>
                    </div>
                    <div class="card-body">
                        <div class="product-description">
                            {!! $product->description ?? '<p class="text-muted italic">No full description provided.</p>' !!}
                        </div>
                    </div>
                </div>

                <!-- Variations if any -->
                @if($product->variants->count() > 0)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Product Variations</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Variant</th>
                                            <th>Color/Size</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th class="pe-4 text-end">Image</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->variants as $variant)
                                            <tr>
                                                <td class="ps-4 fw-medium">{{ $variant->name }}</td>
                                                <td>
                                                    @if($variant->color)
                                                        <span class="d-inline-block rounded-circle border shadow-sm"
                                                            style="width: 15px; height: 15px; background: {{ $variant->color }}"></span>
                                                    @endif
                                                    {{ $variant->size }}
                                                </td>
                                                <td class="fw-bold text-primary">
                                                    {{ $currentCurrency ?? '$' }}{{ number_format($variant->price, 2) }}
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge {{ $variant->stock <= 2 ? 'bg-danger' : 'bg-light text-dark' }} border">
                                                        {{ $variant->stock }} in stock
                                                    </span>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    @if($variant->image)
                                                        <img src="{{ $variant->image }}" class="rounded shadow-sm" width="40"
                                                            height="40" style="object-fit: cover;">
                                                    @else
                                                        <span class="text-muted small">None</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Attributes -->
                @if($product->attributes->count() > 0)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Specifications</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                @foreach($product->attributes as $attr)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="small text-muted mb-1">{{ $attr->attr_name }}</div>
                                        <div class="fw-medium">{{ $attr->attr_value }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <!-- Organization -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Category & Tags</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="small text-muted d-block mb-2">Primary Category</label>
                            @foreach($product->categories as $category)
                                <span
                                    class="badge bg-primary text-white rounded-pill px-3 py-2 mb-1">{{ $category->name }}</span>
                            @endforeach
                        </div>
                        <div class="mb-0">
                            <label class="small text-muted d-block mb-2">Product Tags</label>
                            <div class="d-flex flex-wrap gap-2">
                                @if($product->tags && is_array($product->tags))
                                    @foreach($product->tags as $tag)
                                        <span
                                            class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-normal">{{ $tag }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted small italic">No tags added.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gallery -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Media Gallery</h5>
                        <span class="badge bg-primary rounded-pill">{{ $product->images->count() }}</span>
                    </div>
                    <div class="card-body">
                        @if($product->images->count() > 0)
                            <div class="row g-2">
                                @foreach($product->images as $img)
                                    <div class="col-4">
                                        <a href="{{ $img->image_url }}" target="_blank">
                                            <img src="{{ $img->image_url }}" class="img-fluid rounded border shadow-sm"
                                                alt="Gallery">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 bg-light rounded-3">
                                <i class="fas fa-images text-muted fa-2x mb-2"></i>
                                <p class="text-muted small mb-0">No gallery images.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- SEO Preview -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">SEO Preview</h5>
                    </div>
                    <div class="card-body">
                        <div class="seo-snippet p-2 border rounded bg-light">
                            <div class="text-primary fw-medium" style="font-size: 1.1rem; line-height: 1.2;">
                                {{ $product->meta_title ?: $product->name }}
                            </div>
                            <div class="text-success small my-1">
                                {{ config('app.url') }}/product/{{ $product->slug }}
                            </div>
                            <div class="text-muted small"
                                style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $product->meta_description ?: Str::limit(strip_tags($product->description), 160) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .object-fit-cover {
            object-fit: cover;
        }

        .product-description img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 10px 0;
        }

        .min-vh-20 {
            min-height: 200px;
        }

        .dashed-border {
            border: 2px dashed #dee2e6;
        }
    </style>
@endsection