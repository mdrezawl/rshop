@extends('layouts.seller')

@section('title', 'Edit Profile')

@section('content')
    <div class="dashboard-main">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
                    <div>
                        <h3 class="fw-bold text-dark mb-1">Store Settings</h3>
                        <p class="text-muted small mb-0">Update your shop information and security preferences.</p>
                    </div>
                </div>

                <div class="card shadow-lg border-0 rounded-4 overflow-hidden animate__animated animate__fadeInUp">
                    <div class="row g-0">
                        <!-- Sidebar Info -->
                        <div class="col-md-4 bg-light border-end p-4 d-none d-md-block">
                            <div class="text-center mb-4">
                                <div class="bg-primary-subtle rounded-circle p-4 d-inline-block mb-3">
                                    <i class="fas fa-store fa-3x text-primary"></i>
                                </div>
                                <h5 class="fw-bold mb-1">{{ $seller->shop_name }}</h5>
                                <p class="text-muted small">Official Seller Account</p>
                            </div>
                            <div class="mt-4">
                                <h6 class="fw-bold text-dark small uppercase mb-3 text-muted">Quick Access</h6>
                                <div class="list-group list-group-flush rounded-3 border">
                                    <a href="#general" class="list-group-item list-group-item-action py-3">
                                        <i class="fas fa-info-circle me-3 text-primary"></i>General Profile
                                    </a>
                                    <a href="#security" class="list-group-item list-group-item-action py-3">
                                        <i class="fas fa-shield-alt me-3 text-info"></i>Account Security
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <div class="col-md-8">
                            <div class="card-body p-4 p-md-5">
                                <form method="POST" action="{{ route('seller.profile.update') }}">
                                    @csrf
                                    @method('PUT')

                                    <div id="general" class="mb-5">
                                        <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                                            <span class="bg-primary rounded-circle p-1 me-2"
                                                style="width: 8px; height: 8px;"></span>
                                            Store Information
                                        </h5>

                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label for="shop_name" class="form-label small fw-bold text-muted">SHOP NAME
                                                    *</label>
                                                <input type="text"
                                                    class="form-control @error('shop_name') is-invalid @enderror py-2"
                                                    id="shop_name" name="shop_name"
                                                    value="{{ old('shop_name', $seller->shop_name) }}" required>
                                                @error('shop_name')
                                                    <div class="invalid-feedback small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label for="email" class="form-label small fw-bold text-muted">EMAIL ADDRESS
                                                    *</label>
                                                <input type="email"
                                                    class="form-control @error('email') is-invalid @enderror py-2"
                                                    id="email" name="email" value="{{ old('email', $seller->email) }}"
                                                    required>
                                                @error('email')
                                                    <div class="invalid-feedback small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label for="phone" class="form-label small fw-bold text-muted">PHONE
                                                    NUMBER</label>
                                                <input type="text"
                                                    class="form-control @error('phone') is-invalid @enderror py-2"
                                                    id="phone" name="phone" value="{{ old('phone', $seller->phone) }}">
                                                @error('phone')
                                                    <div class="invalid-feedback small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-12">
                                                <label for="address" class="form-label small fw-bold text-muted">BUSINESS
                                                    ADDRESS</label>
                                                <textarea class="form-control @error('address') is-invalid @enderror"
                                                    id="address" name="address"
                                                    rows="2">{{ old('address', $seller->address) }}</textarea>
                                            </div>

                                            <div class="col-12">
                                                <label for="description" class="form-label small fw-bold text-muted">SHOP
                                                    DESCRIPTION</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror"
                                                    id="description" name="description"
                                                    rows="3">{{ old('description', $seller->description) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="security" class="mb-5">
                                        <h5 class="fw-bold text-dark mb-2 d-flex align-items-center">
                                            <span class="bg-info rounded-circle p-1 me-2"
                                                style="width: 8px; height: 8px;"></span>
                                            Security & Password
                                        </h5>
                                        <p class="text-muted small mb-4">Leave empty if you don't wish to change your
                                            current password.</p>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="password" class="form-label small fw-bold text-muted">NEW
                                                    PASSWORD</label>
                                                <input type="password"
                                                    class="form-control @error('password') is-invalid @enderror py-2"
                                                    id="password" name="password">
                                                @error('password')
                                                    <div class="invalid-feedback small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label for="password_confirmation"
                                                    class="form-label small fw-bold text-muted">CONFIRM PASSWORD</label>
                                                <input type="password" class="form-control py-2" id="password_confirmation"
                                                    name="password_confirmation">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-sm-row gap-3 pt-4 border-top mt-4">
                                        <button type="submit"
                                            class="btn btn-primary px-4 py-2 shadow-sm rounded-pill text-nowrap">
                                            <i class="fas fa-check-circle me-1"></i> Update Profile
                                        </button>
                                        <a href="{{ route('seller.dashboard') }}"
                                            class="btn btn-light px-4 py-2 rounded-pill border shadow-sm text-nowrap text-center">
                                            Discard
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection