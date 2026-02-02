<?php $__env->startSection('title', 'My Wishlist — ' . config('app.name')); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        :root {
            --primary: #1b888a;
            --primary-light: #e8f3f3;
            --danger: #ef4444;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-600: #6b7280;
            --gray-800: #111827;
        }

        .wishlist-hero {
            background: linear-gradient(135deg, #1b888a 0%, #112D4E 100%);
            padding: 3rem 0;
            color: #fff;
            margin-bottom: 2rem;
            border-radius: 0 0 24px 24px;
        }

        .wishlist-table-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .wishlist-table {
            width: 100%;
            border-collapse: collapse;
        }

        .wishlist-table th {
            background: var(--gray-100);
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 700;
            color: var(--gray-600);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .wishlist-table td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
        }

        .product-item {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: #f9fafc;
            border-radius: 12px;
            padding: 0.5rem;
            border: 1px solid var(--gray-200);
        }

        .product-info h3 {
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0 0 0.25rem;
            color: var(--gray-800);
        }

        .product-info p {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin: 0;
        }

        .price-tag {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--primary);
        }

        .stock-status {
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .status-in-stock {
            background: #dcfce7;
            color: #166534;
        }

        .status-out {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-btns {
            display: flex;
            gap: 0.75rem;
        }

        .btn-add-cart {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn-add-cart:hover {
            background: #156d6e;
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-remove {
            background: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
            padding: 0.6rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-remove:hover {
            background: var(--danger);
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--gray-300);
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .wishlist-table thead {
                display: none;
            }

            .wishlist-table tr {
                display: block;
                border-bottom: 2px solid var(--gray-200);
                padding: 1rem 0;
            }

            .wishlist-table td {
                display: block;
                padding: 0.5rem 1rem;
                border: none;
            }

            .wishlist-table td::before {
                content: attr(data-label);
                font-weight: 700;
                display: block;
                margin-bottom: 0.25rem;
                color: var(--gray-600);
                font-size: 0.7rem;
                text-transform: uppercase;
            }

            .product-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .action-btns {
                width: 100%;
            }

            .btn-add-cart {
                flex: 1;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="wishlist-hero">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-2">Your Wishlist</h1>
            <p class="lead opacity-75">Saved items you love and can't wait to own.</p>
        </div>
    </div>

    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="wishlist-table-container">
            <?php if(isset($products) && count($products) > 0): ?>
                <table class="wishlist-table">
                    <thead>
                        <tr>
                            <th style="width: 45%;">Product Details</th>
                            <th style="width: 15%;">Unit Price</th>
                            <th style="width: 15%;">Stock Status</th>
                            <th style="width: 25%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $img = $p->image;
                                if ($img && !str_starts_with($img, 'http')) {
                                    // Check if it's already a full path or needs prefix
                                    // Assuming local storage is symlinked to public/storage
                                    // And uploads are in public/storage/products or public/storage/uploads
                                    $img = asset('storage/' . $img);
                                } elseif (!$img) {
                                    $img = 'https://via.placeholder.com/100x100?text=No+Image';
                                }
                                $href = route('product.show', $p->slug ?? $p->id);
                            ?>
                            <tr>
                                <td data-label="Product">
                                    <div class="product-item">
                                        <a href="<?php echo e($href); ?>">
                                            <img src="<?php echo e($img); ?>" alt="<?php echo e($p->name); ?>" class="product-img"
                                                onerror="this.src='https://via.placeholder.com/100x100?text=No+Image'">
                                        </a>
                                        <div class="product-info">
                                            <h3><a href="<?php echo e($href); ?>" class="text-decoration-none text-dark"><?php echo e($p->name); ?></a></h3>
                                            <p>SKU: <?php echo e($p->sku ?: 'N/A'); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Price">
                                    <div class="price-tag"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($p->final_price, 0)); ?>

                                    </div>
                                </td>
                                <td data-label="Stock">
                                    <?php if($p->stock > 0): ?>
                                        <span class="stock-status status-in-stock">In Stock</span>
                                    <?php else: ?>
                                        <span class="stock-status status-out">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Action">
                                    <div class="action-btns">
                                        <button class="btn-add-cart" onclick="addToCart(<?php echo e($p->id); ?>)">
                                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                        </button>
                                        <form action="<?php echo e(route('wishlist.remove', $p->id)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="button" class="btn-remove" title="Remove"
                                                onclick="confirmWishlistRemove(this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-heart-break"></i>
                    </div>
                    <h3>Your Wishlist is Empty</h3>
                    <p class="text-muted mb-4">You haven't added any products to your wishlist yet.</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary px-4 py-2"
                        style="background: var(--primary); border: none;">
                        Explore Products
                    </a>
                </div>

                <?php if(!auth()->check()): ?>
                    <div class="alert alert-info mx-4 mb-4 text-center">
                        <i class="bi bi-info-circle me-2"></i> <strong>Note:</strong> You are browsing as a guest. Please <a
                            href="<?php echo e(route('login')); ?>" class="fw-bold">Login</a> to save your wishlist permanently.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>


    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        function confirmWishlistRemove(btn) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to remove this product from your wishlist?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1b888a',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    btn.closest('form').submit();
                }
            });
        }

        function addToCart(productId) {
            // Reuse the existing cart logic
            fetch('<?php echo e(route('cart.add')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'product_id=' + productId + '&quantity=1'
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || 'Added to cart!');
                        if (data.cart_count !== undefined) {
                            document.querySelectorAll('.cart-count-badge').forEach(el => {
                                el.textContent = data.cart_count;
                                el.style.display = data.cart_count > 0 ? '' : 'none';
                            });
                        }
                    } else {
                        showToast(data.message || 'Error', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error adding to cart', 'error');
                });
        }
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/wishlist.blade.php ENDPATH**/ ?>