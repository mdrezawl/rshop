@php
    $img = $p->mainImage ?? \App\Models\Product::fallbackImageDataUri();
    $href = route('product.show', $p->slug ?? $p->id);
    $wishlisted = false; 
@endphp

<div class="rubbyn-product-card bg-white border h-100 d-flex flex-column position-relative" 
     style="border-color: #DBE2EF; border-radius: 8px; overflow: hidden; transition: border-color 0.2s;">
    
    <!-- Wishlist Button -->
    <button class="rubbyn-wishlist-btn position-absolute border d-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm" 
            style="width: 36px; height: 36px; top: 16px; right: 16px; z-index: 10; border-color: #DBE2EF; cursor: pointer; transition: all 0.2s;"
            onclick="event.preventDefault(); addToWishlist({{ $p->id }}, this)">
        <i class="bi {{ $wishlisted ? 'bi-heart-fill text-danger' : 'bi-heart' }}" style="color: #112D4E; font-size: 1.1rem;"></i>
    </button>

    @if($p->discount_percentage > 0)
        <div class="position-absolute bg-danger text-white px-2 py-1 fw-bold" 
             style="top: 16px; left: 16px; z-index: 10; font-size: 0.7rem; border-radius: 4px;">
            -{{ $p->discount_percentage }}%
        </div>
    @endif

    <!-- Image Section -->
    <a href="{{ $href }}" class="d-block w-100 bg-light d-flex align-items-center justify-content-center" 
       style="aspect-ratio: 1/1; padding: 10px; overflow: hidden;">
        <img src="{{ $img }}" class="rubbyn-img w-100 h-100 object-fit-contain" 
             style="transition: transform 0.3s ease;" alt="{{ $p->name }}"
             onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageDataUri() }}';" />
    </a>

    <!-- Content Section -->
    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
        <!-- Store Name (Multi-Vendor Mode) -->
        @if(is_feature_enabled('MultiVendor'))
        <div class="mb-1 fw-semibold" style="color: #3F72AF; font-size: 13px;">
            {{ $p->seller->shop_name ?? 'Official Store' }}
        </div>
        @endif
        
        <!-- Product Title -->
        <a href="{{ $href }}" class="text-decoration-none mb-2">
            <h3 class="fw-semibold m-0" 
                style="color: #112D4E; font-size: 14px; line-height: 1.4; height: 2.8em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                {{ $p->name }}
            </h3>
        </a>

        <!-- Rating (Optional Reviews Feature) -->
        @if(is_feature_enabled('ProductReviews'))
        <div class="mb-3 d-flex align-items-center" style="color: #FFC107; font-size: 14px;">
            @php $rating = $p->average_rating ?? 5; @endphp
            @for($i = 1; $i <= 5; $i++)
                <i class="bi {{ $i <= $rating ? 'bi-star-fill' : 'bi-star' }} me-1"></i>
            @endfor
            <span class="text-muted ms-1" style="font-size: 12px;">({{ $p->reviews_count ?? 0 }})</span>
        </div>
        @endif

        <!-- Price & Button Area -->
        <div class="mt-auto">
            <div class="mb-3 d-flex align-items-baseline gap-2">
                <span class="fw-bold text-black" style="font-size: 20px;">
                    {{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}
                </span>
                @if($p->price > $p->final_price)
                    <span class="text-muted text-decoration-line-through" style="font-size: 13px;">
                        {{ $currentCurrency ?? '$' }}{{ number_format($p->price, 2) }}
                    </span>
                @endif
            </div>

            <!-- E-Commerce Add to Cart / Catalog Action -->
            @if(is_feature_enabled('EcommerceCore', true))
            <button class="btn add-to-cart-btn w-100 py-2 d-flex align-items-center justify-content-center gap-2 border-0 rubbyn-btn" 
                    data-product-id="{{ $p->id }}"
                    style="background-color: #3F72AF; color: white; border-radius: 30px; font-size: 15px; font-weight: 600; box-shadow: 0 4px 6px rgba(63, 114, 175, 0.25); transition: all 0.2s; width: 100% !important; min-width: unset !important;">
                <i class="bi bi-cart3"></i>
                <span>Add to Cart</span>
            </button>
            @else
            <a href="{{ $href }}" class="btn btn-outline-primary w-100 py-2 d-flex align-items-center justify-content-center gap-1.5"
               style="border-radius: 30px; font-size: 14px; font-weight: 600;">
                <i class="bi bi-eye"></i>
                <span>View Details</span>
            </a>
            @endif
        </div>
    </div>
</div>

<style>
.rubbyn-product-card:hover {
    border-color: #3F72AF !important;
}
.rubbyn-product-card:hover .rubbyn-img {
    transform: scale(1.05);
}
.rubbyn-btn:hover {
    background-color: #112D4E !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(17, 45, 78, 0.3) !important;
}
.rubbyn-wishlist-btn:hover {
    transform: scale(1.1);
    background-color: #f8fafc !important;
}
</style>



