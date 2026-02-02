@extends('layouts.admin')

@section('admin-title', 'SEO Settings')

@section('admin-content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-search me-2 text-primary"></i>SEO Configuration</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.seo.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <ul class="nav nav-tabs mb-4" id="seoTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="general-tab" data-bs-toggle="tab"
                                    data-bs-target="#general" type="button" role="tab" aria-controls="general"
                                    aria-selected="true">General SEO</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social"
                                    type="button" role="tab" aria-controls="social" aria-selected="false">Social
                                    Media</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="scripts-tab" data-bs-toggle="tab" data-bs-target="#scripts"
                                    type="button" role="tab" aria-controls="scripts" aria-selected="false">Custom
                                    Scripts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="sitemap-tab" data-bs-toggle="tab" data-bs-target="#sitemap"
                                    type="button" role="tab" aria-controls="sitemap"
                                    aria-selected="false">sitemap.xml</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="seoTabsContent">
                            <!-- General SEO Tab -->
                            <div class="tab-pane fade show active" id="general" role="tabpanel"
                                aria-labelledby="general-tab">
                                <div class="mb-3">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                        value="{{ old('meta_title', $settings->meta_title) }}"
                                        placeholder="Default site title">
                                    <div class="form-text">The main title tag for your site.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" rows="3"
                                        placeholder="A brief description of your site for search engines.">{{ old('meta_description', $settings->meta_description) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                                        value="{{ old('meta_keywords', $settings->meta_keywords) }}"
                                        placeholder="e.g. ecommerce, shop, electronics">
                                    <div class="form-text">Comma-separated keywords relevant to your site.</div>
                                </div>
                            </div>

                            <!-- Social Media Tab -->
                            <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                                <div class="mb-3">
                                    <label for="og_title" class="form-label">Open Graph Title</label>
                                    <input type="text" class="form-control" id="og_title" name="og_title"
                                        value="{{ old('og_title', $settings->og_title) }}"
                                        placeholder="Title for social media shares">
                                </div>

                                <div class="mb-3">
                                    <label for="og_description" class="form-label">Open Graph Description</label>
                                    <textarea class="form-control" id="og_description" name="og_description" rows="2"
                                        placeholder="Description for social media shares">{{ old('og_description', $settings->og_description) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="og_image" class="form-label">Open Graph Image (Social Share Image)</label>
                                    <input type="file" class="form-control" id="og_image" name="og_image" accept="image/*">
                                    @if ($settings->og_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $settings->og_image) }}" alt="OG Image"
                                                class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                    @endif
                                    <div class="form-text">Recommended size: 1200x630 pixels.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="twitter_handle" class="form-label">Twitter Handle</label>
                                    <div class="input-group">
                                        <span class="input-group-text">@</span>
                                        <input type="text" class="form-control" id="twitter_handle" name="twitter_handle"
                                            value="{{ old('twitter_handle', $settings->twitter_handle) }}"
                                            placeholder="username">
                                    </div>
                                </div>
                            </div>

                            <!-- Custom Scripts Tab -->
                            <div class="tab-pane fade" id="scripts" role="tabpanel" aria-labelledby="scripts-tab">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-1"></i> These scripts will be injected globally across
                                    your site. Be careful when adding custom code.
                                </div>

                                <div class="mb-3">
                                    <label for="head_code" class="form-label">Header Code (&lt;head&gt;)</label>
                                    <textarea class="form-control font-monospace" id="head_code" name="head_code" rows="6"
                                        placeholder="<script>...</script> or <meta ...>">{{ old('head_code', $settings->head_code) }}</textarea>
                                    <div class="form-text">Code to be inserted before the closing &lt;/head&gt; tag. Useful
                                        for Google Analytics, Facebook Pixel, verification tags, etc.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="body_code" class="form-label">Body Code (End of &lt;body&gt;)</label>
                                    <textarea class="form-control font-monospace" id="body_code" name="body_code" rows="6"
                                        placeholder="<script>...</script>">{{ old('body_code', $settings->body_code) }}</textarea>
                                    <div class="form-text">Code to be inserted before the closing &lt;/body&gt; tag. Useful
                                        for chat widgets, tracking scripts, etc.</div>
                                </div>
                            </div>

                            <!-- Sitemap Tab -->
                            <div class="tab-pane fade" id="sitemap" role="tabpanel" aria-labelledby="sitemap-tab">
                                <div class="mb-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="sitemap_enabled"
                                            name="sitemap_enabled" value="1" {{ $settings->sitemap_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="sitemap_enabled">Enable
                                            Sitemap.xml</label>
                                    </div>
                                    <div class="form-text">If disabled, /sitemap.xml will return a 404 error.</div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h6 class="card-title">Content to Include</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="sitemap_include_products" name="sitemap_include_products"
                                                        value="1" {{ $settings->sitemap_include_products ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                        for="sitemap_include_products">Products</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" checked disabled>
                                                    <label class="form-check-label text-muted">Static Pages (Always
                                                        included)</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="sitemap_frequency" class="form-label">Default Frequency</label>
                                        <select class="form-select" id="sitemap_frequency" name="sitemap_frequency">
                                            <option value="daily" {{ $settings->sitemap_frequency == 'daily' ? 'selected' : '' }}>Daily</option>
                                            <option value="weekly" {{ $settings->sitemap_frequency == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                            <option value="monthly" {{ $settings->sitemap_frequency == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="sitemap_priority" class="form-label">Default Priority (0.1 -
                                            1.0)</label>
                                        <input type="number" step="0.1" min="0.1" max="1.0" class="form-control"
                                            id="sitemap_priority" name="sitemap_priority"
                                            value="{{ $settings->sitemap_priority ?? 0.8 }}">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-outline-info">
                                        <i class="fas fa-external-link-alt me-1"></i> View Live Sitemap
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-3 mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection