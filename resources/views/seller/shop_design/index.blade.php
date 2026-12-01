@extends('layouts.seller')

@section('title', 'Shop Design')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="h3 mb-0 text-gray-800 font-weight-bold">Shop Design</h2>
            <p class="text-muted mb-0 mt-1">Customize the look and feel of your public shop.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('vendor.shop', auth('seller')->id()) }}" target="_blank" class="btn btn-outline-primary">
                <i class="fas fa-external-link-alt me-2"></i>View Shop
            </a>
        </div>
    </div>

    <!-- Error Alerts -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <ul class="nav nav-tabs card-header-tabs" id="designTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active fw-bold text-dark" id="ai-tab" data-bs-toggle="tab" href="#ai" role="tab" aria-controls="ai" aria-selected="true">
                        <i class="fas fa-robot me-2 text-primary"></i>AI Assistant
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-dark" id="manual-tab" data-bs-toggle="tab" href="#manual" role="tab" aria-controls="manual" aria-selected="false">
                        <i class="fas fa-sliders-h me-2 text-primary"></i>Manual Settings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-dark" id="layout-builder-tab" data-bs-toggle="tab" href="#layout-builder" role="tab" aria-controls="layout-builder" aria-selected="false">
                        <i class="fas fa-th-large me-2 text-primary"></i>Layout Builder
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-dark" id="history-tab" data-bs-toggle="tab" href="#history" role="tab" aria-controls="history" aria-selected="false">
                        <i class="fas fa-history me-2 text-primary"></i>History
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-dark" id="api-settings-tab" data-bs-toggle="tab" href="#api-settings" role="tab" aria-controls="api-settings" aria-selected="false">
                        <i class="fas fa-cog me-2 text-primary"></i>API Settings
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-4">
            <div class="tab-content" id="designTabsContent">
                
                <!-- AI ASSISTANT TAB -->
                <div class="tab-pane fade show active" id="ai" role="tabpanel" aria-labelledby="ai-tab">
                    <h5 class="mb-3">Design your shop with AI</h5>
                    <p class="text-muted">Describe how you want your shop to look. The AI will generate custom styles for your shop based on your prompt.</p>
                    
                    @if(!$settings->ai_provider || !$settings->ai_api_key)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>You must configure your AI API Settings in the <strong>API Settings</strong> tab before using the AI Assistant.
                        </div>
                    @else
                        <form action="{{ route('seller.shop-design.ai-generate') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="prompt" class="form-label fw-bold">Prompt</label>
                                <textarea name="prompt" id="prompt" rows="4" class="form-control" placeholder="E.g., Make my shop background dark gray with white text, and use large red buttons." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-magic me-2"></i>Generate & Apply Design
                            </button>
                        </form>
                    @endif
                </div>

                <!-- MANUAL SETTINGS TAB -->
                <div class="tab-pane fade" id="manual" role="tabpanel" aria-labelledby="manual-tab">
                    <form action="{{ route('seller.shop-design.manual') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Primary Color</label>
                                <input type="color" name="primary_color" class="form-control form-control-color" value="{{ $settings->primary_color ?? '#3f72af' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Secondary Color</label>
                                <input type="color" name="secondary_color" class="form-control form-control-color" value="{{ $settings->secondary_color ?? '#112D4E' }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Font Family</label>
                                <select name="font_family" class="form-select">
                                    <option value="" {{ !$settings->font_family ? 'selected' : '' }}>Default</option>
                                    <option value="Arial, sans-serif" {{ $settings->font_family == 'Arial, sans-serif' ? 'selected' : '' }}>Arial</option>
                                    <option value="'Courier New', Courier, monospace" {{ $settings->font_family == "'Courier New', Courier, monospace" ? 'selected' : '' }}>Courier New</option>
                                    <option value="'Georgia', serif" {{ $settings->font_family == "'Georgia', serif" ? 'selected' : '' }}>Georgia</option>
                                    <option value="'Times New Roman', Times, serif" {{ $settings->font_family == "'Times New Roman', Times, serif" ? 'selected' : '' }}>Times New Roman</option>
                                    <option value="'Verdana', sans-serif" {{ $settings->font_family == "'Verdana', sans-serif" ? 'selected' : '' }}>Verdana</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Base Font Size</label>
                                <input type="text" name="font_size" class="form-control" placeholder="E.g., 16px" value="{{ $settings->font_size }}">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Custom CSS</label>
                            <textarea name="custom_css" rows="6" class="form-control font-monospace" placeholder=".vendor-shop-header { background: #000; }">{{ $settings->custom_css }}</textarea>
                            <small class="text-muted">Directly modify the CSS of your shop. This will override AI generated designs.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Manual Settings
                        </button>
                    </form>
                </div>

                <!-- LAYOUT BUILDER TAB -->
                <div class="tab-pane fade" id="layout-builder" role="tabpanel" aria-labelledby="layout-builder-tab">
                    <h5 class="mb-3">Shop Layout Builder</h5>
                    <p class="text-muted">Drag and drop the blocks below to customize the layout of your shop page.</p>
                    
                    @php
                        $defaultLayout = [
                            ['id' => 'header', 'name' => 'Shop Header (Logo & Name)'],
                            ['id' => 'categories', 'name' => 'Categories Menu'],
                            ['id' => 'products', 'name' => 'Products Grid'],
                        ];
                        $currentLayout = $settings->shop_layout ?? $defaultLayout;
                    @endphp

                    <div class="row">
                        <div class="col-md-8 mx-auto">
                            <div class="card bg-light border-0 shadow-sm">
                                <div class="card-body">
                                    <div id="layout-blocks-container" class="list-group">
                                        @foreach($currentLayout as $block)
                                            <div class="list-group-item d-flex justify-content-between align-items-center shadow-sm mb-2 rounded" style="cursor: grab;" data-id="{{ $block['id'] }}">
                                                <div>
                                                    <i class="fas fa-grip-vertical text-muted me-3"></i>
                                                    <span class="fw-bold">{{ $block['name'] }}</span>
                                                </div>
                                                <span class="badge bg-secondary rounded-pill">{{ $block['id'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="text-end mt-4">
                                        <button class="btn btn-primary" onclick="saveLayout()">
                                            <i class="fas fa-save me-2"></i>Save Layout
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HISTORY TAB -->
                <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Prompt</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($histories as $history)
                                    <tr>
                                        <td>{{ $history->created_at->format('M d, Y h:i A') }}</td>
                                        <td>{{ Str::limit($history->prompt, 60) }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('seller.shop-design.rollback') }}" method="POST" onsubmit="return confirm('Are you sure you want to rollback to this design?');">
                                                @csrf
                                                <input type="hidden" name="history_id" value="{{ $history->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-undo me-1"></i>Rollback
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No design history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- API SETTINGS TAB -->
                <div class="tab-pane fade" id="api-settings" role="tabpanel" aria-labelledby="api-settings-tab">
                    <form action="{{ route('seller.shop-design.settings') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">AI Provider</label>
                            <select name="ai_provider" class="form-select">
                                <option value="" disabled {{ !$settings->ai_provider ? 'selected' : '' }}>Select Provider</option>
                                <option value="gemini" {{ $settings->ai_provider == 'gemini' ? 'selected' : '' }}>Google Gemini</option>
                                <option value="openai" {{ $settings->ai_provider == 'openai' ? 'selected' : '' }}>OpenAI</option>
                                <option value="openrouter" {{ $settings->ai_provider == 'openrouter' ? 'selected' : '' }}>OpenRouter</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">API Key</label>
                            <input type="password" name="ai_api_key" class="form-control" placeholder="{{ $settings->ai_api_key ? '•••••••••••••••• (Leave blank to keep current)' : 'Enter your API key' }}">
                            <small class="text-muted">Your API key is stored securely using encryption.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save API Settings
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('layout-blocks-container');
        if (el) {
            Sortable.create(el, {
                animation: 150,
                ghostClass: 'bg-light'
            });
        }
    });

    function saveLayout() {
        const blocks = document.querySelectorAll('#layout-blocks-container .list-group-item');
        const layoutData = [];
        
        blocks.forEach(block => {
            layoutData.push({
                id: block.getAttribute('data-id'),
                name: block.querySelector('.fw-bold').innerText
            });
        });

        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
        btn.disabled = true;

        fetch('{{ route('seller.shop-design.layout') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ shop_layout: layoutData })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Saved!';
                btn.classList.replace('btn-primary', 'btn-success');
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.replace('btn-success', 'btn-primary');
                    btn.disabled = false;
                }, 2000);
            } else {
                alert('Error saving layout.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while saving the layout.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
@endpush
