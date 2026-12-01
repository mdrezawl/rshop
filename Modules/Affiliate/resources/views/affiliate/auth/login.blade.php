@extends('layouts.master')

@section('title', 'Affiliate Login — ' . config('app.name'))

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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        }

        .form-wrapper {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
        }

        .auth-logo {
            margin-bottom: 2rem;
        }

        .auth-logo img {
            height: 48px;
        }

        .welcome-text {
            color: #667eea;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .sub-text {
            color: #6b7280;
            margin-bottom: 2.5rem;
        }

        .affiliate-badge {
            display: inline-block;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: 0.5px;
        }

        /* Custom Input Styling */
        .form-floating>.form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            height: calc(3.5rem + 2px);
            padding: 1rem 1rem;
        }

        .form-floating>.form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-floating>label {
            padding: 1rem 1rem;
        }

        /* Button Styling */
        .btn-auth {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .forgot-link {
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #667eea;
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
            color: #667eea;
        }

        @media (max-width: 991.98px) {
            .auth-container {
                padding-top: 80px;
                min-height: auto;
                height: auto;
                overflow: visible;
            }

            .auth-row {
                min-height: auto;
            }

            .form-section {
                padding: 1rem;
                padding-top: 2rem;
                max-height: none;
                overflow-y: visible;
                display: block;
            }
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
                        <h1 class="brand-title">Welcome to the<br>Affiliate Portal</h1>
                        <p class="brand-desc">Earn commissions by promoting our products. Track your earnings and grow your
                            income with our powerful affiliate tools.</p>
                    </div>

                    <div class="testimonial-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <span
                                    class="avatar bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                    style="width: 48px; height: 48px;">JD</span>
                            </div>
                            <div class="ms-3 text-white">
                                <h6 class="mb-0 fw-bold">Jessica Davis</h6>
                                <small class="opacity-75">Top Affiliate Partner</small>
                            </div>
                            <div class="ms-auto">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                        </div>
                        <p class="mb-0 text-white-50 fst-italic">"I've been earning consistent commissions for over a year.
                            The dashboard makes it easy to track everything and the payouts are always on time!"</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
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

                    <span class="affiliate-badge">💰 AFFILIATE PORTAL</span>
                    <h1 class="welcome-text">Affiliate Login</h1>
                    <p class="sub-text">Welcome back! Please enter your details.</p>

                    <form method="POST" action="{{ route('affiliate.login.submit') }}">
                        @csrf

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                            <label for="email">Email address</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-4 position-relative">
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                            <span class="password-toggle" onclick="togglePassword('password', this)">
                                <i class="fas fa-eye"></i>
                            </span>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="remember">Remember me</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-auth w-100 mb-4">
                            Sign In to Dashboard
                        </button>

                        <p class="text-center text-muted mb-0">
                            Don't have an affiliate account?
                            <a href="{{ route('affiliate.register') }}"
                                class="text-primary fw-bold text-decoration-none ms-1">Register Now</a>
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