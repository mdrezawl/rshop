@extends('layouts.admin')

@section('admin-title', 'Manage Pages')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pages</h5>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Add New Page
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>URL Slug</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                            <tr>
                                <td><strong>{{ $page->title }}</strong></td>
                                <td><span class="badge bg-light text-dark">/{{ $page->slug }}</span></td>
                                <td>
                                    @if($page->type === 'core')
                                        <span class="badge bg-info text-dark">Core Page</span>
                                    @else
                                        <span class="badge bg-light text-dark">CMS Page</span>
                                    @endif
                                </td>
                                <td>
                                    @if($page->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $page->updated_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    @if($page->last_content)
                                        <form action="{{ route('admin.pages.rollback', $page) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Rollback AI Change">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-outline-warning ai-update-btn" 
                                        data-id="{{ $page->id }}" data-title="{{ $page->title }}" title="AI Quick Update">
                                        <i class="fas fa-robot"></i>
                                    </button>
                                    
                                    <a href="{{ url('/' . $page->slug) }}" target="_blank" class="btn btn-sm btn-outline-info"
                                        title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if($page->type !== 'core')
                                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this page?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No pages found. <a
                                        href="{{ route('admin.pages.create') }}">Create one now</a>.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- AI Quick Update Modal -->
    <div class="modal fade" id="aiQuickModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">AI Quick Update: <span id="pageTitleText"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="quickPageId">
                    <div class="mb-3">
                        <label class="form-label">Update Command (AI will rewrite the whole page based on this)</label>
                        <textarea id="quickAiPrompt" class="form-control" rows="4" 
                            placeholder="e.g. Update this about us page to sound more exciting and add a section about our values."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="submitQuickAi">
                        <i class="fas fa-magic me-1"></i> Update with AI
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('admin-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.ai-update-btn').on('click', function() {
            const id = $(this).data('id');
            const title = $(this).data('title');
            $('#quickPageId').val(id);
            $('#pageTitleText').text(title);
            const myModal = new bootstrap.Modal(document.getElementById('aiQuickModal'));
            myModal.show();
        });

        $('#submitQuickAi').on('click', function() {
            const id = $('#quickPageId').val();
            const prompt = $('#quickAiPrompt').val();
            
            if (!prompt) {
                alert('Please enter an update command.');
                return;
            }

            const btn = $(this);
            const originalText = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.pages.ai.update-directly') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    prompt: prompt
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload();
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON?.error || 'An error occurred during update.';
                    alert(error);
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });
    });
</script>
@endpush