@extends('layouts.admin')

@section('admin-title', 'Themes & AI Studio')

@push('admin-styles')
<style>
    /* ========================================================
       PREMIUM THEME STUDIO STYLING (SAAS GRADE)
       ======================================================== */
    :root {
        --studio-bg: #f8fafc;
        --studio-border: #e2e8f0;
        --studio-card-radius: 18px;
    }

    /* Pulse animation for Live Production */
    @keyframes pulseLive {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    .pulse-dot {
        width: 9px;
        height: 9px;
        background-color: #10b981;
        border-radius: 50%;
        display: inline-block;
        animation: pulseLive 2s infinite;
    }

    /* Active Theme Spotlight Card */
    .spotlight-card {
        background: linear-gradient(135deg, #0b0f19 0%, #111827 50%, #1e1b4b 100%);
        border-radius: 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.35);
    }
    .spotlight-card::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.28) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Mini Desktop Device Mockup Frame inside Spotlight */
    .mockup-frame {
        background: #1e293b;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        overflow: hidden;
        box-shadow: 0 25px 35px -5px rgba(0, 0, 0, 0.5);
    }
    .mockup-header {
        background: #0f172a;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 6px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .mockup-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .mockup-dot.red { background: #ef4444; }
    .mockup-dot.yellow { background: #f59e0b; }
    .mockup-dot.green { background: #10b981; }
    .mockup-address-bar {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 6px;
        padding: 2px 10px;
        font-size: 0.65rem;
        color: rgba(255, 255, 255, 0.6);
        flex-grow: 1;
        margin-left: 8px;
        text-align: center;
        font-family: monospace;
    }

    /* Theme Card (Gallery) */
    .theme-card-saas {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--studio-card-radius);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        position: relative;
    }
    .theme-card-saas:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 22px 35px -8px rgba(15, 23, 42, 0.12), 0 4px 6px -2px rgba(15, 23, 42, 0.04);
    }
    .theme-card-saas.is-active-card {
        border: 2px solid #10b981;
        box-shadow: 0 14px 28px -4px rgba(16, 185, 129, 0.18);
    }

    /* Realistic Mini Preview Window */
    .preview-window {
        background: #f1f5f9;
        height: 180px;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid #e2e8f0;
    }
    .preview-window .browser-top {
        background: #e2e8f0;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .preview-window .browser-circle {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }
    .preview-window .browser-url {
        background: #ffffff;
        border-radius: 4px;
        font-size: 0.6rem;
        padding: 1px 8px;
        color: #64748b;
        margin-left: 6px;
        flex-grow: 1;
        text-align: center;
        font-family: monospace;
    }
    .preview-viewport {
        height: calc(100% - 25px);
        padding: 12px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Hover overlay on preview */
    .preview-hover-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(3px);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        opacity: 0;
        transition: opacity 0.2s ease;
        z-index: 10;
    }
    .theme-card-saas:hover .preview-hover-overlay {
        opacity: 1;
    }

    /* Archetype Pills */
    .archetype-pill {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .pill-ecommerce { background: #e0f2fe; color: #0284c7; }
    .pill-business { background: #f3e8ff; color: #7c3aed; }
    .pill-blog { background: #fef3c7; color: #d97706; }
    .pill-custom { background: #dcfce7; color: #15803d; }

    /* Palette Swatch Dots */
    .swatch-group {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .swatch-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        cursor: pointer;
        transition: transform 0.15s ease;
    }
    .swatch-dot:hover {
        transform: scale(1.3);
    }

    /* Custom AI Glow Button */
    .btn-ai-glow {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(139, 92, 246, 0.35);
        transition: all 0.25s ease;
    }
    .btn-ai-glow:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(139, 92, 246, 0.5);
    }

    /* Toolbar Action Buttons (Bootstrap 5 compatible) */
    .studio-toolbar-btn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        height: 38px;
        padding: 0 12px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        transition: all 0.15s ease;
        text-decoration: none;
    }
    .studio-toolbar-btn:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
        transform: translateY(-1px);
    }

    /* Filter Segmented Control */
    .filter-tabs {
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        display: inline-flex;
        flex-wrap: wrap;
        gap: 3px;
    }
    .filter-tab-btn {
        padding: 6px 12px;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .filter-tab-btn:hover {
        color: #0f172a;
    }
    .filter-tab-btn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    /* Section badges */
    .sec-tag {
        font-size: 0.68rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 2px 8px;
        border-radius: 6px;
        font-weight: 500;
    }

    /* Modal & Toolbar Polish */
    .modal-content-studio {
        border: 0;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.38) !important;
        overflow: hidden;
    }
    .modal-studio-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
        backdrop-filter: blur(6px);
    }
    .ai-switch-box {
        min-height: 38px;
        padding: 6px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        display: flex;
        align-items: center;
    }
    .btn-chip-prompt {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 500;
        padding: 6px 13px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: all 0.15s ease;
    }
    .btn-chip-prompt:hover {
        background: #eef2ff;
        border-color: #6366f1;
        color: #4338ca;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid px-0">

    <!-- ================= 1. HEADER & ACTION TOOLBAR ================= -->
    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                <h3 class="fw-bold mb-0 text-dark">Themes & Universal AI Studio</h3>
                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: rgba(99, 102, 241, 0.1); color: #4f46e5; border: 1px solid rgba(99, 102, 241, 0.25); font-size: 0.72rem;">
                    Universal CMS v2.4
                </span>
            </div>
            <p class="text-muted small mb-0">
                Instantly switch website archetypes or synthesize bespoke themes with Claude AI &mdash; <strong class="text-dark">zero ZIP exports required.</strong>
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-xl-end">
            <!-- Pull Back / Rollback Button -->
            @if($previousTheme)
            <form action="{{ route('admin.themes.rollback') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="studio-toolbar-btn text-warning" 
                        style="border-color: #f59e0b;"
                        title="Pull Back (Rollback) to: {{ $previousTheme->name }} ({{ ucfirst($previousTheme->archetype) }})">
                    <i class="fas fa-rotate-left text-warning"></i>
                    <span>Pull Back ({{ Str::limit($previousTheme->name, 14) }})</span>
                </button>
            </form>
            @endif

            <!-- AI Generate Button (High Impact Glow) -->
            <button class="btn btn-ai-glow d-inline-flex align-items-center gap-2 text-nowrap" data-bs-toggle="modal" data-bs-target="#aiGenerateModal" style="height: 38px; font-size: 0.83rem;">
                <i class="fas fa-wand-magic-sparkles"></i>
                <span>Generate with AI</span>
            </button>

            <!-- Claude MCP Direct Sync Button -->
            <button class="studio-toolbar-btn" data-bs-toggle="modal" data-bs-target="#claudeSyncModal">
                <i class="fas fa-plug text-primary"></i>
                <span>Connect Claude</span>
            </button>

            <!-- Quick Paste Modal Button -->
            <button class="studio-toolbar-btn text-secondary" data-bs-toggle="modal" data-bs-target="#quickPasteModal">
                <i class="fas fa-paste"></i>
                <span>Quick Paste</span>
            </button>

            <!-- Manual Add Button -->
            <a href="{{ route('admin.themes.create') }}" class="studio-toolbar-btn">
                <i class="fas fa-plus"></i>
                <span>Manual</span>
            </a>
        </div>
    </div>

    <!-- ================= 2. ACTIVE THEME SPOTLIGHT SHOWCASE ================= -->
    @if($activeTheme)
    <div class="spotlight-card p-4 p-xl-4 mb-4">
        <div class="row align-items-center g-4">
            <!-- Left Info Column -->
            <div class="col-lg-7 position-relative" style="z-index: 2;">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2" 
                          style="background: rgba(16, 185, 129, 0.2) !important; color: #34d399 !important; border: 1px solid rgba(52, 211, 153, 0.4); font-size: 0.72rem; letter-spacing: 0.5px;">
                        <span class="pulse-dot"></span> LIVE ON PRODUCTION
                    </span>

                    <span class="badge rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 text-uppercase" 
                          style="background: {{ $activeTheme->archetype === 'ecommerce' ? 'rgba(59, 130, 246, 0.2)' : ($activeTheme->archetype === 'business' ? 'rgba(168, 85, 247, 0.2)' : ($activeTheme->archetype === 'blog' ? 'rgba(245, 158, 11, 0.2)' : 'rgba(20, 184, 166, 0.2)')) }} !important; 
                                 color: {{ $activeTheme->archetype === 'ecommerce' ? '#60a5fa' : ($activeTheme->archetype === 'business' ? '#c084fc' : ($activeTheme->archetype === 'blog' ? '#fbbf24' : '#2dd4bf')) }} !important; 
                                 border: 1px solid {{ $activeTheme->archetype === 'ecommerce' ? 'rgba(96, 165, 250, 0.4)' : ($activeTheme->archetype === 'business' ? 'rgba(192, 132, 252, 0.4)' : ($activeTheme->archetype === 'blog' ? 'rgba(251, 191, 36, 0.4)' : 'rgba(45, 212, 191, 0.4)')) }}; 
                                 font-size: 0.72rem; letter-spacing: 0.5px;">
                        <i class="fas {{ $activeTheme->archetype === 'ecommerce' ? 'fa-shopping-cart' : ($activeTheme->archetype === 'business' ? 'fa-building' : ($activeTheme->archetype === 'blog' ? 'fa-newspaper' : 'fa-city')) }}"></i>
                        {{ ucfirst($activeTheme->archetype) }} Mode
                    </span>

                    <span class="badge rounded-pill px-3 py-2" 
                          style="background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.15); font-size: 0.72rem;">
                        <i class="fas fa-font me-1 opacity-75"></i> Font: {{ $activeTheme->typography['heading_font'] ?? 'Outfit' }}
                    </span>
                </div>

                <h2 class="fw-bold mb-2 text-white">{{ $activeTheme->name }}</h2>
                <p class="text-white-50 mb-3 small" style="max-width: 620px; line-height: 1.6;">
                    {{ $activeTheme->description }}
                </p>

                <!-- Color Palette Showcase -->
                <div class="d-flex flex-wrap align-items-center gap-3 pt-1 mb-3">
                    <div class="d-flex align-items-center gap-2 px-3 py-1 rounded-pill" style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.1);">
                        <small class="text-white-50 fw-semibold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Theme Palette:</small>
                        <div class="swatch-group">
                            <span class="swatch-dot" style="background-color: {{ $activeTheme->colors['primary'] ?? '#4f46e5' }};" title="Primary: {{ $activeTheme->colors['primary'] ?? '#4f46e5' }}"></span>
                            <span class="swatch-dot" style="background-color: {{ $activeTheme->colors['secondary'] ?? '#06b6d4' }};" title="Secondary: {{ $activeTheme->colors['secondary'] ?? '#06b6d4' }}"></span>
                            <span class="swatch-dot" style="background-color: {{ $activeTheme->colors['accent'] ?? '#f59e0b' }};" title="Accent: {{ $activeTheme->colors['accent'] ?? '#f59e0b' }}"></span>
                            <span class="swatch-dot" style="background-color: {{ $activeTheme->colors['bg'] ?? '#f8fafc' }};" title="Background: {{ $activeTheme->colors['bg'] ?? '#f8fafc' }}"></span>
                            <span class="swatch-dot" style="background-color: {{ $activeTheme->colors['text'] ?? '#0f172a' }}; border-color: rgba(255,255,255,0.4);" title="Text: {{ $activeTheme->colors['text'] ?? '#0f172a' }}"></span>
                        </div>
                    </div>
                    <span class="text-white-50 small ps-3" style="border-left: 1px solid rgba(255, 255, 255, 0.2);">
                        Author: <strong class="text-white">{{ $activeTheme->author }}</strong> (v{{ $activeTheme->version }})
                    </span>
                </div>

                <!-- Primary Action Buttons (placed in left column for clean balance) -->
                <div class="d-flex align-items-center gap-2 pt-1 flex-wrap">
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-light fw-bold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 text-dark">
                        <i class="fas fa-arrow-up-right-from-square text-primary" style="font-size: 0.85rem;"></i>
                        <span>Live Storefront</span>
                    </a>
                    <a href="{{ route('admin.themes.edit', $activeTheme->id) }}" class="btn btn-outline-light px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2 text-white" style="border-color: rgba(255, 255, 255, 0.25); background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(8px);">
                        <i class="fas fa-sliders-h" style="font-size: 0.85rem;"></i>
                        <span>Customize</span>
                    </a>
                </div>
            </div>

            <!-- Right Interactive Mini Device Mockup -->
            <div class="col-lg-5 position-relative" style="z-index: 2;">
                <div class="mockup-frame">
                    <div class="mockup-header">
                        <span class="mockup-dot red"></span>
                        <span class="mockup-dot yellow"></span>
                        <span class="mockup-dot green"></span>
                        <div class="mockup-address-bar">{{ url('/') }}</div>
                    </div>
                    <!-- Mini Viewport inside Mockup -->
                    <div style="background: {{ $activeTheme->colors['bg'] ?? '#f8fafc' }}; padding: 18px; color: {{ $activeTheme->colors['text'] ?? '#0f172a' }};">
                        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom" style="border-color: rgba(0,0,0,0.08) !important;">
                            <div class="fw-bold small d-flex align-items-center gap-1" style="color: {{ $activeTheme->colors['primary'] ?? '#4f46e5' }};">
                                <i class="fas fa-cubes"></i> {{ config('app.name') }}
                            </div>
                            <div class="d-flex gap-2 text-muted" style="font-size: 0.65rem;">
                                <span>Home</span>
                                <span>{{ ucfirst($activeTheme->archetype) }}</span>
                                <span>Store</span>
                            </div>
                        </div>

                        <!-- Mini Hero Block -->
                        <div class="p-3 rounded-3 text-white mb-2" style="background: linear-gradient(135deg, {{ $activeTheme->colors['primary'] ?? '#4f46e5' }} 0%, {{ $activeTheme->colors['secondary'] ?? '#06b6d4' }} 100%);">
                            <span class="badge bg-white text-dark mb-1" style="font-size: 0.55rem;">Featured</span>
                            <div class="fw-bold mb-1" style="font-size: 0.8rem;">{{ $activeTheme->name }}</div>
                            <div class="opacity-75" style="font-size: 0.62rem;">Dynamic archetype layout live & active</div>
                        </div>

                        <!-- Mini Cards Grid -->
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="bg-white p-2 rounded-2 border text-center shadow-sm">
                                    <div class="fw-bold" style="font-size: 0.65rem; color: {{ $activeTheme->colors['primary'] ?? '#4f46e5' }};">Module 1</div>
                                    <div class="text-muted" style="font-size: 0.55rem;">Connected</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-white p-2 rounded-2 border text-center shadow-sm">
                                    <div class="fw-bold" style="font-size: 0.65rem; color: {{ $activeTheme->colors['primary'] ?? '#4f46e5' }};">Module 2</div>
                                    <div class="text-muted" style="font-size: 0.55rem;">Active</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-white p-2 rounded-2 border text-center shadow-sm">
                                    <div class="fw-bold" style="font-size: 0.65rem; color: {{ $activeTheme->colors['primary'] ?? '#4f46e5' }};">Module 3</div>
                                    <div class="text-muted" style="font-size: 0.55rem;">Online</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ================= 3. FILTER BAR, SEARCH & QUICK SWITCHER ================= -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <!-- Segmented Control Tabs -->
        <div class="filter-tabs">
            <a class="filter-tab-btn {{ $activeArchetype === 'all' ? 'active' : '' }}" href="{{ route('admin.themes.index', ['archetype' => 'all']) }}">
                All Themes ({{ $allThemes->count() }})
            </a>
            <a class="filter-tab-btn {{ $activeArchetype === 'ecommerce' ? 'active' : '' }}" href="{{ route('admin.themes.index', ['archetype' => 'ecommerce']) }}">
                <i class="fas fa-shopping-cart me-1 text-info"></i> E-Commerce
            </a>
            <a class="filter-tab-btn {{ $activeArchetype === 'business' ? 'active' : '' }}" href="{{ route('admin.themes.index', ['archetype' => 'business']) }}">
                <i class="fas fa-building me-1" style="color: #8b5cf6;"></i> Business
            </a>
            <a class="filter-tab-btn {{ $activeArchetype === 'blog' ? 'active' : '' }}" href="{{ route('admin.themes.index', ['archetype' => 'blog']) }}">
                <i class="fas fa-newspaper me-1 text-warning"></i> Blog
            </a>
            <a class="filter-tab-btn {{ $activeArchetype === 'custom' ? 'active' : '' }}" href="{{ route('admin.themes.index', ['archetype' => 'custom']) }}">
                <i class="fas fa-layer-group me-1 text-success"></i> Portals
            </a>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Live Search -->
            <div class="input-group input-group-sm" style="width: 175px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="themeSearchInput" class="form-control border-start-0 ps-0" placeholder="Filter themes..." onkeyup="filterThemeCards()">
            </div>

            <!-- Quick Switch Dropdown & Rollback -->
            <div class="d-flex align-items-center gap-2">
                @if($previousTheme)
                <form action="{{ route('admin.themes.rollback') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold text-nowrap" style="border-radius: 8px; font-size: 0.8rem;" title="Pull Back to {{ $previousTheme->name }}">
                        <i class="fas fa-rotate-left"></i>
                        <span class="d-none d-xl-inline">Pull Back</span>
                    </button>
                </form>
                @endif
                <span class="small text-muted fw-bold text-nowrap d-none d-lg-inline"><i class="fas fa-bolt text-warning"></i> Switch:</span>
                <select class="form-select form-select-sm" style="min-width: 190px; max-width: 240px; border-radius: 9px; font-weight: 500;" onchange="executeThemeSwitch(this.value)">
                    @foreach($allThemes as $t)
                        <option value="{{ $t->id }}" {{ $activeTheme && $activeTheme->id == $t->id ? 'selected' : '' }}>
                            {{ $t->name }} ({{ ucfirst($t->archetype) }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- ================= 4. THEME CARDS GALLERY ================= -->
    <div class="row g-4" id="themeGridContainer">
        @forelse($themes as $theme)
        <div class="col-md-6 col-xl-4 theme-card-col" data-theme-name="{{ strtolower($theme->name) }}" data-theme-desc="{{ strtolower($theme->description) }}" data-archetype="{{ $theme->archetype }}">
            <div class="theme-card-saas {{ $theme->is_active ? 'is-active-card' : '' }}">

                <!-- Realistic Mini Browser Window Preview -->
                <div class="preview-window">
                    <div class="browser-top">
                        <span class="browser-circle" style="background:#ef4444;"></span>
                        <span class="browser-circle" style="background:#f59e0b;"></span>
                        <span class="browser-circle" style="background:#10b981;"></span>
                        <span class="browser-url">rshop.local/{{ $theme->slug }}</span>
                    </div>

                    <!-- Realistic Interface Micro-Layout based on Archetype -->
                    <div class="preview-viewport" style="background-color: {{ $theme->colors['bg'] ?? '#f8fafc' }}; color: {{ $theme->colors['text'] ?? '#0f172a' }};">
                        
                        <!-- Mini Header -->
                        <div class="d-flex justify-content-between align-items-center" style="font-size: 0.62rem;">
                            <span class="fw-bold text-truncate me-1" style="color: {{ $theme->colors['primary'] ?? '#4f46e5' }};">
                                <i class="fas fa-circle-notch"></i> {{ $theme->name }}
                            </span>
                            <span class="badge" style="background: {{ $theme->colors['primary'] ?? '#4f46e5' }}; color: #fff; font-size: 0.55rem;">
                                {{ ucfirst($theme->archetype) }}
                            </span>
                        </div>

                        <!-- Mini Content Representation -->
                        @if($theme->archetype === 'ecommerce')
                            <div class="p-2 rounded-2 text-white my-1" style="background: linear-gradient(135deg, {{ $theme->colors['primary'] ?? '#1a56db' }}, {{ $theme->colors['secondary'] ?? '#0e9f6e' }}); font-size: 0.65rem;">
                                <div class="fw-bold">Flash Sale 50% Off</div>
                                <div style="font-size: 0.52rem; opacity: 0.85;">Multi-Vendor Catalog Live</div>
                            </div>
                            <div class="d-flex gap-1">
                                <div class="bg-white border rounded p-1 flex-grow-1 text-center text-dark" style="font-size: 0.55rem;">
                                    <div class="text-truncate fw-semibold text-dark">Product #1</div>
                                    <div class="text-primary fw-bold">$89.00</div>
                                </div>
                                <div class="bg-white border rounded p-1 flex-grow-1 text-center text-dark" style="font-size: 0.55rem;">
                                    <div class="text-truncate fw-semibold text-dark">Product #2</div>
                                    <div class="text-primary fw-bold">$149.00</div>
                                </div>
                            </div>

                        @elseif($theme->archetype === 'business')
                            <div class="p-2 rounded-2 text-white my-1" style="background: linear-gradient(135deg, {{ $theme->colors['primary'] ?? '#0f172a' }}, {{ $theme->colors['secondary'] ?? '#6366f1' }}); font-size: 0.65rem;">
                                <div class="fw-bold">Enterprise Cloud Solutions</div>
                                <div style="font-size: 0.52rem; opacity: 0.85;">Strategic Digital Consulting</div>
                            </div>
                            <div class="d-flex gap-1">
                                <div class="bg-white border rounded p-1 flex-grow-1 text-dark" style="font-size: 0.52rem;">
                                    <i class="fas fa-layer-group text-primary"></i> Microservices
                                </div>
                                <div class="bg-white border rounded p-1 flex-grow-1 text-dark" style="font-size: 0.52rem;">
                                    <i class="fas fa-brain text-info"></i> AI Workflows
                                </div>
                            </div>

                        @elseif($theme->archetype === 'blog')
                            <div class="bg-white border rounded p-2 my-1 text-dark" style="font-size: 0.62rem;">
                                <span class="badge bg-danger-subtle text-danger" style="font-size: 0.5rem;">Editor's Pick</span>
                                <div class="fw-bold text-truncate mt-1 text-dark" style="font-family: Georgia, serif;">AI Replaces Plugin Monoliths</div>
                                <div class="text-muted" style="font-size: 0.52rem;">By Engineering Guild &bull; 6m read</div>
                            </div>
                            <div class="d-flex justify-content-between text-muted" style="font-size: 0.52rem;">
                                <span>#Architecture</span>
                                <span>#CloudNative</span>
                                <span>#Laravel</span>
                            </div>

                        @else
                            <!-- Custom / Real Estate (Video Showcase) -->
                            <div class="p-2 rounded-2 text-white my-1" style="background: linear-gradient(rgba(12,74,110,0.85), rgba(12,74,110,0.95)), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=300&q=80') center/cover; font-size: 0.65rem;">
                                <span class="badge bg-warning text-dark" style="font-size: 0.5rem;">$1.29M Dublin Villa</span>
                                <div class="fw-bold mt-1">Georgian Manor Estate</div>
                            </div>
                            <div class="d-flex justify-content-between bg-white border rounded p-1 text-muted" style="font-size: 0.52rem;">
                                <span><i class="fas fa-bed"></i> 5 Beds</span>
                                <span><i class="fas fa-calculator text-primary"></i> Mortgage Calc</span>
                            </div>
                        @endif

                        <!-- Hover Overlay -->
                        <div class="preview-hover-overlay">
                            <a href="{{ $theme->is_active ? url('/') : url('/?theme_preview=' . $theme->id) }}" target="_blank" class="btn btn-sm btn-light fw-bold shadow-sm" style="font-size: 0.75rem;">
                                <i class="fas fa-eye me-1"></i> Preview Live
                            </a>
                            <a href="{{ route('admin.themes.edit', $theme->id) }}" class="btn btn-sm btn-primary fw-bold shadow-sm" style="font-size: 0.75rem;">
                                <i class="fas fa-sliders-h me-1"></i> Edit
                            </a>
                        </div>
                    </div>

                    <!-- Floating Active Badge on top-right -->
                    @if($theme->is_active)
                    <div class="position-absolute top-0 end-0 m-2" style="z-index: 5;">
                        <span class="badge bg-success text-white shadow-sm fw-bold px-2 py-1 d-flex align-items-center gap-1" style="font-size: 0.68rem;">
                            <i class="fas fa-check-circle"></i> Active Theme
                        </span>
                    </div>
                    @endif
                </div>

                <!-- Theme Card Content Body -->
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="archetype-pill pill-{{ $theme->archetype }}">
                                {{ ucfirst($theme->archetype) }}
                            </span>
                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.65rem;" title="Database Theme ID">
                                #{{ $theme->id }}
                            </span>
                        </div>

                        <!-- Color Swatches -->
                        <div class="swatch-group">
                            <span class="swatch-dot" style="background-color: {{ $theme->colors['primary'] ?? '#4f46e5' }};" title="Primary: {{ $theme->colors['primary'] ?? '#4f46e5' }}"></span>
                            <span class="swatch-dot" style="background-color: {{ $theme->colors['secondary'] ?? '#06b6d4' }};" title="Secondary: {{ $theme->colors['secondary'] ?? '#06b6d4' }}"></span>
                            <span class="swatch-dot" style="background-color: {{ $theme->colors['accent'] ?? '#f59e0b' }};" title="Accent: {{ $theme->colors['accent'] ?? '#f59e0b' }}"></span>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-1">{{ $theme->name }}</h5>
                    <div class="d-flex align-items-center gap-2 mb-2 small text-muted" style="font-size: 0.72rem;">
                        <i class="fas fa-feather text-primary"></i>
                        <span>By: <strong class="text-secondary">{{ $theme->author ?? 'Custom Theme' }}</strong></span>
                        @if(str_contains(strtolower($theme->author ?? ''), 'claude'))
                            <span class="badge rounded-pill bg-warning-subtle text-warning fw-bold px-2 py-1" style="font-size: 0.65rem;">Claude MCP</span>
                        @elseif($theme->is_system)
                            <span class="badge rounded-pill bg-light text-muted border px-2 py-1" style="font-size: 0.65rem;">Core Preset</span>
                        @else
                            <span class="badge rounded-pill bg-info-subtle text-info fw-bold px-2 py-1" style="font-size: 0.65rem;">Custom</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-3 flex-grow-1" style="min-height: 38px; line-height: 1.5;">
                        {{ Str::limit($theme->description, 95) }}
                    </p>

                    <!-- Section Tag Chips -->
                    @if(!empty($theme->home_sections) && is_array($theme->home_sections))
                    <div class="mb-3">
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(array_slice($theme->home_sections, 0, 3) as $sec)
                                <span class="sec-tag">{{ $sec['title'] ?? $sec['type'] }}</span>
                            @endforeach
                            @if(count($theme->home_sections) > 3)
                                <span class="sec-tag text-muted">+{{ count($theme->home_sections) - 3 }}</span>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Card Bottom Action Row -->
                    <div class="pt-3 border-top mt-auto d-flex align-items-center justify-content-between">
                        <div>
                            @if($theme->is_active)
                                <button class="btn btn-sm btn-success px-3 fw-bold rounded-pill" disabled style="font-size: 0.78rem;">
                                    <i class="fas fa-check-circle me-1"></i> Active
                                </button>
                            @else
                                <form action="{{ route('admin.themes.activate', $theme->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary px-3 fw-semibold rounded-pill" style="font-size: 0.78rem;">
                                        Activate
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="btn-group btn-group-sm">
                            <a href="{{ $theme->is_active ? url('/') : url('/?theme_preview=' . $theme->id) }}" target="_blank" class="btn btn-light border text-primary" title="Preview Theme in New Tab" style="border-radius: 8px 0 0 8px;">
                                <i class="fas fa-eye me-1"></i> Preview
                            </a>
                            <a href="{{ route('admin.themes.edit', $theme->id) }}" class="btn btn-light border text-secondary" title="Customize Theme">
                                <i class="fas fa-sliders-h"></i>
                            </a>
                            <form action="{{ route('admin.themes.clone', $theme->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-light border text-secondary" title="Duplicate Theme">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </form>
                            @if(!$theme->is_system)
                            <form action="{{ route('admin.themes.destroy', $theme->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete \'{{ addslashes($theme->name) }}\'? This will remove it from your themes gallery.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light border text-danger" title="Delete Theme" style="border-radius: 0 8px 8px 0;">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="p-5 bg-white rounded-4 border">
                <i class="fas fa-palette fa-3x text-muted mb-3 opacity-50"></i>
                <h5 class="fw-bold text-dark">No themes match this filter</h5>
                <p class="text-muted small">Try switching filter tabs or generate a new theme with AI.</p>
                <button class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#aiGenerateModal">
                    <i class="fas fa-magic me-1"></i> Generate with AI
                </button>
            </div>
        </div>
        @endforelse
    </div>

</div>

<!-- ================= AI GENERATE & LIVE DESIGNER MODAL (FULL STUDIO & PREVIEW) ================= -->
<div class="modal fade" id="aiGenerateModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content modal-content-studio">
            <!-- Modal Header -->
            <div class="modal-header py-3 px-4 text-white border-0" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #c026d3 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-studio-icon">
                        <i class="fas fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h5 class="modal-title fw-bold mb-0">AI Theme Studio & Live Designer</h5>
                            <span class="badge rounded-pill bg-white text-dark fw-bold px-2 py-1" style="font-size: 0.7rem;">
                                <i class="fas fa-bolt text-warning me-1"></i>Claude AI & Live Preview
                            </span>
                        </div>
                        <p class="small mb-0 mt-1" style="color: rgba(255, 255, 255, 0.88);">Describe your storefront vision &mdash; synthesize design tokens, custom layout & preview live before activating.</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- STAGE 1: PROMPT & DESIGN STUDIO -->
            <div id="aiPromptSection">
                <form id="aiGenerateForm" onsubmit="event.preventDefault(); handleAiSubmit('apply');">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between align-items-center">
                                <span>Describe what you want to build:</span>
                                <span class="badge bg-light text-secondary border small fw-normal">Plain English or Bangla</span>
                            </label>
                            <textarea name="prompt" id="aiPromptInput" class="form-control rounded-3 font-monospace small" rows="4" placeholder="e.g. Build an Amazon-style mega marketplace with dark navy header, sub-nav strip, yellow search button, deal carousels and white product cards..." required style="font-size: 0.9rem; line-height: 1.5;"></textarea>
                        </div>

                        <!-- Options Row -->
                        <div class="row g-3 mb-4 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted mb-1">Select Archetype:</label>
                                <select name="archetype" id="aiArchetypeSelect" class="form-select rounded-3">
                                    <option value="">Auto-Detect from Prompt</option>
                                    <option value="ecommerce">🛒 E-Commerce Store (Products, Cart & Sellers)</option>
                                    <option value="business">🏢 Corporate Business (Services, Team & Leads)</option>
                                    <option value="blog">📰 Editorial Blog (Articles, News & Topics)</option>
                                    <option value="custom">🏡 Custom Portals (Real Estate, Portals)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted mb-1">AI Synthesis Engine:</label>
                                <select name="engine" id="aiEngineSelect" class="form-select rounded-3">
                                    <option value="auto">🌟 Claude 3.5 Sonnet / Auto (Connected)</option>
                                    <option value="algorithmic">⚡ Instant Smart Synthesizer (Instant)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="ai-switch-box">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="auto_activate" value="1" id="autoActivateSwitch" checked style="cursor: pointer;">
                                        <label class="form-check-label fw-semibold small text-dark" for="autoActivateSwitch" style="cursor: pointer;">
                                            Activate on live site if applying directly
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Inspiration Chips -->
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                            <span class="small fw-bold text-dark d-block mb-2">
                                <i class="fas fa-lightbulb text-warning me-1"></i> Quick 1-Click Inspiration Prompts:
                            </span>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn-chip-prompt" onclick="fillPrompt('Create an Amazon-style mega marketplace with dark navy header (#131921), sub-nav strip (#232f3e), yellow search button, quad feature boxes, deal carousels and white product cards')">
                                    🛒 Amazon Mega Mart
                                </button>
                                <button type="button" class="btn-chip-prompt" onclick="fillPrompt('Create a Nike-style bold athletic sneaker and sportswear brand with high-contrast typography, bold product cards, orange accents and black/white styling')">
                                    ⚡ Nike Athletic Store
                                </button>
                                <button type="button" class="btn-chip-prompt" onclick="fillPrompt('Create an Apple-inspired minimalist luxury tech boutique with ultra clean typography, subtle borders, sleek glass cards and soft gray background')">
                                    🍎 Apple Minimalist
                                </button>
                                <button type="button" class="btn-chip-prompt" onclick="fillPrompt('Create an ultra-modern dark cyberpunk gaming store with neon cyan and pink accents, glowing borders, dark blue background and futuristic badges')">
                                    🚀 Cyberpunk Dark Store
                                </button>
                                <button type="button" class="btn-chip-prompt" onclick="fillPrompt('Create a luxury real estate listing portal with dark navy background, golden badges, amenities filter, property cards and mortgage calculator')">
                                    🏡 Luxe Real Estate Portal
                                </button>
                                <button type="button" class="btn-chip-prompt" onclick="fillPrompt('Create a clean organic healthcare and clinic theme with fresh teal and soft emerald colors, doctor profiles and appointment booking')">
                                    🌿 Organic Clinic & Care
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-light border rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                        <div class="d-flex align-items-center gap-2">
                            <!-- Preview First Button -->
                            <button type="button" id="btnAiPreview" class="btn btn-outline-primary fw-bold rounded-pill px-4 d-inline-flex align-items-center gap-2" onclick="handleAiSubmit('preview')">
                                <i class="fas fa-eye"></i>
                                <span>Generate & Preview</span>
                            </button>
                            <!-- Apply Directly Button -->
                            <button type="button" id="btnAiGenerateApply" class="btn btn-ai-glow px-4 d-inline-flex align-items-center gap-2" onclick="handleAiSubmit('apply')">
                                <i class="fas fa-wand-magic-sparkles"></i>
                                <span>Generate & Apply Live</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- STAGE 2: LIVE INTERACTIVE PREVIEW PANEL (HIDDEN BY DEFAULT) -->
            <div id="aiPreviewSection" style="display: none;">
                <div class="p-3 bg-light border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <!-- Theme Info & Swatches -->
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="bg-success text-white p-2 rounded-3 small">
                            <i class="fas fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="fw-bold mb-0 text-dark" id="previewThemeTitle">Generated Theme</h6>
                                <span id="previewThemeArchetype" class="badge bg-primary small px-2 py-1">Ecommerce</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="small text-muted" style="font-size: 0.76rem;">Live Palette:</span>
                                <div id="previewThemePalette" class="d-flex align-items-center gap-1"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Device Switcher & Action Controls -->
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- Device Width Toggle -->
                        <div class="btn-group btn-group-sm bg-white p-1 rounded-3 border shadow-sm">
                            <button type="button" class="btn btn-sm btn-light active fw-semibold" id="deviceDesktopBtn" onclick="switchPreviewDevice('100%', this)" title="Desktop (100%)">
                                <i class="fas fa-desktop me-1"></i> Desktop
                            </button>
                            <button type="button" class="btn btn-sm btn-light fw-semibold" id="deviceTabletBtn" onclick="switchPreviewDevice('768px', this)" title="Tablet (768px)">
                                <i class="fas fa-tablet-screen-button me-1"></i> Tablet
                            </button>
                            <button type="button" class="btn btn-sm btn-light fw-semibold" id="deviceMobileBtn" onclick="switchPreviewDevice('390px', this)" title="Mobile (390px)">
                                <i class="fas fa-mobile-screen me-1"></i> Mobile
                            </button>
                        </div>

                        <!-- External Window Open -->
                        <a id="btnOpenExternalPreview" href="#" target="_blank" class="studio-toolbar-btn" style="height: 34px;" title="Open in New Tab">
                            <i class="fas fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                </div>

                <!-- Responsive iFrame Container -->
                <div class="p-3 bg-secondary bg-opacity-10 d-flex justify-content-center" style="min-height: 520px; overflow-x: auto;">
                    <div id="previewIframeContainer" style="width: 100%; transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 10px 30px rgba(0,0,0,0.12); border-radius: 12px; overflow: hidden; background: #ffffff;">
                        <iframe id="livePreviewFrame" src="about:blank" style="width: 100%; height: 520px; border: none; display: block;"></iframe>
                    </div>
                </div>

                <!-- Preview Action Footer -->
                <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-light border rounded-pill px-3" onclick="backToPromptStage()">
                        <i class="fas fa-arrow-left me-1"></i> Tweak Prompt
                    </button>
                    <div class="d-flex align-items-center gap-2">
                        <a id="btnEditGeneratedTheme" href="#" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
                            <i class="fas fa-sliders-h me-1"></i> Customize Code
                        </a>
                        <button type="button" id="btnActivateFromPreview" class="btn btn-success fw-bold rounded-pill px-4 shadow-sm d-inline-flex align-items-center gap-2" onclick="activatePreviewedTheme()">
                            <i class="fas fa-circle-check"></i>
                            <span>Apply Live to Website</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================= CLAUDE SYNC / CUSTOM CONNECTOR MODAL ================= -->
<div class="modal fade" id="claudeSyncModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-content-studio">
            <div class="modal-header py-3 px-4 bg-dark text-white border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-2 rounded-3 fs-6 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(135deg, #d97706, #f59e0b); color: #000;">
                        <i class="fas fa-plug"></i>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h5 class="modal-title fw-bold mb-0">Connect Claude Custom Connector (Remote MCP)</h5>
                            <span class="badge rounded-pill bg-success-subtle text-success small px-2 py-1">MCP JSON-RPC 2.0</span>
                        </div>
                        <p class="small text-white-50 mb-0">Direct integration for <strong>claude.ai/plugins</strong> &bull; Zero code &bull; Instant live theme activation</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Highlight Alert -->
                <div class="p-3 mb-3 rounded-3 border" style="background: #f8faff; border-color: #cbd5e1 !important;">
                    <div class="d-flex gap-2">
                        <i class="fas fa-bolt text-primary mt-1"></i>
                        <div class="small text-dark">
                            <strong>How this works:</strong> Once connected in Claude's <strong>"Add custom connector"</strong> popup, you can chat with Claude in Claude.ai. Whatever theme or design modifications you describe will automatically synthesize and go <strong>LIVE</strong> on your website in real time!
                        </div>
                    </div>
                </div>

                <!-- Step-by-Step Fields for Claude Modal -->
                <div class="card border rounded-3 p-3 mb-3 bg-light">
                    <h6 class="fw-bold text-dark small mb-3">
                        <i class="fas fa-arrow-pointer text-warning me-1"></i> Paste these exact values into Claude.ai ("Add custom connector" modal):
                    </h6>

                    <!-- 1. Connector Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted mb-1">
                            1. Connector Name: <span class="text-secondary fw-normal">(Shown in your Claude connectors list)</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="claudeNameInput" class="form-control bg-white font-monospace fw-bold text-dark" value="Rshop Theme Studio" readonly>
                            <button class="btn btn-dark" type="button" onclick="copyToClipboard('claudeNameInput')">
                                <i class="fas fa-copy me-1"></i> Copy Name
                            </button>
                        </div>
                    </div>

                    <!-- 2. MCP Server URL -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted mb-1">
                            2. MCP Server URL: <span class="text-secondary fw-normal">(Remote MCP HTTPS endpoint)</span>
                        </label>
                        <div class="input-group input-group-sm mb-1.5">
                            <input type="text" id="claudeMcpUrlInput" class="form-control bg-white font-monospace text-primary fw-bold" value="{{ $mcpUrl }}" readonly>
                            <button class="btn btn-primary" type="button" onclick="copyToClipboard('claudeMcpUrlInput')">
                                <i class="fas fa-copy me-1"></i> Copy Local URL
                            </button>
                        </div>
                        <div class="small text-muted" style="font-size: 0.76rem;">
                            <i class="fas fa-info-circle text-info me-1"></i> Because <strong>Claude.ai</strong> runs in the cloud, Anthropic needs an <strong>HTTPS URL</strong> to reach your local computer. Run this 1-line command in your terminal:
                        </div>
                        <div class="input-group input-group-sm mt-1">
                            <input type="text" id="tunnelCmdInput" class="form-control bg-dark text-warning font-monospace" value="npx localtunnel --port 8000" readonly>
                            <button class="btn btn-outline-secondary bg-white text-dark" type="button" onclick="copyToClipboard('tunnelCmdInput')">
                                <i class="fas fa-copy me-1"></i> Copy Command
                            </button>
                        </div>
                        <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                            Then copy the generated HTTPS URL from the terminal (e.g. <code>https://cool-otter-99.loca.lt/api/mcp</code>) into Claude's <strong>MCP server URL</strong> field.
                        </div>
                    </div>
                </div>

                <!-- What You Can Tell Claude -->
                <div class="card border rounded-3 p-3 bg-white">
                    <h6 class="fw-bold text-dark small mb-2">
                        <i class="fas fa-comments text-success me-1"></i> Prompts you can test with Claude:
                    </h6>
                    <ul class="list-unstyled mb-0 small text-secondary">
                        <li class="mb-1.5">
                            <i class="fas fa-angle-right text-primary me-1"></i> <em>"Create an Ultra-Modern Cyberpunk Dark tech store theme and activate it live on my website"</em>
                        </li>
                        <li class="mb-1.5">
                            <i class="fas fa-angle-right text-primary me-1"></i> <em>"Make an organic green herbal clinic theme with soft mint colors"</em>
                        </li>
                        <li class="mb-1.5">
                            <i class="fas fa-angle-right text-warning me-1"></i> <em>"Pull back to the previous theme"</em> &mdash; <span class="badge bg-warning-subtle text-warning">Restores previous state!</span>
                        </li>
                        <li>
                            <i class="fas fa-angle-right text-info me-1"></i> <em>"Show me all installed themes on my website"</em>
                        </li>
                    </ul>
                </div>

                <!-- Rollback & Individual Themes Note -->
                <div class="d-flex align-items-center gap-2 mt-3 p-2.5 rounded-3 border bg-light text-muted" style="font-size: 0.78rem;">
                    <i class="fas fa-shield-halved text-success fs-5"></i>
                    <div>
                        <strong>Safe & Modular:</strong> Every template generated by Claude is saved as an individual theme in your gallery below. You can switch between them, pull back to previous modifications with 1-click, or delete any created theme anytime!
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= QUICK PASTE BLUEPRINT MODAL ================= -->
<div class="modal fade" id="quickPasteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-studio">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-secondary text-white p-2 rounded-3">
                        <i class="fas fa-clipboard"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">1-Click Quick Paste Blueprint</h5>
                        <p class="small text-muted mb-0">Paste code/JSON generated by Claude or ChatGPT</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.themes.quick-paste') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Theme Name (Optional):</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="e.g. Modern Real Estate">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Paste JSON / CSS Blueprint:</label>
                        <textarea name="blueprint" class="form-control font-monospace small rounded-3" rows="6" placeholder='{"name": "Tech Corp", "archetype": "business", "colors": {"primary": "#6366f1", ...}}' required></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="activate_immediately" value="1" id="pasteActivateSwitch" checked>
                        <label class="form-check-label fw-semibold small" for="pasteActivateSwitch">
                            Activate immediately on website
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark fw-bold rounded-pill px-4">Apply Blueprint</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('admin-scripts')
<script>
    let currentGeneratedThemeId = null;

    function fillPrompt(text) {
        document.getElementById('aiPromptInput').value = text;
    }

    function handleAiSubmit(mode) {
        const promptInput = document.getElementById('aiPromptInput');
        const prompt = promptInput.value.trim();

        if (!prompt || prompt.length < 3) {
            Swal.fire({
                icon: 'warning',
                title: 'Prompt Required',
                text: 'Please describe what kind of theme you want to build (e.g. Amazon Mega Mart, Luxury Real Estate).',
            });
            promptInput.focus();
            return;
        }

        const archetype = document.getElementById('aiArchetypeSelect').value;
        const engine = document.getElementById('aiEngineSelect').value;
        const autoActivate = (mode === 'apply') ? (document.getElementById('autoActivateSwitch').checked ? 1 : 0) : 0;
        const previewOnly = (mode === 'preview') ? 1 : 0;

        Swal.fire({
            title: 'Synthesizing Theme with AI...',
            html: `
                <div class="p-3 text-center">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;"></div>
                    <p class="small text-muted mb-1">🤖 Claude AI & Design Engine analyzing prompt...</p>
                    <p class="small text-secondary fw-semibold">Building color tokens, typography & live storefront layout...</p>
                </div>
            `,
            allowOutsideClick: false,
            showConfirmButton: false,
        });

        fetch('{{ route('admin.themes.ai-generate') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                prompt: prompt,
                archetype: archetype,
                engine: engine,
                auto_activate: autoActivate,
                preview_only: previewOnly
            })
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(errData => { throw new Error(errData.message || 'Server error occurred.'); });
            }
            return res.json();
        })
        .then(data => {
            if (!data.success) {
                throw new Error(data.message || 'Failed to generate theme.');
            }

            currentGeneratedThemeId = data.theme_id;

            if (mode === 'apply') {
                Swal.fire({
                    icon: 'success',
                    title: 'Theme Applied Live!',
                    text: `Theme '${data.theme.name}' is now active on your website.`,
                    timer: 1400,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                // Show Live Preview Stage
                Swal.close();
                document.getElementById('previewThemeTitle').innerText = data.theme.name;
                document.getElementById('previewThemeArchetype').innerText = (data.theme.archetype || 'ecommerce').toUpperCase();
                
                // Color dots
                const paletteContainer = document.getElementById('previewThemePalette');
                paletteContainer.innerHTML = '';
                if (data.colors) {
                    ['primary', 'secondary', 'accent', 'bg', 'text'].forEach(k => {
                        if (data.colors[k]) {
                            const dot = document.createElement('span');
                            dot.className = 'swatch-dot';
                            dot.style.backgroundColor = data.colors[k];
                            dot.title = `${k}: ${data.colors[k]}`;
                            paletteContainer.appendChild(dot);
                        }
                    });
                }

                // Links
                document.getElementById('btnOpenExternalPreview').href = data.preview_url;
                document.getElementById('btnEditGeneratedTheme').href = data.edit_url;

                // Load iframe
                const iframe = document.getElementById('livePreviewFrame');
                iframe.src = data.preview_url;

                // Swap views inside modal
                document.getElementById('aiPromptSection').style.display = 'none';
                document.getElementById('aiPreviewSection').style.display = 'block';
            }
        })
        .catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Generation Error',
                text: err.message || 'An error occurred while generating the theme.',
            });
        });
    }

    function switchPreviewDevice(width, btn) {
        document.querySelectorAll('#aiPreviewSection .btn-group button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('previewIframeContainer').style.width = width;
    }

    function backToPromptStage() {
        document.getElementById('aiPreviewSection').style.display = 'none';
        document.getElementById('aiPromptSection').style.display = 'block';
    }

    function activatePreviewedTheme() {
        if (!currentGeneratedThemeId) return;

        Swal.fire({
            title: 'Activating Theme Live...',
            text: 'Setting theme as default live storefront',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('{{ url('/admin/themes') }}/' + currentGeneratedThemeId + '/activate', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Theme is Now LIVE!',
                text: 'Your website has been updated with the new theme.',
                timer: 1400,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        })
        .catch(err => {
            Swal.fire('Error', err.message, 'error');
        });
    }

    function copyToClipboard(elementId) {
        const input = document.getElementById(elementId);
        input.select();
        document.execCommand('copy');
        Swal.fire({
            icon: 'success',
            title: 'Copied to Clipboard!',
            timer: 1200,
            showConfirmButton: false
        });
    }

    function filterThemeCards() {
        const query = document.getElementById('themeSearchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.theme-card-col');

        cards.forEach(card => {
            const name = card.getAttribute('data-theme-name') || '';
            const desc = card.getAttribute('data-theme-desc') || '';
            const archetype = card.getAttribute('data-archetype') || '';

            if (name.includes(query) || desc.includes(query) || archetype.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function executeThemeSwitch(themeId) {
        Swal.fire({
            title: 'Switching Active Theme...',
            text: 'Applying theme styling, layouts and refreshing components',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('{{ route('admin.themes.quick-switch') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ theme_id: themeId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Theme Activated!',
                    text: data.message,
                    timer: 1200,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            }
        })
        .catch(err => {
            Swal.fire('Error', err.message, 'error');
        });
    }
</script>
@endpush
@endsection
