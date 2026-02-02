@extends('installer.layout')

@section('title', 'Admin Setup')

@section('content')
    <div class="step-indicator">
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step active"></div>
    </div>

    <div class="text-center mb-4">
        <h5>Create Admin Account</h5>
        <p class="text-muted">Setup the super admin account for your dashboard.</p>
    </div>

    <form action="{{ route('installer.admin.save') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Admin Name</label>
            <input type="text" name="name" class="form-control" required placeholder="John Doe" value="{{ old('name') }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Admin Email</label>
            <input type="email" name="email" class="form-control" required placeholder="admin@example.com"
                value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="********">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required placeholder="********">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
                Create Admin & Finish <i class="fas fa-check-circle ms-2"></i>
            </button>
        </div>
    </form>
@endsection