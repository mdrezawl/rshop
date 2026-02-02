@extends('layouts.admin')

@section('admin-title', 'User Details: ' . $user->name)

@section('admin-content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                            style="width: 100px; height: 100px; font-size: 2.5rem;">
                            @if($user->profile_image)
                                <img src="{{ strpos($user->profile_image, 'http') === false ? asset('uploads/' . $user->profile_image) : $user->profile_image }}"
                                    alt="" class="rounded-circle w-100 h-100" style="object-fit: cover;">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">{{ $user->email }}</p>

                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2">Customer</span>
                        <span class="badge bg-success-subtle text-success px-3 py-2">Active</span>
                    </div>

                    <hr>

                    <div class="text-start">
                        <div class="mb-3">
                            <label class="small text-muted d-block">Phone Number</label>
                            <span class="fw-semibold">{{ $user->phone ?? 'Not Provided' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted d-block">Joined On</label>
                            <span class="fw-semibold">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        @if($user->email_verified_at)
                            <div class="mb-3 text-success">
                                <i class="fas fa-check-circle me-1"></i> Email Verified
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-4">
                <!-- Stats -->
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ $user->orders->count() }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-label">Total Spent</div>
                        <div class="stat-value">{{ $currentCurrency ?? '$' }}{{ number_format($user->orders->sum('total_price'), 2) }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-label">Product Reviews</div>
                        <div class="stat-value">{{ $user->reviews->count() }}</div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Recent Orders</div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($user->orders()->latest()->take(5)->get() as $order)
                                            <tr>
                                                <td><span class="fw-bold">#{{ $order->order_number ?? $order->id }}</span></td>
                                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                                <td>{{ $currentCurrency ?? '$' }}{{ number_format($order->total_price, 2) }}</td>
                                                <td>
                                                    @php
                                                        $statusClass = match ($order->order_status) {
                                                            'pending' => 'warning',
                                                            'delivered', 'completed' => 'success',
                                                            'cancelled' => 'danger',
                                                            default => 'primary'
                                                        };
                                                    @endphp
                                                    <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }}">
                                                        {{ ucfirst($order->order_status) }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                                        class="btn btn-sm btn-link text-primary p-0">View Details</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">No orders placed yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Saved Addresses -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Saved Addresses</div>
                        <div class="card-body">
                            <div class="row g-3">
                                @forelse($user->addresses as $address)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 h-100">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span
                                                    class="badge bg-secondary mb-2">{{ ucfirst($address->type ?? 'Address') }}</span>
                                                @if($address->is_default)
                                                    <span class="badge bg-success">Default</span>
                                                @endif
                                            </div>
                                            <div class="fw-bold small">{{ $address->name }}</div>
                                            <div class="small text-muted">{{ $address->address }}</div>
                                            <div class="small text-muted">{{ $address->city }}, {{ $address->state }}
                                                {{ $address->zip_code }}</div>
                                            <div class="small text-muted">{{ $address->country }}</div>
                                            <div class="small fw-bold mt-2"><i class="fas fa-phone me-1"></i>
                                                {{ $address->phone }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p class="text-muted mb-0">No saved addresses found.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection