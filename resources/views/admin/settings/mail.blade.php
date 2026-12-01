@extends('layouts.admin')

@section('admin-title', 'Mail Configuration')

@push('admin-styles')
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
        --modern-accent: #6366f1;
        --modern-accent-glow: rgba(99, 102, 241, 0.4);
    }

    .settings-nav-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
    }

    .nav-btn {
        padding: 0.6rem 1.2rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-weight: 500;
        border: 1px solid transparent;
        color: #1e293b;
    }

    .nav-btn:hover {
        transform: translateY(-2px);
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        color: var(--modern-accent);
    }

    .nav-btn.active {
        background: var(--modern-accent);
        color: white !important;
        box-shadow: 0 4px 15px var(--modern-accent-glow);
    }

    .premium-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .premium-card .card-header {
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: #334155;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: var(--modern-accent);
        box-shadow: 0 0 0 4px var(--modern-accent-glow);
    }
</style>
@endpush

@section('admin-content')
<div class="container-fluid pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="settings-nav-card p-2 d-flex flex-wrap gap-2 justify-content-center mb-5">
                <a href="{{ route('admin.settings.edit') }}" class="nav-btn btn">
                    <i class="fas fa-cog me-2"></i> General
                </a>
                <a href="{{ route('admin.settings.header') }}" class="nav-btn btn">
                    <i class="fas fa-heading me-2"></i> Header
                </a>
                <a href="{{ route('admin.settings.footer') }}" class="nav-btn btn">
                    <i class="fas fa-columns me-2"></i> Footer
                </a>
                <a href="{{ route('admin.settings.style') }}" class="nav-btn btn text-success">
                    <i class="fas fa-paint-brush me-2"></i> Style & AI
                </a>
                <a href="{{ route('admin.settings.mail') }}" class="nav-btn btn active">
                    <i class="fas fa-envelope me-2"></i> Mail
                </a>
                <a href="{{ route('admin.settings.contact') }}" class="nav-btn btn">
                    <i class="fas fa-address-book me-2"></i> Contact
                </a>
                <a href="{{ route('admin.settings.ai') }}" class="nav-btn btn text-warning">
                    <i class="fas fa-robot me-2"></i> AI API
                </a>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <form action="{{ route('admin.settings.mail.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="premium-card card">
                            <div class="card-header border-0 bg-white pt-4 px-4">
                                <h5 class="fw-bold mb-0 text-dark">
                                    <i class="fas fa-server me-2 text-primary"></i>SMTP Server Configuration
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Mailer</label>
                                        <select name="mail_mailer" class="form-select">
                                            <option value="smtp" {{ $settings->mail_mailer == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                            <option value="log" {{ $settings->mail_mailer == 'log' ? 'selected' : '' }}>Log (Dev)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Host</label>
                                        <input type="text" name="mail_host" class="form-control" value="{{ $settings->mail_host }}" placeholder="smtp.gmail.com">
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Port</label>
                                        <input type="number" name="mail_port" class="form-control" value="{{ $settings->mail_port }}" placeholder="587">
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label fw-bold">Encryption</label>
                                        <select name="mail_encryption" class="form-select">
                                            <option value="tls" {{ $settings->mail_encryption == 'tls' ? 'selected' : '' }}>TLS (Recommended)</option>
                                            <option value="ssl" {{ $settings->mail_encryption == 'ssl' ? 'selected' : '' }}>SSL</option>
                                            <option value="" {{ $settings->mail_encryption == '' ? 'selected' : '' }}>None</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Username</label>
                                        <input type="text" name="mail_username" class="form-control" value="{{ $settings->mail_username }}" placeholder="email@example.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Password</label>
                                        <input type="password" name="mail_password" class="form-control" value="{{ $settings->mail_password }}" placeholder="********">
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">From Name</label>
                                        <input type="text" name="mail_from_name" class="form-control" value="{{ $settings->mail_from_name }}" placeholder="My Brand">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">From Address</label>
                                        <input type="email" name="mail_from_address" class="form-control" value="{{ $settings->mail_from_address }}" placeholder="noreply@domain.com">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end border-top pt-4">
                                    <button type="submit" class="btn btn-primary btn-lg px-5" style="border-radius: 12px;">
                                        <i class="fas fa-save me-2"></i>Save Mail Settings
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-md-4">
                    <div class="premium-card card border-0" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); border: 1px solid #dbeafe !important;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-paper-plane me-2 text-primary"></i>Test Mail</h5>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small">Verify your SMTP connection by sending a test message to your inbox.</p>
                            <form action="{{ route('admin.settings.mail.test') }}" method="POST" id="testEmailForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Recipient Email</label>
                                    <input type="email" name="test_email" class="form-control" placeholder="your@email.com" required>
                                </div>
                                <button type="submit" class="btn btn-dark w-100 py-2 fw-bold" style="border-radius: 10px;">
                                    Send Test Email
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm small p-3" style="border-radius: 15px;">
                        <i class="fas fa-lightbulb me-2 text-primary"></i>
                        <strong>Gmail Tip:</strong> If using Gmail SMTP, remember to use an <strong>App Password</strong> and ensure <code>Port 587 / TLS</code> is selected.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection