@if($section->title || $section->subtitle)
<div class="section-header d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="section-title h3 fw-bold mb-1">{{ $section->title }}</h2>
        @if($section->subtitle)<p class="text-muted mb-0 small">{{ $section->subtitle }}</p>@endif
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
</div>
@endif

@php
    $gridProducts = $section->products;
    if ($gridProducts->isEmpty()) {
        $gridProducts = \App\Models\Product::where('stock', '>', 0)
            ->with(['images', 'seller'])
            ->latest()
            ->limit(12)
            ->get();
    }
@endphp
<div class="products-grid row g-3">
    @foreach($gridProducts as $p)
        <div class="col-6 col-md-4 col-lg-3">
            @include('partials.product-card', ['p' => $p])
        </div>
    @endforeach
</div>
