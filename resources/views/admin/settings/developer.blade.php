@extends('layouts.admin')

@section('admin-title', 'Developer Settings - Custom Code')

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

    .code-editor-card {
        border-radius: 20px;
        border: none;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        background: #1e1e1e;
    }

    .code-editor-card .card-header {
        background: #252526;
        color: #d4d4d4;
        border-bottom: 1px solid #333;
        padding: 0.75rem 1.25rem;
        font-family: 'Inter', sans-serif;
    }

    .code-textarea {
        background: #1e1e1e;
        color: #ce9178; /* String color in VS Code */
        font-family: 'Fira Code', 'Monaco', 'Consolas', monospace;
        border: none;
        padding: 1.5rem;
        line-height: 1.6;
        font-size: 0.9rem;
        width: 100%;
        min-height: 200px;
        resize: vertical;
    }

    .code-textarea:focus {
        outline: none;
        box-shadow: none;
    }

    .editor-label {
        color: #569cd6; /* Keyword color */
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
    }

    .warning-box {
        background: #fffbeb;
        border-left: 4px solid #f59e0b;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <!-- Navigation -->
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
                <a href="{{ route('admin.settings.style') }}" class="nav-btn btn">
                    <i class="fas fa-paint-brush me-2"></i> Style & AI
                </a>
                <a href="{{ route('admin.settings.custom-code') }}" class="nav-btn btn active">
                    <i class="fas fa-code me-2"></i> Custom Code
                </a>
                <a href="{{ route('admin.settings.mail') }}" class="nav-btn btn">
                    <i class="fas fa-envelope me-2"></i> Mail
                </a>
                <a href="{{ route('admin.settings.ai') }}" class="nav-btn btn">
                    <i class="fas fa-robot me-2"></i> AI API
                </a>
            </div>

            <div class="warning-box">
                <h6 class="fw-bold text-warning-emphasis mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Warning: Advanced Feature</h6>
                <p class="small text-muted mb-0">Adding incorrect code here can break your website. Use this area for tracking scripts (Google Analytics, Facebook Pixel), custom meta tags, or small JavaScript snippets. For PHP logic, please edit the theme files directly.</p>
            </div>

            <form action="{{ route('admin.settings.custom-code.update') }}" method="POST">
                @csrf
                
                <div class="row g-4">
                    <div class="col-12">
                        <div class="code-editor-card card border-warning border-1 shadow-lg">
                            <div class="card-header d-flex align-items-center bg-dark text-warning border-warning border-bottom">
                                <i class="fas fa-terminal me-2"></i>
                                <span>Advanced PHP Logic (WordPress functions.php equivalent)</span>
                                <span class="badge bg-warning text-dark ms-auto">Expert Mode</span>
                            </div>
                            <div class="card-body p-0">
                                <textarea name="php_code" class="code-textarea" style="min-height: 400px; color: #9cdcfe;" placeholder="<?php // Add your custom global PHP functions here ?>">{{ $phpCode }}</textarea>
                            </div>
                        </div>
                        <p class="small text-muted mt-2">
                            <i class="fas fa-info-circle me-1"></i> This code is saved to <code>app/custom_functions.php</code> and is automatically included in every request. Use it for custom hooks, global helpers, or middleware logic.
                        </p>
                    </div>

                    <div class="col-12">
                        <div class="code-editor-card card">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-file-code me-2 text-primary"></i>
                                <span>Header Code Snippets (inside &lt;head&gt;)</span>
                            </div>
                            <div class="card-body p-0">
                                <textarea name="head_code" class="code-textarea" placeholder="<!-- Paste your Google Analytics or Meta tags here -->">{{ $settings->head_code }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="code-editor-card card">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-file-code me-2 text-success"></i>
                                <span>Body Code Snippets (after &lt;body&gt; starts)</span>
                            </div>
                            <div class="card-body p-0">
                                <textarea name="body_code" class="code-textarea" placeholder="<!-- Paste your Facebook Pixel NoScript or Header scripts here -->">{{ $settings->body_code }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="code-editor-card card">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-file-code me-2 text-info"></i>
                                <span>Footer Code Snippets (before &lt;/body&gt; ends)</span>
                            </div>
                            <div class="card-body p-0">
                                <textarea name="footer_code" class="code-textarea" placeholder="<!-- Paste your Chat widgets or custom JS here -->">{{ $settings->footer_code }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm" style="border-radius: 12px;">
                        <i class="fas fa-save me-2"></i>Save Code Snippets
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
