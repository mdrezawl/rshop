@extends('layouts.master')

@section('title', 'Register — ' . config('app.name'))

@push('styles')
    <style>
        /* Full Height Split Layout */
        .auth-container {
            min-height: 100vh;
            overflow: hidden;
        }

        .auth-row {
            min-height: 100vh;
        }

        /* Left Brand Section */
        .brand-section {
            background: linear-gradient(135deg, #112d4e 0%, #3f72af 100%);
            position: relative;
            overflow: hidden;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
        }

        .brand-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            z-index: 1;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 500px;
        }

        .brand-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .brand-desc {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 3rem;
            font-weight: 300;
        }

        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-top: auto;
        }

        /* Right Form Section */
        .form-section {
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem;
            overflow-y: auto;
            max-height: 100vh;
        }

        .form-wrapper {
            width: 100%;
            max-width: 550px;
            /* Slightly wider for 2 columns */
            margin: 0 auto;
            padding: 2rem 0;
        }

        .auth-logo {
            margin-bottom: 2rem;
        }

        .auth-logo img {
            height: 48px;
        }

        .welcome-text {
            color: #112d4e;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .sub-text {
            color: #6b7280;
            margin-bottom: 2.5rem;
        }

        /* Custom Input Styling */
        .form-floating>.form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            height: calc(3.5rem + 2px);
            padding: 1rem 1rem;
        }

        .form-floating>.form-control:focus {
            border-color: #3f72af;
            box-shadow: 0 0 0 4px rgba(63, 114, 175, 0.1);
        }

        .form-floating>label {
            padding: 1rem 1rem;
        }

        /* Button Styling */
        .btn-auth {
            background: #3f72af;
            border: none;
            height: 54px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-auth:hover {
            background: #112d4e;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(63, 114, 175, 0.2);
        }

        .terms-checkbox {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .terms-checkbox a {
            color: #3f72af;
            font-weight: 600;
            text-decoration: none;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            z-index: 5;
            padding: 0.5rem;
        }

        .password-toggle:hover {
            color: #3f72af;
        }
    </style>
@endpush

@section('content')
    <div class="auth-container">
        <div class="row g-0 auth-row">
            <!-- Left Side - Brand Visual -->
            <div class="col-lg-6 d-none d-lg-flex brand-section">
                <div class="brand-pattern"></div>
                <div class="brand-content">
                    <div class="mb-5">
                        <h1 class="brand-title">Join Rubbyn Today</h1>
                        <p class="brand-desc">Create your account to unlock exclusive features, track orders, and experience
                            premium shopping.</p>
                    </div>

                    <div class="testimonial-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <span
                                    class="avatar bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                    style="width: 48px; height: 48px;">AM</span>
                            </div>
                            <div class="ms-3 text-white">
                                <h6 class="mb-0 fw-bold">Alex Morgan</h6>
                                <small class="opacity-75">Loyal Customer</small>
                            </div>
                            <div class="ms-auto">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                        </div>
                        <p class="mb-0 text-white-50 fst-italic">"Signing up for Rubbyn was the best decision. The quality
                            of products and customer service is unmatched."</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Registration Form -->
            <div class="col-lg-6 form-section">
                <div class="form-wrapper">
                    <div class="auth-logo">
                        <a href="{{ route('home') }}">
                            @if(get_logo())
                                <img src="{{ get_logo() }}" alt="{{ get_site_name() }}">
                            @else
                                <h2 class="fw-bold text-primary m-0">{{ get_site_name() }}</h2>
                            @endif
                        </a>
                    </div>

                    <h1 class="welcome-text">Create Account</h1>
                    <p class="sub-text">Start your journey with us.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" value="{{ old('name') }}" placeholder="Full Name" required>
                                    <label for="name">Full Name</label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                        name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required>
                                    <label for="phone">Phone Number</label>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                            <label for="email">Email address</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Password" required minlength="8">
                                    <label for="password">Password</label>
                                    <span class="password-toggle" onclick="togglePassword('password', this)">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3 position-relative">
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" placeholder="Confirm Password" required>
                                    <label for="password_confirmation">Confirm Password</label>
                                    <span class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox"
                                    name="terms" id="terms" required>
                                <label class="form-check-label terms-checkbox" for="terms">
                                    I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                                </label>
                                @error('terms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-auth w-100 mb-4">
                            Create Account
                        </button>

                        <p class="text-center text-muted mb-0">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none ms-1">Sign
                                in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            const iconBase = icon.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                iconBase.classList.remove('fa-eye');
                iconBase.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                iconBase.classList.remove('fa-eye-slash');
                iconBase.classList.add('fa-eye');
            }
        }
    </script>
@endpush