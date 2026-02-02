<?php $__env->startSection('title', 'Home - ' . config('app.name')); ?>

<?php $__env->startSection('content'); ?>
  <?php if(!empty($sliderImages) && count($sliderImages) > 0): ?>
    <!-- Hero Section - Split Screen Design -->
    <section class="hero-section">
      <div class="hero-slider" id="heroSlider">
        <?php $__currentLoopData = $sliderImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="hero-slide <?php echo e($index === 0 ? 'active' : ''); ?> hero-slide-<?php echo e($slide->id); ?>"
            style="background-color: <?php echo e($slide->bg_color ?? '#f3f4f6'); ?>;
                                                                                                                                                <?php if($slide->background_image): ?>
                                                                                                                                                  background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url('<?php echo e(strpos($slide->background_image, 'http') === 0 ? $slide->background_image : asset('uploads/hero/' . $slide->background_image)); ?>');
                                                                                                                                                  background-size: cover;
                                                                                                                                                  background-position: center;
                                                                                                                                                <?php endif; ?>">
            <!-- Background Elements -->
            <?php if(!$slide->background_image): ?>
              <div class="hero-bg-gradient"
                style="background: <?php echo e($slide->bg_color ? 'linear-gradient(135deg, ' . $slide->bg_color . ' 0%, ' . adjust_brightness($slide->bg_color, -20) . ' 100%)' : 'linear-gradient(135deg, ' . ($index % 2 == 0 ? '#3F72AF 0%, #112D4E 100%' : '#112D4E 0%, #3F72AF 100%') . ')'); ?>;">
              </div>
            <?php endif; ?>
            <div class="hero-shape hero-shape-1"></div>
            <div class="hero-shape hero-shape-2"></div>
            <div class="hero-shape hero-shape-3"></div>

            <div class="container">
              <div class="hero-split-container">
                <!-- Left Content -->
                <div class="hero-content-side">
                  <?php if($slide->subtitle): ?>
                    <span class="hero-badge">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z">
                        </path>
                      </svg>
                      <?php echo e($slide->subtitle); ?>

                    </span>
                  <?php endif; ?>

                  <h1 class="hero-title"><?php echo e($slide->title); ?></h1>

                  <?php if($slide->description): ?>
                    <p class="hero-description">
                      <?php echo e($slide->description); ?>

                    </p>
                  <?php endif; ?>

                  <div class="hero-cta">
                    <a href="<?php echo e($slide->link_url ?: route('products.index')); ?>"
                      class="btn btn-primary-hero text-decoration-none">
                      <span>Shop Now</span>
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                      </svg>
                    </a>
                    <?php if($slide->video_url): ?>
                      <a href="<?php echo e($slide->video_url); ?>" target="_blank" class="btn btn-secondary-hero text-decoration-none">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <polygon points="5 3 19 12 5 21 5 3"></polygon>
                        </svg>
                        <span>Watch Video</span>
                      </a>
                    <?php endif; ?>
                  </div>
                  <div class="hero-trust-badges">
                    <?php if($slide->badge_1_text): ?>
                      <div class="trust-badge">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                          <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span><?php echo e($slide->badge_1_text); ?></span>
                      </div>
                    <?php endif; ?>
                    <?php if($slide->badge_2_text): ?>
                      <div class="trust-badge">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                          <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span><?php echo e($slide->badge_2_text); ?></span>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <!-- Right Product Showcase -->
                <div class="hero-product-side">
                  <?php if($slide->image): ?>
                    <div class="hero-product-float hero-product-1">
                      <img
                        src="<?php echo e((strpos($slide->image, 'http') === 0) ? $slide->image : asset('uploads/hero/' . $slide->image)); ?>"
                        alt="<?php echo e($slide->title); ?>" onerror="this.style.display='none'" />
                    </div>
                  <?php endif; ?>

                  <?php if($slide->image_2): ?>
                    <div class="hero-product-float hero-product-2">
                      <img
                        src="<?php echo e((strpos($slide->image_2, 'http') === 0) ? $slide->image_2 : asset('uploads/hero/' . $slide->image_2)); ?>"
                        alt="Product 2" onerror="this.style.display='none'" />
                    </div>
                  <?php endif; ?>

                  <?php if($slide->image_3): ?>
                    <div class="hero-product-float hero-product-3">
                      <img
                        src="<?php echo e((strpos($slide->image_3, 'http') === 0) ? $slide->image_3 : asset('uploads/hero/' . $slide->image_3)); ?>"
                        alt="Product 3" onerror="this.style.display='none'" />
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

    <?php $__env->startPush('styles'); ?>
      <style>
        <?php $__currentLoopData = $sliderImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if($slide->mobile_image): ?>
            @media (max-width: 768px) {
              .hero-slide-<?php echo e($slide->id); ?> {
                background-image: url('<?php echo e(strpos($slide->mobile_image, 'http') === 0 ? $slide->mobile_image : asset('uploads/hero/' . $slide->mobile_image)); ?>') !important;
                background-size: cover !important;
                background-position: center !important;
              }
            }

        <?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </style>
    <?php $__env->stopPush(); ?>
  <?php endif; ?>

  <!-- Quick Categories -->
  <section class="quick-categories">
    <div class="container">
      <div class="quick-categories-grid">
        <?php
          $displayCategories = collect();
          if (isset($sliderCategories) && count($sliderCategories) > 0) {
            $displayCategories = $sliderCategories;
          } elseif (isset($categories) && count($categories) > 0) {
            $displayCategories = $categories; // use all menu categories
          }
        ?>

        <?php if($displayCategories->count() > 0): ?>
          <div class="category-carousel-window" id="categoryWindow">
            <div class="category-carousel-track" id="categoryTrack">
              <?php $__currentLoopData = $displayCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('category.show', $cat->id)); ?>" class="category-carousel-item text-decoration-none">
                  <div class="quick-category-card h-100">
                    <div class="quick-category-icon">
                      <?php if($cat->image): ?>
                        <img src="<?php echo e(strpos($cat->image, 'http') === 0 ? $cat->image : asset('uploads/' . $cat->image)); ?>"
                          alt="<?php echo e($cat->name); ?>" style="width: 64px; height: 64px; object-fit: contain;"
                          onerror="this.parentElement.innerHTML='📦'">
                      <?php else: ?>
                        📦
                      <?php endif; ?>
                    </div>
                    <h3><?php echo e($cat->name); ?></h3>
                    <p>Trending styles</p>
                  </div>
                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>

          <?php $__env->startPush('styles'); ?>
            <style>
              .category-carousel-window {
                overflow: hidden;
                width: 100%;
                position: relative;
                padding: 10px 0;
              }

              .quick-categories-grid {
                display: block !important;
              }

              .category-carousel-track {
                display: flex;
                transition: transform 0.8s ease-in-out;
                width: 100%;
              }

              .category-carousel-item {
                flex: 0 0 16.666667%;
                /* Default 6 items */
                width: 16.666667%;
                max-width: 16.666667%;
                padding: 0 4px;
                /* Reduced padding further */
                box-sizing: border-box;
                min-width: 0;
              }

              /* Override card styles for carousel to ensure fit */
              .category-carousel-item .quick-category-card {
                padding: 10px 5px;
                width: 100%;
                min-width: 0;
              }

              .category-carousel-item h3 {
                font-size: 0.85rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
              }

              @media(max-width: 992px) {
                .category-carousel-item {
                  flex: 0 0 25%;
                  width: 25%;
                  max-width: 25%;
                }
              }

              @media(max-width: 768px) {
                .category-carousel-item {
                  flex: 0 0 33.33%;
                  width: 33.33%;
                  max-width: 33.33%;
                }
              }

              @media(max-width: 576px) {
                .category-carousel-item {
                  flex: 0 0 50%;
                  width: 50%;
                  max-width: 50%;
                }
              }
            </style>
          <?php $__env->stopPush(); ?>

          <?php $__env->startPush('scripts'); ?>
            <script>
              document.addEventListener('DOMContentLoaded', function () {
                const track = document.getElementById('categoryTrack');
                const items = track.querySelectorAll('.category-carousel-item');
                const itemCount = items.length;

                // Only activate if we have more items than visible (6)
                // But responsive breakpoints change visible count. 
                // Let's simplified assumption of 6 for large screens as requested.

                if (itemCount > 6) {
                  let currentIndex = 0;
                  const itemWidthPercent = 100 / 6; // 6 items view

                  // We need to clone items to make it infinite or just handle reset.
                  // Simple 1 to 1 scroll implies moving one item width.

                  setInterval(() => {
                    currentIndex++;

                    // Check if we reached the end (or near end)
                    // A simple way to seamless loop is complex without clones.
                    // For "1 to 1 scroll", we can append the first item to the end after transition?

                    // Let's use the transform approach with seamless append:
                    // Shift track left.
                    // When transition ends, move first item to end and reset transform.

                    // Calculate width of one item dynamically
                    const firstItem = track.querySelector('.category-carousel-item');
                    if (!firstItem) return;

                    const itemWidth = firstItem.offsetWidth;

                    track.style.transition = 'transform 0.8s ease-in-out';
                    track.style.transform = `translateX(-${itemWidth}px)`;

                    // After transition, reorganize DOM
                    setTimeout(() => {
                      track.style.transition = 'none';
                      track.appendChild(track.firstElementChild); // Move first to last
                      track.style.transform = 'translateX(0)';
                    }, 800); // Wait for transition

                  }, 10000); // 10 seconds
                }
              });
            </script>
          <?php $__env->stopPush(); ?>

        <?php else: ?>
          
          <div class="row g-3">
            <div class="col-6 col-md-2">
              <div class="quick-category-card">
                <div class="quick-category-icon">📱</div>
                <h3>Electronics</h3>
              </div>
            </div>
            <div class="col-6 col-md-2">
              <div class="quick-category-card">
                <div class="quick-category-icon">👗</div>
                <h3>Fashion</h3>
              </div>
            </div>
            <div class="col-6 col-md-2">
              <div class="quick-category-card">
                <div class="quick-category-icon">🏠</div>
                <h3>Home</h3>
              </div>
            </div>
            <div class="col-6 col-md-2">
              <div class="quick-category-card">
                <div class="quick-category-icon">💄</div>
                <h3>Beauty</h3>
              </div>
            </div>
            <div class="col-6 col-md-2">
              <div class="quick-category-card">
                <div class="quick-category-icon">⚽</div>
                <h3>Sports</h3>
              </div>
            </div>
            <div class="col-6 col-md-2">
              <div class="quick-category-card">
                <div class="quick-category-icon">🎮</div>
                <h3>Gaming</h3>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php $flashDeals = $sections->get('flash_deals'); ?>
  <?php if($flashDeals && $flashDeals->is_active && $flashDeals->products->count() > 0): ?>
    <!-- Flash Deals -->
    <section class="flash-deals">
      <div class="container">
        <div class="section-header">
          <div class="section-title-group">
            <h2 class="section-title"><?php echo e($flashDeals->title); ?></h2>
            <p class="section-subtitle"><?php echo e($flashDeals->subtitle); ?></p>
          </div>
          <div class="flash-deals-timer-container">
            <div class="deal-timer" id="dealTimer"
              data-end-time="<?php echo e(optional($flashSale)->end_time ? $flashSale->end_time->toIso8601String() : ''); ?>">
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
            <a href="<?php echo e(route('products.index')); ?>" class="view-all-link">View All →</a>
          </div>
        </div>

        <?php $__env->startPush('styles'); ?>
          <style>
            .flash-deals-timer-container {
              display: flex;
              align-items: center;
              gap: 2rem;
            }

            /* Mobile adjustments for Flash Deals */
            @media (max-width: 768px) {
              .flash-deals .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
              }

              .flash-deals-timer-container {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
              }

              .flash-deals .deal-timer .timer-box {
                min-width: 50px;
                /* Smaller boxes */
                padding: 5px;
              }

              .flash-deals .deal-timer .timer-value {
                font-size: 1.2rem;
                /* Smaller number */
              }

              .flash-deals .deal-timer .timer-label {
                font-size: 0.7rem;
                /* Smaller label */
              }

              .flash-deals .deal-timer .timer-separator {
                font-size: 1.2rem;
                margin: 0 2px;
              }

              /* Hero Section Mobile Adjustments */
              .hero-section,
              .hero-slider,
              .hero-slide {
                height: 480px !important;
                /* Balanced height */
                min-height: auto !important;
              }

              .hero-split-container {
                grid-template-columns: 1fr !important;
                height: 100%;
                display: flex !important;
                flex-direction: column !important;
                justify-content: flex-end !important;
                padding-bottom: 40px !important;
              }

              .hero-content-side {
                width: 100%;
                padding: 0 15px;
                text-align: center;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                z-index: 10;
              }

              .hero-title {
                font-size: 32px !important;
                line-height: 1.1;
                margin-bottom: 12px;
                font-weight: 800 !important;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
                color: #fff;
              }

              .hero-description {
                font-size: 15px !important;
                margin-bottom: 24px;
                color: rgba(255, 255, 255, 0.95);
                text-shadow: 0 1px 5px rgba(0, 0, 0, 0.3);
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                max-width: 90%;
              }

              .hero-product-side {
                position: absolute !important;
                top: 50% !important;
                left: 50% !important;
                transform: translate(-50%, -60%) !important;
                width: 100% !important;
                height: 220px !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                z-index: 1;
              }

              .hero-product-1 {
                width: 200px !important;
                height: 200px !important;
                position: relative !important;
                top: auto !important;
                left: auto !important;
                transform: none !important;
                box-shadow: none !important;
              }

              .hero-product-1 img {
                filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
              }

              .hero-product-2,
              .hero-product-3 {
                display: none !important;
              }

              .hero-cta {
                justify-content: center;
                flex-direction: row !important;
                gap: 12px;
                width: 100%;
              }

              .hero-cta .btn {
                padding: 10px 20px !important;
                font-size: 14px !important;
                font-weight: 700 !important;
                border-radius: 12px !important;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
              }

              .btn-primary-hero {
                background: #fff !important;
                color: #112d4e !important;
              }

              .hero-cta .btn svg {
                width: 16px;
                height: 16px;
                margin-left: 4px;
              }

              .hero-slide {
                background-size: cover !important;
                background-position: center !important;
              }

              /* Dark Gradient Overlay for Mobile Readability */
              .hero-slide::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 70%;
                background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 100%);
                z-index: 2;
              }
            }
          </style>
        <?php $__env->stopPush(); ?>
        <div class="products-grid">
          <?php $__currentLoopData = $flashDeals->products->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $img = $p->mainImage ?? 'https://via.placeholder.com/400x400?text=No+Image';
              $href = route('product.show', $p->slug ?? $p->id);
            ?>
            <div class="product-card">
              <?php if($p->discount_percentage > 0): ?>
                <div class="product-badge">-<?php echo e($p->discount_percentage); ?>%</div>
              <?php endif; ?>
              <div class="product-image">
                <a href="<?php echo e($href); ?>">
                  <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" onerror="this.style.display='none'" />
                </a>
                <div class="product-overlay">
                  <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>">
                    <i class="bi bi-eye me-1"></i> Quick View
                  </button>
                </div>
              </div>
              <div class="product-info">
                <div class="product-vendor"><?php echo e($p->seller->shop_name ?? 'Official Store'); ?></div>
                <a href="<?php echo e($href); ?>" class="text-decoration-none text-dark">
                  <h3 class="product-title"><?php echo e($p->name); ?></h3>
                </a>
                <div class="product-rating">
                  <span class="stars">★★★★★</span>
                  <span class="rating-count">(<?php echo e(rand(100, 5000)); ?>)</span>
                </div>
                <div class="product-price">
                  <span class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span>
                  <?php if($p->price > $p->final_price): ?>
                    <span class="price-original"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->price, 2)); ?></span>
                  <?php endif; ?>
                </div>
                <div class="product-stock">
                  <div class="stock-bar">
                    <div class="stock-fill" style="width: <?php echo e(rand(30, 90)); ?>%"></div>
                  </div>
                  <span class="stock-text">Only <?php echo e(rand(5, 20)); ?> left!</span>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
  <?php $topDeals = $sections->get('top_deals'); ?>
  <?php if($topDeals && $topDeals->is_active && $topDeals->products->count() > 0): ?>
    <!-- Top Deals -->
    <section class="top-deals">
      <div class="container">
        <div class="section-header">
          <div class="section-title-group">
            <h2 class="section-title"><?php echo e($topDeals->title); ?></h2>
            <p class="section-subtitle"><?php echo e($topDeals->subtitle); ?></p>
          </div>
          <a href="<?php echo e(route('products.index')); ?>" class="view-all-link">View All →</a>
        </div>
        <div class="products-grid">
          <?php $__currentLoopData = $topDeals->products->take(12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $img = $p->mainImage ?? 'https://via.placeholder.com/600x600?text=No+Image';
              $href = route('product.show', $p->slug ?? $p->id);
            ?>
            <div class="product-card-large">
              <div class="product-image">
                <a href="<?php echo e($href); ?>">
                  <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" onerror="this.style.display='none'" />
                </a>
                <div class="product-overlay">
                  <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>">
                    <i class="bi bi-eye me-1"></i> Quick View
                  </button>
                </div>
                <button class="wishlist-btn" onclick="addToWishlist(<?php echo e($p->id); ?>, this)">♡</button>
              </div>
              <div class="product-info">
                <div class="product-vendor"><?php echo e($p->seller->shop_name ?? 'Premium Store'); ?></div>
                <a href="<?php echo e($href); ?>" class="text-decoration-none text-dark">
                  <h3 class="product-title"><?php echo e($p->name); ?></h3>
                </a>
                <div class="product-rating">
                  <span class="stars">★★★★★</span>
                  <span class="rating-count">(<?php echo e(rand(500, 5000)); ?>)</span>
                </div>
                <div class="product-price">
                  <span class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span>
                  <?php if($p->price > $p->final_price): ?>
                    <span class="price-original"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->price, 2)); ?></span>
                  <?php endif; ?>
                </div>
                <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                  data-product-id="<?php echo e($p->id); ?>">
                  <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php $trending = $sections->get('trending_now'); ?>
  <?php if($trending && $trending->is_active && $trending->products->count() > 0): ?>
    <!-- Trending Now -->
    <section class="trending-products">
      <div class="container">
        <div class="section-header">
          <div class="section-title-group">
            <h2 class="section-title"><?php echo e($trending->title); ?></h2>
            <p class="section-subtitle"><?php echo e($trending->subtitle); ?></p>
          </div>
          <a href="<?php echo e(route('products.index')); ?>" class="view-all-link">View All →</a>
        </div>
        <div class="products-grid">
          <?php $__currentLoopData = $trending->products->take(12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $img = $p->mainImage ?? 'https://via.placeholder.com/600x600?text=No+Image';
              $href = route('product.show', $p->slug ?? $p->id);
            ?>
            <div class="product-card-large">
              <div class="product-image">
                <a href="<?php echo e($href); ?>">
                  <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" onerror="this.style.display='none'" />
                </a>
                <div class="product-overlay">
                  <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>">
                    <i class="bi bi-eye me-1"></i> Quick View
                  </button>
                </div>
                <button class="wishlist-btn" onclick="addToWishlist(<?php echo e($p->id); ?>, this)">♡</button>
              </div>
              <div class="product-info">
                <div class="product-vendor"><?php echo e($p->seller->shop_name ?? 'Verified Seller'); ?></div>
                <a href="<?php echo e($href); ?>" class="text-decoration-none text-dark">
                  <h3 class="product-title"><?php echo e($p->name); ?></h3>
                </a>
                <div class="product-rating"><span class="stars">★★★★★</span></div>
                <div class="product-price"><span
                    class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span></div>
                <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                  data-product-id="<?php echo e($p->id); ?>">
                  <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php $justForYou = $sections->get('just_for_you'); ?>
  <?php if($justForYou && $justForYou->is_active && $justForYou->products->count() > 0): ?>
    <!-- Just For You -->
    <section class="just-for-you">
      <div class="container">
        <div class="section-header">
          <div class="section-title-group">
            <h2 class="section-title"><?php echo e($justForYou->title); ?></h2>
            <p class="section-subtitle"><?php echo e($justForYou->subtitle); ?></p>
          </div>
          <a href="<?php echo e(route('products.index')); ?>" class="view-all-link">View All →</a>
        </div>
        <div class="products-grid">
          <?php $__currentLoopData = $justForYou->products->take(12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $img = $p->mainImage ?? 'https://via.placeholder.com/600x600?text=No+Image';
              $href = route('product.show', $p->slug ?? $p->id);
            ?>
            <div class="product-card-large">
              <div class="product-image">
                <a href="<?php echo e($href); ?>">
                  <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" onerror="this.style.display='none'" />
                </a>
                <div class="product-overlay">
                  <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>">
                    <i class="bi bi-eye me-1"></i> Quick View
                  </button>
                </div>
                <button class="wishlist-btn">♡</button>
              </div>
              <div class="product-info">
                <div class="product-vendor"><?php echo e($p->seller->shop_name ?? 'Official Store'); ?></div>
                <a href="<?php echo e($href); ?>" class="text-decoration-none text-dark">
                  <h3 class="product-title"><?php echo e($p->name); ?></h3>
                </a>
                <div class="product-rating"><span class="stars">★★★★★</span></div>
                <div class="product-price"><span
                    class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span></div>
                <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                  data-product-id="<?php echo e($p->id); ?>">
                  <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if($leftBanners->count() > 0 || $rightBanners->count() > 0 || $centerSlides->count() > 0): ?>
    <!-- Banner Promotions -->
    <section class="banner-promotions premium-section">
      <div class="container">
        <div class="banner-grid">
          <?php if($leftBanners->count() > 0): ?>
            <div class="banner-slider-wrapper card-lg" id="leftBannerSlider">
              <?php $__currentLoopData = $leftBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $link = $banner->link_url ?? '#';
                  if ($link !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $link)) {
                    $link = 'https://' . $link;
                  }
                ?>
                <a href="<?php echo e($link); ?>"
                  class="card <?php echo e($index === 0 ? 'active' : ''); ?> bg-primary text-decoration-none banner-slide"
                  data-mobile-bg="<?php echo e($banner->mobile_image ? (strpos($banner->mobile_image, 'http') === 0 ? $banner->mobile_image : asset('uploads/hero/' . $banner->mobile_image)) : ''); ?>"
                  style="<?php echo e(($banner && $banner->image) ? 'background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(' . ((strpos($banner->image, 'http') === 0) ? $banner->image : asset('uploads/hero/' . $banner->image)) . ') center/cover no-repeat;' : ''); ?>">
                  <?php if($banner->subtitle): ?>
                    <div class="trust-indicator"><?php echo e($banner->subtitle); ?></div>
                  <?php endif; ?>
                  <div class="content-top">
                    <?php if($banner->badge_1_text): ?>
                      <span class="tag"><?php echo e($banner->badge_1_text); ?></span>
                    <?php endif; ?>
                    <h2 class="title"><?php echo e($banner->title); ?></h2>
                    <?php if($banner->description): ?>
                      <p class="desc"><?php echo e($banner->description); ?></p>
                    <?php endif; ?>
                  </div>
                  <div class="cta-btn">Shop Now <div class="arrow-circle">→</div>
                  </div>
                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php if($leftBanners->count() > 1): ?>
                <div class="banner-dots"></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if($rightBanners->count() > 0): ?>
            <div class="banner-slider-wrapper card-md" id="rightBannerSlider">
              <?php $__currentLoopData = $rightBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $link = $banner->link_url ?? '#';
                  if ($link !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $link)) {
                    $link = 'https://' . $link;
                  }
                ?>
                <a href="<?php echo e($link); ?>" class="card <?php echo e($index === 0 ? 'active' : ''); ?> bg-dark text-decoration-none banner-slide"
                  data-mobile-bg="<?php echo e($banner->mobile_image ? (strpos($banner->mobile_image, 'http') === 0 ? $banner->mobile_image : asset('uploads/hero/' . $banner->mobile_image)) : ''); ?>"
                  style="<?php echo e(($banner && $banner->image) ? 'background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(' . ((strpos($banner->image, 'http') === 0) ? $banner->image : asset('uploads/hero/' . $banner->image)) . ') center/cover no-repeat;' : ''); ?>">
                  <?php if($banner->subtitle): ?>
                    <div class="trust-indicator"><?php echo e($banner->subtitle); ?></div>
                  <?php endif; ?>
                  <div class="content-top">
                    <?php if($banner->badge_1_text): ?>
                      <span class="tag"><?php echo e($banner->badge_1_text); ?></span>
                    <?php endif; ?>
                    <h2 class="title"><?php echo e($banner->title); ?></h2>
                  </div>
                  <div class="cta-btn">Shop Now <div class="arrow-circle">→</div>
                  </div>
                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php if($rightBanners->count() > 1): ?>
                <div class="banner-dots"></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if($centerSlides->count() > 0): ?>
            <div class="banner-slider-wrapper card-md" id="centerBannerSlider">
              <?php $__currentLoopData = $centerSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $link = $banner->link_url ?? '#';
                  if ($link !== '#' && !preg_match("~^(?:f|ht)tps?://~i", $link)) {
                    $link = 'https://' . $link;
                  }
                ?>
                <a href="<?php echo e($link); ?>"
                  class="card <?php echo e($index === 0 ? 'active' : ''); ?> bg-primary text-decoration-none banner-slide"
                  data-mobile-bg="<?php echo e($banner->mobile_image ? (strpos($banner->mobile_image, 'http') === 0 ? $banner->mobile_image : asset('uploads/hero/' . $banner->mobile_image)) : ''); ?>"
                  style="<?php echo e(($banner && $banner->image) ? 'background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(' . ((strpos($banner->image, 'http') === 0) ? $banner->image : asset('uploads/hero/' . $banner->image)) . ') center/cover no-repeat;' : ''); ?>">
                  <?php if($banner->subtitle): ?>
                    <div class="trust-indicator"><?php echo e($banner->subtitle); ?></div>
                  <?php endif; ?>
                  <div class="content-top">
                    <?php if($banner->badge_1_text): ?>
                      <span class="tag"><?php echo e($banner->badge_1_text); ?></span>
                    <?php endif; ?>
                    <h2 class="title"><?php echo e($banner->title); ?></h2>
                  </div>
                  <div class="cta-btn">Shop Now <div class="arrow-circle">→</div>
                  </div>
                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php if($centerSlides->count() > 1): ?>
                <div class="banner-dots"></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php $__env->startPush('styles'); ?>
      <style>
        .banner-slider-wrapper {
          position: relative;
          width: 100%;
          height: 100%;
        }

        .banner-slide {
          position: absolute;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          opacity: 0;
          visibility: hidden;
          transition: opacity 0.6s ease, visibility 0.6s ease;
          display: flex !important;
        }

        .banner-slide.active {
          opacity: 1;
          visibility: visible;
          position: relative;
        }

        /* Fix for grid layout since absolute children won't give height */
        .banner-slider-wrapper.card-lg {
          height: 500px;
        }

        .banner-slider-wrapper.card-md {
          height: 240px;
        }

        .banner-dots {
          position: absolute;
          bottom: 15px;
          right: 30px;
          display: flex;
          gap: 8px;
          z-index: 5;
        }

        .banner-dot {
          width: 8px;
          height: 8px;
          border-radius: 50%;
          background: rgba(255, 255, 255, 0.3);
          cursor: pointer;
          transition: 0.3s;
        }

        .banner-dot.active {
          background: #fff;
          transform: scale(1.2);
        }

        @media (max-width: 1024px) {

          .banner-slider-wrapper.card-lg,
          .banner-slider-wrapper.card-md {
            height: 350px;
          }
        }

        @media (max-width: 768px) {
          .banner-slide[data-mobile-bg] {
            background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('attr(data-mobile-bg)') !important;
          }
        }
      </style>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('scripts'); ?>
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          function initBannerSlider(containerId) {
            const container = document.getElementById(containerId);
            if (!container) return;

            const slides = container.querySelectorAll('.banner-slide');
            if (slides.length <= 1) return;

            const dotsContainer = container.querySelector('.banner-dots');
            let currentSlide = 0;

            // Create dots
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
    <?php $__env->stopPush(); ?>
  <?php endif; ?>

  <?php $alsoLike = $sections->get('also_like'); ?>
  <?php if($alsoLike && $alsoLike->is_active && $alsoLike->products->count() > 0): ?>
    <!-- Product Carousel -->
    <section class="product-carousel-section">
      <div class="container">
        <div class="section-header">
          <div class="section-title-group">
            <h2 class="section-title"><?php echo e($alsoLike->title); ?></h2>
            <p class="section-subtitle"><?php echo e($alsoLike->subtitle); ?></p>
          </div>
        </div>

        <div class="carousel-container" id="productCarousel">
          <div class="carousel-track" id="carouselTrack">
            <?php $__currentLoopData = $alsoLike->products->take(16)->chunk(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="carousel-slide">
                <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
                    $img = $p->mainImage ?? 'https://via.placeholder.com/600x600?text=No+Image';
                    $href = route('product.show', $p->slug ?? $p->id);
                  ?>
                  <div class="product-card-large">
                    <div class="product-image">
                      <a href="<?php echo e($href); ?>">
                        <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" onerror="this.style.display='none'">
                      </a>
                      <div class="product-overlay">
                        <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>">
                          <i class="bi bi-eye me-1"></i> Quick View
                        </button>
                      </div>
                      <button class="wishlist-btn" onclick="addToWishlist(<?php echo e($p->id); ?>, this)">♡</button>
                    </div>
                    <div class="product-info">
                      <div class="product-vendor"><?php echo e($p->seller->shop_name ?? 'Official Store'); ?></div>
                      <a href="<?php echo e($href); ?>" class="text-decoration-none text-dark">
                        <h3 class="product-title text-truncate"><?php echo e($p->name); ?></h3>
                      </a>
                      <div class="product-rating"><span class="stars">★★★★★</span></div>
                      <div class="product-price"><span
                          class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span>
                      </div>
                      <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                        data-product-id="<?php echo e($p->id); ?>">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                      </button>
                    </div>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>

        <div class="carousel-controls">
          <button class="carousel-arrow carousel-prev" id="carouselPrev">←</button>
          <div class="carousel-dots" id="carouselDots"></div>
          <button class="carousel-arrow carousel-next" id="carouselNext">→</button>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if(!empty($onlyForYouProducts) && $onlyForYouProducts->isNotEmpty()): ?>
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
          <?php $__currentLoopData = $onlyForYouProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $img = $p->mainImage ?? 'https://via.placeholder.com/600x600?text=No+Image';
              $href = route('product.show', $p->slug ?? $p->id);
              // Hide products after the first 16 (4x4)
              $hiddenClass = $index >= 16 ? 'd-none additional-products' : ''; 
            ?>
            <div class="col-6 col-md-3 <?php echo e($hiddenClass); ?>">
              <div class="product-card-large h-100">
                <div class="product-image">
                  <a href="<?php echo e($href); ?>">
                    <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" onerror="this.style.display='none'">
                  </a>
                  <div class="product-overlay">
                    <button class="overlay-btn" data-product-id="<?php echo e($p->id); ?>">
                      <i class="bi bi-eye me-1"></i> Quick View
                    </button>
                  </div>
                  <button class="wishlist-btn"onclick="addToWishlist(<?php echo e($p->id); ?>, this)">♡</button>
                          </div>
                          <div class="product-info">
                            <div class="product-vendor"><?php echo e($p->seller->shop_name ?? 'Official Store'); ?></div>
                            <a href="<?php echo e($href); ?>" class="text-decoration-none text-dark">
                              <h3 class="product-title text-truncate"><?php echo e($p->name); ?></h3>
                            </a>
                            <div class="product-rating"><span class="stars">★★★★★</span></div>
                            <div class="product-price"><span
                                class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 2)); ?></span>
                            </div>
                            <button class="add-to-cart-btn btn btn-primary w-100 text-center text-decoration-none border-0"
                              data-product-id="<?php echo e($p->id); ?>">
                              <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                          </div>
                        </div>
                      </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($onlyForYouProducts->count() > 16): ?>
                  <div class="text-center mt-4">
                    <button id="showMoreOnlyForYou" class="btn btn-outline-primary px-4 py-2"
                      style="border-radius: 20px; transition: all 0.3s;">
                      Show More <i class="bi bi-chevron-down ms-1"></i>
                    </button>
                  </div>
                <?php endif; ?>
              </div>
            </section>

            <?php $__env->startPush('scripts'); ?>
              <script>
                document.addEventListener('DOMContentLoaded', function () {
                  const showMoreBtn = document.getElementById('showMoreOnlyForYou');
                  if (showMoreBtn) {
                    showMoreBtn.addEventListener('click', function () {
                      const hiddenProducts = document.querySelectorAll('.additional-products');
                      let count = 0;
                      hiddenProducts.forEach(el => {
                        if (count < 16) { // Show next 16 products
                          el.classList.remove('d-none');
                          el.classList.remove('additional-products'); // Mark as shown
                          // Optional: Add simple fade-in animation
                          el.style.opacity = '0';
                          el.style.transform = 'translateY(20px)';
                          el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';

                          // Trigger reflow
                          void el.offsetWidth;

                          el.style.opacity = '1';
                          el.style.transform = 'translateY(0)';

                          count++;
                        }
                      });

                      // Check if any remain hidden
                      if (document.querySelectorAll('.additional-products').length === 0) {
                        this.style.display = 'none';
                      }
                    });
                  }
                });
              </script>
            <?php $__env->stopPush(); ?>
  <?php endif; ?>

        <?php $__env->startPush('scripts'); ?>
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
                document.getElementById('hours').innerText = "00";
                document.getElementById('minutes').innerText = "00";
                document.getElementById('seconds').innerText = "00";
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
            updateCountdown(); // Run immediately
          </script>
        <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/home.blade.php ENDPATH**/ ?>