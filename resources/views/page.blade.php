@extends('layouts.master')

@section('title', !empty($page->meta_title) ? $page->meta_title : ($page->title ?? 'Page') . ' - ' . config('app.name'))

@push('meta')
    @if(!empty($page->meta_description))
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
    @if(!empty($page->meta_keywords))
        <meta name="keywords" content="{{ $page->meta_keywords }}">
    @endif
@endpush

@section('content')
    <main class="main bg-light">
        <!-- Hero Section -->
        <div class="privacy-hero position-relative"
            style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); padding: 80px 0 100px; color: white; overflow: hidden;">
            @auth('admin')
                @if(isset($page) && $page)
                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-warning shadow-sm position-absolute"
                        style="top: 20px; right: 20px; z-index: 1000;">
                        <i class="fas fa-edit me-2"></i>Edit {{ $page->title }}
                    </a>
                @endif
            @endauth
            <div class="container relative z-10">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h1 class="text-white font-weight-bold mb-3 display-4">{{ $page->title ?? 'Information' }}</h1>
                    </div>
                </div>
            </div>
            <div class="hero-shape" style="position: absolute; bottom: -1px; left: 0; width: 100%; line-height: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#f9f9f9" fill-opacity="1"
                        d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,261.3C960,256,1056,224,1152,197.3C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
        </div>

        <div class="page-content pb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="bg-white shadow-sm p-4 p-md-5 rounded-lg"
                            style="margin-top: -50px; position: relative; z-index: 20;">
                            @if($page)
                                {!! $page->content !!}
                            @else
                                <div class="text-center py-5">
                                    <h4 class="text-muted">Content is currently being updated.</h4>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection