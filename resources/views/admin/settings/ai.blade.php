@extends('layouts.admin')

@section('admin-title', 'AI Engine Configuration')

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
                <a href="{{ route('admin.settings.edit') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-cog me-2"></i> General
                </a>
                <a href="{{ route('admin.settings.header') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-heading me-2"></i> Header
                </a>
                <a href="{{ route('admin.settings.footer') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-columns me-2"></i> Footer
                </a>
                <a href="{{ route('admin.settings.style') }}" class="nav-btn btn text-success">
                    <i class="fas fa-paint-brush me-2"></i> Style & AI
                </a>
                <a href="{{ route('admin.settings.mail') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-envelope me-2"></i> Mail
                </a>
                <a href="{{ route('admin.settings.contact') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-address-book me-2"></i> Contact
                </a>
                <a href="{{ route('admin.settings.ai') }}" class="nav-btn btn active">
                    <i class="fas fa-robot me-2"></i> AI API
                </a>
            </div>

            <form action="{{ route('admin.settings.ai.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="premium-card card mb-4">
                            <div class="card-header">
                                <i class="fas fa-key me-2 text-warning"></i>API Credentials
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Primary AI Provider</label>
                                    <select name="default_ai_provider" class="form-select">
                                        <option value="openai" {{ $settings->default_ai_provider == 'openai' ? 'selected' : '' }}>OpenAI (ChatGPT)</option>
                                        <option value="openrouter" {{ $settings->default_ai_provider == 'openrouter' ? 'selected' : '' }}>OpenRouter (Claude, Llama, etc.)</option>
                                    </select>
                                </div>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">OpenAI API Key</label>
                                        <input type="password" name="openai_api_key" class="form-control" value="{{ $settings->openai_api_key }}" placeholder="sk-...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">OpenRouter API Key</label>
                                        <input type="password" name="openrouter_api_key" class="form-control" value="{{ $settings->openrouter_api_key }}" placeholder="sk-or-...">
                                    </div>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label fw-bold">Preferred Model</label>
                                    <input type="text" name="ai_model" class="form-control" value="{{ $settings->ai_model }}" placeholder="gpt-4o-mini">
                                </div>
                            </div>
                        </div>

                        <div class="premium-card card mb-4">
                            <div class="card-header">
                                <i class="fas fa-brain me-2 text-primary"></i>AI Behavior & Training
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-0">
                                    <label class="form-label fw-bold">Global System Instruction</label>
                                    <textarea name="ai_instruction" class="form-control" rows="6">{{ $settings->ai_instruction }}</textarea>
                                    <p class="text-muted small mt-2 mb-0">These instructions are sent to the AI in the background for every request to maintain consistency.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="premium-card card border-0" style="background: linear-gradient(135deg, #fefce8 0%, #ffffff 100%); border: 1px solid #fef08a !important;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3 d-flex align-items-center"><i class="fas fa-bolt me-2 text-warning"></i>Powering Features</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2 small"><i class="fas fa-check-circle text-success me-2"></i>AI Page Writing</li>
                                    <li class="mb-2 small"><i class="fas fa-check-circle text-success me-2"></i>Product Descriptions</li>
                                    <li class="mb-2 small"><i class="fas fa-check-circle text-success me-2"></i>Style Magic Commands</li>
                                    <li class="small"><i class="fas fa-check-circle text-success me-2"></i>SEO Meta Generation</li>
                                </ul>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-dark btn-lg" style="border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                <i class="fas fa-save me-2"></i>Save AI Settings
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
