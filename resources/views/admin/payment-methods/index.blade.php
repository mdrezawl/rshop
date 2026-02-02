@extends('layouts.admin')

@section('admin-title', 'Manage Payment Methods')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Payment Gateway Configuration</span>
            <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Payment Method
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Method</th>
                            <th>User Label</th>
                            <th>Account Info</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentMethods as $method)
                            <tr>
                                <td>
                                    @if($method->image)
                                        <img src="{{ asset($method->image) }}" alt="{{ $method->label }}" style="height: 30px; max-width: 50px; object-fit: contain;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 40px; height: 30px;">
                                            <i class="fas fa-wallet text-secondary"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $method->name }}</div>
                                    <div class="small text-muted">{{ $method->bank_name ?: 'Manual Gateway' }}</div>
                                </td>
                                <td>{{ $method->label }}</td>
                                <td>
                                    <div class="small">
                                        @if($method->type == 'automated')
                                            <div><strong>Mode:</strong> <span class="badge bg-light text-dark border">{{ ucfirst($method->mode) }}</span></div>
                                        @else
                                            @if($method->account_number)
                                                <div><strong>Num:</strong> {{ $method->account_number }}</div>
                                            @endif
                                            @if($method->account_name)
                                                <div class="text-muted"><strong>Name:</strong> {{ $method->account_name }}</div>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $method->is_active ? 'success' : 'secondary' }}-subtle text-{{ $method->is_active ? 'success' : 'secondary' }}">
                                        {{ $method->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.payment-methods.edit', $method->id) }}"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.payment-methods.destroy', $method->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this payment method?')">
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
                                    <i class="fas fa-credit-card fa-3x mb-3"></i>
                                    <p>No payment methods configured. Add one to accept payments.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($paymentMethods->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $paymentMethods->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection