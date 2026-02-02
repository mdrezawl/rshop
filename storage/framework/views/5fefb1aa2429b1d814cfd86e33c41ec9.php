<?php $__env->startSection('title', 'Compare Products — ' . config('app.name')); ?>

<?php $__env->startPush('styles'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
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
        <?php if(isset($products) && count($products) > 0): ?>
            <div class="compare-table-wrapper">
                <div class="table-responsive">
                    <table class="compare-table">
                        <!-- Product Info Row -->
                        <tr>
                            <td class="col-feature text-center">
                                <span class="d-block pt-5">Specifications</span>
                            </td>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $img = $p->mainImage ?? $p->image;
                                    $imgSrc = (strpos($img, 'http') === 0) ? $img : asset('uploads/' . $img);
                                ?>
                                <td class="product-col pt-4">
                                    <form action="<?php echo e(route('compare.remove', $p->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="remove-btn" title="Remove Product">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                    
                                    <a href="<?php echo e(route('product.show', $p->slug ?? $p->id)); ?>" class="d-block">
                                        <img src="<?php echo e($imgSrc); ?>" class="product-img" alt="<?php echo e($p->name); ?>"
                                             onerror="this.src='https://via.placeholder.com/160?text=No+Image'">
                                    </a>
                                    
                                    <a href="<?php echo e(route('product.show', $p->slug ?? $p->id)); ?>" class="product-title">
                                        <?php echo e($p->name); ?>

                                    </a>
                                    
                                    <div class="mt-2 text-center">
                                        <div class="price-current"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 0)); ?></div>
                                        <?php if($p->discount_percentage > 0): ?>
                                            <span class="price-badge mt-1 d-inline-block">Save <?php echo e($p->discount_percentage); ?>%</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mt-3">
                                        <button class="btn btn-dark btn-sm rounded-pill w-100 fw-semibold" 
                                                onclick="addToCart(<?php echo e($p->id); ?>)">
                                            Add to Cart
                                        </button>
                                    </div>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>

                        <!-- Ratings -->
                        <tr>
                            <td class="col-feature ps-4">
                                Rating & Reviews
                            </td>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center">
                                    <div class="text-warning small mb-1">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="bi bi-star<?php echo e($i <= round($p->rating ?? 0) ? '-fill' : ''); ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <small class="text-muted">(<?php echo e($p->reviews_count ?? 0); ?> reviews)</small>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>

                        <!-- Brand -->
                        <tr>
                            <td class="col-feature ps-4">Brand</td>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center attribute-val"><?php echo e($p->brand ?? '—'); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>

                        <!-- Category -->
                        <tr>
                            <td class="col-feature ps-4">Category</td>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center attribute-val"><?php echo e($p->category ?? 'General'); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>

                        <!-- Availability -->
                        <tr>
                            <td class="col-feature ps-4">Availability</td>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center">
                                    <?php if($p->stock > 0): ?>
                                        <span class="text-success fw-bold small"><i class="bi bi-check-circle-fill me-1"></i> In Stock</span>
                                    <?php else: ?>
                                        <span class="text-danger fw-bold small"><i class="bi bi-x-circle-fill me-1"></i> Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                        
                        <!-- Description -->
                        <tr>
                            <td class="col-feature ps-4">Summary</td>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center text-muted small px-4">
                                    <?php echo e(Str::limit(strip_tags($p->description), 100)); ?>

                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="text-center mt-4">
                 <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-2"></i> Add More Products
                 </a>
            </div>

        <?php else: ?>
            <div class="text-center empty-state">
                <div class="empty-icon">
                    <i class="bi bi-layout-split"></i>
                </div>
                <h3 class="h4 fw-bold">No items to compare</h3>
                <p class="text-muted mb-4">Add items to compare list to see them side-by-side.</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary rounded-pill px-5 py-2 fw-semibold">
                    Browse Products
                </a>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function addToCart(productId) {
        // Reuse the main add to cart logic, typically available globally or add inline here
        fetch('<?php echo e(route('cart.add')); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="compare-hero">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-2">Compare Products</h1>
            <p class="lead opacity-75">Compare features and specifications to find the perfect choice.</p>
        </div>
    </div>

    <div class="container">
        <?php if(isset($products) && count($products) > 0): ?>
            <div class="compare-container">
                <table class="compare-table">
                    <tr>
                        <th class="feature-label">Product</th>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td>
                                <div class="position-relative">
                                    <form action="<?php echo e(route('compare.remove', $p->id)); ?>" method="POST"
                                        class="position-absolute top-0 end-0">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-link p-0 text-danger border-0" title="Remove">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </button>
                                    </form>
                                    <a href="<?php echo e(route('product.show', $p->slug ?? $p->id)); ?>">
                                        <img src="<?php echo e(asset('uploads/' . $p->image)); ?>" class="compare-product-img" alt="<?php echo e($p->name); ?>"
                                            onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                                    </a>
                                    <a href="<?php echo e(route('product.show', $p->slug ?? $p->id)); ?>" class="text-decoration-none text-dark">
                                        <h6 class="fw-bold mb-1"><?php echo e($p->name); ?></h6>
                                    </a>
                                    <div class="price-tag"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 0)); ?></div>
                                </div>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <tr>
                        <td class="feature-label">Brand</td>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td><?php echo e($p->brand ?: 'Generic'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <tr>
                        <td class="feature-label">Category</td>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td><?php echo e($p->category ?: 'N/A'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <tr>
                        <td class="feature-label">Availability</td>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td>
                                <?php if($p->stock > 0): ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <tr>
                        <td class="feature-label">Action</td>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td>
                                <button class="btn btn-primary btn-sm rounded-pill px-4" onclick="addToCart(<?php echo e($p->id); ?>)">Add to
                                    Cart</button>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-compare card border-0 shadow-sm rounded-4 mb-5">
                <div class="display-1 text-muted opacity-25 mb-4">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <h3>No products to compare</h3>
                <p class="text-muted mb-4">Add products from our catalog to see them side-by-side here.</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary px-5 py-3 rounded-pill fw-bold">Browse
                    Products</a>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/compare.blade.php ENDPATH**/ ?>