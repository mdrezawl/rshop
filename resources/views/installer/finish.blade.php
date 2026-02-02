@extends('installer.layout')

@section('title', 'Installation Complete')

@section('content')
    <div class="step-indicator">
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step completed"></div>
    </div>

    <div class="text-center">
        <div class="display-1 text-success mb-3">
            <i class="fas fa-check-circle"></i>
        </div>
        <h4 class="mb-3">Installation Complete!</h4>
        <p class="text-muted mb-4">You have successfully installed the application.</p>

        <div class="card bg-light border-0 mb-4 text-start">
            <div class="card-body">
                <h6><i class="fas fa-info-circle me-2"></i>Default Credentials</h6>
                <p class="mb-1"><strong>Admin URL:</strong> <a
                        href="{{ url('/admin/login') }}">{{ url('/admin/login') }}</a></p>
                <p class="mb-1"><strong>Email:</strong> admin@admin.com</p>
                <p class="mb-0"><strong>Password:</strong> password</p>
            </div>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Go to Website</a>
            <a href="{{ url('/admin/login') }}" class="btn btn-outline-secondary">Login to Admin</a>
        </div>
    </div>
@endsection