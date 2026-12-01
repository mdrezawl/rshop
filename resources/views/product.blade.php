@extends('layouts.master')

@section('title', $product->name . ' — ' . config('app.name'))

@push('styles')
  <style>
    /* Professional Product Page Styles */
    :root {
      --product-bg: #fdfdfd;
      --text-main: #1a1a1a;
      --text-muted: #666;
      --border-color: #e5e5e5;
      --primary: #1b888a;
      --primary-hover: #156a6c;
      --accent: #ed6a50;
      --radius: 8px;
    }

    body {
      background-color: #f8f9fa;
      color: var(--text-main);
    }

    /* Breadcrumbs */
    .breadcrumb-item a {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
    }
    .breadcrumb-item.active {
      color: var(--text-main);
      font-weight: 600;
    }

    /* Product Gallery */
    .product-gallery {
      position: sticky;
      top: 2rem;
    }
    .main-image-container {
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 1rem;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      aspect-ratio: 1/1;
    }
    .main-image-container img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
      transition: transform 0.3s ease;
    }
    .main-image-container:hover img {
      transform: scale(1.05);
    }
    .thumbs-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
      gap: 0.75rem;
    }
    .gallery-thumb {
      width: 100%;
      aspect-ratio: 1/1;
      object-fit: cover;
      border: 1px solid transparent;
      border-radius: 8px;
      cursor: pointer;
      opacity: 0.7;
      transition: all 0.2s;
    }
    .gallery-thumb:hover, .gallery-thumb.active {
      opacity: 1;
      border-color: var(--primary);
      box-shadow: 0 0 0 2px rgba(27, 136, 138, 0.1);
    }
    .gallery-thumb-wrapper {
      position: relative;
      border-radius: 8px;
      overflow: hidden;
      cursor: pointer;
    }
    .gallery-thumb-wrapper:hover .gallery-thumb {
      opacity: 1;
    }
    .gallery-thumb-wrapper .fas.fa-play {
      background: rgba(0,0,0,0.5);
      border-color: #fff !important;
    }

    /* Product Details */
    .product-details {
      padding: 0 1rem;
    }
    .vendor-badge {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 0.5rem;
      display: inline-block;
    }
    .product-title {
      font-size: 1.75rem;
      font-weight: 700;
      line-height: 1.3;
      margin-bottom: 0.75rem;
      color: #0f172a;
    }
    .rating-wrapper {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
      margin-bottom: 1.5rem;
    }
    .product-price-box {
      background: #f1f5f9;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: baseline;
      gap: 1rem;
    }
    .current-price {
      font-size: 2rem;
      font-weight: 700;
      color: var(--primary);
    }
    .old-price {
      text-decoration: line-through;
      color: #94a3b8;
      font-size: 1.1rem;
    }
    .discount-pill {
      background: #fee2e2;
      color: #dc2626;
      font-weight: 700;
      font-size: 0.8rem;
      padding: 0.25rem 0.75rem;
      border-radius: 99px;
    }

    /* Variants */
    .variant-label {
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      display: block;
    }
    .variant-swatch {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 2.5rem;
      height: 2.5rem;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      margin-right: 0.5rem;
      margin-bottom: 0.5rem;
      cursor: pointer;
      background: #fff;
      transition: all 0.2s;
      padding: 0 0.5rem;
      font-size: 0.9rem;
      font-weight: 500;
    }
    .variant-swatch:hover {
      border-color: var(--primary);
    }
    .variant-swatch.active {
      border-color: var(--primary);
      background-color: #f0fdf9;
      color: var(--primary);
      box-shadow: 0 0 0 2px var(--primary);
    }
    .swatch-color {
      border-radius: 50%;
      width: 2rem;
      height: 2rem;
      padding: 0;
    }

    .btn-preview-audio {
      background: #4f46e5;
      color: #fff;
      border: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
    .btn-preview-audio:hover {
      background: #4338ca;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
    }
    .btn-read-sample {
      background: #f59e0b;
      color: #fff;
      border: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    }
    .btn-read-sample:hover {
      background: #d97706;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
    }
    .preview-modal .modal-content {
      border-radius: 20px;
      overflow: hidden;
      border: none;
    }
    .preview-modal .modal-header {
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
    }
    .audio-player-container {
      background: #fff;
      padding: 1rem;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      margin-bottom: 1rem;
    }

    /* Actions */
    .action-group {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 2rem;
    }
    .qty-input {
      width: 80px;
      text-align: center;
      font-weight: 600;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
    }
    .btn-action {
      flex: 1;
      height: 50px;
      padding: 0;
      font-weight: 600;
      border-radius: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.9rem;
      transition: all 0.2s;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      min-width: 120px;
    }
    .btn-add-cart, .add-to-cart-btn {
      background: var(--text-main);
      color: #fff;
      margin-top: 0 !important;
      width: auto !important;
      display: flex !important;
    }
    .btn-add-cart:hover, .add-to-cart-btn:hover {
      background: #000;
      transform: translateY(-2px);
    }
    .btn-buy-now {
      background: var(--primary);
      color: #fff;
      margin-top: 0 !important;
    }
    .btn-buy-now:hover {
      background: var(--primary-hover);
      transform: translateY(-2px);
    }
    .btn-chat {
      width: 100%;
      background: #fff;
      border: 2px solid var(--primary);
      color: var(--primary);
      padding: 0.75rem;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.2s;
      margin-bottom: 2rem;
    }
    .btn-chat:hover {
      background: #f0fdf9;
    }

    /* Trust Badges */
    .trust-badges {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      padding: 1.5rem 0;
      border-top: 1px solid var(--border-color);
      border-bottom: 1px solid var(--border-color);
      margin-bottom: 1.5rem;
    }
    .trust-item {
      text-align: center;
    }
    .trust-icon {
      font-size: 1.25rem;
      color: var(--primary);
      margin-bottom: 0.5rem;
    }
    .trust-text {
      font-size: 0.75rem;
      color: var(--text-muted);
      font-weight: 500;
    }

    /* Tabs & Content */
    .product-tabs {
      background: #fff;
      border-radius: 12px;
      padding: 2rem;
      margin-top: 2rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .nav-tabs {
      border-bottom: 2px solid #f1f5f9;
    }
    .nav-tabs .nav-link {
      border: none;
      color: #64748b;
      font-weight: 600;
      padding: 1rem 1.5rem;
      margin-bottom: -2px;
    }
    .nav-tabs .nav-link.active {
      color: var(--primary);
      border-bottom: 2px solid var(--primary);
      background: transparent;
    }

    /* Reviews */
    .review-card {
      padding: 1.5rem 0;
      border-bottom: 1px solid #f1f5f9;
    }
    .review-avatar {
      width: 40px;
      height: 40px;
      background: #e2e8f0;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      color: #475569;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
      .product-title {
        font-size: 1.4rem;
      }
      .action-group {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        margin-bottom: 2rem;
      }
      .action-group .d-flex {
        flex-shrink: 0;
      }
      .btn-action {
        flex: 1;
        height: 50px;
        padding: 0;
        font-size: 0.85rem;
        white-space: nowrap;
      }
      .trust-badges {
        grid-template-columns: 1fr;
        text-align: left;
        display: flex;
        flex-wrap: wrap; 
        gap: 1rem;
      }
      .trust-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
      }
      .trust-icon {
        margin-bottom: 0;
      }
    }

    /* Amazon-like Book Format Selector */
    .format-options-container {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 1.5rem;
    }
    @media (min-width: 992px) {
      .format-options-container {
        grid-template-columns: repeat(2, 1fr); /* Keep it 2 cols for that compact Amazon feel on the right side */
      }
    }
    @media (max-width: 576px) {
      .format-options-container {
        grid-template-columns: 1fr 1fr;
      }
    }
    .format-box {
      border: 1px solid #888c8c;
      border-radius: 8px;
      padding: 8px 12px;
      text-decoration: none !important;
      color: #0f1111 !important;
      background: #fff;
      display: flex;
      flex-direction: column;
      align-items: center; /* Center for Amazon feel */
      text-align: center;
      transition: all 0.2s ease-in-out;
      cursor: pointer;
      height: 100%;
      min-height: 90px;
      justify-content: center;
    }
    .format-box:hover {
      background: #f7fafa;
      border-color: #444;
    }
    .format-box.active {
      border: 2px solid #007185;
      background: #f0f8ff;
      padding: 9px 13px; /* subtract 1px to offset border increase */
    }
    .format-box .format-title {
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 2px;
      display: flex;
      align-items: center;
      gap: 6px;
      color: #0f1111;
    }
    .format-box .format-subtext {
      font-size: 11px;
      font-weight: 400;
      color: #565959;
      margin-top: 2px;
      line-height: 1.2;
      display: -webkit-box;
      -webkit-line-clamp: 2; /* Truncate if description is too long */
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .format-box .format-price {
      font-size: 17px;
      font-weight: 700;
      color: #0f1111;
      margin-top: 2px;
    }

    /* Amazon Buy Box Card */
    .amazon-payment-card .fs-tiny {
      font-size: 0.7rem;
    }
    .amazon-payment-card .btn-warning:hover {
      background: #f7ca00 !important;
    }
    .amazon-payment-card .btn-light:hover {
      background: #f0f2f2 !important;
    }
    .amazon-payment-card .border {
      border-color: #d5d9d9 !important;
    }
    .amazon-payment-card h6 {
      color: #0f1111;
    }
    #dynamicPrice {
        color: #B12704 !important; /* Amazon dark red price style */
    }

    .description-text {
       font-size: 14px;
       line-height: 20px;
       color: #0f1111;
    }

    /* Book Quick Facts */
    .book-quick-facts {
      border-color: #e7e7e7 !important;
    }
    .fact-icon {
      font-size: 1.25rem;
      color: #565959;
    }
    .fact-item .small.text-muted {
      font-size: 0.7rem;
      text-transform: capitalize;
    }
    .fact-item .small.fw-bold {
      font-size: 0.8rem;
    }
  </style>
@endpush

@section('content')
  <div class="container py-4">
    @if(isset($customContent) && $customContent)
      <div class="custom-product-details-content mb-4">
        {!! $customContent !!}
      </div>
    @endif
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        @if($category)
          <li class="breadcrumb-item"><a href="{{ route('category.show', $category->id) }}">{{ $category->name }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
      </ol>
    </nav>

    <div class="row g-4 g-lg-5">
      <!-- LEFT: Gallery -->
      <div class="col-lg-6">
        <div class="product-gallery">
          <div class="main-image-container" id="mainMediaContainer">
            @if($product->is_cover_video)
              <video id="mainVideo" src="{{ $mainImage }}" class="img-fluid rounded" controls autoplay muted style="max-height: 100%;"></video>
            @else
              <img id="mainImg" src="{{ $mainImage }}" alt="{{ $product->name }}" class="img-fluid rounded">
            @endif
          </div>
          
          @if(isset($images) && count($images) > 0)
            <div class="thumbs-container">
              @foreach($images as $im)
                @php
                  $url = strpos($im->image_url, 'http') === 0 ? $im->image_url : asset('uploads/' . $im->image_url);
                @endphp
                <div class="gallery-thumb-wrapper" style="position: relative;">
                    @if($im->type === 'video')
                        <video class="gallery-thumb" src="{{ $url }}" onclick="switchMedia('{{ $url }}', 'video')"></video>
                        <div class="position-absolute top-50 start-50 translate-middle text-white pointer-events-none" style="pointer-events: none;">
                            <i class="fas fa-play d-flex justify-content-center align-items-center rounded-circle border" style="width: 20px; height: 20px; font-size: 8px;"></i>
                        </div>
                    @else
                        <img class="gallery-thumb" src="{{ $url }}" onclick="switchMedia('{{ $url }}', 'image')">
                    @endif
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>

      <!-- RIGHT: Details -->
      <div class="col-lg-6">
        <div class="product-details">
          <div class="d-flex align-items-center gap-2 mb-2">
            @if($product->is_best_seller)
              <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-0 shadow-sm" style="font-size: 0.7rem; background: #fbbf24 !important;">
                #1 Best Seller
              </span>
            @endif
            @if($vendor_name)
              <a href="{{ $product->seller_id ? route('vendor.shop', $product->seller_id) : '#' }}" class="text-decoration-none">
                <span class="vendor-badge"><i class="bi bi-shop me-1"></i> {{ $vendor_name }}</span>
              </a>
            @endif
          </div>
          
          <h1 class="product-title">{{ $product->name }}</h1>

          <div class="rating-wrapper">
            @if(is_feature_enabled('ProductReviews'))
                @if($ratingAvg)
                  <div class="text-warning">
                    @for($i = 1; $i <= 5; $i++)
                      <i class="fas fa-star{{ $i <= round($ratingAvg) ? '' : '-half-alt' }} {{ $i > ceil($ratingAvg) ? 'text-muted' : '' }}"></i>
                    @endfor
                  </div>
                  <span class="text-muted fw-medium">{{ $ratingAvg }} ({{ $ratingCount }} Reviews)</span>
                @else
                  <span class="text-muted"><i class="far fa-star me-1"></i> No reviews yet</span>
                @endif
            @endif
            <span class="text-muted border-start ps-2 ms-2">SKU: {{ $sku ?: 'N/A' }}</span>
            <div class="ms-auto">
                @if(is_feature_enabled('WishlistSystem'))
                    <button class="btn btn-link p-0 text-muted me-3" onclick="addToWishlist({{ $product->id }}, this)">
                        <i class="bi bi-heart me-1"></i> Wishlist
                    </button>
                @endif
                @if(is_feature_enabled('ProductCompare'))
                    <button class="btn btn-link p-0 text-muted" onclick="addToCompare({{ $product->id }})">
                         <i class="bi bi-arrow-left-right me-1"></i> Compare
                    </button>
                @endif
            </div>
          </div>

          <div class="product-price-box">
             <span class="current-price">
                @if($product->book_pricing && count($product->book_pricing) > 0)
                   {{ $currentCurrency ?? '$' }}{{ number_format($product->book_pricing[0]['price'], 2) }}
                @else
                   {{ $currentCurrency ?? '$' }}{{ number_format($finalPrice, 2) }}
                @endif
             </span>
             @if(!($product->book_pricing && count($product->book_pricing) > 0) && $discountPct > 0)
               <span class="old-price">{{ $currentCurrency ?? '$' }}{{ number_format($oldPrice, 2) }}</span>
               <span class="discount-pill">-{{ $discountPct }}% OFF</span>
             @endif
          </div>
          
          <p class="text-muted mb-4 description-text">
             {!! \Illuminate\Support\Str::limit(strip_tags($product->description), 200) !!}
          </p>

          <!-- Book Formats Selection (Amazon Style) -->
          @if($product->book_pricing && count($product->book_pricing) > 0)
          <div class="format-selection-wrapper mb-4">
              <div class="format-options-container">
                  @foreach($product->book_pricing as $fIndex => $fItem)
                      <div class="format-box {{ $fIndex === 0 ? 'active' : '' }}" 
                           onclick="updateBookPrice('{{ $fItem['format'] }}', {{ $fItem['price'] }}, '{{ $fItem['note'] ?? '' }}', '{{ $fItem['title'] ?? '' }}', '{{ $fItem['description'] ?? '' }}', this)">
                          <span class="format-title">
                             @if(str_contains(strtolower($fItem['format']), 'audio'))
                                <i class="bi bi-soundwave text-warning"></i>
                             @endif
                             {{ $fItem['format'] }}
                          </span>
                          <span class="format-price">{{ $currentCurrency ?? '$' }}{{ number_format($fItem['price'], 2) }}</span>
                          @if(isset($fItem['note']) && $fItem['note'])
                            <span class="format-subtext">{{ $fItem['note'] }}</span>
                          @endif
                      </div>
                  @endforeach
              </div>
          </div>

          <!-- Dynamic Amazon Buy Box -->
          <div class="amazon-payment-card mb-4">
              <div class="p-3 border rounded shadow-sm bg-white">
                  <div class="d-flex align-items-baseline mb-2">
                       <span class="text-danger fs-3 fw-bold me-2" id="dynamicPrice">{{ $currentCurrency ?? '$' }}{{ number_format($product->book_pricing[0]['price'] ?? 0, 2) }}</span>
                       @if($discountPct > 0)
                         <span class="text-muted text-decoration-line-through small">{{ $currentCurrency ?? '$' }}{{ number_format($oldPrice, 2) }}</span>
                       @endif
                  </div>
                  
                  <div class="mb-3">
                      <h6 class="fw-bold mb-1" id="dynamicFormatTitle">{{ ($product->book_pricing[0]['title'] ?? '') ?: ($product->book_pricing[0]['format'] ?? 'Selected Format') }}</h6>
                      <p class="text-muted small mb-0" id="dynamicFormatNote">{{ ($product->book_pricing[0]['description'] ?? '') ?: ($product->book_pricing[0]['note'] ?? '') }}</p>
                  </div>
                  
                  <div class="mt-3 fs-tiny text-muted border-top pt-2">
                        <p class="mb-1"><i class="bi bi-shield-check text-success"></i> Secure transaction</p>
                        <p class="mb-0" id="dynamicDeliveryInfo">
                            @php
                                $firstFormat = strtolower($product->book_pricing[0]['format'] ?? '');
                                $isDigital = str_contains($firstFormat, 'kindle') || str_contains($firstFormat, 'audio') || str_contains($firstFormat, 'pdf');
                            @endphp
                            <i class="bi bi-{{ $isDigital ? 'lightning-fill text-warning' : 'truck text-primary' }}"></i> 
                            {{ $isDigital ? 'Instant Digital Delivery' : 'Standard Shipping available' }}
                        </p>
                  </div>
              </div>
          </div>
          @elseif(isset($bookFormats) && $bookFormats->count() > 0)
          <div class="format-selection-wrapper mb-4">
              <div class="format-options-container">
                  @foreach($bookFormats as $format)
                      @php
                         $formatLabel = $format->category;
                         $subText = '';
                         if(str_contains(strtolower($formatLabel), 'softcopy') || str_contains(strtolower($formatLabel), 'pdf')) $formatLabel = 'PDF / Softcopy';
                         if(str_contains(strtolower($formatLabel), 'hard') || str_contains(strtolower($formatLabel), 'physical')) $formatLabel = 'Hardcover';
                         if(str_contains(strtolower($formatLabel), 'e-book') || str_contains(strtolower($formatLabel), 'kindle')) $formatLabel = 'Kindle Edition';
                         if(str_contains(strtolower($formatLabel), 'audio')) {
                             $formatLabel = 'Audiobook';
                             $subText = 'with free trial';
                         }
                      @endphp
                      <a href="{{ route('product.show', $format->slug) }}" class="format-box {{ $format->id == $product->id ? 'active' : '' }}">
                          <span class="format-title">
                             @if($formatLabel == 'Audiobook')
                                <i class="bi bi-soundwave text-warning"></i>
                             @endif
                             {{ $formatLabel }}
                          </span>
                          <span class="format-price">{{ $currentCurrency ?? '$' }}{{ number_format($format->price, 2) }}</span>
                          @if($subText)
                            <span class="format-subtext">{{ $subText }}</span>
                          @endif
                      </a>
                  @endforeach
              </div>
          </div>
          @endif

          <!-- Book Quick Facts (Amazon Style) -->
          @if($product->product_type === 'book' || $product->author)
          <div class="book-quick-facts mb-4 py-3 border-top border-bottom">
              <div class="row text-center g-3">
                  @if($product->listening_length)
                  <div class="col">
                      <div class="fact-item">
                        <div class="small text-muted mb-1">Listening Length</div>
                        <div class="fact-icon mb-1"><i class="bi bi-headphones"></i></div>
                        <div class="small fw-bold">{{ $product->listening_length }}</div>
                      </div>
                  </div>
                  @endif
                  
                  @if($product->author)
                  <div class="col">
                      <div class="fact-item">
                        <div class="small text-muted mb-1">Author</div>
                        <div class="fact-icon mb-1"><i class="bi bi-pen"></i></div>
                        <div class="small fw-bold">{{ $product->author }}</div>
                      </div>
                  </div>
                  @endif

                  @if($product->narrator)
                  <div class="col">
                      <div class="fact-item">
                        <div class="small text-muted mb-1">Narrator</div>
                        <div class="fact-icon mb-1"><i class="bi bi-mic"></i></div>
                        <div class="small fw-bold">{{ $product->narrator }}</div>
                      </div>
                  </div>
                  @endif

                  @if($product->publication_date)
                  <div class="col">
                      <div class="fact-item">
                        <div class="small text-muted mb-1">Publication date</div>
                        <div class="fact-icon mb-1"><i class="bi bi-calendar3"></i></div>
                        <div class="small fw-bold">{{ \Carbon\Carbon::parse($product->publication_date)->format('M d, Y') }}</div>
                      </div>
                  </div>
                  @endif

                  @if($product->language)
                  <div class="col">
                      <div class="fact-item">
                        <div class="small text-muted mb-1">Language</div>
                        <div class="fact-icon mb-1"><i class="bi bi-globe"></i></div>
                        <div class="small fw-bold">{{ $product->language }}</div>
                      </div>
                  </div>
                  @endif
              </div>
          </div>
          @endif

          <!-- Book Preview Buttons -->
          @if($product->preview_audio || $product->preview_pdf)
          <div class="row g-2 mb-4">
              @if($product->preview_audio)
              <div class="col-6">
                  <button type="button" class="btn btn-preview-audio btn-action w-100" data-bs-toggle="modal" data-bs-target="#audioPreviewModal">
                      <i class="bi bi-play-circle-fill me-2"></i> Listen Preview
                  </button>
              </div>
              @endif
              @if($product->preview_pdf)
              <div class="col-6">
                  <button type="button" class="btn btn-read-sample btn-action w-100" data-bs-toggle="modal" data-bs-target="#pdfPreviewModal">
                      <i class="bi bi-book-half me-2"></i> Read Sample
                  </button>
              </div>
              @endif
          </div>
          @endif

          <!-- Add to Cart Form -->
          <div id="cartForm" class="mb-4">
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="variant_id" id="selectedVariantId" value="">
            <input type="hidden" name="selected_book_format" id="selectedBookFormat" value="{{ $product->book_pricing[0]['format'] ?? '' }}">

            @if($product->product_type == 'variable' && count($variants) > 0)
              <div class="mb-4">
                <label class="variant-label">Choose an Option:</label>
                <div class="d-flex flex-wrap" id="variantSwatches">
                  @foreach($variants as $v)
                    <div class="variant-swatch {{ $v->color ? 'p-1' : '' }}"
                         title="{{ $v->name }}"
                         onclick="selectVariant(this, '{{ $v->id }}', '{{ number_format($v->final_price, 2) }}', '{{ $v->sku ?: $sku }}', '{{ $v->image }}')">
                         
                      @if($v->color && $v->color !== '#000000' && $v->color !== '#ffffff')
                        <div class="swatch-color" style="background-color: {{ $v->color }}"></div>
                      @elseif($v->image)
                         @php $vImg = (strpos($v->image, 'http') === 0) ? $v->image : asset('uploads/' . $v->image); @endphp
                         <img src="{{ $vImg }}" style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px;">
                      @else
                        {{ $v->name }}
                      @endif
                    </div>
                  @endforeach
                </div>
                <div id="selectedVariantName" class="small text-muted mt-1 fw-medium"></div>
              </div>
            @endif

            @if($product->is_external || $product->product_type === 'external')
                <div class="action-group">
                    <a href="{{ $product->external_url ?: '#' }}" target="_blank" class="btn btn-action btn-buy-now w-100">
                        <i class="bi bi-box-arrow-up-right me-2"></i> {{ $product->external_button_text ?: 'Buy Now' }}
                    </a>
                </div>
            @else
                @if(is_feature_enabled('EcommerceCore', true))
                <div class="action-group">
                   <div class="d-flex align-items-center">
                     <button class="btn btn-light border px-2" onclick="if(this.nextElementSibling.value > 1) this.nextElementSibling.value--">-</button>
                     <input type="number" id="quantityInput" class="form-control border-0 text-center mx-1" value="1" min="1" style="width: 50px;">
                     <button class="btn btn-light border px-2" onclick="this.previousElementSibling.value++">+</button>
                   </div>
                   
                   <button type="button" class="btn btn-action add-to-cart-btn" onclick="handleAddToCart({{ $product->id }}, event)">
                     <i class="bi bi-bag-plus"></i> Add to Cart
                   </button>
                   
                   <button type="button" class="btn btn-action btn-buy-now" onclick="buyNow({{ $product->id }}, event)">
                     Buy Now
                   </button>
                </div>
                @else
                <div class="p-3 bg-light rounded-3 border">
                    <span class="badge bg-secondary-subtle text-secondary mb-1"><i class="fas fa-eye me-1"></i> Catalog Showcase Mode</span>
                    <p class="small text-muted mb-0">Direct online checkout is currently disabled. Please contact store support for inquiries or quotation.</p>
                </div>
                @endif
            @endif
          </div>

          <!-- Chat Button -->
          @if($product->seller_id && \Nwidart\Modules\Facades\Module::has('LiveChat') && \Nwidart\Modules\Facades\Module::isEnabled('LiveChat'))
            <button class="btn btn-chat" data-bs-toggle="modal"
                    data-bs-target="{{ Auth::check() ? '#chatModal' : '#loginModal' }}">
               <i class="bi bi-chat-dots-fill me-2"></i> Chat with Seller about this Product
            </button>
          @endif

          <!-- Trust Badges -->
          <div class="trust-badges">
             <div class="trust-item">
                <div class="trust-icon"><i class="bi bi-shield-check"></i></div>
                <div class="trust-text">Verified</div>
             </div>
             <div class="trust-item">
                <div class="trust-icon"><i class="bi bi-truck"></i></div>
                <div class="trust-text">Fast Delivery</div>
             </div>
             <div class="trust-item">
                <div class="trust-icon"><i class="bi bi-arrow-counterclockwise"></i></div>
                <div class="trust-text">Easy Return</div>
             </div>
          </div>
          
          <!-- Social Share -->
          <div class="d-flex align-items-center gap-2">
            <span class="small text-muted fw-bold">Share:</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-light rounded-circle"><i class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($product->name) }}" target="_blank" class="btn btn-sm btn-light rounded-circle"><i class="fab fa-twitter"></i></a>
            <a href="https://wa.me/?text={{ urlencode($product->name . ' ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-light rounded-circle"><i class="fab fa-whatsapp"></i></a>
          </div>

        </div>
      </div>
    </div>
    
    <!-- BOTTOM: Details Tabs -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="product-tabs">
          <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button">Description</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec" type="button">Specifications</button>
            </li>
            @if(is_feature_enabled('ProductReviews'))
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button">Reviews ({{ $ratingCount }})</button>
            </li>
            @endif
          </ul>
          <div class="tab-content pt-4" id="myTabContent">
            <!-- Description -->
            <div class="tab-pane fade show active" id="desc" role="tabpanel">
               <div class="row">
                 <div class="col-lg-10">
                   <div class="prose">
                      {!! $product->description ?: '<p class="text-muted">No detailed description available.</p>' !!}
                   </div>
                   @if(isset($highlights) && count($highlights) > 0)
                     <div class="mt-4">
                       <h6 class="fw-bold mb-3">Highlights</h6>
                       <ul class="list-unstyled">
                         @foreach($highlights as $li)
                           <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> {{ $li }}</li>
                         @endforeach
                       </ul>
                     </div>
                   @endif
                 </div>
               </div>
            </div>
            
            <!-- Specifications -->
            <div class="tab-pane fade" id="spec" role="tabpanel">
               @if(isset($attributes) && count($attributes) > 0)
                 <div class="table-responsive" style="max-width: 800px;">
                    <table class="table table-bordered">
                       <tbody>
                          @foreach($attributes as $attr)
                            <tr>
                               <th class="bg-light" style="width: 30%;">{{ $attr->attr_name }}</th>
                               <td>{{ $attr->attr_value }}</td>
                            </tr>
                          @endforeach
                       </tbody>
                    </table>
                 </div>
               @else
                 <p class="text-muted">No specifications found.</p>
               @endif
            </div>
            
            @if(is_feature_enabled('ProductReviews'))
            <!-- Reviews -->
            <div class="tab-pane fade" id="review" role="tabpanel">
               <div class="row">
                  <div class="col-lg-4 mb-4">
                     <div class="card bg-light border-0 p-4 text-center h-100">
                        <div class="display-4 fw-bold text-dark">{{ $ratingAvg ?: '0.0' }}</div>
                        <div class="text-warning mb-2">
                           @for($i = 1; $i <= 5; $i++)
                              <i class="fas fa-star{{ $i <= round($ratingAvg ?: 0) ? '' : '-half-alt' }} {{ $i > ceil($ratingAvg ?: 0) ? 'text-muted' : '' }}"></i>
                           @endfor
                        </div>
                        <p class="text-muted small mb-0">Based on {{ $ratingCount }} reviews</p>
                        
                        @auth
                           @if($canReview)
                               <button class="btn btn-primary w-100 mt-4" type="button" data-bs-toggle="collapse" data-bs-target="#writeReview">
                                  Write a Review
                               </button>
                           @else
                               <button class="btn btn-secondary w-100 mt-4" disabled>Purchase to Review</button>
                               <small class="d-block mt-2 text-muted">You must buy this product to leave a review.</small>
                           @endif
                        @else
                           <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 mt-4">Login to Review</a>
                        @endauth
                     </div>
                  </div>
                  
                  <div class="col-lg-8">
                     <!-- Review Form -->
                     @if(auth()->check() && $canReview)
                     <div class="collapse mb-4" id="writeReview">
                        <div class="card p-4 border shadow-sm">
                           <h6 class="mb-3">Submit your review</h6>
                           <form method="POST" action="{{ route('product.review.store', $product->id) }}">
                              @csrf
                              <div class="mb-3">
                                 <label class="form-label small fw-bold">Rating</label>
                                 <div class="rating-select">
                                    @for($i = 5; $i >= 1; $i--)
                                      <input type="radio" class="btn-check" name="rating" value="{{ $i }}" id="rating{{ $i }}" required>
                                      <label class="btn btn-outline-warning btn-sm me-1" for="rating{{ $i }}">{{ $i }} <i class="fas fa-star"></i></label>
                                    @endfor
                                 </div>
                              </div>
                              <div class="mb-3">
                                 <label class="form-label small fw-bold">Title</label>
                                 <input type="text" class="form-control" name="title" required placeholder="Summarize your experience">
                              </div>
                              <div class="mb-3">
                                 <label class="form-label small fw-bold">Review</label>
                                 <textarea class="form-control" name="body" rows="4" required placeholder="What did you like or dislike?"></textarea>
                              </div>
                              <button type="submit" class="btn btn-dark">Post Review</button>
                           </form>
                        </div>
                     </div>
                     @endif
                  
                     <!-- Review List -->
                     @if(isset($reviews) && count($reviews) > 0)
                        @foreach($reviews as $review)
                           <div class="review-card mb-3 pb-3 border-bottom">
                              <div class="d-flex justify-content-between mb-2">
                                 <div class="d-flex align-items-center">
                                    <div class="review-avatar me-3 bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                       {{ substr($review->user->name ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                       <h6 class="mb-0 fw-bold">{{ $review->user->name ?? 'Anonymous' }} <small class="text-success ms-1"><i class="bi bi-check-circle-fill"></i> Verified Purchase</small></h6>
                                       <div class="text-warning small">
                                          @for($i = 1; $i <= 5; $i++)
                                             <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }} text-warning"></i>
                                          @endfor
                                       </div>
                                    </div>
                                 </div>
                                 <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                              </div>
                              <h6 class="fw-bold mt-2">{{ $review->title }}</h6>
                              <p class="text-muted mb-2">{!! nl2br(e($review->body)) !!}</p>
                              
                              <div class="d-flex align-items-center gap-3">
                                  <span class="small text-muted">Was this review helpful?</span>
                                  <button class="btn btn-sm btn-light border rounded-pill px-3 vote-btn" 
                                          onclick="voteReview({{ $review->id }}, 'helpful', this)">
                                      <i class="bi bi-hand-thumbs-up{{ $review->userVote && $review->userVote->type == 'helpful' ? '-fill text-primary' : '' }}"></i> 
                                      <span class="count">{{ $review->helpful_count }}</span>
                                  </button>
                                  <button class="btn btn-sm btn-light border rounded-pill px-3 vote-btn" 
                                          onclick="voteReview({{ $review->id }}, 'not_helpful', this)">
                                      <i class="bi bi-hand-thumbs-down{{ $review->userVote && $review->userVote->type == 'not_helpful' ? '-fill text-danger' : '' }}"></i> 
                                      <span class="count">{{ $review->not_helpful_count }}</span>
                                  </button>
                              </div>
                           </div>
                        @endforeach
                     @else
                        <div class="text-center py-5 text-muted">
                           <i class="bi bi-chat-square-quote fs-1 mb-2"></i>
                           <p>No reviews yet. Be the first to share your thoughts!</p>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
    
    <!-- Related Products -->
    @if(isset($relatedProducts) && count($relatedProducts) > 0)
      <div class="mt-5">
         <h4 class="fw-bold mb-4">Related Products</h4>
         <div class="row row-cols-2 row-cols-md-4 g-4">
            @foreach($relatedProducts as $rp)
              <div class="col">
                 <div class="card h-100 border-0 shadow-sm" style="transition: transform 0.2s;">
                    @php 
                      $rpImg = $rp->mainImage; 
                      $rpImg = (strpos($rpImg, 'http') === 0) ? $rpImg : asset('uploads/' . $rpImg);
                    @endphp
                    <a href="{{ route('product.show', $rp->slug ?? $rp->id) }}" class="text-decoration-none">
                       <img src="{{ $rpImg }}" class="card-img-top" alt="{{ $rp->name }}" style="height: 200px; object-fit: contain; padding: 1rem;">
                    </a>
                    <div class="card-body">
                       <a href="{{ route('product.show', $rp->slug ?? $rp->id) }}" class="text-decoration-none text-dark">
                          <h6 class="card-title text-truncate">{{ $rp->name }}</h6>
                       </a>
                       <div class="fw-bold text-primary">{{ $currentCurrency ?? '$' }}{{ number_format($rp->final_price, 2) }}</div>
                    </div>
                 </div>
              </div>
            @endforeach
         </div>
      </div>
    @endif

  </div>

  @if(Auth::check() && $product->seller_id && \Nwidart\Modules\Facades\Module::has('LiveChat') && \Nwidart\Modules\Facades\Module::isEnabled('LiveChat'))
    <!-- Chat Modal -->
    <div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title fw-bold" id="chatModalLabel">Chat with {{ $vendor_name ?? 'Seller' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('user.chat.start') }}" method="POST">
            @csrf
            <div class="modal-body pt-0">
              <div class="d-flex align-items-center bg-light p-3 rounded-3 mb-3">
                <img src="{{ $mainImage }}" class="rounded me-3 bg-white border"
                  style="width: 50px; height: 50px; object-fit: contain;">
                <div class="small fw-bold">{{ $product->name }}</div>
              </div>
              <input type="hidden" name="seller_id" value="{{ $product->seller_id }}">
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Your Message</label>
                <textarea name="message" class="form-control bg-light border-0" rows="4"
                  placeholder="Hi, I'm interested in this product..." required></textarea>
              </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
              <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary rounded-pill px-4">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
  
  <!-- Login Modal for Guest Chat -->
  @if(!Auth::check())
      <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-sm">
              <div class="modal-content text-center p-4">
                  <div class="mb-3">
                      <i class="bi bi-shield-lock fs-1 text-primary"></i>
                  </div>
                  <h5>Login Required</h5>
                  <p class="text-muted small">Please login to chat with the seller.</p>
                  <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Login</a>
                  <button type="button" class="btn btn-link text-decoration-none btn-sm" data-bs-dismiss="modal">Close</button>
              </div>
          </div>
      </div>
  @endif

@endsection

@push('scripts')
  <script>
    function selectVariant(el, id, price, sku, image) {
      document.querySelectorAll('.variant-swatch').forEach(s => s.classList.remove('active'));
      el.classList.add('active');
      document.getElementById('selectedVariantId').value = id;
      document.querySelector('.current-price').innerText = `{{ $currentCurrency ?? '$' }}${price}`;
      document.getElementById('selectedVariantName').innerText = 'Selected: ' + el.getAttribute('title');
      
      if(image && image !== 'null' && image !== '') {
          // Check if full URL or path
          const imgSrc = (image.indexOf('http') === 0) ? image : `{{ asset('uploads/') }}/${image}`;
          document.getElementById('mainImg').src = imgSrc;
      }
    }

    function handleAddToCart(productId, event) {
      const selectedVariantId = document.getElementById('selectedVariantId').value;
      const selectedFormat = document.getElementById('selectedBookFormat')?.value;
      const qty = document.getElementById('quantityInput').value;
      const isVariable = {{ $product->product_type == 'variable' ? 'true' : 'false' }};

      if (isVariable && !selectedVariantId) {
        showToast('Please select an option first!', 'error');
        return;
      }

      window.addToCart(productId, qty, selectedVariantId, (event ? event.currentTarget : null), false, selectedFormat);
    }

    function buyNow(productId, event) {
      const selectedVariantId = document.getElementById('selectedVariantId').value;
      const selectedFormat = document.getElementById('selectedBookFormat')?.value;
      const qty = document.getElementById('quantityInput').value;
      const isVariable = {{ $product->product_type == 'variable' ? 'true' : 'false' }};

      if (isVariable && !selectedVariantId) {
        showToast('Please select an option first!', 'error');
        return;
      }

      window.addToCart(productId, qty, selectedVariantId, (event ? event.currentTarget : null), true, selectedFormat).then(data => {
        if (data && data.success) {
          window.location.href = '{{ route('cart.index') }}';
        }
      });
    }
    
    function addToWishlist(pid, btnElement) {
        const btn = btnElement || event.currentTarget || event.target.closest('button');
        
        fetch('/wishlist/add/' + pid, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({})
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '{{ route('login') }}';
                return null;
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                showToast(data.message, 'success');
                
                // Update Badge
                const badge = document.getElementById('wishlist-count-badge');
                if (badge && data.count !== undefined) {
                   badge.textContent = data.count;
                   badge.style.display = data.count > 0 ? '' : 'none';
                } else if (badge && data.was_added) {
                   let count = parseInt(badge.textContent || '0');
                   if (isNaN(count)) count = 0;
                   badge.textContent = count + 1;
                   badge.style.display = '';
                }

                // Visual update on button
                if (btn) {
                   const icon = btn.querySelector('i');
                   if (icon) {
                       icon.classList.remove('bi-heart');
                       icon.classList.add('bi-heart-fill', 'text-danger');
                   } else {
                       btn.innerHTML = '<i class="bi bi-heart-fill text-danger me-1"></i> Wishlist';
                   }
                }
            } else if (data) {
                showToast(data.message || 'Error adding to wishlist', 'error');
            }
        })
        .catch(err => console.error(err));
    }
    
    function addToCompare(pid) {
         fetch('{{ route('compare.add', ['productId' => '__ID__']) }}'.replace('__ID__', pid), {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        }).then(r => r.json()).then(d => showToast(d.message || 'Added to Compare'));
    }

    function voteReview(reviewId, type, btn) {
        fetch('{{ url("review") }}/' + reviewId + '/vote', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ type: type })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Find local context
                const container = btn.closest('.d-flex');
                const helpfulBtn = container.querySelector('button[onclick*="helpful"]');
                const notHelpfulBtn = container.querySelector('button[onclick*="not_helpful"]');
                
                // Update counts
                helpfulBtn.querySelector('.count').textContent = data.helpful_count;
                notHelpfulBtn.querySelector('.count').textContent = data.not_helpful_count;
                
                // Toggle icons/classes
                const hIcon = helpfulBtn.querySelector('i');
                const nIcon = notHelpfulBtn.querySelector('i');
                
                // Reset basic state
                hIcon.className = 'bi bi-hand-thumbs-up';
                nIcon.className = 'bi bi-hand-thumbs-down';
                
                // Simple feedback toast
               showToast('Vote recorded!');
               
               // Reload to sync UI state cleanly (easiest for now)
               window.location.reload(); 
            } else {
                showToast(data.message || 'Error voting', 'error');
            }
        })
        .catch(err => console.error(err));
    }

    function switchMedia(url, type) {
        const container = document.getElementById('mainMediaContainer');
        if (!container) return;

        if (type === 'video') {
            container.innerHTML = `<video id="mainVideo" src="${url}" class="img-fluid rounded" controls autoplay muted style="max-height: 100%;"></video>`;
        } else {
            container.innerHTML = `<img id="mainImg" src="${url}" alt="{{ $product->name }}" class="img-fluid rounded">`;
        }
        
        // Update active class on thumbs
        document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
        const activeThumb = event.currentTarget.classList.contains('gallery-thumb') ? event.currentTarget : event.currentTarget.querySelector('.gallery-thumb');
        if(activeThumb) activeThumb.classList.add('active');
    }
  </script>
    <!-- Audio Preview Modal -->
    @if($product->preview_audio)
    <div class="modal fade preview-modal" id="audioPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-music-note-beamed text-primary me-2"></i> Audio Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="stopPreviewAudio()"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-muted mb-4 small">Enjoy a short preview of "{{ $product->name }}" audio version.</p>
                    <div class="audio-player-container">
                        <audio id="previewAudioPlayer" controls class="w-100">
                            <source src="{{ $product->preview_audio }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">
                            <i class="bi bi-info-circle me-1"></i> Full version available after purchase
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- PDF Preview Modal -->
    @if($product->preview_pdf)
    <div class="modal fade preview-modal" id="pdfPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Book Sample Preview</h5>
                            <small class="text-muted">{{ $product->name }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-secondary bg-opacity-10" style="min-height: 80vh;">
                    <iframe src="{{ $product->preview_pdf }}#toolbar=0" width="100%" height="100%" style="border: none; min-height: 80vh;"></iframe>
                </div>
                <div class="modal-footer justify-content-center border-top-0">
                    <button type="button" class="btn btn-buy-now px-5 rounded-pill shadow-sm" onclick="buyNow({{ $product->id }}, event)">
                        <i class="bi bi-cart-check-fill me-2"></i> Buy Full Version Now
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        function stopPreviewAudio() {
            const player = document.getElementById('previewAudioPlayer');
            if (player) {
                player.pause();
                player.currentTime = 0;
            }
        }

        function updateBookPrice(format, price, note, title, description, element) {
            // Update Price Display
            const priceEl = document.querySelector('.current-price');
            const dynamicPriceEl = document.getElementById('dynamicPrice');
            const currency = '{{ $currentCurrency ?? "$" }}';
            const formattedPrice = `${currency}${price.toFixed(2)}`;

            if (priceEl) priceEl.textContent = formattedPrice;
            if (dynamicPriceEl) dynamicPriceEl.textContent = formattedPrice;

            // Update Format Display
            const titleEl = document.getElementById('dynamicFormatTitle');
            const noteEl = document.getElementById('dynamicFormatNote');
            
            if (titleEl) titleEl.textContent = title || format;
            if (noteEl) noteEl.textContent = description || note;

            // Update Delivery Info
            const deliveryEl = document.getElementById('dynamicDeliveryInfo');
            if (deliveryEl) {
                const isDigital = format.toLowerCase().includes('kindle') || 
                                  format.toLowerCase().includes('audio') || 
                                  format.toLowerCase().includes('pdf');
                
                deliveryEl.innerHTML = isDigital ? 
                    '<i class="bi bi-lightning-fill text-warning"></i> Instant Digital Delivery' : 
                    '<i class="bi bi-truck text-primary"></i> Standard Shipping available';
            }

            // Update Format Hidden Input
            const formatInput = document.getElementById('selectedBookFormat');
            if (formatInput) formatInput.value = format;

            // Update Price Input for Cart
            const mainPriceInput = document.getElementById('main_product_price');
            if (mainPriceInput) mainPriceInput.value = price;

            // Update Active State
            document.querySelectorAll('.format-box').forEach(box => box.classList.remove('active'));
            element.classList.add('active');
        }
    </script>
@endpush