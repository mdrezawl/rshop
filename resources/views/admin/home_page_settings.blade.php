@extends('layouts.admin')

@section('admin-title', 'Home Page Configuration')

@push('admin-styles')
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
        --modern-accent: #6366f1;
        --modern-accent-glow: rgba(99, 102, 241, 0.4);
        --magic-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .magic-ai-bar {
        background: var(--magic-gradient);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
        position: relative;
        overflow: hidden;
    }

    .premium-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        background: white;
    }

    .premium-card .card-header {
        background: transparent;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem;
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .ai-input-group {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 0.5rem;
        display: flex;
        gap: 0.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .ai-input-group input {
        background: transparent;
        border: none;
        color: white;
        padding: 0.5rem 1rem;
        flex-grow: 1;
    }

    .ai-input-group input:focus { outline: none; }

    .ai-btn {
        background: white;
        color: var(--modern-accent);
        border: none;
        border-radius: 10px;
        padding: 0.5rem 1.5rem;
        font-weight: 700;
        transition: all 0.3s ease;
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid pb-5">

    <!-- Migration Alert (Only shows if columns missing - checked via try-catch typically) -->
    @if(!\Schema::hasColumn('home_page_sections', 'type'))
    <div class="alert alert-warning border-0 shadow-sm mb-4 p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Database Update Required</h5>
                <p class="mb-0 small">Your home page sections needs a schema update to support new dynamic features.</p>
            </div>
            <form action="{{ route('admin.home-page.run-migrations') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-dark rounded-pill px-4">Run Update Now</button>
            </form>
        </div>
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-11">
            
            <!-- Magic AI Section -->
            <div class="magic-ai-bar">
                <div class="position-relative z-index-1">
                    <h2 class="fw-bold mb-2">✨ Magic Home Editor</h2>
                    <p class="opacity-75 mb-4">Command the AI to restructure your homepage, hide sections, or change titles instantly.</p>
                    <div class="ai-input-group">
                        <input type="text" id="aiPrompt" placeholder="e.g. 'Hide Flash Deals', 'Make Top Deals the first section'">
                        <button class="ai-btn" id="applyAiBtn">
                            <span id="btnText">Apply Magic</span>
                            <span id="btnLoader" class="d-none"><i class="fas fa-spinner fa-spin"></i></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Page Sections -->
            <div class="row">
                <div class="col-md-7">
                    <div class="premium-card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-layer-group me-2 text-primary"></i>Manage Sections</h5>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                                <i class="fas fa-plus me-1"></i> Add New Section
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('admin.home-page.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                @foreach($sections as $section)
                                    <div class="section-item">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <input type="number" name="sections[{{ $section->id }}][sort_order]" class="form-control form-control-sm" style="width: 50px;" value="{{ $section->sort_order }}">
                                                <h6 class="mb-0 fw-bold">{{ $section->title }}</h6>
                                                <span class="badge bg-light text-dark small">{{ $section->type ?? 'Standard' }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="form-check form-switch me-3">
                                                    <input class="form-check-input" type="checkbox" name="sections[{{ $section->id }}][is_active]" {{ $section->is_active ? 'checked' : '' }}>
                                                </div>
                                                <button type="button" class="btn btn-link text-danger p-0 delete-section" data-id="{{ $section->id }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Title</label>
                                                <input type="text" name="sections[{{ $section->id }}][title]" class="form-control" value="{{ $section->title }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Subtitle</label>
                                                <input type="text" name="sections[{{ $section->id }}][subtitle]" class="form-control" value="{{ $section->subtitle }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-3 py-3">
                                        <i class="fas fa-save me-2"></i> Save All Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Announcement & Headers (Smaller) -->
                <div class="col-md-5">
                    <form action="{{ route('admin.home-page.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="premium-card">
                            <div class="card-header"><h6 class="mb-0">Global Announcement</h6></div>
                            <div class="card-body p-4">
                                <input type="text" name="announcement_text" class="form-control mb-3" value="{{ $content['announcement_text'] ?? '' }}" placeholder="Announcement...">
                                <button type="submit" class="btn btn-dark w-100">Update Bar</button>
                            </div>
                        </div>

                         <div class="premium-card">
                            <div class="card-header"><h6 class="mb-0">Header Strip</h6></div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Info Text</label>
                                    <input type="text" name="top_left_text_1" class="form-control" value="{{ $content['top_left_text_1'] ?? '' }}">
                                </div>
                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <input type="text" name="top_link_1_text" class="form-control" value="{{ $content['top_link_1_text'] ?? '' }}" placeholder="Link Text">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="top_link_1_url" class="form-control" value="{{ $content['top_link_1_url'] ?? '' }}" placeholder="URL">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-dark w-100">Update Header</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.home-page.section.store') }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            @csrf
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold">Add New Home Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Section Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Featured Products" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Unique Identifier (Lowercase, no spaces)</label>
                    <input type="text" name="identifier" class="form-control" placeholder="e.g. featured_items" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold">Section Type</label>
                    <select name="type" class="form-select">
                        <option value="products_grid">Products Grid (Standard)</option>
                        <option value="flash_deals">Flash Deals (with Timer)</option>
                        <option value="trending">Trending (Highlight Cards)</option>
                        <option value="banner">Banner Promotion</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold">Create Section</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Form -->
<form id="deleteSectionForm" action="" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('admin-scripts')
<script>
    $(document).ready(function() {
        $('.delete-section').click(function() {
            if (confirm('Are you sure you want to remove this section?')) {
                const id = $(this).data('id');
                const form = $('#deleteSectionForm');
                form.attr('action', `/admin/home-page/section/${id}`);
                form.submit();
            }
        });

        $('#applyAiBtn').click(function() {
            const prompt = $('#aiPrompt').val();
            if (!prompt) return;

            const btn = $(this);
            const text = $('#btnText');
            const loader = $('#btnLoader');

            btn.prop('disabled', true); text.addClass('d-none'); loader.removeClass('d-none');

            $.ajax({
                url: "{{ route('admin.home-page.ai') }}",
                method: "POST",
                data: { _token: "{{ csrf_token() }}", prompt: prompt },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Magic Applied!', 'Layout updated successfully.', 'success').then(() => window.location.reload());
                    } else {
                        Swal.fire('Error', response.error, 'error');
                    }
                },
                error: function(xhr) { Swal.fire('Error', xhr.responseJSON?.error || 'AI Failed', 'error'); },
                complete: function() { btn.prop('disabled', false); text.removeClass('d-none'); loader.addClass('d-none'); }
            });
        });
    });
</script>
@endpush