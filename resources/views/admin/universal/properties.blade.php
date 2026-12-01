@extends('layouts.admin')

@section('admin-title', 'Properties & Real Estate Listings')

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
                    <i class="fas fa-city text-primary me-2"></i>Properties &amp; Real Estate Listings
                </h3>
                <span class="badge bg-success-subtle text-success border border-success fw-bold px-2 py-1">Database Live ({{ $properties->count() }})</span>
            </div>
            <p class="text-muted small mb-0">Manage real property listings, pricing, specifications, and views persisted in MySQL.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPropertyModal">
                <i class="fas fa-plus me-1"></i> Add New Property
            </button>
            <a href="{{ route('admin.inquiries.index', ['archetype' => 'custom']) }}" class="btn btn-outline-dark">
                <i class="fas fa-envelope-open-text me-1"></i> View Tour Inquiries
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Property</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Listed Price</th>
                        <th>Specs</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $item->image }}" class="rounded-3 shadow-sm" style="width: 55px; height: 50px; object-fit: cover;" alt="">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $item->title }}</h6>
                                    <small class="text-muted">ID: #PROP-{{ $item->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td><small class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $item->location }}</small></td>
                        <td><span class="badge bg-light text-dark border">{{ $item->type }}</span></td>
                        <td><strong class="text-primary">${{ number_format($item->price, 0) }}</strong></td>
                        <td><small class="text-muted">{{ $item->specs }}</small></td>
                        <td>
                            <span class="badge bg-{{ $item->status === 'Available' ? 'success' : ($item->status === 'Under Offer' ? 'warning' : 'secondary') }}-subtle text-{{ $item->status === 'Available' ? 'success' : ($item->status === 'Under Offer' ? 'dark' : 'secondary') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td><small class="text-muted"><i class="far fa-eye me-1"></i>{{ number_format($item->views) }}</small></td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ url('/') }}" target="_blank" class="btn btn-light border" title="Preview on Website">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <button type="button" class="btn btn-light border text-primary" onclick='openEditPropertyModal(@json($item))' title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.properties.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this property listing?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No properties listed yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Property Modal -->
<div class="modal fade" id="createPropertyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.properties.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Property Listing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Property Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Modern Waterfront Villa">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Location</label>
                        <input type="text" name="location" class="form-control" required placeholder="e.g. Gulshan, Dhaka">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Price ($)</label>
                        <input type="number" name="price" class="form-control" required value="950000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Property Type</label>
                        <input type="text" name="type" class="form-control" required value="Luxury Villa">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="Available">Available</option>
                            <option value="Under Offer">Under Offer</option>
                            <option value="Sold">Sold</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bedrooms</label>
                        <input type="number" name="beds" class="form-control" required value="4">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bathrooms</label>
                        <input type="number" name="baths" class="form-control" required value="3">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Square Feet</label>
                        <input type="number" name="sqft" class="form-control" required value="3500">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Image URL (Optional)</label>
                        <input type="url" name="image" class="form-control" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Describe property features and highlights..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Add Property</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Property Modal -->
<div class="modal fade" id="editPropertyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="editPropertyForm" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Property Listing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Property Title</label>
                        <input type="text" name="title" id="editPropTitle" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Location</label>
                        <input type="text" name="location" id="editPropLocation" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Price ($)</label>
                        <input type="number" name="price" id="editPropPrice" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Property Type</label>
                        <input type="text" name="type" id="editPropType" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" id="editPropStatus" class="form-select">
                            <option value="Available">Available</option>
                            <option value="Under Offer">Under Offer</option>
                            <option value="Sold">Sold</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bedrooms</label>
                        <input type="number" name="beds" id="editPropBeds" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bathrooms</label>
                        <input type="number" name="baths" id="editPropBaths" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Square Feet</label>
                        <input type="number" name="sqft" id="editPropSqft" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Image URL</label>
                        <input type="url" name="image" id="editPropImage" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" id="editPropDesc" rows="3" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Update Property</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPropertyModal(p) {
        document.getElementById('editPropertyForm').action = '{{ url("admin/properties") }}/' + p.id;
        document.getElementById('editPropTitle').value = p.title || '';
        document.getElementById('editPropLocation').value = p.location || '';
        document.getElementById('editPropPrice').value = p.price || 0;
        document.getElementById('editPropType').value = p.type || '';
        document.getElementById('editPropStatus').value = p.status || 'Available';
        document.getElementById('editPropBeds').value = p.beds || 3;
        document.getElementById('editPropBaths').value = p.baths || 2;
        document.getElementById('editPropSqft').value = p.sqft || 2000;
        document.getElementById('editPropImage').value = p.image || '';
        document.getElementById('editPropDesc').value = p.description || '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('editPropertyModal')).show();
    }
</script>
@endsection
