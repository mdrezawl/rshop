<?php $__env->startSection('title', 'Page Not Found - ' . config('app.name')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-75 py-5">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="error-illustration mb-4">
                    <svg width="240" height="200" viewBox="0 0 240 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <style>
                            .float-anim {
                                animation: float 3s ease-in-out infinite;
                            }

                            @keyframes float {

                                0%,
                                100% {
                                    transform: translateY(0);
                                }

                                50% {
                                    transform: translateY(-10px);
                                }
                            }

                            .blink {
                                animation: blink 3s infinite;
                            }

                            @keyframes blink {

                                0%,
                                96%,
                                100% {
                                    opacity: 1;
                                }

                                98% {
                                    opacity: 0;
                                }
                            }
                        </style>
                        <!-- Background Elements -->
                        <circle cx="120" cy="100" r="80" fill="#f3f4f6" />
                        <path d="M40 160 Q120 200 200 160" stroke="#e5e7eb" stroke-width="4" fill="none" />

                        <!-- 404 Text/Shape -->
                        <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle"
                            font-family="Arial, sans-serif" font-weight="bold" font-size="80" fill="#374151"
                            opacity="0.1">404</text>

                        <!-- Robot Character -->
                        <g class="float-anim">
                            <!-- Body -->
                            <rect x="80" y="60" width="80" height="70" rx="10" fill="#fff" stroke="#3F72AF"
                                stroke-width="3" />
                            <rect x="95" y="80" width="50" height="35" rx="5" fill="#DBE2EF" />

                            <!-- Eyes -->
                            <g class="blink">
                                <circle cx="110" cy="97" r="5" fill="#3F72AF" />
                                <circle cx="130" cy="97" r="5" fill="#3F72AF" />
                            </g>

                            <!-- Antenna -->
                            <line x1="120" y1="60" x2="120" y2="40" stroke="#3F72AF" stroke-width="3" />
                            <circle cx="120" cy="35" r="5" fill="#112D4E" />

                            <!-- Arms -->
                            <path d="M80 85 L60 100" stroke="#3F72AF" stroke-width="3" stroke-linecap="round" />
                            <circle cx="58" cy="102" r="4" fill="#112D4E" />

                            <path d="M160 85 L180 100" stroke="#3F72AF" stroke-width="3" stroke-linecap="round" />
                            <circle cx="182" cy="102" r="4" fill="#112D4E" />

                            <!-- Shadow -->
                            <ellipse cx="120" cy="160" rx="40" ry="5" fill="#000" opacity="0.1" />
                        </g>
                    </svg>
                </div>

                <h1 class="display-4 fw-bold text-dark mb-3">Oops! Page Not Found</h1>
                <p class="lead text-muted mb-4-5">
                    It seems like the page you're looking for has vanished into the digital void.
                    It might have been moved, deleted, or never existed in the first place.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="<?php echo e(route('home')); ?>" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-house-door me-2"></i>Back to Home
                    </a>
                    <a href="<?php echo e(route('products.index')); ?>"
                        class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-bag me-2"></i>Browse Products
                    </a>
                </div>

                <div class="mt-5 pt-3 border-top">
                    <p class="small text-muted mb-3">Or try searching for what you need:</p>
                    <form action="<?php echo e(route('products.index')); ?>" method="GET" class="mx-auto" style="max-width: 400px;">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                placeholder="Search for products..." aria-label="Search">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .min-vh-75 {
            min-height: 75vh;
        }

        .mb-4-5 {
            margin-bottom: 2.5rem;
        }

        .error-illustration svg {
            max-width: 100%;
            height: auto;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/errors/404.blade.php ENDPATH**/ ?>