@extends('layouts.admin')

@section('admin-title', 'Manage Flash Sales')

@section('admin-content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Flash Sale Campaigns</span>
            <a href="{{ route('admin.flash-sales.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create New Campaign
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Campaign Name</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($flashSales as $sale)
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary">{{ $sale->name }}</div>
                                </td>
                                <td>
                                    <div class="small">{{ $sale->start_time->format('M d, Y') }}</div>
                                    <div class="small text-muted">{{ $sale->start_time->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <div class="small">{{ $sale->end_time->format('M d, Y') }}</div>
                                    <div class="small text-muted">{{ $sale->end_time->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-3">{{ $sale->products_count }}
                                        Products</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.flash-sales.toggle-status', $sale->id) }}" method="POST">
                                        @csrf
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" onChange="this.form.submit()" {{ $sale->is_active ? 'checked' : '' }}>
                                            @php
                                                $now = now();
                                                $isLive = $sale->is_active && $now->between($sale->start_time, $sale->end_time);
                                                $isExpired = $now->gt($sale->end_time);
                                                $isUpcoming = $now->lt($sale->start_time);
                                            @endphp
                                            <span
                                                class="badge bg-{{ $isLive ? 'success' : ($isExpired ? 'danger' : 'warning') }}-subtle text-{{ $isLive ? 'success' : ($isExpired ? 'danger' : 'warning') }}">
                                                {{ $isLive ? 'Live' : ($isExpired ? 'Expired' : 'Upcoming') }}
                                            </span>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.flash-sales.show', $sale->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Manage Products">
                                            <i class="fas fa-tasks"></i>
                                        </a>
                                        <a href="{{ route('admin.flash-sales.edit', $sale->id) }}"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.flash-sales.destroy', $sale->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')">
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
                                <td colspan="6" class="text-center py-4 text-muted">No flash sales found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($flashSales->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $flashSales->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection