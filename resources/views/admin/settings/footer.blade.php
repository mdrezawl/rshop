@extends('layouts.admin')

@section('admin-title', 'Footer Configuration')

@push('admin-styles')
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
        --modern-accent: #6366f1;
        --modern-accent-glow: rgba(99, 102, 241, 0.4);
    }

    .settings-nav-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
    }

    .nav-btn {
        padding: 0.6rem 1.2rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-weight: 500;
        border: 1px solid transparent;
        color: #1e293b;
    }

    .nav-btn:hover {
        transform: translateY(-2px);
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        color: var(--modern-accent);
    }

    .nav-btn.active {
        background: var(--modern-accent);
        color: white !important;
        box-shadow: 0 4px 15px var(--modern-accent-glow);
    }

    .premium-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .premium-card .card-header {
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: #334155;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: var(--modern-accent);
        box-shadow: 0 0 0 4px var(--modern-accent-glow);
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="settings-nav-card p-2 d-flex flex-wrap gap-2 justify-content-center mb-5">
                <a href="{{ route('admin.settings.edit') }}" class="nav-btn btn">
                    <i class="fas fa-cog me-2"></i> General
                </a>
                <a href="{{ route('admin.settings.header') }}" class="nav-btn btn">
                    <i class="fas fa-heading me-2"></i> Header
                </a>
                <a href="{{ route('admin.settings.footer') }}" class="nav-btn btn active">
                    <i class="fas fa-columns me-2"></i> Footer
                </a>
                <a href="{{ route('admin.settings.style') }}" class="nav-btn btn text-success">
                    <i class="fas fa-paint-brush me-2"></i> Style & AI
                </a>
                <a href="{{ route('admin.settings.custom-code') }}" class="nav-btn btn">
                    <i class="fas fa-code me-2"></i> Custom Code
                </a>
                <a href="{{ route('admin.settings.mail') }}" class="nav-btn btn">
                    <i class="fas fa-envelope me-2"></i> Mail
                </a>
                <a href="{{ route('admin.settings.contact') }}" class="nav-btn btn">
                    <i class="fas fa-address-book me-2"></i> Contact
                </a>
                <a href="{{ route('admin.settings.ai') }}" class="nav-btn btn text-warning">
                    <i class="fas fa-robot me-2"></i> AI API
                </a>
            </div>

            <form action="{{ route('admin.settings.footer.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- About Section -->
                <div class="premium-card card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2 text-primary"></i>About Column (Column 1)</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Title</label>
                            <input type="text" name="footer_about_title" class="form-control"
                                value="{{ old('footer_about_title', $settings->footer_about_title ?? 'About ' . config('app.name')) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="footer_about_description" class="form-control"
                                rows="3">{{ old('footer_about_description', $settings->footer_about_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Links Column 1 -->
                <div class="premium-card card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-link me-2 text-success"></i>Links Column 2 (Customer Service)</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Column Title</label>
                            <input type="text" name="footer_col1_title" class="form-control"
                                value="{{ old('footer_col1_title', $settings->footer_col1_title ?? 'Customer Service') }}">
                        </div>

                        <label class="form-label fw-bold mb-3">Links</label>
                        <div id="col1-links-container">
                            @php
                                $col1Links = $settings->footer_col1_links ?? [];
                                if (empty($col1Links)) {
                                    $col1Links = [['label' => 'Help Center', 'url' => '#'], ['label' => 'Contact Us', 'url' => '#']];
                                }
                            @endphp

                            @foreach($col1Links as $index => $link)
                                <div class="row g-2 mb-2 link-row">
                                    <div class="col-md-5">
                                        <input type="text" name="footer_col1_links[{{ $index }}][label]" class="form-control"
                                            placeholder="Link Label" value="{{ $link['label'] ?? '' }}">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="footer_col1_links[{{ $index }}][url]" class="form-control"
                                            placeholder="Link URL" value="{{ $link['url'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 h-100" onclick="removeLink(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="button" class="btn btn-outline-primary" onclick="addLink('col1')">
                                <i class="fas fa-plus me-1"></i> Add Link
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Links Column 2 -->
                <div class="premium-card card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-link me-2 text-info"></i>Links Column 3 (Quick Links)</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Column Title</label>
                            <input type="text" name="footer_col2_title" class="form-control"
                                value="{{ old('footer_col2_title', $settings->footer_col2_title ?? 'Quick Links') }}">
                        </div>

                        <label class="form-label fw-bold mb-3">Links</label>
                        <div id="col2-links-container">
                            @php
                                $col2Links = $settings->footer_col2_links ?? [];
                                if (empty($col2Links)) {
                                    $col2Links = [['label' => 'About Us', 'url' => '#'], ['label' => 'Seller Center', 'url' => '#']];
                                }
                            @endphp

                            @foreach($col2Links as $index => $link)
                                <div class="row g-2 mb-2 link-row">
                                    <div class="col-md-5">
                                        <input type="text" name="footer_col2_links[{{ $index }}][label]" class="form-control"
                                            placeholder="Link Label" value="{{ $link['label'] ?? '' }}">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="footer_col2_links[{{ $index }}][url]" class="form-control"
                                            placeholder="Link URL" value="{{ $link['url'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 h-100" onclick="removeLink(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="button" class="btn btn-outline-primary" onclick="addLink('col2')">
                                <i class="fas fa-plus me-1"></i> Add Link
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bottom Section -->
                <div class="premium-card card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-copyright me-2 text-warning"></i>Footer Bottom</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Copyright Text</label>
                            <input type="text" name="footer_copyright_text" class="form-control"
                                value="{{ old('footer_copyright_text', $settings->footer_copyright_text) }}"
                                placeholder="&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.">
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold">Payment Methods Image</label>
                            <input type="file" name="footer_payment_image" class="form-control" accept="image/*" id="paymentImageInput">
                            @if($settings->footer_payment_image)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/' . $settings->footer_payment_image) }}" class="img-fluid rounded border p-2 bg-white" style="max-height: 40px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-5">
                    <button type="submit" class="btn btn-primary btn-lg px-5" style="border-radius: 12px; box-shadow: 0 4px 15px var(--modern-accent-glow);">
                        <i class="fas fa-save me-2"></i>Save Footer Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('admin-scripts')
<script>
    function addLink(colPrefix) {
        const container = document.getElementById(colPrefix + '-links-container');
        const count = container.querySelectorAll('.link-row').length;

        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 link-row';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="footer_${colPrefix}_links[${count}][label]" class="form-control" placeholder="Link Label">
            </div>
            <div class="col-md-5">
                <input type="text" name="footer_${colPrefix}_links[${count}][url]" class="form-control" placeholder="Link URL">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger w-100 h-100" onclick="removeLink(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeLink(btn) {
        btn.closest('.link-row').remove();
    }
</script>
@endpush