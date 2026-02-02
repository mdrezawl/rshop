@extends('layouts.admin')

@section('admin-title', 'Edit Delivery Method')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.delivery-options.update', $deliveryOption->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">Update Configuration</div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Carrier/Method Name <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $deliveryOption->title) }}" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Change Logo (Optional)</label>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rounded border p-1 d-inline-block bg-white me-3"
                                        style="width: 60px; height: 60px;">
                                        @if($deliveryOption->logo)
                                            <img src="{{ $deliveryOption->logo }}" alt="" class="w-100 h-100 rounded"
                                                style="object-fit: contain;">
                                        @else
                                            <div
                                                class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-light rounded">
                                                <i class="fas fa-truck"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                                        accept="image/*">
                                </div>
                                @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Inside City Price ({{ $currentCurrency ?? '$' }}) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                    <input type="number" step="0.01" name="inside_price"
                                        class="form-control @error('inside_price') is-invalid @enderror"
                                        value="{{ old('inside_price', $deliveryOption->inside_price) }}" required>
                                </div>
                                @error('inside_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Outside City Price ({{ $currentCurrency ?? '$' }}) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                    <input type="number" step="0.01" name="outside_price"
                                        class="form-control @error('outside_price') is-invalid @enderror"
                                        value="{{ old('outside_price', $deliveryOption->outside_price) }}" required>
                                </div>
                                @error('outside_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $deliveryOption->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">Enable this delivery method</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.delivery-options.index') }}" class="btn btn-outline-secondary">Back to
                            List</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection