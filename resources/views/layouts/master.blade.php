<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        try {
            $masterActiveTheme = \App\Models\Theme::getActive();
        } catch(\Throwable $e) {
            $masterActiveTheme = null;
        }
        $masterArchetype = $masterActiveTheme->archetype ?? 'ecommerce';
        $isEcommerceArchetype = ($masterArchetype === 'ecommerce') && is_feature_enabled('Ecommerce', true);
    @endphp
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', $masterArchetype === 'blog' ? 'Editorial & Magazine' : ($masterArchetype === 'business' ? 'Corporate & Solutions' : ($masterArchetype === 'custom' ? 'Portal & Listings' : 'E-Commerce')))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        if (window.tailwind) {
            tailwind.config = { corePlugins: { preflight: false } };
        }
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/ruvvyen.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Styles -->
    @stack('styles')

    <style>
        body {
            font-family: 'Inter', 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-primary, #f9f7f7);
            color: var(--text-primary, #112d4e);
        }
        
        {!! \App\Models\Setting::getInstance()->custom_css !!}
    </style>

    @if($masterActiveTheme)
        <style id="rshopActiveThemeStyles">
            {!! $masterActiveTheme->compiled_css !!}
        </style>
        @if(!empty($masterActiveTheme->custom_js))
            <script>
                {!! $masterActiveTheme->custom_js !!}
            </script>
        @endif
    @endif

    @inject('seoService', 'App\Services\SeoService')
    @php
        $seoModel = isset($product) ? $product : (isset($category) ? $category : (isset($page) ? $page : null));
        $seo = $seoService->getMeta($seoModel);
        $settings = \App\Models\Setting::getInstance();
    @endphp

    <title>{{ $seo->title }}</title>
    <meta name="description" content="{{ $seo->description }}">
    <meta name="keywords" content="{{ $seo->keywords }}">
    <link rel="canonical" href="{{ $seo->canonical }}">
    <meta name="robots" content="{{ $seo->robots }}">

    <!-- Search Engine Verifications -->
    @if(!empty($seo->google_site_verification))
        <meta name="google-site-verification" content="{{ $seo->google_site_verification }}">
    @endif
    @if(!empty($seo->bing_site_verification))
        <meta name="msvalidate.01" content="{{ $seo->bing_site_verification }}">
    @endif
    @if(!empty($seo->yandex_site_verification))
        <meta name="yandex-verification" content="{{ $seo->yandex_site_verification }}">
    @endif
    @if(!empty($seo->pinterest_site_verification))
        <meta name="p:domain_verify" content="{{ $seo->pinterest_site_verification }}">
    @endif

    <!-- Open Graph / Facebook / LinkedIn -->
    <meta property="og:type" content="{{ isset($product) ? 'product' : 'website' }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $seo->og_title }}">
    <meta property="og:description" content="{{ $seo->og_description }}">
    @if($seo->og_image)
        <meta property="og:image" content="{{ $seo->og_image }}">
    @endif

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $seo->twitter_title ?? $seo->title }}">
    <meta name="twitter:description" content="{{ $seo->twitter_description ?? $seo->description }}">
    @if($seo->twitter_handle)
        <meta name="twitter:site" content="{{ '@' . ltrim($seo->twitter_handle, '@') }}">
        <meta name="twitter:creator" content="{{ '@' . ltrim($seo->twitter_handle, '@') }}">
    @endif
    @if($seo->twitter_image ?? $seo->og_image)
        <meta name="twitter:image" content="{{ $seo->twitter_image ?? $seo->og_image }}">
    @endif

    <!-- Structured Data (JSON-LD) -->
    @if($settings->enable_rich_snippets)
        <script type="application/ld+json">
            {!! $seoService->generateOrganizationSchema() !!}
        </script>
        <script type="application/ld+json">
            {!! $seoService->generateWebsiteSchema() !!}
        </script>
    @endif

    @if(isset($product) && $settings->enable_rich_snippets)
        <script type="application/ld+json">
            {!! $seoService->generateProductSchema($product) !!}
        </script>
    @endif

    @if(!empty($seo->schema))
        <script type="application/ld+json">
            {!! $seo->schema !!}
        </script>
    @endif

    @if(!empty($seo->custom_schema))
        <script type="application/ld+json">
            {!! $seo->custom_schema !!}
        </script>
    @endif

    @if(!empty($seo->head_code))
        {!! $seo->head_code !!}
    @endif
</head>

<body>
    @if($seoSettings->body_code)
        {!! $seoSettings->body_code !!}
    @endif

    <!-- Header -->
    @include('components.header')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Popup Modal -->
    @if(isset($activePopup))
        @include('components.popup', ['popup' => $activePopup])
    @endif

    <!-- Footer -->
    @include('components.footer')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('js/ruvvyen.js') }}"></script>

    <!-- Flash Messages -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showToast('{{ session('success') }}', 'success');
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showToast('{{ session('error') }}', 'error');
            });
        </script>
    @endif

    @if($isEcommerceArchetype)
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
                                    onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageDataUri() }}';">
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
                                            class="h2 fw-bold text-primary mb-0">{{ $currentCurrency ?? '$' }}0.00</span>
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
    @endif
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

    @stack('scripts')
    @if($seoSettings->footer_code)
        {!! $seoSettings->footer_code !!}
    @endif
</body>

</html>