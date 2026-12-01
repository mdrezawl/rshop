@extends('layouts.admin')

@section('admin-title', 'Blog Articles & Editorial Posts')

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
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-newspaper text-primary me-2"></i>Blog Articles &amp; Editorial Posts
                </h3>
                <span class="badge bg-success-subtle text-success border border-success fw-bold px-2 py-1">Database Live ({{ $posts->count() }})</span>
            </div>
            <p class="text-muted small mb-0">Create, edit, publish, and manage editorial articles displayed on your blog storefront.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.blog-comments.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-comments me-1"></i> Reader Comments
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBlogModal">
                <i class="fas fa-pen-nib me-1"></i> Write New Article
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Article Title</th>
                        <th>Topic / Category</th>
                        <th>Author</th>
                        <th>Read Time</th>
                        <th>Views &amp; Comments</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($p->image)
                                    <img src="{{ $p->image }}" class="rounded-3 shadow-sm" style="width: 56px; height: 42px; object-fit: cover;" alt="">
                                @endif
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">
                                        {{ $p->title }}
                                        @if($p->is_featured)
                                            <span class="badge bg-warning text-dark ms-1" style="font-size: 0.65rem;">Editor's Choice</span>
                                        @endif
                                    </h6>
                                    <small class="text-muted">Post #{{ $p->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $p->category }}</span></td>
                        <td><small class="text-muted"><i class="fas fa-user-edit me-1"></i>{{ $p->author }}</small></td>
                        <td><small class="text-muted"><i class="far fa-clock me-1"></i>{{ $p->read_time }}</small></td>
                        <td>
                            <small class="text-muted d-block"><i class="far fa-eye me-1 text-primary"></i>{{ number_format($p->views) }} views</small>
                            <small class="text-muted"><i class="far fa-comment me-1 text-success"></i>{{ $p->comments_count ?? 0 }} comments</small>
                        </td>
                        <td>
                            <span class="badge bg-{{ $p->status === 'Published' ? 'success' : 'warning' }}-subtle text-{{ $p->status === 'Published' ? 'success' : 'dark' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ ($p->published_at ?? $p->created_at)->format('M d, Y') }}</small></td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ url('/') }}" target="_blank" class="btn btn-light border" title="Preview on Blog">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <button type="button" class="btn btn-light border text-primary" onclick='openEditBlogModal(@json($p))' title="Edit Article">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.blog-posts.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this article permanently?')">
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
                        <td colspan="8" class="text-center py-5 text-muted">No blog articles yet. Click "Write New Article" to publish one.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Article Modal -->
<div class="modal fade" id="createBlogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.blog-posts.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-pen-nib text-primary me-2"></i>Publish New Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Article Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Modular CMS Architecture in 2026">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Category / Topic</label>
                        <input type="text" name="category" class="form-control" required value="Software Architecture">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Author Name</label>
                        <input type="text" name="author" class="form-control" required value="Editorial Team">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Read Time (Minutes)</label>
                        <input type="number" name="read_minutes" class="form-control" required value="5" min="1" max="120">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" class="form-select">
                            <option value="Published">Published</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Cover Image URL (Optional)</label>
                        <input type="url" name="image" class="form-control" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Short Excerpt</label>
                        <input type="text" name="excerpt" class="form-control" placeholder="1-2 sentence summary shown on article cards">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Full Article Content</label>
                        <textarea name="content" rows="5" class="form-control" required placeholder="Write full editorial article content..."></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="createFeaturedBlog">
                            <label class="form-check-label small fw-semibold" for="createFeaturedBlog">Set as Hero Editor's Choice Story</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Publish Article</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Article Modal -->
<div class="modal fade" id="editBlogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="editBlogForm" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit text-primary me-2"></i>Edit Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Article Title</label>
                        <input type="text" name="title" id="editBlogTitle" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Category / Topic</label>
                        <input type="text" name="category" id="editBlogCategory" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Author Name</label>
                        <input type="text" name="author" id="editBlogAuthor" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Read Time (Minutes)</label>
                        <input type="number" name="read_minutes" id="editBlogMinutes" class="form-control" required min="1" max="120">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" id="editBlogStatus" class="form-select">
                            <option value="Published">Published</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Cover Image URL</label>
                        <input type="url" name="image" id="editBlogImage" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Short Excerpt</label>
                        <input type="text" name="excerpt" id="editBlogExcerpt" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Full Article Content</label>
                        <textarea name="content" id="editBlogContent" rows="5" class="form-control" required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="editFeaturedBlog">
                            <label class="form-check-label small fw-semibold" for="editFeaturedBlog">Set as Hero Editor's Choice Story</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditBlogModal(post) {
        document.getElementById('editBlogForm').action = '{{ url("admin/blog-posts") }}/' + post.id;
        document.getElementById('editBlogTitle').value = post.title || '';
        document.getElementById('editBlogCategory').value = post.category || '';
        document.getElementById('editBlogAuthor').value = post.author || '';
        document.getElementById('editBlogMinutes').value = post.read_minutes || 4;
        document.getElementById('editBlogStatus').value = post.status || 'Published';
        document.getElementById('editBlogImage').value = post.image || '';
        document.getElementById('editBlogExcerpt').value = post.excerpt || '';
        document.getElementById('editBlogContent').value = post.content || '';
        document.getElementById('editFeaturedBlog').checked = !!post.is_featured;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('editBlogModal')).show();
    }
</script>
@endsection
