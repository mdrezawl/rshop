@extends('layouts.admin')

@section('admin-title', 'Add New Hero Banner')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.hero-media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">Banner Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Placement Slot <span class="text-danger">*</span></label>
                                <select name="slot" class="form-select @error('slot') is-invalid @enderror" required>
                                    <option value="slider" {{ old('slot') == 'slider' ? 'selected' : '' }}>Main Hero Slider
                                    </option>
                                    <option value="left" {{ old('slot') == 'left' ? 'selected' : '' }}>Left Major Banner
                                    </option>
                                    <option value="right" {{ old('slot') == 'right' ? 'selected' : '' }}>Right Top Banner
                                    </option>
                                    <option value="center" {{ old('slot') == 'center' ? 'selected' : '' }}>Right Bottom Banner
                                    </option>
                                </select>
                                @error('slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Center banner is usually between categories.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control"
                                    value="{{ old('sort_order', 0) }}">
                                <div class="form-text small">Lower numbers appear first.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Main Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                    accept="image/*" required>
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Primary focus image.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Floating Image 2</label>
                                <input type="file" name="image_2"
                                    class="form-control @error('image_2') is-invalid @enderror" accept="image/*">
                                @error('image_2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Top-right floating asset.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Floating Image 3</label>
                                <input type="file" name="image_3"
                                    class="form-control @error('image_3') is-invalid @enderror" accept="image/*">
                                @error('image_3')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Bottom-right floating asset.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Title (Main Heading)</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="e.g. Summer Collection 2026">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Subtitle (Small Badge Text)</label>
                                <input type="text" name="subtitle"
                                    class="form-control @error('subtitle') is-invalid @enderror"
                                    value="{{ old('subtitle') }}" placeholder="e.g. New Arrival, Featured, 50% Off">
                                @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Description (Short Text)</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Discover cutting-edge technology and innovative gadgets...">{{ old('description') }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Trust Badge 1 Text</label>
                                <input type="text" name="badge_1_text"
                                    class="form-control @error('badge_1_text') is-invalid @enderror"
                                    value="{{ old('badge_1_text', 'Verified Products') }}">
                                @error('badge_1_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Trust Badge 2 Text</label>
                                <input type="text" name="badge_2_text"
                                    class="form-control @error('badge_2_text') is-invalid @enderror"
                                    value="{{ old('badge_2_text', '2M+ Customers') }}">
                                @error('badge_2_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Redirect Link (Optional)</label>
                                <input type="text" name="link_url"
                                    class="form-control @error('link_url') is-invalid @enderror"
                                    value="{{ old('link_url') }}" placeholder="https://example.com/collection">
                                @error('link_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Watch Video Link (Optional)</label>
                                <input type="text" name="video_url"
                                    class="form-control @error('video_url') is-invalid @enderror"
                                    value="{{ old('video_url') }}" placeholder="https://youtube.com/watch?v=...">
                                @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Background Color (Optional if using Image)</label>
                                <div class="input-group">
                                    <span class="input-group-text p-1">
                                        <input type="color" class="form-control form-control-color border-0"
                                            id="bgColorPicker" value="{{ old('bg_color', '#f3f4f6') }}"
                                            title="Choose color">
                                    </span>
                                    <input type="text" name="bg_color" id="bgColorHex"
                                        class="form-control @error('bg_color') is-invalid @enderror"
                                        value="{{ old('bg_color', '#f3f4f6') }}" placeholder="#ffffff">
                                </div>
                                <div class="form-text small">Enter hex code (e.g. #3f72af) or use the picker.</div>
                                @error('bg_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Background Image (Overrides Gradient)</label>
                                <input type="file" name="background_image"
                                    class="form-control @error('background_image') is-invalid @enderror" accept="image/*">
                                <div class="form-text small">Upload an image to use as background (will replace gradient).
                                </div>
                                @error('background_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mobile Image (Phone View Mode)</label>
                                <input type="file" name="mobile_image"
                                    class="form-control @error('mobile_image') is-invalid @enderror" accept="image/*">
                                @error('mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text small">Optional: Shown only on mobile devices.</div>
                            </div>

                            <script>
                                document.getElementById('bgColorPicker').addEventListener('input', function () {
                                    document.getElementById('bgColorHex').value = this.value;
                                });
                                document.getElementById('bgColorHex').addEventListener('input', function () {
                                    if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                                        document.getElementById('bgColorPicker').value = this.value;
                                    }
                                });
                            </script>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                    <label class="form-check-label" for="isActive">Set as active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.hero-media.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Upload Banner</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection