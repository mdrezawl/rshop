@extends('layouts.affiliate')

@section('affiliate-title', 'Get Links')

@push('admin-styles')
    <style>
        .dashboard-main {
            padding: 2rem;
            background: #f8f9fa;
            min-height: calc(100vh - 140px);
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 2rem;
            align-items: center;
        }

        .code-section h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            opacity: 0.95;
        }

        .code-display {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .code-value {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 1.5rem;
            font-weight: 700;
            backdrop-filter: blur(10px);
        }

        .copy-btn {
            background: white;
            color: #667eea;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .copy-btn:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }

        .rate-section {
            text-align: right;
        }

        .rate-section p:first-child {
            font-size: 0.875rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .rate-value {
            font-size: 2.5rem;
            font-weight: 700;
        }

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr 250px auto;
            gap: 1rem;
        }

        .search-form input,
        .search-form select {
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.9375rem;
        }

        .search-form input:focus,
        .search-form select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-btn {
            background: #3b82f6;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .search-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f3f4f6;
        }

        .product-image-placeholder {
            width: 100%;
            height: 200px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image-placeholder svg {
            width: 64px;
            height: 64px;
            color: #d1d5db;
        }

        .product-content {
            padding: 1.5rem;
        }

        .product-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 1rem;
            height: 3rem;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #3b82f6;
        }

        .product-old-price {
            font-size: 0.875rem;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .commission-box {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
        }

        .commission-label {
            font-size: 0.75rem;
            color: #065f46;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .commission-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: #059669;
        }

        .link-section {
            margin-bottom: 1rem;
        }

        .link-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: block;
        }

        .link-input-group {
            display: flex;
        }

        .link-input {
            flex: 1;
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-right: none;
            border-radius: 8px 0 0 8px;
            background: #f9fafb;
            font-family: 'Courier New', monospace;
            font-size: 0.75rem;
            color: #4b5563;
        }

        .link-copy-btn {
            background: #3b82f6;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0 8px 8px 0;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .link-copy-btn:hover {
            background: #2563eb;
        }

        .view-product-link {
            display: block;
            text-align: center;
            color: #3b82f6;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: color 0.2s;
        }

        .view-product-link:hover {
            color: #2563eb;
        }

        /* Empty State */
        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            color: #d1d5db;
            margin: 0 auto 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #9ca3af;
        }

        /* Tips Section */
        .tips-section {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 1px solid #93c5fd;
            border-radius: 16px;
            padding: 1.75rem;
            margin-top: 2rem;
        }

        .tips-section h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 1rem;
        }

        .tips-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .tips-list li {
            display: flex;
            align-items: flex-start;
            color: #1e40af;
            font-size: 0.9375rem;
            margin-bottom: 0.75rem;
        }

        .tips-list li:last-child {
            margin-bottom: 0;
        }

        .tips-list svg {
            width: 20px;
            height: 20px;
            color: #3b82f6;
            margin-right: 0.75rem;
            margin-top: 0.125rem;
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-main {
                padding: 1rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .rate-section {
                text-align: left;
            }

            .search-form {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .code-display {
                flex-direction: column;
                align-items: stretch;
            }

            .code-value {
                font-size: 1.125rem;
                text-align: center;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-main">
        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1" style="font-size: 1.875rem; font-weight: 700; color: #1f2937;">
                Get Your Affiliate Links 🔗
            </h2>
            <p style="color: #6b7280; font-size: 1rem;">Browse products and copy your unique affiliate links to share</p>
        </div>

        <!-- Affiliate Code Card -->
        <div class="info-card">
            <div class="info-grid">
                <div class="code-section">
                    <h3>Your Affiliate Code</h3>
                    <div class="code-display">
                        <div class="code-value">{{ $affiliate->affiliate_code }}</div>
                        <button onclick="copyCode('{{ $affiliate->affiliate_code }}')" class="copy-btn">
                            Copy Code
                        </button>
                    </div>
                </div>
                <div class="rate-section">
                    <p>Commission Rate</p>
                    <div class="rate-value">{{ number_format($affiliate->commission_rate, 2) }}%</div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="search-card">
            <form action="{{ route('affiliate.links') }}" method="GET" class="search-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products...">
                <select name="category">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>

        <!-- Products Grid -->
        <div class="products-grid">
            @forelse($products as $product)
                <div class="product-card">
                    <!-- Product Image -->
                    @if($product->main_image && $product->main_image !== 'https://via.placeholder.com/600x600?text=No+Image')
                        <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="product-image">
                    @else
                        <div class="product-image-placeholder">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif

                    <!-- Product Info -->
                    <div class="product-content">
                        <h3 class="product-title">{{ $product->name }}</h3>

                        <div class="product-price-row">
                            <span class="product-price">${{ number_format($product->price, 2) }}</span>
                            @if($product->compare_at_price && $product->compare_at_price > $product->price)
                                <span class="product-old-price">${{ number_format($product->compare_at_price, 2) }}</span>
                            @endif
                        </div>

                        <!-- Commission Preview -->
                        <div class="commission-box">
                            <div class="commission-label">Your Commission</div>
                            <div class="commission-value">
                                ${{ number_format(($product->price * $affiliate->commission_rate) / 100, 2) }}
                            </div>
                        </div>

                        <!-- Affiliate Link -->
                        <div class="link-section">
                            <label class="link-label">Your Affiliate Link</label>
                            <div class="link-input-group">
                                <input type="text"
                                    value="{{ route('product.show', ['slug' => $product->slug, 'ref' => $affiliate->affiliate_code]) }}"
                                    readonly class="link-input" id="link-{{ $product->id }}">
                                <button onclick="copyLink({{ $product->id }})" class="link-copy-btn">
                                    Copy
                                </button>
                            </div>
                        </div>

                        <!-- View Product -->
                        <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="view-product-link">
                            View Product →
                        </a>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1;">
                    <div class="empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <h3>No products found</h3>
                        <p>Try adjusting your search or filters</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif

        <!-- Tips Section -->
        <div class="tips-section">
            <h3>💡 Tips for Success</h3>
            <ul class="tips-list">
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Share products that you genuinely recommend to your audience
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Use social media, blogs, or email to share your affiliate links
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Track your performance in the dashboard to see what works best
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Be transparent with your audience about using affiliate links
                </li>
            </ul>
        </div>
    </div>
@endsection

@push('admin-scripts')
    <script>
        function copyLink(productId) {
            const input = document.getElementById('link-' + productId);
            input.select();
            document.execCommand('copy');

            // Show success feedback
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = '✓ Copied!';
            button.style.background = '#10b981';

            setTimeout(() => {
                button.textContent = originalText;
                button.style.background = '#3b82f6';
            }, 2000);
        }

        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✓ Copied!';

                setTimeout(() => {
                    button.textContent = originalText;
                }, 2000);
            });
        }
    </script>
@endpush