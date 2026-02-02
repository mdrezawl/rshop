@extends('layouts.admin')

@section('admin-title', 'Edit Marketing Popup')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.popups.update', $popup->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">Update Popup Campaign</div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Campaign Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $popup->title) }}" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Change Image (Optional)</label>
                                <div class="mb-3 border rounded p-2 text-center bg-light" style="max-width: 300px;">
                                    @if($popup->image)
                                        <img src="{{ $popup->image }}" alt="" class="w-100 rounded">
                                    @else
                                        <div class="py-4 text-muted small">No current image</div>
                                    @endif
                                </div>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                    accept="image/*">
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Change Mobile Image (Optional)</label>
                                <div class="mb-3 border rounded p-2 text-center bg-light" style="max-width: 300px;">
                                    @if($popup->mobile_image)
                                        <img src="{{ $popup->mobile_image }}" alt="" class="w-100 rounded">
                                    @else
                                        <div class="py-4 text-muted small">No current mobile image</div>
                                    @endif
                                </div>
                                <input type="file" name="mobile_image"
                                    class="form-control @error('mobile_image') is-invalid @enderror" accept="image/*">
                                @error('mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Optional: Shown only on mobile devices.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Target Link (Optional)</label>
                                <input type="url" name="link" class="form-control @error('link') is-invalid @enderror"
                                    value="{{ old('link', $popup->link) }}">
                                @error('link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Mobile Target Link (Optional)</label>
                                <input type="url" name="mobile_link"
                                    class="form-control @error('mobile_link') is-invalid @enderror"
                                    value="{{ old('mobile_link', $popup->mobile_link) }}">
                                @error('mobile_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Optional: Different link for mobile users. If empty, uses main
                                    link.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Display On Page</label>
                                <input type="text" name="page_route"
                                    class="form-control @error('page_route') is-invalid @enderror"
                                    value="{{ old('page_route', $popup->page_route) }}" placeholder="/">
                                @error('page_route')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Enter "/" for Home Page, "*" for All Pages, or specific path
                                    (e.g. "/shop").</div>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $popup->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">Set as active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.popups.index') }}" class="btn btn-outline-secondary">Back to List</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection