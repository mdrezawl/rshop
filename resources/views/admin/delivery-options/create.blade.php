@extends('layouts.admin')

@section('admin-title', 'Add New Delivery Method')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.delivery-options.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">Delivery Configuration</div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Carrier/Method Name <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="e.g. RedX Courier" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Logo (Optional)</label>
                                <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                                    accept="image/*">
                                @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Inside City Price ({{ $currentCurrency ?? '$' }}) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                    <input type="number" step="0.01" name="inside_price"
                                        class="form-control @error('inside_price') is-invalid @enderror"
                                        value="{{ old('inside_price', 60) }}" required>
                                </div>
                                @error('inside_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Outside City Price ({{ $currentCurrency ?? '$' }}) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                    <input type="number" step="0.01" name="outside_price"
                                        class="form-control @error('outside_price') is-invalid @enderror"
                                        value="{{ old('outside_price', 120) }}" required>
                                </div>
                                @error('outside_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                    <label class="form-check-label" for="isActive">Enable this delivery method</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.delivery-options.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Create Method</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection