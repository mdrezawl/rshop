<!-- Luxe Real Estate & Custom Vertical Layout (UltimaPress Demo Showcase) -->
<section class="realestate-hero py-5 text-white" style="background: linear-gradient(rgba(12, 74, 110, 0.82), rgba(12, 74, 110, 0.92)), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80') center/cover; min-height: 480px; display: flex; align-items: center;">
    <div class="container py-4">
        <div class="max-w-3xl">
            <span class="badge px-3 py-2 text-uppercase mb-3 fw-bold" style="background: {{ $activeTheme->colors['accent'] ?? '#d97706' }}; color: #ffffff;">
                Exclusive Architectural Estates
            </span>
            <h1 class="display-4 fw-bold mb-3" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">
                Find Your Signature Sanctuary in Prime Locations
            </h1>
            <p class="lead opacity-90 mb-4">
                Explore curated ultra-luxury residences, coastal estates, and contemporary penthouses verified by our private concierge.
            </p>
        </div>

        <!-- Filter Search Bar -->
        <div class="card border-0 rounded-4 p-3 shadow-lg bg-white text-dark mt-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1">Location</label>
                    <select class="form-select border-0 bg-light">
                        <option>Dublin Prime, Ireland</option>
                        <option>Manhattan, NY</option>
                        <option>Beverly Hills, CA</option>
                        <option>Mayfair, London</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1">Property Type</label>
                    <select class="form-select border-0 bg-light">
                        <option>Luxury Villa</option>
                        <option>Penthouse Suite</option>
                        <option>Waterfront Estate</option>
                        <option>Modern Architectural</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1">Price Range</label>
                    <select class="form-select border-0 bg-light">
                        <option>$1,000,000 - $3,000,000</option>
                        <option>$3,000,000 - $7,000,000</option>
                        <option>$7,000,000+</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1 d-none d-md-block">&nbsp;</label>
                    <button type="button" class="btn btn-primary w-100 fw-bold py-2 rounded-3" onclick="Swal.fire('Search Filter Active', 'Showing 6 matching premier listings in Dublin & Luxury zones', 'info')">
                        <i class="fas fa-search me-1"></i> Search Properties
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $properties = isset($cmsProperties) ? $cmsProperties : \App\Models\CmsProperty::where('status', '!=', 'Sold')->latest()->get();
    $locations = $properties->pluck('location')->unique()->values();
    $types = $properties->pluck('type')->unique()->values();
@endphp
<!-- Featured Properties Grid (Real Database Content) -->
<section id="listingsSection" class="py-5" style="background-color: {{ $activeTheme->colors['bg'] ?? '#f0f9ff' }};">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-primary">Curated Portfolio ({{ $properties->count() }} Active)</span>
                <h2 class="fw-bold mt-1" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">
                    Featured Luxury Listings
                </h2>
            </div>
            <a href="#mortgageCalculatorSection" class="btn btn-outline-primary fw-semibold">
                Estimate Mortgage <i class="fas fa-calculator ms-1"></i>
            </a>
        </div>

        <div class="row g-4" id="propertiesGrid">
            @forelse($properties as $prop)
            <div class="col-md-6 col-lg-4 property-card-col" data-location="{{ strtolower($prop->location) }}" data-type="{{ strtolower($prop->type) }}" data-price="{{ $prop->price }}">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm" style="background-color: {{ $activeTheme->colors['surface'] ?? '#ffffff' }};">
                    <div class="position-relative">
                        <img src="{{ $prop->image ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80' }}" class="card-img-top" style="height: 240px; object-fit: cover;" alt="{{ $prop->title }}">
                        <span class="badge bg-{{ $prop->status === 'Available' ? 'primary' : 'success' }} position-absolute top-0 start-0 m-3 px-3 py-2 fw-semibold">{{ $prop->status }}</span>
                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-3 px-3 py-1 fw-bold fs-6">
                            ${{ number_format($prop->price, 0) }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-muted small mb-1"><i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $prop->location }}</div>
                        <h5 class="fw-bold mb-2">{{ $prop->title }}</h5>
                        <p class="text-muted small mb-3">{{ $prop->description }}</p>
                        <div class="d-flex justify-content-between text-muted small pt-3 border-top">
                            <span><i class="fas fa-bed me-1"></i> {{ $prop->beds }} Beds</span>
                            <span><i class="fas fa-bath me-1"></i> {{ $prop->baths }} Baths</span>
                            <span><i class="fas fa-vector-square me-1"></i> {{ number_format($prop->sqft) }} sq ft</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0 pb-4 px-4 d-flex gap-2">
                        <button type="button" class="btn btn-outline-dark w-100 fw-semibold" onclick="calculateMortgageFor({{ (float) $prop->price }}, '{{ addslashes($prop->title) }}')">
                            <i class="fas fa-calculator me-1"></i> Mortgage
                        </button>
                        <button type="button" class="btn btn-primary w-100 fw-semibold" onclick="openPropertyTourModal('{{ addslashes($prop->title) }}', {{ $prop->id }})">
                            <i class="fas fa-calendar-check me-1"></i> Book Tour
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">No properties currently listed.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Tour Inquiry Modal (Real DB Persistence) -->
<div class="modal fade" id="propertyTourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="propertyTourForm" onsubmit="submitPropertyTour(event)" class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-calendar-check text-primary me-2"></i>Schedule Private Property Tour</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="tourPropertyTitle" value="">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Selected Property</label>
                    <input type="text" id="tourPropertyDisplay" class="form-control bg-light" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Your Name</label>
                    <input type="text" id="tourClientName" class="form-control" required placeholder="Full Name">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" id="tourClientEmail" class="form-control" required placeholder="you@email.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Phone</label>
                        <input type="text" id="tourClientPhone" class="form-control" placeholder="+1 234 567 890">
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Preferred Date &amp; Notes</label>
                    <textarea id="tourClientMsg" rows="2" class="form-control" placeholder="Preferred viewing date/time or mortgage questions..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Confirm Booking</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openPropertyTourModal(title, propId) {
        document.getElementById('tourPropertyTitle').value = title;
        document.getElementById('tourPropertyDisplay').value = title;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('propertyTourModal')).show();
        fetch('{{ url("cms/property") }}/' + propId + '/view', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).catch(() => {});
    }
    function submitPropertyTour(e) {
        e.preventDefault();
        fetch('{{ route("cms.inquiry.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({
                archetype: 'custom',
                name: document.getElementById('tourClientName').value,
                email: document.getElementById('tourClientEmail').value,
                phone: document.getElementById('tourClientPhone').value,
                subject: 'Private Viewing Tour Request',
                reference_title: document.getElementById('tourPropertyTitle').value,
                message: document.getElementById('tourClientMsg').value
            })
        }).then(r => r.json()).then(d => {
            if (d.success) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('propertyTourModal')).hide();
                document.getElementById('propertyTourForm').reset();
                Swal.fire('Tour Booked!', 'Your private tour request has been saved to our database.', 'success');
            }
        });
    }
