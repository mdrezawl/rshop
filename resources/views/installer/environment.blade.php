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
            <input type="text" name="app_name" class="form-control" value="Rshop" required>
        </div>

        <div class="mb-3">
            <label class="form-label">App URL</label>
            <input type="url" name="app_url" class="form-control" value="{{ request()->getSchemeAndHttpHost() }}" required>
        </div>

        <hr class="my-4">
        <h6 class="mb-3">Database Connection</h6>

        @php
            $hasBundledSqlite = file_exists(database_path('database.sqlite'));
            $selectedDriver = old('db_connection', $hasBundledSqlite ? 'sqlite' : 'mysql');
        @endphp

        <div class="mb-3">
            <label class="form-label fw-semibold">Database Engine</label>
            <select name="db_connection" id="dbConnectionSelect" class="form-select" onchange="toggleDbFields()">
                <option value="sqlite" {{ $selectedDriver === 'sqlite' ? 'selected' : '' }}>SQLite (Zero-Config — No Separate SQL Setup Needed)</option>
                <option value="mysql" {{ $selectedDriver === 'mysql' ? 'selected' : '' }}>MySQL / MariaDB (External Database Server)</option>
            </select>
        </div>

        <div id="sqliteInfoBox" class="alert alert-success py-2 px-3 small mb-3" style="display: {{ $selectedDriver === 'sqlite' ? 'block' : 'none' }};">
            <strong>Zero-Config SQLite Ready:</strong> Uses <code>database/database.sqlite</code> directly inside your hosting folder — no MySQL database user or password setup required.
            <input type="hidden" name="sqlite_database" value="database/database.sqlite">
        </div>

        <div id="mysqlFieldsGroup" class="row g-3" style="display: {{ $selectedDriver === 'mysql' ? 'flex' : 'none' }};">
            <div class="col-md-8">
                <label class="form-label">Database Host</label>
                <input type="text" name="db_host" class="form-control mysql-required" value="{{ old('db_host', '127.0.0.1') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Port</label>
                <input type="text" name="db_port" class="form-control mysql-required" value="{{ old('db_port', '3306') }}">
            </div>
            <div class="col-md-12">
                <label class="form-label">Database Name</label>
                <input type="text" name="db_database" class="form-control mysql-required" value="{{ old('db_database') }}" placeholder="rshop_db">
            </div>
            <div class="col-md-6">
                <label class="form-label">Username</label>
                <input type="text" name="db_username" class="form-control mysql-required" value="{{ old('db_username') }}" placeholder="root">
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

    <script>
        function toggleDbFields() {
            const driver = document.getElementById('dbConnectionSelect').value;
            const isSqlite = driver === 'sqlite';
            document.getElementById('sqliteInfoBox').style.display = isSqlite ? 'block' : 'none';
            document.getElementById('mysqlFieldsGroup').style.display = isSqlite ? 'none' : 'flex';
            document.querySelectorAll('.mysql-required').forEach(el => {
                el.required = !isSqlite;
                el.disabled = isSqlite;
            });
        }
        document.addEventListener('DOMContentLoaded', toggleDbFields);
    </script>
@endsection