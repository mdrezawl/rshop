@extends('layouts.admin')

@section('admin-title', 'Inquiries & Leads')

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
                    <i class="fas fa-envelope-open-text text-primary me-2"></i>Inquiries &amp; Leads
                </h3>
                <span class="badge bg-danger-subtle text-danger border border-danger fw-bold px-2 py-1">{{ $inquiries->where('status', 'New')->count() }} New</span>
            </div>
            <p class="text-muted small mb-0">Real client consultations, editorial letters, and property booking inquiries submitted via your site.</p>
        </div>
        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.inquiries.index', ['archetype' => 'all']) }}" class="btn btn-{{ $activeArchetype === 'all' ? 'primary' : 'outline-secondary' }}">All</a>
            <a href="{{ route('admin.inquiries.index', ['archetype' => 'blog']) }}" class="btn btn-{{ $activeArchetype === 'blog' ? 'primary' : 'outline-secondary' }}">Editorial / Blog</a>
            <a href="{{ route('admin.inquiries.index', ['archetype' => 'business']) }}" class="btn btn-{{ $activeArchetype === 'business' ? 'primary' : 'outline-secondary' }}">Business</a>
            <a href="{{ route('admin.inquiries.index', ['archetype' => 'custom']) }}" class="btn btn-{{ $activeArchetype === 'custom' ? 'primary' : 'outline-secondary' }}">Real Estate</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Name &amp; Source</th>
                        <th>Contact Details</th>
                        <th>Subject &amp; Reference</th>
                        <th>Message</th>
                        <th>Received</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $item)
                    @php
                        $badgeColor = $item->status === 'New' ? 'danger' : ($item->status === 'In Progress' ? 'warning' : ($item->status === 'Contacted' ? 'info' : 'success'));
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <h6 class="fw-bold mb-0 text-dark">{{ $item->name }}</h6>
                            <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">{{ $item->archetype }}</span>
                        </td>
                        <td>
                            <div><i class="far fa-envelope me-1 text-muted"></i> <a href="mailto:{{ $item->email }}" class="text-decoration-none">{{ $item->email }}</a></div>
                            @if($item->phone)<small class="text-muted"><i class="fas fa-phone me-1"></i> {{ $item->phone }}</small>@endif
                        </td>
                        <td>
                            <strong class="d-block text-dark">{{ $item->subject }}</strong>
                            @if($item->reference_title)<small class="text-primary">{{ $item->reference_title }}</small>@endif
                        </td>
                        <td style="max-width: 240px;">
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->message, 80) }}</small>
                        </td>
                        <td><small class="text-muted">{{ $item->created_at->diffForHumans() }}</small></td>
                        <td>
                            <form action="{{ route('admin.inquiries.status', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <select name="status" class="form-select form-select-sm fw-semibold text-{{ $badgeColor === 'warning' ? 'dark' : $badgeColor }}" onchange="this.form.submit()" style="min-width: 120px;">
                                    @foreach(['New', 'In Progress', 'Contacted', 'Resolved'] as $st)
                                        <option value="{{ $st }}" {{ $item->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="mailto:{{ $item->email }}" class="btn btn-primary" title="Reply via Email">
                                    <i class="fas fa-reply"></i>
                                </a>
                                <form action="{{ route('admin.inquiries.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this inquiry?')">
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
                        <td colspan="7" class="text-center py-5 text-muted">No inquiries found in this category.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
