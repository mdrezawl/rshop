{{-- AMAZON MEGA MART BESPOKE HOMEPAGE LAYOUT --}}
<div class="amazon-theme-wrap" style="background-color: #eaeded; min-height: 100vh;">

    {{-- 1. Amazon Sub-Navigation Strip (#232f3e) --}}
    <nav class="amazon-subnav d-flex align-items-center px-3 py-2 text-white" style="background-color: #232f3e; font-size: 0.85rem; overflow-x: auto; white-space: nowrap;">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('products.index') }}" class="text-white text-decoration-none fw-bold d-flex align-items-center gap-1.5 px-2 py-1 rounded" style="border: 1px solid transparent;">
                <i class="fas fa-bars"></i> All Categories
            </a>
            @if(isset($categories) && count($categories) > 0)
                @foreach($categories->take(8) as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="text-white text-decoration-none px-2 py-1 rounded" style="border: 1px solid transparent; opacity: 0.9;">
                        {{ $cat->name }}
                    </a>
                @endforeach
            @endif
            <a href="{{ route('products.index', ['sort' => 'discount']) }}" class="text-white text-decoration-none px-2 py-1 rounded fw-semibold" style="border: 1px solid transparent; color: #febd69 !important;">
                <i class="fas fa-bolt text-warning"></i> Today's Deals
            </a>
            @if(is_feature_enabled('MultiVendor'))
            <a href="{{ route('seller.register') }}" class="text-white text-decoration-none px-2 py-1 rounded" style="border: 1px solid transparent; opacity: 0.9;">
                Sell on Rshop
            </a>
            @endif
            <a href="{{ url('/page/about-us') }}" class="text-white text-decoration-none px-2 py-1 rounded" style="border: 1px solid transparent; opacity: 0.9;">
                Customer Service
            </a>
        </div>
    </nav>

    {{-- 2. Amazon Hero Gradient Banner --}}
    <div class="amazon-hero position-relative" style="background: linear-gradient(180deg, #232f3e 0%, #37475a 45%, #eaeded 100%); padding-top: 35px; padding-bottom: 120px;">
        <div class="container-fluid px-lg-4 text-center text-white">
            <span class="badge px-3 py-1.5 mb-2 fw-bold text-uppercase" style="background: #febd69; color: #111; font-size: 0.75rem; border-radius: 4px;">
                Amazon Mega Mart Archetype Active
            </span>
            <h1 class="fw-bold mb-2 display-6" style="letter-spacing: -0.5px;">Millions of Products • Fast Free Delivery</h1>
            <p class="text-white-50 small mb-0">Shop deals in Electronics, Fashion, Home Decor, and verified seller storefronts.</p>
        </div>
    </div>

    {{-- 3. Amazon 4-in-1 Quad Feature Boxes (Overlapping Hero) --}}
    <div class="container-fluid px-lg-4" style="margin-top: -95px; position: relative; z-index: 10;">
        <div class="row g-3">
            {{-- Box 1: Gaming & Tech --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm p-3 rounded-2" style="background: #ffffff;">
                    <h5 class="fw-bold text-dark mb-3" style="font-size: 1.05rem;">Top Deals in Electronics</h5>
                    <div class="row g-2 mb-3">
                        @if(isset($shopTodayProducts) && count($shopTodayProducts) > 0)
                            @foreach($shopTodayProducts->take(4) as $p)
                            <div class="col-6">
                                <a href="{{ route('product.show', $p->slug) }}" class="text-decoration-none text-dark d-block text-center">
                                    <div class="bg-light rounded p-2 d-flex align-items-center justify-content-center" style="height: 100px;">
                                        <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" class="img-fluid" style="max-height: 85px; object-fit: contain;">
                                    </div>
                                    <span class="d-block text-truncate small mt-1 text-muted" style="font-size: 0.72rem;">{{ Str::limit($p->name, 22) }}</span>
                                </a>
                            </div>
                            @endforeach
                        @endif
                    </div>
                    <a href="{{ route('products.index') }}" class="small fw-semibold mt-auto text-decoration-none" style="color: #007185;">Explore All Electronics &rarr;</a>
                </div>
            </div>

            {{-- Box 2: Refresh Your Space --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm p-3 rounded-2" style="background: #ffffff;">
                    <h5 class="fw-bold text-dark mb-3" style="font-size: 1.05rem;">Fashion & Apparel</h5>
                    <div class="row g-2 mb-3">
                        @if(isset($newArrivalProducts) && count($newArrivalProducts) > 0)
                            @foreach($newArrivalProducts->take(4) as $p)
                            <div class="col-6">
                                <a href="{{ route('product.show', $p->slug) }}" class="text-decoration-none text-dark d-block text-center">
                                    <div class="bg-light rounded p-2 d-flex align-items-center justify-content-center" style="height: 100px;">
                                        <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" class="img-fluid" style="max-height: 85px; object-fit: contain;">
                                    </div>
                                    <span class="d-block text-truncate small mt-1 text-muted" style="font-size: 0.72rem;">{{ Str::limit($p->name, 22) }}</span>
                                </a>
                            </div>
                            @endforeach
                        @endif
                    </div>
                    <a href="{{ route('products.index') }}" class="small fw-semibold mt-auto text-decoration-none" style="color: #007185;">Discover Styles &rarr;</a>
                </div>
            </div>

            {{-- Box 3: Trending Flash Deals --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm p-3 rounded-2" style="background: #ffffff;">
                    <h5 class="fw-bold text-dark mb-3" style="font-size: 1.05rem;">Deals & Flash Sales</h5>
                    <div class="row g-2 mb-3">
                        @if(isset($flashSaleProducts) && count($flashSaleProducts) > 0)
                            @foreach($flashSaleProducts->take(4) as $p)
                            <div class="col-6">
                                <a href="{{ route('product.show', $p->slug) }}" class="text-decoration-none text-dark d-block text-center">
                                    <div class="bg-light rounded p-2 d-flex align-items-center justify-content-center" style="height: 100px;">
                                        <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" class="img-fluid" style="max-height: 85px; object-fit: contain;">
                                    </div>
                                    <span class="d-block text-truncate small mt-1 text-danger fw-bold" style="font-size: 0.72rem;">Up to 40% OFF</span>
                                </a>
                            </div>
                            @endforeach
                        @endif
                    </div>
                    <a href="{{ route('products.index') }}" class="small fw-semibold mt-auto text-decoration-none" style="color: #007185;">Shop Today's Deals &rarr;</a>
                </div>
            </div>

            {{-- Box 4: Multi-Vendor Marketplace or Customer Support --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm p-3 rounded-2 d-flex flex-column" style="background: #ffffff;">
                    @if(is_feature_enabled('MultiVendor'))
                        <h5 class="fw-bold text-dark mb-2" style="font-size: 1.05rem;">Sell on Rshop Mega Mart</h5>
                        <p class="text-muted small mb-3" style="line-height: 1.4;">Reach millions of customers with low commission and instant seller payouts.</p>
                        <div class="p-3 rounded-2 text-center my-auto" style="background: #f7fafa; border: 1px dashed #d5d9d9;">
                            <i class="fas fa-store fa-2x text-warning mb-2"></i>
                            <div class="fw-bold text-dark small">Become an Official Vendor</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Zero setup fee for first 30 days</div>
                        </div>
                        <a href="{{ route('seller.register') }}" class="btn btn-warning fw-bold mt-3 rounded-pill py-2 shadow-sm text-dark" style="background: #ffd814; border-color: #fcd200; font-size: 0.85rem;">
                            Open Seller Account
                        </a>
                    @else
                        <h5 class="fw-bold text-dark mb-2" style="font-size: 1.05rem;">Customer Care & Support</h5>
                        <p class="text-muted small mb-3" style="line-height: 1.4;">We are here to help you 24/7 with inquiries, order tracking, and guarantees.</p>
                        <div class="p-3 rounded-2 text-center my-auto" style="background: #f7fafa; border: 1px dashed #d5d9d9;">
                            <i class="fas fa-headset fa-2x text-primary mb-2"></i>
                            <div class="fw-bold text-dark small">Official Store Concierge</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Direct inquiries & corporate support</div>
                        </div>
                        <a href="{{ url('/page/about-us') }}" class="btn btn-primary fw-bold mt-3 rounded-pill py-2 shadow-sm" style="font-size: 0.85rem;">
                            Contact Store Helpdesk
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Today's Deals Horizontal Scroll Section --}}
    @if(isset($flashSaleProducts) && count($flashSaleProducts) > 0)
    <div class="container-fluid px-lg-4 mt-4">
        <div class="card border-0 shadow-sm p-3 rounded-2 bg-white">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.15rem;">Today's Lightning Deals & Offers</h5>
                    <span class="badge bg-danger rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">Limited Time</span>
                </div>
                <a href="{{ route('products.index') }}" class="small fw-semibold text-decoration-none" style="color: #007185;">See all deals &rarr;</a>
            </div>
            <div class="d-flex gap-3 overflow-auto pb-2" style="scroll-behavior: smooth;">
                @foreach($flashSaleProducts as $p)
                <div style="min-width: 210px; max-width: 210px;" class="flex-shrink-0">
                    <div class="border rounded-2 p-2 bg-white h-100 d-flex flex-column text-center">
                        <a href="{{ route('product.show', $p->slug) }}" class="d-block mb-2">
                            <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" class="img-fluid" style="height: 140px; object-fit: contain;">
                        </a>
                        <div class="d-flex align-items-center justify-content-center gap-1.5 mb-1">
                            <span class="badge bg-danger fw-bold" style="font-size: 0.7rem;">DEAL</span>
                            <span class="text-danger small fw-bold">Save Big</span>
                        </div>
                        <h6 class="text-truncate fw-normal small mb-1 text-dark">{{ $p->name }}</h6>
                        <div class="fw-bold text-dark mt-auto" style="font-size: 1.05rem;">
                            {{ $settings->currency_symbol ?? '$' }}{{ number_format($p->sale_price ?? $p->price, 2) }}
                            @if($p->sale_price && $p->sale_price < $p->price)
                            <del class="text-muted small fw-normal ms-1">{{ $settings->currency_symbol ?? '$' }}{{ number_format($p->price, 2) }}</del>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- 5. Main Amazon Product Grid --}}
    @if(isset($shopTodayProducts) && count($shopTodayProducts) > 0)
    <div class="container-fluid px-lg-4 my-4">
        <div class="card border-0 shadow-sm p-4 rounded-2 bg-white">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <h5 class="fw-bold text-dark mb-0" style="font-size: 1.15rem;">Recommended For You • Amazon Mega Mart Selection</h5>
                <span class="text-muted small">Showing {{ $shopTodayProducts->count() }} curated items</span>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-3">
                @foreach($shopTodayProducts as $p)
                <div class="col">
                    <div class="product-card h-100 d-flex flex-column text-start p-2.5 rounded-2 border" style="background: #ffffff; border-color: #e7e7e7 !important; transition: box-shadow 0.2s ease;">
                        <a href="{{ route('product.show', $p->slug) }}" class="d-block text-center mb-2" style="height: 160px;">
                            <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" class="img-fluid h-100" style="object-fit: contain;">
                        </a>
                        @if(is_feature_enabled('MultiVendor') && $p->seller)
                        <div class="small text-muted mb-0.5" style="font-size: 0.7rem;">
                            <span class="text-truncate d-inline-block" style="max-width: 100%;">Sold by: <strong style="color: #007185;">{{ $p->seller->shop_name ?? 'Rshop Verified' }}</strong></span>
                        </div>
                        @endif
                        <a href="{{ route('product.show', $p->slug) }}" class="text-decoration-none text-dark fw-normal small mb-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.35; height: 35px;">
                            {{ $p->name }}
                        </a>
                        <div class="d-flex align-items-baseline gap-1 my-1">
                            <span class="fw-bold text-dark" style="font-size: 1.1rem;">
                                {{ $settings->currency_symbol ?? '$' }}{{ number_format($p->sale_price ?? $p->price, 2) }}
                            </span>
                            @if($p->sale_price && $p->sale_price < $p->price)
                            <del class="text-muted small" style="font-size: 0.75rem;">{{ $settings->currency_symbol ?? '$' }}{{ number_format($p->price, 2) }}</del>
                            @endif
                        </div>
                        <div class="text-success small fw-semibold mb-2" style="font-size: 0.75rem;">
                            <i class="fas fa-check-circle"></i> In Stock • Free Delivery
                        </div>
                        <div class="mt-auto pt-2">
                            @if(is_feature_enabled('EcommerceCore', true))
                            <form action="{{ route('cart.add', $p->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn w-100 fw-bold rounded-pill text-dark shadow-xs" style="background: #ffd814; border: 1px solid #fcd200; font-size: 0.78rem; padding: 6px 10px;">
                                    Add to Cart
                                </button>
                            </form>
                            @else
                            <a href="{{ route('product.show', $p->slug) }}" class="btn w-100 fw-bold rounded-pill text-dark border bg-light text-center d-block text-decoration-none" style="font-size: 0.78rem; padding: 6px 10px;">
                                View Product
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- 6. Amazon Back To Top Strip --}}
    <div class="text-center py-3" style="background-color: #37475a; cursor: pointer;" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
        <span class="text-white small fw-semibold">Back to top <i class="fas fa-chevron-up ms-1"></i></span>
    </div>

</div>
