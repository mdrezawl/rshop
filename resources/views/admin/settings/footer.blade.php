@extends('layouts.admin')

@section('admin-title', 'Footer Configuration')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <form action="{{ route('admin.settings.footer.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- About Section -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">About Column (Column 1)</h5>
                        <a href="{{ route('admin.settings.edit') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Settings
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="footer_about_title" class="form-control"
                                value="{{ old('footer_about_title', $settings->footer_about_title ?? 'About ' . config('app.name')) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="footer_about_description" class="form-control"
                                rows="3">{{ old('footer_about_description', $settings->footer_about_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Links Column 1 -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Links Column 2 (e.g. Customer Service)</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Column Title</label>
                            <input type="text" name="footer_col1_title" class="form-control"
                                value="{{ old('footer_col1_title', $settings->footer_col1_title ?? 'Customer Service') }}">
                        </div>

                        <label class="form-label">Links</label>
                        <div id="col1-links-container">
                            @php
                                $col1Links = $settings->footer_col1_links ?? [];
                                if (empty($col1Links)) {
                                    $col1Links = [
                                        ['label' => 'Help Center', 'url' => route('help-center')],
                                        ['label' => 'Track Order', 'url' => route('track-order')],
                                        ['label' => 'Returns & Refunds', 'url' => route('help-center.category', 'returns')],
                                        ['label' => 'Contact Us', 'url' => route('contact')],
                                    ];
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
                                            placeholder="Link URL (start with http:// or /)" value="{{ $link['url'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 remove-link-btn"
                                            onclick="removeLink(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary h-100 d-flex align-items-center"
                                onclick="addLink('col1')">
                                <i class="fas fa-plus me-1"></i> Add Custom Link
                            </button>
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <select class="form-select" id="pageSelect-col1">
                                    <option value="">-- Add a Footer Page --</option>
                                    @foreach(\App\Models\Page::where('is_active', true)->get() as $p)
                                        <option
                                            value="{{ $p->slug == 'help-center' ? route('help-center') : ($p->slug == 'track-order' ? route('track-order') : ($p->slug == 'returns-refunds' ? route('help-center.category', 'returns') : ($p->slug == 'contact' ? route('contact') : url($p->slug)))) }}"
                                            data-title="{{ $p->title }}">{{ $p->title }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-success"
                                    onclick="addPageLink('col1')">Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Links Column 2 -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Links Column 3 (e.g. Quick Links)</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Column Title</label>
                            <input type="text" name="footer_col2_title" class="form-control"
                                value="{{ old('footer_col2_title', $settings->footer_col2_title ?? 'Quick Links') }}">
                        </div>

                        <label class="form-label">Links</label>
                        <div id="col2-links-container">
                            @php
                                $col2Links = $settings->footer_col2_links ?? [];
                                if (empty($col2Links)) {
                                    $col2Links = [
                                        ['label' => 'About Us', 'url' => route('page.show', 'about')],
                                        ['label' => 'Sell on ' . config('app.name'), 'url' => route('seller.register')],
                                        ['label' => 'Seller Login', 'url' => route('seller.login')],
                                        ['label' => 'Affiliate Program', 'url' => route('affiliate.register')],
                                    ];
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
                                        <button type="button" class="btn btn-outline-danger w-100 remove-link-btn"
                                            onclick="removeLink(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary h-100 d-flex align-items-center"
                                onclick="addLink('col2')">
                                <i class="fas fa-plus me-1"></i> Add Custom Link
                            </button>
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <select class="form-select" id="pageSelect-col2">
                                    <option value="">-- Add a Footer Page --</option>
                                    @foreach(\App\Models\Page::where('is_active', true)->get() as $p)
                                        <option
                                            value="{{ $p->slug == 'help-center' ? route('help-center') : ($p->slug == 'track-order' ? route('track-order') : ($p->slug == 'returns-refunds' ? route('help-center.category', 'returns') : ($p->slug == 'contact' ? route('contact') : url($p->slug)))) }}"
                                            data-title="{{ $p->title }}">{{ $p->title }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-success"
                                    onclick="addPageLink('col2')">Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Newsletter & Copyright -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Newsletter & Footer Bottom</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Newsletter Title</label>
                            <input type="text" name="footer_newsletter_title" class="form-control"
                                value="{{ old('footer_newsletter_title', $settings->footer_newsletter_title ?? 'Newsletter') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Newsletter Text</label>
                            <textarea name="footer_newsletter_text" class="form-control"
                                rows="2">{{ old('footer_newsletter_text', $settings->footer_newsletter_text) }}</textarea>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Payment Methods Image</label>
                            <input type="file" name="footer_payment_image" class="form-control" accept="image/*" id="paymentImageInput">
                            <div id="paymentImagePreviewContainer" class="mt-2" style="display: none;">
                                <p class="mb-1 text-muted small">New Image Preview:</p>
                                <img src="" id="paymentImagePreview" class="img-fluid" style="max-height: 50px; border: 1px dashed #ccc; padding: 4px;">
                            </div>
                            @if($settings->footer_payment_image)
                                <div class="mt-2">
                                    <p class="mb-1 text-muted small">Current Image:</p>
                                    <img src="{{ asset('storage/' . $settings->footer_payment_image) }}" alt="Payment Methods"
                                        class="img-fluid" style="max-height: 50px;">
                                </div>
                            @endif
                            <small class="text-muted">Upload an image to display under "We Accept" (replaces icons).
                                Recommended height: 30-50px.</small>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Copyright Text</label>
                            <input type="text" name="footer_copyright_text" class="form-control"
                                value="{{ old('footer_copyright_text', $settings->footer_copyright_text) }}"
                                placeholder="&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.">
                            <small class="text-muted">Currently displays: &copy; {{ date('Y') }} {{ config('app.name') }}
                                Marketplace. All rights reserved. (if left blank)</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-5">
                    <button type="submit" class="btn btn-primary px-5 btn-lg">
                        <i class="fas fa-save me-2"></i>Save Footer Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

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
                                                                                        <button type="button" class="btn btn-outline-danger w-100 remove-link-btn" onclick="removeLink(this)">
                                                                                            <i class="fas fa-trash"></i>
                                                                                        </button>
                                                                                    </div>
                                                                                `;
                container.appendChild(row);
            }

            function addPageLink(colPrefix) {
                const select = document.getElementById('pageSelect-' + colPrefix);
                const selectedOption = select.options[select.selectedIndex];
                if (!selectedOption.value) {
                    alert('Please select a page first');
                    return;
                }

                const url = selectedOption.value;
                const label = selectedOption.getAttribute('data-title');

                const container = document.getElementById(colPrefix + '-links-container');
                const count = container.querySelectorAll('.link-row').length;

                const row = document.createElement('div');
                row.className = 'row g-2 mb-2 link-row';
                row.innerHTML = `
                                    <div class="col-md-5">
                                        <input type="text" name="footer_${colPrefix}_links[${count}][label]" class="form-control" placeholder="Link Label" value="${label}">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="footer_${colPrefix}_links[${count}][url]" class="form-control" placeholder="Link URL" value="${url}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 remove-link-btn" onclick="removeLink(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                `;
                container.appendChild(row);
                select.value = ''; // Reset dropdown
            }

            function removeLink(btn) {
                const row = btn.closest('.link-row');
                row.remove();
                // Index re-ordering is not strictly required for PHP array handling but good for cleanliness 
                // if we were validated strict indices. Laravel array validation works fine with missing indices.
            }

            // Image Preview for Payment Methods
            document.getElementById('paymentImageInput').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.getElementById('paymentImagePreview').src = event.target.result;
                        document.getElementById('paymentImagePreviewContainer').style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush
@endsection