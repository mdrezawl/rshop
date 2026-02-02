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
            width: 100px;
            height: 100px;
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
            top: 4px;
            right: 4px;
            background: rgba(255, 0, 0, 0.8);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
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
            min-height: 45px;
            cursor: text;
        }

        .tags-input-container:focus-within {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .tag-pill {
            background-color: #f0f4ff;
            color: #3f72af;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid #dbe2ef;
        }

        .tag-pill .remove-tag {
            cursor: pointer;
            color: #64748b;
            font-size: 1.25rem;
            line-height: 0.8;
        }

        .tag-pill .remove-tag:hover {
            color: #ef4444;
        }

        .tags-input-field {
            border: none;
            outline: none;
            flex-grow: 1;
            min-width: 150px;
            background: transparent;
            padding: 0.25rem 0;
            color: #1e293b;
        }
    </style>
@endpush

@section('title', 'Edit Product - ' . $product->name)

@section('content')
    <div class="container-fluid py-4">
        <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold py-3">Basic Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted small uppercase">Product Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $product->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted small uppercase">Short Description</label>
                                <textarea name="short_description" class="form-control"
                                    rows="2">{{ old('short_description', $product->short_description) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted small uppercase">Full Description</label>
                                <textarea name="description" id="full_description" class="form-control"
                                    rows="6">{{ old('description', $product->description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Product Type & Category -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold py-3">Type & Categorization</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Product Type</label>
                                    <select name="product_type" id="product_type" class="form-select"
                                        onchange="toggleProductType()">
                                        <option value="simple" {{ (old('product_type', $product->product_type) == 'simple') ? 'selected' : '' }}>Simple Physical Product</option>
                                        <option value="variable" {{ (old('product_type', $product->product_type) == 'variable') ? 'selected' : '' }}>Variable Product</option>
                                        <option value="digital" {{ (old('product_type', $product->product_type) == 'digital') ? 'selected' : '' }}>Digital Product</option>
                                        <option value="subscription" {{ (old('product_type', $product->product_type) == 'subscription') ? 'selected' : '' }}>Subscription Plan</option>
                                        <option value="bundle" {{ (old('product_type', $product->product_type) == 'bundle') ? 'selected' : '' }}>Product Bundle</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <select name="category" id="category_select" class="form-select @error('category') is-invalid @enderror" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->name }}" data-id="{{ $cat->id }}" 
                                                {{ (old('category', $product->category) == $cat->name) ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 mt-3">
                                    <label class="form-label fw-semibold">Product Tags / Keywords</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control" id="product-tags-input"
                                            placeholder="Type tag and hit Enter" autocomplete="off">
                                        <div id="product-tags-dropdown" class="list-group position-absolute w-100 shadow-sm"
                                            style="z-index: 1000; display: none; max-height: 200px; overflow-y: auto;"></div>
                                    </div>
                                    <div id="product-tags-list" class="d-flex flex-wrap gap-2 mt-2"></div>
                                    <input type="hidden" name="tags" id="product_tags_hidden" value="{{ old('tags', $product->tags) }}">
                                    <div class="form-text">Type a keyword and press Enter. It will be saved instantly. Select
                                        from dropdown if available.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Category Attributes -->
                    <div id="category-attributes-container"></div>

                    <!-- Type Specific Options -->

                    <!-- Shipping Info (Physical) -->
                    <div class="card mb-4 shadow-sm border-0" id="physical-options" style="display: none;">
                        <div class="card-header bg-white fw-bold py-3">Shipping & Dimensions</div>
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

                    <!-- Digital Files -->
                    <div class="card mb-4 shadow-sm border-0" id="digital-options" style="display: none;">
                        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                            <span>Digital Product Assets</span>
                            <button type="button" class="btn btn-sm btn-primary py-1 px-3" onclick="addDigitalAsset()">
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
                                            <tr class="small text-muted text-uppercase">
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
                                                            <a href="{{ $file->file_path }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 200px;">
                                                                {{ $file->file_path }}
                                                            </a>
                                                        @else
                                                            <a href="{{ $file->file_path }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 200px;">
                                                                {{ $file->file_name }}
                                                            </a>
                                                        @endif
                                                    </td>
                                                    <td>{{ $file->download_limit ?: 'Unlimited' }}</td>
                                                    <td class="text-center">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox" name="delete_assets[]" value="{{ $file->id }}" id="del_file_{{ $file->id }}">
                                                            <label class="form-check-label text-danger small" for="del_file_{{ $file->id }}">Delete</label>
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

                    </div>

                    <!-- Subscription Options -->
                    <div class="card mb-4 shadow-sm border-0" id="subscription-options" style="display: none;">
                        <div class="card-header bg-white fw-bold py-3">Subscription Plan Details</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Billing Cycle</label>
                                    <select name="custom_attributes[billing_cycle]" class="form-select">
                                        <option value="monthly" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'monthly') ? 'selected' : '' }}>Monthly</option>
                                        <option value="quarterly" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'quarterly') ? 'selected' : '' }}>Quarterly</option>
                                        <option value="semi_annual" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'semi_annual') ? 'selected' : '' }}>Semi-Annual</option>
                                        <option value="annual" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'annual') ? 'selected' : '' }}>Annual</option>
                                        <option value="lifetime" {{ (isset($product->custom_attributes['billing_cycle']) && $product->custom_attributes['billing_cycle'] == 'lifetime') ? 'selected' : '' }}>Lifetime</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Analysis Web URL</label>
                                    <input type="url" name="custom_attributes[analysis_url]" class="form-control"
                                        value="{{ $product->custom_attributes['analysis_url'] ?? '' }}"
                                        placeholder="https://analysis-tool.example.com">
                                    <div class="form-text">External link for the product analysis tool.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Key Features (Comma separated)</label>
                                    <textarea name="custom_attributes[plan_features]" class="form-control" rows="2"
                                        placeholder="Advanced Analytics, API Access, 24/7 Support">{{ $product->custom_attributes['plan_features'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Variations -->
                    <div class="card mb-4 shadow-sm border-0" id="variable-options" style="display: none;">
                        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                            <span>Product Variations</span>
                        </div>
                        <div class="card-body">
                             <!-- Variation Schema -->
                             <div class="mb-4 p-4 bg-light rounded-4 border">
                                <h6 class="mb-3 fw-bold">1. Define Attributes to Vary</h6>
                                <div id="variation-types-container"></div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-3" onclick="addVariationType()">
                                    <i class="fas fa-plus circle me-1"></i> Add Attribute Type
                                </button>
                            </div>

                            <h6 class="mb-3 fw-bold">2. Variant Configuration Table</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle shadow-none">
                                    <thead class="bg-light">
                                        <tr id="variant-table-head">
                                            <th>Variant Label</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Media</th>
                                            <th style="width: 50px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="variants-container"></tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary mt-2 px-3 shadow-sm" onclick="addVariantRow()">
                                <i class="fas fa-plus me-1"></i> Add Variant Option
                            </button>
                        </div>
                    </div>

                    <!-- Pricing & Inventory (Hidden for Variable) -->
                    <div class="card mb-4 shadow-sm border-0" id="pricing_inventory_card">
                        <div class="card-header bg-white fw-bold py-3">Pricing & Inventory</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Sale Price ({{ $currentCurrency ?? '$' }})</label>
                                    <input type="number" step="0.01" name="price"
                                        class="form-control" value="{{ old('price', $product->price) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Discounted Price (Optional)</label>
                                    <input type="number" step="0.01" name="discount_price" class="form-control"
                                        value="{{ old('discount_price', $product->discount_price) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Total Stock Quantity</label>
                                    <input type="number" name="stock" class="form-control"
                                        value="{{ old('stock', $product->stock) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Global SKU</label>
                                    <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                                </div>
                                <div class="col-md-12">
                                     <label class="form-label">Brand Affinity</label>
                                     <input type="text" name="brand" class="form-control" value="{{ old('brand', $product->brand) }}" placeholder="e.g. Nike, Apple, or Your Store Name">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manual Attributes -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                            <span>Key Specifications</span>
                            <button type="button" class="btn btn-sm btn-outline-primary px-3 shadow-sm" onclick="addAttributeRow()">+ Add Row</button>
                        </div>
                        <div class="card-body">
                            <div id="attributes-container">
                                @foreach($product->attributes as $idx => $attr)
                                    <div class="row g-2 mb-2 attribute-row bg-light rounded-3 p-2">
                                        <div class="col-md-5">
                                            <input type="text" name="attributes[{{$idx}}][name]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $attr->attr_name }}" placeholder="Property Name">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="attributes[{{$idx}}][value]" class="form-control form-control-sm border-0 bg-transparent fw-medium" value="{{ $attr->attr_value }}" placeholder="Property Value">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-center justify-content-center">
                                            <button type="button" class="btn btn-link text-danger p-0 shadow-none" onclick="removeRow(this)"><i class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- SEO Section -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-light fw-bold">
                            <i class="fas fa-search me-2 text-primary"></i> SEO Optimization (Meta Data)
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">SEO TITLE TAG</label>
                                <input type="text" name="meta_title" class="form-control border-primary-subtle" value="{{ old('meta_title', $product->meta_title) }}" placeholder="Default: {{ $product->name }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">META DESCRIPTION</label>
                                <textarea name="meta_description" class="form-control border-primary-subtle" rows="3" placeholder="Brief snippet for search engines">{{ old('meta_description', $product->meta_description) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">INDEXING KEYWORDS</label>
                                <div class="tags-input-container" id="keywords-container" onclick="document.getElementById('keyword-input-visual').focus()">
                                    <input type="text" class="tags-input-field" id="keyword-input-visual" placeholder="Type and press Enter">
                                </div>
                                <input type="hidden" name="meta_keywords" id="meta_keywords_hidden" value="{{ old('meta_keywords', $product->meta_keywords) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Main Image Card -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold">Cover Image</div>
                        <div class="card-body text-center">
                            <div class="position-relative mb-3">
                                <div id="image-preview" class="bg-light rounded p-2 d-flex align-items-center justify-content-center border" style="min-height: 250px;">
                                    @if($product->image)
                                        <img src="{{ $product->image }}" class="img-fluid rounded" style="max-height: 250px;">
                                    @else
                                        <i class="fas fa-image fa-4x text-muted opacity-50"></i>
                                    @endif
                                </div>
                                <label class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-3 shadow rounded-circle p-2" title="Update Image">
                                    <i class="fas fa-camera fa-fw"></i>
                                    <input type="file" name="product_image" class="d-none" id="product_image" accept="image/*">
                                </label>
                            </div>
                            <p class="text-muted small">Update product main display thumbnail. Suggested: Square 1:1 ratio.</p>
                        </div>
                    </div>

                    <!-- Gallery Card -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                            <span>Image Gallery</span>
                            <span class="badge bg-primary rounded-pill">{{ $product->images->count() }}</span>
                        </div>
                        <div class="card-body">
                            <!-- Existing Management -->
                            <div class="row g-2 mb-3">
                                @foreach($product->images as $gImg)
                                    <div class="col-4 gallery-preview-item">
                                        <img src="{{ $gImg->image_url }}" alt="Gallery" onclick="openImageModal('{{ $gImg->image_url }}')">
                                        <button type="button" class="gallery-delete-btn" onclick="deleteExistingImage(this, {{ $gImg->id }})">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <label class="btn btn-outline-primary btn-sm w-100 border-dashed py-3 mb-2 h6 d-block">
                                <i class="fas fa-plus-circle me-1"></i> Add More Images
                                <input type="file" name="gallery_images[]" id="gallery_images" class="d-none" multiple accept="image/*">
                            </label>
                            <div id="gallery-preview-container" class="d-flex flex-wrap gap-2 mt-2"></div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                        <div class="card-body p-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 shadow rounded-pill">Update Listing</button>
                            <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary w-100 rounded-pill">Cancel Changes</a>
                            <hr>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted small">ID: #{{ $product->id }}</span>
                                <span class="text-muted small">Published: {{ $product->created_at->format('M d, Y') }}</span>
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
            renderVariationTypes();
            const existingVariants = @json($product->variants);
            existingVariants.forEach(v => addVariantRow(v));
        });

        // Image Preview Handler
        document.getElementById('product_image').onchange = function (evt) {
            const [file] = evt.target.files;
            if (file) {
                document.getElementById('image-preview').innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid rounded shadow-sm" style="max-height: 250px;">`;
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
            if(!container) return;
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
                
                if(data) {
                    if(lowerName === 'color') { val = data.color; fieldName = `variants[${idx}][color]`; }
                    else if(lowerName === 'size') { val = data.size; fieldName = `variants[${idx}][size]`; }
                    else if(data.attributes && data.attributes[v.name]) { val = data.attributes[v.name]; }
                } else {
                    if(lowerName === 'color') fieldName = `variants[${idx}][color]`;
                    else if(lowerName === 'size') fieldName = `variants[${idx}][size]`;
                }

                if(v.type === 'color') {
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
            const prInv = document.getElementById('pricing_inventory_card');

            if(phys) phys.style.display = (['simple', 'bundle', 'variable'].includes(type)) ? 'block' : 'none';
            if(digi) digi.style.display = (type === 'digital') ? 'block' : 'none';
            if(bund) bund.style.display = (type === 'bundle') ? 'block' : 'none';
            if(subscription) subscription.style.display = (type === 'subscription') ? 'block' : 'none';

            if (type === 'variable') {
                if(vari) vari.style.display = 'block';
                if(prInv) prInv.style.display = 'none';
                if(priceReq) priceReq.required = false;
                if(stockReq) stockReq.required = false;
            } else {
                if(vari) vari.style.display = 'none';
                if(prInv) prInv.style.display = 'block';
                if(priceReq) priceReq.required = true;
                if(stockReq) stockReq.required = true;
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
                if(fileDiv) fileDiv.style.display = 'none';
                if(linkDiv) linkDiv.style.display = 'block';
            } else {
                if(fileDiv) fileDiv.style.display = 'block';
                if(linkDiv) linkDiv.style.display = 'none';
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

        $('#category_select').change(function() {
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

        if(galleryInput) {
            galleryInput.addEventListener('change', function (e) {
                const newFiles = Array.from(e.target.files);
                newFiles.forEach(file => { galleryFiles.items.add(file); });
                galleryInput.files = galleryFiles.files;
                updateGalleryPreview();
            });
        }

        function updateGalleryPreview() {
            if(!galleryPreview) return;
            galleryPreview.innerHTML = '';
            Array.from(galleryFiles.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const div = document.createElement('div');
                    div.className = 'gallery-preview-item staged';
                    div.innerHTML = `<img src="${e.target.result}"><button type="button" class="gallery-delete-btn" onclick="removeStagedImage(${index})"><i class="fas fa-times"></i></button>`;
                    galleryPreview.appendChild(div);
                }
                reader.readAsDataURL(file);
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
                if(response.ok) {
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