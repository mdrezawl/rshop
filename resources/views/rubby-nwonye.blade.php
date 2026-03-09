@extends('layouts.master')

@section('title', 'Rubby Nwonye – Exclusive Book Section')

@push('styles')
    <style>
        :root {
            --rubby-primary: #8b5cf6;
            --rubby-secondary: #d946ef;
            --rubby-dark: #1e1b4b;
            --rubby-light: #f5f3ff;
        }

        .rubby-hero {
            background: linear-gradient(135deg, var(--rubby-dark) 0%, #4c1d95 100%);
            padding: 100px 0;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .rubby-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -10%;
            width: 40%;
            height: 100%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.2) 0%, transparent 70%);
            transform: rotate(-15deg);
        }

        .book-cover-container {
            perspective: 1000px;
        }

        .book-cover {
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
            box-shadow: 20px 20px 60px rgba(0, 0, 0, 0.5);
            transform: rotateY(-15deg) rotateX(5deg);
            transition: all 0.5s ease;
        }

        .book-cover:hover {
            transform: rotateY(0deg) rotateX(0deg) scale(1.05);
        }

        .rubby-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(to right, #fff, #ddd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .rubby-tagline {
            font-size: 1.5rem;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        .format-section {
            padding: 80px 0;
            background: var(--rubby-light);
        }

        .format-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .format-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .format-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--rubby-primary);
        }

        .format-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--rubby-dark);
            margin: 20px 0;
        }

        .author-section {
            padding: 100px 0;
            background: #fff;
        }

        .author-img {
            width: 100%;
            max-width: 350px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.2);
        }

        .newsletter-section {
            background: linear-gradient(135deg, var(--rubby-primary) 0%, var(--rubby-secondary) 100%);
            padding: 80px 0;
            color: #fff;
            border-radius: 30px;
            margin-bottom: -50px;
            position: relative;
            z-index: 2;
        }

        .review-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            border-left: 5px solid var(--rubby-primary);
        }

        @media (max-width: 768px) {
            .rubby-title {
                font-size: 2.5rem;
            }

            .rubby-hero {
                padding: 60px 0;
                text-align: center;
            }

            .book-cover {
                margin-top: 40px;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <header class="rubby-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7" data-aos="fade-right">
                    <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill">EXCLUSIVE RELEASE</span>
                    <h1 class="rubby-title">UNLEASH YOUR <br> INNER POTENTIAL</h1>
                    <p class="rubby-tagline">The definitive guide to personal growth and success in the modern age by Rubby
                        Nwonye.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#formats" class="btn btn-primary btn-lg rounded-pill px-5 py-3">Get Your Copy</a>
                        <a href="{{ route('product.show', 'rubby-nwonye-audible') }}"
                            class="btn btn-outline-light btn-lg rounded-pill px-5 py-3">Listen Now</a>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="zoom-in">
                    <div class="book-cover-container">
                        <img src="{{ asset('images/book_cover.png') }}" alt="Book Cover" class="book-cover img-fluid"
                            onerror="this.src='https://via.placeholder.com/400x600?text=Book+Cover'">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Formats Section -->
    <section id="formats" class="format-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark">Available Formats</h2>
                <div class="mt-2 text-primary fw-bold">— Choose your preferred way to read —</div>
            </div>
            <div class="row g-4">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="format-card">
                        <div class="format-icon"><i class="fas fa-file-pdf"></i></div>
                        <h3>Softcopy (PDF)</h3>
                        <p>Instant download, perfect for reading on your tablet or phone.</p>
                        <div class="format-price">$15.00</div>
                        <a href="{{ route('product.show', 'rubby-nwonye-pdf') }}"
                            class="btn btn-primary w-100 rounded-pill py-2">Buy PDF</a>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="format-card">
                        <div class="format-icon"><i class="fas fa-book"></i></div>
                        <h3>Hardcopy</h3>
                        <p>Premium physical edition for your library. Worldwide shipping.</p>
                        <div class="format-price">$29.99</div>
                        <a href="{{ route('product.show', 'rubby-nwonye-hardcover') }}"
                            class="btn btn-outline-dark w-100 rounded-pill py-2">Buy on Amazon</a>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="format-card">
                        <div class="format-icon"><i class="fab fa-amazon"></i></div>
                        <h3>E-Book</h3>
                        <p>Read on your Kindle device or the Amazon Kindle app.</p>
                        <div class="format-price">$9.99</div>
                        <a href="{{ route('product.show', 'rubby-nwonye-kindle') }}"
                            class="btn btn-outline-dark w-100 rounded-pill py-2">Buy Kindle</a>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="format-card">
                        <div class="format-icon"><i class="fas fa-headphones"></i></div>
                        <h3>Audio Version</h3>
                        <p>Immerse yourself in the story with the author's narration.</p>
                        <div class="format-price">$19.95</div>
                        <a href="{{ route('product.show', 'rubby-nwonye-audible') }}"
                            class="btn btn-outline-dark w-100 rounded-pill py-2">Listen on Audible</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Author Bio -->
    <section class="author-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
                    <img src="https://via.placeholder.com/400x500?text=Rubby+Nwonye" alt="Rubby Nwonye" class="author-img">
                </div>
                <div class="col-lg-7 px-lg-5" data-aos="fade-left">
                    <h5 class="text-primary fw-bold mb-3">ABOUT THE AUTHOR</h5>
                    <h2 class="display-6 fw-bold mb-4">Meet Rubby Nwonye</h2>
                    <p class="lead text-muted mb-4">Rubby Nwonye is a visionary leader and prolific writer dedicated to
                        empowerment and transformative thinking. With years of experience in personal development, her words
                        have inspired thousands to take charge of their destinies.</p>
                    <p class="text-muted">In this latest book, Rubby distills her life's work into a practical, step-by-step
                        framework that anyone can use to achieve their dreams. Her unique voice and empathetic approach make
                        this more than just a book—it's a companion for your journey.</p>
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Connect with Rubby:</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i
                                    class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="py-5" style="background:#f8f9fa;">
        <div class="container py-5">
            <h2 class="text-center fw-bold mb-5">Reader Testimonials</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="review-card">
                        <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="fst-italic text-muted">"This book changed the way I look at my career. Rubby's insights
                            are sharp and immediately applicable."</p>
                        <div class="fw-bold">— Sarah Johnson</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="review-card">
                        <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="fst-italic text-muted">"Finally, a growth book that isn't just fluff. Actual steps and
                            real stories that resonate."</p>
                        <div class="fw-bold">— Marcus Thorne</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="review-card">
                        <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="fst-italic text-muted">"Unleash Your Potential is a masterclass in mindset shift. I
                            recommend it to everyone I know."</p>
                        <div class="fw-bold">— Elena Rodriguez</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="container mb-5 mt-5">
        <div class="newsletter-section text-center p-5">
            <h2 class="fw-bold mb-3">Don't Miss Out!</h2>
            <p class="opacity-75 mb-4">Subscribe to get exclusive updates about Rubby's next book and special bonuses.</p>
            <form class="row g-2 justify-content-center mx-auto" style="max-width: 500px;">
                <div class="col-8">
                    <input type="email" class="form-control form-control-lg rounded-pill px-4"
                        placeholder="Enter your email">
                </div>
                <div class="col-4">
                    <button type="submit" class="btn btn-light btn-lg w-100 rounded-pill py-2 fw-bold"
                        style="color:var(--rubby-primary);">Join Now</button>
                </div>
            </form>
        </div>
    </section>

    <div style="height: 100px;"></div>
@endsection