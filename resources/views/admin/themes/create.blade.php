@extends('layouts.admin')

@section('admin-title', 'Create Theme Manually')

@section('admin-content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">
                <i class="fas fa-plus-circle text-primary me-2"></i>Create New Theme
            </h3>
            <p class="text-muted small mb-0">Design and register a custom theme manually with custom colors, typography, and layout.</p>
        </div>
        <a href="{{ route('admin.themes.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Themes
        </a>
    </div>

    <form action="{{ route('admin.themes.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Core Information -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">1. Theme Identity & Archetype</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Theme Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Minimalist Agency Clean" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Website Archetype <span class="text-danger">*</span></label>
                                <select name="archetype" class="form-select" required>
                                    <option value="ecommerce">E-Commerce Store (Products & Cart)</option>
                                    <option value="business" selected>Business / Corporate Agency (Services & Leads)</option>
                                    <option value="blog">Blog & Publication Magazine (Articles)</option>
                                    <option value="custom">Custom Vertical (Real Estate, LMS, Portals)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Brief summary of this theme..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Author</label>
                                <input type="text" name="author" class="form-control" value="{{ auth('admin')->user()->name ?? 'Administrator' }}">
                            </div>
                            <div class="col-md-6 d-flex align-items-center mt-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="activate_immediately" value="1" id="activateImmediately">
                                    <label class="form-check-label fw-semibold" for="activateImmediately">
                                        Activate on site immediately upon creation
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom CSS & JS -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">2. Custom CSS & Styles</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Custom CSS Rules</label>
                            <textarea name="custom_css" class="form-control font-monospace small" rows="7" placeholder=".hero-banner { border-radius: 20px; }"></textarea>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Custom JavaScript (Optional)</label>
                            <textarea name="custom_js" class="form-control font-monospace small" rows="4" placeholder="// Custom scripts"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Column: Color Palette & Typography -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">3. Color Palette</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Primary Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="primaryColorPicker" value="#4f46e5" onchange="document.getElementById('primaryColorHex').value = this.value">
                                <input type="text" name="primary_color" id="primaryColorHex" class="form-control font-monospace" value="#4f46e5">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Secondary Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="secondaryColorPicker" value="#06b6d4" onchange="document.getElementById('secondaryColorHex').value = this.value">
                                <input type="text" name="secondary_color" id="secondaryColorHex" class="form-control font-monospace" value="#06b6d4">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Background Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="bgColorPicker" value="#f8fafc" onchange="document.getElementById('bgColorHex').value = this.value">
                                <input type="text" name="bg_color" id="bgColorHex" class="form-control font-monospace" value="#f8fafc">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Text Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="textColorPicker" value="#0f172a" onchange="document.getElementById('textColorHex').value = this.value">
                                <input type="text" name="text_color" id="textColorHex" class="form-control font-monospace" value="#0f172a">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">4. Typography</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Heading Font</label>
                            <select name="heading_font" class="form-select">
                                <option value="'Outfit', sans-serif" selected>Outfit (Modern & Clean)</option>
                                <option value="'Inter', sans-serif">Inter (Neutral & Standard)</option>
                                <option value="'Plus Jakarta Sans', sans-serif">Plus Jakarta Sans (Tech)</option>
                                <option value="'Playfair Display', Georgia, serif">Playfair Display (Luxury Serif)</option>
                                <option value="'Georgia', serif">Georgia (Editorial & News)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Body Font</label>
                            <select name="body_font" class="form-select">
                                <option value="'Inter', sans-serif" selected>Inter</option>
                                <option value="'Outfit', sans-serif">Outfit</option>
                                <option value="'Roboto', sans-serif">Roboto</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm rounded-3">
                    <i class="fas fa-check-circle me-1"></i> Save & Register Theme
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
