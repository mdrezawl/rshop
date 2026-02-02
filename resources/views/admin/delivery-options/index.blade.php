@extends('layouts.admin')

@section('admin-title', 'Manage Delivery Options')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Delivery Methods</span>
            <a href="{{ route('admin.delivery-options.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New Method
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 15%">Logo</th>
                            <th>Carrier Name</th>
                            <th>Inside City</th>
                            <th>Outside City</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deliveryOptions as $option)
                            <tr>
                                <td>
                                    <div class="rounded border p-1 d-inline-block bg-white" style="width: 60px; height: 60px;">
                                        @if($option->logo)
                                            <img src="{{ $option->logo }}" alt="" class="w-100 h-100 rounded"
                                                style="object-fit: contain;">
                                        @else
                                            <div
                                                class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-light rounded">
                                                <i class="fas fa-truck"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $option->title }}</div>
                                    <div class="small text-muted">Created: {{ $option->created_at->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($option->inside_price, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($option->outside_price, 2) }}</span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $option->is_active ? 'success' : 'secondary' }}-subtle text-{{ $option->is_active ? 'success' : 'secondary' }}">
                                        {{ $option->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.delivery-options.edit', $option->id) }}"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.delivery-options.destroy', $option->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this delivery option?')">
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
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-shipping-fast fa-3x mb-3"></i>
                                    <p>No delivery options configured.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($deliveryOptions->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $deliveryOptions->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection