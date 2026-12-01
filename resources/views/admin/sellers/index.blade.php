@extends('layouts.admin')

@section('admin-title', 'Manage Sellers')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Seller List</span>
            <form action="{{ route('admin.sellers.index') }}" method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: 150px;"
                    onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search shop..."
                        value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.sellers.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Shop</th>
                            <th>Account Type</th>
                            <th>Contact</th>
                            <th>Products</th>
                            <th>Orders</th>
                            <th>Admin Earnings</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Subscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sellers as $seller)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-3"
                                            style="width: 48px; height: 48px; overflow: hidden;">
                                            @if($seller->logo)
                                                <img src="{{ strpos($seller->logo, 'http') === false ? asset('uploads/' . $seller->logo) : $seller->logo }}"
                                                    alt="" class="w-100 h-100" style="object-fit: cover;">
                                            @else
                                                <i class="fas fa-store text-muted"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $seller->shop_name }}</div>
                                            <div class="small text-muted">Joined: {{ $seller->created_at->format('M d, Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ ($seller->account_type ?? 'personal') === 'business' ? 'primary' : 'info' }}-subtle text-{{ ($seller->account_type ?? 'personal') === 'business' ? 'primary' : 'info' }} rounded-pill px-3">
                                        {{ ucfirst($seller->account_type ?? 'personal') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small"><i class="fas fa-envelope me-1 text-muted"></i> {{ $seller->email }}
                                    </div>
                                    <div class="small"><i class="fas fa-phone me-1 text-muted"></i>
                                        {{ $seller->phone ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-primary-subtle text-primary px-3">{{ $seller->products()->count() }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-3">{{ $seller->orders()->count() }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">
                                        {{ $currentCurrency ?? '$' }}{{ number_format($seller->admin_earnings ?? 0, 2) }}
                                    </div>
                                    <small class="text-muted">Commission</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">
                                        {{ $currentCurrency ?? '$' }}{{ number_format($seller->balance, 2) }}</div>
                                    @if($seller->pending_balance > 0)
                                        <div class="small text-muted">Pending:
                                            {{ $currentCurrency ?? '$' }}{{ number_format($seller->pending_balance, 2) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusClass = match ($seller->status) {
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'suspended' => 'danger',
                                            'rejected' => 'secondary',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} rounded-pill px-3">
                                        {{ ucfirst($seller->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($seller->hasActiveSubscription())
                                        <div class="fw-bold text-success">{{ $seller->subscription->plan->name }}</div>
                                        <small class="text-muted">Exp:
                                            {{ $seller->subscription->end_date->format('M d, Y') }}</small>
                                    @else
                                        <span class="badge bg-light text-muted border">No Plan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.sellers.show', $seller->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                            data-bs-target="#resetPassword{{ $seller->id }}">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <form action="{{ route('admin.sellers.destroy', $seller->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this seller? This will also affect their products.')"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Reset Password Modal -->
                                    <div class="modal fade" id="resetPassword{{ $seller->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reset Password: {{ $seller->shop_name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.sellers.update-password', $seller->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label">New Password</label>
                                                            <div class="input-group">
                                                                <input type="password" name="password" id="password{{ $seller->id }}" class="form-control"
                                                                    required minlength="8">
                                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password{{ $seller->id }}', this)">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Confirm Password</label>
                                                            <div class="input-group">
                                                                <input type="password" name="password_confirmation" id="password_confirmation{{ $seller->id }}"
                                                                    class="form-control" required minlength="8">
                                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password_confirmation{{ $seller->id }}', this)">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="form-check mt-2">
                                                            <input class="form-check-input" type="checkbox" id="show_password_toggle_{{ $seller->id }}" onchange="toggleBothPasswordsSellerIndex({{ $seller->id }}, this)">
                                                            <label class="form-check-label text-muted small user-select-none" for="show_password_toggle_{{ $seller->id }}" style="cursor: pointer;">
                                                                Show password
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary text-white">Update
                                                            Password</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No sellers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($sellers->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $sellers->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection

@push('admin-scripts')
<script>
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
    }

    function toggleBothPasswordsSellerIndex(sellerId, checkbox) {
        const p1 = document.getElementById('password' + sellerId);
        const p2 = document.getElementById('password_confirmation' + sellerId);
        const isShow = checkbox.checked;
        const newType = isShow ? 'text' : 'password';
        
        if (p1) p1.type = newType;
        if (p2) p2.type = newType;
        
        const modal = checkbox.closest('.modal-content');
        if (modal) {
            modal.querySelectorAll('.input-group button i').forEach(icon => {
                if (isShow) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        }
    }
</script>
@endpush