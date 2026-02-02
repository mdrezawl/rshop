<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name')); ?> - <?php echo $__env->yieldContent('title', 'E-Commerce'); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/ruvvyen.css')); ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Styles -->
    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
        body {
            font-family: 'Inter', 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
    </style>

    <?php $seoService = app('App\Services\SeoService'); ?>
    <?php
        $seoModel = isset($product) ? $product : (isset($page) ? $page : null);
        $seo = $seoService->getMeta($seoModel);
    ?>

    <title><?php echo e($seo->title); ?></title>
    <meta name="description" content="<?php echo e($seo->description); ?>">
    <meta name="keywords" content="<?php echo e($seo->keywords); ?>">
    <link rel="canonical" href="<?php echo e($seo->canonical); ?>">
    <meta name="robots" content="<?php echo e($seo->robots); ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:title" content="<?php echo e($seo->og_title); ?>">
    <meta property="og:description" content="<?php echo e($seo->og_description); ?>">
    <?php if($seo->og_image): ?>
        <meta property="og:image" content="<?php echo e($seo->og_image); ?>">
    <?php endif; ?>

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo e(url()->current()); ?>">
    <meta property="twitter:title" content="<?php echo e($seo->twitter_title ?? $seo->title); ?>">
    <meta property="twitter:description" content="<?php echo e($seo->twitter_description ?? $seo->description); ?>">
    <?php if($seo->twitter_image ?? $seo->og_image): ?>
        <meta property="twitter:image" content="<?php echo e($seo->twitter_image ?? $seo->og_image); ?>">
    <?php endif; ?>

    <?php if($seo->schema): ?>
        <script type="application/ld+json">
                                        <?php echo $seo->schema; ?>

                                    </script>
    <?php endif; ?>

    <?php if(isset($product)): ?>
        <script type="application/ld+json">
                                        <?php echo $seoService->generateProductSchema($product); ?>

                                    </script>
    <?php endif; ?>

    <?php echo \App\Models\Setting::getInstance()->head_code; ?>

</head>

<body>
    <!-- Header -->
    <?php echo $__env->make('components.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Popup Modal -->
    <?php if(isset($activePopup)): ?>
        <?php echo $__env->make('components.popup', ['popup' => $activePopup], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <!-- Footer -->
    <?php echo $__env->make('components.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?php echo e(asset('js/ruvvyen.js')); ?>"></script>

    <!-- Flash Messages -->
    <?php if(session('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showToast('<?php echo e(session('success')); ?>', 'success');
            });
        </script>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showToast('<?php echo e(session('error')); ?>', 'error');
            });
        </script>
    <?php endif; ?>

    <!-- Product Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-primary-close ms-auto position-absolute" data-bs-dismiss="modal"
                        style="right: 20px; top: 20px; z-index: 10; background: rgba(0,0,0,0.1); border: none; width: 32px; height: 32px; border-radius: 50%;">&times;</button>
                </div>
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <div class="h-100 bg-light d-flex align-items-center justify-content-center p-4">
                                <img id="qv-product-image" src="" alt="" class="img-fluid rounded"
                                    style="max-height: 400px; object-fit: contain;"
                                    onerror="this.onerror=null;this.src='https://via.placeholder.com/400x400?text=No+Image';">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 p-lg-5">
                                <div class="mb-3">
                                    <span id="qv-product-category"
                                        class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">Category</span>
                                    <h2 id="qv-product-name" class="h3 fw-bold mb-1">Product Name</h2>
                                    <div class="text-muted small">Vendor: <span id="qv-product-vendor"
                                            class="fw-semibold text-primary">Official Store</span></div>
                                </div>

                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <span id="qv-product-price"
                                            class="h2 fw-bold text-primary mb-0"><?php echo e($currentCurrency ?? '$'); ?>0.00</span>
                                        <del id="qv-product-old-price" class="text-muted small"></del>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <h5 class="fw-bold mb-2">Quick Overview</h5>
                                    <p id="qv-product-description" class="text-muted small"
                                        style="display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;">
                                    </p>
                                </div>

                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary btn-lg rounded-pill fw-bold add-to-cart-qv"
                                        data-product-id="">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                    <button class="btn btn-success btn-lg rounded-pill fw-bold buy-now-qv"
                                        data-product-id="">
                                        <i class="bi bi-lightning-fill me-2"></i>Buy Now
                                    </button>
                                    <a id="qv-view-details-btn" href="#"
                                        class="btn btn-outline-primary btn-lg rounded-pill fw-bold">View Full
                                        Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="app-toast" class="toast align-items-center text-bg-success border-0" role="status" aria-live="polite"
            aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toast-body">Done.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = 'success') {
            const toastEl = document.getElementById('app-toast');
            const body = document.getElementById('toast-body');
            body.textContent = message;
            toastEl.classList.remove('text-bg-success', 'text-bg-danger');
            toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3000 }).show();
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
    <?php if($seoSettings->body_code): ?>
        <?php echo $seoSettings->body_code; ?>

    <?php endif; ?>
</body>

</html><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/layouts/master.blade.php ENDPATH**/ ?>