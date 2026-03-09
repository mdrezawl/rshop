@extends('layouts.seller')

@push('styles')
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor.note-frame {
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            overflow: hidden;
        }

        .gallery-preview-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-preview-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .gallery-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(220, 38, 38, 0.9);
            color: white;
            border-radius: 8px;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            border: none;
            backdrop-filter: blur(4px);
            z-index: 2;
        }

        .tags-input-container {
            border: 1px solid #e5e7eb;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            background-color: #f9fafb;
            min-height: 50px;
            transition: all 0.2s ease;
        }

        .tags-input-container:focus-within {
            border-color: #667eea;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .tag-pill {
            background: #667eea;
            color: white;
            padding: 0.4rem 0.85rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(102, 126, 234, 0.2);
            border: none;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .tag-pill .remove-tag {
            cursor: pointer;
            opacity: 0.7;
            font-size: 1.2rem;
            line-height: 1;
        }

        .tag-pill .remove-tag:hover {
            opacity: 1;
        }

        .tags-input-field {
            border: none !important;
            outline: none !important;
            flex-grow: 1;
            min-width: 200px;
            background: transparent !important;
            padding: 0.25rem 0;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .image-uploader-placeholder {
            border: 2px dashed #e5e7eb;
            background: #f9fafb;
            transition: all 0.3s ease;
        }

        .image-uploader-placeholder:hover {
            border-color: #667eea;
            background: #f3f4f6;
        }
    </style>
@endpush

@section('title', 'Edit Product - ' . $product->name)

@section('content')
    <div class="dashboard-main pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
            <div>
                <h3 class="fw-bold text-dark mb-1">Edit Product Listing</h3>
                <p class="text-muted small mb-0">Update your product details and maintain your store inventory.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('seller.products.index') }}" class="btn btn-light border px-4 rounded-pill">
                    <i class="fas fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>

        <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
            id="productForm">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Basic Information Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="fas fa-info-circle me-3 text-primary"></i>General Details
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted uppercase">Product Title *</label>
                                <input type="text" name="name" class="form-control py-2 @error('name') is-invalid @enderror"
                                    value="{{ old('name', $product->name) }}" placeholder="Enter a descriptive product name"
                                    required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted uppercase">Short Summary</label>
                                <textarea name="short_description" class="form-control" rows="2"
                                    placeholder="Brief overview for search snippets">{{ old('short_description', $product->short_description) }}</textarea>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold text-muted uppercase">Full Description</label>
                                <textarea name="description" id="full_description" class="form-control"
                                    rows="10">{{ old('description', $product->description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Classification Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        style="animation-delay: 0.1s;">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="fas fa-layer-group me-3 text-primary"></i>Classification
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">Product
                                        Architecture</label>
                                    <select name="product_type" id="product_type" class="form-select py-2"
                                        onchange="toggleProductType()">
                                        <option value="simple" {{ $product->product_type == 'simple' ? 'selected' : '' }}>
                                            Simple Physical Item</option>
                                        <option value="variable" {{ $product->product_type == 'variable' ? 'selected' : '' }}>
                                            Variable (Colors/Sizes)</option>
                                        <option value="book" {{ $product->product_type == 'book' ? 'selected' : '' }}>Book /
                                            Publishing</option>
                                        <option value="digital" {{ $product->product_type == 'digital' ? 'selected' : '' }}>
                                            Digital Assets / Downloads</option>
                                        <option value="external" {{ $product->product_type == 'external' ? 'selected' : '' }}>
                                            External / Affiliate Product</option>
                                        <option value="subscription" {{ $product->product_type == 'subscription' ? 'selected' : '' }}>Recurring Subscription</option>
                                        <option value="bundle" {{ $product->product_type == 'bundle' ? 'selected' : '' }}>
                                            Product Bundle Pack</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">Primary Category *</label>
                                    <select name="category" id="category_select"
                                        class="form-select py-2 @error('category') is-invalid @enderror" required>
                                        <option value="">Select a category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->name }}" data-id="{{ $cat->id }}" {{ old('category', $product->category) == $cat->name ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted uppercase">Discoverability
                                        Keywords</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control py-2 ps-4" id="product-tags-input"
                                            placeholder="Type tag and hit Enter" autocomplete="off">
                                        <i
                                            class="fas fa-tag position-absolute top-50 start-0 translate-middle-y ms-2 text-muted small"></i>
                                        <div id="product-tags-dropdown"
                                            class="list-group position-absolute w-100 shadow-lg border-0 mt-1"
                                            style="z-index: 1000; display: none; max-height: 200px; overflow-y: auto;">
                                        </div>
                                    </div>
                                    <div id="product-tags-list" class="d-flex flex-wrap gap-2 mt-3"></div>
                                    <input type="hidden" name="tags" id="product_tags_hidden"
                                        value="{{ old('tags', is_array($product->tags) ? implode(',', $product->tags) : $product->tags) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Sections Area -->
                    <div id="category-attributes-container"></div>

                    <!-- Logistics Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="physical-options" style="animation-delay: 0.15s;">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="fas fa-truck me-3 text-primary"></i>Logistics & Weight
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Weight (kg)</label>
                                    <input type="number" step="0.01" name="weight" class="form-control"
                                        value="{{ old('weight', $product->weight) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Length (cm)</label>
                                    <input type="number" step="0.01" name="length" class="form-control"
                                        value="{{ old('length', $product->length) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Width (cm)</label>
                                    <input type="number" step="0.01" name="width" class="form-control"
                                        value="{{ old('width', $product->width) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Height (cm)</label>
                                    <input type="number" step="0.01" name="height" class="form-control"
                                        value="{{ old('height', $product->height) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assets Section (Digital) -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="digital-options" style="display: none;">
                        <div
                            class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-file-download me-3 text-primary"></i>Digital
                                Assets</h5>
                            <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill"
                                onclick="addDigitalAsset()">
                                <i class="fas fa-plus me-1"></i> Add File
                            </button>
                        </div>
                        <div class="card-body pt-0">
                            @if($product->files->count() > 0)
                                <div class="p-3 bg-light rounded-4 mb-4">
                                    <h6 class="small fw-bold text-muted uppercase mb-3"><i
                                            class="fas fa-history me-2"></i>Existing Files</h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="small text-muted border-0">TYPE</th>
                                                    <th class="small text-muted border-0">ASSET NAME</th>
                                                    <th class="small text-muted border-0">LIMIT</th>
                                                    <th class="border-0">REMOVE</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($product->files as $file)
                                                    <tr>
                                                        <td><span
                                                                class="badge bg-white shadow-xs text-dark border">{{ ucfirst($file->file_type) }}</span>
                                                        </td>
                                                        <td>
                                                            <div class="text-truncate" style="max-width: 250px;">
                                                                <i
                                                                    class="fas fa-link me-2 text-muted"></i>{{ $file->file_name ?: $file->file_path }}
                                                            </div>
                                                        </td>
                                                        <td>{{ $file->download_limit ?: '∞' }}</td>
                                                        <td>
                                                            <div class="form-check form-switch ring-danger">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="delete_assets[]" value="{{ $file->id }}"
                                                                    id="del_file_{{ $file->id }}">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            <h6 class="small fw-bold text-muted uppercase mb-3"><i
                                    class="fas fa-plus-circle me-2 text-primary"></i>New Additions</h6>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="small text-muted border-0">DELIVERY TYPE</th>
                                            <th class="small text-muted border-0">SOURCE FILE / LINK</th>
                                            <th class="small text-muted border-0" style="width: 120px;">LIMIT</th>
                                            <th class="border-0"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="digital-assets-container"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription Plan -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="subscription-options" style="display: none;">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-sync me-3 text-primary"></i>Subscription
                                Terms</h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">Billing Period</label>
                                    <select name="custom_attributes[billing_cycle]" class="form-select">
                                        <option value="monthly" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'monthly') ? 'selected' : '' }}>
                                            Monthly</option>
                                        <option value="quarterly" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'quarterly') ? 'selected' : '' }}>
                                            Quarterly</option>
                                        <option value="semi_annual" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'semi_annual') ? 'selected' : '' }}>Semi-Annual</option>
                                        <option value="annual" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'annual') ? 'selected' : '' }}>
                                            Annual</option>
                                        <option value="lifetime" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'lifetime') ? 'selected' : '' }}>
                                            One-time / Lifetime</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">External Portal URL</label>
                                    <input type="url" name="custom_attributes[analysis_url]" class="form-control"
                                        value="{{ $product->custom_attributes['analysis_url'] ?? '' }}"
                                        placeholder="https://portal.yourshop.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted uppercase">Core Features (ONE PER
                                        LINE)</label>
                                    <textarea name="custom_attributes[plan_features]" class="form-control" rows="3"
                                        placeholder="Premium Support&#10;Unlimited Access&#10;API Key Included">{{ $product->custom_attributes['plan_features'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <!-- External Affiliate Options -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                                id="external-options" style="display: none;">
                                <div class="card-header bg-white py-3 border-bottom-0">
                                    <h5 class="mb-0 fw-bold text-dark"><i
                                            class="fas fa-external-link-alt me-3 text-primary"></i>Affiliate / External
                                        Details</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <label class="form-label small fw-bold text-muted uppercase">Product URL
                                                *</label>
                                            <input type="url" name="external_url" class="form-control"
                                                value="{{ old('external_url', $product->external_url) }}"
                                                placeholder="https://example.com/...">
                                            <small class="text-muted">The destination link when the user clicks the buy
                                                button.</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted uppercase">Button Text</label>
                                            <input type="text" name="external_button_text" class="form-control"
                                                value="{{ old('external_button_text', $product->external_button_text) }}"
                                                placeholder="Get it Now">
                                            <small class="text-muted">Default: "Buy Now"</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Variants Console -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                                id="variable-options" style="display: none;">
                                <div class="card-header bg-white py-3 border-bottom-0">
                                    <h5 class="mb-0 fw-bold text-dark"><i
                                            class="fas fa-th-list me-3 text-primary"></i>Variation
                                        Manager</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="p-3 bg-light rounded-4 mb-4 border border-dashed">
                                        <h6 class="small fw-bold text-muted uppercase mb-3 text-center">Step 1: Define
                                            Attributes
                                        </h6>
                                        <div id="variation-types-container"
                                            class="d-flex flex-wrap gap-2 justify-content-center">
                                        </div>
                                        <div class="text-center mt-3">
                                            <button type="button" class="btn btn-sm btn-white border px-3 rounded-pill"
                                                onclick="addVariationType()">
                                                <i class="fas fa-plus me-1"></i> Add Property
                                            </button>
                                        </div>
                                    </div>

                                    <h6 class="small fw-bold text-muted uppercase mb-3">Step 2: Manage Variations</h6>
                                    <div class="table-responsive">
                                        <table
                                            class="table table-hover align-middle border rounded shadow-sm overflow-hidden">
                                            <thead class="bg-light">
                                                <tr id="variant-table-head" class="small"></tr>
                                            </thead>
                                            <tbody id="variants-container"></tbody>
                                        </table>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill mt-3 px-4 shadow-sm"
                                        onclick="addVariantRow()">
                                        <i class="fas fa-plus me-1"></i> Generate Variant
                                    </button>
                                </div>
                            </div>

                            <!-- Book Metadata Options -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                                id="book-options" style="display: none;">
                                <div class="card-header bg-white py-3 border-bottom-0">
                                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                        <i class="fas fa-book-open me-3 text-primary"></i>Book Information & Details
                                    </h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row g-4 mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted uppercase">Author *</label>
                                            <input type="text" name="author" class="form-control" placeholder="e.g. Morgan Housel" value="{{ old('author', $product->author) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted uppercase">Narrator (Optional)</label>
                                            <input type="text" name="narrator" class="form-control" placeholder="For audiobooks" value="{{ old('narrator', $product->narrator) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted uppercase">Publisher</label>
                                            <input type="text" name="publisher" class="form-control" placeholder="e.g. Harriman House" value="{{ old('publisher', $product->publisher) }}">
                                        </div>
                                    </div>
                                    <div class="row g-4 mb-4">
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold text-muted uppercase">Publication Date</label>
                                            <input type="date" name="publication_date" class="form-control" value="{{ old('publication_date', $product->publication_date) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold text-muted uppercase">Language</label>
                                            <input type="text" name="language" class="form-control" placeholder="e.g. English" value="{{ old('language', $product->language ?: 'English') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold text-muted uppercase">Listening Length</label>
                                            <input type="text" name="listening_length" class="form-control" placeholder="e.g. 5h 53m" value="{{ old('listening_length', $product->listening_length) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold text-muted uppercase">Format Detail</label>
                                            <input type="text" name="book_format" class="form-control" placeholder="e.g. Unabridged" value="{{ old('book_format', $product->book_format) }}">
                                        </div>
                                    </div>
                            
                                    <div class="row g-4 mb-4">
                                        <div class="col-12">
                                            <div class="form-check form-switch custom-switch">
                                                <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold text-dark" for="is_best_seller">
                                                    <i class="fas fa-crown text-warning me-1"></i> Mark as Best Seller
                                                </label>
                                                <div class="form-text small text-muted">Adds a "Best Seller" badge to the product on the frontend.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="small fw-bold text-muted uppercase mb-3 mt-4">Price Options (Formats like Kindle, Hardcover)</h6>
                                    <div class="p-3 bg-light rounded-4 mb-4 border border-dashed">
                                        <div id="book-pricing-container">
                                            <!-- Rows added via JS -->
                                        </div>
                                        <button type="button" class="btn btn-sm btn-white border px-3 rounded-pill mt-2" onclick="addBookPricingRow()">
                                            <i class="fas fa-plus me-1"></i> Add Format Option
                                        </button>
                                        <small class="text-muted d-block mt-2">Example: Kindle Edition | $10.44 | Available instantly</small>
                                    </div>

                                    <hr class="text-muted opacity-25">
                                    <h6 class="small fw-bold text-muted uppercase mb-3 mt-4">Preview & Sample Files</h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted uppercase">Audio Preview
                                                (MP3)</label>
                                            <input type="file" name="preview_audio_file" class="form-control mb-2"
                                                accept="audio/*">
                                            <input type="url" name="preview_audio" class="form-control form-control-sm"
                                                value="{{ old('preview_audio', $product->preview_audio) }}"
                                                placeholder="Or link to audio">
                                            @if($product->preview_audio)
                                                <div class="mt-2">
                                                    <audio controls class="w-100" style="height: 35px;">
                                                        <source src="{{ $product->preview_audio }}" type="audio/mpeg">
                                                    </audio>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted uppercase">PDF Sample (Read
                                                Only)</label>
                                            <input type="file" name="preview_pdf_file" class="form-control mb-2"
                                                accept="application/pdf">
                                            <input type="url" name="preview_pdf" class="form-control form-control-sm"
                                                value="{{ old('preview_pdf', $product->preview_pdf) }}"
                                                placeholder="Or link to PDF">
                                            @if($product->preview_pdf)
                                                <div class="mt-2">
                                                    <a href="{{ $product->preview_pdf }}" target="_blank"
                                                        class="btn btn-sm btn-outline-info rounded-pill">
                                                        <i class="fas fa-file-pdf me-1"></i> View Current Sample
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Commercials Section -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                                id="pricing_inventory_card" style="animation-delay: 0.2s;">
                                <div class="card-header bg-white py-3 border-bottom-0">
                                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                        <i class="fas fa-tag me-3 text-primary"></i>Commercials & Inventory
                                    </h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted uppercase">Base Price
                                                ({{ $currentCurrency ?? '$' }}) *</label>
                                            <div class="input-group">
                                                <span
                                                    class="input-group-text bg-light border-end-0">{{ $currentCurrency ?? '$' }}</span>
                                                <input type="number" step="0.01" name="price"
                                                    class="form-control py-2 ps-2 border-start-0 @error('price') is-invalid @enderror"
                                                    value="{{ old('price', $product->price) }}" required>
                                            </div>
                                            @error('price') <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted uppercase">Promotional
                                                Price</label>
                                            <div class="input-group">
                                                <span
                                                    class="input-group-text bg-light border-end-0">{{ $currentCurrency ?? '$' }}</span>
                                                <input type="number" step="0.01" name="discount_price"
                                                    class="form-control py-2 ps-2 border-start-0"
                                                    value="{{ old('discount_price', $product->discount_price) }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted uppercase">Stock Quantity
                                                *</label>
                                            <input type="number" name="stock"
                                                class="form-control py-2 @error('stock') is-invalid @enderror"
                                                value="{{ old('stock', $product->stock) }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted uppercase">Global SKU</label>
                                            <input type="text" name="sku" class="form-control py-2"
                                                value="{{ old('sku', $product->sku) }}" placeholder="Unique identifier">
                                        </div>
                                        <div class="col-md-4">
                                            <label
                                                class="form-label small fw-bold text-muted uppercase">Manufacturer</label>
                                            <input type="text" name="brand" class="form-control py-2"
                                                value="{{ old('brand', $product->brand) }}" placeholder="Brand name">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SEO Section -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                                style="animation-delay: 0.25s;">
                                <div class="card-header bg-white py-3 border-bottom-0 border-top mt-2">
                                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                        <i class="fas fa-search-plus me-3 text-primary"></i>Marketing & SEO
                                    </h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-muted uppercase">Meta Title Tag</label>
                                        <input type="text" name="meta_title" class="form-control py-2"
                                            value="{{ old('meta_title', $product->meta_title) }}"
                                            placeholder="Optimize for search engines">
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-muted uppercase">Meta
                                            Description</label>
                                        <textarea name="meta_description" class="form-control" rows="2"
                                            placeholder="Compelling summary for Google search results">{{ old('meta_description', $product->meta_description) }}</textarea>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small fw-bold text-muted uppercase">Meta Keywords</label>
                                        <div class="tags-input-container border rounded-3 p-2 bg-light"
                                            id="keywords-container"
                                            onclick="document.getElementById('keyword-input-visual').focus()">
                                            <input type="text" class="tags-input-field" id="keyword-input-visual"
                                                placeholder="Type key term and hit Enter">
                                        </div>
                                        <input type="hidden" name="meta_keywords" id="meta_keywords_hidden"
                                            value="{{ old('meta_keywords', is_array($product->meta_keywords) ? implode(',', $product->meta_keywords) : $product->meta_keywords) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Media Sidebar -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInRight">
                                <div class="card-header bg-white py-3 border-bottom-0">
                                    <h5 class="mb-0 fw-bold text-dark">Primary Visual</h5>
                                </div>
                                <div class="card-body pt-0 text-center">
                                    <div id="image-preview"
                                        class="image-uploader-placeholder border rounded-4 d-flex align-items-center justify-content-center bg-light overflow-hidden shadow-inner"
                                        style="min-height: 280px;">
                                        @if($product->image)
                                            @if($product->is_cover_video)
                                                <video src="{{ $product->image }}" class="img-fluid rounded shadow-sm" style="max-height: 250px;" controls></video>
                                            @else
                                                <img src="{{ $product->image }}" class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                                            @endif
                                        @else
                                            <div class="text-center p-4">
                                                <i class="fas fa-cloud-upload-alt fa-3x text-primary opacity-50 mb-3"></i>
                                                <p class="text-muted small mb-0">Drag and drop or click to upload cover image
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                    <label class="btn btn-primary w-100 rounded-pill mt-4 shadow-sm py-2">
                                        <i class="fas fa-camera me-2"></i>Change Media
                                        <input type="file" name="product_image" class="d-none" id="product_image"
                                            accept="image/*,video/*">
                                    </label>
                                    <div class="text-muted small mt-2">Max: 200MB (Video) / 10MB (Image)</div>
                                </div>
                            </div>

                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInRight"
                                style="animation-delay: 0.1s;">
                                <div
                                    class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-bold text-dark">Image Gallery</h5>
                                    <span class="badge bg-primary rounded-pill shadow-sm"
                                        id="gallery-count">{{ $product->images->count() }}</span>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row g-2 mb-3">
                                        @foreach($product->images as $gImg)
                                            <div class="col-4">
                                                <div class="gallery-preview-item">
                                                    @if($gImg->type === 'video')
                                                        <video src="{{ $gImg->image_url }}" style="width:100%; height:100%; object-fit:cover;"></video>
                                                    @else
                                                        <img src="{{ $gImg->image_url }}" alt="Gallery"
                                                            onclick="openImageModal('{{ $gImg->image_url }}')">
                                                    @endif
                                                    <button type="button" class="gallery-delete-btn"
                                                        onclick="deleteExistingImage(this, {{ $gImg->id }})">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div
                                        class="gallery-upload-zone border border-dashed rounded-4 p-4 text-center bg-light-subtle cursor-pointer mb-3">
                                        <label class="w-100 cursor-pointer mb-0">
                                            <i class="fas fa-images fa-2x text-muted opacity-50 mb-2"></i>
                                            <div class="small fw-bold">Add More Media</div>
                                            <input type="file" name="gallery_images[]" id="gallery_images" class="d-none"
                                                multiple accept="image/*,video/*">
                                        </label>
                                    </div>
                                    <div id="gallery-preview-container" class="d-grid gap-2"
                                        style="grid-template-columns: repeat(3, 1fr);"></div>
                                </div>
                            </div>

                            <!-- Additional Properties -->
                            <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInRight"
                                style="animation-delay: 0.15s;">
                                <div
                                    class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-bold text-dark">Technical Specs</h5>
                                    <button type="button"
                                        class="btn btn-link text-primary p-0 text-decoration-none fw-bold small"
                                        onclick="addAttributeRow()">
                                        <i class="fas fa-plus me-1"></i>ADD
                                    </button>
                                </div>
                                <div class="card-body pt-0">
                                    <div id="attributes-container" class="d-flex flex-column gap-2 mb-3">
                                        @foreach($product->attributes as $idx => $attr)
                                            <div
                                                class="row g-2 mb-2 attribute-row shadow-sm border rounded-pill p-1 bg-light ps-3">
                                                <div class="col-5">
                                                    <input type="text" name="attributes[{{$idx}}][name]"
                                                        class="form-control form-control-sm border-0 bg-transparent"
                                                        value="{{ $attr->attr_name }}" placeholder="Label">
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" name="attributes[{{$idx}}][value]"
                                                        class="form-control form-control-sm border-0 bg-transparent fw-bold"
                                                        value="{{ $attr->attr_value }}" placeholder="Value">
                                                </div>
                                                <div class="col-1 text-center">
                                                    <button type="button" class="btn btn-link text-danger p-1"
                                                        onclick="removeRow(this)"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <p class="text-muted small italic">Specify details like Material, Color, Dimensions,
                                        etc.</p>
                                </div>
                            </div>

                            <div class="card shadow rounded-4 sticky-top border-0 overflow-hidden" style="top: 2rem;">
                                <div class="card-body p-4 bg-gradient-brand">
                                    <button type="submit"
                                        class="btn btn-primary btn-lg w-100 mb-3 shadow-lg rounded-pill fw-bold"
                                        id="publishBtn">
                                        Update Product
                                    </button>
                                    <div class="d-flex justify-content-between text-muted small px-2">
                                        <span>Ref: #{{ $product->id }}</span>
                                        <span>Since {{ $product->created_at->format('M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </form>
    </div>
@endsection

@push('scripts')
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#full_description').summernote({
                height: 400,
                placeholder: 'Detailed product storytelling...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ],
                callbacks: {
                    onPaste: function (e) {
                        var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                        e.preventDefault();
                        document.execCommand('insertText', false, bufferText);
                    }
                }
            });

            // Initial setup
            toggleProductType();
            initTagInput('keywords-container', 'keyword-input-visual', 'meta_keywords_hidden');
            initProductTags();

            // Re-trigger category change for attributes
            if ($('#category_select').val()) {
                loadCategoryAttributes($('#category_select').find(':selected').data('id'));
            }

            // Variants initialization
            const existingVariants = @json($product->variants);
            if (existingVariants && existingVariants.length > 0) {
                let detectedKeys = new Set();
                let typesMap = new Map();

                existingVariants.forEach(v => {
                    if (v.color !== null && v.color !== undefined) { detectedKeys.add('Color'); typesMap.set('Color', 'color'); }
                    if (v.size !== null && v.size !== undefined && v.size !== '') { detectedKeys.add('Size'); typesMap.set('Size', 'text'); }
                    if (v.attributes && typeof v.attributes === 'object') {
                        for (let key in v.attributes) {
                            detectedKeys.add(key);
                            typesMap.set(key, 'text');
                        }
                    }
                });

                if (detectedKeys.size > 0) {
                    variationTypes = [];
                    let tid = 1;
                    detectedKeys.forEach(key => {
                        variationTypes.push({ id: tid++, name: key, type: typesMap.get(key) });
                    });
                }
            }
            renderVariationTypes();
            existingVariants.forEach(v => addVariantRow(v));
        });

        // Image Preview Handler
        document.getElementById('product_image').onchange = function (evt) {
            const [file] = evt.target.files;
            if (file) {
                const preview = document.getElementById('image-preview');
                if (file.type.startsWith('video/')) {
                    preview.innerHTML = `<video src="${URL.createObjectURL(file)}" class="img-fluid rounded shadow-sm" style="max-height: 250px;" controls></video>`;
                } else {
                    preview.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid rounded shadow-sm" style="max-height: 250px;">`;
                }
            }
        }

        // --- Variation System ---
        let variantIndex = 1;
        let variationTypes = [
            { id: 1, name: 'Color', type: 'color' },
            { id: 2, name: 'Size', type: 'text' }
        ];

        function renderVariationTypes() {
            const container = document.getElementById('variation-types-container');
            if (!container) return;
            container.innerHTML = '';
            variationTypes.forEach((v, index) => {
                const row = document.createElement('div');
                row.className = 'd-flex gap-2 mb-2 align-items-center bg-white rounded p-2 border';
                row.innerHTML = `
                                                <input type="text" class="form-control form-control-sm border-0" value="${v.name}" 
                                                       onchange="updateVariationType(${index}, 'name', this.value)" placeholder="Attr Name">
                                                <select class="form-select form-select-sm border-0 bg-light" style="width: 120px;" 
                                                        onchange="updateVariationType(${index}, 'type', this.value)">
                                                    <option value="text" ${v.type === 'text' ? 'selected' : ''}>Text</option>
                                                    <option value="color" ${v.type === 'color' ? 'selected' : ''}>Color</option>
                                                </select>
                                                <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeVariationType(${index})">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            `;
                container.appendChild(row);
            });
            renderVariantTableHead();
        }

        function updateVariationType(index, field, value) {
            variationTypes[index][field] = value;
            renderVariantTableHead();
        }

        function addVariationType() {
            variationTypes.push({ id: Date.now(), name: '', type: 'text' });
            renderVariationTypes();
        }

        function removeVariationType(index) {
            variationTypes.splice(index, 1);
            renderVariationTypes();
        }

        function renderVariantTableHead() {
            const tr = document.getElementById('variant-table-head');
            if (!tr) return;
            let html = `<th class="bg-light">Label</th>`;
            variationTypes.forEach(v => { html += `<th class="bg-light">${v.name || 'Attr'}</th>`; });
            html += `<th class="bg-light">Price</th><th class="bg-light">Stock</th><th class="bg-light">Media</th><th class="bg-light" style="width: 40px;"></th>`;
            tr.innerHTML = html;
        }

        function addVariantRow(data = null) {
            const container = document.getElementById('variants-container');
            if (!container) return;
            const row = document.createElement('tr');
            row.className = 'variant-row';

            let idx = variantIndex;
            let nameVal = data ? data.name : '';
            let priceVal = data ? data.price : '';
            let stockVal = data ? data.stock : 0;
            let idVal = data ? data.id : '';
            let imgVal = data ? data.image : '';

            let cells = `<td>
                                            <input type="text" name="variants[${idx}][name]" class="form-control form-control-sm border-0 shadow-none bg-transparent" value="${nameVal}" placeholder="Red-XL">
                                            ${idVal ? `<input type="hidden" name="variants[${idx}][id]" value="${idVal}">` : ''}
                                        </td>`;

            variationTypes.forEach(v => {
                let inputHtml = '';
                let lowerName = (v.name || '').toLowerCase();
                let fieldName = `variants[${idx}][attributes][${v.name || 'attr'}]`;
                let val = '';

                if (data) {
                    if (lowerName === 'color') { val = data.color; fieldName = `variants[${idx}][color]`; }
                    else if (lowerName === 'size') { val = data.size; fieldName = `variants[${idx}][size]`; }
                    else if (data.attributes && data.attributes[v.name]) { val = data.attributes[v.name]; }
                } else {
                    if (lowerName === 'color') fieldName = `variants[${idx}][color]`;
                    else if (lowerName === 'size') fieldName = `variants[${idx}][size]`;
                }

                if (v.type === 'color') {
                    inputHtml = `<input type="color" name="${fieldName}" class="form-control form-control-color w-100 shadow-sm border-0" value="${val || '#000000'}" style="height:31px; padding:2px;">`;
                } else {
                    inputHtml = `<input type="text" name="${fieldName}" class="form-control form-control-sm border-0 bg-transparent" value="${val || ''}">`;
                }
                cells += `<td>${inputHtml}</td>`;
            });

            cells += `
                                            <td><input type="number" step="0.01" name="variants[${idx}][price]" class="form-control form-control-sm border-0 bg-transparent text-primary fw-bold" value="${priceVal}"></td>
                                            <td><input type="number" name="variants[${idx}][stock]" class="form-control form-control-sm border-0 bg-transparent" value="${stockVal}"></td>
                                            <td class="text-center">
                                                <label class="btn btn-light btn-sm border p-1" style="width:35px; height:35px;">
                                                    <i class="fas fa-camera small"></i>
                                                    <input type="file" name="variants[${idx}][image]" class="d-none">
                                                </label>
                                                ${imgVal ? `<img src="${imgVal}" class="rounded ms-1 border" width="30" height="30" style="object-fit:cover;">
                                                           <input type="hidden" name="variants[${idx}][existing_image]" value="${imgVal}">` : ''}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-link text-danger p-0 shadow-none" onclick="removeRow(this)"><i class="fas fa-trash"></i></button>
                                            </td>
                                        `;
            row.innerHTML = cells;
            container.appendChild(row);
            variantIndex++;
        }

        // --- Logic Toggling ---
        function toggleProductType() {
            const type = document.getElementById('product_type').value;
            const priceReq = document.querySelector('input[name="price"]');
            const stockReq = document.querySelector('input[name="stock"]');

            // Blocks
            const phys = document.getElementById('physical-options');
            const digi = document.getElementById('digital-options');
            const bund = document.getElementById('bundle-options');
            const subscription = document.getElementById('subscription-options');
            const vari = document.getElementById('variable-options');
            const external = document.getElementById('external-options');
            const book = document.getElementById('book-options');
            const prInv = document.getElementById('pricing_inventory_card');

            if (phys) phys.style.display = (['simple', 'bundle', 'variable', 'book'].includes(type)) ? 'block' : 'none';
            if (digi) digi.style.display = (type === 'digital' || type === 'book') ? 'block' : 'none';
            if (bund) bund.style.display = (type === 'bundle') ? 'block' : 'none';
            if (subscription) subscription.style.display = (type === 'subscription') ? 'block' : 'none';
            if (external) external.style.display = (type === 'external') ? 'block' : 'none';
            if (book) book.style.display = (type === 'book') ? 'block' : 'none';

            if (type === 'variable') {
                if (vari) vari.style.display = 'block';
                if (prInv) prInv.style.display = 'none';
                if (priceReq) priceReq.required = false;
                if (stockReq) stockReq.required = false;
            } else {
                if (vari) vari.style.display = 'none';
                if (prInv) prInv.style.display = 'block';
                if (priceReq) priceReq.required = true;
                if (stockReq) stockReq.required = true;
            }
        }

        let assetIndex = 0;
        function addDigitalAsset() {
            const container = document.getElementById('digital-assets-container');
            const row = document.createElement('tr');
            row.id = `asset-row-${assetIndex}`;

            row.innerHTML = `
                                            <td>
                                                <select name="digital_assets[${assetIndex}][type]" class="form-select form-select-sm" onchange="toggleAssetInput(${assetIndex}, this.value)">
                                                    <option value="download">Downloadable File</option>
                                                    <option value="stream">Streamable Media</option>
                                                    <option value="link">External Link / URL</option>
                                                </select>
                                            </td>
                                            <td>
                                                <div id="asset-file-${assetIndex}">
                                                    <input type="file" name="digital_assets[${assetIndex}][file]" class="form-control form-control-sm">
                                                </div>
                                                <div id="asset-link-${assetIndex}" style="display: none;">
                                                    <input type="url" name="digital_assets[${assetIndex}][link]" class="form-control form-control-sm" placeholder="https://...">
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" name="digital_assets[${assetIndex}][limit]" class="form-control form-control-sm" placeholder="Unlimited">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-link text-danger p-0" onclick="removeAssetRow(${assetIndex})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        `;
            container.appendChild(row);
            assetIndex++;
        }

        function toggleAssetInput(index, value) {
            const fileDiv = document.getElementById(`asset-file-${index}`);
            const linkDiv = document.getElementById(`asset-link-${index}`);
            if (value === 'link') {
                if (fileDiv) fileDiv.style.display = 'none';
                if (linkDiv) linkDiv.style.display = 'block';
            } else {
                if (fileDiv) fileDiv.style.display = 'block';
                if (linkDiv) linkDiv.style.display = 'none';
            }
        }

        function removeAssetRow(index) {
            const row = document.getElementById(`asset-row-${index}`);
            if (row) row.remove();
        }

        // --- Category Attributes ---
        const initAttrValues = @json($product->custom_attributes ?? []);
        function loadCategoryAttributes(catId) {
            if (!catId) { $('#category-attributes-container').html(''); return; }
            $.get(`/seller/categories/${catId}/attributes`, function (schema) {
                let html = '';
                if (Array.isArray(schema) && schema.length > 0) {
                    html += '<div class="card mb-4 shadow-sm border-0"><div class="card-header bg-white fw-bold py-3">Category Specifics</div><div class="card-body"><div class="row">';
                    schema.forEach(attr => {
                        let currentVal = initAttrValues[attr.name] || '';
                        html += '<div class="col-md-6 mb-3"><label class="form-label small fw-bold">' + attr.name + '</label>';
                        if (attr.type === 'select') {
                            html += '<select name="custom_attributes[' + attr.name + ']" class="form-select">';
                            let opts = typeof attr.options === 'string' ? attr.options.split(',') : (attr.options || []);
                            opts.forEach(opt => {
                                let sel = (opt.trim() === currentVal) ? 'selected' : '';
                                html += '<option value="' + opt.trim() + '" ' + sel + '>' + opt.trim() + '</option>';
                            });
                            html += '</select>';
                        } else {
                            html += '<input type="' + attr.type + '" name="custom_attributes[' + attr.name + ']" class="form-control" value="' + currentVal + '">';
                        }
                        html += '</div>';
                    });
                    html += '</div></div></div>';
                }
                $('#category-attributes-container').html(html);
            });
        }

        $('#category_select').change(function () {
            loadCategoryAttributes($(this).find(':selected').data('id'));
        });

        // --- Manual Attributes ---
        let manualAttrIdx = {{ $product->attributes->count() }};
        function addAttributeRow() {
            const container = document.getElementById('attributes-container');
            const div = document.createElement('div');
            div.className = 'row g-2 mb-2 attribute-row bg-light rounded-3 p-2';
            div.innerHTML = `
                                            <div class="col-md-5"><input type="text" name="attributes[${manualAttrIdx}][name]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Name"></div>
                                            <div class="col-md-6"><input type="text" name="attributes[${manualAttrIdx}][value]" class="form-control form-control-sm border-0 bg-transparent fw-medium" placeholder="Value"></div>
                                            <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                <button type="button" class="btn btn-link text-danger p-0 shadow-none" onclick="removeRow(this)"><i class="fas fa-trash-alt"></i></button>
                                            </div>
                                        `;
            container.appendChild(div);
            manualAttrIdx++;
        }

        function removeRow(btn) {
            btn.closest('.attribute-row') ? btn.closest('.attribute-row').remove() : (btn.closest('.variant-row') ? btn.closest('.variant-row').remove() : null);
        }

        // --- Gallery Management with Staging ---
        const galleryInput = document.getElementById('gallery_images');
        const galleryPreview = document.getElementById('gallery-preview-container');
        let galleryFiles = new DataTransfer();

        if (galleryInput) {
            galleryInput.addEventListener('change', function (e) {
                const newFiles = Array.from(e.target.files);
                newFiles.forEach(file => { galleryFiles.items.add(file); });
                galleryInput.files = galleryFiles.files;
                updateGalleryPreview();
            });
        }

        function updateGalleryPreview() {
            if (!galleryPreview) return;
            galleryPreview.innerHTML = '';
            Array.from(galleryFiles.files).forEach((file, index) => {
                const div = document.createElement('div');
                div.className = 'gallery-preview-item staged';
                
                if (file.type.startsWith('video/')) {
                    div.innerHTML = `<video src="${URL.createObjectURL(file)}" style="width:100%; height:100%; object-fit:cover;"></video>
                                    <button type="button" class="gallery-delete-btn" onclick="removeStagedImage(${index})"><i class="fas fa-times"></i></button>`;
                } else {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        div.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">
                                        <button type="button" class="gallery-delete-btn" onclick="removeStagedImage(${index})"><i class="fas fa-times"></i></button>`;
                    }
                    reader.readAsDataURL(file);
                }
                galleryPreview.appendChild(div);
            });
        }

        function removeStagedImage(index) {
            const dt = new DataTransfer();
            Array.from(galleryFiles.files).forEach((file, i) => { if (i !== index) dt.items.add(file); });
            galleryFiles = dt;
            galleryInput.files = galleryFiles.files;
            updateGalleryPreview();
        }

        function deleteExistingImage(btn, id) {
            if (!confirm('Permanently remove this image from gallery?')) return;
            fetch(`/seller/products/delete-image/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(response => {
                if (response.ok) {
                    btn.closest('.gallery-preview-item').classList.add('fade-out');
                    setTimeout(() => btn.closest('.gallery-preview-item').remove(), 300);
                } else {
                    alert('Deletion failed. Please try again.');
                }
            }).catch(err => alert('Network error.'));
        }

        function openImageModal(src) {
            const html = `
                                            <div class="modal fade" id="imagePop" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                    <div class="modal-content border-0 bg-transparent">
                                                        <div class="modal-body p-0 text-center"><img src="${src}" class="img-fluid rounded shadow-lg"></div>
                                                    </div>
                                                </div>
                                            </div>`;
            $('#imagePop').remove();
            $('body').append(html);
            $('#imagePop').modal('show');
        }

        let pricingInx = 0;
        function addBookPricingRow(data = {}) {
            const container = document.getElementById('book-pricing-container');
            if (!container) return;
            const card = document.createElement('div');
            card.className = 'pricing-row-card p-3 mb-3 border rounded-4 bg-white shadow-sm';
            card.innerHTML = `
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="small fw-bold text-muted mb-1">Format Title</label>
                        <input type="text" name="book_pricing[${pricingInx}][format]" class="form-control form-control-sm" placeholder="Kindle Edition" value="${data.format || ''}">
                    </div>
                    <div class="col-md-2">
                        <label class="small fw-bold text-muted mb-1">Price ($)</label>
                        <input type="number" name="book_pricing[${pricingInx}][price]" class="form-control form-control-sm fw-bold" placeholder="0.00" step="0.01" value="${data.price || ''}">
                    </div>
                    <div class="col-md-5">
                        <label class="small fw-bold text-muted mb-1">Note / Tagline</label>
                        <input type="text" name="book_pricing[${pricingInx}][note]" class="form-control form-control-sm" placeholder="Available instantly" value="${data.note || ''}">
                    </div>
                    <div class="col-md-1 d-flex align-items-end justify-content-center">
                        <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('.pricing-row-card').remove()">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Buy Box Title</label>
                        <input type="text" name="book_pricing[${pricingInx}][title]" class="form-control form-control-sm" placeholder="e.g. Buy The Art of Agentic Coding" value="${data.title || ''}">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Buy Box Description</label>
                        <input type="text" name="book_pricing[${pricingInx}][description]" class="form-control form-control-sm" placeholder="e.g. Master the future of software engineering" value="${data.description || ''}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">Asset Type</label>
                        <select name="book_pricing[${pricingInx}][type]" class="form-select form-select-sm" onchange="toggleAssetInput(${pricingInx}, this.value)">
                            <option value="file" ${data.type === 'file' || !data.type ? 'selected' : ''}>Upload File</option>
                            <option value="link" ${data.type === 'link' ? 'selected' : ''}>URL / Link</option>
                        </select>
                    </div>
                    
                    <div class="col-md-9" id="asset-container-${pricingInx}">
                        <div class="asset-input-file" style="display: ${data.type === 'link' ? 'none' : 'block'}">
                            <label class="small fw-bold text-muted mb-1">Upload Asset (PDF, MP3, MP4, etc.)</label>
                            <input type="file" name="book_pricing_files[${pricingInx}]" class="form-control form-control-sm">
                            ${data.file_url ? `<div class="mt-1 small"><a href="${data.file_url}" target="_blank" class="text-primary fw-bold text-decoration-none"><i class="fas fa-external-link-alt me-1"></i> Current: ${data.file_name || 'View File'}</a></div>` : ''}
                            <input type="hidden" name="book_pricing[${pricingInx}][file_url]" value="${data.file_url || ''}">
                            <input type="hidden" name="book_pricing[${pricingInx}][file_name]" value="${data.file_name || ''}">
                        </div>
                        <div class="asset-input-link" style="display: ${data.type === 'link' ? 'block' : 'none'}">
                            <label class="small fw-bold text-muted mb-1">Asset URL / External Link</label>
                            <input type="url" name="book_pricing[${pricingInx}][link]" class="form-control form-control-sm" placeholder="https://example.com/file" value="${data.link || ''}">
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(card);
            pricingInx++;
        }

        function toggleAssetInput(inx, value) {
            const container = document.getElementById(`asset-container-${inx}`);
            const fileInput = container.querySelector('.asset-input-file');
            const linkInput = container.querySelector('.asset-input-link');
            if (value === 'link') {
                fileInput.style.display = 'none';
                linkInput.style.display = 'block';
            } else {
                fileInput.style.display = 'block';
                linkInput.style.display = 'none';
            }
        }

        @if($product->book_pricing)
            @foreach($product->book_pricing as $pricing)
                addBookPricingRow(@json($pricing));
            @endforeach
        @endif

        // --- SEO Tag Logic ---
        function initTagInput(containerId, visualInputId, hiddenInputId) {
            const container = document.getElementById(containerId);
            const visualInput = document.getElementById(visualInputId);
            const hiddenInput = document.getElementById(hiddenInputId);
            if (!container || !visualInput || !hiddenInput) return;

            let tags = hiddenInput.value ? hiddenInput.value.split(',').map(t => t.trim()).filter(t => t) : [];
            const render = () => {
                container.querySelectorAll('.tag-pill').forEach(el => el.remove());
                tags.forEach((tag, idx) => {
                    const pill = document.createElement('span');
                    pill.className = 'tag-pill';
                    pill.innerHTML = `${tag}<span class="remove-tag" onclick="removeTag(${idx})">&times;</span>`;
                    container.insertBefore(pill, visualInput);
                });
            };
            window.removeTag = (idx) => { tags.splice(idx, 1); update(); };
            const update = () => { hiddenInput.value = tags.join(','); render(); };

            visualInput.addEventListener('keydown', (e) => {
                if ((e.key === 'Enter' || e.key === ',') && visualInput.value.trim()) {
                    e.preventDefault();
                    visualInput.value.split(',').forEach(v => {
                        let t = v.trim();
                        if (t && !tags.includes(t)) tags.push(t);
                    });
                    visualInput.value = ''; update();
                } else if (e.key === 'Backspace' && !visualInput.value && tags.length) {
                    tags.pop(); update();
                }
            });
            render();
        }

        // --- Advanced Tags (Autocomplete + Instant Save) ---
        function initProductTags() {
            const input = document.getElementById('product-tags-input');
            const dropdown = document.getElementById('product-tags-dropdown');
            const listContainer = document.getElementById('product-tags-list');
            const hiddenInput = document.getElementById('product_tags_hidden');

            if (!input || !dropdown || !listContainer || !hiddenInput) return;

            let tags = hiddenInput.value ? hiddenInput.value.split(',').map(t => t.trim()).filter(t => t) : [];
            let debounceTimer;

            const render = () => {
                listContainer.innerHTML = '';
                tags.forEach((tag, index) => {
                    const el = document.createElement('div');
                    el.className = 'tag-pill bg-primary text-white border-0 py-2 px-3 rounded-pill d-flex align-items-center gap-2';
                    el.innerHTML = `<span>${tag}</span><span class="remove-tag text-white-50" style="cursor: pointer; font-size: 1.2rem; line-height: 1;">&times;</span>`;
                    el.querySelector('.remove-tag').onclick = () => { tags.splice(index, 1); render(); update(); };
                    listContainer.appendChild(el);
                });
            };

            const update = () => { hiddenInput.value = tags.join(','); };
            render();

            input.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                const query = this.value.trim();
                if (query.length < 1) { dropdown.style.display = 'none'; return; }

                debounceTimer = setTimeout(() => {
                    fetch(`{{ route('seller.product-tags.search') }}?q=${query}`)
                        .then(res => res.json())
                        .then(data => {
                            dropdown.innerHTML = '';
                            if (data.length > 0) {
                                dropdown.style.display = 'block';
                                data.forEach(tag => {
                                    const item = document.createElement('a');
                                    item.className = 'list-group-item list-group-item-action';
                                    item.href = '#';
                                    item.textContent = tag.name;
                                    item.onclick = (e) => { e.preventDefault(); addTag(tag.name); };
                                    dropdown.appendChild(item);
                                });
                            } else { dropdown.style.display = 'none'; }
                        });
                }, 300);
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') { e.preventDefault(); addTag(input.value); }
            });

            function addTag(name) {
                name = name.trim();
                if (!name || tags.includes(name)) { input.value = ''; dropdown.style.display = 'none'; return; }

                fetch('{{ route("seller.product-tags.store") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ name: name })
                }).catch(err => console.error(err));

                tags.push(name); render(); update(); input.value = ''; dropdown.style.display = 'none';
            }

            input.addEventListener('blur', () => { setTimeout(() => { dropdown.style.display = 'none'; }, 200); });
        }
    </script>
@endpush