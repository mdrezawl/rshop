@extends('layouts.master')

@section('title', 'Compare Products — ' . config('app.name'))

@push('styles')
    <style>
        :root {
            --bs-blue: #0d6efd;
            --bs-indigo: #6610f2;
            --secondary-bg: #f8fafc;
            --border: #eaecf0;
        }

        body {
            background: #ffffff;
        }

        .hero-section {
            background: linear-gradient(180deg, #f0fdf4 0%, #fff 100%);
            padding: 4rem 0 3rem;
            text-align: center;
        }

        .compare-table-wrapper {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            margin-bottom: 4rem;
            position: relative;
        }

        .compare-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            min-width: 900px; /* Ensure horizontal scroll on mobile */
        }

        .compare-table th,
        .compare-table td {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            border-right: 1px solid var(--border);
            vertical-align: middle;
        }

        .compare-table th:last-child,
        .compare-table td:last-child {
            border-right: none;
        }

        .col-feature {
            width: 200px;
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            position: sticky;
            left: 0;
            z-index: 10;
        }

        .product-col {
            text-align: center;
            background: #fff;
            position: relative;
            min-width: 280px;
        }

        .product-img {
            width: 160px;
            height: 160px;
            object-fit: contain;
            mix-blend-mode: multiply;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }

        .product-img:hover {
            transform: scale(1.05);
        }

        .product-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            text-decoration: none;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-title:hover {
            color: var(--bs-blue);
        }

        .price-current {
            font-size: 1.5rem;
            font-weight: 800;
            color: #059669;
        }

        .price-badge {
            background: #ecfdf5;
            color: #047857;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .remove-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            color: #ef4444;
            background: #fee2e2;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            border: none;
        }

        .remove-btn:hover {
            background: #ef4444;
            color: white;
            transform: rotate(90deg);
        }

        .attribute-val {
            font-size: 0.95rem;
            color: #334155;
        }

        /* Empty State */
        .empty-state {
            padding: 4rem 1rem;
        }
        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }
    </style>
@endpush

@section('content')
    <!-- Hero Header -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-6 fw-bold text-dark mb-3">Compare Products</h1>
            <p class="text-muted lead fs-6">
                Compare specs, features, and prices side-by-side to make the best decision.
            </p>
        </div>
    </div>

    <div class="container pb-5">
        @if(isset($products) && count($products) > 0)
            <div class="compare-table-wrapper">
                <div class="table-responsive">
                    <table class="compare-table">
                        <!-- Product Info Row -->
                        <tr>
                            <td class="col-feature text-center">
                                <span class="d-block pt-5">Specifications</span>
                            </td>
                            @foreach($products as $p)
                                @php
                                    $img = $p->mainImage ?? $p->image;
                                    $imgSrc = (strpos($img, 'http') === 0) ? $img : asset('uploads/' . $img);
                                @endphp
                                <td class="product-col pt-4">
                                    <form action="{{ route('compare.remove', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="remove-btn" title="Remove Product">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                    
                                    <a href="{{ route('product.show', $p->slug ?? $p->id) }}" class="d-block">
                                        <img src="{{ $imgSrc }}" class="product-img" alt="{{ $p->name }}"
                                             onerror="this.src='https://via.placeholder.com/160?text=No+Image'">
                                    </a>
                                    
                                    <a href="{{ route('product.show', $p->slug ?? $p->id) }}" class="product-title">
                                        {{ $p->name }}
                                    </a>
                                    
                                    <div class="mt-2 text-center">
                                        <div class="price-current">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 0) }}</div>
                                        @if($p->discount_percentage > 0)
                                            <span class="price-badge mt-1 d-inline-block">Save {{ $p->discount_percentage }}%</span>
                                        @endif
                                    </div>

                                    <div class="mt-3">
                                        <button class="btn btn-dark btn-sm rounded-pill w-100 fw-semibold" 
                                                onclick="addToCart({{ $p->id }})">
                                            Add to Cart
                                        </button>
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        <!-- Ratings -->
                        <tr>
                            <td class="col-feature ps-4">
                                Rating & Reviews
                            </td>
                            @foreach($products as $p)
                                <td class="text-center">
                                    <div class="text-warning small mb-1">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="bi bi-star{{ $i <= round($p->rating ?? 0) ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <small class="text-muted">({{ $p->reviews_count ?? 0 }} reviews)</small>
                                </td>
                            @endforeach
                        </tr>

                        <!-- Brand -->
                        <tr>
                            <td class="col-feature ps-4">Brand</td>
                            @foreach($products as $p)
                                <td class="text-center attribute-val">{{ $p->brand ?? '—' }}</td>
                            @endforeach
                        </tr>

                        <!-- Category -->
                        <tr>
                            <td class="col-feature ps-4">Category</td>
                            @foreach($products as $p)
                                <td class="text-center attribute-val">{{ $p->category ?? 'General' }}</td>
                            @endforeach
                        </tr>

                        <!-- Availability -->
                        <tr>
                            <td class="col-feature ps-4">Availability</td>
                            @foreach($products as $p)
                                <td class="text-center">
                                    @if($p->stock > 0)
                                        <span class="text-success fw-bold small"><i class="bi bi-check-circle-fill me-1"></i> In Stock</span>
                                    @else
                                        <span class="text-danger fw-bold small"><i class="bi bi-x-circle-fill me-1"></i> Out of Stock</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        
                        <!-- Description -->
                        <tr>
                            <td class="col-feature ps-4">Summary</td>
                            @foreach($products as $p)
                                <td class="text-center text-muted small px-4">
                                    {{ Str::limit(strip_tags($p->description), 100) }}
                                </td>
                            @endforeach
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="text-center mt-4">
                 <a href="{{ route('products.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-2"></i> Add More Products
                 </a>
            </div>

        @else
            <div class="text-center empty-state">
                <div class="empty-icon">
                    <i class="bi bi-layout-split"></i>
                </div>
                <h3 class="h4 fw-bold">No items to compare</h3>
                <p class="text-muted mb-4">Add items to compare list to see them side-by-side.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill px-5 py-2 fw-semibold">
                    Browse Products
                </a>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    function addToCart(productId) {
        // Reuse the main add to cart logic, typically available globally or add inline here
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
            if(data.success) {
                // Ideally show toast
                alert('Added to cart!');
                window.location.reload(); 
            } else {
                alert('Could not add to cart.');
            }
        });
    }
</script>
@endpush

@push('styles')
    <style>
        :root {
            --compare-bg: #f8fafc;
            --border-color: #e2e8f0;
        }

        .compare-hero {
            background: linear-gradient(135deg, #3F72AF 0%, #112D4E 100%);
            padding: 3rem 0;
            color: #fff;
            margin-bottom: 2rem;
            border-radius: 0 0 24px 24px;
        }

        .compare-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
            margin-bottom: 3rem;
            border: 1px solid var(--border-color);
        }

        .compare-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .compare-table th,
        .compare-table td {
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .feature-label {
            background: #f1f5f9;
            font-weight: 700;
            text-align: left !important;
            width: 200px;
            color: #475569;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .compare-product-img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        .btn-remove-compare {
            color: #ef4444;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s;
        }

        .btn-remove-compare:hover {
            text-decoration: underline;
        }

        .empty-compare {
            text-align: center;
            padding: 5rem 2rem;
        }

        .price-tag {
            font-size: 1.25rem;
            font-weight: 800;
            color: #1b888a;
        }
    </style>
@endpush

@section('content')
    <div class="compare-hero">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-2">Compare Products</h1>
            <p class="lead opacity-75">Compare features and specifications to find the perfect choice.</p>
        </div>
    </div>

    <div class="container">
        @if(isset($products) && count($products) > 0)
            <div class="compare-container">
                <table class="compare-table">
                    <tr>
                        <th class="feature-label">Product</th>
                        @foreach($products as $p)
                            <td>
                                <div class="position-relative">
                                    <form action="{{ route('compare.remove', $p->id) }}" method="POST"
                                        class="position-absolute top-0 end-0">
                                        @csrf
                                        <button type="submit" class="btn btn-link p-0 text-danger border-0" title="Remove">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('product.show', $p->slug ?? $p->id) }}">
                                        <img src="{{ asset('uploads/' . $p->image) }}" class="compare-product-img" alt="{{ $p->name }}"
                                            onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                                    </a>
                                    <a href="{{ route('product.show', $p->slug ?? $p->id) }}" class="text-decoration-none text-dark">
                                        <h6 class="fw-bold mb-1">{{ $p->name }}</h6>
                                    </a>
                                    <div class="price-tag">{{ $currentCurrency ?? '$' }}{{ number_format($p->final_price, 0) }}</div>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="feature-label">Brand</td>
                        @foreach($products as $p)
                            <td>{{ $p->brand ?: 'Generic' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="feature-label">Category</td>
                        @foreach($products as $p)
                            <td>{{ $p->category ?: 'N/A' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="feature-label">Availability</td>
                        @foreach($products as $p)
                            <td>
                                @if($p->stock > 0)
                                    <span class="badge bg-success">In Stock</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="feature-label">Action</td>
                        @foreach($products as $p)
                            <td>
                                <button class="btn btn-primary btn-sm rounded-pill px-4" onclick="addToCart({{ $p->id }})">Add to
                                    Cart</button>
                            </td>
                        @endforeach
                    </tr>
                </table>
            </div>
        @else
            <div class="empty-compare card border-0 shadow-sm rounded-4 mb-5">
                <div class="display-1 text-muted opacity-25 mb-4">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <h3>No products to compare</h3>
                <p class="text-muted mb-4">Add products from our catalog to see them side-by-side here.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold">Browse
                    Products</a>
            </div>
        @endif
    </div>
@endsection