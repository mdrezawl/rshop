@extends('layouts.admin')

@section('admin-title', 'Delivery Companies & Automated API Hub')

@section('admin-content')
<div class="container-fluid px-0">
    <!-- Header with Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fas fa-truck-moving text-primary me-2"></i>Delivery Companies & Automated API Hub
            </h4>
            <p class="text-muted small mb-0">
                Connect courier APIs (Steadfast, Pathao, RedX, Custom Webhooks), auto-dispatch orders upon confirmation, and synchronize live delivery statuses automatically.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <!-- Webhook Simulator Modal Trigger -->
            <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#webhookSimulatorModal">
                <i class="fas fa-satellite-dish me-1"></i> Webhook Simulator
            </button>

            <!-- Seed Default Presets -->
            <form action="{{ route('admin.delivery-options.seed-presets') }}" method="POST" class="d-inline" onsubmit="return confirm('Generate default courier presets (Steadfast, Pathao, RedX)?')">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">
                    <i class="fas fa-magic me-1"></i> Seed Presets
                </button>
            </form>

            <a href="{{ route('admin.delivery-options.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Delivery Company
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle me-2 fs-5"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Quick Overview Stats -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 bg-primary-subtle text-primary me-3">
                        <i class="fas fa-shipping-fast fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Methods</div>
                        <div class="fs-4 fw-bold text-dark">{{ $deliveryOptions->total() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 bg-success-subtle text-success me-3">
                        <i class="fas fa-plug fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">API Automated</div>
                        <div class="fs-4 fw-bold text-dark">
                            {{ $deliveryOptions->where('provider', '!=', 'manual')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 bg-info-subtle text-info me-3">
                        <i class="fas fa-bolt fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Auto-Dispatch</div>
                        <div class="fs-4 fw-bold text-dark">
                            {{ $deliveryOptions->where('auto_send_order', true)->count() }} Active
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 bg-warning-subtle text-warning me-3">
                        <i class="fas fa-sync-alt fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Auto Status Sync</div>
                        <div class="fs-4 fw-bold text-success">Live Webhook</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Inbound Webhook Banner -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-light border-start border-4 border-primary">
        <div class="card-body py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-primary me-2">WEBHOOK CALLBACK URL</span>
                    <span class="fw-semibold text-dark">Paste this URL into your delivery company's dashboard (Steadfast, Pathao, RedX) to enable auto status updates:</span>
                    <div class="mt-1 font-monospace small text-primary user-select-all" id="globalWebhookUrl">
                        {{ url('/api/webhook/delivery') }}
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyWebhookUrl('globalWebhookUrl')">
                        <i class="fas fa-copy me-1"></i> Copy URL
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delivery Options Table -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Configured Delivery Companies & Couriers</h5>
            <span class="badge bg-secondary-subtle text-secondary">{{ $deliveryOptions->total() }} Registered</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Logo</th>
                            <th>Company / Carrier</th>
                            <th>Integration & Mode</th>
                            <th>Auto-Dispatch Criteria</th>
                            <th>Pricing</th>
                            <th>Delivery Estimate</th>
                            <th>Webhook Endpoint</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deliveryOptions as $option)
                            <tr>
                                <td>
                                    <div class="rounded border p-1 bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                        @if($option->logo)
                                            <img src="{{ $option->logo }}" alt="{{ $option->title }}" class="w-100 h-100 rounded" style="object-fit: contain;">
                                        @else
                                            <div class="text-muted">
                                                <i class="fas fa-truck fa-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $option->title }}</div>
                                    <div class="small text-muted">ID: #{{ $option->id }}</div>
                                </td>
                                <td>
                                    @if($option->provider === 'steadfast')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">
                                            <i class="fas fa-robot me-1"></i> Steadfast API
                                        </span>
                                    @elseif($option->provider === 'pathao')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">
                                            <i class="fas fa-motorcycle me-1"></i> Pathao Courier
                                        </span>
                                    @elseif($option->provider === 'redx')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle mb-1">
                                            <i class="fas fa-box me-1"></i> RedX API
                                        </span>
                                    @elseif($option->provider === 'custom_api')
                                        <span class="badge bg-info-subtle text-info border border-info-subtle mb-1">
                                            <i class="fas fa-code me-1"></i> Custom REST API
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border mb-1">
                                            <i class="fas fa-hand-holding-box me-1"></i> Manual
                                        </span>
                                    @endif

                                    @if($option->provider !== 'manual')
                                        <div>
                                            <span class="badge bg-{{ $option->api_environment === 'live' ? 'success' : 'dark' }} rounded-pill" style="font-size: 0.65rem;">
                                                {{ strtoupper($option->api_environment) }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($option->auto_send_order)
                                        <span class="badge bg-success text-white">
                                            <i class="fas fa-check-circle me-1"></i> Auto-Send: ON
                                        </span>
                                        <div class="small text-muted mt-1">
                                            Trigger: <span class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $option->auto_send_status)) }}</span>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted border">
                                            <i class="fas fa-times-circle me-1"></i> Auto-Send: OFF
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="text-muted">Inside:</span> <strong class="text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($option->inside_price, 2) }}</strong>
                                    </div>
                                    <div class="small">
                                        <span class="text-muted">Outside:</span> <strong class="text-dark">{{ $currentCurrency ?? '$' }}{{ number_format($option->outside_price, 2) }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="small text-muted">{{ $option->delivery_days ?: '2-3 Days' }}</span>
                                </td>
                                <td>
                                    @if($option->provider !== 'manual')
                                        <div class="input-group input-group-sm" style="max-width: 220px;">
                                            <input type="text" class="form-control font-monospace form-control-sm bg-white" readonly value="{{ $option->webhook_url }}" id="wh-{{ $option->id }}">
                                            <button class="btn btn-outline-secondary" type="button" title="Copy Webhook URL" onclick="copyWebhookUrl('wh-{{ $option->id }}')">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $option->is_active ? 'success' : 'secondary' }}-subtle text-{{ $option->is_active ? 'success' : 'secondary' }}">
                                        {{ $option->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        @if($option->provider !== 'manual')
                                            <!-- Test Connection -->
                                            <form action="{{ route('admin.delivery-options.test-connection', $option->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Test API Connection">
                                                    <i class="fas fa-vial"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.delivery-options.edit', $option->id) }}" class="btn btn-sm btn-outline-info" title="Edit Settings">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.delivery-options.destroy', $option->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this delivery company method?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-shipping-fast fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5>No Delivery Companies Configured</h5>
                                    <p class="small text-muted">Click "Seed Presets" to automatically add Steadfast, Pathao, and RedX.</p>
                                    <form action="{{ route('admin.delivery-options.seed-presets') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="fas fa-magic me-1"></i> Seed Default Couriers Now
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($deliveryOptions->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $deliveryOptions->onEachSide(1)->links() }}
            </div>
        @endif
    </div>

    <!-- Quick Integration Guide -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-cogs text-primary me-2"></i>How Auto-Dispatch Works</h6>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-3 d-flex align-items-start">
                            <span class="badge bg-primary rounded-circle p-2 me-2">1</span>
                            <div>
                                <strong>Customer Places Order:</strong>
                                <div class="text-muted">During checkout, the customer chooses their preferred delivery company (e.g. Steadfast Courier).</div>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="badge bg-primary rounded-circle p-2 me-2">2</span>
                            <div>
                                <strong>Automatic Dispatch via API:</strong>
                                <div class="text-muted">Once the order is confirmed (or payment received/marked processing), our system automatically sends the parcel, recipient info, and COD collection amount straight to the courier company dashboard.</div>
                            </div>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="badge bg-primary rounded-circle p-2 me-2">3</span>
                            <div>
                                <strong>Consignment & Tracking Saved:</strong>
                                <div class="text-muted">The courier's API returns a unique Consignment ID and Tracking Code, saving it on the order and generating customer tracking instantly.</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-sync text-success me-2"></i>How Real-Time Webhook Status Sync Works</h6>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-3 d-flex align-items-start">
                            <span class="badge bg-success rounded-circle p-2 me-2">1</span>
                            <div>
                                <strong>Courier Updates Status:</strong>
                                <div class="text-muted">When the delivery rider delivers, cancels, or returns the package, the courier platform fires a Webhook to your website.</div>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="badge bg-success rounded-circle p-2 me-2">2</span>
                            <div>
                                <strong>Auto Status Update on Website:</strong>
                                <div class="text-muted">Our webhook listener matches the Consignment ID and immediately changes the order status to <code>Delivered</code>, <code>Shipped</code>, or <code>Cancelled</code>.</div>
                            </div>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="badge bg-success rounded-circle p-2 me-2">3</span>
                            <div>
                                <strong>Instant Automated Settlements:</strong>
                                <div class="text-muted">Upon delivery, COD payment is marked as paid, seller revenue is distributed, and affiliate commissions are approved automatically!</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Webhook Simulator Modal -->
<div class="modal fade" id="webhookSimulatorModal" tabindex="-1" aria-labelledby="webhookSimulatorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="webhookSimulatorModalLabel">
                    <i class="fas fa-satellite-dish text-info me-2"></i>Courier Webhook Simulator
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.delivery-options.simulate-webhook') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Test the real-time automatic status change! Select any order and send a mock status update as if the courier company sent it.
                    </p>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Order to Update <span class="text-danger">*</span></label>
                        <select name="order_id" class="form-select" required>
                            @forelse($recentOrders as $order)
                                <option value="{{ $order->id }}">
                                    #{{ $order->order_number }} - Current Status: {{ strtoupper($order->order_status) }} ({{ $order->shippingAddress?->name ?? ($order->user?->name ?? 'Customer') }})
                                </option>
                            @empty
                                <option value="" disabled selected>No orders available in database</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Courier Status to Simulate <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="delivered">Delivered (Will mark Order as Delivered & Approve Commissions)</option>
                            <option value="shipped">In Transit / Shipped (Will mark Order as Shipped)</option>
                            <option value="out_for_delivery">Out for Delivery</option>
                            <option value="cancelled">Cancelled / Returned (Will mark Order as Cancelled)</option>
                            <option value="in_review">In Review / Booked</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status Notes / Location (Optional)</label>
                        <input type="text" name="notes" class="form-control" placeholder="e.g. Delivered successfully to recipient by courier rider">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> Send Simulated Webhook
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyWebhookUrl(elementId) {
        let text = '';
        const el = document.getElementById(elementId);
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            text = el.value;
        } else {
            text = el.innerText.trim();
        }

        navigator.clipboard.writeText(text).then(() => {
            alert('Webhook URL copied to clipboard!\n' + text);
        }).catch(err => {
            console.error('Copy failed: ', err);
        });
    }
</script>
@endpush
@endsection