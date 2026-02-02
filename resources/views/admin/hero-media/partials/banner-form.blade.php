<div class="row g-4">
    <!-- Image Upload -->
    <div class="col-md-4">
        <label class="form-label fw-bold">Banner Image</label>
        <div class="card shadow-sm">
            <div class="card-body text-center p-3">
                @if($banner->image)
                    <img src="{{ $banner->image }}" class="img-fluid rounded mb-3"
                        style="max-height: 150px; object-fit: cover;" alt="Current Banner">
                @else
                    <div class="text-muted py-4 mb-3 border rounded bg-light">
                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                        No Image
                    </div>
                @endif
                <input type="file" name="banners[{{ $slot }}][image]" class="form-control form-control-sm"
                    accept="image/*">
                <div class="form-text small mt-2">Recommended size: {{ $slot == 'left' ? '800x600' : '400x300' }}px
                </div>

                <hr class="my-3">

                <label class="form-label fw-bold small">Mobile View Image</label>
                @if($banner->mobile_image)
                    <img src="{{ $banner->mobile_image }}" class="img-fluid rounded mb-2"
                        style="max-height: 100px; object-fit: cover;" alt="Mobile Banner">
                @endif
                <input type="file" name="banners[{{ $slot }}][mobile_image]" class="form-control form-control-sm"
                    accept="image/*">
                <div class="form-text small mt-1">Show on phones</div>
            </div>
        </div>
    </div>

    <!-- Text Fields -->
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Title (Heading)</label>
                <input type="text" name="banners[{{ $slot }}][title]" class="form-control"
                    value="{{ old("banners.{$slot}.title", $banner->title) }}"
                    placeholder="{{ $titlePlaceholder ?? 'Enter title' }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Subtitle (Badge/Top Label)</label>
                <input type="text" name="banners[{{ $slot }}][subtitle]" class="form-control"
                    value="{{ old("banners.{$slot}.subtitle", $banner->subtitle) }}" placeholder="e.g. New Arrival">
            </div>

            <div class="col-12">
                <label class="form-label">Description / Main Text</label>
                <textarea name="banners[{{ $slot }}][description]" class="form-control" rows="2"
                    placeholder="{{ $descPlaceholder ?? 'Enter description' }}">{{ old("banners.{$slot}.description", $banner->description) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Button Text / Badge 1</label>
                <input type="text" name="banners[{{ $slot }}][badge_1_text]" class="form-control"
                    value="{{ old("banners.{$slot}.badge_1_text", $banner->badge_1_text) }}"
                    placeholder="e.g. Explore Now">
            </div>

            <div class="col-md-6">
                <label class="form-label">Badge 2 (Optional)</label>
                <input type="text" name="banners[{{ $slot }}][badge_2_text]" class="form-control"
                    value="{{ old("banners.{$slot}.badge_2_text", $banner->badge_2_text) }}"
                    placeholder="e.g. Verified">
            </div>

            <div class="col-12">
                <label class="form-label">Link URL</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                    <input type="text" name="banners[{{ $slot }}][link_url]" class="form-control"
                        value="{{ old("banners.{$slot}.link_url", $banner->link_url) }}"
                        placeholder="https://... or route name">
                </div>
            </div>

            <input type="hidden" name="banners[{{ $slot }}][slot]" value="{{ $slot }}">
            <!-- Sort order hidden, default handled by controller or DB default -->

            <div class="col-12 text-end mt-2">
                <div class="form-check form-switch d-inline-block">
                    <input class="form-check-input" type="checkbox" role="switch" id="activeSwitch{{ $slot }}"
                        name="banners[{{ $slot }}][is_active]" {{ $banner->is_active ? 'checked' : '' }}>
                    <label class="form-check-label ms-2" for="activeSwitch{{ $slot }}">
                        Banner Visible
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>