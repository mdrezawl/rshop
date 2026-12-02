@extends('layouts.master')

@section('title', 'Home - ' . config('app.name'))

@section('content')
  @php
    $currentArchetype = $activeTheme->archetype ?? 'ecommerce';
  @endphp

  {{-- 1. Full Bespoke Custom HTML/Blade Theme Layout (if provided by Claude/Theme Studio) --}}
  @if($activeTheme && !empty($activeTheme->custom_html))
    {!! $activeTheme->renderCustomHtml(get_defined_vars()) !!}
  @elseif($currentArchetype === 'business')
    @include('partials.archetypes.business', ['activeTheme' => $activeTheme])
  @elseif($currentArchetype === 'blog')
    @include('partials.archetypes.blog', ['activeTheme' => $activeTheme])
  @elseif($currentArchetype === 'custom')
    @include('partials.archetypes.custom', ['activeTheme' => $activeTheme])
  @else
    {{-- ========================================================================= --}}
    {{-- DEFAULT E-COMMERCE MARKETPLACE HOME LAYOUT (RESTORED & FIXED)            --}}
    {{-- ========================================================================= --}}
    @php
      $secMap = collect($sections ?? [])->keyBy('identifier');
      $fallbackSvg = \App\Models\Product::fallbackImageDataUri();
      $fallbackCatalog = isset($fallbackCatalog) && $fallbackCatalog instanceof \Illuminate\Support\Collection
          ? $fallbackCatalog->values()
          : \App\Models\Product::where('stock', '>', 0)
              ->where('price', '>', 0)
              ->with(['images', 'seller'])
              ->withCount('reviews')
              ->orderByDesc('id')
              ->get()
              ->filter(fn($p) => $p->hasValidDisplayImage())
              ->values();
    @endphp

    @if(!empty($sliderImages) && count($sliderImages) > 0)
      <!-- Hero Section - Split Screen Design -->
      <section class="hero-section">
        <div class="hero-slider" id="heroSlider">
          @foreach($sliderImages as $index => $slide)
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }} hero-slide-{{ $slide->id }}"
              style="background-color: {{ $slide->bg_color ?? '#f3f4f6' }};
              @if($slide->background_image)
                background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url('{{ strpos($slide->background_image, 'http') === 0 ? $slide->background_image : asset('uploads/hero/' . $slide->background_image) }}');
                background-size: cover;
                background-position: center;
              @endif">
              @if(!$slide->background_image)
                <div class="hero-bg-gradient"
                  style="background: {{ $slide->bg_color ? 'linear-gradient(135deg, ' . $slide->bg_color . ' 0%, ' . adjust_brightness($slide->bg_color, -20) . ' 100%)' : 'linear-gradient(135deg, ' . ($index % 2 == 0 ? '#3F72AF 0%, #112D4E 100%' : '#112D4E 0%, #3F72AF 100%') . ')' }};">
                </div>
              @endif
              <div class="hero-shape hero-shape-1"></div>
              <div class="hero-shape hero-shape-2"></div>
              <div class="hero-shape hero-shape-3"></div>

              <div class="container">
                <div class="hero-split-container">
                  <!-- Left Content -->
                  <div class="hero-content-side">
                    @if($slide->subtitle)
                      <span class="hero-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                        </svg>
                        {{ $slide->subtitle }}
                      </span>
                    @endif

                    <h1 class="hero-title">{{ $slide->title }}</h1>

                    @if($slide->description)
                      <p class="hero-description">{{ $slide->description }}</p>
                    @endif

                    <div class="hero-cta">
                      <a href="{{ $slide->link_url ?: route('products.index') }}"
                        class="btn btn-primary-hero text-decoration-none">
                        <span>Shop Now</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                          <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                      </a>
                      @if($slide->video_url)
                        <a href="{{ $slide->video_url }}" target="_blank" class="btn btn-secondary-hero text-decoration-none">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                          </svg>
                          <span>Watch Video</span>
                        </a>
                      @endif
                    </div>

                    <div class="hero-trust-badges">
                      @if($slide->badge_1_text)
                        <div class="trust-badge">
                          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                          </svg>
                          <span>{{ $slide->badge_1_text }}</span>
                        </div>
                      @endif
                      @if($slide->badge_2_text)
                        <div class="trust-badge">
                          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                          </svg>
                          <span>{{ $slide->badge_2_text }}</span>
                        </div>
                      @endif
                    </div>
                  </div>

                  <!-- Right Product Showcase -->
                  <div class="hero-product-side">
                    @php
                      $resolveHeroImg = function ($val) {
                          if (empty($val)) return '';
                          if (strpos($val, 'http') === 0) return $val;
                          $clean = ltrim($val, '/');
                          return str_starts_with($clean, 'uploads/') ? asset($clean) : asset('uploads/hero/' . $clean);
                      };
                    @endphp
                    @if($slide->image)
                      <div class="hero-product-float hero-product-1">
                        <img src="{{ $resolveHeroImg($slide->image) }}"
                          alt="{{ $slide->title }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                      </div>
                    @endif
                    @if($slide->image_2)
                      <div class="hero-product-float hero-product-2">
                        <img src="{{ $resolveHeroImg($slide->image_2) }}"
                          alt="Product 2" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                      </div>
                    @endif
                    @if($slide->image_3)
                      <div class="hero-product-float hero-product-3">
                        <img src="{{ $resolveHeroImg($slide->image_3) }}"
                          alt="Product 3" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <!-- Hero Controls -->
        <div class="hero-controls">
          <button class="hero-arrow hero-prev" id="heroPrev">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
          </button>
          <div class="hero-dots" id="heroDots"></div>
          <button class="hero-arrow hero-next" id="heroNext">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
          </button>
        </div>
      </section>

      @push('styles')
        <style>
          @foreach($sliderImages as $slide)
            @if($slide->mobile_image)
              @media (max-width: 768px) {
                .hero-slide-{{ $slide->id }} {
                  background-image: url('{{ strpos($slide->mobile_image, 'http') === 0 ? $slide->mobile_image : asset('uploads/hero/' . $slide->mobile_image) }}') !important;
                  background-size: cover !important;
                  background-position: center !important;
                }
              }
            @endif
          @endforeach
          @media (max-width: 768px) {
            .hero-section, .hero-slider, .hero-slide { height: 380px !important; min-height: auto !important; }
            .hero-split-container { grid-template-columns: 1fr !important; height: 100%; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; position: relative; padding: 40px 20px !important; }
            .hero-content-side { width: 100%; padding: 0 !important; text-align: left !important; display: flex; flex-direction: column; justify-content: flex-start; align-items: flex-start !important; z-index: 20 !important; position: relative; }
            .hero-badge { font-size: 9px !important; padding: 3px 8px !important; margin-bottom: 8px !important; background: #fff !important; color: #112d4e !important; border-radius: 4px !important; font-weight: 700 !important; }
            .hero-title { font-size: 18px !important; line-height: 1.2; margin-bottom: 6px; font-weight: 800 !important; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3); color: #fff; max-width: 80%; }
            .hero-description { font-size: 11px !important; margin-bottom: 15px; color: rgba(255, 255, 255, 0.9); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 70%; line-height: 1.4; }
            .hero-product-side { position: absolute !important; bottom: 20px !important; right: 15px !important; top: auto !important; left: auto !important; transform: none !important; width: 110px !important; height: 110px !important; display: flex !important; justify-content: center !important; align-items: center !important; z-index: 5; }
            .hero-product-1 { width: 100px !important; height: 100px !important; position: relative !important; top: auto !important; left: auto !important; transform: none !important; box-shadow: none !important; }
            .hero-product-1 img { width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2)); }
            .hero-product-2, .hero-product-3 { display: none !important; }
            .hero-cta { justify-content: flex-start !important; flex-direction: row !important; gap: 10px; width: 100%; }
            .hero-cta .btn { padding: 8px 15px !important; font-size: 11px !important; font-weight: 700 !important; border-radius: 6px !important; display: inline-flex; align-items: center; justify-content: center; width: auto !important; min-width: 80px; }
            .btn-primary-hero { background: #fff !important; color: #112d4e !important; }
            .hero-trust-badges { display: none !important; }
          }
        </style>
      @endpush
    @endif

    @php
      $displayCategories = collect();
      if (isset($sliderCategories) && count($sliderCategories) > 0) {
        $displayCategories = $sliderCategories;
      } elseif (isset($categories) && count($categories) > 0) {
        $displayCategories = $categories;
      }
    @endphp

    @if($displayCategories->count() > 0)
      <!-- Quick Categories -->
      <section class="quick-categories">
        <div class="container">
          <div class="quick-categories-grid">
            <div class="category-carousel-window" id="categoryWindow">
              <div class="category-carousel-track" id="categoryTrack">
                @foreach($displayCategories as $cat)
                  <a href="{{ route('category.show', $cat->id) }}" class="category-carousel-item text-decoration-none">
                    <div class="quick-category-card h-100">
                      <div class="quick-category-icon">
                        @if($cat->image)
                          <img src="{{ strpos($cat->image, 'http') === 0 ? $cat->image : asset('uploads/' . $cat->image) }}"
                            alt="{{ $cat->name }}" style="width: 64px; height: 64px; object-fit: contain;"
                            onerror="this.parentElement.innerHTML='📦'">
                        @else
                          📦
                        @endif
                      </div>
                      <h3>{{ $cat->name }}</h3>
                      <p>Explore collection</p>
                    </div>
                  </a>
                @endforeach
              </div>
            </div>

            @push('styles')
              <style>
                .category-carousel-window { overflow: hidden; width: 100%; position: relative; padding: 10px 0; }
                .quick-categories-grid { display: block !important; }
                .category-carousel-track { display: flex; transition: transform 0.8s ease-in-out; width: 100%; }
                .category-carousel-item { flex: 0 0 16.666667%; width: 16.666667%; max-width: 16.666667%; padding: 0 4px; box-sizing: border-box; min-width: 0; }
                .category-carousel-item .quick-category-card { padding: 10px 5px; width: 100%; min-width: 0; }
                .category-carousel-item h3 { font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                @media(max-width: 992px) { .category-carousel-item { flex: 0 0 25%; width: 25%; max-width: 25%; } }
                @media(max-width: 768px) { .category-carousel-item { flex: 0 0 33.33%; width: 33.33%; max-width: 33.33%; } }
                @media(max-width: 576px) { .category-carousel-item { flex: 0 0 50%; width: 50%; max-width: 50%; } }
              </style>
            @endpush

            @push('scripts')
              <script>
                document.addEventListener('DOMContentLoaded', function () {
                  const track = document.getElementById('categoryTrack');
                  if (!track) return;
                  const items = track.querySelectorAll('.category-carousel-item');
                  if (items.length > 6) {
                    setInterval(() => {
                      const firstItem = track.querySelector('.category-carousel-item');
                      if (!firstItem) return;
                      const itemWidth = firstItem.offsetWidth;
                      track.style.transition = 'transform 0.8s ease-in-out';
                      track.style.transform = `translateX(-${itemWidth}px)`;
                      setTimeout(() => {
                        track.style.transition = 'none';
                        track.appendChild(track.firstElementChild);
                        track.style.transform = 'translateX(0)';
                      }, 800);
                    }, 10000);
                  }
                });
              </script>
            @endpush
          </div>
        </div>
      </section>
    @endif

    @php
      $flashDeals = $secMap->get('flash_deals');
      $flashItems = ($flashDeals && $flashDeals->products->isNotEmpty())
          ? $flashDeals->products->filter(fn($p) => $p->price > 0 && $p->hasValidDisplayImage())->values()
          : collect();
      if ($flashItems->count() < 10 && $fallbackCatalog->isNotEmpty()) {
          $existingIds = $flashItems->pluck('id')->all();
          $flashItems = $flashItems->concat($fallbackCatalog->whereNotIn('id', $existingIds)->take(10 - $flashItems->count()))->values();
      }
    @endphp
    @if(is_feature_enabled('FlashSales') && (!$flashDeals || $flashDeals->is_active) && $flashItems->isNotEmpty())
      <!-- Flash Deals -->
      <section class="flash-deals">
        <div class="container">
          <div class="section-header">
            <div class="section-title-group">
              <h2 class="section-title">{{ $flashDeals->title ?? 'Flash Deals' }}</h2>
              <p class="section-subtitle">{{ $flashDeals->subtitle ?? 'Limited-time offers & special discounts' }}</p>
            </div>
            <div class="flash-deals-timer-container">
              <div class="deal-timer" id="dealTimer"
                data-end-time="{{ optional($flashSale)->end_time ? $flashSale->end_time->toIso8601String() : now()->addHours(12)->toIso8601String() }}">
                <div class="timer-box">
                  <span class="timer-value" id="hours">00</span>
                  <span class="timer-label">Hours</span>
                </div>
                <span class="timer-separator">:</span>
                <div class="timer-box">
                  <span class="timer-value" id="minutes">00</span>
                  <span class="timer-label">Mins</span>
                </div>
                <span class="timer-separator">:</span>
                <div class="timer-box">
                  <span class="timer-value" id="seconds">00</span>
                  <span class="timer-label">Secs</span>
                </div>
              </div>
              <a href="{{ route('products.index', ['deals' => 1]) }}" class="view-all-link">View All &rarr;</a>
            </div>
          </div>

          @push('styles')
            <style>
              .flash-deals-timer-container { display: flex; align-items: center; gap: 2rem; }
              @media (max-width: 768px) {
                .flash-deals .section-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
                .flash-deals-timer-container { width: 100%; justify-content: space-between; gap: 10px; }
                .flash-deals .deal-timer .timer-box { min-width: 50px; padding: 5px; }
                .flash-deals .deal-timer .timer-value { font-size: 1.2rem; }
                .flash-deals .deal-timer .timer-label { font-size: 0.7rem; }
                .flash-deals .deal-timer .timer-separator { font-size: 1.2rem; margin: 0 2px; }
              }
            </style>
          @endpush

          <div class="products-grid">
            @foreach($flashItems->take(10) as $p)
              @php
                $img = $p->mainImage ?? $fallbackSvg;
                $href = route('product.show', $p->slug ?? $p->id);
                $stockPct = min(100, max(12, (int) $p->stock * 2));
              @endphp
              <div class="product-card">
                @if($p->discount_percentage > 0)
                  <div class="product-badge">-{{ $p->discount_percentage }}%</div>
                @endif
                <div class="product-image">
                  <a href="{{ $href }}">
                    <img src="{{ $img }}" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                  </a>
                  <div class="product-overlay">
                    <button class="overlay-btn" data-product-id="{{ $p->id }}">
                      <i class="bi bi-eye me-1"></i> Quick View
                    </button>
                  </div>
                </div>
                <div class="product-info">
                  <div class="product-vendor">{{ $p->seller->shop_name ?? 'Official Store' }}</div>
                  <a href="{{ $href }}" class="text-decoration-none text-dark">
                    <h3 class="product-title">{{ $p->name }}</h3>
                  </a>
                  <div class="product-rating">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span class="rating-count">({{ $p->reviews_count ?? 0 }})</span>
                  </div>
                  <div class="product-price">
                    <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}</span>
                    @if($p->price > $p->final_price)
                      <span class="price-original">{{ $currentCurrency ?? '$' }}{{ number_format($p->price, 2) }}</span>
                    @endif
                  </div>
                  <div class="product-stock">
                    <div class="stock-bar">
                      <div class="stock-fill" style="width: {{ $stockPct }}%"></div>
                    </div>
                    <span class="stock-text">{{ $p->stock }} left in stock</span>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @php
      $topDeals = $secMap->get('top_deals');
      $topDealItems = ($topDeals && $topDeals->products->isNotEmpty()) ? $topDeals->products : $fallbackCatalog->slice(0, 10);
      if ($topDealItems->isEmpty()) {
          $topDealItems = $fallbackCatalog->take(10);
      }
    @endphp
    @if((!$topDeals || $topDeals->is_active) && $topDealItems->isNotEmpty())
      <!-- Top Deals -->
      <section class="top-deals">
        <div class="container">
          <div class="section-header">
            <div class="section-title-group">
              <h2 class="section-title">{{ $topDeals->title ?? 'Top Deals' }}</h2>
              <p class="section-subtitle">{{ $topDeals->subtitle ?? 'Most popular picks on the marketplace' }}</p>
            </div>
            <a href="{{ route('products.index') }}" class="view-all-link">View All &rarr;</a>
          </div>
          <div class="products-grid">
            @foreach($topDealItems->take(12) as $p)
              @php
                $img = $p->mainImage ?? $fallbackSvg;
                $href = route('product.show', $p->slug ?? $p->id);
              @endphp
              <div class="product-card-large">
                <div class="product-image">
                  <a href="{{ $href }}">
                    <img src="{{ $img }}" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                  </a>
                  <div class="product-overlay">
                    <button class="overlay-btn" data-product-id="{{ $p->id }}">
                      <i class="bi bi-eye me-1"></i> Quick View
                    </button>
                  </div>
                  @if(is_feature_enabled('WishlistSystem'))
                    <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">&#9825;</button>
                  @endif
                </div>
                <div class="product-info">
                  <div class="product-vendor">{{ $p->seller->shop_name ?? 'Official Store' }}</div>
                  <a href="{{ $href }}" class="text-decoration-none text-dark">
                    <h3 class="product-title">{{ $p->name }}</h3>
                  </a>
                  <div class="product-rating">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span class="rating-count">({{ $p->reviews_count ?? 0 }})</span>
                  </div>
                  <div class="product-price">
                    <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}</span>
                    @if($p->price > $p->final_price)
                      <span class="price-original">{{ $currentCurrency ?? '$' }}{{ number_format($p->price, 2) }}</span>
                    @endif
                  </div>
                  @if(is_feature_enabled('EcommerceCore', true))
                    <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                      data-product-id="{{ $p->id }}">
                      <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @php
      $trending = $secMap->get('trending_now');
      $trendingItems = ($trending && $trending->products->isNotEmpty())
          ? $trending->products
          : $fallbackCatalog->sortByDesc('views')->values()->take(10);
      if ($trendingItems->isEmpty()) {
          $trendingItems = $fallbackCatalog->slice(10, 10);
      }
    @endphp
    @if((!$trending || $trending->is_active) && $trendingItems->isNotEmpty())
      <!-- Trending Now -->
      <section class="trending-products">
        <div class="container">
          <div class="section-header">
            <div class="section-title-group">
              <h2 class="section-title">{{ $trending->title ?? 'Trending Now' }}</h2>
              <p class="section-subtitle">{{ $trending->subtitle ?? 'Most viewed items across our store' }}</p>
            </div>
            <a href="{{ route('products.index') }}" class="view-all-link">View All &rarr;</a>
          </div>
          <div class="products-grid">
            @foreach($trendingItems->take(12) as $p)
              @php
                $img = $p->mainImage ?? $fallbackSvg;
                $href = route('product.show', $p->slug ?? $p->id);
              @endphp
              <div class="product-card-large">
                <div class="product-image">
                  <a href="{{ $href }}">
                    <img src="{{ $img }}" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                  </a>
                  <div class="product-overlay">
                    <button class="overlay-btn" data-product-id="{{ $p->id }}">
                      <i class="bi bi-eye me-1"></i> Quick View
                    </button>
                  </div>
                  @if(is_feature_enabled('WishlistSystem'))
                    <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">&#9825;</button>
                  @endif
                </div>
                <div class="product-info">
                  <div class="product-vendor">{{ $p->seller->shop_name ?? 'Verified Seller' }}</div>
                  <a href="{{ $href }}" class="text-decoration-none text-dark">
                    <h3 class="product-title">{{ $p->name }}</h3>
                  </a>
                  <div class="product-rating">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span class="rating-count">({{ $p->reviews_count ?? 0 }})</span>
                  </div>
                  <div class="product-price">
                    <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}</span>
                    @if($p->price > $p->final_price)
                      <span class="price-original">{{ $currentCurrency ?? '$' }}{{ number_format($p->price, 2) }}</span>
                    @endif
                  </div>
                  @if(is_feature_enabled('EcommerceCore', true))
                    <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                      data-product-id="{{ $p->id }}">
                      <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @php
      $justForYou = $secMap->get('just_for_you');
      $justForYouItems = ($justForYou && $justForYou->products->isNotEmpty()) ? $justForYou->products : $fallbackCatalog->slice(20, 10);
      if ($justForYouItems->isEmpty()) {
          $justForYouItems = $fallbackCatalog->take(10);
      }
    @endphp
    @if($justForYou && $justForYou->is_active && $justForYouItems->isNotEmpty())
      <!-- Just For You -->
      <section class="just-for-you">
        <div class="container">
          <div class="section-header">
            <div class="section-title-group">
              <h2 class="section-title">{{ $justForYou->title }}</h2>
              <p class="section-subtitle">{{ $justForYou->subtitle }}</p>
            </div>
            <a href="{{ route('products.index') }}" class="view-all-link">View All &rarr;</a>
          </div>
          <div class="products-grid">
            @foreach($justForYouItems->take(12) as $p)
              @php
                $img = $p->mainImage ?? $fallbackSvg;
                $href = route('product.show', $p->slug ?? $p->id);
              @endphp
              <div class="product-card-large">
                <div class="product-image">
                  <a href="{{ $href }}">
                    <img src="{{ $img }}" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';" />
                  </a>
                  <div class="product-overlay">
                    <button class="overlay-btn" data-product-id="{{ $p->id }}">
                      <i class="bi bi-eye me-1"></i> Quick View
                    </button>
                  </div>
                  @if(is_feature_enabled('WishlistSystem'))
                    <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">&#9825;</button>
                  @endif
                </div>
                <div class="product-info">
                  <div class="product-vendor">{{ $p->seller->shop_name ?? 'Official Store' }}</div>
                  <a href="{{ $href }}" class="text-decoration-none text-dark">
                    <h3 class="product-title">{{ $p->name }}</h3>
                  </a>
                  <div class="product-rating">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span class="rating-count">({{ $p->reviews_count ?? 0 }})</span>
                  </div>
                  <div class="product-price">
                    <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}</span>
                  </div>
                  @if(is_feature_enabled('EcommerceCore', true))
                    <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                      data-product-id="{{ $p->id }}">
                      <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @php
      $hasLeftBanners = $leftBanners->filter(fn($b) => !empty($b->image))->count() > 0;
      $hasRightBanners = $rightBanners->filter(fn($b) => !empty($b->image))->count() > 0;
      $hasCenterSlides = $centerSlides->filter(fn($b) => !empty($b->image))->count() > 0;
    @endphp

    @if($hasLeftBanners || $hasRightBanners || $hasCenterSlides)
      <!-- Banner Promotions -->
      <section class="banner-promotions premium-section">
        <div class="container">
          <div class="banner-grid" style="{{ !$hasRightBanners && !$hasCenterSlides ? 'display: block;' : '' }}">
            @if($hasLeftBanners)
              <div class="banner-slider-wrapper card-lg" id="leftBannerSlider">
                @foreach($leftBanners as $index => $banner)
                  @php
                    $link = $banner->link_url ?? '#';
                    if ($link !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $link)) {
                      $link = 'https://' . $link;
                    }
                  @endphp
                  <a href="{{ $link }}"
                    class="card {{ $index === 0 ? 'active' : '' }} bg-primary text-decoration-none banner-slide"
                    style="{{ ($banner && $banner->image) ? 'background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(' . ((strpos($banner->image, 'http') === 0) ? $banner->image : asset('uploads/hero/' . $banner->image)) . ') center/cover no-repeat;' : '' }}">
                    @if($banner->subtitle)
                      <div class="trust-indicator">{{ $banner->subtitle }}</div>
                    @endif
                    <div class="content-top">
                      @if($banner->badge_1_text)
                        <span class="tag">{{ $banner->badge_1_text }}</span>
                      @endif
                      <h2 class="title">{{ $banner->title }}</h2>
                      @if($banner->description)
                        <p class="desc">{{ $banner->description }}</p>
                      @endif
                    </div>
                    <div class="cta-btn">Shop Now <div class="arrow-circle">&rarr;</div></div>
                  </a>
                @endforeach
                @if($leftBanners->count() > 1)
                  <div class="banner-dots"></div>
                @endif
              </div>
            @endif

            @if($hasRightBanners)
              <div class="banner-slider-wrapper card-md" id="rightBannerSlider">
                @foreach($rightBanners as $index => $banner)
                  @php
                    $link = $banner->link_url ?? '#';
                    if ($link !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $link)) {
                      $link = 'https://' . $link;
                    }
                  @endphp
                  <a href="{{ $link }}" class="card {{ $index === 0 ? 'active' : '' }} bg-dark text-decoration-none banner-slide"
                    style="{{ ($banner && $banner->image) ? 'background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(' . ((strpos($banner->image, 'http') === 0) ? $banner->image : asset('uploads/hero/' . $banner->image)) . ') center/cover no-repeat;' : '' }}">
                    @if($banner->subtitle)
                      <div class="trust-indicator">{{ $banner->subtitle }}</div>
                    @endif
                    <div class="content-top">
                      @if($banner->badge_1_text)
                        <span class="tag">{{ $banner->badge_1_text }}</span>
                      @endif
                      <h2 class="title">{{ $banner->title }}</h2>
                    </div>
                    <div class="cta-btn">Shop Now <div class="arrow-circle">&rarr;</div></div>
                  </a>
                @endforeach
                @if($rightBanners->count() > 1)
                  <div class="banner-dots"></div>
                @endif
              </div>
            @endif

            @if($hasCenterSlides)
              <div class="banner-slider-wrapper card-md" id="centerBannerSlider">
                @foreach($centerSlides as $index => $banner)
                  @php
                    $link = $banner->link_url ?? '#';
                    if ($link !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $link)) {
                      $link = 'https://' . $link;
                    }
                  @endphp
                  <a href="{{ $link }}"
                    class="card {{ $index === 0 ? 'active' : '' }} bg-primary text-decoration-none banner-slide"
                    style="{{ ($banner && $banner->image) ? 'background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(' . ((strpos($banner->image, 'http') === 0) ? $banner->image : asset('uploads/hero/' . $banner->image)) . ') center/cover no-repeat;' : '' }}">
                    @if($banner->subtitle)
                      <div class="trust-indicator">{{ $banner->subtitle }}</div>
                    @endif
                    <div class="content-top">
                      @if($banner->badge_1_text)
                        <span class="tag">{{ $banner->badge_1_text }}</span>
                      @endif
                      <h2 class="title">{{ $banner->title }}</h2>
                    </div>
                    <div class="cta-btn">Shop Now <div class="arrow-circle">&rarr;</div></div>
                  </a>
                @endforeach
                @if($centerSlides->count() > 1)
                  <div class="banner-dots"></div>
                @endif
              </div>
            @endif
          </div>
        </div>
      </section>

      @push('styles')
        <style>
          .banner-slider-wrapper { position: relative; width: 100%; height: 100%; }
          .banner-slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; visibility: hidden; transition: opacity 0.6s ease, visibility 0.6s ease; display: flex !important; }
          .banner-slide.active { opacity: 1; visibility: visible; position: relative; }
          .banner-slider-wrapper.card-lg { height: 500px; }
          .banner-slider-wrapper.card-md { height: 240px; }
          .banner-dots { position: absolute; bottom: 15px; right: 30px; display: flex; gap: 8px; z-index: 5; }
          .banner-dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255, 255, 255, 0.3); cursor: pointer; transition: 0.3s; }
          .banner-dot.active { background: #fff; transform: scale(1.2); }
          @media (max-width: 1024px) { .banner-slider-wrapper.card-lg, .banner-slider-wrapper.card-md { height: 350px; } }
        </style>
      @endpush

      @push('scripts')
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            function initBannerSlider(containerId) {
              const container = document.getElementById(containerId);
              if (!container) return;
              const slides = container.querySelectorAll('.banner-slide');
              if (slides.length <= 1) return;
              const dotsContainer = container.querySelector('.banner-dots');
              let currentSlide = 0;
              slides.forEach((_, idx) => {
                const dot = document.createElement('div');
                dot.className = 'banner-dot' + (idx === 0 ? ' active' : '');
                dot.addEventListener('click', () => goToSlide(idx));
                dotsContainer.appendChild(dot);
              });
              const dots = dotsContainer.querySelectorAll('.banner-dot');
              function goToSlide(n) {
                slides[currentSlide].classList.remove('active');
                dots[currentSlide].classList.remove('active');
                currentSlide = (n + slides.length) % slides.length;
                slides[currentSlide].classList.add('active');
                dots[currentSlide].classList.add('active');
              }
              setInterval(() => goToSlide(currentSlide + 1), 6000 + (Math.random() * 2000));
            }
            initBannerSlider('leftBannerSlider');
            initBannerSlider('rightBannerSlider');
            initBannerSlider('centerBannerSlider');
          });
        </script>
      @endpush
    @endif

    @php
      $alsoLike = $secMap->get('also_like');
      $alsoLikeItems = ($alsoLike && $alsoLike->products->isNotEmpty()) ? $alsoLike->products : $fallbackCatalog->slice(30, 16);
      if ($alsoLikeItems->isEmpty()) {
          $alsoLikeItems = $fallbackCatalog->take(16);
      }
    @endphp
    @if((!$alsoLike || $alsoLike->is_active) && $alsoLikeItems->isNotEmpty())
      <!-- Product Carousel -->
      <section class="product-carousel-section">
        <div class="container">
          <div class="section-header">
            <div class="section-title-group">
              <h2 class="section-title">{{ $alsoLike->title ?? 'You May Also Like' }}</h2>
              <p class="section-subtitle">{{ $alsoLike->subtitle ?? 'Popular selections from our verified marketplace' }}</p>
            </div>
          </div>

          <div class="carousel-container" id="productCarousel">
            <div class="carousel-track" id="carouselTrack">
              @foreach($alsoLikeItems->take(16)->chunk(4) as $chunk)
                <div class="carousel-slide">
                  @foreach($chunk as $p)
                    @php
                      $img = $p->mainImage ?? $fallbackSvg;
                      $href = route('product.show', $p->slug ?? $p->id);
                    @endphp
                    <div class="product-card-large">
                      <div class="product-image">
                        <a href="{{ $href }}">
                          <img src="{{ $img }}" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';">
                        </a>
                        <div class="product-overlay">
                          <button class="overlay-btn" data-product-id="{{ $p->id }}">
                            <i class="bi bi-eye me-1"></i> Quick View
                          </button>
                        </div>
                        @if(is_feature_enabled('WishlistSystem'))
                          <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">&#9825;</button>
                        @endif
                      </div>
                      <div class="product-info">
                        <div class="product-vendor">{{ $p->seller->shop_name ?? 'Official Store' }}</div>
                        <a href="{{ $href }}" class="text-decoration-none text-dark">
                          <h3 class="product-title text-truncate">{{ $p->name }}</h3>
                        </a>
                        <div class="product-rating">
                          <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                          <span class="rating-count">({{ $p->reviews_count ?? 0 }})</span>
                        </div>
                        <div class="product-price">
                          <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}</span>
                        </div>
                        @if(is_feature_enabled('EcommerceCore', true))
                          <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                            data-product-id="{{ $p->id }}">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                          </button>
                        @endif
                      </div>
                    </div>
                  @endforeach
                </div>
              @endforeach
            </div>
          </div>

          <div class="carousel-controls">
            <button class="carousel-arrow carousel-prev" id="carouselPrev">&larr;</button>
            <div class="carousel-dots" id="carouselDots"></div>
            <button class="carousel-arrow carousel-next" id="carouselNext">&rarr;</button>
          </div>
        </div>
      </section>
    @endif

    @if(!empty($onlyForYouProducts) && $onlyForYouProducts->isNotEmpty())
      <!-- Only For You Section -->
      <section class="product-grid-section only-for-you-section" style="background-color: #f8f9fa; padding: 40px 0;">
        <div class="container">
          <div class="section-header">
            <div class="section-title-group">
              <h2 class="section-title">Only For You</h2>
              <p class="section-subtitle">Curated picks based on your interests</p>
            </div>
          </div>

          <div class="row g-3" id="onlyForYouGrid">
            @foreach($onlyForYouProducts as $index => $p)
              @php
                $img = $p->mainImage ?? $fallbackSvg;
                $href = route('product.show', $p->slug ?? $p->id);
                $hiddenClass = $index >= 16 ? 'd-none additional-products' : '';
              @endphp
              <div class="col-6 col-md-3 {{ $hiddenClass }}">
                <div class="product-card-large h-100">
                  <div class="product-image">
                    <a href="{{ $href }}">
                      <img src="{{ $img }}" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ $fallbackSvg }}';">
                    </a>
                    <div class="product-overlay">
                      <button class="overlay-btn" data-product-id="{{ $p->id }}">
                        <i class="bi bi-eye me-1"></i> Quick View
                      </button>
                    </div>
                    @if(is_feature_enabled('WishlistSystem'))
                      <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">&#9825;</button>
                    @endif
                  </div>
                  <div class="product-info">
                    <div class="product-vendor">{{ $p->seller->shop_name ?? 'Official Store' }}</div>
                    <a href="{{ $href }}" class="text-decoration-none text-dark">
                      <h3 class="product-title text-truncate">{{ $p->name }}</h3>
                    </a>
                    <div class="product-rating">
                      <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                      <span class="rating-count">({{ $p->reviews_count ?? 0 }})</span>
                    </div>
                    <div class="product-price">
                      <span class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 2) }}</span>
                    </div>
                    @if(is_feature_enabled('EcommerceCore', true))
                      <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                        data-product-id="{{ $p->id }}">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                      </button>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          @if($onlyForYouProducts->count() > 16)
            <div class="text-center mt-4">
              <button id="showMoreOnlyForYou" class="btn btn-outline-primary px-4 py-2"
                style="border-radius: 20px; transition: all 0.3s;">
                Show More <i class="bi bi-chevron-down ms-1"></i>
              </button>
            </div>
          @endif
        </div>
      </section>

      @push('scripts')
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            const showMoreBtn = document.getElementById('showMoreOnlyForYou');
            if (showMoreBtn) {
              showMoreBtn.addEventListener('click', function () {
                const hiddenProducts = document.querySelectorAll('.additional-products');
                let count = 0;
                hiddenProducts.forEach(el => {
                  if (count < 16) {
                    el.classList.remove('d-none');
                    el.classList.remove('additional-products');
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(20px)';
                    el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    void el.offsetWidth;
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                    count++;
                  }
                });
                if (document.querySelectorAll('.additional-products').length === 0) {
                  this.style.display = 'none';
                }
              });
            }
          });
        </script>
      @endpush
    @endif

    @push('scripts')
      <script>
        function updateCountdown() {
          const timerEl = document.getElementById('dealTimer');
          if (!timerEl) return;
          const endTimeStr = timerEl.getAttribute('data-end-time');
          if (!endTimeStr) return;
          const endTime = new Date(endTimeStr).getTime();
          const now = new Date().getTime();
          const distance = endTime - now;
          if (distance < 0) {
            const h = document.getElementById('hours');
            const m = document.getElementById('minutes');
            const s = document.getElementById('seconds');
            if (h) h.innerText = "00";
            if (m) m.innerText = "00";
            if (s) s.innerText = "00";
            return;
          }
          const hours = Math.floor(distance / (1000 * 60 * 60));
          const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          const seconds = Math.floor((distance % (1000 * 60)) / 1000);
          document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
          document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
          document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();
      </script>
    @endpush
  @endif
@endsection
