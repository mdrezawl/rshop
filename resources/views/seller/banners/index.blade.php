@extends('layouts.seller')

@section('title', 'Shop Banners & Promotions')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="h3 fw-bold text-dark mb-1">Shop Banners & Sliders</h2>
            <p class="text-muted mb-0">Upload promotional banners with custom destination links for your public store.</p>
        </div>
        <div>
            <a href="{{ route('seller.banners.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add New Banner
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($banners as $banner)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="position-relative" style="height: 180px; background: #e2e8f0;">
                        <img src="{{ $banner->image_url }}" alt="" class="w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $banner->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold text-dark mb-1">{{ $banner->title ?? 'Store Banner' }}</h5>
                        @if($banner->subtitle)
                            <p class="text-muted small mb-2">{{ $banner->subtitle }}</p>
                        @endif
                        
                        @if($banner->link)
                            <div class="small text-muted mb-3 text-truncate">
                                <i class="fas fa-link me-1 text-primary"></i> Link: <a href="{{ $banner->link }}" target="_blank" class="text-primary">{{ $banner->link }}</a>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                            <form action="{{ route('seller.banners.toggle', $banner->id) }}" method="POST">
                                @csrf
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" onchange="this.form.submit()" {{ $banner->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label small text-muted">Visible</label>
                                </div>
                            </form>
                            <div class="btn-group">
                                <a href="{{ route('seller.banners.edit', $banner->id) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('seller.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="card border-0 shadow-sm rounded-4 p-5">
                    <i class="fas fa-images fs-1 text-muted mb-3"></i>
                    <h5 class="text-dark">No Store Banners Added Yet</h5>
                    <p class="text-muted small">Showcase your promotions, deals, and collections with high-impact shop banners.</p>
                    <div>
                        <a href="{{ route('seller.banners.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add First Banner
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
