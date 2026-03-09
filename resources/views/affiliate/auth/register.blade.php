@extends('layouts.master')

@section('title', 'Affiliate Registration — ' . config('app.name'))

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

        .benefits-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }

        .benefits-list li {
            padding: 0.75rem 0;
            display: flex;
            align-items: center;
            font-size: 1.1rem;
        }

        .benefits-list li i {
            margin-right: 1rem;
            color: #4ade80;
            font-size: 1.3rem;
        }

        /* Right Form Section */
        .form-section {
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem;
            max-height: 100vh;
            overflow-y: auto;
        }

        .form-wrapper {
            width: 100%;
            max-width: 550px;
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
            color: #667eea;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .sub-text {
            color: #6b7280;
            margin-bottom: 2rem;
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

        .form-floating>textarea.form-control {
            height: 100px;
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

            .form-wrapper {
                padding-top: 0;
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
                        <h1 class="brand-title">Start Earning<br>Today</h1>
                        <p class="brand-desc">Join our affiliate program and earn commissions by promoting our products to
                            your audience.</p>

                        <ul class="benefits-list">
                            <li><i class="fas fa-check-circle"></i> Up to 10% commission on every sale</li>
                            <li><i class="fas fa-check-circle"></i> Real-time tracking & analytics</li>
                            <li><i class="fas fa-check-circle"></i> Fast payouts (minimum $50)</li>
                            <li><i class="fas fa-check-circle"></i> Dedicated affiliate support</li>
                        </ul>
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

                    <span class="affiliate-badge">💰 JOIN AFFILIATE PROGRAM</span>
                    <h1 class="welcome-text">Create Account</h1>
                    <p class="sub-text">Fill in your details to start earning commissions.</p>

                    <form method="POST" action="{{ route('affiliate.register.submit') }}" enctype="multipart/form-data">
                        @csrf

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Section: Basic Information -->
                        <div class="mb-4">
                            <h5 class="text-primary fw-bold small text-uppercase mb-3"><i class="fas fa-user-circle me-2"></i>Basic Information</h5>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                            name="name" value="{{ old('name') }}" placeholder="Full Name" required autofocus>
                                        <label for="name">Full Name *</label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                            name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                                        <label for="email">Email Address *</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                            name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required>
                                        <label for="phone">Phone Number *</label>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small">Profile Image (optional)</label>
                                <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror" accept="image/*">
                                @error('profile_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Address Information -->
                        <div class="mb-4">
                            <h5 class="text-primary fw-bold small text-uppercase mb-3"><i class="fas fa-map-marker-alt me-2"></i>Address Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('country') is-invalid @enderror" id="country"
                                            name="country" value="{{ old('country') }}" placeholder="Country">
                                        <label for="country">Country</label>
                                        @error('country')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city"
                                            name="city" value="{{ old('city') }}" placeholder="City">
                                        <label for="city">City</label>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                                    name="address" placeholder="Address">{{ old('address') }}</textarea>
                                <label for="address">Full Address</label>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Payment Information -->
                        <div class="mb-4">
                            <h5 class="text-primary fw-bold small text-uppercase mb-3"><i class="fas fa-university me-2"></i>Payment Information</h5>
                            
                            <div class="form-floating mb-4">
                                <select class="form-select border-primary shadow-sm" id="payout_method" onchange="togglePaymentFields()">
                                    <option value="bank" selected>🏦 Bank Transfer</option>
                                    <option value="paypal">💳 PayPal</option>
                                    <option value="payoneer">🟦 Payoneer</option>
                                </select>
                                <label for="payout_method" class="fw-bold text-primary">Select Preferred Payout Method</label>
                            </div>

                            <!-- Bank Fields -->
                            <div id="payment_bank" class="payment-method-fields p-3 bg-light rounded shadow-sm mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="bank_name" id="bank_name"
                                                value="{{ old('bank_name') }}" placeholder="Bank Name">
                                            <label for="bank_name">Bank Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="account_number" id="account_number"
                                                value="{{ old('account_number') }}" placeholder="Account Number">
                                            <label for="account_number">Account Number</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-floating mb-0">
                                    <input type="text" class="form-control" name="routing_code" id="routing_code"
                                        value="{{ old('routing_code') }}" placeholder="Routing / Swift Code">
                                    <label for="routing_code">Routing / Swift Code</label>
                                </div>
                            </div>

                            <!-- PayPal Fields -->
                            <div id="payment_paypal" class="payment-method-fields p-3 bg-light rounded shadow-sm mb-3" style="display: none;">
                                <div class="form-floating mb-0">
                                    <input type="email" class="form-control" name="paypal_email" id="paypal_email"
                                        value="{{ old('paypal_email') }}" placeholder="PayPal Email">
                                    <label for="paypal_email">PayPal Registered Email</label>
                                </div>
                            </div>

                            <!-- Payoneer Fields -->
                            <div id="payment_payoneer" class="payment-method-fields p-3 bg-light rounded shadow-sm mb-3" style="display: none;">
                                <div class="form-floating mb-0">
                                    <input type="email" class="form-control" name="payoneer_email" id="payoneer_email"
                                        value="{{ old('payoneer_email') }}" placeholder="Payoneer Email">
                                    <label for="payoneer_email">Payoneer Registered Email</label>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Security -->
                        <div class="mb-4">
                            <h5 class="text-primary fw-bold small text-uppercase mb-3"><i class="fas fa-lock me-2"></i>Account Security</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 position-relative">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                            id="password" name="password" placeholder="Password" required>
                                        <label for="password">Password *</label>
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
                                        <label for="password_confirmation">Confirm Password *</label>
                                        <span class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox"
                                name="terms" id="terms" value="1" required>
                            <label class="form-check-label text-muted" for="terms">
                                I agree to the <a href="{{ route('page.show', 'terms-of-service') }}" target="_blank"
                                    class="text-primary">Terms of Service</a>
                                and <a href="{{ route('page.show', 'privacy-policy') }}" target="_blank"
                                    class="text-primary">Privacy Policy</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-auth w-100 mb-4">
                            Create Affiliate Account
                        </button>

                        <p class="text-center text-muted mb-0">
                            Already have an affiliate account?
                            <a href="{{ route('affiliate.login') }}"
                                class="text-primary fw-bold text-decoration-none ms-1">Sign In</a>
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

        function togglePaymentFields() {
            const method = document.getElementById('payout_method').value;
            const fields = document.querySelectorAll('.payment-method-fields');
            
            // Hide all payment method fields
            fields.forEach(field => field.style.display = 'none');
            
            // Show selected method fields
            const selectedField = document.getElementById('payment_' + method);
            if (selectedField) {
                selectedField.style.display = 'block';
                selectedField.classList.add('animate__animated', 'animate__fadeIn');
            }
        }

        // Initialize display on page load
        document.addEventListener('DOMContentLoaded', togglePaymentFields);
    </script>
@endpush