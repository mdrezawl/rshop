<?php $__env->startSection('title', $product->name . ' — ' . config('app.name')); ?>

<?php $__env->startPush('styles'); ?>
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
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container py-4">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
        <?php if($category): ?>
          <li class="breadcrumb-item"><a href="<?php echo e(route('category.show', $category->id)); ?>"><?php echo e($category->name); ?></a></li>
        <?php endif; ?>
        <li class="breadcrumb-item active" aria-current="page"><?php echo e($product->name); ?></li>
      </ol>
    </nav>

    <div class="row g-4 g-lg-5">
      <!-- LEFT: Gallery -->
      <div class="col-lg-6">
        <div class="product-gallery">
          <div class="main-image-container">
            <img id="mainImg" src="<?php echo e($mainImage); ?>" alt="<?php echo e($product->name); ?>">
          </div>
          
          <?php if(isset($images) && count($images) > 0): ?>
            <div class="thumbs-container">
              <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $im): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  // Handle both remote urls and local uploads
                  $imgSrc = (strpos($im, 'http') === 0) ? $im : asset('uploads/' . $im);
                ?>
                <img class="gallery-thumb" src="<?php echo e($imgSrc); ?>" 
                     alt="" 
                     onclick="document.getElementById('mainImg').src=this.src"
                     onerror="this.style.display='none'">
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- RIGHT: Details -->
      <div class="col-lg-6">
        <div class="product-details">
          <?php if($vendor_name): ?>
            <a href="<?php echo e($product->seller_id ? route('vendor.shop', $product->seller_id) : '#'); ?>" class="text-decoration-none">
              <span class="vendor-badge"><i class="bi bi-shop me-1"></i> <?php echo e($vendor_name); ?></span>
            </a>
          <?php endif; ?>
          
          <h1 class="product-title"><?php echo e($product->name); ?></h1>

          <div class="rating-wrapper">
            <?php if($ratingAvg): ?>
              <div class="text-warning">
                <?php for($i = 1; $i <= 5; $i++): ?>
                  <i class="fas fa-star<?php echo e($i <= round($ratingAvg) ? '' : '-half-alt'); ?> <?php echo e($i > ceil($ratingAvg) ? 'text-muted' : ''); ?>"></i>
                <?php endfor; ?>
              </div>
              <span class="text-muted fw-medium"><?php echo e($ratingAvg); ?> (<?php echo e($ratingCount); ?> Reviews)</span>
            <?php else: ?>
              <span class="text-muted"><i class="far fa-star me-1"></i> No reviews yet</span>
            <?php endif; ?>
            <span class="text-muted border-start ps-2 ms-2">SKU: <?php echo e($sku ?: 'N/A'); ?></span>
            <div class="ms-auto">
                <button class="btn btn-link p-0 text-muted me-3" onclick="addToWishlist(<?php echo e($product->id); ?>, this)">
                    <i class="bi bi-heart me-1"></i> Wishlist
                </button>
                <button class="btn btn-link p-0 text-muted" onclick="addToCompare(<?php echo e($product->id); ?>)">
                     <i class="bi bi-arrow-left-right me-1"></i> Compare
                </button>
            </div>
          </div>

          <div class="product-price-box">
             <span class="current-price"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($finalPrice, 2)); ?></span>
             <?php if($discountPct > 0): ?>
               <span class="old-price"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($oldPrice, 2)); ?></span>
               <span class="discount-pill">-<?php echo e($discountPct); ?>% OFF</span>
             <?php endif; ?>
          </div>
          
          <p class="text-muted mb-4">
             <?php echo \Illuminate\Support\Str::limit(strip_tags($product->description), 200); ?>

          </p>

          <!-- Add to Cart Form -->
          <div id="cartForm" class="mb-4">
            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
            <input type="hidden" name="variant_id" id="selectedVariantId" value="">

            <?php if($product->product_type == 'variable' && count($variants) > 0): ?>
              <div class="mb-4">
                <label class="variant-label">Choose an Option:</label>
                <div class="d-flex flex-wrap" id="variantSwatches">
                  <?php $__currentLoopData = $variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="variant-swatch <?php echo e($v->color ? 'p-1' : ''); ?>"
                         title="<?php echo e($v->name); ?>"
                         onclick="selectVariant(this, '<?php echo e($v->id); ?>', '<?php echo e(number_format($v->final_price, 2)); ?>', '<?php echo e($v->sku ?: $sku); ?>', '<?php echo e($v->image); ?>')">
                         
                      <?php if($v->color): ?>
                        <div class="swatch-color" style="background-color: <?php echo e($v->color); ?>"></div>
                      <?php elseif($v->image): ?>
                         <?php $vImg = (strpos($v->image, 'http') === 0) ? $v->image : asset('uploads/' . $v->image); ?>
                         <img src="<?php echo e($vImg); ?>" style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px;">
                      <?php elseif(!empty($v->attributes)): ?>
                         <span style="font-size: 0.8rem;"><?php echo e(implode('/', array_values($v->attributes))); ?></span>
                      <?php else: ?>
                        <?php echo e($v->size ?: $v->name); ?>

                      <?php endif; ?>
                    </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div id="selectedVariantName" class="small text-muted mt-1 fw-medium"></div>
              </div>
            <?php endif; ?>

            <div class="action-group">
               <div class="d-flex align-items-center">
                 <button class="btn btn-light border px-2" onclick="if(this.nextElementSibling.value > 1) this.nextElementSibling.value--">-</button>
                 <input type="number" id="quantityInput" class="form-control border-0 text-center mx-1" value="1" min="1" style="width: 50px;">
                 <button class="btn btn-light border px-2" onclick="this.previousElementSibling.value++">+</button>
               </div>
               
               <button type="button" class="btn btn-action add-to-cart-btn" onclick="handleAddToCart(<?php echo e($product->id); ?>, event)">
                 <i class="bi bi-bag-plus"></i> Add to Cart
               </button>
               
               <button type="button" class="btn btn-action btn-buy-now" onclick="buyNow(<?php echo e($product->id); ?>, event)">
                 Buy Now
               </button>
            </div>
          </div>

          <!-- Chat Button -->
          <?php if($product->seller_id): ?>
            <button class="btn btn-chat" data-bs-toggle="modal"
                    data-bs-target="<?php echo e(Auth::check() ? '#chatModal' : '#loginModal'); ?>">
               <i class="bi bi-chat-dots-fill me-2"></i> Chat with Seller about this Product
            </button>
          <?php endif; ?>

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
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>" target="_blank" class="btn btn-sm btn-light rounded-circle"><i class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(url()->current())); ?>&text=<?php echo e(urlencode($product->name)); ?>" target="_blank" class="btn btn-sm btn-light rounded-circle"><i class="fab fa-twitter"></i></a>
            <a href="https://wa.me/?text=<?php echo e(urlencode($product->name . ' ' . url()->current())); ?>" target="_blank" class="btn btn-sm btn-light rounded-circle"><i class="fab fa-whatsapp"></i></a>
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
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button">Reviews (<?php echo e($ratingCount); ?>)</button>
            </li>
          </ul>
          <div class="tab-content pt-4" id="myTabContent">
            <!-- Description -->
            <div class="tab-pane fade show active" id="desc" role="tabpanel">
               <div class="row">
                 <div class="col-lg-10">
                   <div class="prose">
                      <?php echo $product->description ?: '<p class="text-muted">No detailed description available.</p>'; ?>

                   </div>
                   <?php if(isset($highlights) && count($highlights) > 0): ?>
                     <div class="mt-4">
                       <h6 class="fw-bold mb-3">Highlights</h6>
                       <ul class="list-unstyled">
                         <?php $__currentLoopData = $highlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $li): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> <?php echo e($li); ?></li>
                         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       </ul>
                     </div>
                   <?php endif; ?>
                 </div>
               </div>
            </div>
            
            <!-- Specifications -->
            <div class="tab-pane fade" id="spec" role="tabpanel">
               <?php if(isset($attributes) && count($attributes) > 0): ?>
                 <div class="table-responsive" style="max-width: 800px;">
                    <table class="table table-bordered">
                       <tbody>
                          <?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                               <th class="bg-light" style="width: 30%;"><?php echo e($attr->attr_name); ?></th>
                               <td><?php echo e($attr->attr_value); ?></td>
                            </tr>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       </tbody>
                    </table>
                 </div>
               <?php else: ?>
                 <p class="text-muted">No specifications found.</p>
               <?php endif; ?>
            </div>
            
            <!-- Reviews -->
            <div class="tab-pane fade" id="review" role="tabpanel">
               <div class="row">
                  <div class="col-lg-4 mb-4">
                     <div class="card bg-light border-0 p-4 text-center h-100">
                        <div class="display-4 fw-bold text-dark"><?php echo e($ratingAvg ?: '0.0'); ?></div>
                        <div class="text-warning mb-2">
                           <?php for($i = 1; $i <= 5; $i++): ?>
                              <i class="fas fa-star<?php echo e($i <= round($ratingAvg ?: 0) ? '' : '-half-alt'); ?> <?php echo e($i > ceil($ratingAvg ?: 0) ? 'text-muted' : ''); ?>"></i>
                           <?php endfor; ?>
                        </div>
                        <p class="text-muted small mb-0">Based on <?php echo e($ratingCount); ?> reviews</p>
                        
                        <?php if(auth()->guard()->check()): ?>
                           <?php if($canReview): ?>
                               <button class="btn btn-primary w-100 mt-4" type="button" data-bs-toggle="collapse" data-bs-target="#writeReview">
                                  Write a Review
                               </button>
                           <?php else: ?>
                               <button class="btn btn-secondary w-100 mt-4" disabled>Purchase to Review</button>
                               <small class="d-block mt-2 text-muted">You must buy this product to leave a review.</small>
                           <?php endif; ?>
                        <?php else: ?>
                           <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary w-100 mt-4">Login to Review</a>
                        <?php endif; ?>
                     </div>
                  </div>
                  
                  <div class="col-lg-8">
                     <!-- Review Form -->
                     <?php if(auth()->check() && $canReview): ?>
                     <div class="collapse mb-4" id="writeReview">
                        <div class="card p-4 border shadow-sm">
                           <h6 class="mb-3">Submit your review</h6>
                           <form method="POST" action="<?php echo e(route('product.review.store', $product->id)); ?>">
                              <?php echo csrf_field(); ?>
                              <div class="mb-3">
                                 <label class="form-label small fw-bold">Rating</label>
                                 <div class="rating-select">
                                    <?php for($i = 5; $i >= 1; $i--): ?>
                                      <input type="radio" class="btn-check" name="rating" value="<?php echo e($i); ?>" id="rating<?php echo e($i); ?>" required>
                                      <label class="btn btn-outline-warning btn-sm me-1" for="rating<?php echo e($i); ?>"><?php echo e($i); ?> <i class="fas fa-star"></i></label>
                                    <?php endfor; ?>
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
                     <?php endif; ?>
                  
                     <!-- Review List -->
                     <?php if(isset($reviews) && count($reviews) > 0): ?>
                        <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="review-card mb-3 pb-3 border-bottom">
                              <div class="d-flex justify-content-between mb-2">
                                 <div class="d-flex align-items-center">
                                    <div class="review-avatar me-3 bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                       <?php echo e(substr($review->user->name ?? 'A', 0, 1)); ?>

                                    </div>
                                    <div>
                                       <h6 class="mb-0 fw-bold"><?php echo e($review->user->name ?? 'Anonymous'); ?> <small class="text-success ms-1"><i class="bi bi-check-circle-fill"></i> Verified Purchase</small></h6>
                                       <div class="text-warning small">
                                          <?php for($i = 1; $i <= 5; $i++): ?>
                                             <i class="fas fa-star<?php echo e($i <= $review->rating ? '' : '-o'); ?> text-warning"></i>
                                          <?php endfor; ?>
                                       </div>
                                    </div>
                                 </div>
                                 <small class="text-muted"><?php echo e($review->created_at->diffForHumans()); ?></small>
                              </div>
                              <h6 class="fw-bold mt-2"><?php echo e($review->title); ?></h6>
                              <p class="text-muted mb-2"><?php echo nl2br(e($review->body)); ?></p>
                              
                              <div class="d-flex align-items-center gap-3">
                                  <span class="small text-muted">Was this review helpful?</span>
                                  <button class="btn btn-sm btn-light border rounded-pill px-3 vote-btn" 
                                          onclick="voteReview(<?php echo e($review->id); ?>, 'helpful', this)">
                                      <i class="bi bi-hand-thumbs-up<?php echo e($review->userVote && $review->userVote->type == 'helpful' ? '-fill text-primary' : ''); ?>"></i> 
                                      <span class="count"><?php echo e($review->helpful_count); ?></span>
                                  </button>
                                  <button class="btn btn-sm btn-light border rounded-pill px-3 vote-btn" 
                                          onclick="voteReview(<?php echo e($review->id); ?>, 'not_helpful', this)">
                                      <i class="bi bi-hand-thumbs-down<?php echo e($review->userVote && $review->userVote->type == 'not_helpful' ? '-fill text-danger' : ''); ?>"></i> 
                                      <span class="count"><?php echo e($review->not_helpful_count); ?></span>
                                  </button>
                              </div>
                           </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                        <div class="text-center py-5 text-muted">
                           <i class="bi bi-chat-square-quote fs-1 mb-2"></i>
                           <p>No reviews yet. Be the first to share your thoughts!</p>
                        </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Related Products -->
    <?php if(isset($relatedProducts) && count($relatedProducts) > 0): ?>
      <div class="mt-5">
         <h4 class="fw-bold mb-4">Related Products</h4>
         <div class="row row-cols-2 row-cols-md-4 g-4">
            <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="col">
                 <div class="card h-100 border-0 shadow-sm" style="transition: transform 0.2s;">
                    <?php 
                      $rpImg = $rp->mainImage; 
                      $rpImg = (strpos($rpImg, 'http') === 0) ? $rpImg : asset('uploads/' . $rpImg);
                    ?>
                    <a href="<?php echo e(route('product.show', $rp->slug ?? $rp->id)); ?>" class="text-decoration-none">
                       <img src="<?php echo e($rpImg); ?>" class="card-img-top" alt="<?php echo e($rp->name); ?>" style="height: 200px; object-fit: contain; padding: 1rem;">
                    </a>
                    <div class="card-body">
                       <a href="<?php echo e(route('product.show', $rp->slug ?? $rp->id)); ?>" class="text-decoration-none text-dark">
                          <h6 class="card-title text-truncate"><?php echo e($rp->name); ?></h6>
                       </a>
                       <div class="fw-bold text-primary"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($rp->final_price, 2)); ?></div>
                    </div>
                 </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
      </div>
    <?php endif; ?>

  </div>

  <?php if(Auth::check() && $product->seller_id): ?>
    <!-- Chat Modal -->
    <div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title fw-bold" id="chatModalLabel">Chat with <?php echo e($vendor_name ?? 'Seller'); ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="<?php echo e(route('user.chat.start')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-body pt-0">
              <div class="d-flex align-items-center bg-light p-3 rounded-3 mb-3">
                <img src="<?php echo e($mainImage); ?>" class="rounded me-3 bg-white border"
                  style="width: 50px; height: 50px; object-fit: contain;">
                <div class="small fw-bold"><?php echo e($product->name); ?></div>
              </div>
              <input type="hidden" name="seller_id" value="<?php echo e($product->seller_id); ?>">
              <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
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
  <?php endif; ?>
  
  <!-- Login Modal for Guest Chat -->
  <?php if(!Auth::check()): ?>
      <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-sm">
              <div class="modal-content text-center p-4">
                  <div class="mb-3">
                      <i class="bi bi-shield-lock fs-1 text-primary"></i>
                  </div>
                  <h5>Login Required</h5>
                  <p class="text-muted small">Please login to chat with the seller.</p>
                  <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 mb-2">Login</a>
                  <button type="button" class="btn btn-link text-decoration-none btn-sm" data-bs-dismiss="modal">Close</button>
              </div>
          </div>
      </div>
  <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script>
    function selectVariant(el, id, price, sku, image) {
      document.querySelectorAll('.variant-swatch').forEach(s => s.classList.remove('active'));
      el.classList.add('active');
      document.getElementById('selectedVariantId').value = id;
      document.querySelector('.current-price').innerText = `<?php echo e($currentCurrency ?? '$'); ?>${price}`;
      document.getElementById('selectedVariantName').innerText = 'Selected: ' + el.getAttribute('title');
      
      if(image && image !== 'null' && image !== '') {
          // Check if full URL or path
          const imgSrc = (image.indexOf('http') === 0) ? image : `<?php echo e(asset('uploads/')); ?>/${image}`;
          document.getElementById('mainImg').src = imgSrc;
      }
    }

    function handleAddToCart(productId, event) {
      const selectedVariantId = document.getElementById('selectedVariantId').value;
      const qty = document.getElementById('quantityInput').value;
      const isVariable = <?php echo e($product->product_type == 'variable' ? 'true' : 'false'); ?>;

      if (isVariable && !selectedVariantId) {
        showToast('Please select an option first!', 'error');
        return;
      }

      window.addToCart(productId, qty, selectedVariantId, event ? event.currentTarget : null);
    }

    function buyNow(productId, event) {
      const selectedVariantId = document.getElementById('selectedVariantId').value;
      const qty = document.getElementById('quantityInput').value;
      const isVariable = <?php echo e($product->product_type == 'variable' ? 'true' : 'false'); ?>;

      if (isVariable && !selectedVariantId) {
        showToast('Please select an option first!', 'error');
        return;
      }

      window.addToCart(productId, qty, selectedVariantId, event ? event.currentTarget : null).then(data => {
        if (data && data.success) {
          window.location.href = '<?php echo e(route('cart.index')); ?>';
        }
      });
    }
    
    function addToWishlist(pid, btnElement) {
        const btn = btnElement || event.currentTarget || event.target.closest('button');
        
        fetch('/wishlist/add/' + pid, {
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
         fetch('<?php echo e(route('compare.add', ['productId' => '__ID__'])); ?>'.replace('__ID__', pid), {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'}
        })
        .then(r => r.json())
        .then(d => {
            showToast(d.message || 'Added to Compare');
            
            // Update Compare Badge
            const badge = document.getElementById('compare-count-badge');
            if (badge && d.count !== undefined) {
                badge.textContent = d.count;
                badge.style.display = d.count > 0 ? '' : 'none';
            }
        });
    }

    function voteReview(reviewId, type, btn) {
        fetch('<?php echo e(url("review")); ?>/' + reviewId + '/vote', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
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
                
                if (data.user_vote === 'helpful') {
                   // This part is tricky without returning user_vote, check logic later
                   // But logic inside controller toggles. 
                   // Ideally we reload page or better: server returns state explicitly. 
                   // For now simple refresh or assume toggle based on click is hard.
                   // Let's just reload or use simple feedback.
                   // Actually, let's just update the counts. Colors might desync without full logic.
                }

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
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/product.blade.php ENDPATH**/ ?>