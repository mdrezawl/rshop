@extends('layouts.admin')

@section('admin-title', 'General Settings')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-building me-2"></i>Company Information</div>
                        <a href="{{ route('admin.settings.mail') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-envelope me-1"></i> Mail
                        </a>
                        <a href="{{ route('admin.settings.footer') }}" class="btn btn-sm btn-outline-secondary ms-2">
                            <i class="fas fa-columns me-1"></i> Footer
                        </a>
                        <a href="{{ route('admin.settings.contact') }}" class="btn btn-sm btn-outline-info ms-2">
                            <i class="fas fa-address-book me-1"></i> Contact Info
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control"
                                    value="{{ old('company_name', $settings->company_name) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Site Logo</label>
                                @if($settings->logo)
                                    <div class="mb-2 logo-preview-container">
                                        <img src="{{ asset('storage/' . $settings->logo) }}" alt="Current Logo"
                                            class="img-thumbnail" style="max-height: 80px; padding: 8px; background: white;">

                                        <button type="button" class="btn btn-sm btn-danger ms-2" onclick="confirmRemoveLogo()">
                                            <i class="fas fa-trash me-1"></i> Remove
                                        </button>
                                    </div>
                                @else
                                    <div class="mb-2">
                                        <div class="alert alert-info py-2">
                                            <i class="fas fa-info-circle me-1"></i> No logo uploaded. Site will display
                                            "{{ $settings->company_name }}" as text.
                                        </div>
                                    </div>
                                @endif
                                <input type="file" name="logo" class="form-control" accept="image/*" id="logoInput">
                                <input type="hidden" name="logo_base64" id="logoBase64">
                                <small class="text-muted">Recommended: PNG or SVG format, max 2MB</small>
                                <div id="croppedPreview" class="mt-2" style="display:none;">
                                    <p class="mb-1 small fw-bold">New Logo Preview:</p>
                                    <img src="" style="max-height: 50px; border: 1px dashed #ccc; padding: 4px;">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Contact Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $settings->email) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $settings->phone) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-money-bill-wave me-2"></i>Currency Settings
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                                <select name="currency_symbol" class="form-select" required>
                                    <option value="$" {{ old('currency_symbol', $settings->currency_symbol) == '$' ? 'selected' : '' }}>Dollar ({{ $currentCurrency ?? '$' }})</option>
                                    <option value="৳" {{ old('currency_symbol', $settings->currency_symbol) == '৳' ? 'selected' : '' }}>Taka (৳)</option>
                                    <option value="€" {{ old('currency_symbol', $settings->currency_symbol) == '€' ? 'selected' : '' }}>Euro (€)</option>
                                    <option value="£" {{ old('currency_symbol', $settings->currency_symbol) == '£' ? 'selected' : '' }}>Pound (£)</option>
                                    <option value="AED" {{ old('currency_symbol', $settings->currency_symbol) == 'AED' ? 'selected' : '' }}>Dirham (AED)</option>
                                    <option value="₹" {{ old('currency_symbol', $settings->currency_symbol) == '₹' ? 'selected' : '' }}>Rupee (₹)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Currency Code <span class="text-danger">*</span></label>
                                <select name="currency_code" class="form-select" required>
                                    <option value="USD" {{ old('currency_code', $settings->currency_code) == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                    <option value="BDT" {{ old('currency_code', $settings->currency_code) == 'BDT' ? 'selected' : '' }}>BDT - Bangladeshi Taka</option>
                                    <option value="EUR" {{ old('currency_code', $settings->currency_code) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="GBP" {{ old('currency_code', $settings->currency_code) == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                    <option value="AED" {{ old('currency_code', $settings->currency_code) == 'AED' ? 'selected' : '' }}>AED - UAE Dirham</option>
                                    <option value="INR" {{ old('currency_code', $settings->currency_code) == 'INR' ? 'selected' : '' }}>INR - Indian Rupee</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-store me-2"></i>Seller Configuration
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="global_commission_enabled"
                                id="global_commission_enabled" {{ old('global_commission_enabled', $settings->global_commission_enabled) ? 'checked' : '' }}>
                            <label class="form-check-label" for="global_commission_enabled">Enable Global Commission</label>
                            <div class="form-text">If enabled, this commission rate will be applied to all sellers unless
                                overridden individually.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Global Commission Rate (%)</label>
                            <div class="input-group" style="max-width: 250px;">
                                <input type="number" step="0.01" min="0" max="100" name="default_commission_rate"
                                    class="form-control"
                                    value="{{ old('default_commission_rate', $settings->default_commission_rate) }}">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-share-alt me-2"></i>Social Media Links
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="fab fa-facebook text-primary me-1"></i> Facebook
                                    URL</label>
                                <input type="url" name="facebook_url" class="form-control"
                                    value="{{ old('facebook_url', $settings->facebook_url) }}"
                                    placeholder="https://facebook.com/your-page">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fab fa-instagram text-danger me-1"></i> Instagram
                                    URL</label>
                                <input type="url" name="instagram_url" class="form-control"
                                    value="{{ old('instagram_url', $settings->instagram_url) }}"
                                    placeholder="https://instagram.com/your-handle">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fab fa-linkedin text-info me-1"></i> LinkedIn
                                    URL</label>
                                <input type="url" name="linkedin_url" class="form-control"
                                    value="{{ old('linkedin_url', $settings->linkedin_url) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fab fa-youtube text-danger me-1"></i> YouTube
                                    URL</label>
                                <input type="url" name="youtube_url" class="form-control"
                                    value="{{ old('youtube_url', $settings->youtube_url) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fab fa-tiktok text-dark me-1"></i> TikTok URL</label>
                                <input type="url" name="tiktok_url" class="form-control"
                                    value="{{ old('tiktok_url', $settings->tiktok_url) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fab fa-twitter text-info me-1"></i> Twitter / X
                                    URL</label>
                                <input type="url" name="twitter_url" class="form-control"
                                    value="{{ old('twitter_url', $settings->twitter_url) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-line me-2"></i>Analytics & Tracking
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Facebook Pixel ID</label>
                                <input type="text" name="facebook_pixel_id" class="form-control"
                                    value="{{ old('facebook_pixel_id', $settings->facebook_pixel_id) }}"
                                    placeholder="e.g. 123456789012345">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Google Analytics Property ID</label>
                                <input type="text" name="ga_property_id" class="form-control"
                                    value="{{ old('ga_property_id', $settings->ga_property_id) }}"
                                    placeholder="e.g. G-XXXXXXXXXX">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Service Account JSON (Google Analytics API)</label>
                                <textarea name="ga_service_account_json" class="form-control font-monospace small" rows="5"
                                    placeholder="{ ... }">{{ old('ga_service_account_json', $settings->ga_service_account_json) }}</textarea>
                                <div class="form-text">Paste the full JSON content of your Google Cloud Service Account Key
                                    here.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- App Settings Card -->
                <div class="card mb-4" id="appSettingsInfo">
                    <div class="card-header">
                        <i class="fas fa-mobile-alt me-2"></i>Mobile App Settings
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Android Min Version</label>
                                <input type="text" name="android_min_version" class="form-control" placeholder="1.0.0"
                                    value="{{ $settings->android_min_version ?? '1.0.0' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">iOS Min Version</label>
                                <input type="text" name="ios_min_version" class="form-control" placeholder="1.0.0"
                                    value="{{ $settings->ios_min_version ?? '1.0.0' }}">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="app_maintenance_mode" id="appMain"
                                        {{ ($settings->app_maintenance_mode ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="appMain">App Maintenance Mode (Show clean "Under
                                        Maintenance" screen in App)</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr>
                                <h6>Developer Connection Info</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">API Endpoint</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" value="{{ url('/api') }}" readonly>
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="navigator.clipboard.writeText('{{ url('/api') }}')"><i
                                            class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">App Secret Key</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" value="{{ config('app.key') }}" readonly>
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="navigator.clipboard.writeText('{{ config('app.key') }}')"><i
                                            class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <a href="{{ route('api.app.settings') }}" target="_blank"
                                    class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-code me-1"></i> Test API Connection (JSON)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-5">
                    <button type="submit" class="btn btn-primary px-5 btn-lg">
                        <i class="fas fa-save me-2"></i>Save Configuration
                    </button>
                </div>

            </form>
        </div>
    </div>

    <form id="removeLogoForm" action="{{ route('admin.settings.remove-logo') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="modal fade" id="cropModal" tabindex="-1" aria-labelledby="cropModalLabel" aria-hidden="true"
        data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cropModalLabel">Crop Logo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="img-container" style="max-height: 500px; background-color: #f8f9fa;">
                        <img id="image-to-crop" src="" alt="Picture" style="display: block; max-width: 100%;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="cropButton">
                        <i class="fas fa-crop-alt me-1"></i> Crop & Set Logo
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('admin-styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
    <style>
        .img-container img {
            max-width: 100%;
        }
    </style>
@endpush

@push('admin-scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <script>
        function confirmRemoveLogo() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to remove the site logo.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('removeLogoForm').submit();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const image = document.getElementById('image-to-crop');
            const input = document.getElementById('logoInput');
            const modalElement = document.getElementById('cropModal');
            const modal = new bootstrap.Modal(modalElement);
            const previewBox = document.getElementById('croppedPreview');
            const previewImg = previewBox.querySelector('img');
            const hiddenInput = document.getElementById('logoBase64');
            let cropper;

            // When user selects a file, show the modal
            input.addEventListener('change', function (e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    const file = files[0];

                    // Basic validation for image type
                    if (!file.type.startsWith('image/')) {
                        alert('Please select an image file.');
                        input.value = '';
                        return;
                    }

                    if (URL) {
                        image.src = URL.createObjectURL(file);
                        modal.show();
                    }
                }
            });

            // Init Cropper when modal is shown
            modalElement.addEventListener('shown.bs.modal', function () {
                cropper = new Cropper(image, {
                    viewMode: 1,
                    autoCropArea: 0.8,
                    responsive: true,
                });
            });

            // Destroy Cropper when modal is hidden
            modalElement.addEventListener('hidden.bs.modal', function () {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                // If the user cancelled without cropping (i.e. hiddenInput is empty or unchanged), 
                // we might want to clear the file input so they can re-select the same file if they want.
                // But if they just closed it, maybe they changed their mind. 
                // However, we rely on the crop button to set the data.
                if (!hiddenInput.value) {
                    input.value = '';
                }
            });

            // Handle Crop Button
            document.getElementById('cropButton').addEventListener('click', function () {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        // Optional: limit max width/height if needed, e.g.
                        // maxWidth: 1024,
                        // maxHeight: 1024,
                    });

                    // Get base64
                    const base64 = canvas.toDataURL('image/png');
                    hiddenInput.value = base64;

                    // Show local preview
                    previewImg.src = base64;
                    previewBox.style.display = 'block';

                    modal.hide();
                }
            });
        });
    </script>
@endpush