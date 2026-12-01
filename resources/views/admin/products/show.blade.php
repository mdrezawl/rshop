@extends('layouts.admin')

@section('admin-title', 'View Product: ' . $product->name)

@push('admin-styles')
    <style>
        .product-gallery {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        .main-image-container {
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            cursor: pointer;
            overflow: hidden;
        }

        .main-image-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .main-image-container:hover img {
            transform: scale(1.05);
        }

        .gallery-thumbs {
            display: flex;
            gap: 10px;
            padding: 15px;
            overflow-x: auto;
            border-top: 1px solid #eee;
        }

        .thumb-item {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            border: 2px solid transparent;
            cursor: pointer;
            object-fit: cover;
            transition: all 0.2s;
        }

        .thumb-item:hover,
        .thumb-item.active {
            border-color: #0d6efd;
            transform: translateY(-2px);
        }

        .tag-pill {
            background-color: #f0f2f5;
            color: #4b5563;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.8125rem;
            display: inline-flex;
            align-items: center;
            margin-bottom: 0.5rem;
            margin-right: 0.5rem;
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1rem;
            color: #111827;
            font-weight: 500;
        }

        .description-content {
            line-height: 1.6;
            color: #374151;
        }

        .description-content img {
            max-width: 100%;
            height: auto;
        }

        #imageViewModal .modal-content {
            background: transparent;
            border: none;
        }
    </style>
@endpush

@section('admin-content')
    <div class="container-fluid p-0">
        <!-- Header Actions -->
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Details</li>
                    </ol>
                </nav>
                <h4 class="mb-0 fw-bold">{{ $product->name }}</h4>
            </div>
            <div class="col-md-6 text-end">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit Product
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Visuals & Description -->
            <div class="col-lg-8">
                <!-- Gallery Card -->
                <div class="product-gallery mb-4 shadow-sm">
                    <div class="main-image-container"
                        onclick="openImageModal(document.getElementById('main-image-view').src)">
                        <img id="main-image-view" src="{{ $product->main_image }}" alt="{{ $product->name }}">
                    </div>
                    @if($product->images->count() > 0)
                        <div class="gallery-thumbs">
                            <img src="{{ $product->main_image }}" class="thumb-item active"
                                onclick="updateMainImage(this.src, this)" alt="Main">
                            @foreach($product->images as $image)
                                @if($image->image_url !== $product->image)
                                    <img src="{{ $image->image_url }}" class="thumb-item" onclick="updateMainImage(this.src, this)"
                                        alt="Thumbnail">
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Description Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Full Description</h5>
                    </div>
                    <div class="card-body">
                        @if($product->short_description)
                            <div class="mb-4 text-muted fst-italic border-start ps-3"
                                style="border-width: 4px !important; border-color: #0d6efd !important;">
                                {{ $product->short_description }}
                            </div>
                        @endif
                        <div class="description-content">
                            {!! $product->description ?: '<p class="text-muted">No detailed description provided.</p>' !!}
                        </div>
                    </div>
                </div>

                <!-- Variants Table (if any) -->
                @if($product->variants->count() > 0)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">Product Variants</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Variant</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>SKU</th>
                                            <th class="pe-4 text-center">Image</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->variants as $variant)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold">{{ $variant->name }}</div>
                                                    <div class="text-muted small">
                                                        @if($variant->color) <span
                                                            class="badge bg-light text-dark border me-1">Color:
                                                        {{ $variant->color }}</span> @endif
                                                        @if($variant->size) <span class="badge bg-light text-dark border">Size:
                                                        {{ $variant->size }}</span> @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($variant->discount_price)
                                                        <span
                                                            class="text-primary fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($variant->discount_price, 2) }}</span>
                                                        <div class="small text-muted text-decoration-line-through">
                                                            {{ $currentCurrency ?? '$' }}{{ number_format($variant->price, 2) }}</div>
                                                    @else
                                                        <span
                                                            class="fw-bold">{{ $currentCurrency ?? '$' }}{{ number_format($variant->price, 2) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $variant->stock > 10 ? 'success' : ($variant->stock > 0 ? 'warning' : 'danger') }}-subtle text-{{ $variant->stock > 10 ? 'success' : ($variant->stock > 0 ? 'warning' : 'danger') }} border border-{{ $variant->stock > 10 ? 'success' : ($variant->stock > 0 ? 'warning' : 'danger') }}">
                                                        {{ $variant->stock }} in stock
                                                    </span>
                                                </td>
                                                <td><code>{{ $variant->sku ?: 'N/A' }}</code></td>
                                                <td class="pe-4 text-center">
                                                    @if($variant->image)
                                                        <img src="{{ $variant->image }}" class="rounded shadow-sm"
                                                            style="width: 40px; height: 40px; object-fit: cover; cursor: pointer;"
                                                            onclick="openImageModal(this.src)">
                                                    @else
                                                        <span class="text-muted small">N/A</span>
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

                <!-- Attributes List -->
                @if($product->attributes->count() > 0)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">Specifications & Attributes</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($product->attributes as $attr)
                                    <div class="col-md-6 mb-3">
                                        <div class="p-3 bg-light rounded border-start border-4 border-primary">
                                            <div class="info-label">{{ $attr->attr_name }}</div>
                                            <div class="info-value">{{ $attr->attr_value }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Side: Details & Stats -->
            <div class="col-lg-4">
                <!-- Status & Price Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span
                                class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}-subtle text-{{ $product->status === 'active' ? 'success' : 'secondary' }} px-3 py-2 border border-{{ $product->status === 'active' ? 'success' : 'secondary' }}">
                                <i class="fas fa-circle ms-1 small me-2"></i> {{ ucfirst($product->status ?: 'Active') }}
                            </span>
                            <span class="text-muted small">ID: #{{ $product->id }}</span>
                        </div>

                        <div class="mb-4">
                            <div class="info-label">Current Pricing</div>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="mb-0 fw-bold text-primary">
                                    {{ $currentCurrency ?? '$' }}{{ number_format($product->final_price, 2) }}
                                </h2>
                                @if($product->discount_price)
                                    <span class="text-muted text-decoration-line-through">
                                        {{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}
                                    </span>
                                @endif
                            </div>
                            @if($product->discount_percentage > 0)
                                <span class="badge bg-danger">SAVE {{ $product->discount_percentage }}%</span>
                            @endif
                        </div>

                        <hr class="my-3 opacity-50">

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="info-label">Inventory</div>
                                <div class="info-value">
                                    <i class="fas fa-boxes me-1 text-muted"></i> {{ $product->stock ?? 0 }}
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">SKU</div>
                                <div class="info-value"><code>{{ $product->sku ?: 'N/A' }}</code></div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Type</div>
                                <div class="info-value text-capitalize">
                                    {{ str_replace('_', ' ', $product->product_type ?: 'simple') }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Brand</div>
                                <div class="info-value">{{ $product->brand ?: 'Generic' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logistics / Details -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Logistics & Origin</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label">Seller / Vendor</div>
                            <div class="d-flex align-items-center mt-1">
                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                                    style="width: 32px; height: 32px;">
                                    <i class="fas fa-store small"></i>
                                </div>
                                <div class="info-value">{{ $product->seller->shop_name ?? get_site_name() . ' Official' }}</div>
                            </div>
                        </div>

                        @if($product->weight || $product->length)
                            <div class="row mt-3">
                                <div class="col-6 mb-3">
                                    <div class="info-label">Weight</div>
                                    <div class="info-value">{{ $product->weight ?: '0' }} kg</div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="info-label">Dimensions</div>
                                    <div class="info-value small">
                                        {{ $product->length }}x{{ $product->width }}x{{ $product->height }} cm
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-2">
                            <div class="info-label">Categories</div>
                            <div class="mt-1">
                                @forelse($product->categories as $category)
                                    <span class="badge bg-primary-subtle text-primary mb-1">{{ $category->name }}</span>
                                @empty
                                    <span class="text-muted small">No category assigned</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tags & Keywords -->
                <div class="card mb-4 shadow-sm text-center">
                    <div class="card-body pb-2">
                        <div class="info-label mb-2">Product Tags & Keywords</div>
                        <div class="d-flex flex-wrap justify-content-center">
                            @php
                                $allTags = is_array($product->tags) ? $product->tags : [];
                                if ($product->meta_keywords) {
                                    $allTags = array_merge($allTags, explode(',', $product->meta_keywords));
                                }
                                $allTags = array_unique(array_filter(array_map('trim', $allTags)));
                            @endphp

                            @forelse($allTags as $tag)
                                <span class="tag-pill">{{ $tag }}</span>
                            @empty
                                <div class="py-2 text-muted small">No tags defined</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- SEO Snippet -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-search me-2 text-primary"></i>SEO Preview</h6>
                    </div>
                    <div class="card-body">
                        <div class="p-3 border rounded bg-white shadow-sm">
                            <div class="text-primary fw-bold text-truncate" style="font-size: 1.1rem;">
                                {{ $product->meta_title ?: $product->name }}
                            </div>
                            <div class="text-success small mb-1">
                                {{ config('app.url') }}/product/{{ $product->slug }}
                            </div>
                            <div class="text-muted small">
                                {{ Str::limit($product->meta_description ?: strip_tags($product->description), 160) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-body p-0 text-center position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow"
                        data-bs-dismiss="modal" aria-label="Close"
                        style="z-index: 1070; background-color: white; opacity: 1; padding: 0.5rem;"></button>
                    <img id="modal-image-view" src="" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('admin-scripts')
    <script>
        function updateMainImage(src, thumb) {
            document.getElementById('main-image-view').src = src;

            // Update active state
            document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
            thumb.classList.add('active');
        }

        function openImageModal(src) {
            document.getElementById('modal-image-view').src = src;
            const modal = new bootstrap.Modal(document.getElementById('imageViewModal'));
            modal.show();
        }
    </script>
@endpush