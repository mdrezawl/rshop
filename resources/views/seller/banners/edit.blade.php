@extends('layouts.seller')

@section('title', 'Edit Shop Banner')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">Edit Banner</h4>
            <p class="text-muted small mb-0">Update promotional banner details and links.</p>
        </div>
        <a href="{{ route('seller.banners.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Banners
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('seller.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Banner Title</label>
                            <input type="text" name="title" class="form-control rounded-3 py-2 px-3" placeholder="e.g. Mega Summer Clearance Sale" value="{{ old('title', $banner->title) }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Subtitle / Tagline (Optional)</label>
                            <input type="text" name="subtitle" class="form-control rounded-3 py-2 px-3" placeholder="e.g. Up to 50% OFF on all electronics" value="{{ old('subtitle', $banner->subtitle) }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Banner Image</label>
                            
                            <div class="mb-3 text-center">
                                <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" class="img-fluid rounded-3 border shadow-sm max-h-200">
                                <div class="small text-muted mt-1">Current Banner Image</div>
                            </div>

                            <div class="border border-2 border-dashed rounded-4 p-3 text-center bg-light position-relative">
                                <input type="file" name="image" id="bannerImageInput" class="form-control position-absolute top-0 start-0 opacity-0 w-100 h-100 cursor-pointer" accept="image/*" onchange="previewBanner(this)">
                                <div id="bannerPlaceholder">
                                    <i class="bi bi-cloud-arrow-up fs-4 text-primary"></i>
                                    <p class="mb-0 small fw-semibold text-dark">Click or drag a new image to replace current one</p>
                                    <p class="text-muted small mb-0">Recommended: 1200 x 400px (Max 3MB)</p>
                                </div>
                                <div id="bannerPreviewContainer" class="d-none">
                                    <img id="bannerPreviewImg" src="#" alt="New Preview" class="img-fluid rounded-3 shadow-sm max-h-200">
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="clearBannerPreview()">Cancel New Image</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label class="form-label fw-bold small text-secondary">Target Link / URL (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-link-45deg"></i></span>
                                    <input type="text" name="link" class="form-control border-start-0 rounded-end py-2" placeholder="https://yourstore.com/deal or /products/12" value="{{ old('link', $banner->link) }}">
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-secondary">Button Text (Optional)</label>
                                <input type="text" name="button_text" class="form-control rounded-3 py-2 px-3" placeholder="e.g. Shop Now" value="{{ old('button_text', $banner->button_text) }}">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Display Position</label>
                                <select name="position" class="form-select rounded-3 py-2 px-3">
                                    <option value="main_slider" {{ old('position', $banner->position) == 'main_slider' ? 'selected' : '' }}>Top Hero Slider</option>
                                    <option value="middle" {{ old('position', $banner->position) == 'middle' ? 'selected' : '' }}>Middle Promo Section</option>
                                    <option value="sidebar" {{ old('position', $banner->position) == 'sidebar' ? 'selected' : '' }}>Shop Sidebar Banner</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control rounded-3 py-2 px-3" value="{{ old('sort_order', $banner->sort_order) }}" min="0">
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch p-0 d-flex align-items-center gap-3">
                                <input class="form-check-input ms-0 fs-5" type="checkbox" role="switch" id="isActive" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold small text-dark" for="isActive">Published / Active</label>
                            </div>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('seller.banners.index') }}" class="btn btn-light rounded-pill px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                                <i class="bi bi-check2-circle me-1"></i> Update Banner
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewBanner(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('bannerPreviewImg').src = e.target.result;
            document.getElementById('bannerPlaceholder').classList.add('d-none');
            document.getElementById('bannerPreviewContainer').classList.remove('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function clearBannerPreview() {
    document.getElementById('bannerImageInput').value = '';
    document.getElementById('bannerPlaceholder').classList.remove('d-none');
    document.getElementById('bannerPreviewContainer').classList.add('d-none');
}
</script>

<style>
.cursor-pointer { cursor: pointer; }
.max-h-200 { max-height: 200px; object-fit: cover; }
</style>
@endsection
