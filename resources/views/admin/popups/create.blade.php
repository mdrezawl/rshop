@extends('layouts.admin')

@section('admin-title', 'Create Marketing Popup')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.popups.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">Popup Campaign Details</div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Campaign Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="e.g. 10% Off New Subscribers" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Popup Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                    accept="image/*" required>
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Recommended size: 600x600px square or 800x400px rectangle. Max
                                    2MB.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Mobile Image (Optional)</label>
                                <input type="file" name="mobile_image"
                                    class="form-control @error('mobile_image') is-invalid @enderror" accept="image/*">
                                @error('mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Optional: Shown only on mobile devices. Recommended size:
                                    400x400px.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Target Link (Optional)</label>
                                <input type="url" name="link" class="form-control @error('link') is-invalid @enderror"
                                    value="{{ old('link') }}" placeholder="https://example.com/promotion-page">
                                @error('link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Users will be redirected here when they click the popup.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Mobile Target Link (Optional)</label>
                                <input type="url" name="mobile_link"
                                    class="form-control @error('mobile_link') is-invalid @enderror"
                                    value="{{ old('mobile_link') }}" placeholder="https://example.com/mobile-promo">
                                @error('mobile_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Optional: Different link for mobile users. If empty, uses main
                                    link.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Display On Page</label>
                                <input type="text" name="page_route"
                                    class="form-control @error('page_route') is-invalid @enderror"
                                    value="{{ old('page_route', '/') }}" placeholder="/">
                                @error('page_route')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Enter "/" for Home Page, "*" for All Pages, or specific path
                                    (e.g. "/shop").</div>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                    <label class="form-check-label" for="isActive">Publish immediately</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.popups.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Create Popup</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection