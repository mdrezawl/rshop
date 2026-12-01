<!-- Editorial Blog & Magazine Layout (100% Real Database Content) -->
@php
    $posts = isset($blogPosts) ? $blogPosts : \App\Models\BlogPost::where('status', 'Published')->with(['comments' => fn($q) => $q->where('status', 'Approved')->latest()])->orderByDesc('is_featured')->latest()->get();
    $featuredPost = $posts->firstWhere('is_featured', true) ?? $posts->first();
    $gridPosts = $featuredPost ? $posts->where('id', '!=', $featuredPost->id) : $posts;
    $topics = $posts->pluck('category')->filter()->unique()->values();
@endphp

<section class="py-5" style="background-color: {{ $activeTheme->colors['bg'] ?? '#fafafa' }};">
    <div class="container py-3">

        @if($featuredPost)
        <!-- Lead Featured Article Hero -->
        <div id="featuredStory" class="card border-0 rounded-4 overflow-hidden shadow-sm mb-5" style="background-color: {{ $activeTheme->colors['surface'] ?? '#ffffff' }};">
            <div class="row g-0 align-items-center">
                <div class="col-lg-7">
                    <img src="{{ $featuredPost->image ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1200&q=80' }}" class="img-fluid w-100" style="min-height: 380px; max-height: 440px; object-fit: cover;" alt="{{ $featuredPost->title }}">
                </div>
                <div class="col-lg-5 p-4 p-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge px-3 py-1 text-uppercase fw-bold" style="background: {{ $activeTheme->colors['primary'] ?? '#111827' }}; color: #ffffff;">
                            Editor's Choice
                        </span>
                        <span class="text-muted small"><i class="far fa-clock me-1"></i> {{ $featuredPost->read_time }}</span>
                        <span class="text-muted small ms-auto"><i class="far fa-eye me-1"></i> <span id="blogViews-{{ $featuredPost->id }}">{{ number_format($featuredPost->views) }}</span></span>
                    </div>
                    <h2 class="fw-bold mb-3 article-headline" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'Georgia, serif' }}; line-height: 1.25;">
                        {{ $featuredPost->title }}
                    </h2>
                    <p class="text-muted mb-4">
                        {{ $featuredPost->excerpt }}
                    </p>
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="fas fa-feather-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small">{{ $featuredPost->author }}</h6>
                                <small class="text-muted">{{ ($featuredPost->published_at ?? $featuredPost->created_at)->format('F d, Y') }}</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-dark fw-semibold" onclick='openRealBlogModal(@json($featuredPost))'>
                            Read More <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Topics & Categories Filter Bar + Article Search -->
        <div id="topicsBar" class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
            <div class="d-flex flex-wrap gap-2" id="blogTopicFilters">
                <button type="button" class="badge bg-dark text-white px-3 py-2 rounded-pill border-0 blog-topic-btn active" data-topic="all" onclick="filterBlogTopic('all', this)">All Topics ({{ $posts->count() }})</button>
                @foreach($topics as $topic)
                    <button type="button" class="badge bg-light text-dark border px-3 py-2 rounded-pill blog-topic-btn" data-topic="{{ $topic }}" onclick="filterBlogTopic('{{ addslashes($topic) }}', this)">{{ $topic }}</button>
                @endforeach
            </div>
            <div class="position-relative" style="min-width: 240px;">
                <i class="fas fa-search position-absolute text-muted" style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.8rem;"></i>
                <input type="text" id="blogArticleSearch" class="form-control form-control-sm rounded-pill ps-4" placeholder="Search editorial articles..." oninput="filterBlogSearch(this.value)">
            </div>
        </div>

        <!-- Trending Articles Grid -->
        <div id="articlesFeed" class="row g-4 mb-5">
            @forelse($gridPosts as $post)
            <div class="col-md-6 col-lg-4 blog-article-col" data-topic="{{ $post->category }}" data-search="{{ strtolower($post->title . ' ' . $post->category . ' ' . $post->author . ' ' . $post->excerpt) }}">
                <article class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden" style="background-color: {{ $activeTheme->colors['surface'] ?? '#ffffff' }};">
                    <img src="{{ $post->image ?? 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80' }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $post->title }}">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary-subtle text-primary">{{ $post->category }}</span>
                            <small class="text-muted">{{ $post->read_time }}</small>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">
                            {{ $post->title }}
                        </h5>
                        <p class="text-muted small mb-4 flex-grow-1">
                            {{ $post->excerpt }}
                        </p>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">By {{ $post->author }} &bull; <span id="blogViews-{{ $post->id }}">{{ number_format($post->views) }}</span> reads</small>
                            <button type="button" class="btn btn-link p-0 text-primary fw-semibold small text-decoration-none" onclick='openRealBlogModal(@json($post))'>Read article &rarr;</button>
                        </div>
                    </div>
                </article>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                No additional articles published yet.
            </div>
            @endforelse
        </div>

        <!-- Newsletter Subscription Box (Real Database Persistence) -->
        <div id="newsletterSection" class="p-5 rounded-4 text-center text-white" style="background: linear-gradient(135deg, {{ $activeTheme->colors['primary'] ?? '#111827' }} 0%, #1f2937 100%);">
            <div class="max-w-xl mx-auto">
                <i class="fas fa-envelope-open-text fa-3x mb-3 text-warning"></i>
                <h3 class="fw-bold mb-2">Subscribe to Our Weekly Editorial Briefing</h3>
                <p class="text-white-50 mb-4">Get curated research articles, engineering breakthroughs, and architectural insights straight to your inbox.</p>
                <form id="blogNewsletterForm" class="row g-2 justify-content-center" onsubmit="submitBlogNewsletter(event)">
                    <div class="col-md-6">
                        <input type="email" id="blogNewsletterEmail" class="form-control form-control-lg" placeholder="Enter your email address" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>

