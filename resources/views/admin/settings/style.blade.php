@extends('layouts.admin')

@section('admin-title', 'Website Style & AI Customization')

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
    }

    .nav-btn:hover {
        transform: translateY(-2px);
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .nav-btn.active {
        background: var(--modern-accent);
        color: white !important;
        box-shadow: 0 4px 15px var(--modern-accent-glow);
    }

    .magic-ai-bar {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.2);
    }

    .magic-ai-bar::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .magic-input-wrapper {
        position: relative;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 15px;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 8px;
        margin-top: 1.5rem;
    }

    #ai-style-prompt {
        background: transparent;
        border: none;
        color: white;
        padding: 12px 15px;
        font-size: 1.1rem;
        width: 100%;
        resize: none;
    }

    #ai-style-prompt::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    #ai-style-prompt:focus {
        outline: none;
        box-shadow: none;
    }

    .btn-magic {
        background: white;
        color: #6366f1;
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-magic:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(255, 255, 255, 0.2);
    }

    .css-editor-card {
        border-radius: 20px;
        border: none;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .css-editor-card .card-header {
        background: #1e1e1e;
        color: #d4d4d4;
        border-bottom: 1px solid #333;
        padding: 1rem 1.5rem;
    }

    #custom_css {
        background: #1e1e1e;
        color: #9cdcfe;
        font-family: 'Fira Code', 'Monaco', 'Consolas', monospace;
        border: none;
        padding: 2rem;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    #custom_css:focus {
        outline: none;
        box-shadow: none;
    }

    .history-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .history-item {
        border-left: 3px solid #e2e8f0;
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        position: relative;
        background: #f8fafc;
        border-radius: 0 12px 12px 0;
    }

    .history-item:hover {
        border-left-color: var(--modern-accent);
        transform: translateX(5px);
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .history-timeline {
        padding-left: 1rem;
        margin-top: 1rem;
    }

    .rollback-btn {
        opacity: 0;
        transition: all 0.3s ease;
    }

    .history-item:hover .rollback-btn {
        opacity: 1;
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid pb-5">
    <!-- Header Navigation -->
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-11">
            <div class="settings-nav-card p-2 d-flex flex-wrap gap-2 justify-content-center">
                <a href="{{ route('admin.settings.edit') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-cog me-2"></i> General
                </a>
                <a href="{{ route('admin.settings.header') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-heading me-2"></i> Header
                </a>
                <a href="{{ route('admin.settings.footer') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-columns me-2"></i> Footer
                </a>
                <a href="{{ route('admin.settings.style') }}" class="nav-btn btn active">
                    <i class="fas fa-magic me-2"></i> Style & AI
                </a>
                <a href="{{ route('admin.settings.custom-code') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-code me-2"></i> Custom Code
                </a>
                <a href="{{ route('admin.settings.mail') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-envelope me-2"></i> Mail
                </a>
                <a href="{{ route('admin.settings.contact') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-address-book me-2"></i> Contact
                </a>
                <a href="{{ route('admin.settings.ai') }}" class="nav-btn btn text-dark">
                    <i class="fas fa-robot me-2"></i> AI API
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-11">
            <!-- Magic AI Section -->
            <div class="magic-ai-bar mb-5">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h2 class="fw-bold mb-2"><i class="fas fa-sparkles me-2"></i>Magic Style Editor</h2>
                        <p class="opacity-75">Transform your website layout and design with simple AI commands. Describe what you want, and let the AI do the heavy lifting.</p>
                    </div>
                </div>
                <div class="magic-input-wrapper">
                    <div class="d-flex align-items-center px-3">
                        <i class="fas fa-terminal opacity-50 me-2 text-white"></i>
                        <textarea id="ai-style-prompt" rows="1" placeholder="e.g. 'Make the buttons glassmorphic and set the main color to emerald'"></textarea>
                        <button class="btn btn-magic ms-2" type="button" id="btn-ai-style">
                            <span id="ai-spinner" class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                            <span class="btn-text">Apply Magic</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <!-- Advanced CSS Editor -->
                    <div class="css-editor-card card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-danger p-2 me-3 rounded-circle" style="width: 12px; height: 12px;"></span>
                                <span class="badge bg-warning p-2 me-3 rounded-circle" style="width: 12px; height: 12px;"></span>
                                <span class="badge bg-success p-2 me-3 rounded-circle" style="width: 12px; height: 12px;"></span>
                                <span class="ms-2 fw-bold"><i class="fas fa-code me-2"></i>custom.css</span>
                            </div>
                            <form action="{{ route('admin.settings.style.reset') }}" method="POST" onsubmit="return confirm('Reset all custom styles?')">
                                @csrf
                                <button type="submit" class="btn btn-link py-0 text-muted small text-decoration-none">
                                    <i class="fas fa-undo-alt me-1"></i> Reset to Default
                                </button>
                            </form>
                        </div>
                        <div class="card-body p-0">
                            <form action="{{ route('admin.settings.style.update') }}" method="POST">
                                @csrf
                                <textarea name="custom_css" id="custom_css" rows="18">{{ $settings->custom_css }}</textarea>
                                <div class="bg-dark p-3 d-flex justify-content-end border-top border-secondary">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Timeline History -->
                    <div class="history-card card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-history me-2 text-primary"></i>History Timeline</h5>
                        </div>
                        <div class="card-body px-4">
                            <div class="history-timeline">
                                @forelse($histories as $history)
                                    <div class="history-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="fw-bold text-dark small">{{ Str::limit($history->description ?: 'Manual Update', 40) }}</div>
                                                <div class="text-muted" style="font-size: 0.7rem;">
                                                    <i class="far fa-clock me-1"></i>{{ $history->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                            <form action="{{ route('admin.settings.style.rollback') }}" method="POST" class="rollback-btn">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $history->id }}">
                                                <button type="submit" class="btn btn-sm btn-link p-0 text-primary text-decoration-none fw-bold" style="font-size: 0.75rem;">Rollback</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5 text-muted">
                                        <i class="fas fa-ghost fa-3x mb-3 opacity-25"></i>
                                        <p class="small">No history yet.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('admin-scripts')
<script>
$(document).ready(function() {
    // Auto-expand textarea
    $('#ai-style-prompt').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    $('#btn-ai-style').on('click', function() {
        const prompt = $('#ai-style-prompt').val();
        if (!prompt) {
            Swal.fire({
                title: 'No Command Found',
                text: 'Please enter a command for the Magic AI.',
                icon: 'warning',
                confirmButtonColor: '#6366f1'
            });
            return;
        }

        const $btn = $(this);
        const $spinner = $('#ai-spinner');
        const $text = $btn.find('.btn-text');
        
        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');
        $text.text('Working Magic...');

        $.ajax({
            url: "{{ route('admin.settings.style.ai') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                prompt: prompt
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: '✨ Magic Applied!',
                        text: 'Your website style has been updated successfully.',
                        icon: 'success',
                        confirmButtonColor: '#6366f1'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Error', response.error || 'Something went wrong', 'error');
                }
            },
            error: function(xhr) {
                const err = xhr.responseJSON ? xhr.responseJSON.error : 'API Connection error';
                Swal.fire('Error', err, 'error');
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                $text.text('Apply Magic');
            }
        });
    });
});
</script>
@endpush
