@extends('layouts.admin')

@section('admin-title', 'Edit Section: ' . ucwords(str_replace('_', ' ', $section->identifier)))

@section('admin-content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <form action="{{ route('admin.home-page.update-products', $section->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary">Edit {{ ucwords(str_replace('_', ' ', $section->identifier)) }}</h5>
                    <p class="text-muted small mb-0">Customize content and select products for this section.</p>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- General Info -->
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Section Info</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Display Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $section->title }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Display Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" value="{{ $section->subtitle }}">
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                        {{ $section->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_active">Active on Homepage</label>
                                </div>
                            </div>

                            @if($section->identifier === 'flash_deals' && $flashSale)
                            <hr class="my-4">
                            <h6 class="fw-bold mb-3 text-danger"><i class="fas fa-bolt me-2"></i>Flash Sale Schedule</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Start Time</label>
                                <input type="datetime-local" name="flash_sale[start_time]" class="form-control" 
                                    value="{{ $flashSale->start_time->format('Y-m-d\TH:i') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">End Time</label>
                                <input type="datetime-local" name="flash_sale[end_time]" class="form-control" 
                                    value="{{ $flashSale->end_time->format('Y-m-d\TH:i') }}">
                                <div class="form-text small">Countdown timer will target this time.</div>
                            </div>
                            @endif
                        </div>

                        <!-- Product Selection -->
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0"><i class="fas fa-box me-2 text-success"></i>Product Selection</h6>
                                <span class="badge bg-light text-primary border small">{{ $section->products->count() }} Selected</span>
                            </div>
                            
                            <div class="mb-3">
                                <input type="text" id="productSearch" class="form-control form-control-sm mb-2" placeholder="Search products...">
                            </div>

                            <div class="product-selection-box border rounded p-2 bg-light" style="max-height: 400px; overflow-y: auto;">
                                @php $selectedIds = $section->products->pluck('id')->toArray(); @endphp
                                @foreach($products as $product)
                                <div class="form-check product-select-item p-2 mb-1 rounded bg-white border" data-name="{{ strtolower($product->name) }}">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="product_ids[]" 
                                        value="{{ $product->id }}" id="p-{{ $product->id }}"
                                        {{ in_array($product->id, $selectedIds) ? 'checked' : '' }}>
                                    <label class="form-check-label d-flex align-items-center cursor-pointer w-100" for="p-{{ $product->id }}">
                                        @if($product->image)
                                            <img src="{{ strpos($product->image, 'http') === 0 ? $product->image : asset('uploads/' . $product->image) }}" 
                                                class="rounded me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        @endif
                                        <div class="overflow-hidden">
                                            <div class="small fw-semibold text-truncate" title="{{ $product->name }}">{{ $product->name }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</div>
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            <div class="form-text small mt-2">Selected products will appear in this section in the order they were selected.</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 d-flex justify-content-between">
                    <a href="{{ route('admin.home-page.index') }}" class="btn btn-light px-4 rounded-pill">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">Update Section</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .product-selection-box::-webkit-scrollbar {
        width: 6px;
    }
    .product-selection-box::-webkit-scrollbar-thumb {
        background: #dee2e6;
        border-radius: 10px;
    }
    .product-select-item {
        transition: all 0.2s;
    }
    .product-select-item:hover {
        background-color: #f8f9fa !important;
        border-color: #3F72AF !important;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .form-check-input:checked {
        background-color: #3F72AF;
        border-color: #3F72AF;
    }
</style>

<script>
document.getElementById('productSearch').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('.product-select-item').forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(term)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>
@endsection
