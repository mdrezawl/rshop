@extends('layouts.master')

@section('title', $seller->shop_name . ' - Store')

@section('content')
    <style>
        #vendor-shop-{{ $seller->id }} {
            --primary-color: {{ $seller->shopSetting->primary_color ?? '#3f72af' }};
            --primary-dark: {{ $seller->shopSetting->secondary_color ?? '#112d4e' }};
            --text-dark: {{ $seller->shopSetting->secondary_color ?? '#112d4e' }};
            --text-muted: #6b7280;
            --border-color: #dbe2ef;
            --bg-light: #f9f7f7;
            --danger-color: #ef4444;
            --success-color: #10b981;
            --warning-color: #f59e0b;
        }

        @if($seller->shopSetting && $seller->shopSetting->font_family)
        #vendor-shop-{{ $seller->id }},
        #vendor-shop-{{ $seller->id }} .product-title,
        #vendor-shop-{{ $seller->id }} h1,
        #vendor-shop-{{ $seller->id }} h2,
        #vendor-shop-{{ $seller->id }} h3,
        #vendor-shop-{{ $seller->id }} h4,
        #vendor-shop-{{ $seller->id }} h5,
        #vendor-shop-{{ $seller->id }} h6 {
            font-family: {!! $seller->shopSetting->font_family !!} !important;
        }
        @endif

        @if($seller->shopSetting && $seller->shopSetting->font_size)
        #vendor-shop-{{ $seller->id }} {
            font-size: {{ $seller->shopSetting->font_size }} !important;
        }
        @endif

        @if($seller->shopSetting && $seller->shopSetting->custom_css)
        {!! $seller->shopSetting->custom_css !!}
        @endif

        /* Hero Banner Carousel */
        .shop-banner-slide {
            height: 340px;
            background-size: cover;
            background-position: center;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .shop-banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.2) 60%, rgba(0,0,0,0) 100%);
            display: flex;
            align-items: center;
            padding: 2.5rem;
        }

        /* Voucher / Coupon Cards */
        .coupon-strip-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border: 2px dashed #3f72af33;
            border-radius: 12px;
            padding: 12px 18px;
            transition: all 0.2s ease;
        }

        .coupon-strip-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(63, 114, 175, 0.12);
        }

        /* Product Card Large */
        .product-card-large {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card-large:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .product-image {
            position: relative;
            width: 100%;
            padding-top: 100%;
            background: var(--bg-light);
            overflow: hidden;
        }

        .product-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card-large:hover .product-image img {
            transform: scale(1.08);
        }

        .product-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-card-large:hover .product-overlay {
            opacity: 1;
        }

        .overlay-btn {
            background: #fff;
            color: var(--text-dark);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .overlay-btn:hover {
            background: var(--primary-color);
            color: #fff;
            transform: scale(1.05);
        }

        .wishlist-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            background: #fff;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: all 0.2s;
            z-index: 2;
        }

        .wishlist-btn:hover {
            background: var(--danger-color);
            color: #fff;
            transform: scale(1.1);
        }

        .discount-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--danger-color);
            color: #fff;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            z-index: 2;
        }

        .compare-btn {
            position: absolute;
            top: 56px;
            right: 12px;
            width: 36px;
            height: 36px;
            background: #fff;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: all 0.2s;
            z-index: 2;
            opacity: 0;
            transform: translateX(10px);
        }

        .product-card-large:hover .compare-btn {
            opacity: 1;
            transform: translateX(0);
        }

        .compare-btn:hover {
            background: var(--primary-color);
            color: #fff;
            transform: scale(1.1) !important;
        }

        .product-info {
            padding: 1rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-vendor {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .product-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .product-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s;
        }

        .product-title a:hover {
            color: var(--primary-color);
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .stars {
            color: #fbbf24;
            font-size: 0.875rem;
        }

        .rating-count {
            color: var(--text-muted);
            font-size: 0.75rem;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .price-current {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .price-original {
            font-size: 0.875rem;
            color: var(--text-muted);
            text-decoration: line-through;
        }

        .add-to-cart-btn {
            width: 100%;
            padding: 0.75rem;
            background: #fff;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: auto;
        }

        .add-to-cart-btn:hover {
            background: var(--primary-color);
            color: #fff;
        }

        @media (max-width: 576px) {
            .shop-banner-slide {
                height: 200px;
            }
            .shop-banner-overlay {
                padding: 1rem;
            }
            .shop-banner-overlay h2 {
                font-size: 1.25rem !important;
            }
            .container {
                padding-left: 8px !important;
                padding-right: 8px !important;
            }
            .product-card-large {
                width: 100% !important;
                min-width: unset !important;
            }
            .product-image {
                padding-top: 100% !important;
            }
            .product-info {
                padding: 8px !important;
            }
            .product-title {
                font-size: 0.85rem !important;
                height: 2.4rem !important;
                line-height: 1.2rem !important;
                margin-bottom: 5px !important;
            }
            .price-current {
                font-size: 0.95rem !important;
            }
            .add-to-cart-btn {
                padding: 6px 5px !important;
                font-size: 0.75rem !important;
            }
            .g-4 {
                --bs-gutter-x: 6px !important;
                --bs-gutter-y: 6px !important;
            }
        }
    </style>

    <div class="vendor-shop-page bg-light py-4" id="vendor-shop-{{ $seller->id }}">
        <div class="container">

            <!-- Shop Header -->
            <div class="card border-0 shadow-sm mb-4 vendor-shop-header rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center text-md-start mb-3 mb-md-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mx-md-0 shadow-sm"
                                style="width: 90px; height: 90px; font-size: 2.2rem; border: 4px solid #fff;">
                                {{ strtoupper(substr($seller->shop_name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="col-md-7 text-center text-md-start">
                            <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
                                <h1 class="h3 fw-bold mb-0 text-dark">{{ $seller->shop_name }}</h1>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small">
                                    <i class="bi bi-patch-check-fill me-1"></i> Verified Store
                                </span>
                            </div>
                            <p class="text-muted small mb-2">Member since {{ $seller->created_at->format('M Y') }} &bull; <strong>{{ $totalProductCount }}</strong> Products Available</p>
                            @if($seller->description)
                                <p class="mb-0 text-secondary small">{{ Str::limit($seller->description, 150) }}</p>
                            @endif
                        </div>
                        <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                            <div class="d-flex gap-2 justify-content-center justify-content-md-end">
                                @if(Auth::check())
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#contactSellerModal">
                                        <i class="fas fa-envelope me-1"></i> Contact
                                    </button>
                                    <button class="btn {{ $isFollowing ? 'btn-success' : 'btn-primary' }} btn-sm rounded-pill px-3" id="followBtn" onclick="toggleFollow({{ $seller->id }})">
                                        <i class="fas {{ $isFollowing ? 'fa-check' : 'fa-plus' }} me-1"></i>
                                        <span id="followText">{{ $isFollowing ? 'Following' : 'Follow' }}</span>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3"><i class="fas fa-envelope me-1"></i> Contact</a>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-3"><i class="fas fa-plus me-1"></i> Follow</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping & Delivery Announcement Strip -->
                @php
                    $shopSetting = $seller->shopSetting;
                @endphp
                @if($shopSetting && ($shopSetting->free_shipping_min_amount > 0 || $shopSetting->shipping_fee || $shopSetting->estimated_delivery_days))
                    <div class="bg-primary-subtle border-top border-primary-subtle px-4 py-2 d-flex flex-wrap align-items-center justify-content-between gap-3 small">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            @if($shopSetting->free_shipping_min_amount > 0)
                                <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">
                                    <i class="bi bi-gift-fill me-1"></i> Free Shipping on orders over {{ $currentCurrency ?? '$' }}{{ number_format($shopSetting->free_shipping_min_amount, 0) }}
                                </span>
                            @endif

                            @if($shopSetting->estimated_delivery_days)
                                <span class="text-dark">
                                    <i class="bi bi-clock-history text-primary me-1"></i> Estimated Delivery: <strong>{{ $shopSetting->estimated_delivery_days }}</strong>
                                </span>
                            @endif

                            @if($shopSetting->shipping_fee)
                                <span class="text-secondary">
                                    <i class="bi bi-truck text-primary me-1"></i> Standard Shipping: <strong>{{ $currentCurrency ?? '$' }}{{ number_format($shopSetting->shipping_fee, 2) }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small">
                            <i class="bi bi-shield-lock-fill text-success me-1"></i> Safe & Tracked Delivery
                        </div>
                    </div>
                @endif
            </div>

            <!-- Shop Promotional Banners Slider -->
            @if(isset($banners) && count($banners) > 0)
                <div class="mb-4">
                    <div id="shopBannerCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4 shadow-sm">
                            @foreach($banners as $bIndex => $banner)
                                <div class="carousel-item {{ $bIndex === 0 ? 'active' : '' }}">
                                    <div class="shop-banner-slide" style="background-image: url('{{ asset($banner->image) }}');">
                                        @if($banner->title || $banner->subtitle)
                                            <div class="shop-banner-overlay">
                                                <div class="text-white max-w-lg">
                                                    @if($banner->title)
                                                        <h2 class="display-6 fw-bold mb-1 text-white">{{ $banner->title }}</h2>
                                                    @endif
                                                    @if($banner->subtitle)
                                                        <p class="lead mb-3 text-white-50 fs-6">{{ $banner->subtitle }}</p>
                                                    @endif
                                                    @if($banner->link)
                                                        <a href="{{ $banner->link }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                                            {{ $banner->button_text ?? 'Shop Now' }} <i class="bi bi-arrow-right ms-1"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @elseif($banner->link)
                                            <a href="{{ $banner->link }}" class="stretched-link" aria-label="Banner Link"></a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if(count($banners) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#shopBannerCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon p-3 bg-dark bg-opacity-50 rounded-circle" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#shopBannerCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon p-3 bg-dark bg-opacity-50 rounded-circle" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Active Shop Coupons / Voucher Strip -->
            @if(isset($coupons) && count($coupons) > 0)
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="p-2 bg-warning-subtle text-warning rounded-3"><i class="bi bi-ticket-perforated-fill fs-5"></i></span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Store Vouchers & Coupons</h6>
                                <p class="text-muted small mb-0">Collect discount codes created exclusively for {{ $seller->shop_name }}</p>
                            </div>
                        </div>
                        <div class="row g-3">
                            @foreach($coupons as $coupon)
                                <div class="col-md-6 col-lg-4">
                                    <div class="coupon-strip-card d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="fw-bold text-primary fs-5">
                                                @if($coupon->discount_type === 'percentage')
                                                    {{ $coupon->discount_value }}% OFF
                                                @else
                                                    {{ $currentCurrency ?? '$' }}{{ number_format($coupon->discount_value, 0) }} OFF
                                                @endif
                                            </div>
                                            <div class="small text-muted">
                                                @if($coupon->min_order_amount > 0)
                                                    Min Spend: {{ $currentCurrency ?? '$' }}{{ number_format($coupon->min_order_amount, 0) }}
                                                @else
                                                    No Minimum Spend
                                                @endif
                                            </div>
                                            @if($coupon->end_date)
                                                <div class="text-danger small mt-1" style="font-size: 0.72rem;">
                                                    <i class="bi bi-clock me-1"></i> Expires {{ $coupon->end_date->format('M d, Y') }}
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3 copy-coupon-btn" onclick="copyCouponCode('{{ $coupon->code }}', this)">
                                            <code>{{ $coupon->code }}</code>
                                            <i class="bi bi-clipboard ms-1"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Shop Content with Category Sidebar and Products -->
            <div class="row shop-container">
                <!-- Sidebar: Categories & Filters -->
                <div class="col-lg-3 mb-4 shop-sidebar">
                    <!-- Search inside store -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3">
                            <form action="{{ route('vendor.shop', $seller->id) }}" method="GET">
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                @if(request('sort'))
                                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                                @endif
                                <label class="form-label fw-bold small text-secondary">Search In Store</label>
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control form-control-sm rounded-start-pill border-end-0" placeholder="Search products..." value="{{ request('search') }}">
                                    <button class="btn btn-primary btn-sm rounded-end-pill px-3" type="submit">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Store Categories List -->
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px; z-index: 10;">
                        <div class="card-header bg-white border-0 pt-3 px-3 pb-2 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-grid text-primary me-2"></i>Categories</h6>
                            @if(request('category'))
                                <a href="{{ route('vendor.shop', ['sellerId' => $seller->id, 'sort' => request('sort')]) }}" class="small text-danger text-decoration-none">Clear</a>
                            @endif
                        </div>
                        <div class="list-group list-group-flush p-2" style="max-height: 60vh; overflow-y: auto;">
                            <a href="{{ route('vendor.shop', ['sellerId' => $seller->id, 'search' => request('search'), 'sort' => request('sort')]) }}"
                                class="list-group-item list-group-item-action rounded-3 mb-1 border-0 d-flex justify-content-between align-items-center {{ !request('category') ? 'active fw-bold' : '' }}">
                                <span>All Products</span>
                                <span class="badge {{ !request('category') ? 'bg-light text-primary' : 'bg-light text-muted' }} rounded-pill">{{ $totalProductCount }}</span>
                            </a>
                            @if(isset($sellerCategories) && count($sellerCategories) > 0)
                                @foreach($sellerCategories as $scat)
                                    @php
                                        $catName = is_object($scat) ? $scat->category : $scat;
                                        $catCount = is_object($scat) ? $scat->count : '';
                                        $isActive = request('category') === $catName;
                                    @endphp
                                    @if($catName)
                                        <a href="{{ route('vendor.shop', ['sellerId' => $seller->id, 'category' => $catName, 'search' => request('search'), 'sort' => request('sort')]) }}"
                                            class="list-group-item list-group-item-action rounded-3 mb-1 border-0 d-flex justify-content-between align-items-center {{ $isActive ? 'active fw-bold' : '' }}">
                                            <span>{{ $catName }}</span>
                                            @if($catCount)
                                                <span class="badge {{ $isActive ? 'bg-light text-primary' : 'bg-light text-muted' }} rounded-pill">{{ $catCount }}</span>
                                            @endif
                                        </a>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Products Grid Column -->
                <div class="col-lg-9 shop-products">
                    <!-- Filter Toolbar -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small">Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> items</span>
                                @if(request('search'))
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">Search: "{{ request('search') }}"</span>
                                @endif
                                @if(request('category'))
                                    <span class="badge bg-primary-subtle text-primary rounded-pill">Category: {{ request('category') }}</span>
                                @endif
                            </div>

                            <!-- Sorting Select -->
                            <form action="{{ route('vendor.shop', $seller->id) }}" method="GET" class="d-flex align-items-center gap-2">
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                                <label class="small text-muted mb-0 text-nowrap">Sort By:</label>
                                <select name="sort" class="form-select form-select-sm rounded-pill px-3" onchange="this.form.submit()">
                                    <option value="newest" {{ ($sort ?? '') === 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                                    <option value="best_selling" {{ ($sort ?? '') === 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                                    <option value="top_rated" {{ ($sort ?? '') === 'top_rated' ? 'selected' : '' }}>Top Rated</option>
                                    <option value="price_low" {{ ($sort ?? '') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ ($sort ?? '') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="oldest" {{ ($sort ?? '') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    @if(count($products) > 0)
                        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-4 g-4">
                            @foreach($products as $p)
                                @php
                                    $imageUrl = $p->image;
                                    if ($p->main_image) {
                                        $imageUrl = $p->main_image;
                                    } elseif ($p->image && !str_starts_with($p->image, 'http')) {
                                        $imageUrl = asset('storage/' . $p->image);
                                    } else if (!$p->image) {
                                        $imageUrl = 'https://motobros.com/wp-content/uploads/2024/09/no-image.jpeg';
                                    }
                                    $href = route('product.show', $p->slug ?? $p->id);
                                    $discountPercent = 0;
                                    if($p->discount_price && $p->discount_price < $p->price) {
                                        $discountPercent = round((($p->price - $p->discount_price) / $p->price) * 100);
                                    }
                                @endphp

                                <div class="col">
                                    <div class="product-card-large">
                                        <div class="product-image">
                                            <img src="{{ $imageUrl }}" alt="{{ $p->name }}"
                                                onerror="this.src='https://motobros.com/wp-content/uploads/2024/09/no-image.jpeg'">
                                            <div class="product-overlay">
                                                <button class="overlay-btn" onclick="openQuickView({{ $p->id }})">Quick View</button>
                                            </div>
                                            <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">♡</button>
                                            @if(is_feature_enabled('ProductCompare'))
                                                <button class="compare-btn" title="Compare" onclick="addToCompare({{ $p->id }})">
                                                    <i class="bi bi-arrow-left-right"></i>
                                                </button>
                                            @endif
                                            @if($discountPercent > 0)
                                                <span class="discount-badge">SAVE {{ $discountPercent }}%</span>
                                            @endif
                                        </div>
                                        <div class="product-info">
                                            <div class="product-vendor">{{ $p->category ?? 'General' }}</div>
                                            <h3 class="product-title">
                                                <a href="{{ $href }}">{{ $p->name }}</a>
                                            </h3>
                                            <div class="product-rating">
                                                <span class="stars">★★★★★</span>
                                                <span class="rating-count">({{ rand(10, 500) }})</span>
                                            </div>
                                            <div class="product-price">
                                                <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->discount_price ?: $p->price, 2) }}</span>
                                                @if($p->discount_price && $p->discount_price < $p->price)
                                                    <span class="price-original">{{ $currentCurrency ?? '$' }}{{ number_format($p->price, 2) }}</span>
                                                @endif
                                            </div>
                                            <button class="add-to-cart-btn" onclick="addToCart({{ $p->id }})">
                                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5 class="fw-bold text-dark">No Products Found</h5>
                            <p class="text-muted small mb-3">Try adjusting your search terms or filter selections.</p>
                            <a href="{{ route('vendor.shop', $seller->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                View All Products
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Seller Modal -->
    <div class="modal fade" id="contactSellerModal" tabindex="-1" aria-labelledby="contactSellerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="contactSellerModalLabel">Contact {{ $seller->shop_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.chat.start') }}" method="POST">
                    @csrf
                    <input type="hidden" name="seller_id" value="{{ $seller->id }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="message" class="form-label fw-bold small text-secondary">Your Message</label>
                            <textarea class="form-control rounded-3" id="message" name="message" rows="4" required placeholder="Ask about product availability, bulk discounts, or custom delivery..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-body p-0">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="row g-0">
                        <!-- Product Image -->
                        <div class="col-md-6 bg-light d-flex align-items-center justify-content-center" style="min-height: 400px;">
                            <img id="qv-product-image" src="" alt="Product" class="img-fluid p-3" style="max-height: 380px; object-fit: contain;">
                        </div>
                        <!-- Product Details -->
                        <div class="col-md-6 p-4 d-flex flex-column justify-content-center">
                            <div class="mb-2">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1" id="qv-product-category">Category</span>
                                <span class="text-muted small ms-2" id="qv-product-vendor">Vendor</span>
                            </div>
                            <h3 class="fw-bold mb-3" id="qv-product-name">Product Name</h3>
                            <div class="mb-3">
                                <span class="h4 fw-bold text-primary" id="qv-product-price">{{ $currentCurrency ?? '$' }}0.00</span>
                                <span class="text-decoration-line-through text-muted ms-2" id="qv-product-old-price"></span>
                            </div>
                            <p class="text-muted mb-4 small" id="qv-product-description">Description...</p>

                            <div class="d-grid gap-2">
                                <a href="#" id="qv-view-details-btn" class="btn btn-primary rounded-pill py-2 fw-bold">View Full Details</a>
                                <button type="button" class="btn btn-outline-secondary rounded-pill py-2" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function copyCouponCode(code, btn) {
            navigator.clipboard.writeText(code).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Copied!';
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-success');
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-primary');
                }, 2000);
            }).catch(err => {
                alert('Coupon code: ' + code);
            });
        }

        function toggleFollow(sellerId) {
            fetch(`/vendor/${sellerId}/follow`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const btn = document.getElementById('followBtn');
                    const text = document.getElementById('followText');
                    const icon = btn.querySelector('i');

                    if (data.isFollowing) {
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-success');
                        icon.classList.remove('fa-plus');
                        icon.classList.add('fa-check');
                        text.textContent = 'Following';
                    } else {
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-primary');
                        icon.classList.remove('fa-check');
                        icon.classList.add('fa-plus');
                        text.textContent = 'Follow';
                    }
                } else {
                    if(data.message) alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Something went wrong. Please try again.');
            });
        }

        function addToCart(productId) {
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Adding...';
            button.disabled = true;

            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'product_id=' + productId + '&quantity=1'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.innerHTML = '<i class="bi bi-check-lg me-2"></i>Added';
                    button.style.background = '#10b981';
                    button.style.borderColor = '#10b981';
                    button.style.color = '#fff';

                    // Update cart count if element exists
                    const cartCount = document.querySelector('.cart-count-badge');
                    if (cartCount && data.cart_count) {
                        cartCount.textContent = data.cart_count;
                        cartCount.style.display = data.cart_count > 0 ? '' : 'none';
                    }

                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.style.background = '';
                        button.style.borderColor = '';
                        button.style.color = '';
                        button.disabled = false;
                    }, 2000);
                } else {
                    console.error(data.message || 'Error adding to cart');
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }

        function addToCompare(productId) {
            fetch('/compare/add/' + productId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const btn = event.target.closest('button');
                    if (btn) {
                        const originalHtml = btn.innerHTML;
                        btn.innerHTML = '<i class="bi bi-check"></i>';
                        btn.style.color = 'var(--success-color)';
                        setTimeout(() => {
                            btn.innerHTML = originalHtml;
                            btn.style.color = '';
                        }, 2000);
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function addToWishlist(productId, btnElement) {
            const btn = btnElement || (event ? event.target.closest('button') : null);
            fetch('/wishlist/add/' + productId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const btn = event.target.closest('button');
                    if (btn) {
                        btn.style.color = 'red';
                        btn.innerHTML = '♥';
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function openQuickView(productId) {
            fetch(`/product-quick-view/${productId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const product = data.product;

                    // Populate Modal
                    document.getElementById('qv-product-name').textContent = product.name;
                    document.getElementById('qv-product-description').textContent = product.description ? product.description.substring(0, 150) + '...' : 'No description available.';
                    document.getElementById('qv-product-price').textContent = '$' + product.price;
                    document.getElementById('qv-product-category').textContent = product.category;
                    document.getElementById('qv-product-vendor').textContent = product.shop_name;
                    document.getElementById('qv-product-image').src = product.image;
                    document.getElementById('qv-view-details-btn').href = product.link;

                    // Handle Discount Price
                    const oldPriceEl = document.getElementById('qv-product-old-price');
                    if (product.discount_price) {
                        document.getElementById('qv-product-price').textContent = '$' + product.discount_price;
                        oldPriceEl.textContent = '$' + product.price;
                        oldPriceEl.style.display = 'inline';
                    } else {
                        oldPriceEl.style.display = 'none';
                    }

                    // Show Modal
                    var myModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
                    myModal.show();
                } else {
                    alert('Could not load product details.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
    @endpush
@endsection