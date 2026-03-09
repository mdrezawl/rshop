@extends('layouts.admin')

@section('admin-title', 'Home Page Settings')

@section('admin-content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-heading me-2"></i>Top Header Notification Bar
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.home-page.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h6 class="text-primary mb-3">Left Side Information</h6>
                        <div class="mb-3">
                            <label class="form-label">Info Text 1 (e.g. Deliver to Worldwide)</label>
                            <input type="text" name="top_left_text_1" class="form-control"
                                value="{{ $content['top_left_text_1'] ?? '🛍️ Shop your favorite products' }}"
                                placeholder="🛍️ Shop your favorite products">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Info Text 2 (e.g. Free Shipping...)</label>
                            <input type="text" name="top_left_text_2" class="form-control"
                                value="{{ $content['top_left_text_2'] ?? '🎉 Free Shipping on Orders Over $50' }}"
                                placeholder="🎉 Free Shipping on Orders Over $50">
                        </div>

                        <hr>

                        <h6 class="text-primary mb-3">Right Side Links</h6>

                        <!-- Link 1 -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Link 1 Text</label>
                                <input type="text" name="top_link_1_text" class="form-control"
                                    value="{{ $content['top_link_1_text'] ?? '🏪 Sell on Ruvvyen' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Link 1 URL</label>
                                <input type="text" name="top_link_1_url" class="form-control"
                                    value="{{ $content['top_link_1_url'] ?? route('seller.register') }}"
                                    placeholder="https://...">
                            </div>
                        </div>

                        <!-- Link 2 -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Link 2 Text</label>
                                <input type="text" name="top_link_2_text" class="form-control"
                                    value="{{ $content['top_link_2_text'] ?? 'Help & Support' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Link 2 URL</label>
                                <input type="text" name="top_link_2_url" class="form-control"
                                    value="{{ $content['top_link_2_url'] ?? '#' }}" placeholder="https://...">
                            </div>
                        </div>

                        <!-- Link 3 -->
                        <div class="row g-2 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Link 3 Text</label>
                                <input type="text" name="top_link_3_text" class="form-control"
                                    value="{{ $content['top_link_3_text'] ?? 'Track Order' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Link 3 URL</label>
                                <input type="text" name="top_link_3_url" class="form-control"
                                    value="{{ $content['top_link_3_url'] ?? '#' }}" placeholder="https://...">
                            </div>
                        </div>

                        <hr>

                        <h6 class="text-danger mb-3">📢 Global Announcement Bar</h6>
                        <div class="mb-3">
                            <label class="form-label">Announcement Text (Visible at the very top of the site)</label>
                            <input type="text" name="announcement_text" class="form-control"
                                value="{{ $content['announcement_text'] ?? '' }}"
                                placeholder="Example: 🔥 FLASH SALE! Use code SAVE20 for 20% off all orders!">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Announcement Link (Learn More URL)</label>
                            <input type="text" name="announcement_url" class="form-control"
                                value="{{ $content['announcement_url'] ?? '#' }}" placeholder="https://...">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection