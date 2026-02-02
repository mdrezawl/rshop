@extends('installer.layout')

@section('title', 'Database Setup')

@section('content')
    <div class="step-indicator">
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step active"></div>
        <div class="step"></div>
    </div>

    <div class="text-center mb-4">
        <div class="display-1 text-primary mb-3">
            <i class="fas fa-database"></i>
        </div>
        <h5>Database Connection Successful!</h5>
        <p class="text-muted">Now we need to setup the database tables and seed initial data.</p>
    </div>

    <form action="{{ route('installer.database.migrate') }}" method="POST">
        @csrf
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg"
                onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Setting up...'; this.disabled=true; this.form.submit();">
                Run Migrations & Seed <i class="fas fa-cogs ms-2"></i>
            </button>
        </div>
        <p class="text-muted small text-center mt-3">This process may take a few seconds.</p>
    </form>
@endsection