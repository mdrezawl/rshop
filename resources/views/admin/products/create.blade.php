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

@section('admin-title', 'Create New Product')

@section('admin-content')
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">Basic Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_description" class="form-control"
                                rows="2">{{ old('short_description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Description</label>
                            <textarea name="description" id="full_description" class="form-control"
                                rows="6">{{ old('description') }}</textarea>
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
                                    <option value="simple" selected>Simple Physical Product</option>
                                    <option value="variable">Variable Product (Color, Size, etc)</option>
                                    <option value="digital">Digital Product (Download)</option>
                                    <option value="subscription">Subscription Plan</option>
                                    <option value="bundle">Product Bundle</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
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
                                <label class="form-label">Product Tags / Keywords</label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="product-tags-input"
                                        placeholder="Type tag and hit Enter" autocomplete="off">
                                    <div id="product-tags-dropdown" class="list-group position-absolute w-100 shadow-sm"
                                        style="z-index: 1000; display: none; max-height: 200px; overflow-y: auto;"></div>
                                </div>
                                <div id="product-tags-list" class="d-flex flex-wrap gap-2 mt-2"></div>
                                <input type="hidden" name="tags" id="product_tags_hidden" value="{{ old('tags') }}">
                                <div class="form-text">Type a keyword and press Enter. It will be saved instantly. Select
                                    from dropdown if available.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Category Attributes -->
                <div id="category-attributes-container"></div>

                <!-- Type Specific Options -->

                <!-- Physical Options -->
                <div class="card mb-4" id="physical-options">
                    <div class="card-header">Shipping Information</div>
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
                <div class="card mb-4" id="digital-options" style="display: none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Digital Product Assets</span>
                        <button type="button" class="btn btn-sm btn-primary" onclick="addDigitalAsset()">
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
                                        <th style="width: 150px;">Download Limit</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="digital-assets-container">
                                    <!-- Rows added via JS -->
                                </tbody>
                            </table>
                        </div>
                        <div class="form-text mt-2 text-muted">
                            <i class="fas fa-info-circle me-1"></i> You can upload multiple files or provide multiple
                            external links.
                        </div>
                    </div>
                </div>

                <!-- Bundle Options -->
                <div class="card mb-4" id="bundle-options" style="display: none;">
                    <div class="card-header">Bundle Products</div>
                    <div class="card-body">
                        <div class="form-text mb-2">Detailed bundle management will be available after saving.</div>
                        <p class="text-muted">Currently, please create the bundle product first, then manage bundled items
                            in edit mode.</p>
                    </div>
                </div>

                <!-- Variable Product Options -->
                <div class="card mb-4" id="variable-options" style="display: none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Product Variants</span>
                    </div>
                    <div class="card-body">
                        <!-- Variation Configuration -->
                        <div class="mb-4 p-3 bg-light rounded">
                            <h6 class="mb-3">1. Configure Variations</h6>
                            <div class="form-text mb-2">Define which attributes you want to vary (e.g. Color, Size).</div>
                            <div id="variation-types-container">
                                <!-- Default Types will be injected by JS -->
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2"
                                onclick="addVariationType()">
                                <i class="fas fa-plus circle me-1"></i> Add Variation Type
                            </button>
                        </div>

                        <!-- Variants Table -->
                        <h6 class="mb-3">2. Manage Variants</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="bg-white">
                                    <tr id="variant-table-head">
                                        <th>Variant Name</th>
                                        <!-- Dynamic Headers Here -->
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Image</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="variants-container">
                                    <!-- Rows -->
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
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="semi_annual">Semi-Annual</option>
                                    <option value="annual">Annual</option>
                                    <option value="lifetime">Lifetime</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Analysis Web URL</label>
                                <input type="url" name="custom_attributes[analysis_url]" class="form-control"
                                    placeholder="https://analysis-tool.example.com">
                                <div class="form-text">External link for the product analysis tool.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Key Features (Comma separated)</label>
                                <textarea name="custom_attributes[plan_features]" class="form-control" rows="2"
                                    placeholder="Advanced Analytics, API Access, 24/7 Support"></textarea>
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
                                    class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}"
                                    required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Discount Price ({{ $currentCurrency ?? '$' }})</label>
                                <input type="number" step="0.01" name="discount_price" class="form-control"
                                    value="{{ old('discount_price') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                    value="{{ old('stock', 0) }}" required>
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU (Optional)</label>
                                <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Brand</label>
                                <input type="text" name="brand" class="form-control" value="{{ old('brand') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Attributes Section (Manual) -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Additional Attributes</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAttributeRow()">
                            <i class="fas fa-plus me-1"></i>Add Attribute
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="attributes-container">
                            <!-- Rows -->
                        </div>
                        <div class="form-text mt-2 text-muted">Use attributes for constant features like Material, Origin,
                            etc.</div>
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
                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}"
                                placeholder="Leave blank to use product name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3"
                                placeholder="Brief summary for search results">{{ old('meta_description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Keywords</label>
                            <label class="form-label">Meta Keywords</label>
                            <div class="tags-input-container" id="keywords-container"
                                onclick="document.getElementById('keyword-input-visual').focus()">
                                <!-- Tags will be here -->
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
                <div class="card mb-4">
                    <div class="card-header">Product Image</div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div id="image-preview"
                                class="bg-light rounded p-2 mb-2 d-flex align-items-center justify-content-center"
                                style="min-height: 200px;">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted"></i>
                            </div>
                            <label class="btn btn-outline-primary w-100">
                                Upload from Computer
                                <input type="file" name="product_image" class="d-none" id="product_image" accept="image/*">
                            </label>
                            <div class="form-text mt-2">Recommended: 800x800px. Store on Cloudinary.</div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Gallery Images</span>
                        <span class="badge bg-primary rounded-pill" id="gallery-count">0</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 text-center">
                            <label class="btn btn-outline-primary w-100 dashed-border p-3">
                                <i class="fas fa-images fa-2x mb-2 text-primary-subtle"></i><br>
                                <span>Click to select images</span>
                                <input type="file" name="gallery_images[]" id="gallery_images" class="d-none" multiple
                                    accept="image/*">
                            </label>
                            <div class="form-text mt-1">Select multiple images for the product gallery.</div>
                        </div>

                        <div id="gallery-preview-container" class="d-flex flex-wrap gap-2 mt-3">
                            <!-- Previews will be injected here -->
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100 mb-2">Publish Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('admin-scripts')
    <!-- Summernote JS -->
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
        });
    </script>
    <script>
        document.getElementById('product_image').onchange = function (evt) {
            const [file] = evt.target.files;
            if (file) {
                document.getElementById('image-preview').innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid rounded" style="max-height: 200px;">`;
            }
        }

        let variantIndex = 1;
        let variationTypes = [
            { id: 1, name: 'Color', type: 'color' },
            { id: 2, name: 'Size', type: 'text' }
        ];

        document.addEventListener('DOMContentLoaded', function () {
            renderVariationTypes();
            toggleProductType(); // Ensure correct initial state
        });

        function renderVariationTypes() {
            const container = document.getElementById('variation-types-container');
            if (!container) return;
            container.innerHTML = '';
            variationTypes.forEach((v, index) => {
                const row = document.createElement('div');
                row.className = 'd-flex gap-2 mb-2 align-items-center';
                row.innerHTML = `
                                                                        <input type="text" class="form-control form-control-sm" value="${v.name}" 
                                                                               onchange="updateVariationType(${index}, 'name', this.value)" placeholder="Attribute Name">
                                                                        <select class="form-select form-select-sm" style="width: 120px;" 
                                                                                onchange="updateVariationType(${index}, 'type', this.value)">
                                                                            <option value="text" ${v.type === 'text' ? 'selected' : ''}>Text</option>
                                                                            <option value="color" ${v.type === 'color' ? 'selected' : ''}>Color Hex</option>
                                                                        </select>
                                                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeVariationType(${index})">
                                                                            <i class="fas fa-times"></i>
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

            let html = `<th>Variant Name</th>`;
            variationTypes.forEach(v => {
                html += `<th>${v.name || 'Attribute'}</th>`;
            });
            html += `<th>Price</th><th>Stock</th><th>Image</th><th style="width: 50px;"></th>`;
            tr.innerHTML = html;
        }

        function addVariantRow() {
            const container = document.getElementById('variants-container');
            const row = document.createElement('tr');
            row.className = 'variant-row';

            let cells = `<td><input type="text" name="variants[${variantIndex}][name]" class="form-control form-control-sm" placeholder="e.g. Red-XL"></td>`;

            variationTypes.forEach(v => {
                let inputHtml = '';
                let lowerName = (v.name || '').toLowerCase();
                let fieldName = '';

                if (lowerName === 'color') {
                    fieldName = `variants[${variantIndex}][color]`;
                } else if (lowerName === 'size') {
                    fieldName = `variants[${variantIndex}][size]`;
                } else {
                    let key = v.name || `attr_${v.id}`;
                    fieldName = `variants[${variantIndex}][attributes][${key}]`;
                }

                if (v.type === 'color') {
                    inputHtml = `<input type="color" name="${fieldName}" class="form-control form-control-color w-100" title="Choose color">`;
                } else {
                    inputHtml = `<input type="text" name="${fieldName}" class="form-control form-control-sm" placeholder="${v.name}">`;
                }
                cells += `<td>${inputHtml}</td>`;
            });

            cells += `
                                                                    <td><input type="number" step="0.01" name="variants[${variantIndex}][price]" class="form-control form-control-sm" placeholder="0.00"></td>
                                                                    <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm" value="0"></td>
                                                                    <td><input type="file" name="variants[${variantIndex}][image]" class="form-control form-control-sm" accept="image/*"></td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-link text-danger p-0" onclick="removeRow(this)">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    </td>
                                                                `;

            row.innerHTML = cells;
            container.appendChild(row);
            variantIndex++;
        }

        function toggleProductType() {
            const type = document.getElementById('product_type').value;
            const priceInput = document.querySelector('input[name="price"]');
            const stockInput = document.querySelector('input[name="stock"]');

            // Toggle Physical
            // Variable products also need shipping info if they are physical items (usually yes)
            if (type === 'simple' || type === 'bundle' || type === 'variable') {
                document.getElementById('physical-options').style.display = 'block';
            } else {
                document.getElementById('physical-options').style.display = 'none';
            }

            // Toggle Digital
            if (type === 'digital') {
                document.getElementById('digital-options').style.display = 'block';
            } else {
                document.getElementById('digital-options').style.display = 'none';
            }

            // Toggle Bundle
            if (type === 'bundle') {
                document.getElementById('bundle-options').style.display = 'block';
            } else {
                document.getElementById('bundle-options').style.display = 'none';
            }

            // Toggle Subscription
            if (type === 'subscription') {
                document.getElementById('subscription-options').style.display = 'block';
            } else {
                document.getElementById('subscription-options').style.display = 'none';
            }

            // Toggle Variable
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

        // Add one default row on load
        document.addEventListener('DOMContentLoaded', function () {
            if (document.getElementById('product_type').value === 'digital') {
                addDigitalAsset();
            }
        });

        // Update addDigitalAsset call when type changes to digital
        const originalToggleType = toggleProductType;
        toggleProductType = function () {
            originalToggleType();
            const type = document.getElementById('product_type').value;
            const container = document.getElementById('digital-assets-container');
            if (type === 'digital' && container.children.length === 0) {
                addDigitalAsset();
            }
        };

        // Initial call
        // toggleProductType(); // Done in DOMContentLoaded

        // Category Attributes
        $('#category_select').change(function () {
            let catId = $(this).find(':selected').data('id');
            if (!catId) {
                $('#category-attributes-container').html('');
                return;
            }

            $.get(`/admin/categories/${catId}/attributes`, function (schema) {
                let html = '';
                if (Array.isArray(schema) && schema.length > 0) {
                    html += '<div class="card mb-4"><div class="card-header">Category Specifics</div><div class="card-body"><div class="row">';
                    schema.forEach(attr => {
                        html += '<div class="col-md-6 mb-3">';
                        html += `<label class="form-label">${attr.name}</label>`;
                        if (attr.type === 'select') {
                            html += `<select name="custom_attributes[${attr.name}]" class="form-select">`;
                            let opts = typeof attr.options === 'string' ? attr.options.split(',') : [];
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

        let attrIndex = 1;
        function addAttributeRow() {
            const container = document.getElementById('attributes-container');
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 attribute-row';
            row.innerHTML = `
                                                                                        <div class="col-md-5">
                                                                                            <input type="text" name="attributes[${attrIndex}][name]" class="form-control" placeholder="Attribute Name">
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <input type="text" name="attributes[${attrIndex}][value]" class="form-control" placeholder="Value">
                                                                                        </div>
                                                                                        <div class="col-md-1">
                                                                                            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">
                                                                                                <i class="fas fa-trash"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    `;
            container.appendChild(row);
            attrIndex++;
        }

        function removeRow(btn) {
            btn.closest('.attribute-row') ? btn.closest('.attribute-row').remove() : (btn.closest('.variant-row') ? btn.closest('.variant-row').remove() : null);
        }

        // Gallery Image Handling
        const galleryInput = document.getElementById('gallery_images');
        const galleryPreview = document.getElementById('gallery-preview-container');
        const galleryCount = document.getElementById('gallery-count');
        let galleryFiles = new DataTransfer();

        if (galleryInput) {
            galleryInput.addEventListener('change', function (e) {
                const newFiles = Array.from(e.target.files);

                newFiles.forEach(file => {
                    // Prevent duplicates based on name and size (basic check)
                    let exists = Array.from(galleryFiles.files).some(f => f.name === file.name && f.size === file.size);
                    if (!exists) {
                        galleryFiles.items.add(file);
                    }
                });

                // Update input files
                galleryInput.files = galleryFiles.files;
                updateGalleryPreview();
            });
        }

        function updateGalleryPreview() {
            if (!galleryPreview) return;
            galleryPreview.innerHTML = '';
            if (galleryCount) galleryCount.textContent = galleryFiles.files.length;

            Array.from(galleryFiles.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const div = document.createElement('div');
                    div.className = 'gallery-preview-item';
                    div.innerHTML = `
                                                                    <img src="${e.target.result}" alt="Preview" onclick="openImageModal('${e.target.result}')" title="Click to view full size">
                                                                    <button type="button" class="gallery-delete-btn" onclick="removeGalleryImage(${index})" title="Remove">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                `;
                    galleryPreview.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }

        function removeGalleryImage(index) {
            const dt = new DataTransfer();
            Array.from(galleryFiles.files).forEach((file, i) => {
                if (i !== index) dt.items.add(file);
            });
            galleryFiles = dt;
            if (galleryInput) galleryInput.files = galleryFiles.files;
            updateGalleryPreview();
        }

        // Image View Modal
        function openImageModal(src) {
            const modalHtml = `
                                                            <div class="modal fade" id="imageViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                                    <div class="modal-content bg-transparent border-0 shadow-none">
                                                                        <div class="modal-body p-0 text-center position-relative">
                                                                            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1070; background-color: white; opacity: 1; padding: 0.5rem;"></button>
                                                                            <img src="${src}" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        `;

            // Remove existing modal if any
            const existingModal = document.getElementById('imageViewModal');
            if (existingModal) existingModal.remove();

            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('imageViewModal'));
            modal.show();

            // Cleanup on close
            document.getElementById('imageViewModal').addEventListener('hidden.bs.modal', function () {
                this.remove();
            });
        }

        // --- Keyword Tags Logic (Reusable) ---
        function initTagInput(containerId, visualInputId, hiddenInputId) {
            const container = document.getElementById(containerId);
            const visualInput = document.getElementById(visualInputId);
            const hiddenInput = document.getElementById(hiddenInputId);
            let tags = [];

            if (!container || !visualInput || !hiddenInput) return;

            // Initialize from existing value
            if (hiddenInput.value) {
                tags = hiddenInput.value.split(',').map(t => t.trim()).filter(t => t);
                renderTags();
            }

            visualInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    addTagsFromInput();
                } else if (e.key === 'Backspace' && visualInput.value === '' && tags.length > 0) {
                    tags.pop();
                    renderTags();
                    updateHiddenInput();
                }
            });

            visualInput.addEventListener('blur', function () {
                addTagsFromInput();
            });

            visualInput.addEventListener('paste', function (e) {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text');
                visualInput.value = text;
                addTagsFromInput();
            });

            function addTagsFromInput() {
                const text = visualInput.value;
                if (!text) return;

                const newTags = text.split(',')
                    .map(t => t.trim())
                    .filter(t => t && !tags.includes(t));

                if (newTags.length > 0) {
                    tags = [...tags, ...newTags];
                    renderTags();
                    updateHiddenInput();
                }
                visualInput.value = '';
            }

            function renderTags() {
                // Clear current tags from DOM (keep the input at the end)
                const existingTags = container.querySelectorAll('.tag-pill');
                existingTags.forEach(t => t.remove());

                // Insert before input
                tags.forEach((tag, index) => {
                    const tagEl = document.createElement('div');
                    tagEl.className = 'tag-pill';
                    tagEl.innerHTML = `
                                                            <span>${tag}</span>
                                                            <span class="remove-tag" data-index="${index}">&times;</span>
                                                        `;
                    // Add click handler manually to avoid global function reliance
                    tagEl.querySelector('.remove-tag').addEventListener('click', function () {
                        tags.splice(index, 1);
                        renderTags();
                        updateHiddenInput();
                    });
                    container.insertBefore(tagEl, visualInput);
                });
            }

            function updateHiddenInput() {
                hiddenInput.value = tags.join(',');
            }
        }

        // --- Advanced Product Tags (Autocomplete + Instant Save) ---
        function initProductTags() {
            const input = document.getElementById('product-tags-input');
            const dropdown = document.getElementById('product-tags-dropdown');
            const listContainer = document.getElementById('product-tags-list');
            const hiddenInput = document.getElementById('product_tags_hidden');

            if (!input || !dropdown || !listContainer || !hiddenInput) return;

            let tags = hiddenInput.value ? hiddenInput.value.split(',').map(t => t.trim()).filter(t => t) : [];
            let debounceTimer;

            // Render initial tags
            renderTags();

            // Input Event (Autocomplete)
            input.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                const query = this.value.trim();

                if (query.length < 1) {
                    dropdown.style.display = 'none';
                    return;
                }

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
                                    item.onclick = (e) => {
                                        e.preventDefault();
                                        addTag(tag.name);
                                        input.focus();
                                    };
                                    dropdown.appendChild(item);
                                });
                            } else {
                                dropdown.style.display = 'none';
                            }
                        });
                }, 300);
            });

            // Keydown Event (Enter to Add)
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    e.stopPropagation();
                    addTag(this.value);
                }
            });

            // Extra safety to prevent form submit
            input.addEventListener('keypress', function (e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                }
            });

            // Hide dropdown on blur (delayed)
            input.addEventListener('blur', function () {
                setTimeout(() => { dropdown.style.display = 'none'; }, 200);
            });

            function addTag(name) {
                name = name.trim();
                if (!name) return;

                if (tags.includes(name)) {
                    input.value = '';
                    dropdown.style.display = 'none';
                    return;
                }

                // Instant Save to Backend
                fetch('{{ route("admin.product-tags.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ name: name })
                }) // We don't wait for response to update UI, optimistic update
                    .catch(err => console.error(err));

                tags.push(name);
                renderTags();
                updateHiddenInput();
                input.value = '';
                dropdown.style.display = 'none';
            }

            function renderTags() {
                listContainer.innerHTML = '';
                tags.forEach((tag, index) => {
                    const tagEl = document.createElement('div');
                    tagEl.className = 'tag-pill bg-primary text-white border-0';
                    tagEl.innerHTML = `
                                                            <span>${tag}</span>
                                                            <span class="remove-tag text-white-50 ms-2" style="cursor: pointer;">&times;</span>
                                                        `;
                    tagEl.querySelector('.remove-tag').onclick = () => {
                        tags.splice(index, 1);
                        renderTags();
                        updateHiddenInput();
                    };
                    listContainer.appendChild(tagEl);
                });
            }

            function updateHiddenInput() {
                hiddenInput.value = tags.join(',');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Init Meta Keywords (Simple)
            initTagInput('keywords-container', 'keyword-input-visual', 'meta_keywords_hidden');
            // Init Product Tags (Advanced)
            initProductTags();
        });
    </script>
@endpush