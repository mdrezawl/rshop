<!-- Business & Corporate Agency Layout -->
<section class="business-hero py-5" style="background: linear-gradient(135deg, {{ $activeTheme->colors['primary'] ?? '#0f172a' }} 0%, {{ $activeTheme->colors['secondary'] ?? '#1e1b4b' }} 100%); color: #ffffff;">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge px-3 py-2 text-uppercase mb-3 shadow-sm" style="background: {{ $activeTheme->colors['accent'] ?? '#06b6d4' }}; color: #000; font-weight: 700; letter-spacing: 1px;">
                    Enterprise Solutions & Consulting
                </span>
                <h1 class="display-4 fw-bold mb-3" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }}; line-height: 1.15;">
                    Empowering Modern Enterprises with Strategic Digital Innovation
                </h1>
                <p class="lead mb-4 opacity-90">
                    We architect scalable cloud infrastructure, bespoke software solutions, and automated workflows to propel your business forward.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#consultationSection" class="btn btn-lg px-4 py-3 fw-bold text-white shadow-sm" style="background-color: {{ $activeTheme->colors['accent'] ?? '#6366f1' }}; border-radius: 12px;">
                        <i class="fas fa-calendar-check me-2"></i> Schedule Consultation
                    </a>
                    <a href="#servicesSection" class="btn btn-lg btn-outline-light px-4 py-3 fw-bold" style="border-radius: 12px;">
                        <i class="fas fa-layer-group me-2"></i> Explore Services
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="p-4 rounded-4 shadow-lg" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.15);">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 bg-white bg-opacity-10 rounded-3 text-center">
                                <h2 class="fw-bold mb-0 text-white">99.8%</h2>
                                <small class="text-white-50">Client Success Rate</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white bg-opacity-10 rounded-3 text-center">
                                <h2 class="fw-bold mb-0 text-white">500+</h2>
                                <small class="text-white-50">Enterprise Deployments</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white bg-opacity-10 rounded-3 text-center">
                                <h2 class="fw-bold mb-0 text-white">24/7</h2>
                                <small class="text-white-50">SLA Support</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white bg-opacity-10 rounded-3 text-center">
                                <h2 class="fw-bold mb-0 text-white">40+</h2>
                                <small class="text-white-50">Global Markets</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $services = isset($cmsServices) ? $cmsServices : \App\Models\CmsService::where('status', 'Active')->orderBy('sort_order')->latest()->get();
@endphp
<!-- Core Services Showcase (Real Database Content) -->
<section id="servicesSection" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="text-uppercase fw-bold small text-primary" style="letter-spacing: 1.5px;">What We Deliver</span>
            <h2 class="fw-bold mt-1" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">
                Engineered for Peak Performance
            </h2>
            <p class="text-muted">High-precision digital consulting and software capabilities designed for ambitious brands.</p>
        </div>

        <div class="row g-4">
            @foreach($services as $srv)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-4 border rounded-4 shadow-sm service-card">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-3 mb-3 text-white" style="background: {{ $activeTheme->colors['primary'] ?? '#0f172a' }}; width: 54px; height: 54px;">
                        <i class="{{ $srv->icon ?? 'fas fa-layer-group' }} fa-lg"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ $srv->title }}</h5>
                    <p class="text-muted small mb-0">{{ $srv->summary }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Portfolio / Case Studies -->
<section id="caseStudiesSection" class="py-5" style="background-color: {{ $activeTheme->colors['bg'] ?? '#f8fafc' }};">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-primary">Case Studies</span>
                <h2 class="fw-bold mt-1" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">Featured Project Milestones</h2>
            </div>
            <a href="#consultationSection" class="btn btn-outline-primary fw-semibold">
                Start a Consultation <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Global Logistics">
                    <div class="card-body p-4">
                        <span class="badge bg-primary-subtle text-primary mb-2">FinTech & Commerce</span>
                        <h5 class="fw-bold mb-2">Omnichannel Merchant Settlement Hub</h5>
                        <p class="text-muted small mb-0">Engineered a multi-tier automated escrow and real-time ledger settlement platform for 10,000+ regional vendors.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Analytics Engine">
                    <div class="card-body p-4">
                        <span class="badge bg-success-subtle text-success mb-2">Supply Chain</span>
                        <h5 class="fw-bold mb-2">Predictive Logistics Routing Matrix</h5>
                        <p class="text-muted small mb-0">Reduced consignment fulfillment delays by 38% via asynchronous multi-carrier courier webhooks and smart dispatching.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Team Collaboration">
                    <div class="card-body p-4">
                        <span class="badge bg-info-subtle text-info mb-2">Enterprise SaaS</span>
                        <h5 class="fw-bold mb-2">Universal Modular Plugin Architecture</h5>
                        <p class="text-muted small mb-0">Enabled hot-swappable add-on modules without taking down high-volume production stores.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Consultation / Lead Inquiry Section -->
<section id="consultationSection" class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold small text-primary">Get in Touch</span>
                <h2 class="fw-bold mt-1 mb-3" style="font-family: {{ $activeTheme->typography['heading_font'] ?? 'inherit' }};">
                    Let's Build Something Exceptional Together
                </h2>
                <p class="text-muted mb-4">
                    Whether you are architecting a high-volume marketplace, migrating legacy systems, or deploying AI workflows, our team is ready to consult.
                </p>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                        <i class="fas fa-envelope fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Direct Executive Inquiries</h6>
                        <small class="text-muted">contact@{{ parse_url(config('app.url'), PHP_URL_HOST) ?? 'rshop.com' }}</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success p-3 rounded-circle">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Rapid Turnaround</h6>
                        <small class="text-muted">Guaranteed response within 4 business hours</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border rounded-4 p-4 shadow-sm" style="background-color: {{ $activeTheme->colors['surface'] ?? '#f8fafc' }};">
                    <h5 class="fw-bold mb-3 text-dark">Request an Executive Briefing</h5>
                    <form id="businessInquiryForm" onsubmit="submitBusinessInquiry(event)">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Your Name</label>
                                <input type="text" id="bizName" class="form-control" required placeholder="John Doe">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Corporate Email</label>
                                <input type="email" id="bizEmail" class="form-control" required placeholder="john@enterprise.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Company / Organization</label>
                                <input type="text" id="bizCompany" class="form-control" placeholder="Acme Global Inc.">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Primary Objective</label>
                                <select id="bizSubject" class="form-select">
                                    <option>Enterprise Platform Development</option>
                                    <option>AI Automation &amp; Custom LLMs</option>
                                    <option>Cloud Infrastructure Scaling</option>
                                    <option>Modular CMS &amp; Multi-Archetype Setup</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Project Scope &amp; Timeline</label>
                                <textarea id="bizMessage" class="form-control" rows="3" placeholder="Briefly describe your requirements..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Consultation Request
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    function submitBusinessInquiry(e) {
        e.preventDefault();
        fetch('{{ route("cms.inquiry.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                archetype: 'business',
                name: document.getElementById('bizName').value,
                email: document.getElementById('bizEmail').value,
                subject: document.getElementById('bizSubject').value,
                reference_title: document.getElementById('bizCompany').value || 'Corporate Advisory',
                message: document.getElementById('bizMessage').value
            })
        }).then(r => r.json()).then(d => {
            if (d.success) {
                Swal.fire('Inquiry Saved!', 'Thank you! Your inquiry has been logged for our advisory team.', 'success');
                document.getElementById('businessInquiryForm').reset();
            }
        });
    }
</script>
