@extends('layouts.admin')

@section('admin-title', 'Manage Popups')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Marketing Popups</span>
            <a href="{{ route('admin.popups.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create New Popup
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 20%">Preview</th>
                            <th>Title</th>
                            <th>Redirect Link</th>
                            <th>Target Page</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($popups as $popup)
                            <tr>
                                <td>
                                    <div class="rounded border bg-light p-1" style="width: 120px;">
                                        @if($popup->image)
                                            <img src="{{ $popup->image }}" alt="" class="w-100 rounded"
                                                style="aspect-ratio: 1/1; object-fit: cover;">
                                        @else
                                            <div class="text-center py-3 text-muted"><i class="fas fa-image"></i></div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $popup->title }}</div>
                                    <div class="small text-muted">Created: {{ $popup->created_at->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    @if($popup->link)
                                        <a href="{{ $popup->link }}" target="_blank"
                                            class="small text-primary text-decoration-none text-truncate d-inline-block"
                                            style="max-width: 200px;">
                                            <i class="fas fa-external-link-alt me-1"></i>{{ $popup->link }}
                                        </a>
                                    @else
                                        <span class="small text-muted">No Link</span>
                                    @endif
                                </td>
                                <td>
                                    @if($popup->page_route == '/' || $popup->page_route == null)
                                        <span class="badge bg-info">Home Page</span>
                                    @elseif($popup->page_route == '*')
                                        <span class="badge bg-success">All Pages</span>
                                    @else
                                        <code>{{ $popup->page_route }}</code>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.popups.toggle-status', $popup->id) }}" method="POST">
                                        @csrf
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" onChange="this.form.submit()" {{ $popup->is_active ? 'checked' : '' }}>
                                            <span
                                                class="badge bg-{{ $popup->is_active ? 'success' : 'danger' }}-subtle text-{{ $popup->is_active ? 'success' : 'danger' }}">
                                                {{ $popup->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.popups.edit', $popup->id) }}"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.popups.destroy', $popup->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this popup?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-bullhorn fa-3x mb-3"></i>
                                    <p>No popups found. Run a new promotion today!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($popups->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $popups->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection