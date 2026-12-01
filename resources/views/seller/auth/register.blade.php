@extends('layouts.master')

@section('title', 'Seller Registration — ' . config('app.name'))

@push('styles')
    <style>
        .auth-container {
            min-height: 100vh;
            background: #f0f2f5;
        }

        .mega-card {
            width: 100%;
            max-width: 1100px;
            background: #fff;
            border-radius: 30px;
            min-height: 750px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.1) !important;
        }

        .form-column {
            background: #fff;
        }

        .brand-column {
            background: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }

        .brand-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(63, 114, 175, 0.95) 0%, rgba(17, 45, 78, 0.95) 100%);
        }

        .seller-badge {
            background: #e1e9f4;
            color: #3f72af;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .welcome-text {
            color: #112d4e;
            font-weight: 800;
            font-size: 2.2rem;
            letter-spacing: -0.5px;
        }

        .sub-text {
            color: #6b7280;
            font-size: 1rem;
        }

        /* Step Indicators */
        .step-indicator {
            display: flex;
            justify-content: space-between;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0; width: 100%; height: 2px;
            background: #e5e7eb;
            z-index: 1;
        }

        .step {
            width: 32px; height: 32px;
            background: #fff;
            border: 2px solid #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center; justify-content: center;
            font-size: 0.85rem;
            font-weight: 700;
            color: #6b7280;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .step.active {
            border-color: #3f72af;
            background: #3f72af;
            color: #fff;
        }

        .step.completed {
            border-color: #3f72af;
            background: #3f72af;
            color: #fff;
        }

        .step-label {
            position: absolute;
            top: 40px;
            font-size: 0.65rem;
            text-transform: uppercase;
            font-weight: 700;
            white-space: nowrap;
            color: #6b7280;
        }

        .step.active .step-label { color: #3f72af; }

        /* Form Controls */
        .form-floating > .form-control {
            height: 54px;
            border-radius: 12px;
            border: 1.5px solid #e5e7eb;
        }

        .form-floating > .form-control:focus {
            border-color: #3f72af;
            box-shadow: 0 0 0 4px rgba(63, 114, 175, 0.1);
        }

        .btn-primary {
            background: #3f72af;
            border: none;
            height: 54px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #112d4e;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(63, 114, 175, 0.15);
        }

        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1.5rem;
            border-radius: 16px;
        }

        .registration-step { display: none; }
        .registration-step.active { display: block; }

        .password-toggle {
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            z-index: 10;
        }

        @media (max-width: 991.98px) {
            .mega-card { border-radius: 20px; }
            .brand-column { display: none !important; }
        }
    </style>
@endpush

@section('content')
    <div class="auth-container d-flex align-items-center justify-content-center p-3 p-lg-5">
        <div class="mega-card shadow-lg border-0 overflow-hidden">
            <div class="row g-0">
                <!-- Left Side - Registration Form -->
                <div class="col-lg-7 form-column p-4 p-lg-5">
                    <div class="auth-logo mb-4 text-start">
                        <a href="{{ route('home') }}">
                            @if(get_logo())
                                <img src="{{ get_logo() }}" alt="{{ get_site_name() }}" style="height: 40px;">
                            @else
                                <h2 class="fw-bold text-primary m-0">{{ get_site_name() }}</h2>
                            @endif
                        </a>
                    </div>

                    <div class="mb-4">
                        <span class="seller-badge mb-2">🏪 BECOME A SELLER</span>
                        <h1 class="welcome-text mb-1 text-start">Create Account</h1>
                        <p class="sub-text text-start">Join our marketplace and start selling today.</p>
                    </div>

                    <div class="step-indicator mb-5">
                        <div class="step active" id="dot1">1 <span class="step-label">Account</span></div>
                        <div class="step" id="dot2">2 <span class="step-label">Shop</span></div>
                        <div class="step" id="dot3">3 <span class="step-label">Verify</span></div>
                    </div>

                    <form method="POST" action="{{ route('seller.register') }}" enctype="multipart/form-data" id="multiStepForm">
                        @csrf

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Step 1: Account Security & Contact -->
                        <div class="registration-step active" id="step1">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                    name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required autofocus
                                    onblur="checkRealtimeAvailability('phone', this)">
                                <label for="phone">Phone Number *</label>
                                <div id="phone-feedback" class="small mt-1"></div>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}" placeholder="name@example.com" required
                                    onblur="checkRealtimeAvailability('email', this)">
                                <label for="email">Email Address *</label>
                                <div id="email-feedback" class="small mt-1"></div>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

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

                            <div class="form-floating mb-4 position-relative">
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" placeholder="Confirm Password" required>
                                <label for="password_confirmation">Confirm Password *</label>
                                <span class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>

                            <button type="button" class="btn btn-primary btn-next w-100" id="btn-next-1" onclick="nextStep(2)">
                                Continue to Shop Details <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>

                        <!-- Step 2: Shop Details -->
                        <div class="registration-step" id="step2">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('shop_name') is-invalid @enderror"
                                    id="shop_name" name="shop_name" value="{{ old('shop_name') }}"
                                    placeholder="Shop Name" required>
                                <label for="shop_name">Shop Name *</label>
                                @error('shop_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                                    name="address" placeholder="Business Address" style="height: 100px" required>{{ old('address') }}</textarea>
                                <label for="address">Full Business Address *</label>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-4">
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                    name="description" placeholder="Description" style="height: 100px">{{ old('description') }}</textarea>
                                <label for="description">Short Shop Bio (Optional)</label>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-3">
                                <button type="button" class="btn btn-outline-secondary btn-prev w-50" onclick="nextStep(1)">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </button>
                                <button type="button" class="btn btn-primary btn-next w-50" onclick="nextStep(3)">
                                    Next Step <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Verification -->
                        <div class="registration-step" id="step3">
                            <div class="bg-light p-3 rounded-3 mb-4 border">
                                <label class="form-label text-dark fw-bold mb-3 d-block">Account Type *</label>
                                <div class="d-flex gap-4">
                                    <div class="form-check custom-option">
                                        <input class="form-check-input" type="radio" name="account_type" id="type_personal" value="personal" 
                                            {{ old('account_type', 'personal') == 'personal' ? 'checked' : '' }} onchange="toggleVerificationFields()">
                                        <label class="form-check-label fw-semibold" for="type_personal">
                                            <i class="fas fa-user me-2 text-primary"></i>Personal
                                        </label>
                                    </div>
                                    <div class="form-check custom-option">
                                        <input class="form-check-input" type="radio" name="account_type" id="type_business" value="business"
                                            {{ old('account_type') == 'business' ? 'checked' : '' }} onchange="toggleVerificationFields()">
                                        <label class="form-check-label fw-semibold" for="type_business">
                                            <i class="fas fa-briefcase me-2 text-primary"></i>Business
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="personal_fields" class="verification-group">
                                <div class="mb-4">
                                    <label for="personal_id" class="form-label text-muted small fw-semibold">Upload ID (NID/Passport) *</label>
                                    <input class="form-control @error('personal_id') is-invalid @enderror" type="file"
                                        id="personal_id" name="personal_id" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="form-text small">Upload a high-quality scan. Max 5MB.</div>
                                    @error('personal_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div id="business_fields" class="verification-group" style="display: none;">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('business_tax_id') is-invalid @enderror"
                                        id="business_tax_id" name="business_tax_id" value="{{ old('business_tax_id') }}"
                                        placeholder="Business ID / Tax ID">
                                    <label for="business_tax_id">Tax ID / Business Reg ID *</label>
                                    @error('business_tax_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-floating mb-4">
                                    <select class="form-select" id="business_entity_classification" name="business_entity_classification">
                                        <option value="">Select Entity Class...</option>
                                        <option value="Sole Proprietorship">Sole Proprietorship</option>
                                        <option value="LLC">LLC</option>
                                        <option value="Partnership">Partnership</option>
                                        <option value="Corporation">Corporation</option>
                                    </select>
                                    <label for="business_entity_classification">Entity Classification</label>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <button type="button" class="btn btn-outline-secondary btn-prev w-50" onclick="nextStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </button>
                                <button type="submit" class="btn btn-success btn-auth w-50">
                                    <i class="fas fa-check-circle me-2"></i> Complete
                                </button>
                            </div>
                        </div>

                        <p class="text-center text-muted mt-5 mb-0">
                            Already have a seller account?
                            <a href="{{ route('seller.login') }}"
                                class="text-primary fw-bold text-decoration-none ms-1">Sign In</a>
                        </p>
                    </form>
                </div>

                <!-- Right Side - Brand Visual -->
                <div class="col-lg-5 d-none d-lg-flex brand-column position-relative">
                    <div class="brand-overlay"></div>
                    <div class="brand-content p-5 text-white position-relative z-3">
                        <div class="mb-5">
                            <h2 class="display-5 fw-bold mb-4">Grow Your Business With Us</h2>
                            <p class="lead opacity-90">Join thousands of successful sellers. Create your shop, list products, and start selling to millions of customers today.</p>
                        </div>
                        
                        <div class="testimonial-card mt-auto">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">SS</div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Sarah Smith</h6>
                                    <small class="opacity-75">Top Rated Seller</small>
                                </div>
                            </div>
                            <p class="mb-0 fst-italic">"Setting up my shop was incredibly easy. The tools provided help me manage my inventory efficiently."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Real-time availability check
        async function checkRealtimeAvailability(type, input) {
            const value = input.value.trim();
            const feedbackEl = document.getElementById(`${type}-feedback`);
            const btnNext = document.getElementById('btn-next-1');
            
            if (!value) {
                feedbackEl.innerHTML = '';
                input.classList.remove('is-invalid', 'is-valid');
                return;
            }

            try {
                const response = await fetch("{{ route('seller.check-availability') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ type, value })
                });
                
                const data = await response.json();
                
                if (data.available) {
                    feedbackEl.innerHTML = `<i class="fas fa-check-circle text-success me-1"></i> ${type.charAt(0).toUpperCase() + type.slice(1)} is available`;
                    feedbackEl.className = 'small mt-1 text-success';
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                    btnNext.disabled = false;
                } else {
                    feedbackEl.innerHTML = `<i class="fas fa-exclamation-circle text-danger me-1"></i> This ${type} is already registered`;
                    feedbackEl.className = 'small mt-1 text-danger';
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                    btnNext.disabled = true;
                }
            } catch (error) {
                console.error('Error checking availability:', error);
            }
        }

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

        function toggleVerificationFields() {
            const isBusiness = document.getElementById('type_business').checked;
            const personalFields = document.getElementById('personal_fields');
            const businessFields = document.getElementById('business_fields');
            
            if (isBusiness) {
                personalFields.style.display = 'none';
                businessFields.style.display = 'block';
                document.getElementById('business_tax_id').required = true;
                document.getElementById('personal_id').required = false;
            } else {
                personalFields.style.display = 'block';
                businessFields.style.display = 'none';
                document.getElementById('business_tax_id').required = false;
                document.getElementById('personal_id').required = true;
            }
        }

        function nextStep(step) {
            const currentStepDiv = document.querySelector('.registration-step.active');
            
            if (currentStepDiv) {
                const currentStepNum = parseInt(currentStepDiv.id.replace('step', ''));
                if (step > currentStepNum) {
                    const inputs = currentStepDiv.querySelectorAll('input[required], textarea[required], select[required]');
                    let isValid = true;
                    
                    inputs.forEach(input => {
                        if (!input.value || input.classList.contains('is-invalid')) {
                            input.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            input.classList.remove('is-invalid');
                        }
                    });

                    if (!isValid) return;
                }
            }

            document.querySelectorAll('.registration-step').forEach(el => el.classList.remove('active'));
            const targetStep = document.getElementById('step' + step);
            if (targetStep) targetStep.classList.add('active');
            
            document.querySelectorAll('.step').forEach((el, index) => {
                const dotStep = index + 1;
                if (dotStep < step) {
                    el.classList.add('completed');
                    el.classList.remove('active');
                } else if (dotStep === step) {
                    el.classList.add('active');
                    el.classList.remove('completed');
                } else {
                    el.classList.remove('active', 'completed');
                }
            });

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleVerificationFields();
            
            @if($errors->any())
                @if($errors->hasAny(['phone', 'email', 'password']))
                    nextStep(1);
                @elseif($errors->hasAny(['shop_name', 'address']))
                    nextStep(2);
                @else
                    nextStep(3);
                @endif
            @endif
        });
    </script>
@endpush
