@extends('layouts.admin')

@section('admin-title', 'Create Manager')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.managers.store') }}" method="POST">
                @csrf

                <div class="card mb-4">
                    <div class="card-header">Manager Details</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">Access Permissions</div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">Check the modules this manager is allowed to access and manage.</p>

                        <div class="mb-3">
                            <div class="form-check form-switch p-3 border rounded bg-info-subtle">
                                <input class="form-check-input" type="checkbox" name="is_super_admin" value="1" id="is_super_admin">
                                <label class="form-check-label fw-bold" for="is_super_admin">
                                    <i class="fas fa-crown text-warning me-1"></i> Make Super Admin
                                </label>
                                <div class="form-text">Super admins have full access to all modules and settings.</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            @php
                                $modules = [
                                    'dashboard' => 'Dashboard Access',
                                    'orders' => 'Order Management',
                                    'products' => 'Product Management',
                                    'categories' => 'Category Management',
                                    'flash_sales' => 'Flash Sales',
                                    'coupons' => 'Coupons',
                                    'affiliates' => 'Affiliate Management',
                                    'withdrawals' => 'Withdrawals & Finance',
                                    'sellers' => 'Seller Management',
                                    'users' => 'User Management',
                                    'reviews' => 'Product Reviews',
                                    'chat' => 'Live Chat',
                                    'settings' => 'Settings (Banner, Footer, Popups)',
                                ];
                            @endphp

                            @foreach($modules as $key => $label)
                                <div class="col-md-6 permission-item">
                                    <div class="form-check form-switch p-3 border rounded bg-light">
                                        <input class="form-check-input" type="checkbox" name="permissions[{{ $key }}]" value="1"
                                            id="perm_{{ $key }}">
                                        <label class="form-check-label fw-medium" for="perm_{{ $key }}">{{ $label }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.managers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Create Manager Account</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@push('admin-scripts')
<script>
    document.getElementById('is_super_admin').addEventListener('change', function() {
        const permissionItems = document.querySelectorAll('.permission-item');
        permissionItems.forEach(item => {
            item.style.opacity = this.checked ? '0.5' : '1';
            item.style.pointerEvents = this.checked ? 'none' : 'auto';
        });
    });
</script>
@endpush
@endsection