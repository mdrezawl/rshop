@extends('layouts.seller')

@push('styles')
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
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.25rem;
            background-color: #fff;
            min-height: 38px;
            cursor: text;
        }

        .tags-input-container:focus-within {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .tag-pill {
            background-color: #e9ecef;
            color: #495057;
            padding: 0.15rem 0.5rem;
            border-radius: 50rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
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

@section('title', 'Create New Product')

@section('content')
    <div class="container-fluid py-4">
        <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold py-3">Basic Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Product Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Short Description</label>
                                <textarea name="short_description" class="form-control"
                                    rows="2">{{ old('short_description') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Description</label>
                                <textarea name="description" id="full_description" class="form-control"
                                    rows="6">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Product Type Selection -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold py-3">Product Type & Category</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Product Type</label>
                                    <select name="product_type" id="product_type" class="form-select"
                                        onchange="toggleProductType()">
                                        <option value="simple" selected>Simple Physical Product</option>
                                        <option value="variable">Variable Product (Color, Size, etc)</option>
                                        <option value="digital">Digital Product (Download)</option>
                                        <option value="subscription">Subscription Plan</option>
                                        <option value="bundle">Product Bundle</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Category</label>
                                    <select name="category" id="category_select"
                                        class="form-select @error('category') is-invalid @enderror" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->name }}" data-id="{{ $cat->id }}" {{ old('category') == $cat->name ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Product Tags / Keywords</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control" id="product-tags-input"
                                            placeholder="Type tag and hit Enter" autocomplete="off">
                                        <div id="product-tags-dropdown" class="list-group position-absolute w-100 shadow-sm"
                                            style="z-index: 1000; display: none; max-height: 200px; overflow-y: auto;">
                                        </div>
                                    </div>
                                    <div id="product-tags-list" class="d-flex flex-wrap gap-2 mt-2"></div>
                                    <input type="hidden" name="tags" id="product_tags_hidden" value="{{ old('tags') }}">
                                    <div class="form-text">Type a keyword and press Enter. It will be saved instantly.
                                        Select
                                        from dropdown if available.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Category Attributes -->
                    <div id="category-attributes-container"></div>

                    <!-- Physical Options -->
                    <div class="card mb-4 shadow-sm border-0" id="physical-options">
                        <div class="card-header bg-white fw-bold py-3">Shipping Information</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Weight (kg)</label>
                                    <input type="number" step="0.01" name="weight" class="form-control"
                                        value="{{ old('weight') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Length (cm)</label>
                                    <input type="number" step="0.01" name="length" class="form-control"
                                        value="{{ old('length') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Width (cm)</label>
                                    <input type="number" step="0.01" name="width" class="form-control"
                                        value="{{ old('width') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Height (cm)</label>
                                    <input type="number" step="0.01" name="height" class="form-control"
                                        value="{{ old('height') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Digital Options -->
                    <div class="card mb-4 shadow-sm border-0" id="digital-options" style="display: none;">
                        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                            <span>Digital Product Assets</span>
                            <button type="button" class="btn btn-sm btn-primary py-1 px-3" onclick="addDigitalAsset()">
                                <i class="fas fa-plus me-1"></i> Add Asset
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="bg-light text-muted small uppercase">
                                        <tr>
                                            <th style="width: 200px;">Type</th>
                                            <th>Asset (File or Link)</th>
                                            <th style="width: 150px;">Down. Limit</th>
                                            <th style="width: 50px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="digital-assets-container">
                                        <!-- Rows added via JS -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-text mt-2 text-muted">
                                <i class="fas fa-info-circle me-1"></i> Add multiple files or external links for your
                                digital product.
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Subscription Options -->
                <div class="card mb-4 shadow-sm border-0" id="subscription-options" style="display: none;">
                    <div class="card-header bg-white fw-bold py-3">Subscription Plan Details</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Billing Cycle</label>
                                <select name="custom_attributes[billing_cycle]" class="form-select">
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="semi_annual">Semi-Annual</option>
                                    <option value="annual">Annual</option>
                                    <option value="lifetime">Lifetime</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Analysis Web URL</label>
                                <input type="url" name="custom_attributes[analysis_url]" class="form-control"
                                    placeholder="https://analysis-tool.example.com">
                                <div class="form-text">External link for the product analysis tool.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Key Features (Comma separated)</label>
                                <textarea name="custom_attributes[plan_features]" class="form-control" rows="2"
                                    placeholder="Advanced Analytics, API Access, 24/7 Support"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Variable Product Options -->
                <div class="card mb-4 shadow-sm border-0" id="variable-options" style="display: none;">
                    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center py-3">
                        <span>Product Variants</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-4 p-3 bg-light rounded shadow-sm border">
                            <h6 class="mb-3 fw-bold">1. Configure Variations</h6>
                            <div class="form-text mb-3">Define which attributes you want to vary (e.g. Color, Size).</div>
                            <div id="variation-types-container">
                                <!-- Default Types will be injected by JS -->
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addVariationType()">
                                <i class="fas fa-plus circle me-1"></i> Add Variation Type
                            </button>
                        </div>

                        <h6 class="mb-3 fw-bold">2. Manage Variants</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="bg-light">
                                    <tr id="variant-table-head">
                                        <th>Variant Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Image</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="variants-container">
                                    <!-- Rows will be injected by JS -->
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary shadow-sm" onclick="addVariantRow()">
                            <i class="fas fa-plus me-1"></i> Add Variant Option
                        </button>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0" id="pricing_inventory_card">
                    <div class="card-header bg-white fw-bold py-3">Pricing & Inventory</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Original Price ({{ $currentCurrency ?? '$' }})</label>
                                <input type="number" step="0.01" name="price"
                                    class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}"
                                    required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Discount Price ({{ $currentCurrency ?? '$' }})</label>
                                <input type="number" step="0.01" name="discount_price" class="form-control"
                                    value="{{ old('discount_price') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                    value="{{ old('stock', 0) }}" required>
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SKU (Optional)</label>
                                <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Brand</label>
                                <input type="text" name="brand" class="form-control" value="{{ old('brand') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center py-3">
                        <span>Additional Attributes (Key Specs)</span>
                        <button type="button" class="btn btn-sm btn-outline-primary shadow-sm" onclick="addAttributeRow()">
                            <i class="fas fa-plus me-1"></i>Add Attribute
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="attributes-container"></div>
                        <div class="form-text mt-2 text-muted">Use attributes for constant features like Material, Origin,
                            etc.</div>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-light fw-bold py-3">
                        <i class="fas fa-search me-2 text-primary"></i> SEO Optimization
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small uppercase">Meta Title Tag</label>
                            <input type="text" name="meta_title" class="form-control border-primary-subtle"
                                value="{{ old('meta_title') }}" placeholder="Leave blank to use product name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small uppercase">Meta Description Snippet</label>
                            <textarea name="meta_description" class="form-control border-primary-subtle" rows="3"
                                placeholder="Brief summary for search results">{{ old('meta_description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small uppercase">Meta Keywords (for SEO)</label>
                            <div class="tags-input-container" id="keywords-container"
                                onclick="document.getElementById('keyword-input-visual').focus()">
                                <input type="text" class="tags-input-field" id="keyword-input-visual"
                                    placeholder="Type and hit Enter or Comma">
                            </div>
                            <input type="hidden" name="meta_keywords" id="meta_keywords_hidden"
                                value="{{ old('meta_keywords') }}">
                            <div class="form-text">Type a keyword and press Enter or Comma (,) to add it.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">Main Product Image</div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div id="image-preview"
                                class="bg-light rounded p-2 mb-2 d-flex align-items-center justify-content-center border"
                                style="min-height: 250px;">
                                <i class="fas fa-cloud-upload-alt fa-4x text-muted opacity-50"></i>
                            </div>
                            <label class="btn btn-primary w-100 shadow-sm mt-2 rounded-pill">
                                <i class="fas fa-camera me-1"></i> Upload Thumbnail
                                <input type="file" name="product_image" class="d-none" id="product_image" accept="image/*">
                            </label>
                            <div class="form-text mt-2 small">Recommended: 800x800px. Store on Cloudinary.</div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                        <span>Image Gallery</span>
                        <span class="badge bg-primary rounded-pill" id="gallery-count">0</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 text-center">
                            <label class="btn btn-outline-primary w-100 dashed-border p-3 border-dashed">
                                <i class="fas fa-images fa-2x mb-2 text-primary-subtle"></i><br>
                                <span class="small fw-bold">Click to select multiple images</span>
                                <input type="file" name="gallery_images[]" id="gallery_images" class="d-none" multiple
                                    accept="image/*">
                            </label>
                        </div>

                        <div id="gallery-preview-container" class="d-flex flex-wrap gap-2 mt-3 justify-content-center">
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 shadow rounded-pill">Publish
                            Listing</button>
                        <a href="{{ route('seller.products.index') }}"
                            class="btn btn-outline-secondary w-100 rounded-pill">Go Back</a>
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
                document.getElementById('image-preview').innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid rounded shadow-sm" style="max-height: 250px;">`;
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
                row.className = 'd-flex gap-2 mb-2 align-items-center bg-white rounded p-1 border';
                row.innerHTML = `
                        <input type="text" class="form-control form-control-sm border-0" value="${v.name}" 
                               onchange="updateVariationType(${index}, 'name', this.value)" placeholder="Attr Name">
                        <select class="form-select form-select-sm border-0 bg-light" style="width: 120px;" 
                                onchange="updateVariationType(${index}, 'type', this.value)">
                            <option value="text" ${v.type === 'text' ? 'selected' : ''}>Text</option>
                            <option value="color" ${v.type === 'color' ? 'selected' : ''}>Color Hex</option>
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

            let cells = `<td><input type="text" name="variants[${variantIndex}][name]" class="form-control form-control-sm border-0 shadow-none" placeholder="e.g. Red-XL"></td>`;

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
                cells += `<td>${inputHtml}</td>`;
            });

            cells += `
                    <td><input type="number" step="0.01" name="variants[${variantIndex}][price]" class="form-control form-control-sm border-0" placeholder="0.00"></td>
                    <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm border-0" value="0"></td>
                    <td class="text-center">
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
            const pricingCard = document.getElementById('pricing_inventory_card');

            if (physical) physical.style.display = (type === 'simple' || type === 'bundle' || type === 'variable') ? 'block' : 'none';
            if (digital) digital.style.display = (type === 'digital') ? 'block' : 'none';
            if (bundle) bundle.style.display = (type === 'bundle') ? 'block' : 'none';
            if (subscription) subscription.style.display = (type === 'subscription') ? 'block' : 'none';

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

            $.get(`/seller/categories/${catId}/attributes`, function (schema) {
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
                const reader = new FileReader();
                reader.onload = function (e) {
                    const div = document.createElement('div');
                    div.className = 'gallery-preview-item';
                    div.innerHTML = `
                            <img src="${e.target.result}" alt="Preview" onclick="openImageModal('${e.target.result}')">
                            <button type="button" class="gallery-delete-btn" onclick="removeGalImage(${index})">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                    galPreview.appendChild(div);
                }
                reader.readAsDataURL(file);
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
                    <div class="modal fade" id="imageViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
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
            const existing = document.getElementById('imageViewModal');
            if (existing) existing.remove();
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            new bootstrap.Modal(document.getElementById('imageViewModal')).show();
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