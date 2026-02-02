@extends('layouts.admin')

@section('admin-title', 'Redirect Manager')

@section('admin-content')
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">Add New Redirect</div>
                <div class="card-body">
                    <form action="{{ route('admin.seo.redirects.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Old Path (From)</label>
                            <input type="text" name="from_path" class="form-control" placeholder="/old-page" required>
                            <div class="form-text">Relative path (e.g. /about-us)</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New URL (To)</label>
                            <input type="text" name="to_url" class="form-control" placeholder="/new-page" required>
                            <div class="form-text">Absolute or relative URL</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Redirect Type</label>
                            <select name="type" class="form-select">
                                <option value="301">301 (Permanent)</option>
                                <option value="302">302 (Temporary)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Redirect</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Active Redirects</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Type</th>
                                    <th>Hits</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($redirects as $redirect)
                                    <tr>
                                        <td>{{ $redirect->from_path }}</td>
                                        <td>{{ $redirect->to_url }}</td>
                                        <td><span class="badge bg-secondary">{{ $redirect->type }}</span></td>
                                        <td>{{ $redirect->hits_count }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <form action="{{ route('admin.seo.redirects.destroy', $redirect->id) }}"
                                                    method="POST" onsubmit="return confirm('Delete?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"><i
                                                            class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No redirects found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $redirects->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection