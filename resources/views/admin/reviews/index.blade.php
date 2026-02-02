@extends('layouts.admin')

@section('admin-title', 'Manage Product Reviews')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Reviews List</span>
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: 150px;"
                    onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search reviews..."
                        value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 15%">User</th>
                            <th style="width: 20%">Product</th>
                            <th style="width: 10%">Rating</th>
                            <th style="width: 35%">Comment</th>
                            <th style="width: 10%">Status</th>
                            <th style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                <td>
                                    <div class="fw-bold small">{{ $review->user_name ?? ($review->user->name ?? 'Guest') }}
                                    </div>
                                    <div class="text-muted small" style="font-size: 0.75rem;">
                                        {{ $review->created_at->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($review->product && $review->product->image)
                                            <img src="{{ strpos($review->product->image, 'http') === false ? asset('uploads/' . $review->product->image) : $review->product->image }}"
                                                alt="" style="width: 32px; height: 32px; object-fit: cover;" class="rounded me-2">
                                        @endif
                                        <div class="small fw-semibold text-truncate" style="max-width: 150px;">
                                            {{ $review->product->name ?? 'Deleted Product' }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold small mb-1">{{ Str::limit($review->title, 40) }}</div>
                                    <div class="small text-muted text-wrap" style="max-width: 350px;">
                                        {{ Str::limit($review->body, 120) }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match ($review->status) {
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'rejected' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} rounded-pill px-3">
                                        {{ ucfirst($review->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        @if($review->status !== 'approved')
                                            <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($review->status !== 'rejected')
                                            <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Delete this review?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No reviews found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reviews->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $reviews->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection