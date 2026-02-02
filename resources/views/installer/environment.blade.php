@extends('installer.layout')

@section('title', 'Environment Settings')

@section('content')
    <div class="step-indicator">
        <div class="step completed"></div>
        <div class="step active"></div>
        <div class="step"></div>
        <div class="step"></div>
    </div>

    <h5 class="mb-4">2. Environment Configuration</h5>

    <form action="{{ route('installer.environment.save') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">App Name</label>
            <input type="text" name="app_name" class="form-control" value="Rubbyn" required>
        </div>

        <div class="mb-3">
            <label class="form-label">App URL</label>
            <input type="url" name="app_url" class="form-control" value="{{ request()->getSchemeAndHttpHost() }}" required>
        </div>

        <hr class="my-4">
        <h6 class="mb-3">Database Connection</h6>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Database Host</label>
                <input type="text" name="db_host" class="form-control" value="127.0.0.1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Port</label>
                <input type="text" name="db_port" class="form-control" value="3306" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Database Name</label>
                <input type="text" name="db_database" class="form-control" required placeholder="rubbyn_db">
            </div>
            <div class="col-md-6">
                <label class="form-label">Username</label>
                <input type="text" name="db_username" class="form-control" required placeholder="root">
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="db_password" class="form-control" placeholder="">
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
                Save & Test Connection <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </form>
@endsection