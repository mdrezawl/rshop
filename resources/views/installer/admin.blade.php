@extends('installer.layout')

@section('title', 'Admin Setup')

@section('content')
    <div class="step-indicator">
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step completed"></div>
        <div class="step active"></div>
    </div>

    <div class="text-center mb-4">
        <h5>Quick Setup — Admin &amp; Store Preferences</h5>
        <p class="text-muted mb-2 small">SQLite database is ready. Fill in your admin details, language, and country to launch the website.</p>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
            Zero-Config SQLite Active &bull; No SQL Setup Needed
        </span>
    </div>

    <form action="{{ route('installer.admin.save') }}" method="POST" id="quickAdminSetupForm">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">First Name</label>
                <input type="text" name="first_name" class="form-control" required placeholder="Md"
                    value="{{ old('first_name') }}" autofocus>
                @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Last Name</label>
                <input type="text" name="last_name" class="form-control" required placeholder="Rezawl"
                    value="{{ old('last_name') }}">
                @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Admin Email</label>
            <input type="email" name="email" class="form-control" required placeholder="admin@example.com"
                value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Language</label>
                <select name="language" class="form-select" required>
                    <option value="en" {{ old('language', 'en') === 'en' ? 'selected' : '' }}>English (en)</option>
                    <option value="bn" {{ old('language') === 'bn' ? 'selected' : '' }}>Bengali / বাংলা (bn)</option>
                    <option value="ar" {{ old('language') === 'ar' ? 'selected' : '' }}>Arabic / العربية (ar)</option>
                    <option value="hi" {{ old('language') === 'hi' ? 'selected' : '' }}>Hindi / हिन्दी (hi)</option>
                    <option value="es" {{ old('language') === 'es' ? 'selected' : '' }}>Spanish / Español (es)</option>
                    <option value="fr" {{ old('language') === 'fr' ? 'selected' : '' }}>French / Français (fr)</option>
                </select>
                @error('language') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Country</label>
                <select name="country" class="form-select" required>
                    <option value="Bangladesh" {{ old('country', 'Bangladesh') === 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                    <option value="United States" {{ old('country') === 'United States' ? 'selected' : '' }}>United States</option>
                    <option value="United Kingdom" {{ old('country') === 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                    <option value="Canada" {{ old('country') === 'Canada' ? 'selected' : '' }}>Canada</option>
                    <option value="India" {{ old('country') === 'India' ? 'selected' : '' }}>India</option>
                    <option value="United Arab Emirates" {{ old('country') === 'United Arab Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                    <option value="Saudi Arabia" {{ old('country') === 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                    <option value="Malaysia" {{ old('country') === 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                    <option value="Singapore" {{ old('country') === 'Singapore' ? 'selected' : '' }}>Singapore</option>
                    <option value="Australia" {{ old('country') === 'Australia' ? 'selected' : '' }}>Australia</option>
                    <option value="Germany" {{ old('country') === 'Germany' ? 'selected' : '' }}>Germany</option>
                    <option value="Other" {{ old('country') === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('country') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="installerPassword" class="form-control" required minlength="6" placeholder="Min 6 characters">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('installerPassword', this)" title="Show / Hide Password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirm Password</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="installerPasswordConfirm" class="form-control" required minlength="6" placeholder="Repeat password">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('installerPasswordConfirm', this)" title="Show / Hide Confirm Password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small id="passwordMatchHint" class="d-block mt-1"></small>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
                Complete Setup &amp; Launch Site <i class="fas fa-check-circle ms-2"></i>
            </button>
        </div>
    </form>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const pw = document.getElementById('installerPassword');
            const pwc = document.getElementById('installerPasswordConfirm');
            const hint = document.getElementById('passwordMatchHint');
            function checkMatch() {
                if (!pwc.value) {
                    hint.textContent = '';
                    return;
                }
                if (pw.value === pwc.value) {
                    hint.className = 'd-block mt-1 text-success';
                    hint.textContent = 'Passwords match';
                } else {
                    hint.className = 'd-block mt-1 text-danger';
                    hint.textContent = 'Passwords do not match';
                }
            }
            if (pw && pwc) {
                pw.addEventListener('input', checkMatch);
                pwc.addEventListener('input', checkMatch);
            }
        });
    </script>
@endsection