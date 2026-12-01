@extends('layouts.affiliate')

@section('affiliate-title', 'Affiliate Settings')

@push('admin-styles')
    <style>
        .dashboard-main {
            padding: 2rem;
            background: #f8f9fa;
            min-height: calc(100vh - 140px);
            box-sizing: border-box;
            width: 100%;
        }

        .settings-container {
            max-width: 100%;
            margin: 0 auto;
        }

        /* Alert Messages */
        .alert-success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
        }

        .alert-success svg {
            width: 20px;
            height: 20px;
            color: #10b981;
            flex-shrink: 0;
            margin-right: 0.75rem;
        }

        .alert-success p {
            color: #065f46;
            font-size: 0.9375rem;
        }

        /* Settings Cards */
        .settings-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-sizing: border-box;
            width: 100%;
        }

        .settings-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 2rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f3f4f6;
        }

        /* Account Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .info-item {
            margin-bottom: 0;
        }

        .info-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .info-value {
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            font-size: 0.9375rem;
            box-sizing: border-box;
            width: 87%;
        }

        .code-display {
            display: flex;
            align-items: stretch;
            width: 87%;
            box-sizing: border-box;
        }

        .code-input {
            flex: 1;
            min-width: 0;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-right: none;
            border-radius: 8px 0 0 8px;
            background: #f9fafb;
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            box-sizing: border-box;
        }

        .copy-btn {
            padding: 0.75rem 1.5rem;
            flex-shrink: 0;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .copy-btn:hover {
            background: #2563eb;
        }

        .copy-btn.copied {
            background: #10b981;
        }

        .commission-rate {
            color: #10b981;
            font-weight: 700;
            font-size: 1.125rem;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 700;
        }

        .status-badge.active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.suspended {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge svg {
            width: 16px;
            height: 16px;
            margin-right: 0.375rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 1.5rem;
        }

        .stat-box {
            text-align: center;
            padding: 1.75rem;
            border-radius: 12px;
            transition: transform 0.2s;
        }

        .stat-box:hover {
            transform: translateY(-2px);
        }

        .stat-box.blue {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        }

        .stat-box.green {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        }

        .stat-box.purple {
            background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%);
        }

        .stat-box.yellow {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        }

        .stat-label {
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .stat-box.blue .stat-label {
            color: #1e40af;
        }

        .stat-box.green .stat-label {
            color: #065f46;
        }

        .stat-box.purple .stat-label {
            color: #6b21a8;
        }

        .stat-box.yellow .stat-label {
            color: #92400e;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .stat-box.blue .stat-value {
            color: #1e3a8a;
        }

        .stat-box.green .stat-value {
            color: #064e3b;
        }

        .stat-box.purple .stat-value {
            color: #581c87;
        }

        .stat-box.yellow .stat-value {
            color: #78350f;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 2.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.75rem;
        }

        .form-textarea {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.9375rem;
            transition: all 0.2s;
            resize: vertical;
            box-sizing: border-box;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-hint {
            margin-top: 0.75rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .form-error {
            margin-top: 0.75rem;
            font-size: 0.875rem;
            color: #ef4444;
        }

        /* Tips Box */
        .tips-box {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 1px solid #93c5fd;
            border-radius: 12px;
            padding: 1.75rem;
            margin-bottom: 2.5rem;
        }

        .tips-box h3 {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 0.75rem;
        }

        .tips-box ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .tips-box li {
            font-size: 0.875rem;
            color: #1e40af;
            margin-bottom: 0.375rem;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
        }

        /* Quick Links */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .quick-link {
            display: block;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
        }

        .quick-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.15);
        }

        .quick-link svg {
            width: 32px;
            height: 32px;
            margin: 0 auto 0.75rem;
        }

        .quick-link.blue svg {
            color: #3b82f6;
        }

        .quick-link.green svg {
            color: #10b981;
        }

        .quick-link.purple svg {
            color: #8b5cf6;
        }

        .quick-link p {
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-main {
                padding: 1rem;
            }

            .settings-card {
                padding: 1.25rem;
                margin-bottom: 1.5rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .stat-box {
                padding: 1.25rem 0.75rem;
            }

            .stat-value {
                font-size: 1.25rem;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-main">
        <div class="settings-container">
            <!-- Header -->
            <div class="mb-4">
                <h2 class="mb-1" style="font-size: 1.875rem; font-weight: 700; color: #1f2937;">
                    Affiliate Settings ⚙️
                </h2>
                <p style="color: #6b7280; font-size: 1rem;">Manage your affiliate account settings and payment information
                </p>
            </div>

            <!-- Success Alert -->
            @if(session('success'))
                <div class="alert-success">
                    <svg viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Account Information -->
            <div class="settings-card">
                <h2>Account Information</h2>

                <div class="info-grid">
                    <div class="info-item">
                        <label class="info-label">Affiliate Code</label>
                        <div class="code-display">
                            <input type="text" value="{{ $affiliate->affiliate_code }}" readonly class="code-input"
                                id="affiliateCode">
                            <button onclick="copyCode()" class="copy-btn">
                                Copy
                            </button>
                        </div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Commission Rate</label>
                        <div class="info-value commission-rate">
                            {{ number_format($affiliate->commission_rate, 2) }}%
                        </div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Status</label>
                        <div class="info-value">
                            @if($affiliate->status === 'active')
                                <span class="status-badge active">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Active
                                </span>
                            @elseif($affiliate->status === 'pending')
                                <span class="status-badge pending">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Pending Approval
                                </span>
                            @elseif($affiliate->status === 'suspended')
                                <span class="status-badge suspended">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Suspended
                                </span>
                            @else
                                <span class="status-badge">{{ ucfirst($affiliate->status) }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Member Since</label>
                        <div class="info-value">
                            {{ $affiliate->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Statistics -->
            <div class="settings-card">
                <h2>Performance Statistics</h2>

                <div class="stats-grid">
                    <div class="stat-box blue">
                        <div class="stat-label">Total Clicks</div>
                        <div class="stat-value">{{ number_format($affiliate->total_clicks) }}</div>
                    </div>
                    <div class="stat-box green">
                        <div class="stat-label">Conversions</div>
                        <div class="stat-value">{{ number_format($affiliate->total_conversions) }}</div>
                    </div>
                    <div class="stat-box purple">
                        <div class="stat-label">Conversion Rate</div>
                        <div class="stat-value">{{ number_format($affiliate->conversion_rate, 2) }}%</div>
                    </div>
                    <div class="stat-box yellow">
                        <div class="stat-label">Total Earnings</div>
                        <div class="stat-value">${{ number_format($affiliate->total_earnings, 2) }}</div>
                    </div>
                </div>
            </div>

            <!-- Profile & Address Settings -->
            <div class="settings-card">
                <h2>Profile & Address</h2>

                <form action="{{ route('affiliate.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username" class="form-label">Username / Affiliate ID</label>
                                <input type="text" id="username" name="username" value="{{ old('username', $affiliate->username) }}" class="info-value" style="width: 100%; background: white;">
                                @error('username')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $affiliate->phone) }}" class="info-value" style="width: 100%; background: white;">
                                @error('phone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" id="country" name="country" value="{{ old('country', $affiliate->country) }}" class="info-value" style="width: 100%; background: white;">
                                @error('country')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city" class="form-label">City</label>
                                <input type="text" id="city" name="city" value="{{ old('city', $affiliate->city) }}" class="info-value" style="width: 100%; background: white;">
                                @error('city')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Full Address</label>
                        <textarea id="address" name="address" rows="3" class="form-textarea">{{ old('address', $affiliate->address) }}</textarea>
                        @error('address')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <div class="mb-3">
                            <img src="{{ $affiliate->getProfileImageUrl() }}" alt="Profile" 
                                style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #f3f4f6;" 
                                class="shadow-sm">
                        </div>
                        <input type="file" id="profile_image" name="profile_image" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-2">Recommended size: 200x200px. Max size: 2MB.</small>
                    </div>
                        @error('profile_image')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="text-align: right; margin-top: 1rem;">
                        <button type="submit" class="submit-btn">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Payment Settings -->
            <div class="settings-card">
                <h2>Payment Settings</h2>

                <form action="{{ route('affiliate.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank_name" class="form-label">Bank Name</label>
                                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $affiliate->bank_name) }}" class="info-value" style="width: 100%; background: white;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="account_number" class="form-label">Account Number</label>
                                <input type="text" id="account_number" name="account_number" value="{{ old('account_number', $affiliate->account_number) }}" class="info-value" style="width: 100%; background: white;">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="routing_code" class="form-label">Routing / Swift Code</label>
                        <input type="text" id="routing_code" name="routing_code" value="{{ old('routing_code', $affiliate->routing_code) }}" class="info-value" style="width: 100%; background: white;">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="paypal_email" class="form-label">PayPal Email</label>
                                <input type="email" id="paypal_email" name="paypal_email" value="{{ old('paypal_email', $affiliate->paypal_email) }}" class="info-value" style="width: 100%; background: white;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payoneer_email" class="form-label">Payoneer Email</label>
                                <input type="email" id="payoneer_email" name="payoneer_email" value="{{ old('payoneer_email', $affiliate->payoneer_email) }}" class="info-value" style="width: 100%; background: white;">
                            </div>
                        </div>
                    </div>

                    <div class="tips-box">
                        <h3>💡 Payment Information Tips</h3>
                        <ul>
                            <li>• Ensure all bank details are correct for wire transfers</li>
                            <li>• Use your primary PayPal email address</li>
                            <li>• Profile image helps in verified identification</li>
                        </ul>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="submit-btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            Save Payment Details
                        </button>
                    </div>
                </form>
            </div>

            <!-- Quick Links -->
            <div class="quick-links">
                <a href="{{ route('affiliate.dashboard') }}" class="quick-link blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <p>Dashboard</p>
                </a>

                <a href="{{ route('affiliate.links') }}" class="quick-link green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                    <p>Get Links</p>
                </a>

                <a href="{{ route('affiliate.payouts') }}" class="quick-link purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p>Payouts</p>
                </a>
            </div>
        </div>
    </div>

    <script>
        function copyCode() {
            const codeInput = document.getElementById('affiliateCode');
            codeInput.select();
            document.execCommand('copy');

            const button = event.target;
            const originalText = button.textContent;
            button.textContent = '✓ Copied!';
            button.classList.add('copied');

            setTimeout(() => {
                button.textContent = originalText;
                button.classList.remove('copied');
            }, 2000);
        }
    </script>
@endsection