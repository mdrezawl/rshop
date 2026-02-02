<?php $__env->startSection('title', ($title ?? 'All Products') . ' - ' . config('app.name')); ?>

<?php $__env->startPush('styles'); ?>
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

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: #f3f4f6;
      color: var(--text-dark);
    }

    /* Breadcrumb */
    .breadcrumb-section {
      background: #fff;
      padding: 1rem 0;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid var(--border-color);
    }

    .breadcrumb {
      background: transparent;
      margin: 0;
      padding: 0;
      font-size: 0.875rem;
    }

    .breadcrumb-item+.breadcrumb-item::before {
      content: "›";
      color: var(--text-muted);
      padding: 0 0.5rem;
    }

    .breadcrumb-item a {
      color: var(--primary-color);
      text-decoration: none;
    }

    .breadcrumb-item a:hover {
      text-decoration: underline;
    }

    .breadcrumb-current {
      color: var(--text-muted);
    }

    /* Products Layout */
    .products-layout {
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: 1.5rem;
      margin-bottom: 3rem;
    }

    @media (max-width: 991px) {
      .products-layout {
        grid-template-columns: 1fr;
      }
    }

    /* Filters Sidebar */
    .filters-sidebar {
      background: #fff;
      border-radius: 12px;
      padding: 1.5rem;
      height: fit-content;
      position: sticky;
      top: 20px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 991px) {
      .filters-sidebar {
        display: none;
      }
    }

    .filters-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--border-color);
    }

    .filters-header h3 {
      font-size: 1.25rem;
      font-weight: 700;
      margin: 0;
      color: var(--text-dark);
    }

    .clear-filters-btn {
      background: none;
      border: none;
      color: var(--primary-color);
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      transition: all 0.2s;
    }

    .clear-filters-btn:hover {
      background: var(--bg-light);
    }

    /* Filter Group */
    .filter-group {
      margin-bottom: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border-color);
    }

    .filter-group:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .filter-title {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: var(--text-dark);
    }

    .filter-options {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      max-height: 200px;
      overflow-y: auto;
      padding-right: 0.25rem;
    }

    /* Custom scrollbar */
    .filter-options::-webkit-scrollbar {
      width: 4px;
    }

    .filter-options::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    .filter-options::-webkit-scrollbar-thumb {
      background: #ccc;
      border-radius: 4px;
    }

    .filter-options::-webkit-scrollbar-thumb:hover {
      background: #aaa;
    }

    .filter-checkbox {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      cursor: pointer;
      font-size: 0.875rem;
      color: var(--text-dark);
      transition: all 0.2s;
    }

    .filter-checkbox:hover {
      color: var(--primary-color);
    }

    .filter-checkbox input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: var(--primary-color);
    }

    .filter-count {
      margin-left: auto;
      color: var(--text-muted);
      font-size: 0.8rem;
    }

    /* Price Range */
    .price-range-inputs {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }

    .price-input-group {
      position: relative;
      flex: 1;
    }

    .price-currency-symbol {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 0.875rem;
      z-index: 1;
    }

    .price-input {
      width: 100%;
      padding: 0.625rem 0.625rem 0.625rem 1.75rem;
      /* space for $ symbol */
      border: 1px solid var(--border-color);
      border-radius: 8px;
      font-size: 0.875rem;
      text-align: left;
      transition: all 0.2s;
    }

    .price-input:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(63, 114, 175, 0.1);
    }

    .price-separator {
      color: var(--text-muted);
      font-weight: 600;
    }

    .apply-price-btn {
      width: 100%;
      margin-top: 0.75rem;
      padding: 0.75rem;
      background: var(--primary-color);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      transition: all 0.2s;
    }

    .apply-price-btn:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(63, 114, 175, 0.2);
    }

    /* Products Main */
    .products-main {
      background: transparent;
    }

    /* Products Header */
    .products-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding: 1.25rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 576px) {
      .products-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }
    }

    .products-count h2 {
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0 0 0.25rem 0;
      color: var(--text-dark);
    }

    .products-count p {
      margin: 0;
      color: var(--text-muted);
      font-size: 0.875rem;
    }

    .products-sort {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .products-sort label {
      font-weight: 600;
      font-size: 0.875rem;
      color: var(--text-dark);
      margin: 0;
    }

    .sort-dropdown {
      padding: 0.625rem 1rem;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      font-size: 0.875rem;
      background: #fff;
      cursor: pointer;
      min-width: 180px;
    }

    .sort-dropdown:focus {
      outline: none;
      border-color: var(--primary-color);
    }

    /* Products Grid */
    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 1.25rem;
    }

    @media (max-width: 576px) {
      .container {
        padding-left: 8px !important;
        padding-right: 8px !important;
      }

      .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
        padding: 0;
      }

      .product-card-large {
        min-width: unset !important;
        width: 100% !important;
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
        padding: 8px 5px !important;
        font-size: 0.75rem !important;
      }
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



    /* Pagination */
    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0.5rem;
      margin-top: 2rem;
      padding: 1.5rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .pagination-btn {
      padding: 0.625rem 1rem;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s;
    }

    .pagination-btn:hover:not(:disabled) {
      background: var(--primary-color);
      color: #fff;
      border-color: var(--primary-color);
    }

    .pagination-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .pagination-numbers {
      display: flex;
      gap: 0.5rem;
    }

    .pagination-number {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      transition: all 0.2s;
    }

    .pagination-number:hover {
      background: var(--bg-light);
    }

    .pagination-number.active {
      background: var(--primary-color);
      color: #fff;
      border-color: var(--primary-color);
    }

    .pagination-dots {
      padding: 0 0.5rem;
      color: var(--text-muted);
    }

    /* Mobile Filter Button */
    .mobile-filter-btn {
      display: none;
      position: fixed;
      bottom: 20px;
      right: 20px;
      width: 56px;
      height: 56px;
      background: var(--primary-color);
      color: #fff;
      border: none;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      transition: all 0.2s;
    }

    .mobile-filter-btn:hover {
      transform: scale(1.1);
    }

    @media (max-width: 991px) {
      .mobile-filter-btn {
        display: flex;
        align-items: center;
        justify-content: center;
      }
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <!-- Breadcrumb -->
  <div class="breadcrumb-section">
    <div class="container">
      <div class="breadcrumb">
        <a href="<?php echo e(route('home')); ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span class="breadcrumb-current"><?php echo e($title ?? 'All Products'); ?></span>
      </div>
    </div>
  </div>

  <!-- Products Page Content -->
  <section class="products-page">
    <div class="container">
      <div class="products-layout">
        <!-- Left Sidebar - Filters -->
        <aside class="filters-sidebar">
          <div class="filters-header">
            <h3>Filters</h3>
            <button class="clear-filters-btn" onclick="window.location='<?php echo e(route('products.index')); ?>'">
              Clear All
            </button>
          </div>

          <!-- Price Range Filter -->
          <div class="filter-group">
            <form method="get" action="<?php echo e(route('products.index')); ?>">
              <?php if(request()->has('q')): ?>
                <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">
              <?php endif; ?>
              <h4 class="filter-title">Price Range</h4>
              <!-- Price inputs are now part of the main form -->
              <div class="price-range-inputs">
                <div class="price-input-group">
                  <span class="price-currency-symbol"><?php echo e($currentCurrency ?? '$'); ?></span>
                  <input type="number" placeholder="Min" class="price-input" name="min" value="<?php echo e($min ?? 0); ?>" min="0">
                </div>
                <span class="price-separator">-</span>
                <div class="price-input-group">
                  <span class="price-currency-symbol"><?php echo e($currentCurrency ?? '$'); ?></span>
                  <input type="number" placeholder="Max" class="price-input" name="max" value="<?php echo e($max ?? 100000); ?>"
                    min="0">
                </div>
              </div>
          </div>

          <!-- Category Filter -->
          <?php if($categoriesList && $categoriesList->count() > 0): ?>
            <div class="filter-group">
              <h4 class="filter-title">Category</h4>
              <div class="filter-options">
                <?php $__currentLoopData = $categoriesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="filter-checkbox">
                          <input type="checkbox" name="category[]" value="<?php echo e($cat); ?>" <?php echo e((is_array($category) && in_array($cat, $category)) || (is_string($category) && $category == $cat) || (is_object($category) && $category->name == $cat) ? 'checked' : ''); ?>>
                          <span><?php echo e($cat); ?></span>
                          <span class="filter-count">(<?php echo e(\App\Models\Product::where('category', $cat)->orWhereHas('categories', function ($q) use ($cat) {
                  $q->where('name', $cat); })->count()); ?>)</span>
                        </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
          <?php endif; ?>

          <!-- Brand Filter -->
          <?php if($brandsList && $brandsList->count() > 0): ?>
            <div class="filter-group">
              <h4 class="filter-title">Brand</h4>
              <div class="filter-options">
                <?php $__currentLoopData = $brandsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <label class="filter-checkbox">
                    <input type="checkbox" name="brand[]" value="<?php echo e($b); ?>" <?php echo e((is_array($brand) && in_array($b, $brand)) || (is_string($brand) && $brand == $b) ? 'checked' : ''); ?>>
                    <span><?php echo e($b); ?></span>
                    <span class="filter-count">(<?php echo e(\App\Models\Product::where('brand', $b)->count()); ?>)</span>
                  </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
          <?php endif; ?>

          <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
          <button class="apply-price-btn" type="submit">Apply Filters</button>
          </form>

          <!-- Rating Filter -->
          <div class="filter-group">
            <h4 class="filter-title">Customer Rating</h4>
            <div class="filter-options">
              <label class="filter-checkbox">
                <input type="checkbox" name="rating" value="5">
                <span class="rating-stars">★★★★★</span>
                <span class="filter-count">(156)</span>
              </label>
              <label class="filter-checkbox">
                <input type="checkbox" name="rating" value="4">
                <span class="rating-stars">★★★★☆ & up</span>
                <span class="filter-count">(289)</span>
              </label>
              <label class="filter-checkbox">
                <input type="checkbox" name="rating" value="3">
                <span class="rating-stars">★★★☆☆ & up</span>
                <span class="filter-count">(412)</span>
              </label>
            </div>
          </div>

          <!-- Availability Filter -->
          <div class="filter-group">
            <h4 class="filter-title">Availability</h4>
            <div class="filter-options">
              <label class="filter-checkbox">
                <input type="checkbox" name="availability" value="in-stock">
                <span>In Stock</span>
              </label>
              <label class="filter-checkbox">
                <input type="checkbox" name="availability" value="on-sale">
                <span>On Sale</span>
              </label>
            </div>
          </div>
        </aside>

        <!-- Main Products Area -->
        <main class="products-main">
          <!-- Products Header -->
          <div class="products-header">
            <div class="products-count">
              <h2><?php echo e($title ?? 'All Products'); ?></h2>
              <p><span
                  id="productCount"><?php echo e($products instanceof \Illuminate\Pagination\AbstractPaginator ? $products->total() : count($products)); ?></span>
                products found</p>
            </div>
            <div class="products-sort">
              <label for="sortSelect">Sort by:</label>
              <select id="sortSelect" class="sort-dropdown" onchange="sortProducts(this.value)">
                <option value="featured" <?php echo e($sort === 'featured' ? 'selected' : ''); ?>>Featured</option>
                <option value="price_asc" <?php echo e($sort === 'price_asc' ? 'selected' : ''); ?>>Price: Low to High</option>
                <option value="price_desc" <?php echo e($sort === 'price_desc' ? 'selected' : ''); ?>>Price: High to Low</option>
                <option value="new" <?php echo e($sort === 'new' ? 'selected' : ''); ?>>Newest</option>
                <option value="popular" <?php echo e($sort === 'popular' ? 'selected' : ''); ?>>Most Popular</option>
                <option value="rating" <?php echo e($sort === 'rating' ? 'selected' : ''); ?>>Highest Rated</option>
              </select>
            </div>
          </div>

          <!-- Products Grid -->
          <div class="products-grid" id="productsGrid">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <?php
                // Handle image URL - check for Cloudinary or local storage
                $imageUrl = null;

                // First try to get main_image accessor
                if ($p->main_image) {
                  $imageUrl = $p->main_image;
                }
                // Then try the image field
                elseif ($p->image) {
                  // Check if it's a Cloudinary URL
                  if (str_starts_with($p->image, 'http://') || str_starts_with($p->image, 'https://')) {
                    $imageUrl = $p->image;
                  } else {
                    // Local storage
                    $imageUrl = asset('storage/' . $p->image);
                  }
                }
                // Fallback to placeholder
                else {
                  $imageUrl = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop';
                }

                $href = route('product.show', $p->slug ?? $p->id);
              ?>

              <div class="product-card-large">
                <div class="product-image">
                  <a href="<?php echo e($href); ?>">
                    <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($p->name); ?>"
                      onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop'">
                  </a>
                  <div class="product-overlay">
                    <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>" onclick="openQuickView(<?php echo e($p->id); ?>)">
                      <i class="bi bi-eye me-1"></i> Quick View
                    </button>
                    <?php if(Auth::check() && $p->seller_id): ?>
                      <button class="overlay-btn ms-2" title="Chat with Seller"
                        onclick='openChatModal(<?php echo e($p->id); ?>, <?php echo e($p->seller_id); ?>, <?php echo json_encode($p->name); ?>, "<?php echo e($imageUrl); ?>")'>
                        <i class="bi bi-chat-dots-fill"></i>
                      </button>
                    <?php endif; ?>
                  </div>
                  <button class="wishlist-btn" onclick="addToWishlist(<?php echo e($p->id); ?>, this)">♡</button>
                  <button class="compare-btn" title="Compare" onclick="addToCompare(<?php echo e($p->id); ?>)">
                    <i class="bi bi-arrow-left-right"></i>
                  </button>
                  <?php if($p->discount_percentage > 0): ?>
                    <span class="discount-badge">SAVE <?php echo e($p->discount_percentage); ?>%</span>
                  <?php endif; ?>
                </div>
                <div class="product-info">
                  <div class="product-vendor"><?php echo e($p->brand ?? 'Brand'); ?></div>
                  <h3 class="product-title">
                    <a href="<?php echo e($href); ?>"><?php echo e($p->name); ?></a>
                  </h3>
                  <div class="product-rating">
                    <span class="stars">★★★★★</span>
                    <span class="rating-count">(<?php echo e(rand(100, 5000)); ?>)</span>
                  </div>
                  <div class="product-price">
                    <span class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span>
                    <?php if($p->discount_price !== null && $p->discount_price < $p->price): ?>
                      <span class="price-original"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->price, 2)); ?></span>
                    <?php endif; ?>
                  </div>
                  <button class="add-to-cart-btn" data-product-id="<?php echo e($p->id); ?>">
                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                  </button>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <!-- No products found - show placeholders -->
              <div class="col-12">
                <div class="alert alert-info text-center">
                  <h5>No products found</h5>
                  <p>Try adjusting your filters or search criteria.</p>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <!-- Pagination -->
          <?php if($products instanceof \Illuminate\Pagination\AbstractPaginator && $products->hasPages()): ?>
            <div class="pagination">
              <button class="pagination-btn pagination-prev" <?php echo e($products->onFirstPage() ? 'disabled' : ''); ?>

                onclick="window.location='<?php echo e($products->previousPageUrl()); ?>'">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
                Previous
              </button>
              <div class="pagination-numbers">
                <?php for($i = max(1, $products->currentPage() - 2); $i <= min($products->lastPage(), $products->currentPage() + 2); $i++): ?>
                  <button class="pagination-number <?php echo e($i === $products->currentPage() ? 'active' : ''); ?>"
                    onclick="window.location='<?php echo e($products->url($i)); ?>'"><?php echo e($i); ?></button>
                <?php endfor; ?>
                <?php if($products->currentPage() < $products->lastPage() - 3): ?>
                  <span class="pagination-dots">...</span>
                  <button class="pagination-number" onclick="window.location='<?php echo e($products->url($products->lastPage())); ?>'">
                    <?php echo e($products->lastPage()); ?>

                  </button>
                <?php endif; ?>
              </div>
              <button class="pagination-btn pagination-next" <?php echo e(!$products->hasMorePages() ? 'disabled' : ''); ?>

                onclick="window.location='<?php echo e($products->nextPageUrl()); ?>'">
                Next
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
              </button>
            </div>
          <?php endif; ?>
        </main>
      </div>
    </div>
  </section>

  <!-- Mobile Filter Button -->
  <button class="mobile-filter-btn" onclick="alert('Mobile filters coming soon!')">
    <i class="bi bi-funnel"></i>
  </button>

  <!-- Chat Modal -->
  <div class="modal fade" id="productChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header border-bottom-0">
          <h5 class="modal-title fw-bold">Chat with Seller</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('user.chat.start')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="modal-body pt-0">
            <div class="d-flex align-items-center bg-light p-2 rounded mb-3">
              <img id="chat-product-img" src="" class="rounded me-2"
                style="width: 40px; height: 40px; object-fit: cover;">
              <div id="chat-product-name" class="small fw-bold text-truncate"></div>
            </div>
            <input type="hidden" name="seller_id" id="chat-seller-id">
            <input type="hidden" name="product_id" id="chat-product-id">
            <div class="mb-3">
              <label class="form-label small fw-bold">Your Message</label>
              <textarea name="message" class="form-control" rows="4"
                placeholder="Hello, I have a question about this product..." required></textarea>
            </div>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Send Message</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script>
    function openChatModal(productId, sellerId, productName, productImg) {
      document.getElementById('chat-product-id').value = productId;
      document.getElementById('chat-seller-id').value = sellerId;
      document.getElementById('chat-product-name').textContent = productName;
      document.getElementById('chat-product-img').src = productImg;

      var myModal = new bootstrap.Modal(document.getElementById('productChatModal'));
      myModal.show();
    }

    function sortProducts(sortValue) {
      const url = new URL(window.location.href);
      url.searchParams.set('sort', sortValue);
      url.searchParams.set('page', '1');
      window.location.href = url.toString();
    }

    function filterByCategory(category) {
      const url = new URL(window.location.href);
      const currentCategory = url.searchParams.get('category');

      if (currentCategory === category) {
        url.searchParams.delete('category');
      } else {
        url.searchParams.set('category', category);
      }
      url.searchParams.set('page', '1');
      window.location.href = url.toString();
    }

    function filterByBrand(brand) {
      const url = new URL(window.location.href);
      const currentBrand = url.searchParams.get('brand');

      if (currentBrand === brand) {
        url.searchParams.delete('brand');
      } else {
        url.searchParams.set('brand', brand);
      }
      url.searchParams.set('page', '1');
      window.location.href = url.toString();
    }


    function addToCompare(productId) {
      fetch('/compare/add/' + productId, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({})
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Show toast success (if available) or update button state
            if (typeof showToast === 'function') {
              showToast(data.message, 'success');
            } else {
              // Fallback visual feedback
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
            }

            // Update Compare Badge
            const badge = document.getElementById('compare-count-badge');
            if (badge && data.count !== undefined) {
              badge.textContent = data.count;
              badge.style.display = data.count > 0 ? '' : 'none';
            }
            // Reload logic or badge update could go here if global header didn't auto-update
          } else {
            alert('Error: ' + data.message);
          }
        })
        .catch(error => {
          console.error('Error:', error);
        });
    }

    function openQuickView(productId) {
      // Show loading or spinner if desired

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
          // Fallback: direct to product page
          // window.location.href = `/product/${productId}`; 
        });
    }

    function addToWishlist(productId, btnElement) {
      const btn = btnElement || event.currentTarget || event.target.closest('button');

      fetch('/wishlist/add/' + productId, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
          'Accept': 'application/json'
        },
        body: JSON.stringify({})
      })
        .then(response => {
          if (response.status === 401) {
            window.location.href = '<?php echo e(route('login')); ?>';
            return null;
          }
          return response.json();
        })
        .then(data => {
          if (data && data.success) {
            if (typeof showToast === 'function') {
              showToast(data.message, 'success');
            }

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
              btn.innerHTML = '<i class="bi bi-heart-fill text-danger"></i>';
              // btn.classList.add('text-danger');
            }

          } else if (data) {
            if (typeof showToast === 'function') {
              showToast(data.message || 'Error adding to wishlist', 'error');
            }
          }
        })
        .catch(error => console.error('Error:', error));
    }
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/products.blade.php ENDPATH**/ ?>