@extends('layouts.admin')

@section('admin-title', 'Reader Comments Moderation')

@section('admin-content')
<div class="container-fluid px-0">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark">
                <i class="fas fa-comments text-primary me-2"></i>Reader Comments
            </h3>
            <p class="text-muted small mb-0">Moderate real reader comments submitted directly on your editorial blog posts.</p>
        </div>
        <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-newspaper me-1"></i> Manage Blog Articles
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Reader</th>
                        <th>Article</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $c)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $c->author_name }}</div>
                            <small class="text-muted">{{ $c->author_email ?? 'Reader' }}</small>
                        </td>
                        <td>
                            <span class="fw-semibold text-primary small">{{ $c->post->title ?? 'Deleted Post' }}</span>
                        </td>
                        <td style="max-width: 360px;">
                            <p class="mb-0 small text-secondary">{{ $c->comment }}</p>
                        </td>
                        <td>
                            <span class="badge bg-{{ $c->status === 'Approved' ? 'success' : 'warning' }}-subtle text-{{ $c->status === 'Approved' ? 'success' : 'dark' }}">
                                {{ $c->status }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $c->created_at->diffForHumans() }}</small></td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <form action="{{ route('admin.blog-comments.toggle', $c->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-light border" title="Toggle Approval">
                                        <i class="fas {{ $c->status === 'Approved' ? 'fa-eye-slash text-warning' : 'fa-check text-success' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.blog-comments.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this comment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No reader comments found yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
