{{-- RSHOP ROYAL MARKETPLACE BESPOKE HOMEPAGE LAYOUT --}}
<div class="royal-theme-wrap" style="background-color: #faf8f5; min-height: 100vh;">

    {{-- 1. Royal Gold Top Strip --}}
    <div class="royal-top-strip py-1.5 px-3 text-center text-white" style="background: linear-gradient(90deg, #0f1f4d 0%, #1e3a8a 50%, #0f1f4d 100%); font-size: 0.78rem; border-bottom: 2px solid #d4a017;">
        <span class="d-inline-flex align-items-center gap-2">
            <i class="fas fa-crown" style="color: #d4a017;"></i>
            <span><strong>Rshop Royal Marketplace</strong> &bull; Curated Luxury, Verified Sellers &amp; White-Glove VIP Support</span>
        </span>
    </div>

    {{-- 2. Royal Hero Banner with Gold Accents --}}
    <div class="royal-hero py-5" style="background: radial-gradient(circle at center, #1e3a8a 0%, #0f1f4d 100%); color: #ffffff;">
        <div class="container text-center py-4">
            <span class="badge px-3 py-1.5 mb-3 fw-bold text-uppercase" style="background: #d4a017; color: #0f1f4d; font-size: 0.72rem; letter-spacing: 1.5px; border-radius: 30px;">
                <i class="fas fa-gem me-1"></i> Royal Prestige Collection
            </span>
            <h1 class="display-5 fw-bold mb-3" style="font-family: 'Playfair Display', Georgia, serif; letter-spacing: -0.5px;">
                Exceptional Quality. Timeless Elegance.
            </h1>
            <p class="lead text-white-50 mx-auto mb-4" style="max-width: 650px; font-size: 1rem;">
                Explore bespoke artisan goods, high-end electronics, and authenticated boutique creations from elite verified vendors.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('products.index') }}" class="btn px-4 py-2.5 fw-bold rounded-pill text-dark shadow-sm" style="background: #d4a017; border: 1px solid #c59313; font-size: 0.9rem;">
                    <i class="fas fa-compass me-1"></i> Explore Royal Catalog
                </a>
                @if(is_feature_enabled('MultiVendor'))
                <a href="{{ route('seller.register') }}" class="btn px-4 py-2.5 fw-bold rounded-pill text-white shadow-sm" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(212,160,23,0.6); font-size: 0.9rem;">
                    <i class="fas fa-store me-1"></i> Apply as VIP Vendor
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 3. Royal Prestige Guarantees Strip --}}
    <div class="container my-4">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 bg-white rounded-3 border shadow-2xs h-100" style="border-color: #ece7df !important;">
                    <i class="fas fa-shield-halved fa-2x mb-2" style="color: #d4a017;"></i>
                    <h6 class="fw-bold mb-1 small text-dark">100% Authenticity</h6>
                    <span class="text-muted" style="font-size: 0.72rem;">Verified sellers &amp; tamper-proof packaging</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 bg-white rounded-3 border shadow-2xs h-100" style="border-color: #ece7df !important;">
                    <i class="fas fa-plane-departure fa-2x mb-2" style="color: #d4a017;"></i>
                    <h6 class="fw-bold mb-1 small text-dark">Priority Dispatch</h6>
                    <span class="text-muted" style="font-size: 0.72rem;">Express tracked delivery globally</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 bg-white rounded-3 border shadow-2xs h-100" style="border-color: #ece7df !important;">
                    <i class="fas fa-headset fa-2x mb-2" style="color: #d4a017;"></i>
                    <h6 class="fw-bold mb-1 small text-dark">Concierge Care</h6>
                    <span class="text-muted" style="font-size: 0.72rem;">Dedicated VIP support 24/7</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 bg-white rounded-3 border shadow-2xs h-100" style="border-color: #ece7df !important;">
                    <i class="fas fa-rotate-left fa-2x mb-2" style="color: #d4a017;"></i>
                    <h6 class="fw-bold mb-1 small text-dark">Discreet Returns</h6>
                    <span class="text-muted" style="font-size: 0.72rem;">30-day effortless return guarantee</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Royal Curated Showcase Grid --}}
    @if(isset($shopTodayProducts) && count($shopTodayProducts) > 0)
    <div class="container my-5">
        <div class="text-center mb-4">
            <span class="text-uppercase small fw-bold" style="color: #d4a017; letter-spacing: 2px;">Curated Selection</span>
            <h2 class="fw-bold text-dark mt-1" style="font-family: 'Playfair Display', Georgia, serif;">Featured Royal Marketplace Goods</h2>
            <div class="mx-auto my-2" style="width: 50px; height: 3px; background: #d4a017; border-radius: 2px;"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($shopTodayProducts->take(8) as $p)
            <div class="col">
                <div class="card h-100 border-0 rounded-3 overflow-hidden d-flex flex-column" style="background: #ffffff; box-shadow: 0 4px 20px rgba(15,31,77,0.06); border: 1px solid #ece7df !important; transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <div class="position-relative p-3 bg-light text-center" style="height: 200px;">
                        <a href="{{ route('product.show', $p->slug) }}" class="d-flex align-items-center justify-content-center h-100">
                            <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" class="img-fluid" style="max-height: 180px; object-fit: contain;">
                        </a>
                        <span class="position-absolute top-0 start-0 m-2 badge px-2 py-1 shadow-2xs" style="background: #0f1f4d; color: #d4a017; font-size: 0.65rem;">
                            <i class="fas fa-certificate me-1"></i> Verified
                        </span>
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        @if(is_feature_enabled('MultiVendor') && $p->seller)
                        <span class="text-muted small mb-1" style="font-size: 0.72rem;">
                            Boutique: <strong style="color: #1e3a8a;">{{ $p->seller->shop_name ?? 'Royal Reserve' }}</strong>
                        </span>
                        @endif
                        <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.92rem; min-height: 38px; line-height: 1.4;">
                            <a href="{{ route('product.show', $p->slug) }}" class="text-dark text-decoration-none">
                                {{ Str::limit($p->name, 45) }}
                            </a>
                        </h6>

                        <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
                            <div>
                                <span class="fw-bold" style="color: #0f1f4d; font-size: 1.15rem;">
                                    {{ $settings->currency_symbol ?? '$' }}{{ number_format($p->sale_price ?? $p->price, 2) }}
                                </span>
                                @if($p->sale_price && $p->sale_price < $p->price)
                                <del class="text-muted small ms-1">{{ $settings->currency_symbol ?? '$' }}{{ number_format($p->price, 2) }}</del>
                                @endif
                            </div>

                            @if(is_feature_enabled('EcommerceCore', true))
                            <form action="{{ route('cart.add', $p->id) }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-sm px-3 fw-bold rounded-pill text-white shadow-2xs" style="background: #0f1f4d; border: 1px solid #1e3a8a; font-size: 0.78rem;">
                                    <i class="fas fa-bag-shopping me-1"></i> Acquire
                                </button>
                            </form>
                            @else
                            <a href="{{ route('product.show', $p->slug) }}" class="btn btn-sm px-3 fw-bold rounded-pill text-white shadow-2xs text-decoration-none" style="background: #0f1f4d; border: 1px solid #1e3a8a; font-size: 0.78rem;">
                                View Item
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- 5. Royal Bottom VIP Banner --}}
    <div class="py-4 text-center text-white" style="background-color: #0f1f4d; border-top: 1px solid #1e3a8a;">
        <div class="container">
            <i class="fas fa-crown fa-2x mb-2" style="color: #d4a017;"></i>
            <h5 class="fw-bold mb-1" style="font-family: 'Playfair Display', Georgia, serif;">Rshop Royal Marketplace Privilege</h5>
            <p class="text-white-50 small mb-0">Every product verified. Every seller audited. Delivered with royal excellence.</p>
        </div>
    </div>

</div>
