@extends('layouts.admin')

@section('admin-title', 'Advanced SEO & Search Engine Management')

@push('styles')
<style>
    .seo-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    }

    .seo-header-hero {
        background: linear-gradient(135deg, #112d4e 0%, #1e3a8a 50%, #3f72af 100%);
        border-radius: 16px;
        padding: 2rem;
        color: #ffffff;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .seo-score-circle {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 3px solid rgba(255, 255, 255, 0.4);
    }

    .nav-tabs-seo {
        border-bottom: 2px solid #e2e8f0;
        gap: 0.5rem;
    }

    .nav-tabs-seo .nav-link {
        border: none;
        color: #64748b;
        font-weight: 600;
        padding: 0.85rem 1.25rem;
        border-radius: 12px 12px 0 0;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .nav-tabs-seo .nav-link:hover {
        color: #3f72af;
        background: #f1f5f9;
    }

    .nav-tabs-seo .nav-link.active {
        color: #3f72af;
        background: #ffffff;
        border-bottom: 3px solid #3f72af;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.02);
    }

    /* Google SERP Preview */
    .google-preview-box {
        background: #ffffff;
        border: 1px solid #dfe1e5;
        border-radius: 12px;
        padding: 1.25rem;
        max-width: 650px;
        font-family: Arial, sans-serif;
    }

    .google-preview-breadcrumb {
        font-size: 14px;
        color: #202124;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }

    .google-preview-title {
        font-size: 20px;
        line-height: 1.3;
        color: #1a0dab;
        text-decoration: none;
        cursor: pointer;
        display: block;
        margin-bottom: 4px;
        font-weight: 400;
    }

    .google-preview-title:hover {
        text-decoration: underline;
    }

    .google-preview-desc {
        font-size: 14px;
        color: #4d5156;
        line-height: 1.58;
    }

    /* Social Card Preview */
    .og-preview-card {
        border: 1px solid #dadde1;
        border-radius: 12px;
        overflow: hidden;
        max-width: 550px;
        background: #ffffff;
    }

    .og-preview-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        background: #e9ebee;
    }

    .og-preview-body {
        padding: 12px 16px;
        background: #f2f3f5;
        border-top: 1px solid #dadde1;
    }

    .og-preview-domain {
        font-size: 12px;
        color: #606770;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .og-preview-title {
        font-size: 16px;
        font-weight: 600;
        color: #1d2129;
        margin: 3px 0;
        line-height: 1.3;
    }

    .og-preview-desc {
        font-size: 14px;
        color: #606770;
        line-height: 1.4;
    }

    .char-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
    }

    .editor-code {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 0.85rem;
        background: #0f172a;
        color: #38bdf8;
        border-radius: 10px;
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid p-0">
    
    <!-- Hero SEO Audit Header -->
    <div class="seo-header-hero shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(4px);">
                    <i class="fas fa-chart-line me-1"></i> Search Engine Optimization Center
                </span>
                <h2 class="fw-bold mb-2 text-white">Advanced SEO & Webmaster Suite</h2>
                <p class="mb-3 text-white text-opacity-75">
                    Configure meta tags, Open Graph social cards, XML sitemaps, Schema.org rich snippets, search engine verification tokens, and robots.txt directives for optimal Google ranking.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-dark shadow-sm">
                        <i class="fas fa-sitemap text-primary me-1"></i> Live Sitemap.xml
                    </a>
                    <a href="{{ url('/robots.txt') }}" target="_blank" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-dark shadow-sm">
                        <i class="fas fa-robot text-info me-1"></i> Live Robots.txt
                    </a>
                    <a href="https://search.google.com/search-console" target="_blank" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">
                        <i class="fab fa-google me-1"></i> Google Search Console &rarr;
                    </a>
                </div>
            </div>

            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center gap-3 bg-white bg-opacity-10 p-3 rounded-4 border border-white border-opacity-20 text-start">
                    <div class="seo-score-circle">
                        <span class="fs-2 fw-bold text-white leading-none">{{ $healthScore }}%</span>
                        <small class="text-white text-opacity-75" style="font-size: 0.65rem;">HEALTH</small>
                    </div>
                    <div>
                        <h6 class="fw-bold text-white mb-1">SEO Health Grade</h6>
                        @if($healthScore >= 80)
                            <span class="badge bg-success rounded-pill px-2 py-1"><i class="fas fa-check-circle me-1"></i> Optimal (A+)</span>
                        @elseif($healthScore >= 50)
                            <span class="badge bg-warning rounded-pill px-2 py-1"><i class="fas fa-exclamation-triangle me-1"></i> Moderate (Needs Info)</span>
                        @else
                            <span class="badge bg-danger rounded-pill px-2 py-1"><i class="fas fa-times-circle me-1"></i> Incomplete</span>
                        @endif
                        <div class="small text-white text-opacity-75 mt-1" style="font-size: 0.75rem;">
                            {{ count(array_filter($checks, fn($c) => $c['status'])) }}/{{ count($checks) }} audit rules passed
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="fas fa-check-circle me-2 fs-5 align-middle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main SEO Settings Container -->
    <div class="seo-card mb-5">
        <form action="{{ route('admin.seo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-3 bg-light border-bottom rounded-top-4">
                <ul class="nav nav-tabs-seo" id="seoTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                            <i class="fas fa-tags"></i> General Meta
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="preview-tab" data-bs-toggle="tab" data-bs-target="#preview" type="button" role="tab">
                            <i class="fas fa-eye text-primary"></i> Live SERP & Social Previews
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button" role="tab">
                            <i class="fas fa-share-alt"></i> Open Graph & Twitter
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="verification-tab" data-bs-toggle="tab" data-bs-target="#verification" type="button" role="tab">
                            <i class="fas fa-shield-alt text-success"></i> Webmaster Verification
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="schema-tab" data-bs-toggle="tab" data-bs-target="#schema" type="button" role="tab">
                            <i class="fas fa-code text-warning"></i> Schema (JSON-LD)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="sitemap-tab" data-bs-toggle="tab" data-bs-target="#sitemap" type="button" role="tab">
                            <i class="fas fa-sitemap text-info"></i> XML Sitemap
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="robots-tab" data-bs-toggle="tab" data-bs-target="#robots" type="button" role="tab">
                            <i class="fas fa-robot text-danger"></i> Robots.txt
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="pages-tab" data-bs-toggle="tab" data-bs-target="#pages" type="button" role="tab">
                            <i class="fas fa-file-alt"></i> Page-Specific SEO
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="scripts-tab" data-bs-toggle="tab" data-bs-target="#scripts" type="button" role="tab">
                            <i class="fas fa-terminal"></i> Custom Scripts
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="seoTabsContent">
                    
                    <!-- TAB 1: General Meta Tags -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="meta_title" class="form-label fw-bold text-dark mb-0">Global Meta Title</label>
                                        <span id="title-counter" class="char-badge bg-primary-subtle text-primary">0 / 60 chars</span>
                                    </div>
                                    <input type="text" class="form-control form-control-lg rounded-3" id="meta_title" name="meta_title"
                                        value="{{ old('meta_title', $settings->meta_title) }}"
                                        placeholder="e.g. Rshop — Premium Multi-Vendor Marketplace" onkeyup="updateLivePreviews()">
                                    <div class="form-text text-muted">Recommended length: 50-60 characters. Appears as the primary clickable headline in search engine results.</div>
                                </div>

                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="meta_description" class="form-label fw-bold text-dark mb-0">Global Meta Description</label>
                                        <span id="desc-counter" class="char-badge bg-primary-subtle text-primary">0 / 160 chars</span>
                                    </div>
                                    <textarea class="form-control rounded-3" id="meta_description" name="meta_description" rows="3"
                                        placeholder="e.g. Discover thousands of curated products from verified sellers with fast delivery and buyer protection at Rshop." onkeyup="updateLivePreviews()">{{ old('meta_description', $settings->meta_description) }}</textarea>
                                    <div class="form-text text-muted">Recommended length: 140-160 characters. Summarizes page content in search engine snippets.</div>
                                </div>

                                <div class="mb-4">
                                    <label for="meta_keywords" class="form-label fw-bold text-dark">Meta Keywords</label>
                                    <input type="text" class="form-control rounded-3" id="meta_keywords" name="meta_keywords"
                                        value="{{ old('meta_keywords', $settings->meta_keywords) }}"
                                        placeholder="e.g. ecommerce, online shopping, electronics, fashion, multi-vendor marketplace">
                                    <div class="form-text text-muted">Comma-separated keyword tags relevant to your catalog and store niche.</div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="meta_robots" class="form-label fw-bold text-dark">Default Robots Directive</label>
                                        <select class="form-select rounded-3" id="meta_robots" name="meta_robots">
                                            <option value="index, follow" {{ ($settings->meta_robots ?? 'index, follow') == 'index, follow' ? 'selected' : '' }}>index, follow (Recommended - Allow indexing)</option>
                                            <option value="noindex, follow" {{ ($settings->meta_robots ?? '') == 'noindex, follow' ? 'selected' : '' }}>noindex, follow (Hide from search, follow links)</option>
                                            <option value="index, nofollow" {{ ($settings->meta_robots ?? '') == 'index, nofollow' ? 'selected' : '' }}>index, nofollow (Index page, do not follow links)</option>
                                            <option value="noindex, nofollow" {{ ($settings->meta_robots ?? '') == 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow (Block all crawlers)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="canonical_url" class="form-label fw-bold text-dark">Canonical Base URL</label>
                                        <input type="url" class="form-control rounded-3" id="canonical_url" name="canonical_url"
                                            value="{{ old('canonical_url', $settings->canonical_url) }}"
                                            placeholder="{{ url('/') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-lightbulb text-warning me-1"></i> Best Practice Guidelines</h6>
                                    <ul class="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                                        <li><strong>Title:</strong> Place primary brand & keywords at the front. Keep under 60 characters to avoid truncation.</li>
                                        <li><strong>Description:</strong> Include a clear call to action (CTA) like "Shop Now", "Buy Online", or "Free Shipping".</li>
                                        <li><strong>Canonical:</strong> Prevents duplicate content penalties if products are accessible via multiple URLs.</li>
                                        <li><strong>Robots:</strong> Keep set to <code>index, follow</code> for live production stores.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: Live SERP & Social Previews -->
                    <div class="tab-pane fade" id="preview" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-dark mb-0"><i class="fab fa-google text-primary me-2"></i> Google Search SERP Snippet</h6>
                                    <span class="badge bg-secondary rounded-pill">Desktop / Mobile View</span>
                                </div>
                                <div class="google-preview-box shadow-sm mb-4">
                                    <div class="google-preview-breadcrumb">
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px; border: 1px solid #e2e8f0;">
                                            <i class="fas fa-globe text-primary" style="font-size: 13px;"></i>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark" style="font-size: 14px;">{{ config('app.name') }}</span>
                                            <div class="text-muted" style="font-size: 12px;">{{ url('/') }}</div>
                                        </div>
                                    </div>
                                    <a class="google-preview-title" id="preview-google-title">
                                        {{ $settings->meta_title ?: config('app.name') . ' - Online Store' }}
                                    </a>
                                    <div class="google-preview-desc" id="preview-google-desc">
                                        {{ $settings->meta_description ?: 'Welcome to ' . config('app.name') . '. Explore quality products from trusted merchants.' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-dark mb-0"><i class="fab fa-facebook text-primary me-2"></i> Facebook & Social Share Card</h6>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill">Open Graph 1200x630</span>
                                </div>
                                <div class="og-preview-card shadow-sm mb-4">
                                    @php
                                        $previewImg = $settings->og_image ? asset('storage/' . $settings->og_image) : 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?auto=format&fit=crop&w=1200&q=80';
                                    @endphp
                                    <img src="{{ $previewImg }}" alt="OG Preview" class="og-preview-img" id="preview-og-img">
                                    <div class="og-preview-body">
                                        <div class="og-preview-domain">{{ parse_url(url('/'), PHP_URL_HOST) }}</div>
                                        <div class="og-preview-title" id="preview-og-title">{{ $settings->og_title ?: ($settings->meta_title ?: config('app.name')) }}</div>
                                        <div class="og-preview-desc text-truncate" id="preview-og-desc">{{ $settings->og_description ?: $settings->meta_description }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: Social Graph & Open Graph -->
                    <div class="tab-pane fade" id="social" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label for="og_title" class="form-label fw-bold text-dark">Open Graph Title</label>
                                    <input type="text" class="form-control rounded-3" id="og_title" name="og_title"
                                        value="{{ old('og_title', $settings->og_title) }}"
                                        placeholder="Title shown on Facebook, LinkedIn, WhatsApp" onkeyup="updateLivePreviews()">
                                </div>

                                <div class="mb-3">
                                    <label for="og_description" class="form-label fw-bold text-dark">Open Graph Description</label>
                                    <textarea class="form-control rounded-3" id="og_description" name="og_description" rows="2"
                                        placeholder="Description shown when sharing links on social media." onkeyup="updateLivePreviews()">{{ old('og_description', $settings->og_description) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="og_image" class="form-label fw-bold text-dark">Open Graph Social Image</label>
                                    <input type="file" class="form-control rounded-3" id="og_image" name="og_image" accept="image/*">
                                    @if ($settings->og_image)
                                        <div class="mt-2 p-2 bg-light rounded-3 border d-inline-block">
                                            <img src="{{ asset('storage/' . $settings->og_image) }}" alt="OG Image" class="img-thumbnail" style="max-height: 120px;">
                                        </div>
                                    @endif
                                    <div class="form-text text-muted">Recommended resolution: 1200x630 pixels. Max file size: 3MB (PNG, JPG, WebP).</div>
                                </div>

                                <div class="mb-3">
                                    <label for="twitter_handle" class="form-label fw-bold text-dark">Twitter / X Site Handle</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold">@</span>
                                        <input type="text" class="form-control rounded-end-3" id="twitter_handle" name="twitter_handle"
                                            value="{{ old('twitter_handle', $settings->twitter_handle) }}"
                                            placeholder="yourstore">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <h6 class="fw-bold text-dark mb-2"><i class="fab fa-twitter text-info me-1"></i> Twitter Card Summary</h6>
                                    <p class="small text-muted mb-3">When links are shared on Twitter/X, a rich summary card with high-resolution image banner is rendered automatically.</p>
                                    <div class="badge bg-info-subtle text-info p-2 rounded-3 w-100 text-start">
                                        <i class="fas fa-check-circle me-1"></i> Card Type: <code>summary_large_image</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 4: Search Engine & Webmaster Verification -->
                    <div class="tab-pane fade" id="verification" role="tabpanel">
                        <div class="alert alert-primary border-0 rounded-4 mb-4">
                            <i class="fas fa-info-circle me-2"></i> Paste the verification meta tag token provided by search engines below to verify domain ownership instantly without editing HTML files or DNS records.
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border bg-white shadow-sm h-100">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fab fa-google text-danger fs-4"></i>
                                        <label for="google_site_verification" class="form-label fw-bold text-dark mb-0">Google Search Console</label>
                                    </div>
                                    <p class="small text-muted mb-2">Verification token for <code>google-site-verification</code> tag.</p>
                                    <input type="text" class="form-control rounded-3 font-monospace" id="google_site_verification" name="google_site_verification"
                                        value="{{ old('google_site_verification', $settings->google_site_verification) }}"
                                        placeholder="e.g. dB_uKxJ9qB9n1P...">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border bg-white shadow-sm h-100">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fab fa-microsoft text-primary fs-4"></i>
                                        <label for="bing_site_verification" class="form-label fw-bold text-dark mb-0">Bing Webmaster Tools</label>
                                    </div>
                                    <p class="small text-muted mb-2">Verification token for <code>msvalidate.01</code> tag.</p>
                                    <input type="text" class="form-control rounded-3 font-monospace" id="bing_site_verification" name="bing_site_verification"
                                        value="{{ old('bing_site_verification', $settings->bing_site_verification) }}"
                                        placeholder="e.g. 7DF9A10565010B...">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border bg-white shadow-sm h-100">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fab fa-yandex text-danger fs-4"></i>
                                        <label for="yandex_site_verification" class="form-label fw-bold text-dark mb-0">Yandex Webmaster</label>
                                    </div>
                                    <p class="small text-muted mb-2">Verification token for <code>yandex-verification</code> tag.</p>
                                    <input type="text" class="form-control rounded-3 font-monospace" id="yandex_site_verification" name="yandex_site_verification"
                                        value="{{ old('yandex_site_verification', $settings->yandex_site_verification) }}"
                                        placeholder="e.g. c39268f714...">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border bg-white shadow-sm h-100">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fab fa-pinterest text-danger fs-4"></i>
                                        <label for="pinterest_site_verification" class="form-label fw-bold text-dark mb-0">Pinterest Business Verification</label>
                                    </div>
                                    <p class="small text-muted mb-2">Verification token for <code>p:domain_verify</code> tag.</p>
                                    <input type="text" class="form-control rounded-3 font-monospace" id="pinterest_site_verification" name="pinterest_site_verification"
                                        value="{{ old('pinterest_site_verification', $settings->pinterest_site_verification) }}"
                                        placeholder="e.g. 8fa19472...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 5: Schema.org Structured Data (JSON-LD) -->
                    <div class="tab-pane fade" id="schema" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="mb-4 p-3 rounded-4 bg-light border">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" id="enable_rich_snippets" name="enable_rich_snippets" value="1"
                                            {{ ($settings->enable_rich_snippets ?? true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-dark" for="enable_rich_snippets">
                                            Enable Automatic Schema.org JSON-LD Rich Snippets
                                        </label>
                                    </div>
                                    <p class="small text-muted mb-0">Automatically outputs structured data for Organization, WebSite SearchAction, Products (Pricing, SKU, Availability), and Ratings to win Google Rich Results.</p>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="schema_organization_type" class="form-label fw-bold text-dark">Organization Entity Type</label>
                                        <select class="form-select rounded-3" id="schema_organization_type" name="schema_organization_type">
                                            <option value="OnlineStore" {{ ($settings->schema_organization_type ?? 'OnlineStore') == 'OnlineStore' ? 'selected' : '' }}>OnlineStore (Recommended for E-Commerce)</option>
                                            <option value="Organization" {{ ($settings->schema_organization_type ?? '') == 'Organization' ? 'selected' : '' }}>Organization</option>
                                            <option value="Store" {{ ($settings->schema_organization_type ?? '') == 'Store' ? 'selected' : '' }}>Store</option>
                                            <option value="LocalBusiness" {{ ($settings->schema_organization_type ?? '') == 'LocalBusiness' ? 'selected' : '' }}>LocalBusiness</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch pt-4">
                                            <input class="form-check-input" type="checkbox" id="enable_breadcrumbs_schema" name="enable_breadcrumbs_schema" value="1"
                                                {{ ($settings->enable_breadcrumbs_schema ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold text-dark" for="enable_breadcrumbs_schema">
                                                Enable BreadcrumbsList Schema
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="schema_jsonld_custom" class="form-label fw-bold text-dark">Custom JSON-LD Schema Override</label>
                                    <textarea class="form-control editor-code" id="schema_jsonld_custom" name="schema_jsonld_custom" rows="6"
                                        placeholder='{
  "@context": "https://schema.org",
  "@type": "WebSite",
  ...
}'>{{ old('schema_jsonld_custom', $settings->schema_jsonld_custom) }}</textarea>
                                    <div class="form-text text-muted">Optional: Add custom JSON-LD schema objects (e.g. FAQPage, SpecialAnnouncement).</div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <h6 class="fw-bold text-dark mb-2"><i class="fas fa-award text-success me-1"></i> Supported Rich Snippets</h6>
                                    <ul class="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                                        <li><strong>Product Snippets:</strong> Dynamic pricing, in-stock status, and currency tag.</li>
                                        <li><strong>Review Stars:</strong> Product star ratings & review counts.</li>
                                        <li><strong>Sitelinks Searchbox:</strong> Direct in-SERP search box for Google.</li>
                                        <li><strong>Brand & Socials:</strong> Links verified social profiles to knowledge graph.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 6: XML Sitemap -->
                    <div class="tab-pane fade" id="sitemap" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="mb-4 p-3 rounded-4 bg-light border">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="sitemap_enabled" name="sitemap_enabled" value="1"
                                            {{ $settings->sitemap_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-dark" for="sitemap_enabled">
                                            Enable Dynamic XML Sitemap Engine (/sitemap.xml)
                                        </label>
                                    </div>
                                    <div class="form-text text-muted">Automatically generates a compliant XML sitemap index with lastmod timestamps and image metadata.</div>
                                </div>

                                <h6 class="fw-bold text-dark mb-3">Content Types to Index</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border bg-white">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="sitemap_include_products" name="sitemap_include_products" value="1"
                                                    {{ ($settings->sitemap_include_products ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold text-dark" for="sitemap_include_products">Active Products</label>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <select class="form-select form-select-sm" name="sitemap_products_frequency">
                                                        <option value="daily" {{ ($settings->sitemap_products_frequency ?? 'daily') == 'daily' ? 'selected' : '' }}>Daily</option>
                                                        <option value="weekly" {{ ($settings->sitemap_products_frequency ?? '') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" step="0.1" min="0.1" max="1.0" class="form-control form-control-sm" name="sitemap_products_priority" value="{{ $settings->sitemap_products_priority ?? 0.9 }}" placeholder="Priority (0.9)">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border bg-white">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="sitemap_include_categories" name="sitemap_include_categories" value="1"
                                                    {{ ($settings->sitemap_include_categories ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold text-dark" for="sitemap_include_categories">Categories</label>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <select class="form-select form-select-sm" name="sitemap_categories_frequency">
                                                        <option value="weekly" {{ ($settings->sitemap_categories_frequency ?? 'weekly') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                        <option value="daily" {{ ($settings->sitemap_categories_frequency ?? '') == 'daily' ? 'selected' : '' }}>Daily</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" step="0.1" min="0.1" max="1.0" class="form-control form-control-sm" name="sitemap_categories_priority" value="{{ $settings->sitemap_categories_priority ?? 0.8 }}" placeholder="Priority (0.8)">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border bg-white">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="sitemap_include_vendors" name="sitemap_include_vendors" value="1"
                                                    {{ ($settings->sitemap_include_vendors ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold text-dark" for="sitemap_include_vendors">Vendor Shopfronts (/vendor/{id})</label>
                                            </div>
                                            <span class="badge bg-light text-muted border">Weekly | Priority: 0.8</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border bg-white">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="sitemap_include_pages" name="sitemap_include_pages" value="1"
                                                    {{ ($settings->sitemap_include_pages ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold text-dark" for="sitemap_include_pages">Static CMS Pages</label>
                                            </div>
                                            <span class="badge bg-light text-muted border">Monthly | Priority: 0.7</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="p-4 rounded-4 bg-light border text-center">
                                    <i class="fas fa-sitemap fs-1 text-primary mb-3"></i>
                                    <h6 class="fw-bold text-dark">Live Sitemap Endpoint</h6>
                                    <p class="small text-muted mb-3">Your sitemap is accessible at <code>/sitemap.xml</code> and includes automated Google image tags.</p>
                                    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                        <i class="fas fa-external-link-alt me-1"></i> Open Sitemap.xml
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 7: Robots.txt Editor -->
                    <div class="tab-pane fade" id="robots" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="robots_txt_content" class="form-label fw-bold text-dark mb-0">Robots.txt Directives</label>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" onclick="setRobotsPreset('standard')">Standard Preset</button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="setRobotsPreset('allowAll')">Allow All</button>
                                        <button type="button" class="btn btn-outline-danger" onclick="setRobotsPreset('blockAll')">Disallow All</button>
                                    </div>
                                </div>
                                <textarea class="form-control editor-code" id="robots_txt_content" name="robots_txt_content" rows="10">{{ old('robots_txt_content', $settings->robots_txt_content ?: "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /seller/\nDisallow: /cart\nDisallow: /checkout\nDisallow: /account/\nDisallow: /api/\n\nSitemap: " . url('/sitemap.xml')) }}</textarea>
                                <div class="form-text text-muted">Controls crawler access for search bots (Googlebot, Bingbot, etc.). Accessible publicly at <code>/robots.txt</code>.</div>
                            </div>

                            <div class="col-lg-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <h6 class="fw-bold text-dark mb-2"><i class="fas fa-robot text-danger me-1"></i> Robots.txt Recommendations</h6>
                                    <ul class="small text-muted ps-3 mb-3 d-flex flex-column gap-2">
                                        <li>Disallow private user paths (<code>/cart</code>, <code>/checkout</code>, <code>/admin/</code>).</li>
                                        <li>Always maintain a link to your <code>Sitemap: {{ url('/sitemap.xml') }}</code>.</li>
                                        <li>Do not block product or category asset folders.</li>
                                    </ul>
                                    <a href="{{ url('/robots.txt') }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill w-100">
                                        <i class="fas fa-external-link-alt me-1"></i> Test Live Robots.txt
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 8: Page-Specific SEO Overrides -->
                    <div class="tab-pane fade" id="pages" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Custom SEO Overrides per Page</h6>
                                <p class="small text-muted mb-0">Override global titles and meta descriptions for individual CMS pages and store routes.</p>
                            </div>
                        </div>

                        <div class="table-responsive rounded-3 border">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th class="ps-3">Page Name</th>
                                        <th>Route / Slug</th>
                                        <th>Custom Meta Title</th>
                                        <th>Custom Meta Description</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pages as $p)
                                        <tr>
                                            <td class="ps-3 fw-bold text-dark">{{ $p->title }}</td>
                                            <td><code>/{{ $p->slug }}</code></td>
                                            <td class="small text-muted">{{ $p->meta_title ?: 'Using global default' }}</td>
                                            <td class="small text-muted text-truncate" style="max-width: 250px;">{{ $p->meta_description ?: 'Using global default' }}</td>
                                            <td class="text-end pe-3">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editPageSeoModal{{ $p->id }}">
                                                    <i class="fas fa-edit me-1"></i> Edit SEO
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No custom pages found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 9: Custom Scripts -->
                    <div class="tab-pane fade" id="scripts" role="tabpanel">
                        <div class="alert alert-info border-0 rounded-4 mb-4">
                            <i class="fas fa-info-circle me-2"></i> Custom scripts are injected globally across all public storefront pages.
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="head_code" class="form-label fw-bold text-dark">Header Scripts (&lt;head&gt;)</label>
                                <textarea class="form-control editor-code" id="head_code" name="head_code" rows="7"
                                    placeholder="<!-- Google Tag Manager, GA4, Pixel -->">{{ old('head_code', $settings->head_code) }}</textarea>
                                <div class="form-text text-muted">Inserted before the closing <code>&lt;/head&gt;</code> tag. Ideal for Google Analytics 4, Tag Manager, Facebook Pixel.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="body_code" class="form-label fw-bold text-dark">Body Footer Scripts (&lt;/body&gt;)</label>
                                <textarea class="form-control editor-code" id="body_code" name="body_code" rows="7"
                                    placeholder="<!-- Live chat, tracking widgets -->">{{ old('body_code', $settings->body_code) }}</textarea>
                                <div class="form-text text-muted">Inserted before the closing <code>&lt;/body&gt;</code> tag. Ideal for chat widgets and secondary analytics.</div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="border-top pt-4 mt-4 text-end">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fas fa-save me-2"></i> Save All SEO Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Page SEO Edit Modals -->
@foreach($pages as $p)
<div class="modal fade" id="editPageSeoModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('admin.seo.page.update', $p->id) }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-file-code text-primary me-2"></i>SEO for {{ $p->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Custom Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" value="{{ $p->meta_title }}" placeholder="{{ $p->title }} | {{ config('app.name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Custom Meta Description</label>
                        <textarea class="form-control" name="meta_description" rows="3" placeholder="Page description for search engines">{{ $p->meta_description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Custom Keywords</label>
                        <input type="text" class="form-control" name="meta_keywords" value="{{ $p->meta_keywords }}" placeholder="e.g. keywords, for, this, page">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Robots Directive</label>
                        <select class="form-select" name="robots">
                            <option value="index, follow">index, follow</option>
                            <option value="noindex, follow">noindex, follow</option>
                            <option value="noindex, nofollow">noindex, nofollow</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Update Page SEO</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@push('scripts')
<script>
function updateLivePreviews() {
    const titleInput = document.getElementById('meta_title');
    const descInput = document.getElementById('meta_description');
    const ogTitleInput = document.getElementById('og_title');
    const ogDescInput = document.getElementById('og_description');

    const titleVal = titleInput ? titleInput.value.trim() : '';
    const descVal = descInput ? descInput.value.trim() : '';
    const ogTitleVal = (ogTitleInput && ogTitleInput.value.trim()) ? ogTitleInput.value.trim() : titleVal;
    const ogDescVal = (ogDescInput && ogDescInput.value.trim()) ? ogDescInput.value.trim() : descVal;

    // Character counters
    const titleCounter = document.getElementById('title-counter');
    if (titleCounter) {
        titleCounter.textContent = `${titleVal.length} / 60 chars`;
        titleCounter.className = titleVal.length > 60 ? 'char-badge bg-danger-subtle text-danger' : 'char-badge bg-primary-subtle text-primary';
    }

    const descCounter = document.getElementById('desc-counter');
    if (descCounter) {
        descCounter.textContent = `${descVal.length} / 160 chars`;
        descCounter.className = descVal.length > 160 ? 'char-badge bg-danger-subtle text-danger' : 'char-badge bg-primary-subtle text-primary';
    }

    // Google SERP Preview
    const googleTitle = document.getElementById('preview-google-title');
    if (googleTitle) {
        googleTitle.textContent = titleVal || '{{ config("app.name") }} - Online Marketplace';
    }

    const googleDesc = document.getElementById('preview-google-desc');
    if (googleDesc) {
        googleDesc.textContent = descVal || 'Discover thousands of curated products from verified sellers with fast delivery at {{ config("app.name") }}.';
    }

    // Social OG Preview
    const ogTitle = document.getElementById('preview-og-title');
    if (ogTitle) {
        ogTitle.textContent = ogTitleVal || titleVal || '{{ config("app.name") }}';
    }

    const ogDesc = document.getElementById('preview-og-desc');
    if (ogDesc) {
        ogDesc.textContent = ogDescVal || descVal || 'Shop top-rated items with secure buyer protection.';
    }
}

function setRobotsPreset(type) {
    const textarea = document.getElementById('robots_txt_content');
    const sitemapUrl = "{{ url('/sitemap.xml') }}";

    if (type === 'standard') {
        textarea.value = `User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /seller/\nDisallow: /cart\nDisallow: /checkout\nDisallow: /account/\nDisallow: /api/\n\nSitemap: ${sitemapUrl}`;
    } else if (type === 'allowAll') {
        textarea.value = `User-agent: *\nAllow: /\n\nSitemap: ${sitemapUrl}`;
    } else if (type === 'blockAll') {
        textarea.value = `User-agent: *\nDisallow: /`;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateLivePreviews();
});
</script>
@endpush
@endsection