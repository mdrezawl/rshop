@extends('layouts.admin')

@section('admin-title', 'Customize Theme: ' . $theme->name)

@section('admin-content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-sliders-h text-primary me-2"></i>Customize: {{ $theme->name }}
                </h3>
                @if($theme->is_active)
                    <span class="badge bg-success-subtle text-success border border-success fw-bold px-2 py-1">Active on Site</span>
                @endif
            </div>
            <p class="text-muted small mb-0">Fine-tune styling, color palette, typography and custom CSS rules.</p>
        </div>
        <div class="d-flex gap-2">
            @if(!$theme->is_active)
                <form action="{{ route('admin.themes.activate', $theme->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-success">
                        <i class="fas fa-check-circle me-1"></i> Make Active
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.themes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Themes
            </a>
        </div>
    </div>

    <form action="{{ route('admin.themes.update', $theme->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Core Details -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">General Settings</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Theme Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $theme->name }}" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Website Archetype</label>
                                <select name="archetype" class="form-select" required>
                                    <option value="ecommerce" {{ $theme->archetype === 'ecommerce' ? 'selected' : '' }}>E-Commerce Store</option>
                                    <option value="business" {{ $theme->archetype === 'business' ? 'selected' : '' }}>Business / Corporate Agency</option>
                                    <option value="blog" {{ $theme->archetype === 'blog' ? 'selected' : '' }}>Blog & Publication</option>
                                    <option value="custom" {{ $theme->archetype === 'custom' ? 'selected' : '' }}>Custom Vertical (Portals)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="2">{{ $theme->description }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom CSS & JS -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">Custom CSS Styles</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Custom CSS Code</label>
                            <textarea name="custom_css" class="form-control font-monospace small" rows="8">{{ $theme->custom_css }}</textarea>
                            <small class="text-muted">You can write bespoke CSS classes and overwrite any frontend component styles.</small>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Custom JavaScript (Optional)</label>
                            <textarea name="custom_js" class="form-control font-monospace small" rows="4">{{ $theme->custom_js }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Color Palette & Typography -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">Color Palette</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Primary Brand Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="primaryColorPicker" value="{{ $theme->colors['primary'] ?? '#4f46e5' }}" onchange="document.getElementById('primaryColorHex').value = this.value">
                                <input type="text" name="primary_color" id="primaryColorHex" class="form-control font-monospace" value="{{ $theme->colors['primary'] ?? '#4f46e5' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Secondary Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="secondaryColorPicker" value="{{ $theme->colors['secondary'] ?? '#06b6d4' }}" onchange="document.getElementById('secondaryColorHex').value = this.value">
                                <input type="text" name="secondary_color" id="secondaryColorHex" class="form-control font-monospace" value="{{ $theme->colors['secondary'] ?? '#06b6d4' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Accent Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="accentColorPicker" value="{{ $theme->colors['accent'] ?? '#f59e0b' }}" onchange="document.getElementById('accentColorHex').value = this.value">
                                <input type="text" name="accent_color" id="accentColorHex" class="form-control font-monospace" value="{{ $theme->colors['accent'] ?? '#f59e0b' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Background Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="bgColorPicker" value="{{ $theme->colors['bg'] ?? '#f8fafc' }}" onchange="document.getElementById('bgColorHex').value = this.value">
                                <input type="text" name="bg_color" id="bgColorHex" class="form-control font-monospace" value="{{ $theme->colors['bg'] ?? '#f8fafc' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Text Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="textColorPicker" value="{{ $theme->colors['text'] ?? '#0f172a' }}" onchange="document.getElementById('textColorHex').value = this.value">
                                <input type="text" name="text_color" id="textColorHex" class="form-control font-monospace" value="{{ $theme->colors['text'] ?? '#0f172a' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Surface/Card Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="surfaceColorPicker" value="{{ $theme->colors['surface'] ?? '#ffffff' }}" onchange="document.getElementById('surfaceColorHex').value = this.value">
                                <input type="text" name="surface_color" id="surfaceColorHex" class="form-control font-monospace" value="{{ $theme->colors['surface'] ?? '#ffffff' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Border Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="borderColorPicker" value="{{ $theme->colors['border'] ?? '#e2e8f0' }}" onchange="document.getElementById('borderColorHex').value = this.value">
                                <input type="text" name="border_color" id="borderColorHex" class="form-control font-monospace" value="{{ $theme->colors['border'] ?? '#e2e8f0' }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-bold mb-0 text-dark">Typography</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Heading Font</label>
                            <input type="text" name="heading_font" class="form-control" value="{{ $theme->typography['heading_font'] ?? '\'Outfit\', sans-serif' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Body Font</label>
                            <input type="text" name="body_font" class="form-control" value="{{ $theme->typography['body_font'] ?? '\'Inter\', sans-serif' }}">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm rounded-3">
                    <i class="fas fa-save me-1"></i> Update Theme
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