</script>

<!-- Interactive Mortgage Calculator (As seen in the Video at 06:16 - 07:16!) -->
<section id="mortgageCalculatorSection" class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="badge bg-info-subtle text-info text-uppercase fw-bold px-3 py-1 mb-2">Smart Financial Widget</span>
                <h2 class="fw-bold mb-3" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">
                    Instant Mortgage & Repayment Estimator
                </h2>
                <p class="text-muted mb-4">
                    As showcased in the video demo, test affordability dynamically with live down-payment, interest rates, and loan terms.
                </p>
                <div class="p-4 rounded-4" style="background: {{ $activeTheme->colors['bg'] ?? '#f0f9ff' }}; border: 1px solid {{ $activeTheme->colors['border'] ?? '#bae6fd' }};">
                    <span class="small text-muted fw-semibold d-block">Estimated Monthly Payment</span>
                    <h1 class="fw-bold text-primary mb-1" id="monthlyPaymentDisplay">$5,524 <small class="fs-6 text-muted">/ month</small></h1>
                    <small class="text-muted d-block mt-2">Principal & Interest breakdown based on standard 30-year amortisation.</small>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card p-4 rounded-4 border shadow-sm" style="background-color: {{ $activeTheme->colors['surface'] ?? '#ffffff' }};">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-sliders-h text-primary me-2"></i>Mortgage Calculator Parameters</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Property Purchase Price ($)</label>
                            <input type="number" id="calcPrice" class="form-control" value="1295000" oninput="runMortgageCalc()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Down Payment ($ - 20% default)</label>
                            <input type="number" id="calcDown" class="form-control" value="259000" oninput="runMortgageCalc()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Interest Rate (%)</label>
                            <input type="number" step="0.1" id="calcRate" class="form-control" value="4.8" oninput="runMortgageCalc()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Loan Term (Years)</label>
                            <select id="calcYears" class="form-select" onchange="runMortgageCalc()">
                                <option value="30" selected>30 Years Fixed</option>
                                <option value="20">20 Years Fixed</option>
                                <option value="15">15 Years Fixed</option>
                            </select>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="button" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm" onclick="Swal.fire('Mortgage Pre-Approval', 'Estimated Monthly Installment: ' + document.getElementById('monthlyPaymentDisplay').innerText, 'success')">
                                <i class="fas fa-file-invoice-dollar me-2"></i> Request Mortgage Pre-Approval
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Mortgage Button (Exact feature from video at 06:17!) -->
<div class="position-fixed bottom-0 end-0 m-4 z-3 d-none d-md-block">
    <a href="#mortgageCalculatorSection" class="btn btn-primary shadow-lg rounded-pill px-4 py-3 fw-bold d-flex align-items-center gap-2" style="border: 2px solid #ffffff;">
        <i class="fas fa-calculator fa-lg"></i>
        <span>Mortgage Calculator</span>
    </a>
</div>

<script>
    function runMortgageCalc() {
        const price = parseFloat(document.getElementById('calcPrice').value) || 0;
        const down = parseFloat(document.getElementById('calcDown').value) || 0;
        const rate = (parseFloat(document.getElementById('calcRate').value) || 0) / 100 / 12;
        const years = parseInt(document.getElementById('calcYears').value) || 30;
        const n = years * 12;

        const principal = Math.max(0, price - down);
        if (principal <= 0 || rate <= 0) {
            document.getElementById('monthlyPaymentDisplay').innerHTML = '$0 <small class="fs-6 text-muted">/ month</small>';
            return;
        }

        const monthly = (principal * rate * Math.pow(1 + rate, n)) / (Math.pow(1 + rate, n) - 1);
        document.getElementById('monthlyPaymentDisplay').innerHTML = '$' + Math.round(monthly).toLocaleString() + ' <small class="fs-6 text-muted">/ month</small>';
    }

    function calculateMortgageFor(price, title) {
        document.getElementById('calcPrice').value = price;
        document.getElementById('calcDown').value = Math.round(price * 0.2);
        runMortgageCalc();
        document.getElementById('mortgageCalculatorSection').scrollIntoView({ behavior: 'smooth' });
    }
</script>
