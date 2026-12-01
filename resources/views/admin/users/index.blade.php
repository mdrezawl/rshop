@extends('layouts.admin')

@section('admin-title', 'Manage Users')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>User List</span>
            <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search users..."
                        value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Phone</th>
                            <th>Joined Date</th>
                            <th>Total Orders</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width: 40px; height: 40px;">
                                            @if($user->profile_image)
                                                <img src="{{ strpos($user->profile_image, 'http') === false ? asset('uploads/' . $user->profile_image) : $user->profile_image }}"
                                                    alt="" class="rounded-circle w-100 h-100" style="object-fit: cover;">
                                            @else
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $user->name }}</div>
                                            <div class="small text-muted">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->phone ?? 'N/A' }}</td>
                                <td>
                                    <div class="small">{{ $user->created_at->format('M d, Y') }}</div>
                                    <div class="small text-muted">{{ $user->created_at->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-3">{{ $user->orders()->count() }}
                                        Orders</span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                            onclick="openPasswordModal('{{ $user->id }}', '{{ $user->name }}')">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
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
                                <td colspan="5" class="text-center py-4 text-muted">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $users->onEachSide(1)->links() }}
            </div>
        @endif
    </div>

    <!-- Password Change Modal -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password for <span id="modalUserName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="passwordForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required
                                    minlength="8" placeholder="Enter new password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password', this)" title="Show/Hide Password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimum 8 characters.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" required minlength="8" placeholder="Confirm new password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password_confirmation', this)" title="Show/Hide Password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="show_user_password_toggle" onchange="toggleBothUserPasswords(this)">
                            <label class="form-check-label text-muted small user-select-none" for="show_user_password_toggle" style="cursor: pointer;">
                                Show password
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('admin-scripts')
    <script>
        function openPasswordModal(userId, userName) {
            const form = document.getElementById('passwordForm');
            const modalUserName = document.getElementById('modalUserName');

            // Set the form action URL
            form.action = "{{ route('admin.users.update-password', ':id') }}".replace(':id', userId);

            // Set the user name in the modal title
            modalUserName.textContent = userName;

            // Clear inputs
            document.getElementById('password').value = '';
            document.getElementById('password_confirmation').value = '';
            document.getElementById('password').type = 'password';
            document.getElementById('password_confirmation').type = 'password';
            const chk = document.getElementById('show_user_password_toggle');
            if (chk) chk.checked = false;
            document.querySelectorAll('#passwordModal .input-group button i').forEach(icon => {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            });

            // Show the modal
            new bootstrap.Modal(document.getElementById('passwordModal')).show();
        }

        function togglePasswordVisibility(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
            
            const p1 = document.getElementById('password');
            const p2 = document.getElementById('password_confirmation');
            const chk = document.getElementById('show_user_password_toggle');
            if (chk && p1 && p2) {
                chk.checked = (p1.type === 'text' && p2.type === 'text');
            }
        }

        function toggleBothUserPasswords(checkbox) {
            const p1 = document.getElementById('password');
            const p2 = document.getElementById('password_confirmation');
            const isShow = checkbox.checked;
            const newType = isShow ? 'text' : 'password';
            
            if (p1) p1.type = newType;
            if (p2) p2.type = newType;
            
            document.querySelectorAll('#passwordModal .input-group button i').forEach(icon => {
                if (isShow) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        }
    </script>
@endpush