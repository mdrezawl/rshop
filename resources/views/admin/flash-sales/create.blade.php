@extends('layouts.admin')

@section('admin-title', 'Create Flash Sale Campaign')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.flash-sales.store') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header">Campaign Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="e.g. Winter Clearance 2026" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text text-muted">Internal name for identification.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Display Title</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="e.g. Flash Deals ⚡">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text text-muted">Large title shown on homepage.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Display Subtitle</label>
                                <input type="text" name="subtitle"
                                    class="form-control @error('subtitle') is-invalid @enderror"
                                    value="{{ old('subtitle') }}" placeholder="e.g. Limited time offers - Hurry up!">
                                @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text text-muted">Short description shown below the title.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Start Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_time"
                                    class="form-control @error('start_time') is-invalid @enderror"
                                    value="{{ old('start_time', date('Y-m-d\TH:i')) }}" required>
                                @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_time"
                                    class="form-control @error('end_time') is-invalid @enderror"
                                    value="{{ old('end_time') }}" required>
                                @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                    <label class="form-check-label" for="isActive">Set as active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.flash-sales.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Create Campaign</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection