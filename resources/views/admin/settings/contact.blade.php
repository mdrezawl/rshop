@extends('layouts.admin')

@section('admin-title', 'Contact Page Configuration')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.settings.contact.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Contact Information</h5>
                        <a href="{{ route('admin.settings.edit') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Settings
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $settings->email) }}" placeholder="e.g. info@rubbyn.com">
                            <small class="text-muted">Separate multiple emails with a comma or new line if supported by
                                theme.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $settings->phone) }}" placeholder="e.g. +880 1234 567890">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Physical Address</label>
                            <textarea name="address" class="form-control" rows="3"
                                placeholder="e.g. Bashundhara City Shopping Complex, Level 4, Dhaka">{{ old('address', $settings->address) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Working Hours</label>
                            <textarea name="working_hours" class="form-control" rows="3"
                                placeholder="e.g. Saturday - Friday: 10:00 AM - 9:00 PM">{{ old('working_hours', $settings->working_hours) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Google Maps Embed</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Google Maps Iframe (src only or full tag)</label>
                            <textarea name="map_iframe" class="form-control" rows="4"
                                placeholder="Paste the <iframe ...> tag or just the source URL here">{{ old('map_iframe', $settings->map_iframe) }}</textarea>
                            <small class="text-muted">Go to Google Maps -> Share -> Embed a map -> Copy HTML. Paste it
                                here.</small>
                        </div>

                        @if($settings->map_iframe)
                            <div class="mt-3">
                                <label class="form-label d-block">Preview:</label>
                                <div class="ratio ratio-21x9 rounded border overflow-hidden">
                                    {!! str_contains($settings->map_iframe, '<iframe') ? $settings->map_iframe : '<iframe src="' . $settings->map_iframe . '"></iframe>' !!}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-5">
                    <button type="submit" class="btn btn-primary px-5 btn-lg">
                        <i class="fas fa-save me-2"></i>Save Contact Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection