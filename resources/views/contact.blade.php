@extends('layouts.master')

@section('title', 'Contact Us — ' . config('app.name'))

@push('styles')
    <style>
        .contact-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: calc(100vh - 200px);
        }

        .contact-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(16, 24, 40, 0.1);
        }

        .contact-info-item {
            padding: 1.5rem;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 1rem;
        }

        .contact-info-item i {
            width: 48px;
            height: 48px;
            background: #1b888a;
            color: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .map-container {
            border-radius: 12px;
            overflow: hidden;
            height: 300px;
        }
    </style>
@endpush

@section('content')
    <div class="contact-section py-5 position-relative">
        @auth('admin')
            @if($adminPage)
                <a href="{{ route('admin.pages.edit', $adminPage) }}" class="btn btn-warning shadow-sm position-absolute"
                    style="top: 20px; right: 20px; z-index: 1000;">
                    <i class="fas fa-edit me-2"></i>Edit Contact Us Page Text
                </a>
            @endif
        @endauth
        <div class="container">
            <div class="text-center mb-5">
                @if($page)
                    <h2 class="fw-bold">{{ $page->title }}</h2>
                    <div class="text-muted">{!! $page->content !!}</div>
                @else
                    <h2 class="fw-bold">Contact Us</h2>
                    <p class="text-muted">Have questions? We'd love to hear from you.</p>
                @endif
            </div>

            <div class="row g-4">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-card p-4 p-lg-5">
                        <h5 class="mb-4">Send us a message</h5>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" placeholder="Your Name" required>
                                        <label for="name">Your Name</label>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            id="email" name="email" placeholder="Email Address" required>
                                        <label for="email">Email Address</label>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject"
                                    name="subject" placeholder="Subject" required>
                                <label for="subject">Subject</label>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-floating mb-4">
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message"
                                    name="message" placeholder="Your Message" style="height: 150px" required></textarea>
                                <label for="message">Your Message</label>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-5">
                    @php $settings = \App\Models\Setting::getInstance(); @endphp
                    <div class="contact-info-item">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-map-marker-alt me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">Our Location</h6>
                                <p class="text-muted mb-0">
                                    {!! nl2br(e($settings->address ?? 'Bashundhara City Shopping Complex' . "\n" . 'Level 4, Dhaka 1212, Bangladesh')) !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-phone-alt me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">Phone</h6>
                                <p class="text-muted mb-0">
                                    {!! nl2br(e($settings->phone ?? '+880 1234 567890' . "\n" . '+880 1234 567891')) !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-envelope me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">Email</h6>
                                <p class="text-muted mb-0">
                                    {!! nl2br(e($settings->email ?? 'info@rubbyn.com' . "\n" . 'support@rubbyn.com')) !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-clock me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">Working Hours</h6>
                                <p class="text-muted mb-0">
                                    {!! nl2br(e($settings->working_hours ?? 'Saturday - Friday: 10:00 AM - 9:00 PM' . "\n" . 'Friday: 2:00 PM - 9:00 PM')) !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="mt-4">
                        <h6 class="mb-3">Follow Us</h6>
                        <div class="d-flex gap-3">
                            @if($settings->facebook_url)
                                <a href="{{ $settings->facebook_url }}" class="btn btn-outline-primary rounded-circle"
                                    style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif
                            @if($settings->instagram_url)
                                <a href="{{ $settings->instagram_url }}" class="btn btn-outline-primary rounded-circle"
                                    style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif
                            @if($settings->twitter_url)
                                <a href="{{ $settings->twitter_url }}" class="btn btn-outline-primary rounded-circle"
                                    style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            @endif
                            @if($settings->youtube_url)
                                <a href="{{ $settings->youtube_url }}" class="btn btn-outline-primary rounded-circle"
                                    style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="map-container shadow-sm">
                        @if($settings->map_iframe)
                            {!! str_contains($settings->map_iframe, '<iframe') ? $settings->map_iframe : '<iframe src="' . $settings->map_iframe . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>' !!}
                        @else
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.6538657249995!2d90.4264493153319!3d23.79354319297607!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7b5c7c12449%3A0x66f8d71c14bb33b0!2sBashundhara%20City%20Shopping%20Complex!5e0!3m2!1sen!2sbd!4v1645564756832!5m2!1sen!2sbd"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection