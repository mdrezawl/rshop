@extends('layouts.master')

@section('title', 'About Us - ' . config('app.name'))

@section('content')
    <main class="main">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
            <div class="container text-center">
                <h1 class="breadcrumb-title font-weight-bold">About Us</h1>
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </div><!-- End .container -->
        </nav><!-- End .breadcrumb-nav -->

        <div class="about-section pt-5 pb-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="title mb-3">Who We Are</h2>
                        <p class="lead text-primary mb-3">Welcome to {{ config('app.name') }}, your number one source for
                            all things quality and style.</p>
                        <p class="mb-2">We're dedicated to giving you the very best of products, with a focus on three
                            characteristics: dependability, customer service and uniqueness.</p>
                        <p>Founded in {{ date('Y') }}, {{ config('app.name') }} has come a long way from its beginnings.
                            When we first started out, our passion for helping customers find the best value drove us to
                            quit our day jobs, and gave us the impetus to turn hard work and inspiration into to a booming
                            online store. We now serve customers all over the world, and are thrilled to be a part of the
                            fair trade wing of the industry.</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-images">
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="About Team" class="img-fluid rounded shadow-lg">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-light pt-5 pb-5 border-top border-bottom">
            <div class="container">
                <div class="row text-center">
                    <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
                        <div class="count-container py-3">
                            <div class="count-value h1 font-weight-extra-bold text-primary mb-1">10k+</div>
                            <h3 class="count-title font-weight-normal text-muted">Happy Clients</h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
                        <div class="count-container py-3">
                            <div class="count-value h1 font-weight-extra-bold text-primary mb-1">150+</div>
                            <h3 class="count-title font-weight-normal text-muted">Categories</h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-4 mb-sm-0">
                        <div class="count-container py-3">
                            <div class="count-value h1 font-weight-extra-bold text-primary mb-1">500+</div>
                            <h3 class="count-title font-weight-normal text-muted">Active Sellers</h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="count-container py-3">
                            <div class="count-value h1 font-weight-extra-bold text-primary mb-1">1M+</div>
                            <h3 class="count-title font-weight-normal text-muted">Products sold</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team-section pt-5 pb-5">
            <div class="container text-center">
                <h2 class="title mb-5">Our Passionate Team</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="team-member card border-0 shadow-sm overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                                class="card-img-top" alt="Founder">
                            <div class="card-body">
                                <h5 class="card-title">John Doe</h5>
                                <p class="card-text text-muted">Founder & CEO</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="team-member card border-0 shadow-sm overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                                class="card-img-top" alt="CTO">
                            <div class="card-body">
                                <h5 class="card-title">Jane Smith</h5>
                                <p class="card-text text-muted">Chief Technology Officer</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="team-member card border-0 shadow-sm overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                                class="card-img-top" alt="Manager">
                            <div class="card-body">
                                <h5 class="card-title">Robert Brown</h5>
                                <p class="card-text text-muted">Marketing Director</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .breadcrumb-nav {
            background-color: #f9f9f9;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .breadcrumb-title {
            font-size: 2.5rem;
            color: #333;
        }

        .title {
            font-size: 2rem;
            font-weight: 700;
            color: #222;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: #3b82f6;
        }

        .about-section .title::after {
            left: 0;
            transform: none;
        }

        .team-member img {
            height: 300px;
            object-fit: cover;
        }

        .team-member:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .count-container {
            border-radius: 12px;
            transition: background 0.3s;
        }

        .count-container:hover {
            background: #fff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .text-primary {
            color: #3b82f6 !important;
        }
    </style>
@endsection