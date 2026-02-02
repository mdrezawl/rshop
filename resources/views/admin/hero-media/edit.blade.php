@extends('layouts.admin')

@section('admin-title', 'Edit Hero Banner')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.hero-media.update', $heroMedia->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">Update Banner Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Placement Slot <span class="text-danger">*</span></label>
                                <select name="slot" class="form-select @error('slot') is-invalid @enderror" required>
                                    <option value="slider" {{ old('slot', $heroMedia->slot) == 'slider' ? 'selected' : '' }}>
                                        Main Hero Slider</option>
                                    <option value="left" {{ old('slot', $heroMedia->slot) == 'left' ? 'selected' : '' }}>Left
                                        Major Banner</option>
                                    <option value="right" {{ old('slot', $heroMedia->slot) == 'right' ? 'selected' : '' }}>
                                        Right Top Banner</option>
                                    <option value="center" {{ old('slot', $heroMedia->slot) == 'center' ? 'selected' : '' }}>
                                        Right Bottom Banner</option>
                                </select>
                                @error('slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control"
                                    value="{{ old('sort_order', $heroMedia->sort_order) }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Main Image</label>
                                <div class="mb-2 border rounded p-1 text-center bg-light position-relative"
                                    id="preview_container_image">
                                    @if($heroMedia->image)
                                        <img src="{{ $heroMedia->image }}" alt="" class="rounded"
                                            style="height: 100px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                            onclick="deleteHeroImage('image')" title="Remove Image">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <div class="text-muted d-flex align-items-center justify-content-center"
                                            style="height: 100px;">No Image</div>
                                    @endif
                                </div>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                    accept="image/*" onchange="previewImage(this, 'preview_container_image')">
                                <div class="form-text small">Rec: 800x800px (Square transparent PNG)</div>
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>



                            <div class="col-md-4">
                                <label class="form-label">Floating Image 2</label>
                                <div class="mb-2 border rounded p-1 text-center bg-light position-relative"
                                    id="preview_container_image_2">
                                    @if($heroMedia->image_2)
                                        <img src="{{ $heroMedia->image_2 }}" alt="" class="rounded"
                                            style="height: 100px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                            onclick="deleteHeroImage('image_2')" title="Remove Image">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <div class="text-muted d-flex align-items-center justify-content-center"
                                            style="height: 100px;">No Image</div>
                                    @endif
                                </div>
                                <input type="file" name="image_2"
                                    class="form-control @error('image_2') is-invalid @enderror" accept="image/*"
                                    onchange="previewImage(this, 'preview_container_image_2')">
                                <div class="form-text small">Rec: 600x600px (Square transparent PNG)</div>
                                @error('image_2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Floating Image 3</label>
                                <div class="mb-2 border rounded p-1 text-center bg-light position-relative"
                                    id="preview_container_image_3">
                                    @if($heroMedia->image_3)
                                        <img src="{{ $heroMedia->image_3 }}" alt="" class="rounded"
                                            style="height: 100px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                            onclick="deleteHeroImage('image_3')" title="Remove Image">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <div class="text-muted d-flex align-items-center justify-content-center"
                                            style="height: 100px;">No Image</div>
                                    @endif
                                </div>
                                <input type="file" name="image_3"
                                    class="form-control @error('image_3') is-invalid @enderror" accept="image/*"
                                    onchange="previewImage(this, 'preview_container_image_3')">
                                <div class="form-text small">Rec: 500x500px (Square transparent PNG)</div>
                                @error('image_3')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Title (Main Heading)</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $heroMedia->title) }}" placeholder="e.g. Summer Collection 2026">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Subtitle (Small Badge Text)</label>
                                <input type="text" name="subtitle"
                                    class="form-control @error('subtitle') is-invalid @enderror"
                                    value="{{ old('subtitle', $heroMedia->subtitle) }}"
                                    placeholder="e.g. New Arrival, Featured, 50% Off">
                                @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Description (Short Text)</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Discover cutting-edge technology and innovative gadgets...">{{ old('description', $heroMedia->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Trust Badge 1 Text</label>
                                <input type="text" name="badge_1_text"
                                    class="form-control @error('badge_1_text') is-invalid @enderror"
                                    value="{{ old('badge_1_text', $heroMedia->badge_1_text) }}">
                                @error('badge_1_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Trust Badge 2 Text</label>
                                <input type="text" name="badge_2_text"
                                    class="form-control @error('badge_2_text') is-invalid @enderror"
                                    value="{{ old('badge_2_text', $heroMedia->badge_2_text) }}">
                                @error('badge_2_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Redirect Link (Optional)</label>
                                <input type="text" name="link_url"
                                    class="form-control @error('link_url') is-invalid @enderror"
                                    value="{{ old('link_url', $heroMedia->link_url) }}">
                                @error('link_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Watch Video Link (Optional)</label>
                                <input type="text" name="video_url"
                                    class="form-control @error('video_url') is-invalid @enderror"
                                    value="{{ old('video_url', $heroMedia->video_url) }}"
                                    placeholder="https://youtube.com/watch?v=...">
                                @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Background Color (Optional if using Image)</label>
                                <div class="input-group">
                                    <span class="input-group-text p-1">
                                        <input type="color" class="form-control form-control-color border-0"
                                            id="editBgColorPicker"
                                            value="{{ old('bg_color', $heroMedia->bg_color ?? '#f3f4f6') }}"
                                            title="Choose color">
                                    </span>
                                    <input type="text" name="bg_color" id="editBgColorHex"
                                        class="form-control @error('bg_color') is-invalid @enderror"
                                        value="{{ old('bg_color', $heroMedia->bg_color ?? '#f3f4f6') }}"
                                        placeholder="#ffffff">
                                </div>
                                <div class="form-text small">Enter hex code (e.g. #3f72af) or use the picker.</div>
                                @error('bg_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Background Image (Overrides Gradient)</label>
                                <div class="mb-2 border rounded p-1 text-center bg-light position-relative"
                                    id="preview_container_background_image">
                                    @if($heroMedia->background_image)
                                        <img src="{{ $heroMedia->background_image }}" alt="" class="rounded"
                                            style="height: 100px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                            onclick="deleteHeroImage('background_image')" title="Remove Image">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <div class="text-muted d-flex align-items-center justify-content-center"
                                            style="height: 100px;">No BG Image</div>
                                    @endif
                                </div>
                                <input type="file" name="background_image"
                                    class="form-control @error('background_image') is-invalid @enderror" accept="image/*"
                                    onchange="previewImage(this, 'preview_container_background_image')">
                                <div class="form-text small">Rec: 1920x800px (JPG/WEBP)</div>
                                @error('background_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mobile Image (Phone View Mode)</label>
                                <div class="mb-2 border rounded p-1 text-center bg-light position-relative"
                                    id="preview_container_mobile_image">
                                    @if($heroMedia->mobile_image)
                                        <img src="{{ $heroMedia->mobile_image }}" alt="" class="rounded"
                                            style="height: 100px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                            onclick="deleteHeroImage('mobile_image')" title="Remove Image">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <div class="text-muted d-flex align-items-center justify-content-center"
                                            style="height: 100px;">No Image</div>
                                    @endif
                                </div>
                                <input type="file" name="mobile_image"
                                    class="form-control @error('mobile_image') is-invalid @enderror" accept="image/*"
                                    onchange="previewImage(this, 'preview_container_mobile_image')">
                                <div class="form-text small">Optional: Shown only on mobile devices.</div>
                                @error('mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <script>
                                document.getElementById('editBgColorPicker').addEventListener('input', function () {
                                    document.getElementById('editBgColorHex').value = this.value;
                                });
                                document.getElementById('editBgColorHex').addEventListener('input', function () {
                                    if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                                        document.getElementById('editBgColorPicker').value = this.value;
                                    }
                                });
                            </script>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $heroMedia->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">Set as active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.hero-media.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
@endsection

@push('admin-scripts')
    <script>
        function deleteHeroImage(field) {
            if (!confirm('Are you sure you want to remove this image?')) return;

            fetch("{{ route('admin.hero-media.delete-image', $heroMedia->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ field: field })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while removing the image.');
                });
        }

        function previewImage(input, containerId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var container = document.getElementById(containerId);
                    // Simple preview without delete button
                    container.innerHTML = `
                                                <img src="${e.target.result}" class="rounded" style="height: 100px; width: 100%; object-fit: cover;">
                                            `;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush