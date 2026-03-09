@extends('layouts.master')

@section('title', $data['title'] . ' - Help Center')

@section('content')
    <main class="main">
        <!-- Breadcrumbs -->
        <nav class="container py-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a>
                </li>
                <li class="breadcrumb-item"><a href="{{ route('help-center') }}"
                        class="text-decoration-none text-muted">Help Center</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">{{ $data['title'] }}</li>
            </ol>
        </nav>

        <!-- Category Header -->
        <div class="category-header bg-white border-bottom py-5 mb-5 position-relative">
            @auth('admin')
                @if($adminPage)
                    <a href="{{ route('admin.pages.edit', $adminPage) }}" class="btn btn-warning shadow-sm position-absolute"
                        style="top: 20px; right: 20px; z-index: 1000;">
                        <i class="fas fa-edit me-2"></i>Edit {{ $adminPage->title }} Text
                    </a>
                @endif
            @endauth
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="icon-box bg-primary-subtle rounded-4 d-flex align-items-center justify-content-center"
                                style="width: 64px; height: 64px; font-size: 2rem;">
                                {{ $data['icon'] }}
                            </div>
                            @if($categoryPage)
                                <h1 class="display-5 font-weight-bold mb-0">{{ $categoryPage->title }}</h1>
                            @else
                                <h1 class="display-5 font-weight-bold mb-0">{{ $data['title'] }}</h1>
                            @endif
                        </div>
                        @if($categoryPage)
                            <div class="lead text-muted">{!! $categoryPage->content !!}</div>
                        @else
                            <p class="lead text-muted">{{ $data['description'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="container mb-5 pb-5">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="h3 font-weight-bold mb-4">Common Questions</h2>
                    <div class="article-list">
                        {!! str_replace('<div class=\'help-content\'>', '', str_replace('</div></div>', '</div>', str_replace('<div data-icon=\'' . $data['icon'] . '\' class=\'d-none\'></div>', '', $data['content']))) !!}
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 100px; z-index: 10;">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                            <h4 class="h5 font-weight-bold mb-3">Search other topics</h4>
                            <div class="input-group">
                                <input type="text" class="form-control border-end-0" placeholder="Search...">
                                <button class="btn btn-primary px-3">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card bg-primary text-white border-0 shadow-lg rounded-4 p-4 text-center">
                            <h4 class="font-weight-bold mb-3">Still need help?</h4>
                            <p class="small mb-4 opacity-75">Our support agents are available 24/7 to assist you with any
                                questions.</p>
                            <a href="{{ route('contact') }}"
                                class="btn btn-light rounded-pill w-100 font-weight-bold py-2">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            font-size: 1.2rem;
            line-height: 1;
            vertical-align: middle;
        }

        .article-item {
            transition: all 0.3s ease;
            border-left: 4px solid transparent !important;
        }

        .article-item:hover {
            transform: translateX(10px);
            border-left-color: #3b82f6 !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
        }

        .bg-primary-subtle {
            background-color: #ebf5ff !important;
        }

        .text-dark {
            color: #1a202c !important;
            line-height: 1.7;
        }

        .category-header {
            background: linear-gradient(to right, #ffffff, #f8faff);
        }
    </style>
@endsection