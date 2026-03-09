@extends('layouts.master')

@section('title', 'Compare Products — ' . config('app.name'))

@section('content')
    <style>
        :root {
            --primary-blue: #112d4e;
            --accent-blue: #3f72af;
            --soft-bg: #f8fafc;
            --border-color: #e2e8f0;
        }

        .compare-wrapper {
            background-color: #fff;
            padding-bottom: 5rem;
        }

        .compare-hero {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            padding: 4rem 0 3rem;
            color: white;
            text-align: center;
            border-radius: 0 0 40px 40px;
            margin-bottom: 3rem;
        }

        .compare-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .compare-container {
            position: relative;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .compare-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            min-width: 800px;
            /* Ensures scrolling on smaller mobile */
        }

        @media (max-width: 768px) {
            .compare-table {
                min-width: 600px;
            }

            .compare-hero {
                padding: 3rem 0 2rem;
                border-radius: 0 0 30px 30px;
            }

            .compare-hero h1 {
                font-size: 1.75rem;
            }
        }

        .compare-table th,
        .compare-table td {
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            vertical-align: top;
        }

        /* Sticky First Column */
        .feature-col {
            position: sticky;
            left: 0;
            background: #f1f5f9;
            z-index: 10;
            width: 180px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            text-align: left;
        }

        @media (max-width: 576px) {
            .feature-col {
                width: 120px;
                padding: 1rem !important;
            }

            .compare-table th,
            .compare-table td {
                padding: 1rem;
            }
        }

        .product-col {
            text-align: center;
            min-width: 250px;
            background: #fff;
        }

        .compare-img-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 16px;
        }

        .compare-img {
            width: 100%;
            max-width: 180px;
            height: 180px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .product-col:hover .compare-img {
            transform: scale(1.05);
        }

        .remove-btn {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            width: 28px;
            height: 28px;
            background: white;
            color: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: none;
            z-index: 5;
            transition: all 0.2s;
        }

        .remove-btn:hover {
            background: #ef4444;
            color: white;
            transform: scale(1.1);
        }

        .product-name {
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
            text-decoration: none;
            display: block;
            font-size: 1rem;
            line-height: 1.4;
        }

        .price-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #059669;
            margin-bottom: 1rem;
        }

        .attribute-text {
            color: #475569;
            font-size: 0.9375rem;
            text-align: center;
        }

        .stock-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .empty-compare {
            padding: 5rem 1rem;
            text-align: center;
        }

        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }
    </style>

    <div class="compare-wrapper">
        <div class="compare-hero">
            <div class="container">
                <h1 class="display-5 fw-bold mb-2">Compare Products</h1>
                <p class="lead opacity-80 mb-0">Find the perfect choice by comparing specifications side-by-side.</p>
            </div>
        </div>

        <div class="container">
            @if(isset($products) && count($products) > 0)
                <div class="d-lg-none text-center mb-3">
                    <span class="badge bg-light text-muted border py-2 px-3 rounded-pill">
                        <i class="bi bi-arrows-expand me-1" style="transform: rotate(90deg);"></i>
                        Swipe left/right to compare
                    </span>
                </div>
                <div class="compare-card">
                    <div class="compare-container">
                        <table class="compare-table">
                            <thead>
                                <tr>
                                    <th class="feature-col shadow-sm">Product Details</th>
                                    @foreach($products as $p)
                                        <th class="product-col">
                                            <div class="compare-img-wrapper">
                                                <form action="{{ route('compare.remove', $p->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="remove-btn" title="Remove Product">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </form>
                                                @php
                                                    $img = $p->mainImage ?? $p->image;
                                                    $imgSrc = (strpos($img, 'http') === 0) ? $img : asset('uploads/' . $img);
                                                @endphp
                                                <a href="{{ route('product.show', $p->slug ?? $p->id) }}">
                                                    <img src="{{ $imgSrc }}" class="compare-img" alt="{{ $p->name }}"
                                                        onerror="this.src='https://via.placeholder.com/200x200?text=No+Image';">
                                                </a>
                                            </div>
                                            <a href="{{ route('product.show', $p->slug ?? $p->id) }}"
                                                class="product-name">{{ $p->name }}</a>
                                            <div class="price-value">
                                                {{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 0) }}
                                            </div>
                                            <button class="btn btn-primary btn-sm rounded-pill w-100 fw-bold py-2"
                                                onclick="addToCart({{ $p->id }})">
                                                <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                            </button>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="feature-col shadow-sm">Brand</td>
                                    @foreach($products as $p)
                                        <td class="attribute-text fw-semibold">{{ $p->brand ?? 'Generic' }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="feature-col shadow-sm">Category</td>
                                    @foreach($products as $p)
                                        <td class="attribute-text">{{ $p->category ?? 'General' }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="feature-col shadow-sm">Availability</td>
                                    @foreach($products as $p)
                                        <td class="text-center">
                                            @if($p->stock > 0)
                                                <span class="stock-badge bg-success-subtle text-success">
                                                    <i class="bi bi-check-circle-fill me-1"></i> In Stock
                                                </span>
                                            @else
                                                <span class="stock-badge bg-danger-subtle text-danger">
                                                    <i class="bi bi-x-circle-fill me-1"></i> Out of Stock
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="feature-col shadow-sm">Rating</td>
                                    @foreach($products as $p)
                                        <td class="text-center">
                                            <div class="text-warning small mb-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star{{ $i <= round($p->rating ?? 0) ? '-fill' : '' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="text-muted small">({{ $p->reviews_count ?? 0 }} Reviews)</span>
                                        </td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="feature-col shadow-sm">Summary</td>
                                    @foreach($products as $p)
                                        <td class="attribute-text small text-start">
                                            {{ Str::limit(strip_tags($p->description), 150) }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg rounded-pill px-5 fw-bold">
                        <i class="bi bi-plus-lg me-2"></i> Add More to Compare
                    </a>
                </div>
            @else
                <div class="empty-compare">
                    <div class="empty-icon shadow-sm d-inline-flex align-items-center justify-content-center bg-light rounded-circle"
                        style="width: 100px; height: 100px;">
                        <i class="bi bi-shuffle" style="font-size: 3rem;"></i>
                    </div>
                    <h2 class="fw-bold mt-4">Your Comparison list is empty</h2>
                    <p class="text-muted mb-4 fs-5">Add products to compare their features side-by-side.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-5 rounded-pill fw-bold shadow-sm">
                        Browse Products
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function addToCart(productId) {
            if (typeof window.addToCart === 'function') {
                window.addToCart(productId, 1, null, event.target.closest('button'));
                return;
            }
            // Fallback...
            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: 'product_id=' + productId + '&quantity=1'
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (window.showToast) {
                            showToast('Product added to cart!', 'success');
                        } else {
                            alert('Product added to cart!');
                        }
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        alert(data.message || 'Could not add to cart.');
                    }
                })
                .catch(err => console.error('Cart Error:', err));
        }
    </script>
@endsection