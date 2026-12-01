@extends('layouts.admin')

@section('admin-title', 'Edit Delivery Company & API: ' . $deliveryOption->title)

@section('admin-content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Delivery Company & API: {{ $deliveryOption->title }}
                </h4>
                <p class="text-muted small mb-0">Update courier API credentials, auto-dispatch triggers, and webhook synchronization.</p>
            </div>
            <div class="d-flex gap-2">
                @if($deliveryOption->provider !== 'manual')
                    <form action="{{ route('admin.delivery-options.test-connection', $deliveryOption->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-vial me-1"></i> Test Connection
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.delivery-options.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.delivery-options.update', $deliveryOption->id) }}" method="POST" enctype="multipart/form-data" id="deliveryForm">
            @csrf
            @method('PUT')

            <!-- 1. Carrier Basic Info -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-truck text-primary me-2"></i>1. Carrier Details
                    </h5>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Company / Carrier Name <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="carrierTitle" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $deliveryOption->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Estimated Delivery Time</label>
                            <input type="text" name="delivery_days" class="form-control"
                                value="{{ old('delivery_days', $deliveryOption->delivery_days ?: '24-48 Hours') }}" placeholder="e.g. 24-48 Hours, 2-3 Days">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Inside City Fee ({{ $currentCurrency ?? '$' }}) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                <input type="number" step="0.01" name="inside_price"
                                    class="form-control @error('inside_price') is-invalid @enderror"
                                    value="{{ old('inside_price', $deliveryOption->inside_price) }}" required>
                            </div>
                            @error('inside_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Outside City Fee ({{ $currentCurrency ?? '$' }}) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $currentCurrency ?? '$' }}</span>
                                <input type="number" step="0.01" name="outside_price"
                                    class="form-control @error('outside_price') is-invalid @enderror"
                                    value="{{ old('outside_price', $deliveryOption->outside_price) }}" required>
                            </div>
                            @error('outside_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Change Logo (Optional)</label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded border p-1 bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    @if($deliveryOption->logo)
                                        <img src="{{ $deliveryOption->logo }}" alt="" class="w-100 h-100 rounded" style="object-fit: contain;">
                                    @else
                                        <div class="text-muted"><i class="fas fa-truck"></i></div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                                </div>
                            </div>
                            @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $deliveryOption->is_active ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="isActive">Enable this delivery option for customer checkout</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. API Integration Criteria -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-plug text-primary me-2"></i>2. Delivery Company API & Auto-Dispatch Criteria
                    </h5>
                    <span class="badge bg-primary-subtle text-primary">Automated Dispatch</span>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Select Delivery Company / API Provider <span class="text-danger">*</span></label>
                            <select name="provider" id="providerSelect" class="form-select @error('provider') is-invalid @enderror" required onchange="handleProviderChange()">
                                <option value="steadfast" {{ old('provider', $deliveryOption->provider) === 'steadfast' ? 'selected' : '' }}>Steadfast Courier (Automated API + Webhook)</option>
                                <option value="pathao" {{ old('provider', $deliveryOption->provider) === 'pathao' ? 'selected' : '' }}>Pathao Courier (Aladdin API + Webhook)</option>
                                <option value="redx" {{ old('provider', $deliveryOption->provider) === 'redx' ? 'selected' : '' }}>RedX Courier (API + Webhook)</option>
                                <option value="paperfly" {{ old('provider', $deliveryOption->provider) === 'paperfly' ? 'selected' : '' }}>Paperfly Courier</option>
                                <option value="ecourier" {{ old('provider', $deliveryOption->provider) === 'ecourier' ? 'selected' : '' }}>eCourier</option>
                                <option value="custom_api" {{ old('provider', $deliveryOption->provider) === 'custom_api' ? 'selected' : '' }}>Custom REST API / Generic Webhook</option>
                                <option value="manual" {{ old('provider', $deliveryOption->provider) === 'manual' ? 'selected' : '' }}>Manual Carrier (No Automated API)</option>
                            </select>
                            @error('provider')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">API Environment <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="api_environment" id="envSandbox" value="sandbox" {{ old('api_environment', $deliveryOption->api_environment) === 'sandbox' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-warning" for="envSandbox">
                                        <i class="fas fa-flask me-1"></i> Sandbox / Testing Mode (Safe testing)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="api_environment" id="envLive" value="live" {{ old('api_environment', $deliveryOption->api_environment) === 'live' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-success" for="envLive">
                                        <i class="fas fa-check-circle me-1"></i> Live Production
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Auto-Dispatch Options -->
                        <div class="col-12 border-top pt-3" id="autoDispatchSettings">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="auto_send_order" id="autoSendOrder" {{ $deliveryOption->auto_send_order ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold text-dark" for="autoSendOrder">
                                        <i class="fas fa-robot text-primary me-1"></i> Automatically push order to Company Dashboard via API
                                    </label>
                                </div>
                                <p class="small text-muted mb-2">When this criteria is met, our system will generate the parcel consignment, assign recipient info and COD, and receive a tracking code automatically.</p>

                                <div class="row g-2 align-items-center">
                                    <div class="col-auto">
                                        <label class="small fw-semibold text-secondary">Trigger Event Criteria:</label>
                                    </div>
                                    <div class="col-md-4">
                                        <select name="auto_send_status" class="form-select form-select-sm">
                                            <option value="confirmed" {{ old('auto_send_status', $deliveryOption->auto_send_status) === 'confirmed' ? 'selected' : '' }}>When Order is Confirmed (Payment verified or COD)</option>
                                            <option value="on_placement" {{ old('auto_send_status', $deliveryOption->auto_send_status) === 'on_placement' ? 'selected' : '' }}>Immediately on Order Placement</option>
                                            <option value="processing" {{ old('auto_send_status', $deliveryOption->auto_send_status) === 'processing' ? 'selected' : '' }}>When Marked as Processing / Ready</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- API Credentials Box -->
                        <div class="col-12" id="credentialsSection">
                            <div class="card border border-primary-subtle bg-white">
                                <div class="card-header bg-primary-subtle py-2 d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary small text-uppercase" id="credentialsTitle">
                                        <i class="fas fa-key me-1"></i> API Credentials
                                    </span>
                                    <span class="badge bg-primary" id="providerBadge">{{ strtoupper($deliveryOption->provider) }}</span>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6" id="apiKeyCol">
                                            <label class="form-label small fw-bold" id="apiKeyLabel">API Key <span class="text-danger">*</span></label>
                                            <input type="text" name="api_key" id="apiKeyInput" class="form-control font-monospace"
                                                value="{{ old('api_key', $deliveryOption->api_key) }}" placeholder="Enter API Key">
                                        </div>

                                        <div class="col-md-6" id="apiSecretCol">
                                            <label class="form-label small fw-bold" id="apiSecretLabel">Secret Key / Token <span class="text-danger">*</span></label>
                                            <input type="text" name="api_secret" id="apiSecretInput" class="form-control font-monospace"
                                                value="{{ old('api_secret', $deliveryOption->api_secret) }}" placeholder="Enter Secret Key">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label small fw-bold">API Base Endpoint URL</label>
                                            <input type="text" name="api_endpoint" id="apiEndpointInput" class="form-control font-monospace"
                                                value="{{ old('api_endpoint', $deliveryOption->api_endpoint) }}" placeholder="https://...">
                                        </div>

                                        @php $creds = $deliveryOption->api_credentials ?: []; @endphp
                                        <div class="col-md-6 {{ $deliveryOption->provider === 'pathao' ? '' : 'd-none' }}" id="storeIdCol">
                                            <label class="form-label small fw-bold">Store ID (Pathao)</label>
                                            <input type="text" name="store_id" class="form-control" value="{{ old('store_id', $creds['store_id'] ?? '') }}" placeholder="e.g. 1234">
                                        </div>

                                        <div class="col-md-6 {{ $deliveryOption->provider === 'pathao' ? '' : 'd-none' }}" id="clientIdCol">
                                            <label class="form-label small fw-bold">Client ID (Pathao / Custom)</label>
                                            <input type="text" name="client_id" class="form-control" value="{{ old('client_id', $creds['client_id'] ?? '') }}" placeholder="e.g. client_id">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Webhook Status Synchronization -->
            <div class="card border-0 shadow-sm rounded-3 mb-4" id="webhookSection">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-satellite-dish text-success me-2"></i>3. Real-Time Status Change Webhook
                    </h5>
                    <span class="badge bg-success-subtle text-success">Auto Status Synchronization</span>
                </div>
                <div class="card-body pt-0">
                    <p class="small text-muted mb-3">
                        When the delivery rider changes parcel status (<strong>Delivered</strong>, <strong>Shipped</strong>, <strong>Cancelled</strong>), the courier company posts to this Webhook URL and the order status is updated automatically!
                    </p>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-dark">Webhook Listener URL to Give to Delivery Company</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace bg-light" readonly
                                    id="webhookUrlDisplay" value="{{ $deliveryOption->webhook_url }}">
                                <button class="btn btn-outline-primary" type="button" onclick="copyWebhookUrl('webhookUrlDisplay')">
                                    <i class="fas fa-copy me-1"></i> Copy URL
                                </button>
                            </div>
                            <div class="form-text small">Add this Webhook URL in your delivery company account settings (e.g. Steadfast -> Settings -> Webhook).</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark">Webhook Secret Token</label>
                            <div class="input-group">
                                <input type="text" name="webhook_token" id="webhookTokenInput" class="form-control font-monospace"
                                    value="{{ old('webhook_token', $deliveryOption->webhook_token) }}">
                                <button class="btn btn-outline-secondary" type="button" onclick="generateNewToken()" title="Generate New Token">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Action Buttons -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <a href="{{ route('admin.delivery-options.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-5 fw-bold">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const providerConfigs = {
        'steadfast': {
            title: 'Steadfast Courier API',
            endpoint: 'https://portal.steadfast.com.bd/api/v1',
            keyLabel: 'Steadfast API Key',
            secretLabel: 'Steadfast Secret Key',
            slug: 'steadfast',
            showExtra: false
        },
        'pathao': {
            title: 'Pathao Courier Aladdin API',
            endpoint: 'https://api-hermes.pathao.com',
            keyLabel: 'Pathao API Access Token',
            secretLabel: 'Pathao Client Secret',
            slug: 'pathao',
            showExtra: true
        },
        'redx': {
            title: 'RedX Courier API',
            endpoint: 'https://openapi.redx.com.bd/v1.0.0-beta',
            keyLabel: 'RedX Access Token / API Key',
            secretLabel: 'RedX Secret / Store Name',
            slug: 'redx',
            showExtra: false
        },
        'paperfly': {
            title: 'Paperfly Courier API',
            endpoint: 'https://api.paperfly.com.bd',
            keyLabel: 'Paperfly Username / Key',
            secretLabel: 'Paperfly Password',
            slug: 'paperfly',
            showExtra: false
        },
        'ecourier': {
            title: 'eCourier API',
            endpoint: 'https://backoffice.ecourier.com.bd/api',
            keyLabel: 'eCourier App Key',
            secretLabel: 'eCourier Secret Key',
            slug: 'ecourier',
            showExtra: false
        },
        'custom_api': {
            title: 'Custom REST API / Webhook',
            endpoint: 'https://your-courier-service.com/api/parcels',
            keyLabel: 'Bearer Token / API Key (Optional)',
            secretLabel: 'Secret Signature Key (Optional)',
            slug: 'custom',
            showExtra: false
        },
        'manual': {
            title: 'Manual Courier',
            endpoint: '',
            keyLabel: 'N/A',
            secretLabel: 'N/A',
            slug: 'manual',
            showExtra: false
        }
    };

    function handleProviderChange() {
        const select = document.getElementById('providerSelect');
        const provider = select.value;
        const config = providerConfigs[provider] || providerConfigs['steadfast'];

        const credsSection = document.getElementById('credentialsSection');
        const autoDispatch = document.getElementById('autoDispatchSettings');
        const webhookSection = document.getElementById('webhookSection');

        if (provider === 'manual') {
            credsSection.classList.add('d-none');
            autoDispatch.classList.add('d-none');
            webhookSection.classList.add('d-none');
        } else {
            credsSection.classList.remove('d-none');
            autoDispatch.classList.remove('d-none');
            webhookSection.classList.remove('d-none');

            document.getElementById('credentialsTitle').innerText = config.title;
            document.getElementById('providerBadge').innerText = provider.toUpperCase();
            document.getElementById('apiKeyLabel').innerText = config.keyLabel;
            document.getElementById('apiSecretLabel').innerText = config.secretLabel;

            const endpointInput = document.getElementById('apiEndpointInput');
            if (!endpointInput.value) {
                endpointInput.value = config.endpoint;
            }

            const token = document.getElementById('webhookTokenInput').value;
            const baseUrl = "{{ url('/api/webhook/delivery') }}";
            document.getElementById('webhookUrlDisplay').value = baseUrl + '/' + config.slug + '?token=' + token;

            const storeCol = document.getElementById('storeIdCol');
            const clientCol = document.getElementById('clientIdCol');
            if (config.showExtra) {
                storeCol.classList.remove('d-none');
                clientCol.classList.remove('d-none');
            } else {
                storeCol.classList.add('d-none');
                clientCol.classList.add('d-none');
            }
        }
    }

    function generateNewToken() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let token = '';
        for (let i = 0; i < 32; i++) {
            token += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('webhookTokenInput').value = token;
        handleProviderChange();
    }

    function copyWebhookUrl(elementId) {
        const el = document.getElementById(elementId);
        navigator.clipboard.writeText(el.value).then(() => {
            alert('Webhook URL copied to clipboard!\n' + el.value);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        handleProviderChange();
    });
</script>
@endpush
@endsection