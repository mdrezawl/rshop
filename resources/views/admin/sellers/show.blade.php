@extends('layouts.admin')

@section('admin-title', 'Seller Details: ' . $seller->shop_name)

@section('admin-content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto"
                            style="width: 120px; height: 120px; overflow: hidden; border: 1px solid #eee;">
                            @if($seller->logo)
                                <img src="{{ strpos($seller->logo, 'http') === false ? asset('uploads/' . $seller->logo) : $seller->logo }}"
                                    alt="" class="w-100 h-100" style="object-fit: cover;">
                            @else
                                <i class="fas fa-store fa-3x text-muted"></i>
                            @endif
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $seller->shop_name }}</h4>
                    <p class="text-muted small mb-3">Since {{ $seller->created_at->format('M d, Y') }}</p>

                    <hr>

                    <form action="{{ route('admin.sellers.update-status', $seller->id) }}" method="POST" class="mb-4">
                        @csrf
                        @method('PUT')
                        <label class="form-label small text-muted d-block text-start">Account Status</label>
                        <div class="input-group">
                            <select name="status" class="form-select">
                                <option value="pending" {{ $seller->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $seller->status === 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="suspended" {{ $seller->status === 'suspended' ? 'selected' : '' }}>Suspended
                                </option>
                                <option value="rejected" {{ $seller->status === 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                            </select>
                            <button class="btn btn-primary text-white" type="submit">Update</button>
                        </div>
                    </form>

                    <button type="button" class="btn btn-warning w-100 mb-4" data-bs-toggle="modal"
                        data-bs-target="#resetPasswordModal">
                        <i class="fas fa-key me-2"></i> Reset Password
                    </button>

                    <!-- Reset Password Modal -->
                    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Reset Seller Password</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.sellers.update-password', $seller->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body text-start">
                                        <div class="mb-3">
                                            <label class="form-label">New Password</label>
                                            <div class="input-group">
                                                <input type="password" name="password" id="reset_seller_password" class="form-control" required
                                                    minlength="8" placeholder="Enter new password">
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('reset_seller_password', this)" title="Show/Hide Password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Confirm Password</label>
                                            <div class="input-group">
                                                <input type="password" name="password_confirmation" id="reset_seller_password_confirmation" class="form-control"
                                                    required minlength="8" placeholder="Confirm new password">
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('reset_seller_password_confirmation', this)" title="Show/Hide Password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="show_seller_password_toggle" onchange="toggleBothPasswords(this)">
                                            <label class="form-check-label text-muted small user-select-none" for="show_seller_password_toggle" style="cursor: pointer;">
                                                Show password
                                            </label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary text-white">Update Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="text-start">
                        <div class="mb-3">
                            <label class="small text-muted d-block">Contact Email</label>
                            <span class="fw-semibold">{{ $seller->email }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted d-block">Phone Number</label>
                            <span class="fw-semibold">{{ $seller->phone ?? 'Not Provided' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted d-block">Location</label>
                            <span class="fw-semibold small">{{ $seller->address ?? 'No Address' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header small fw-bold">Seller Description</div>
                <div class="card-body">
                    <p class="small text-muted mb-0">
                        {{ $seller->description ?: 'No description provided by seller.' }}
                    </p>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header small fw-bold">Business Information</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="small text-muted d-block">Business Tax ID / SSN</label>
                        <span class="fw-semibold">{{ $seller->business_tax_id ?: 'N/A' }}</span>
                    </div>
                    @if($seller->business_entity_classification)
                        <div class="mb-3">
                            <label class="small text-muted d-block">Entity Classification (US)</label>
                            <span class="badge bg-light text-dark border">{{ $seller->business_entity_classification }}</span>
                        </div>
                    @endif
                    @if($seller->non_us_entity_type)
                        <div class="mb-3">
                            <label class="small text-muted d-block">Entity Type (Non-US)</label>
                            <span class="badge bg-light text-dark border">{{ $seller->non_us_entity_type }}</span>
                        </div>
                    @endif
                    @if($seller->gs1_company_prefix)
                        <div class="mb-3">
                            <label class="small text-muted d-block">GS1 Company Prefix</label>
                            <span class="fw-mono bg-light px-2 py-1 rounded small">{{ $seller->gs1_company_prefix }}</span>
                        </div>
                    @endif

                    <div class="mt-4 pt-3 border-top">
                        <label class="small text-muted d-block mb-3">Identity Verification</label>
                        @if($seller->personal_id)
                            @php
                                $extension = pathinfo($seller->personal_id, PATHINFO_EXTENSION);
                                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp']);
                                $fileUrl = Storage::url($seller->personal_id);
                            @endphp

                            @if($isImage)
                                <div class="mb-2">
                                    <div class="ratio ratio-16x9">
                                        <img src="{{ $fileUrl }}" alt="ID Document" class="img-fluid rounded border bg-light"
                                            style="object-fit: contain; cursor: pointer;" data-bs-toggle="modal"
                                            data-bs-target="#idDocumentModal">
                                    </div>
                                </div>
                            @endif

                            <button type="button" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal"
                                data-bs-target="#idDocumentModal">
                                <i class="fas {{ $isImage ? 'fa-image' : 'fa-file-pdf' }} me-2"></i>
                                View {{ strtoupper($extension) }} Document
                            </button>
                        @else
                            <div class="alert alert-warning small mb-0">
                                <i class="fas fa-exclamation-triangle me-1"></i> No ID document uploaded
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header small fw-bold">Commission Settings</div>
                <div class="card-body">
                    <form action="{{ route('admin.sellers.update-commission', $seller->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_commission_enabled"
                                id="is_commission_enabled" {{ $seller->is_commission_enabled ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_commission_enabled">Enable Commission</label>
                            <div class="form-text small" style="font-size: 0.75rem;">If disabled, no commission will be
                                deducted from sales.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Commission Rate (%)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" name="commission_rate"
                                    class="form-control" value="{{ $seller->commission_rate }}">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sm btn-primary w-100">Update Commission</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100">
                        <div class="stat-label">Active Products</div>
                        <div class="stat-value">{{ $seller->products()->count() }}</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100">
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ $seller->orders()->count() }}</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100">
                        <div class="stat-label">Total Sales</div>
                        <div class="stat-value text-primary">
                            {{ $currentCurrency ?? '$' }}{{ number_format($seller->orders()->where('payment_status', 'paid')->sum('total_price'), 2) }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card h-100">
                        <div class="stat-label">Wallet Balance</div>
                        <div class="stat-value text-success">
                            {{ $currentCurrency ?? '$' }}{{ number_format($seller->balance, 2) }}
                        </div>
                        @if($seller->pending_balance > 0)
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                Pending: {{ $currentCurrency ?? '$' }}{{ number_format($seller->pending_balance, 2) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Products -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent Products</span>
                    <a href="{{ route('admin.products.index') }}?seller={{ $seller->id }}"
                        class="btn btn-sm btn-link text-primary p-0">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($seller->products()->latest()->take(5)->get() as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($product->image)
                                                    <img src="{{ strpos($product->image, 'http') === false ? asset('uploads/' . $product->image) : $product->image }}"
                                                        alt="" class="rounded me-2"
                                                        style="width: 32px; height: 32px; object-fit: cover;">
                                                @endif
                                                <span class="small fw-semibold">{{ Str::limit($product->name, 25) }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $currentCurrency ?? '$' }}{{ number_format($product->price, 2) }}</td>
                                        <td>{{ $product->stock }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $product->status ? 'success' : 'danger' }}-subtle text-{{ $product->status ? 'success' : 'danger' }} small">
                                                {{ $product->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">No products uploaded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent Orders</span>
                    <a href="{{ route('admin.orders.index') }}?seller={{ $seller->id }}"
                        class="btn btn-sm btn-link text-primary p-0">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($seller->orders()->latest()->take(5)->get() as $order)
                                    <tr>
                                        <td><span class="fw-bold small">#{{ $order->order_number ?? $order->id }}</span></td>
                                        <td>
                                            <div class="small fw-semibold">{{ $order->user->name ?? 'Guest' }}</div>
                                        </td>
                                        <td class="small">
                                            {{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info small">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">No orders recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- ID Document Modal -->
    <div class="modal fade" id="idDocumentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Identity Verification Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 text-center bg-light">
                    @if($seller->personal_id)
                        @php
                            $ext = pathinfo($seller->personal_id, PATHINFO_EXTENSION);
                            $isImg = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']);
                            $url = Storage::url($seller->personal_id);
                        @endphp

                        @if($isImg)
                            <img src="{{ $url }}" class="img-fluid" alt="ID Document">
                        @else
                            <iframe src="{{ $url }}" style="width: 100%; height: 80vh;" frameborder="0"></iframe>
                        @endif
                    @endif
                </div>
            </div>
        </div>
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
        
        // Synchronize checkbox state
        const p1 = document.getElementById('reset_seller_password');
        const p2 = document.getElementById('reset_seller_password_confirmation');
        const chk = document.getElementById('show_seller_password_toggle');
        if (chk && p1 && p2) {
            chk.checked = (p1.type === 'text' && p2.type === 'text');
        }
    }

    function toggleBothPasswords(checkbox) {
        const p1 = document.getElementById('reset_seller_password');
        const p2 = document.getElementById('reset_seller_password_confirmation');
        const isShow = checkbox.checked;
        const newType = isShow ? 'text' : 'password';
        
        if (p1) p1.type = newType;
        if (p2) p2.type = newType;
        
        document.querySelectorAll('#resetPasswordModal .input-group button i').forEach(icon => {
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