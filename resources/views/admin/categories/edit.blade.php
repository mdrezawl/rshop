@extends('layouts.admin')

@section('admin-title', 'Edit Category: ' . $category->name)

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Category Details</div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $category->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                rows="3">{{ old('description', $category->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Parent Category</label>
                            <select name="parent_id" class="form-control">
                                <option value="">None</option>
                                @foreach($allCategories as $cat)
                                    @if($cat->id !== $category->id)
                                        <option value="{{ $cat->id }}" {{ $category->parent_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @foreach($cat->children as $child)
                                            @if($child->id !== $category->id)
                                                <option value="{{ $child->id }}" {{ $category->parent_id == $child->id ? 'selected' : '' }}>-- {{ $child->name }}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Custom Attributes (Optional)</label>
                            <div id="attributes-wrapper">
                                @if(is_array($category->attributes_schema))
                                    @foreach($category->attributes_schema as $attr)
                                         <div class="row mb-2 attribute-row">
                                            <div class="col-md-4">
                                                <input type="text" name="attr_name[]" class="form-control" value="{{ $attr['name'] }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <select name="attr_type[]" class="form-control">
                                                    <option value="text" {{ ($attr['type'] ?? 'text') == 'text' ? 'selected' : '' }}>Text</option>
                                                    <option value="number" {{ ($attr['type'] ?? 'text') == 'number' ? 'selected' : '' }}>Number</option>
                                                    <option value="select" {{ ($attr['type'] ?? 'text') == 'select' ? 'selected' : '' }}>Select</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" name="attr_options[]" class="form-control" placeholder="Options (comma separated)" value="{{ $attr['options'] ?? '' }}">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.attribute-row').remove()">X</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addAttributeField()">+ Add Attribute</button>
                            <div class="form-text">Define custom fields for products in this category (e.g., Size, Color, Author).</div>
                        </div>

                        <script>
                        function addAttributeField() {
                            let html = `
                            <div class="row mb-2 attribute-row">
                                <div class="col-md-4">
                                    <input type="text" name="attr_name[]" class="form-control" placeholder="Name (e.g. Author)" required>
                                </div>
                                <div class="col-md-3">
                                    <select name="attr_type[]" class="form-control">
                                        <option value="text">Text</option>
                                        <option value="number">Number</option>
                                        <option value="select">Select</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="attr_options[]" class="form-control" placeholder="Options (comma separated)">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.attribute-row').remove()">X</button>
                                </div>
                            </div>`;
                            document.getElementById('attributes-wrapper').insertAdjacentHTML('beforeend', html);
                        }
                        </script>

                        <div class="mb-3">
                            <label class="form-label">Category Image</label>
                            @if($category->image)
                                <div class="mb-2">
                                    <img src="{{ strpos($category->image, 'http') === false ? asset('uploads/' . $category->image) : $category->image }}"
                                        alt="" style="width: 100px;" class="img-thumbnail">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                accept="image/*">
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Uploading a new image will replace the current one on Cloudinary.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block">Display Options</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_menu" id="is_menu" value="1" {{ $category->is_menu ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_menu">Show in Menu</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_header" id="is_header" value="1" {{ $category->is_header ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_header">Show in Header</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_under_slider" id="is_under_slider"
                                    value="1" {{ $category->is_under_slider ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_under_slider">Show Under Slider</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection