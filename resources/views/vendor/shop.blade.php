@extends('layouts.master')

@section('title', $seller->shop_name . ' - Store')

@section('content')
    <style>
        :root {
            --primary-color: #3f72af;
            --primary-dark: #112d4e;
            --text-dark: #112d4e;
            --text-muted: #6b7280;
            --border-color: #dbe2ef;
            --bg-light: #f9f7f7;
            --danger-color: #ef4444;
            --success-color: #10b981;
            --warning-color: #f59e0b;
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

        /* Product Info */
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
    <div class="bg-light py-5">
        <div class="container">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center text-md-start mb-3 mb-md-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mx-md-0 shadow-sm"
                                style="width: 100px; height: 100px; font-size: 2.5rem; border: 4px solid #fff;">
                                {{ strtoupper(substr($seller->shop_name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="col-md-7 text-center text-md-start">
                            <h1 class="h2 fw-bold mb-1">{{ $seller->shop_name }}</h1>
                            <p class="text-muted mb-2">Member since {{ $seller->created_at->format('M Y') }}</p>
                            @if($seller->description)
                                <p class="mb-0 text-secondary">{{ Str::limit($seller->description, 150) }}</p>
                            @endif
                        </div>
                        <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                            <div class="d-flex gap-2 justify-content-center justify-content-md-end">
                                @if(Auth::check())
                                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#contactSellerModal">
                                        <i class="fas fa-envelope me-2"></i>Contact
                                    </button>
                                    <button class="btn {{ $isFollowing ? 'btn-success' : 'btn-primary' }}" id="followBtn" onclick="toggleFollow({{ $seller->id }})">
                                        <i class="fas {{ $isFollowing ? 'fa-check' : 'fa-plus' }} me-2"></i>
                                        <span id="followText">{{ $isFollowing ? 'Following' : 'Follow' }}</span>
                                    </button>
                                @elseif(!Auth::check())
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary"><i class="fas fa-envelope me-2"></i>Contact</a>
                                    <a href="{{ route('login') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Follow</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Seller Modal -->
            <div class="modal fade" id="contactSellerModal" tabindex="-1" aria-labelledby="contactSellerModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="contactSellerModalLabel">Contact {{ $seller->shop_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('user.chat.start') }}" method="POST">
                            @csrf
                            <input type="hidden" name="seller_id" value="{{ $seller->id }}">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Write your message here..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 mb-4">
                    <!-- Mobile Category Toggle -->
                    <button class="btn btn-primary w-100 d-lg-none mb-3" type="button" data-bs-toggle="collapse"
                        data-bs-target="#shopCategories" aria-expanded="false" aria-controls="shopCategories">
                        <i class="fas fa-filter me-2"></i> Browse Categories
                    </button>

                    <!-- Sidebar content -->
                    <div class="collapse d-lg-block" id="shopCategories">
                        <div class="card border-0 shadow-sm sticky-top" style="top: 20px; z-index: 10;">
                            <div class="card-header bg-white fw-bold py-3">Store Categories</div>
                            <div class="list-group list-group-flush" style="max-height: 70vh; overflow-y: auto;">
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center active">
                                    All Products <span class="badge bg-light text-primary rounded-pill">{{ ($products instanceof \Illuminate\Pagination\LengthAwarePaginator || $products instanceof \Illuminate\Pagination\Paginator) ? $products->total() : count($products) }}</span>
                                </a>
                                @if(isset($sellerCategories) && count($sellerCategories) > 0)
                                    @foreach($sellerCategories as $scat)
                                        @if($scat)
                                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                {{ $scat }}
                                                <i class="fas fa-chevron-right small text-muted"></i>
                                            </a>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <h4 class="mb-4">Products</h4>
                    @if(count($products) > 0)
                        <div class="row g-4">
                            @foreach($products as $p)
                              @php
                                // Handle image URL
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

                                <div class="col-xl-4 col-lg-6 col-md-6 col-6">
                                    <div class="product-card-large">
                                        <div class="product-image">
                                          <img src="{{ $imageUrl }}" alt="{{ $p->name }}"
                                            onerror="this.src='https://motobros.com/wp-content/uploads/2024/09/no-image.jpeg'">
                                          <div class="product-overlay">
                                            <button class="overlay-btn" onclick="openQuickView({{ $p->id }})">Quick View</button>
                                          </div>
                                          <button class="wishlist-btn" onclick="addToWishlist({{ $p->id }}, this)">♡</button>
                                          <button class="compare-btn" title="Compare" onclick="addToCompare({{ $p->id }})">
                                            <i class="bi bi-arrow-left-right"></i>
                                          </button>
                                          @if($discountPercent > 0)
                                            <span class="discount-badge">SAVE {{ $discountPercent }}%</span>
                                          @endif
                                        </div>
                                        <div class="product-info">
                                          <div class="product-vendor">{{ $p->brand ?? 'Brand' }}</div>
                                          <h3 class="product-title">
                                            <a href="{{ $href }}">{{ $p->name }}</a>
                                          </h3>
                                          <div class="product-rating">
                                            <span class="stars">★★★★★</span>
                                            <span class="rating-count">({{ rand(100, 5000) }})</span>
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
                        <div class="text-center py-5 bg-white rounded shadow-sm">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="mb-0 text-muted">No products found in this store.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
          <div class="modal-body p-0">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal"
              aria-label="Close"></button>
            <div class="row g-0">
              <!-- Product Image -->
              <div class="col-md-6 bg-light d-flex align-items-center justify-content-center" style="min-height: 400px;">
                <img id="qv-product-image" src="" alt="Product" class="img-fluid"
                  style="max-height: 400px; object-fit: contain;">
              </div>
              <!-- Product Details -->
              <div class="col-md-6 p-4 d-flex flex-column justify-content-center">
                <div class="mb-2">
                  <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1"
                    id="qv-product-category">Category</span>
                  <span class="text-muted small ms-2" id="qv-product-vendor">Vendor</span>
                </div>
                <h3 class="fw-bold mb-3" id="qv-product-name">Product Name</h3>
                <div class="mb-3">
                  <span class="h4 fw-bold text-primary" id="qv-product-price">{{ $currentCurrency ?? '$' }}0.00</span>
                  <span class="text-decoration-line-through text-muted ms-2" id="qv-product-old-price"></span>
                </div>
                <p class="text-muted mb-4" id="qv-product-description">Description...</p>

                <div class="d-grid gap-2">
                  <a href="#" id="qv-view-details-btn" class="btn btn-primary rounded-pill py-2">View Full Details</a>
                  <button type="button" class="btn btn-outline-secondary rounded-pill py-2"
                    data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    @push('scripts')
    <script>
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