<!-- Editorial Article Reader & Live Comment Modal -->
<div class="modal fade" id="blogArticleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="position-relative">
                <img id="blogModalImg" src="" class="w-100" style="height: 250px; object-fit: cover;" alt="Article Cover">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 p-2 rounded-circle" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span id="blogModalTopic" class="badge bg-dark text-white px-3 py-1">Topic</span>
                    <small id="blogModalMeta" class="text-muted">Author &bull; Read time</small>
                </div>
                <h3 id="blogModalTitle" class="fw-bold mb-3 article-headline">Article Title</h3>
                <div id="blogModalBody" class="text-secondary lh-lg mb-4" style="font-size: 1.02rem; white-space: pre-line;"></div>

                <hr class="my-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-comments text-primary me-2"></i>Reader Discussion</h6>
                <div id="blogModalCommentsList" class="mb-3 d-flex flex-column gap-2"></div>

                <form id="blogCommentForm" onsubmit="submitRealBlogComment(event)" class="bg-light p-3 rounded-3 border">
                    <input type="hidden" id="blogCommentPostId" value="">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" id="commentAuthorName" class="form-control form-control-sm" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" id="commentAuthorEmail" class="form-control form-control-sm" placeholder="Email (Optional)">
                        </div>
                        <div class="col-12">
                            <textarea id="commentBodyText" rows="2" class="form-control form-control-sm" placeholder="Share your thoughts on this article..." required></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-dark btn-sm px-3 fw-semibold">Post Comment</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 px-md-5 pb-4">
                <button type="button" class="btn btn-outline-dark rounded-pill px-4" data-bs-dismiss="modal">Close Article</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openRealBlogModal(post) {
        document.getElementById('blogCommentPostId').value = post.id;
        document.getElementById('blogModalTitle').textContent = post.title;
        document.getElementById('blogModalTopic').textContent = post.category;
        document.getElementById('blogModalMeta').textContent = 'By ' + post.author + ' • ' + post.read_time + ' • ' + Number(post.views || 0).toLocaleString() + ' reads';
        document.getElementById('blogModalImg').src = post.image || 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1000&q=80';
        document.getElementById('blogModalBody').textContent = post.content || post.excerpt || '';

        const list = document.getElementById('blogModalCommentsList');
        list.innerHTML = '';
        if (post.comments && post.comments.length > 0) {
            post.comments.forEach(c => {
                const div = document.createElement('div');
                div.className = 'p-2 px-3 bg-white border rounded-3';
                div.innerHTML = '<div class="fw-bold small text-dark">' + escapeHtml(c.author_name) + '</div><div class="small text-secondary">' + escapeHtml(c.comment) + '</div>';
                list.appendChild(div);
            });
        } else {
            list.innerHTML = '<div class="text-muted small fst-italic">No comments yet. Be the first to comment!</div>';
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('blogArticleModal')).show();

        // Record real DB view increment
        fetch('{{ url("cms/blog") }}/' + post.id + '/view', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).then(r => r.json()).then(d => {
            if (d.success) {
                const el = document.getElementById('blogViews-' + post.id);
                if (el) el.textContent = Number(d.views).toLocaleString();
            }
        }).catch(() => {});
    }

    function submitRealBlogComment(e) {
        e.preventDefault();
        const postId = document.getElementById('blogCommentPostId').value;
        const name = document.getElementById('commentAuthorName').value;
        const email = document.getElementById('commentAuthorEmail').value;
        const comment = document.getElementById('commentBodyText').value;

        fetch('{{ url("cms/blog") }}/' + postId + '/comment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ author_name: name, author_email: email, comment: comment })
        }).then(r => r.json()).then(d => {
            if (d.success) {
                const list = document.getElementById('blogModalCommentsList');
                if (list.querySelector('.fst-italic')) list.innerHTML = '';
                const div = document.createElement('div');
                div.className = 'p-2 px-3 bg-white border rounded-3';
                div.innerHTML = '<div class="fw-bold small text-dark">' + escapeHtml(d.comment.author_name) + ' <span class="text-muted fw-normal">• Just now</span></div><div class="small text-secondary">' + escapeHtml(d.comment.comment) + '</div>';
                list.prepend(div);
                document.getElementById('blogCommentForm').reset();
                Swal.fire('Comment Posted!', 'Your comment has been saved to the database.', 'success');
            }
        });
    }

    function submitBlogNewsletter(e) {
        e.preventDefault();
        const email = document.getElementById('blogNewsletterEmail').value;
        fetch('{{ route("cms.newsletter.subscribe") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email: email, archetype: 'blog' })
        }).then(r => r.json()).then(d => {
            if (d.success) {
                Swal.fire('Subscribed!', d.message, 'success');
                document.getElementById('blogNewsletterForm').reset();
            }
        });
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function filterBlogTopic(topic, btn) {
        document.querySelectorAll('.blog-topic-btn').forEach(b => {
            b.classList.remove('bg-dark', 'text-white', 'active');
            b.classList.add('bg-light', 'text-dark', 'border');
        });
        btn.classList.remove('bg-light', 'text-dark', 'border');
        btn.classList.add('bg-dark', 'text-white', 'active');

        document.querySelectorAll('.blog-article-col').forEach(col => {
            if (topic === 'all' || col.dataset.topic === topic) {
                col.style.display = '';
            } else {
                col.style.display = 'none';
            }
        });
    }

    function filterBlogSearch(query) {
        const q = (query || '').trim().toLowerCase();
        document.querySelectorAll('.blog-article-col').forEach(col => {
            const haystack = (col.innerText + ' ' + (col.dataset.search || '')).toLowerCase();
            col.style.display = (!q || haystack.includes(q)) ? '' : 'none';
        });
    }
</script>
