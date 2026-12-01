@extends('layouts.admin')

@section('admin-title', 'Contact Configuration')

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
                <a href="{{ route('admin.settings.footer') }}" class="nav-btn btn">
                    <i class="fas fa-columns me-2"></i> Footer
                </a>
                <a href="{{ route('admin.settings.style') }}" class="nav-btn btn text-success">
                    <i class="fas fa-paint-brush me-2"></i> Style & AI
                </a>
                <a href="{{ route('admin.settings.mail') }}" class="nav-btn btn">
                    <i class="fas fa-envelope me-2"></i> Mail
                </a>
                <a href="{{ route('admin.settings.contact') }}" class="nav-btn btn active">
                    <i class="fas fa-address-book me-2"></i> Contact
                </a>
                <a href="{{ route('admin.settings.ai') }}" class="nav-btn btn text-warning">
                    <i class="fas fa-robot me-2"></i> AI API
                </a>
            </div>

            <form action="{{ route('admin.settings.contact.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-7">
                        <div class="premium-card card mb-4">
                            <div class="card-header">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Public Contact Info
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Support Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $settings->email }}" placeholder="support@brand.com">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="{{ $settings->phone }}" placeholder="+1 234 567 890">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Store Address</label>
                                    <textarea name="address" class="form-control" rows="3">{{ $settings->address }}</textarea>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label fw-bold">Business Hours</label>
                                    <textarea name="working_hours" class="form-control" rows="2">{{ $settings->working_hours }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="premium-card card mb-4">
                            <div class="card-header">
                                <i class="fas fa-map-marked-alt me-2 text-success"></i>Map Integration
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Google Maps Embed URL</label>
                                    <input type="text" name="map_iframe" class="form-control" value="{{ $settings->map_iframe }}" placeholder="https://www.google.com/maps/embed?pb=...">
                                    <p class="text-muted small mt-2">Paste the 'src' value from the Google Maps share/embed iframe tag.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" style="border-radius: 12px; box-shadow: 0 4px 15px var(--modern-accent-glow);">
                                <i class="fas fa-save me-2"></i>Save Contact Settings
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection