@extends('layouts.admin')

@section('admin-title', 'Business Capabilities & Services')

@section('admin-content')
<div class="container-fluid px-0">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-briefcase text-primary me-2"></i>Corporate Services &amp; Capabilities
                </h3>
                <span class="badge bg-purple-subtle text-purple border fw-bold px-2 py-1" style="background:#f3e8ff; color:#7c3aed;">Database Live ({{ $services->count() }})</span>
            </div>
            <p class="text-muted small mb-0">Manage real services and consulting capabilities displayed on your corporate homepage.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createServiceModal">
            <i class="fas fa-plus me-1"></i> Add Service
        </button>
    </div>

    <div class="row g-4">
        @forelse($services as $s)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="p-3 bg-primary text-white rounded-3">
                        <i class="{{ $s->icon }} fa-lg"></i>
                    </div>
                    <span class="badge bg-{{ $s->status === 'Active' ? 'success' : 'secondary' }}-subtle text-{{ $s->status === 'Active' ? 'success' : 'secondary' }}">{{ $s->status }}</span>
                </div>
                <h5 class="fw-bold mb-2">{{ $s->title }}</h5>
                <p class="text-muted small mb-4 flex-grow-1">{{ $s->summary }}</p>
                <div class="pt-3 border-top d-flex justify-content-end gap-2 mt-auto">
                    <button class="btn btn-sm btn-light border text-primary" onclick='openEditServiceModal(@json($s))'>
                        <i class="fas fa-edit me-1"></i> Edit
                    </button>
                    <form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light border text-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">No services yet. Click "Add Service" to create one.</div>
        @endforelse
    </div>
</div>

<!-- Create Service Modal -->
<div class="modal fade" id="createServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.services.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Corporate Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Service Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. Enterprise Cloud Consulting">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">FontAwesome Icon</label>
                        <input type="text" name="icon" class="form-control" value="fas fa-layer-group">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Summary</label>
                    <textarea name="summary" rows="3" class="form-control" required placeholder="Brief service description..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Save Service</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Service Modal -->
<div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editServiceForm" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Corporate Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Service Title</label>
                    <input type="text" name="title" id="editServiceTitle" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">FontAwesome Icon</label>
                        <input type="text" name="icon" id="editServiceIcon" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" id="editServiceStatus" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Summary</label>
                    <textarea name="summary" id="editServiceSummary" rows="3" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Update Service</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditServiceModal(s) {
        document.getElementById('editServiceForm').action = '{{ url("admin/services") }}/' + s.id;
        document.getElementById('editServiceTitle').value = s.title || '';
        document.getElementById('editServiceIcon').value = s.icon || 'fas fa-layer-group';
        document.getElementById('editServiceStatus').value = s.status || 'Active';
        document.getElementById('editServiceSummary').value = s.summary || '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('editServiceModal')).show();
    }
</script>
@endsection
