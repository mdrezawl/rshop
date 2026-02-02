@extends('layouts.admin')

@section('admin-title', 'Manage Home Page Banners')

@section('admin-content')
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.hero-media.banners.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card mb-4">
                    <div class="card-header bg-white pt-3 pb-0 border-bottom-0">
                        <ul class="nav nav-tabs card-header-tabs" id="bannerTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="left-tab" data-bs-toggle="tab"
                                    data-bs-target="#left-banner" type="button" role="tab" aria-controls="left-banner"
                                    aria-selected="true">
                                    <i class="bi bi-layout-sidebar-inset text-primary me-2"></i>Left Main Banner
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="right-tab" data-bs-toggle="tab" data-bs-target="#right-banner"
                                    type="button" role="tab" aria-controls="right-banner" aria-selected="false">
                                    <i class="bi bi-layout-text-window-reverse text-info me-2"></i>Right Top Banner
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="center-tab" data-bs-toggle="tab"
                                    data-bs-target="#center-banner" type="button" role="tab" aria-controls="center-banner"
                                    aria-selected="false">
                                    <i class="bi bi-layout-split text-warning me-2"></i>Right Bottom Banner
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <div class="tab-content" id="bannerTabContent">

                            <!-- Left Banner Section -->
                            <div class="tab-pane fade show active" id="left-banner" role="tabpanel"
                                aria-labelledby="left-tab">
                                <h5 class="card-title mb-4">Edit Left Main Banner (Premium Collection)</h5>
                                @include('admin.hero-media.partials.banner-form', ['slot' => 'left', 'banner' => $leftBanner, 'titlePlaceholder' => 'e.g. Smart Technology', 'descPlaceholder' => 'e.g. Engineered for comfort...'])
                            </div>

                            <!-- Right Banner Section -->
                            <div class="tab-pane fade" id="right-banner" role="tabpanel" aria-labelledby="right-tab">
                                <h5 class="card-title mb-4">Edit Right Top Banner (Essentials/Fashion)</h5>
                                @include('admin.hero-media.partials.banner-form', ['slot' => 'right', 'banner' => $rightBanner, 'titlePlaceholder' => 'e.g. Luxury Fashion Edit', 'descPlaceholder' => 'No description usually needed for this small card'])
                            </div>

                            <!-- Center Banner Section -->
                            <div class="tab-pane fade" id="center-banner" role="tabpanel" aria-labelledby="center-tab">
                                <h5 class="card-title mb-4">Edit Right Bottom Banner (New Arrival/Interior)</h5>
                                @include('admin.hero-media.partials.banner-form', ['slot' => 'center', 'banner' => $centerBanner, 'titlePlaceholder' => 'e.g. Modernist Living Space', 'descPlaceholder' => 'Usually matches Interior or New Arrival categories'])
                            </div>

                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end py-3">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-save me-2"></i> Save All Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection