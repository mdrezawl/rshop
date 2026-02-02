@extends('layouts.admin')

@section('admin-title', 'Mail Configuration')

@section('admin-content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">SMTP Settings</h5>
                    <a href="{{ route('admin.settings.edit') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Settings
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.mail.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Mailer</label>
                                <select name="mail_mailer" class="form-select">
                                    <option value="smtp" {{ $settings->mail_mailer == 'smtp' ? 'selected' : '' }}>SMTP
                                    </option>
                                    <option value="log" {{ $settings->mail_mailer == 'log' ? 'selected' : '' }}>Log (Dev)
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Host</label>
                                <input type="text" name="mail_host" class="form-control"
                                    value="{{ $settings->mail_host ?? '' }}" placeholder="smtp.gmail.com">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Port</label>
                                <input type="number" name="mail_port" class="form-control"
                                    value="{{ $settings->mail_port ?? '587' }}" placeholder="587">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Encryption</label>
                                <select name="mail_encryption" class="form-select">
                                    <option value="tls" {{ $settings->mail_encryption == 'tls' ? 'selected' : '' }}>TLS
                                    </option>
                                    <option value="ssl" {{ $settings->mail_encryption == 'ssl' ? 'selected' : '' }}>SSL
                                    </option>
                                    <option value="" {{ $settings->mail_encryption == '' ? 'selected' : '' }}>None</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="mail_username" class="form-control"
                                    value="{{ $settings->mail_username ?? '' }}" placeholder="email@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="mail_password" class="form-control"
                                        value="{{ $settings->mail_password ?? '' }}" placeholder="********">
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePasswordVisibility(this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">For Gmail, use App Password.</small>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">From Address</label>
                                <input type="email" name="mail_from_address" class="form-control"
                                    value="{{ $settings->mail_from_address ?? '' }}" placeholder="noreply@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">From Name</label>
                                <input type="text" name="mail_from_name" class="form-control"
                                    value="{{ $settings->mail_from_name ?? config('app.name') }}" placeholder="My Shop">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="mb-3 text-muted">Incoming Server Settings (Optional)</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Incoming Server</label>
                                <input type="text" name="mail_incoming_host" class="form-control"
                                    value="{{ $settings->mail_incoming_host ?? '' }}" placeholder="mail.yourdomain.com">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Protocol</label>
                                <select name="mail_incoming_type" class="form-select">
                                    <option value="imap" {{ $settings->mail_incoming_type == 'imap' ? 'selected' : '' }}>IMAP
                                    </option>
                                    <option value="pop3" {{ $settings->mail_incoming_type == 'pop3' ? 'selected' : '' }}>POP3
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Port</label>
                                <input type="text" name="mail_incoming_port" class="form-control"
                                    value="{{ $settings->mail_incoming_port ?? '' }}" placeholder="993">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Incoming Encryption</label>
                                <select name="mail_incoming_encryption" class="form-select">
                                    <option value="ssl" {{ $settings->mail_incoming_encryption == 'ssl' ? 'selected' : '' }}>
                                        SSL (Recommended)</option>
                                    <option value="tls" {{ $settings->mail_incoming_encryption == 'tls' ? 'selected' : '' }}>
                                        TLS</option>
                                    <option value="" {{ $settings->mail_incoming_encryption == '' ? 'selected' : '' }}>None
                                    </option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-save me-1"></i> Save Mail Configuration
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4 border-info">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Test Email</h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">
                        Verify your settings by sending a test email. Be sure to <strong>Save Configuration</strong> before
                        testing.
                    </p>

                    <form action="{{ route('admin.settings.mail.test') }}" method="POST" id="testEmailForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Send To:</label>
                            <input type="email" name="test_email" class="form-control" placeholder="your@email.com"
                                required>
                        </div>
                        <button type="submit" class="btn btn-info text-white w-100" id="testEmailBtn">
                            <span class="btn-text">Send Test Email</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Common Providers</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <strong>Gmail</strong><br>
                            <small class="text-muted">Host: smtp.gmail.com</small><br>
                            <small class="text-muted">Port: 587 (TLS)</small><br>
                            <small class="text-muted">Use <strong>App Password</strong></small>
                        </div>
                        <div class="list-group-item">
                            <strong>Private Email / cPanel</strong><br>
                            <small class="text-muted">Host: mail.rubbyn.com</small><br>
                            <small class="text-muted">Port: 465 (SSL) or 587 (TLS)</small><br>
                            <small class="text-muted">User: shop@rubbyn.com</small>
                        </div>
                        <div class="list-group-item bg-light">
                            <i class="fas fa-info-circle me-1 text-primary"></i>
                            <small>For <strong>Port 465</strong>, use <strong>SSL</strong> encryption.</small><br>
                            <small>For <strong>Port 587</strong>, use <strong>TLS</strong> encryption.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('admin-scripts')
        <script>
            function togglePasswordVisibility(btn) {
                const input = btn.previousElementSibling;
                const icon = btn.querySelector('i');

                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = "password";
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }

            document.getElementById('testEmailForm').addEventListener('submit', function() {
                const btn = document.getElementById('testEmailBtn');
                const text = btn.querySelector('.btn-text');
                const spinner = btn.querySelector('.spinner-border');
                
                btn.disabled = true;
                text.textContent = 'Sending...';
                spinner.classList.remove('d-none');
            });
        </script>
    @endpush
@endsection