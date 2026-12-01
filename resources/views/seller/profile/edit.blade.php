@extends('layouts.seller')

@section('title', 'Store Settings & Profile')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Store Settings</h3>
            <p class="text-muted small mb-0">Update your shop information, contact details, and security preferences.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">
            <!-- Left Info / Navigation Column -->
            <div class="col-lg-3 bg-light border-end p-4 p-xl-5 d-none d-lg-block">
                <div class="text-center mb-4">
                    <div class="bg-primary-subtle rounded-circle p-4 d-inline-block mb-3 shadow-sm">
                        <i class="fas fa-store fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $seller->shop_name }}</h5>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Verified Seller</span>
                </div>

                <div class="mt-4">
                    <div class="small fw-bold text-uppercase text-muted mb-2 ps-1">Quick Navigation</div>
                    <div class="list-group list-group-flush rounded-3 border bg-white shadow-sm">
                        <a href="#general" class="list-group-item list-group-item-action py-3 border-0 border-bottom d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 text-primary"></i>
                            <span class="fw-semibold small">General Information</span>
                        </a>
                        <a href="#security" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center">
                            <i class="fas fa-shield-alt me-3 text-info"></i>
                            <span class="fw-semibold small">Security & Password</span>
                        </a>
                    </div>
                </div>

                <div class="p-3 bg-white rounded-3 border mt-4">
                    <div class="small text-muted mb-1">Account Created</div>
                    <div class="fw-bold text-dark small">{{ $seller->created_at->format('M d, Y') }}</div>
                </div>
            </div>

            <!-- Form Content Column -->
            <div class="col-lg-9">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('seller.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div id="general" class="mb-5">
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <span class="p-2 bg-primary-subtle text-primary rounded-3"><i class="fas fa-store"></i></span>
                                <h5 class="fw-bold text-dark mb-0">Store Information</h5>
                            </div>

                            <div class="row g-4">
                                <div class="col-12">
                                    <label for="shop_name" class="form-label small fw-bold text-secondary">SHOP NAME <span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control rounded-3 py-2 px-3 @error('shop_name') is-invalid @enderror"
                                        id="shop_name" name="shop_name"
                                        value="{{ old('shop_name', $seller->shop_name) }}" required>
                                    @error('shop_name')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-bold text-secondary">EMAIL ADDRESS <span class="text-danger">*</span></label>
                                    <input type="email"
                                        class="form-control rounded-3 py-2 px-3 @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $seller->email) }}"
                                        required>
                                    @error('email')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label small fw-bold text-secondary">PHONE NUMBER</label>
                                    <input type="text"
                                        class="form-control rounded-3 py-2 px-3 @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone', $seller->phone) }}" placeholder="+8801...">
                                    @error('phone')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="address" class="form-label small fw-bold text-secondary">BUSINESS ADDRESS</label>
                                    <textarea class="form-control rounded-3 px-3 py-2 @error('address') is-invalid @enderror"
                                        id="address" name="address"
                                        rows="2" placeholder="Full street address, district, postal code...">{{ old('address', $seller->address) }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label small fw-bold text-secondary">SHOP DESCRIPTION</label>
                                    <textarea class="form-control rounded-3 px-3 py-2 @error('description') is-invalid @enderror"
                                        id="description" name="description"
                                        rows="3" placeholder="Tell customers what your store is all about...">{{ old('description', $seller->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 opacity-25">

                        <div id="security" class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="p-2 bg-info-subtle text-info rounded-3"><i class="fas fa-lock"></i></span>
                                <h5 class="fw-bold text-dark mb-0">Security & Password</h5>
                            </div>
                            <p class="text-muted small mb-4">Leave fields blank if you do not wish to change your current password.</p>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label for="password" class="form-label small fw-bold text-secondary">NEW PASSWORD</label>
                                    <input type="password"
                                        class="form-control rounded-3 py-2 px-3 @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Minimum 8 characters">
                                    @error('password')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label small fw-bold text-secondary">CONFIRM NEW PASSWORD</label>
                                    <input type="password" class="form-control rounded-3 py-2 px-3" id="password_confirmation"
                                        name="password_confirmation" placeholder="Repeat new password">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-4 border-top">
                            <a href="{{ route('seller.dashboard') }}" class="btn btn-light rounded-pill px-4">Discard</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection