@extends('layouts.admin')

@section('admin-title', 'Manage Managers')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Sub-Admins & Managers</span>
            <a href="{{ route('admin.managers.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Create New Manager
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Permissions</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admins as $admin)
                            <tr>
                                <td>
                                    {{ $admin->name }}
                                    @if($admin->id === auth()->guard('admin')->id())
                                        <span class="badge bg-primary-subtle text-primary ms-1" style="font-size: 0.65rem;">You</span>
                                    @endif
                                </td>
                                <td>{{ $admin->email }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($admin->role) }}</span></td>
                                <td>
                                    @if($admin->is_super_admin)
                                        <span class="badge bg-success">Full Access</span>
                                    @elseif(is_array($admin->permissions))
                                        @foreach($admin->permissions as $perm => $val)
                                            @if($val)
                                                <span class="badge bg-info-subtle text-info mb-1">{{ ucfirst($perm) }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-muted small">None</span>
                                    @endif
                                </td>
                                <td>{{ $admin->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.managers.edit', $admin->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Edit Admin">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        @if($admin->id !== auth()->guard('admin')->id())
                                            <form action="{{ route('admin.managers.destroy', $admin->id) }}" method="POST"
                                                id="delete-form-{{ $admin->id }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-btn" 
                                                    data-id="{{ $admin->id }}"
                                                    data-name="{{ $admin->name }}"
                                                    title="Delete Admin">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-users-slash fa-3x mb-3"></i>
                                    <p>No managers found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($admins->hasPages())
            <div class="card-footer">
                {{ $admins->links() }}
            </div>
        @endif
    </div>

    @push('admin-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const adminId = this.getAttribute('data-id');
                    const adminName = this.getAttribute('data-name');
                    
                    Swal.fire({
                        title: 'Are you sure?',
                        text: `You are about to delete manager "${adminName}". This action cannot be undone!`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                        borderRadius: '15px'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + adminId).submit();
                        }
                    });
                });
            });
        });
    </script>
    @endpush
@endsection