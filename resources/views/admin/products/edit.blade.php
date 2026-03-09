@extends('layouts.admin')

@push('admin-styles')
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor .note-toolbar {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .note-editor.note-frame {
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }

        /* Gallery Preview Styles */
        .gallery-preview-item {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .gallery-preview-item:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .gallery-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-delete-btn {
            position: absolute;
            top: 2px;
            right: 2px;
            background: rgba(255, 0, 0, 0.8);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            cursor: pointer;
            border: none;
            z-index: 2;
        }

        .gallery-delete-btn:hover {
            background: red;
        }

        /* Keyword Tags Styles */
        .tags-input-container {
            border: 1px solid #ced4da;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            background-color: #fff;
            min-height: 48px;
            cursor: text;
            transition: all 0.2s ease;
        }

        .tags-input-container:focus-within {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        .tags-input-field {
            border: none !important;
            outline: none !important;
            background: transparent !important;
            flex-grow: 1;
            min-width: 150px;
            padding: 0.25rem 0;
            font-size: 0.95rem;
        }

        .tag-pill {
            background-color: #f1f3f5;
            color: #212529;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid #dee2e6;
        }

        .tag-pill .remove-tag {
            cursor: pointer;
            color: #adb5bd;
            font-size: 1rem;
            line-height: 0.8;
        }

        .tag-pill .remove-tag:hover {
            color: #dc3545;
        }

        .tags-input-field {
            border: none;
            outline: none;
            flex-grow: 1;
            min-width: 100px;
            background: transparent;
            padding: 0;
            color: #212529;
        }
    </style>
@endpush

@section('admin-title', 'Edit Product: ' . $product->name)

@section('admin-content')
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">Basic Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $product->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_description" class="form-control"
                                rows="2">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Description</label>
                            <textarea name="description" id="full_description" class="form-control"
                                rows="6">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Product Type Selection -->
                <div class="card mb-4">
                    <div class="card-header">Product Type & Category</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Product Type</label>
                                <select name="product_type" id="product_type" class="form-select"
                                    onchange="toggleProductType()">
                                    <option value="simple" {{ ($product->product_type ?? 'simple') == 'simple' ? 'selected' : '' }}>Simple Physical Product</option>
                                    <option value="variable" {{ ($product->product_type ?? '') == 'variable' ? 'selected' : '' }}>Variable Product (Color, Size, etc)</option>
                                    <option value="book" {{ ($product->product_type ?? '') == 'book' ? 'selected' : '' }}>Book
                                        / Publishing</option>
                                    <option value="digital" {{ ($product->product_type ?? '') == 'digital' ? 'selected' : '' }}>Digital Product (Download)</option>
                                    <option value="external" {{ ($product->product_type ?? '') == 'external' ? 'selected' : '' }}>External / Affiliate Product</option>
                                    <option value="subscription" {{ ($product->product_type ?? '') == 'subscription' ? 'selected' : '' }}>Subscription Plan</option>
                                    <option value="bundle" {{ ($product->product_type ?? '') == 'bundle' ? 'selected' : '' }}>
                                        Product Bundle</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select name="category" id="category_select"
                                    class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->name }}" data-id="{{ $cat->id }}" {{ old('category', $product->category) == $cat->name ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Product Tags / Keywords</label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="product-tags-input"
                                        placeholder="Type tag and hit Enter" autocomplete="off">
                                    <div id="product-tags-dropdown" class="list-group position-absolute w-100 shadow-sm"
                                        style="z-index: 1000; display: none; max-height: 200px; overflow-y: auto;"></div>
                                </div>
                                <div id="product-tags-list" class="d-flex flex-wrap gap-2 mt-2"></div>
                                <input type="hidden" name="tags" id="product_tags_hidden"
                                    value="{{ old('tags', is_array($product->tags) ? implode(',', $product->tags) : ($product->tags ?? '')) }}">
                                <div class="form-text">Type a keyword and press Enter. It will be saved instantly. Select
                                    from dropdown if available.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Category Attributes -->
                <div id="category-attributes-container"></div>

                <!-- Physical Options -->
                <div class="card mb-4" id="physical-options">
                    <div class="card-header">Shipping Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" step="0.01" name="weight" class="form-control"
                                    value="{{ old('weight', $product->weight) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Length (cm)</label>
                                <input type="number" step="0.01" name="length" class="form-control"
                                    value="{{ old('length', $product->length) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Width (cm)</label>
                                <input type="number" step="0.01" name="width" class="form-control"
                                    value="{{ old('width', $product->width) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Height (cm)</label>
                                <input type="number" step="0.01" name="height" class="form-control"
                                    value="{{ old('height', $product->height) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Digital Options -->
                <div class="card mb-4" id="digital-options" style="display: none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Digital Product Assets</span>
                        <button type="button" class="btn btn-sm btn-primary" onclick="addDigitalAsset()">
                            <i class="fas fa-plus me-1"></i> Add Asset
                        </button>
                    </div>
                    <div class="card-body">
                        <!-- Existing Assets -->
                        @if($product->files->count() > 0)
                            <h6 class="mb-3 fw-bold small text-muted text-uppercase">Existing Assets</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered align-middle">
                                    <thead class="bg-light">
                                        <tr class="small text-muted">
                                            <th>Type</th>
                                            <th>Asset</th>
                                            <th>Limit</th>
                                            <th style="width: 100px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->files as $file)
                                            <tr>
                                                <td><span class="badge bg-secondary">{{ ucfirst($file->file_type) }}</span></td>
                                                <td>
                                                    @if($file->file_type == 'link')
                                                        <a href="{{ $file->file_path }}" target="_blank"
                                                            class="text-truncate d-inline-block" style="max-width: 250px;">
                                                            {{ $file->file_path }}
                                                        </a>
                                                    @else
                                                        <a href="{{ $file->file_path }}" target="_blank"
                                                            class="text-truncate d-inline-block" style="max-width: 250px;">
                                                            {{ $file->file_name }}
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>{{ $file->download_limit ?: 'Unlimited' }}</td>
                                                <td class="text-center">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" name="delete_assets[]"
                                                            value="{{ $file->id }}" id="del_file_{{ $file->id }}">
                                                        <label class="form-check-label text-danger small"
                                                            for="del_file_{{ $file->id }}">Delete</label>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <h6 class="mb-3 fw-bold small text-muted text-uppercase">New Assets</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th style="width: 180px;">Type</th>
                                        <th>Asset (File or Link)</th>
                                        <th style="width: 120px;">Limit</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="digital-assets-container">
                                    <!-- Rows added via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bundle Options -->
                <div class="card mb-4" id="bundle-options" style="display: none;">
                    <div class="card-header">Bundle Products</div>
                    <div class="card-body">
                        <div class="form-text mb-2">Detailed bundle management will be available after saving.</div>
                        <p class="text-muted">Currently, please recreate bundle items if needed.</p>
                    </div>
                </div>

                <!-- External Affiliate Options -->
                <div class="card mb-4" id="external-options" style="display: none;">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="mb-0 fw-bold text-dark"><i
                                class="fas fa-external-link-alt me-2 text-primary"></i>Affiliate / External Details</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold text-muted uppercase">Product URL *</label>
                                <input type="url" name="external_url" class="form-control"
                                    value="{{ old('external_url', $product->external_url) }}"
                                    placeholder="https://example.com/...">
                                <small class="text-muted">The destination link when the user clicks the buy button.</small>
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

                <!-- Variable Product Options -->
                <div class="card mb-4" id="variable-options" style="display: none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Product Variants</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-4 p-3 bg-light rounded">
                            <h6 class="mb-3">1. Configure Variations</h6>
                            <div id="variation-types-container"></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2"
                                onclick="addVariationType()">
                                <i class="fas fa-plus circle me-1"></i> Add Variation Type
                            </button>
                        </div>

                        <h6 class="mb-3">2. Manage Variants</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="bg-white">
                                    <tr id="variant-table-head">
                                        <th>Variant Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Image</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="variants-container">
                                    @foreach($product->variants as $index => $variant)
                                        <tr class="variant-row">
                                            <td>
                                                <input type="text" name="variants[{{ $index }}][name]"
                                                    class="form-control form-control-sm" value="{{ $variant->name }}">
                                            </td>
                                            <td><input type="number" step="0.01" name="variants[{{ $index }}][price]"
                                                    class="form-control form-control-sm" value="{{ $variant->price }}"></td>
                                            <td><input type="number" name="variants[{{ $index }}][stock]"
                                                    class="form-control form-control-sm" value="{{ $variant->stock }}"></td>
                                            <td>
                                                @if($variant->image)
                                                    <img src="{{ $variant->image }}" class="rounded mb-1"
                                                        style="width: 40px; height: 40px; object-fit: cover;"><br>
                                                @endif
                                                <input type="file" name="variants[{{ $index }}][image]"
                                                    class="form-control form-control-sm" accept="image/*">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-link text-danger p-0"
                                                    onclick="removeRow(this)">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" onclick="addVariantRow()">
                            <i class="fas fa-plus me-1"></i> Add Variant Option
                        </button>
                    </div>
                </div>

                <!-- Subscription Options -->
                <div class="card mb-4" id="subscription-options" style="display: none;">
                    <div class="card-header">Subscription Plan Details</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Billing Cycle</label>
                                <select name="custom_attributes[billing_cycle]" class="form-select">
                                    <option value="monthly" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'monthly') ? 'selected' : '' }}>
                                        Monthly</option>
                                    <option value="quarterly" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'quarterly') ? 'selected' : '' }}>
                                        Quarterly</option>
                                    <option value="semi_annual" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'semi_annual') ? 'selected' : '' }}>
                                        Semi-Annual</option>
                                    <option value="annual" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'annual') ? 'selected' : '' }}>Annual
                                    </option>
                                    <option value="lifetime" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'lifetime') ? 'selected' : '' }}>
                                        Lifetime</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Analysis Web URL</label>
                                <input type="url" name="custom_attributes[analysis_url]" class="form-control"
                                    value="{{ $product->custom_attributes['analysis_url'] ?? '' }}"
                                    placeholder="https://analysis-tool.example.com">
                                <div class="form-text">External link for the product analysis tool.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Key Features (Comma separated)</label>
                                <textarea name="custom_attributes[plan_features]" class="form-control" rows="2"
                                    placeholder="Advanced Analytics, API Access, 24/7 Support">{{ $product->custom_attributes['plan_features'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Book Information Details -->
                <div class="card mb-4" id="book-options" style="display: none;">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="fas fa-book-open me-2 text-primary"></i>Book Information & Details
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3 mb-4">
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
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted uppercase">Publication Date</label>
                                <input type="date" name="publication_date" class="form-control" value="{{ old('publication_date', ($product->publication_date ? \Carbon\Carbon::parse($product->publication_date)->format('Y-m-d') : '')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted uppercase">Language</label>
                                <input type="text" name="language" class="form-control" placeholder="e.g. English" value="{{ old('language', $product->language ?? 'English') }}">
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

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <div class="form-check form-switch custom-switch">
                                    <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold text-dark" for="is_best_seller">
                                        <i class="fas fa-crown text-warning me-1"></i> Mark as Best Seller
                                    </label>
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
                                <label class="form-label small fw-bold text-muted uppercase">Audio Preview (MP3)</label>
                                <input type="file" name="preview_audio_file" class="form-control mb-2" accept="audio/*">
                                <input type="url" name="preview_audio" class="form-control" value="{{ old('preview_audio', $product->preview_audio) }}" placeholder="Or link to audio">
                                @if($product->preview_audio)
                                    <div class="mt-2">
                                        <audio controls class="w-100" style="height: 35px;">
                                            <source src="{{ $product->preview_audio }}" type="audio/mpeg">
                                        </audio>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted uppercase">PDF Sample (Read Only)</label>
                                <input type="file" name="preview_pdf_file" class="form-control mb-2" accept="application/pdf">
                                <input type="url" name="preview_pdf" class="form-control" value="{{ old('preview_pdf', $product->preview_pdf) }}" placeholder="Or link to PDF">
                                @if($product->preview_pdf)
                                    <div class="mt-2">
                                        <a href="{{ $product->preview_pdf }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-file-pdf me-1"></i> View Current Sample
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4" id="pricing_inventory_card">
                    <div class="card-header">Pricing & Inventory</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Original Price ({{ $currentCurrency ?? '$' }})</label>
                                <input type="number" step="0.01" name="price"
                                    class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price', $product->price) }}" required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Discount Price ({{ $currentCurrency ?? '$' }})</label>
                                <input type="number" step="0.01" name="discount_price" class="form-control"
                                    value="{{ old('discount_price', $product->discount_price) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                    value="{{ old('stock', $product->stock) }}" required>
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU (Optional)</label>
                                <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Brand</label>
                                <input type="text" name="brand" class="form-control"
                                    value="{{ old('brand', $product->brand) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Attributes Section -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Additional Attributes</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAttributeRow()">
                            <i class="fas fa-plus me-1"></i>Add Attribute
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="attributes-container">
                            @foreach($product->attributes as $index => $attr)
                                <div class="row g-2 mb-2 attribute-row">
                                    <div class="col-md-5">
                                        <input type="text" name="attributes[{{ $index }}][name]" class="form-control"
                                            value="{{ $attr->attr_name }}" placeholder="Attribute Name">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="attributes[{{ $index }}][value]" class="form-control"
                                            value="{{ $attr->attr_value }}" placeholder="Value">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SEO Options -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <i class="fas fa-search me-2 text-primary"></i> SEO Optimization
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control"
                                value="{{ old('meta_title', $product->meta_title) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control"
                                rows="3">{{ old('meta_description', $product->meta_description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Keywords</label>
                            <div class="tags-input-container" id="keywords-container"
                                onclick="document.getElementById('keyword-input-visual').focus()">
                                <input type="text" class="tags-input-field" id="keyword-input-visual"
                                    placeholder="Type and hit Enter">
                            </div>
                            <input type="hidden" name="meta_keywords" id="meta_keywords_hidden"
                                value="{{ old('meta_keywords', $product->meta_keywords) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">Product Image</div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div id="image-preview"
                                class="bg-light rounded p-2 mb-2 d-flex align-items-center justify-content-center"
                                style="min-height: 200px;">
                                @if($product->image)
                                    @if($product->is_cover_video)
                                        <video src="{{ strpos($product->image, 'http') === false ? asset('storage/' . $product->image) : $product->image }}"
                                            class="img-fluid rounded" style="max-height: 200px;" controls></video>
                                    @else
                                        <img src="{{ strpos($product->image, 'http') === false ? asset('storage/' . $product->image) : $product->image }}"
                                            class="img-fluid rounded" style="max-height: 200px;">
                                    @endif
                                @else
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted"></i>
                                @endif
                            </div>
                            <label class="btn btn-outline-primary w-100">
                                Change Media
                                <input type="file" name="product_image" class="d-none" id="product_image" accept="image/*,video/*">
                            </label>
                            <div class="text-muted small mt-2">Max: 200MB (Video) / 10MB (Image)</div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Gallery Images</span>
                        <span class="badge bg-primary rounded-pill"
                            id="gallery-count">{{ $product->images->count() }}</span>
                    </div>
                    <div class="card-body">
                        <!-- Existing Gallery -->
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($product->images as $image)
                                <div class="gallery-preview-item">
                                    @php
                                        $mediaUrl = strpos($image->image_url, 'http') === false ? asset('storage/' . $image->image_url) : $image->image_url;
                                    @endphp
                                    @if($image->type === 'video')
                                        <video src="{{ $mediaUrl }}" style="width: 100%; height: 100%; object-fit: cover;" onclick="openVideoModal('{{ $mediaUrl }}')"></video>
                                        <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white small p-1 text-center" style="pointer-events: none;">
                                            <i class="fas fa-video me-1"></i>
                                        </div>
                                    @else
                                        <img src="{{ $mediaUrl }}" alt="Gallery" onclick="openImageModal(this.src)">
                                    @endif
                                    <button type="button" class="gallery-delete-btn" onclick="deleteExistingImage(this, {{ $image->id }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3 text-center">
                            <label class="btn btn-outline-primary w-100 dashed-border p-3">
                                <i class="fas fa-images fa-2x mb-2 text-primary-subtle"></i><br>
                                <span>Click to add more media</span>
                                <input type="file" name="gallery_images[]" id="gallery_images" class="d-none" multiple
                                    accept="image/*,video/*">
                            </label>
                        </div>

                        <div id="gallery-preview-container" class="d-flex flex-wrap gap-2 mt-3"></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100 mb-2">Update Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('admin-scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#full_description').summernote({
                height: 300,
                placeholder: 'Write a detailed product description here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onPaste: function (e) {
                        var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                        e.preventDefault();
                        document.execCommand('insertText', false, bufferText);
                    }
                }
            });

            // Re-trigger category change for attributes
            if ($('#category_select').val()) {
                $('#category_select').change();
            }

            initTagInput('keywords-container', 'keyword-input-visual', 'meta_keywords_hidden');
            initProductTags();
        });

        document.getElementById('product_image').onchange = function (evt) {
            const [file] = evt.target.files;
            if (file) {
                const preview = document.getElementById('image-preview');
                if (file.type.startsWith('video/')) {
                    preview.innerHTML = `<video src="${URL.createObjectURL(file)}" class="img-fluid rounded" style="max-height: 200px;" controls></video>`;
                } else {
                    preview.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid rounded" style="max-height: 200px;">`;
                }
            }
        }

        // Book Preview Feedback
        const audioInput = document.querySelector('input[name="preview_audio_file"]');
        if(audioInput) {
            audioInput.onchange = function() {
                if(this.files.length > 0) {
                    const label = this.nextElementSibling;
                    if(label && label.classList.contains('form-control')) {
                        // Just a visual hint
                    }
                    alert('New Audio Preview selected: ' + this.files[0].name);
                }
            };
        }

        const pdfInput = document.querySelector('input[name="preview_pdf_file"]');
        if(pdfInput) {
            pdfInput.onchange = function() {
                if(this.files.length > 0) {
                    alert('New PDF Sample selected: ' + this.files[0].name);
                }
            };
        }

        let variantIndex = {{ $product->variants->count() }};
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
                row.className = 'd-flex gap-2 mb-2 align-items-center';
                row.innerHTML = `
                                        <input type="text" class="form-control form-control-sm" value="${v.name}" onchange="updateVariationType(${index}, 'name', this.value)" placeholder="Attribute Name">
                                        <select class="form-select form-select-sm" style="width: 120px;" onchange="updateVariationType(${index}, 'type', this.value)">
                                            <option value="text" ${v.type === 'text' ? 'selected' : ''}>Text</option>
                                            <option value="color" ${v.type === 'color' ? 'selected' : ''}>Color Hex</option>
                                        </select>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeVariationType(${index})">
                                            <i class="fas fa-times"></i>
                                        </button>`;
                container.appendChild(row);
            });
        }
        renderVariationTypes(); // Initial call

        function updateVariationType(index, field, value) {
            variationTypes[index][field] = value;
        }

        function addVariationType() {
            variationTypes.push({ id: Date.now(), name: '', type: 'text' });
            renderVariationTypes();
        }

        function removeVariationType(index) {
            variationTypes.splice(index, 1);
            renderVariationTypes();
        }

        function addVariantRow() {
            const container = document.getElementById('variants-container');
            const row = document.createElement('tr');
            row.className = 'variant-row';
            row.innerHTML = `
                                    <td><input type="text" name="variants[${variantIndex}][name]" class="form-control form-control-sm" placeholder="e.g. Red-XL"></td>
                                    <td><input type="number" step="0.01" name="variants[${variantIndex}][price]" class="form-control form-control-sm" placeholder="0.00"></td>
                                    <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm" value="0"></td>
                                    <td><input type="file" name="variants[${variantIndex}][image]" class="form-control form-control-sm" accept="image/*"></td>
                                    <td><button type="button" class="btn btn-link text-danger p-0" onclick="removeRow(this)"><i class="fas fa-times"></i></button></td>`;
            container.appendChild(row);
            variantIndex++;
        }

        function toggleProductType() {
            const type = document.getElementById('product_type').value;
            const priceInput = document.querySelector('input[name="price"]');
            const stockInput = document.querySelector('input[name="stock"]');

            document.getElementById('physical-options').style.display = (type === 'simple' || type === 'bundle' || type === 'variable' || type === 'book') ? 'block' : 'none';
            document.getElementById('digital-options').style.display = (type === 'digital' || type === 'book') ? 'block' : 'none';
            document.getElementById('bundle-options').style.display = (type === 'bundle') ? 'block' : 'none';
            document.getElementById('subscription-options').style.display = (type === 'subscription') ? 'block' : 'none';
            document.getElementById('external-options').style.display = (type === 'external') ? 'block' : 'none';
            if (document.getElementById('book-options')) {
                document.getElementById('book-options').style.display = (type === 'book') ? 'block' : 'none';
            }

            if (type === 'variable') {
                document.getElementById('variable-options').style.display = 'block';
                document.getElementById('pricing_inventory_card').style.display = 'none';
                if (priceInput) priceInput.required = false;
                if (stockInput) stockInput.required = false;
            } else {
                document.getElementById('variable-options').style.display = 'none';
                document.getElementById('pricing_inventory_card').style.display = 'block';
                if (priceInput) priceInput.required = true;
                if (stockInput) stockInput.required = true;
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
        toggleProductType(); // Initial call

        // Category Attributes with prefilled values
        const prefilledAttributes = @json($product->custom_attributes ?? []);
        $('#category_select').change(function () {
            let catId = $(this).find(':selected').data('id');
            if (!catId) { $('#category-attributes-container').html(''); return; }
            $.get(`/admin/categories/${catId}/attributes`, function (schema) {
                let html = '';
                if (Array.isArray(schema) && schema.length > 0) {
                    html += '<div class="card mb-4"><div class="card-header">Category Specifics</div><div class="card-body"><div class="row">';
                    schema.forEach(attr => {
                        let selectedVal = prefilledAttributes[attr.name] || '';
                        html += '<div class="col-md-6 mb-3"><label class="form-label">' + attr.name + '</label>';
                        if (attr.type === 'select') {
                            html += '<select name="custom_attributes[' + attr.name + ']" class="form-select">';
                            let opts = typeof attr.options === 'string' ? attr.options.split(',') : [];
                            opts.forEach(opt => {
                                let sel = (opt.trim() === selectedVal) ? 'selected' : '';
                                html += '<option value="' + opt.trim() + '" ' + sel + '>' + opt.trim() + '</option>';
                            });
                            html += '</select>';
                        } else {
                            html += '<input type="' + attr.type + '" name="custom_attributes[' + attr.name + ']" class="form-control" value="' + selectedVal + '">';
                        }
                        html += '</div>';
                    });
                    html += '</div></div></div>';
                }
                $('#category-attributes-container').html(html);
            });
        });

        let attrIndex = {{ $product->attributes->count() }};
        function addAttributeRow() {
            const container = document.getElementById('attributes-container');
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 attribute-row';
            row.innerHTML = `
                                    <div class="col-md-5"><input type="text" name="attributes[${attrIndex}][name]" class="form-control" placeholder="Name"></div>
                                    <div class="col-md-6"><input type="text" name="attributes[${attrIndex}][value]" class="form-control" placeholder="Value"></div>
                                    <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></div>`;
            container.appendChild(row);
            attrIndex++;
        }

        function removeRow(btn) {
            btn.closest('tr') ? btn.closest('tr').remove() : btn.closest('.attribute-row').remove();
        }

        // Gallery Handling
        const galleryInput = document.getElementById('gallery_images');
        const galleryPreview = document.getElementById('gallery-preview-container');
        let galleryFiles = new DataTransfer();

        galleryInput.addEventListener('change', function (e) {
            const newFiles = Array.from(e.target.files);
            newFiles.forEach(file => { galleryFiles.items.add(file); });
            galleryInput.files = galleryFiles.files;
            updateGalleryPreview();
        });

        function updateGalleryPreview() {
            galleryPreview.innerHTML = '';
            Array.from(galleryFiles.files).forEach((file, index) => {
                const div = document.createElement('div');
                div.className = 'gallery-preview-item';
                const fileUrl = URL.createObjectURL(file);
                
                if (file.type.startsWith('video/')) {
                    div.innerHTML = `
                        <video src="${fileUrl}" style="width: 100%; height: 100%; object-fit: cover;" onclick="openVideoModal('${fileUrl}')"></video>
                        <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white small p-1 text-center" style="pointer-events: none;">
                            <i class="fas fa-video me-1"></i> Video
                        </div>
                        <button type="button" class="gallery-delete-btn" onclick="removeStagedImage(${index})"><i class="fas fa-times"></i></button>
                    `;
                } else {
                    div.innerHTML = `
                        <img src="${fileUrl}" onclick="openImageModal('${fileUrl}')">
                        <button type="button" class="gallery-delete-btn" onclick="removeStagedImage(${index})"><i class="fas fa-times"></i></button>
                    `;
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
            if (!confirm('Are you sure you want to delete this image?')) return;
            fetch(`/admin/products/delete-image/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(() => {
                btn.closest('.gallery-preview-item').remove();
                const countEl = document.getElementById('gallery-count');
                countEl.textContent = parseInt(countEl.textContent) - 1;
            });
        }

        function openImageModal(src) {
            const modalHtml = `
                <div class="modal fade" id="mediaViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-transparent border-0 shadow-none">
                            <div class="modal-body p-0 text-center">
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow" data-bs-dismiss="modal" style="z-index: 1070; background-color: white; padding: 0.5rem;"></button>
                                <img src="${src}" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
                            </div>
                        </div>
                    </div>
                </div>
            `;
            showModal(modalHtml);
        }

        function openVideoModal(src) {
            const modalHtml = `
                <div class="modal fade" id="mediaViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-transparent border-0 shadow-none">
                            <div class="modal-body p-0 text-center">
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow" data-bs-dismiss="modal" style="z-index: 1070; background-color: white; padding: 0.5rem;"></button>
                                <video src="${src}" class="img-fluid rounded shadow-lg" style="max-height: 85vh;" controls autoplay></video>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            showModal(modalHtml);
        }

        function showModal(html) {
            const existing = document.getElementById('mediaViewModal');
            if (existing) existing.remove();
            document.body.insertAdjacentHTML('beforeend', html);
            new bootstrap.Modal(document.getElementById('mediaViewModal')).show();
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

        // Tagging Logic
        function initTagInput(containerId, visualInputId, hiddenInputId) {
            const container = document.getElementById(containerId);
            const visualInput = document.getElementById(visualInputId);
            const hiddenInput = document.getElementById(hiddenInputId);
            if (!container || !visualInput || !hiddenInput) return;

            let tags = hiddenInput.value ? hiddenInput.value.split(',').map(t => t.trim()).filter(t => t) : [];

            const render = () => {
                container.querySelectorAll('.tag-pill').forEach(t => t.remove());
                tags.forEach((tag, i) => {
                    const pill = document.createElement('div');
                    pill.className = 'tag-pill';
                    pill.innerHTML = `<span>${tag}</span><span class="remove-tag" data-index="${i}">&times;</span>`;
                    pill.querySelector('.remove-tag').onclick = () => { tags.splice(i, 1); render(); hiddenInput.value = tags.join(','); };
                    container.insertBefore(pill, visualInput);
                });
            };

            visualInput.onkeydown = (e) => {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    const val = visualInput.value.trim();
                    if (val && !tags.includes(val)) { tags.push(val); render(); hiddenInput.value = tags.join(','); }
                    visualInput.value = '';
                }
            };
            render();
        }

        function initProductTags() {
            const input = document.getElementById('product-tags-input');
            const dropdown = document.getElementById('product-tags-dropdown');
            const listContainer = document.getElementById('product-tags-list');
            const hiddenInput = document.getElementById('product_tags_hidden');
            if (!input || !dropdown || !listContainer || !hiddenInput) return;

            let tags = hiddenInput.value ? hiddenInput.value.split(',').map(t => t.trim()).filter(t => t) : [];

            const render = () => {
                listContainer.innerHTML = '';
                tags.forEach((tag, i) => {
                    const el = document.createElement('div');
                    el.className = 'tag-pill bg-primary text-white border-0';
                    el.innerHTML = `<span>${tag}</span><span class="remove-tag ms-2">&times;</span>`;
                    el.querySelector('.remove-tag').onclick = () => { tags.splice(i, 1); render(); hiddenInput.value = tags.join(','); };
                    listContainer.appendChild(el);
                });
            };

            input.oninput = function () {
                const q = this.value.trim();
                if (q.length < 1) { dropdown.style.display = 'none'; return; }
                fetch(`{{ route('admin.product-tags.search') }}?q=${q}`).then(r => r.json()).then(data => {
                    dropdown.innerHTML = '';
                    if (data.length > 0) {
                        dropdown.style.display = 'block';
                        data.forEach(tag => {
                            const a = document.createElement('a');
                            a.className = 'list-group-item list-group-item-action';
                            a.textContent = tag.name;
                            a.onclick = () => { if (!tags.includes(tag.name)) { tags.push(tag.name); render(); hiddenInput.value = tags.join(','); } input.value = ''; dropdown.style.display = 'none'; };
                            dropdown.appendChild(a);
                        });
                    } else { dropdown.style.display = 'none'; }
                });
            };

            input.onkeydown = (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const val = input.value.trim();
                    if (val && !tags.includes(val)) {
                        fetch('{{ route("admin.product-tags.store") }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ name: val }) });
                        tags.push(val); render(); hiddenInput.value = tags.join(',');
                    }
                    input.value = ''; dropdown.style.display = 'none';
                }
            };
            render();
        }
    </script>
@endpush