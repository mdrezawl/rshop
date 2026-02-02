@extends('layouts.admin')

@section('admin-title', 'Home Page Setup')

@section('admin-content')
<div class="row">
    <div class="col-12">
        <form action="{{ route('admin.home-page.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary">Home Page Sections Configuration</h5>
                    <p class="text-muted small mb-0">Control the visibility and titles of all main sections on your homepage.</p>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4" style="width: 250px;">Section</th>
                                    <th>Display Title</th>
                                    <th>Display Subtitle</th>
                                    <th class="text-center" style="width: 120px;">Visibility</th>
                                    <th class="text-center" style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sections as $section)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ ucwords(str_replace('_', ' ', $section->identifier)) }}</div>
                                        <span class="badge bg-light text-muted border small">{{ $section->identifier }}</span>
                                    </td>
                                    <td>
                                        <input type="text" name="sections[{{ $section->id }}][title]" 
                                            class="form-control form-control-sm" value="{{ $section->title }}" required>
                                    </td>
                                    <td>
                                        <input type="text" name="sections[{{ $section->id }}][subtitle]" 
                                            class="form-control form-control-sm" value="{{ $section->subtitle }}">
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input" type="checkbox" 
                                                name="sections[{{ $section->id }}][is_active]" 
                                                value="1" {{ $section->is_active ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.home-page.edit', $section->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                            <i class="fas fa-edit me-1"></i> Edit Products
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 text-end section-footer">
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">Save General Info</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-top: none;
    }
    .form-control:focus {
        border-color: #3F72AF;
        box-shadow: 0 0 0 0.2rem rgba(63, 114, 175, 0.15);
    }
    .product-selection-box::-webkit-scrollbar {
        width: 6px;
    }
    .product-selection-box::-webkit-scrollbar-thumb {
        background: #dee2e6;
        border-radius: 10px;
    }
    .product-select-item {
        transition: all 0.2s;
    }
    .product-select-item:hover {
        background-color: #f8f9fa !important;
        border-color: #3F72AF !important;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .section-footer {
        position: sticky;
        bottom: 0;
        z-index: 100;
        box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
    }
</style>
@endsection
