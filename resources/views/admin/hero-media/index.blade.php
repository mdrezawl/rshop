@extends('layouts.admin')

@section('admin-title', 'Manage Hero Banners')

@push('admin-styles')
<style>
    .hover-lift {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05) !important;
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .table-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 0 20px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .table th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-weight: 600;
        color: #6c757d;
        background-color: #f8f9fa;
        border-bottom: 1px solid #edf2f7;
    }
    .badge-soft-primary {
        background-color: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
</style>
@endpush

@section('admin-content')
<div class="table-card bg-white">
    <div class="px-4 py-4 border-bottom d-flex justify-content-between align-items-center bg-white">
        <div>
            <h5 class="mb-1 fw-bold text-dark">Hero Banners & Sliders</h5>
            <p class="mb-0 text-muted small">Manage your homepage hero section content</p>
        </div>
        <a href="{{ route('admin.hero-media.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-medium">
            <i class="fas fa-plus me-2"></i>Add Banner
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Image</th>
                        <th class="py-3">Slot</th>
                        <th class="py-3">Details</th>
                        <th class="py-3">Destination</th>
                        <th class="py-3">Status</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($heroMedia as $media)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="position-relative rounded-3 overflow-hidden shadow-sm border" style="width: 160px; height: 90px;">
                                    @if($media->image)
                                        <img src="{{ $media->image }}" alt="" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <div class="w-100 h-100 bg-light d-flex flex-column align-items-center justify-content-center text-muted">
                                            <i class="fas fa-image fa-lg mb-1 opacity-50"></i>
                                            <small style="font-size: 0.65rem;">No Image</small>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border fw-normal px-3 py-2">
                                    {{ ucfirst($media->slot) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $media->title ?: 'Untitled Banner' }}</div>
                                <div class="small text-muted mt-1"><i class="fas fa-sort me-1"></i>Order: {{ $media->sort_order }}</div>
                            </td>
                            <td>
                                @if($media->link_url)
                                    <a href="{{ $media->link_url }}" target="_blank" class="text-decoration-none d-inline-flex align-items-center px-2 py-1 rounded badge-soft-primary small">
                                        <i class="fas fa-external-link-alt me-1"></i> {{ Str::limit($media->link_url, 25) }}
                                    </a>
                                @else
                                    <span class="text-muted small fst-italic">No link attached</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.hero-media.toggle-status', $media->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    <div class="form-check form-switch cursor-pointer mb-0">
                                        <input class="form-check-input" type="checkbox" onChange="this.form.submit()" role="button" {{ $media->is_active ? 'checked' : '' }} style="cursor: pointer;">
                                        <label class="form-check-label small user-select-none {{ $media->is_active ? 'text-success fw-semibold' : 'text-muted' }} ms-1">
                                            {{ $media->is_active ? 'Active' : 'Inactive' }}
                                        </label>
                                    </div>
                                </form>
                            </td>
                            <td class="px-4 text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.hero-media.edit', $media->id) }}" class="btn btn-sm btn-white text-dark border shadow-sm hover-lift rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Edit">
                                        <i class="fas fa-pen fa-xs"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-white text-danger border shadow-sm hover-lift rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" onclick="confirmDelete({{ $media->id }})" title="Delete">
                                        <i class="fas fa-trash fa-xs"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $media->id }}" action="{{ route('admin.hero-media.destroy', $media->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-5">
                                    <div class="mb-4 text-light opacity-25">
                                        <i class="fas fa-images fa-5x text-secondary"></i>
                                    </div>
                                    <h5 class="text-dark fw-bold mb-2">No Banners Found</h5>
                                    <p class="text-muted mb-4">Start by creating your first hero banner.</p>
                                    <a href="{{ route('admin.hero-media.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                        <i class="fas fa-plus me-2"></i>Create Banner
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('admin-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endpush