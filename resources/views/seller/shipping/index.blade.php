@extends('layouts.seller')

@section('title', 'Shipping & Delivery Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">Shipping & Delivery Settings</h4>
            <p class="text-muted small mb-0">Configure your store's shipping rates, location-based fees, and free delivery thresholds.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('seller.shipping.update') }}" method="POST">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Shipping Model & Basic Rates -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 bg-primary-subtle text-primary rounded-3">
                                <i class="bi bi-truck fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Delivery Fee Structure</h6>
                                <p class="text-muted small mb-0">Choose how you want to charge your customers for shipping.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Shipping Calculation Method</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="p-3 border rounded-3 d-flex align-items-start gap-2 cursor-pointer h-100 shipping-option-card">
                                        <input type="radio" name="shipping_type" value="flat" class="mt-1" {{ old('shipping_type', $setting->shipping_type ?? 'flat') == 'flat' ? 'checked' : '' }}>
                                        <div>
                                            <div class="fw-bold text-dark small">Standard Flat Rate</div>
                                            <div class="text-muted small">Charge a single fixed rate or city/outside city rates.</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="p-3 border rounded-3 d-flex align-items-start gap-2 cursor-pointer h-100 shipping-option-card">
                                        <input type="radio" name="shipping_type" value="location_based" class="mt-1" {{ old('shipping_type', $setting->shipping_type ?? 'flat') == 'location_based' ? 'checked' : '' }}>
                                        <div>
                                            <div class="fw-bold text-dark small">Custom Location-Based</div>
                                            <div class="text-muted small">Set custom delivery pricing based on customer city/division.</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-secondary">Default Standard Fee</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">৳</span>
                                    <input type="number" step="0.01" min="0" name="shipping_fee" class="form-control border-start-0 rounded-end py-2" value="{{ old('shipping_fee', $setting->shipping_fee ?? 60) }}" placeholder="60">
                                </div>
                                <div class="form-text small">Default fallback fee.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-secondary">Inside City Fee</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">৳</span>
                                    <input type="number" step="0.01" min="0" name="inside_city_shipping_fee" class="form-control border-start-0 rounded-end py-2" value="{{ old('inside_city_shipping_fee', $setting->inside_city_shipping_fee ?? 60) }}" placeholder="60">
                                </div>
                                <div class="form-text small">E.g. Inside Dhaka/City</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-secondary">Outside City Fee</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">৳</span>
                                    <input type="number" step="0.01" min="0" name="outside_city_shipping_fee" class="form-control border-start-0 rounded-end py-2" value="{{ old('outside_city_shipping_fee', $setting->outside_city_shipping_fee ?? 120) }}" placeholder="120">
                                </div>
                                <div class="form-text small">E.g. Nationwide / Out of city</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Free Shipping Minimum Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">৳</span>
                                    <input type="number" step="0.01" min="0" name="free_shipping_min_amount" class="form-control border-start-0 rounded-end py-2" value="{{ old('free_shipping_min_amount', $setting->free_shipping_min_amount ?? 0) }}" placeholder="0">
                                </div>
                                <div class="form-text small">Set 0 or empty if you do not offer free delivery. Example: ৳1500 for Free Delivery.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Estimated Delivery Time</label>
                                <input type="text" name="estimated_delivery_days" class="form-control rounded-3 py-2 px-3" value="{{ old('estimated_delivery_days', $setting->estimated_delivery_days ?? '2-4 Days') }}" placeholder="e.g. 2-4 Business Days">
                                <div class="form-text small">Displayed to customers on product & shop pages.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Location-Based Pricing Rates Table -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 bg-info-subtle text-info rounded-3">
                                <i class="bi bi-geo-alt fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Location-Based Delivery Rates</h6>
                                <p class="text-muted small mb-0">Specify exact delivery charges for specific cities, divisions, or zones.</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="addLocationRateRow()">
                            <i class="bi bi-plus-lg me-1"></i> Add Zone
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle" id="locationRatesTable">
                                <thead class="table-light small text-secondary">
                                    <tr>
                                        <th>Location / City / Zone</th>
                                        <th style="width: 150px;">Delivery Fee (৳)</th>
                                        <th style="width: 180px;">Estimated Days</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $locationRates = is_array($setting->location_shipping_rates ?? null) 
                                            ? $setting->location_shipping_rates 
                                            : (json_decode($setting->location_shipping_rates ?? '[]', true) ?: []);
                                    @endphp

                                    @forelse($locationRates as $index => $rate)
                                        <tr class="rate-row">
                                            <td>
                                                <input type="text" name="location_rates[{{ $index }}][location]" class="form-control form-control-sm rounded-3" value="{{ $rate['location'] ?? '' }}" placeholder="e.g. Chittagong City" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0" name="location_rates[{{ $index }}][fee]" class="form-control form-control-sm rounded-3" value="{{ $rate['fee'] ?? '' }}" placeholder="80" required>
                                            </td>
                                            <td>
                                                <input type="text" name="location_rates[{{ $index }}][days]" class="form-control form-control-sm rounded-3" value="{{ $rate['days'] ?? '' }}" placeholder="2-3 Days">
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeRateRow(this)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="empty-rates-row">
                                            <td colspan="4" class="text-center py-4 text-muted small">
                                                No custom location rates added yet. Click "+ Add Zone" above to define rates for specific districts or regions.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Summary Preview & Tips -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary text-white p-4">
                    <h5 class="fw-bold mb-2"><i class="bi bi-shield-check me-2"></i> Free Delivery Boost</h5>
                    <p class="small text-white-50 mb-3">Stores offering Free Delivery badges on orders over threshold see an average of <strong>32% higher order value</strong>!</p>
                    <div class="p-3 bg-white bg-opacity-10 rounded-3 border border-white border-opacity-10">
                        <div class="small fw-bold text-warning mb-1">Customer Shop Badge Preview:</div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white text-dark rounded-pill shadow-sm small fw-bold">
                            <i class="bi bi-gift-fill text-danger"></i> Free Shipping on orders over ৳{{ $setting->free_shipping_min_amount ?? 1000 }}
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-primary me-2"></i> Quick Tips for Sellers</h6>
                        <ul class="text-muted small ps-3 mb-0 space-y-2">
                            <li class="mb-2"><strong>Standard Rates:</strong> Easy for buyers to understand upfront before checkout.</li>
                            <li class="mb-2"><strong>Location Based:</strong> Perfect if courier services charge you different rates based on distance.</li>
                            <li class="mb-2"><strong>Live Order Tracking:</strong> After you ship, enter courier tracking IDs inside your Orders tab to automatically send tracking links to customers!</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Save Shipping Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let rateIndex = {{ count($locationRates ?? []) }};

function addLocationRateRow() {
    const emptyRow = document.querySelector('.empty-rates-row');
    if (emptyRow) emptyRow.remove();

    const tbody = document.querySelector('#locationRatesTable tbody');
    const tr = document.createElement('tr');
    tr.className = 'rate-row';
    tr.innerHTML = `
        <td>
            <input type="text" name="location_rates[${rateIndex}][location]" class="form-control form-control-sm rounded-3" placeholder="e.g. Sylhet / Rajshahi" required>
        </td>
        <td>
            <input type="number" step="0.01" min="0" name="location_rates[${rateIndex}][fee]" class="form-control form-control-sm rounded-3" placeholder="100" required>
        </td>
        <td>
            <input type="text" name="location_rates[${rateIndex}][days]" class="form-control form-control-sm rounded-3" placeholder="3-5 Days">
        </td>
        <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeRateRow(this)">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    rateIndex++;
}

function removeRateRow(btn) {
    const row = btn.closest('tr');
    row.remove();
    const rows = document.querySelectorAll('#locationRatesTable tbody tr');
    if (rows.length === 0) {
        document.querySelector('#locationRatesTable tbody').innerHTML = `
            <tr class="empty-rates-row">
                <td colspan="4" class="text-center py-4 text-muted small">
                    No custom location rates added yet. Click "+ Add Zone" above to define rates for specific districts or regions.
                </td>
            </tr>
        `;
    }
}
</script>

<style>
.cursor-pointer { cursor: pointer; }
.shipping-option-card:hover {
    border-color: #0d6efd !important;
    background-color: #f8faff;
}
</style>
@endsection
