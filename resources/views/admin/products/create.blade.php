@extends('layouts.admin')

@push('admin-styles')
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

        .tags-input-field {
            border: none !important;
            outline: none !important;
            background: transparent !important;
            flex-grow: 1;
            min-width: 200px;
            padding: 0.25rem 0;
            font-size: 0.95rem;
            color: #1e293b;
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

        .image-uploader-placeholder {
            border: 2px dashed #e5e7eb;
            background: #f9fafb;
            transition: all 0.3s ease;
        }

        .image-uploader-placeholder:hover {
            border-color: #667eea;
            background: #f3f4f6;
        }

        /* Variation Manager Responsive Styles */
        @media (max-width: 767.98px) {
            #variable-options .table-responsive {
                border: 0 !important;
                background: transparent !important;
                padding: 0 !important;
            }

            #variable-options .table {
                display: block;
                border: 0 !important;
            }

            #variable-options thead {
                display: none;
            }

            #variable-options tbody {
                display: block;
            }

            #variable-options tr.variant-row {
                display: block;
                background: #fff;
                border: 1px solid #e5e7eb !important;
                border-radius: 1.5rem !important;
                padding: 1.5rem;
                margin-bottom: 1.5rem;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
                position: relative;
            }

            #variable-options td {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                padding: 0.75rem 0;
                border-bottom: 1px solid #f3f4f6;
                text-align: left;
                width: 100% !important;
            }

            #variable-options td:first-child {
                border-bottom: 2px solid #667eea;
                margin-bottom: 0.5rem;
                padding-top: 0;
            }

            #variable-options td:last-child {
                border-bottom: 0;
                padding-bottom: 0;
                justify-content: center;
                margin-top: 0.5rem;
            }

            #variable-options td::before {
                content: attr(data-label);
                font-weight: 800;
                font-size: 0.65rem;
                text-transform: uppercase;
                color: #64748b;
                letter-spacing: 0.07em;
                margin-bottom: 0.5rem;
                flex-shrink: 0;
                width: 100%;
                text-align: left;
            }

            #variable-options td input,
            #variable-options td select {
                flex-grow: 1;
                width: 100% !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 10px !important;
                padding: 0.5rem 0.75rem !important;
                font-size: 0.95rem !important;
                background: #fdfdfd !important;
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02) !important;
            }

            #variable-options .form-control-color {
                width: 60px !important;
                padding: 4px !important;
                height: 38px !important;
            }

            /* Step 1 Refining */
            #variation-types-container>div {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0.75rem !important;
                border-radius: 12px !important;
                gap: 0.75rem !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important;
            }

            #variation-types-container input.form-control-sm {
                font-size: 0.95rem !important;
                padding: 0.5rem !important;
                background: #f8fafc;
                border-radius: 8px;
            }

            #variation-types-container select.form-select-sm {
                width: auto !important;
                flex-grow: 0;
                font-size: 0.9rem !important;
            }

            /* Digital Assets Responsive Styles */
            #digital-options .table-responsive {
                border: 0 !important;
                background: transparent !important;
                padding: 0.5rem !important;
            }

            #digital-options .table,
            #digital-options tbody,
            #digital-options tr {
                display: block;
            }

            #digital-options thead {
                display: none;
            }

            #digital-options tr {
                background: #fff;
                border: 1px solid #e5e7eb !important;
                border-radius: 1.25rem !important;
                padding: 1.25rem;
                margin-bottom: 1.25rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            }

            #digital-options td {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                padding: 0.75rem 0;
                border-bottom: 1px solid #f1f5f9;
            }

            #digital-options td:last-child {
                border-bottom: 0;
                padding-bottom: 0;
                align-items: center;
            }

            #digital-options td::before {
                content: attr(data-label);
                font-weight: 800;
                font-size: 0.65rem;
                text-transform: uppercase;
                color: #64748b;
                letter-spacing: 0.07em;
                margin-bottom: 0.5rem;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-main pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
            <div>
                <h3 class="fw-bold text-dark mb-1">Create New Listing</h3>
                <p class="text-muted small mb-0">List your product to reach thousands of potential buyers.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-4 rounded-pill">
                    <i class="fas fa-times me-2"></i>Discard
                </a>
            </div>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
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
                                    value="{{ old('name') }}" placeholder="Enter a descriptive product name" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted uppercase">Short Summary</label>
                                <textarea name="short_description" class="form-control" rows="2"
                                    placeholder="Brief overview for search snippets">{{ old('short_description') }}</textarea>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold text-muted uppercase">Full Description</label>
                                <textarea name="description" id="full_description" class="form-control"
                                    rows="10">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Classification Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        style="animation-delay: 0.15s;">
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
                                        <option value="simple" selected>Simple Physical Item</option>
                                        <option value="variable">Variable (Colors/Sizes)</option>
                                        <option value="book">Book / Publishing</option>
                                        <option value="digital">Digital Assets / Downloads</option>
                                        <option value="external">External / Affiliate Product</option>
                                        <option value="subscription">Recurring Subscription</option>
                                        <option value="bundle">Product Bundle Pack</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">Primary Category *</label>
                                    <select name="category" id="category_select"
                                        class="form-select py-2 @error('category') is-invalid @enderror" required>
                                        <option value="">Select a category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->name }}" data-id="{{ $cat->id }}" {{ old('category') == $cat->name ? 'selected' : '' }}>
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
                                    <input type="hidden" name="tags" id="product_tags_hidden" value="{{ old('tags') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Sections Area -->
                    <div id="category-attributes-container"></div>

                    <!-- Logistics Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="physical-options" style="animation-delay: 0.2s;">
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
                                        value="{{ old('weight') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Length (cm)</label>
                                    <input type="number" step="0.01" name="length" class="form-control"
                                        value="{{ old('length') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Width (cm)</label>
                                    <input type="number" step="0.01" name="width" class="form-control"
                                        value="{{ old('width') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Height (cm)</label>
                                    <input type="number" step="0.01" name="height" class="form-control"
                                        value="{{ old('height') }}">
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
                                    <label class="form-label small fw-bold text-muted">BILLING PERIOD</label>
                                    <select name="custom_attributes[billing_cycle]" class="form-select">
                                        <option value="monthly">Monthly</option>
                                        <option value="quarterly">Quarterly</option>
                                        <option value="semi_annual">Semi-Annual</option>
                                        <option value="annual">Annual</option>
                                        <option value="lifetime">One-time / Lifetime</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">EXTERNAL PORTAL URL</label>
                                    <input type="url" name="custom_attributes[analysis_url]" class="form-control"
                                        placeholder="https://portal.yourshop.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">CORE FEATURES (ONE PER LINE)</label>
                                    <textarea name="custom_attributes[plan_features]" class="form-control" rows="3"
                                        placeholder="Premium Support&#10;Unlimited Access&#10;API Key Included"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- External Affiliate Options -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="external-options" style="display: none;">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 fw-bold text-dark"><i
                                    class="fas fa-external-link-alt me-3 text-primary"></i>Affiliate / External Details</h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-muted uppercase">Product URL *</label>
                                    <input type="url" name="external_url" class="form-control"
                                        placeholder="https://example.com/...">
                                    <small class="text-muted">The destination link when the user clicks the buy
                                        button.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted uppercase">Button Text</label>
                                    <input type="text" name="external_button_text" class="form-control"
                                        placeholder="Get it Now">
                                    <small class="text-muted">Default: "Buy Now"</small>
                                </div>
                            </div>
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
                                    <input type="text" name="author" class="form-control" placeholder="e.g. Morgan Housel" value="{{ old('author') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted uppercase">Narrator (Optional)</label>
                                    <input type="text" name="narrator" class="form-control" placeholder="For audiobooks" value="{{ old('narrator') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted uppercase">Publisher</label>
                                    <input type="text" name="publisher" class="form-control" placeholder="e.g. Harriman House" value="{{ old('publisher') }}">
                                </div>
                            </div>
                            <div class="row g-4 mb-4">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-muted uppercase">Publication Date</label>
                                    <input type="date" name="publication_date" class="form-control" value="{{ old('publication_date') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-muted uppercase">Language</label>
                                    <input type="text" name="language" class="form-control" placeholder="e.g. English" value="{{ old('language', 'English') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-muted uppercase">Listening Length</label>
                                    <input type="text" name="listening_length" class="form-control" placeholder="e.g. 5h 53m" value="{{ old('listening_length') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-muted uppercase">Format Detail</label>
                                    <input type="text" name="book_format" class="form-control" placeholder="e.g. Unabridged" value="{{ old('book_format') }}">
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-12">
                                    <div class="form-check form-switch custom-switch">
                                        <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }}>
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
                                    <input type="url" name="preview_audio" class="form-control form-control-sm"
                                        placeholder="Or enter audio URL">
                                    <small class="text-muted">Adds a "Listen Preview" button on the product page.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">PDF Sample (Read
                                        Only)</label>
                                    <input type="file" name="preview_pdf_file" class="form-control mb-2"
                                        accept="application/pdf">
                                    <input type="url" name="preview_pdf" class="form-control form-control-sm"
                                        placeholder="Or enter PDF URL">
                                    <small class="text-muted">Adds a "Read Sample" button on the product page.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Variants Console -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="variable-options" style="display: none;">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-th-list me-3 text-primary"></i>Variation
                                Manager</h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="p-3 bg-light rounded-4 mb-4 border border-dashed">
                                <h6 class="small fw-bold text-muted uppercase mb-3 text-center">Step 1: Define Attributes
                                </h6>
                                <div id="variation-types-container" class="d-flex flex-wrap gap-2 justify-content-center">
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
                                <table class="table table-hover align-middle border rounded shadow-sm overflow-hidden">
                                    <thead class="bg-light">
                                        <tr id="variant-table-head" class="small"></tr>
                                    </thead>
                                    <tbody id="variants-container"></tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm rounded-pill mt-3 px-4 shadow-sm"
                                onclick="addVariantRow()">
                                <i class="fas fa-plus me-1"></i> Add Variant Option
                            </button>
                        </div>
                    </div>

                    <!-- Commercials Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        id="pricing_inventory_card" style="animation-delay: 0.25s;">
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
                                            value="{{ old('price') }}" required>
                                    </div>
                                    @error('price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted uppercase">Promotional Price</label>
                                    <div class="input-group">
                                        <span
                                            class="input-group-text bg-light border-end-0">{{ $currentCurrency ?? '$' }}</span>
                                        <input type="number" step="0.01" name="discount_price"
                                            class="form-control py-2 ps-2 border-start-0"
                                            value="{{ old('discount_price') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted uppercase">Stock Quantity *</label>
                                    <input type="number" name="stock"
                                        class="form-control py-2 @error('stock') is-invalid @enderror"
                                        value="{{ old('stock', 0) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted uppercase">Global SKU</label>
                                    <input type="text" name="sku" class="form-control py-2" value="{{ old('sku') }}"
                                        placeholder="Unique identifier">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted uppercase">Manufacturer</label>
                                    <input type="text" name="brand" class="form-control py-2" value="{{ old('brand') }}"
                                        placeholder="Brand name">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Section -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInUp"
                        style="animation-delay: 0.3s;">
                        <div class="card-header bg-white py-3 border-bottom-0 border-top mt-2">
                            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="fas fa-search-plus me-3 text-primary"></i>Marketing & SEO
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted uppercase">Meta Title Tag</label>
                                <input type="text" name="meta_title" class="form-control py-2"
                                    value="{{ old('meta_title') }}" placeholder="Optimize for search engines">
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted uppercase">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2"
                                    placeholder="Compelling summary for Google search results">{{ old('meta_description') }}</textarea>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold text-muted uppercase">Meta Keywords</label>
                                <div class="tags-input-container border rounded-3 p-2 bg-light" id="keywords-container"
                                    onclick="document.getElementById('keyword-input-visual').focus()">
                                    <input type="text" class="tags-input-field" id="keyword-input-visual"
                                        placeholder="Type key term and hit Enter">
                                </div>
                                <input type="hidden" name="meta_keywords" id="meta_keywords_hidden"
                                    value="{{ old('meta_keywords') }}">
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
                                <div class="text-center p-4">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary opacity-50 mb-3"></i>
                                    <p class="text-muted small mb-0">Drag and drop or click to upload cover image</p>
                                </div>
                            </div>
                            <label class="btn btn-primary w-100 rounded-pill mt-4 shadow-sm py-2">
                                <i class="fas fa-camera me-2"></i>Choose Media
                                <input type="file" name="product_image" class="d-none" id="product_image" accept="image/*,video/*">
                            </label>
                            <div class="text-muted small mt-2">Max: 200MB (Video) / 10MB (Image)</div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInRight"
                        style="animation-delay: 0.15s;">
                        <div
                            class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark">Image Gallery</h5>
                            <span class="badge bg-primary rounded-pill shadow-sm" id="gallery-count">0</span>
                        </div>
                        <div class="card-body pt-0">
                            <div
                                class="gallery-upload-zone border border-dashed rounded-4 p-4 text-center bg-light-subtle cursor-pointer mb-3">
                                <label class="w-100 cursor-pointer mb-0">
                                    <i class="fas fa-images fa-2x text-muted opacity-50 mb-2"></i>
                                    <div class="small fw-bold">Select Multiple Media</div>
                                    <div class="text-muted small mt-1">Accepts images and videos (Max 200MB)</div>
                                    <input type="file" name="gallery_images[]" id="gallery_images" class="d-none" multiple
                                        accept="image/*,video/*">
                                </label>
                            </div>
                            <div id="gallery-preview-container" class="d-grid gap-2"
                                style="grid-template-columns: repeat(3, 1fr);"></div>
                        </div>
                    </div>

                    <!-- Additional Properties -->
                    <div class="card shadow-sm border-0 rounded-4 mb-4 animate__animated animate__fadeInRight"
                        style="animation-delay: 0.25s;">
                        <div
                            class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark">Technical Specs</h5>
                            <button type="button" class="btn btn-link text-primary p-0 text-decoration-none fw-bold small"
                                onclick="addAttributeRow()">
                                <i class="fas fa-plus me-1"></i>ADD
                            </button>
                        </div>
                        <div class="card-body pt-0">
                            <div id="attributes-container" class="d-flex flex-column gap-2 mb-3"></div>
                            <p class="text-muted small italic">Specify technical details like Material, Color, Dimensions,
                                etc.</p>
                        </div>
                    </div>

                    <div class="card shadow rounded-4 sticky-top border-0 overflow-hidden" style="top: 2rem;">
                        <div class="card-body p-4 bg-gradient-brand">
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 shadow-lg rounded-pill fw-bold"
                                id="publishBtn">
                                Publish Product
                            </button>
                            <p class="text-center text-muted small mb-0 fw-bold">Ready to launch? Hit publish to go live!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('admin-scripts')
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#full_description').summernote({
                height: 400,
                placeholder: 'Craft a compelling story for your product...',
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

            // Initialize Product Tags (Autocomplete + Instant Save)
            initProductTags();
            // Initialize Meta Keywords
            initTagInput('keywords-container', 'keyword-input-visual', 'meta_keywords_hidden');

            renderVariationTypes();
            toggleProductType();
        });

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
                row.className = 'd-flex gap-2 mb-3 align-items-center bg-white rounded-3 p-2 border shadow-sm';
                row.innerHTML = `
                                            <div class="flex-grow-1">
                                                <input type="text" class="form-control form-control-sm border-0 fw-bold" value="${v.name}" 
                                                        onchange="updateVariationType(${index}, 'name', this.value)" placeholder="Attribute Name (e.g. Color)">
                                            </div>
                                            <div style="width: 110px;">
                                                <select class="form-select form-select-sm border-0 bg-light-subtle rounded-pill px-3" 
                                                        onchange="updateVariationType(${index}, 'type', this.value)">
                                                    <option value="text" ${v.type === 'text' ? 'selected' : ''}>Text</option>
                                                    <option value="color" ${v.type === 'color' ? 'selected' : ''}>Color</option>
                                                </select>
                                            </div>
                                            <button type="button" class="btn btn-outline-danger btn-sm border-0 rounded-circle" style="width: 32px; height: 32px;" onclick="removeVariationType(${index})">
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

            let html = `<th class="bg-light">Variant Label</th>`;
            variationTypes.forEach(v => {
                html += `<th class="bg-light">${v.name || 'Attr'}</th>`;
            });
            html += `<th class="bg-light">Price</th><th class="bg-light">Stock</th><th class="bg-light">Media</th><th class="bg-light" style="width: 40px;"></th>`;
            tr.innerHTML = html;
        }

        function addVariantRow() {
            const container = document.getElementById('variants-container');
            if (!container) return;
            const row = document.createElement('tr');
            row.className = 'variant-row';

            let cells = `<td data-label="Label"><input type="text" name="variants[${variantIndex}][name]" class="form-control form-control-sm border-0 shadow-none" placeholder="e.g. Red-XL"></td>`;

            variationTypes.forEach(v => {
                let inputHtml = '';
                let lowerName = (v.name || '').toLowerCase();
                let fieldName = '';

                if (lowerName === 'color') fieldName = `variants[${variantIndex}][color]`;
                else if (lowerName === 'size') fieldName = `variants[${variantIndex}][size]`;
                else {
                    let key = v.name || `attr_${v.id}`;
                    fieldName = `variants[${variantIndex}][attributes][${key}]`;
                }

                if (v.type === 'color') {
                    inputHtml = `<input type="color" name="${fieldName}" class="form-control form-control-color w-100 shadow-sm border-0" style="height: 31px; padding: 2px;" title="Choose color">`;
                } else {
                    inputHtml = `<input type="text" name="${fieldName}" class="form-control form-control-sm border-0" placeholder="${v.name}">`;
                }
                cells += `<td data-label="${v.name || 'Value'}">${inputHtml}</td>`;
            });

            cells += `
                                        <td data-label="Price"><input type="number" step="0.01" name="variants[${variantIndex}][price]" class="form-control form-control-sm border-0" placeholder="0.00"></td>
                                        <td data-label="Stock"><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm border-0" value="0"></td>
                                        <td data-label="Media" class="text-center">
                                            <label class="btn btn-light btn-sm border-0 p-1">
                                                <i class="fas fa-camera small"></i>
                                                <input type="file" name="variants[${variantIndex}][image]" class="d-none" accept="image/*">
                                            </label>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-link text-danger p-0 shadow-none border-0" onclick="removeRow(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    `;

            row.innerHTML = cells;
            container.appendChild(row);
            variantIndex++;
        }

        function toggleProductType() {
            const type = document.getElementById('product_type').value;
            const priceReq = document.querySelector('input[name="price"]');
            const stockReq = document.querySelector('input[name="stock"]');

            const physical = document.getElementById('physical-options');
            const digital = document.getElementById('digital-options');
            const bundle = document.getElementById('bundle-options');
            const subscription = document.getElementById('subscription-options');
            const variable = document.getElementById('variable-options');
            const external = document.getElementById('external-options');
            const book = document.getElementById('book-options');
            const pricingCard = document.getElementById('pricing_inventory_card');

            if (physical) physical.style.display = (type === 'simple' || type === 'bundle' || type === 'variable' || type === 'book') ? 'block' : 'none';
            if (digital) digital.style.display = (type === 'digital' || type === 'book') ? 'block' : 'none';
            if (bundle) bundle.style.display = (type === 'bundle') ? 'block' : 'none';
            if (subscription) subscription.style.display = (type === 'subscription') ? 'block' : 'none';
            if (external) external.style.display = (type === 'external') ? 'block' : 'none';
            if (book) book.style.display = (type === 'book') ? 'block' : 'none';

            if (type === 'variable') {
                if (variable) variable.style.display = 'block';
                if (pricingCard) pricingCard.style.display = 'none';
                if (priceReq) priceReq.required = false;
                if (stockReq) stockReq.required = false;
            } else {
                if (variable) variable.style.display = 'none';
                if (pricingCard) pricingCard.style.display = 'block';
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

        // Add one default row on load if type is digital
        document.addEventListener('DOMContentLoaded', function () {
            if (document.getElementById('product_type').value === 'digital') {
                addDigitalAsset();
            }
        });

        // Extend original toggleProductType to ensure digital rows
        const originalToggleProductType = toggleProductType;
        toggleProductType = function () {
            originalToggleProductType();
            const type = document.getElementById('product_type').value;
            const container = document.getElementById('digital-assets-container');
            if (type === 'digital' && container.children.length === 0) {
                addDigitalAsset();
            }
        };

        $('#category_select').change(function () {
            let catId = $(this).find(':selected').data('id');
            if (!catId) {
                $('#category-attributes-container').html('');
                return;
            }

            $.get(`/admin/categories/${catId}/attributes`, function (schema) {
                let html = '';
                if (Array.isArray(schema) && schema.length > 0) {
                    html += '<div class="card mb-4 shadow-sm border-0 animate__animated animate__fadeIn"><div class="card-header bg-white fw-bold py-3">Category Specifics</div><div class="card-body"><div class="row">';
                    schema.forEach(attr => {
                        html += '<div class="col-md-6 mb-3">';
                        html += `<label class="form-label small fw-bold text-muted uppercase">${attr.name}</label>`;
                        if (attr.type === 'select') {
                            html += `<select name="custom_attributes[${attr.name}]" class="form-select">`;
                            let opts = typeof attr.options === 'string' ? attr.options.split(',') : (attr.options || []);
                            opts.forEach(opt => { html += `<option value="${opt.trim()}">${opt.trim()}</option>`; });
                            html += '</select>';
                        } else {
                            html += `<input type="${attr.type}" name="custom_attributes[${attr.name}]" class="form-control">`;
                        }
                        html += '</div>';
                    });
                    html += '</div></div></div>';
                }
                $('#category-attributes-container').html(html);
            });
        });

        let attrInx = 1;
        function addAttributeRow() {
            const container = document.getElementById('attributes-container');
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 attribute-row shadow-sm border rounded-pill p-1 bg-light ps-3';
            row.innerHTML = `
                                        <div class="col-md-5">
                                            <input type="text" name="attributes[${attrInx}][name]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Material, Weight, etc.">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="attributes[${attrInx}][value]" class="form-control form-control-sm border-0 bg-transparent fw-bold" placeholder="Value">
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <button type="button" class="btn btn-link text-danger p-1" onclick="removeRow(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    `;
            container.appendChild(row);
            attrInx++;
        }

        function removeRow(btn) {
            btn.closest('.attribute-row') ? btn.closest('.attribute-row').remove() : (btn.closest('.variant-row') ? btn.closest('.variant-row').remove() : null);
        }

        // --- Gallery Image Handling ---
        const galInput = document.getElementById('gallery_images');
        const galPreview = document.getElementById('gallery-preview-container');
        const galCount = document.getElementById('gallery-count');
        let galFiles = new DataTransfer();

        if (galInput) {
            galInput.addEventListener('change', function (e) {
                const newFiles = Array.from(e.target.files);
                newFiles.forEach(file => {
                    let exists = Array.from(galFiles.files).some(f => f.name === file.name && f.size === file.size);
                    if (!exists) galFiles.items.add(file);
                });
                galInput.files = galFiles.files;
                updateGalPreview();
            });
        }

        function updateGalPreview() {
            if (!galPreview) return;
            galPreview.innerHTML = '';
            if (galCount) galCount.textContent = galFiles.files.length;

            Array.from(galFiles.files).forEach((file, index) => {
                const div = document.createElement('div');
                div.className = 'gallery-preview-item';
                const fileUrl = URL.createObjectURL(file);
                
                if (file.type.startsWith('video/')) {
                    div.innerHTML = `
                        <video src="${fileUrl}" style="width: 100%; height: 100%; object-fit: cover;" onclick="openVideoModal('${fileUrl}')"></video>
                        <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white small p-1 text-center" style="pointer-events: none;">
                            <i class="fas fa-video me-1"></i> Video
                        </div>
                        <button type="button" class="gallery-delete-btn" onclick="removeGalImage(${index})">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                } else {
                    div.innerHTML = `
                        <img src="${fileUrl}" alt="Preview" onclick="openImageModal('${fileUrl}')">
                        <button type="button" class="gallery-delete-btn" onclick="removeGalImage(${index})">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                }
                galPreview.appendChild(div);
            });
        }

        function removeGalImage(index) {
            const dt = new DataTransfer();
            Array.from(galFiles.files).forEach((file, i) => { if (i !== index) dt.items.add(file); });
            galFiles = dt;
            if (galInput) galInput.files = galFiles.files;
            updateGalPreview();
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
                    el.className = 'tag-pill bg-primary text-white border-0 py-2 px-3';
                    el.innerHTML = `<span>${tag}</span><span class="remove-tag text-white-50 ms-2" style="cursor: pointer;">&times;</span>`;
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
                    fetch(`{{ route('admin.product-tags.search') }}?q=${query}`)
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

                fetch('{{ route("admin.product-tags.store") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ name: name })
                }).catch(err => console.error(err));

                tags.push(name); render(); update(); input.value = ''; dropdown.style.display = 'none';
            }

            input.addEventListener('blur', () => { setTimeout(() => { dropdown.style.display = 'none'; }, 200); });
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
                linkInput.style.none = 'block'; // Wait, small typo here in my thought earlier
                linkInput.style.display = 'none';
            }
        }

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
                    pill.innerHTML = `${tag}<span class="remove-tag" onclick="removeKeyword(${idx})">&times;</span>`;
                    container.insertBefore(pill, visualInput);
                });
            };
            window.removeKeyword = (idx) => { tags.splice(idx, 1); upd(); };
            const upd = () => { hiddenInput.value = tags.join(','); render(); };

            visualInput.addEventListener('keydown', (e) => {
                if ((e.key === 'Enter' || e.key === ',') && visualInput.value.trim()) {
                    e.preventDefault();
                    visualInput.value.split(',').forEach(v => {
                        let t = v.trim();
                        if (t && !tags.includes(t)) tags.push(t);
                    });
                    visualInput.value = ''; upd();
                } else if (e.key === 'Backspace' && !visualInput.value && tags.length) {
                    tags.pop(); upd();
                }
            });
            render();
        }
    </script>
@endpush