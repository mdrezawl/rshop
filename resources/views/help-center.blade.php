@extends('layouts.master')

@section('title', 'Help Center - ' . config('app.name'))

@section('content')
    <div class="help-center-wrapper">
        <!-- Help Hero with Search -->
        <section class="help-hero">
            <div class="container text-center py-5">
                <h1 class="display-4 fw-bold mb-3 text-white">How can we help you?</h1>
                <p class="lead mb-4 text-white opacity-75">Search our knowledge base or browse support categories below</p>

                <div class="search-container mx-auto" style="max-width: 600px;">
                    <div class="faq-search-box shadow-lg">
                        <div class="search-input-wrapper">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" id="faqSearchInput" class="form-control"
                                placeholder="Describe your issue (e.g. tracking, returns)...">
                        </div>
                        <button class="btn btn-primary search-btn" type="button">Search</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Action Cards -->
        <section class="quick-actions py-5 mt-n5">
            <div class="container">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-3">
                        <a href="{{ route('track-order') }}"
                            class="action-card text-decoration-none bg-white p-4 text-center d-block rounded-4 shadow-sm h-100">
                            <div class="icon-circle bg-primary-subtle text-primary mb-3 mx-auto">
                                <i class="bi bi-box-seam fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Track Order</h5>
                            <p class="text-muted small mb-0">Check status of your package</p>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('page.show', 'returns-refunds') }}"
                            class="action-card text-decoration-none bg-white p-4 text-center d-block rounded-4 shadow-sm h-100">
                            <div class="icon-circle bg-success-subtle text-success mb-3 mx-auto">
                                <i class="bi bi-arrow-counterclockwise fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Returns & Refunds</h5>
                            <p class="text-muted small mb-0">Learn about our simple policy</p>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('page.show', 'shipping-info') }}"
                            class="action-card text-decoration-none bg-white p-4 text-center d-block rounded-4 shadow-sm h-100">
                            <div class="icon-circle bg-info-subtle text-info mb-3 mx-auto">
                                <i class="bi bi-truck fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Shipping Info</h5>
                            <p class="text-muted small mb-0">Delivery times and charges</p>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('page.show', 'payment-info') }}"
                            class="action-card text-decoration-none bg-white p-4 text-center d-block rounded-4 shadow-sm h-100">
                            <div class="icon-circle bg-warning-subtle text-warning mb-3 mx-auto">
                                <i class="bi bi-credit-card fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Payments</h5>
                            <p class="text-muted small mb-0">Payment methods and security</p>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Sections -->
        <section class="faq-sections py-5">
            <div class="container">
                <div class="row">
                    <!-- Sidebar Categories -->
                    <div class="col-lg-3">
                        <div class="sticky-top" style="top: 100px; z-index: 10;">
                            <h5 class="fw-bold mb-3">Categories</h5>
                            <div class="list-group list-group-flush border rounded-4 bg-white overflow-hidden shadow-sm">
                                @foreach($faqs as $category => $items)
                                    <a href="#category-{{ Str::slug($category) }}"
                                        class="list-group-item list-group-item-action border-0 py-3">
                                        <i class="bi bi-folder2-open me-2"></i> {{ $category }}
                                    </a>
                                @endforeach
                                <a href="{{ route('page.show', 'privacy-policy') }}"
                                    class="list-group-item list-group-item-action border-0 py-3">
                                    <i class="bi bi-shield-check me-2"></i> Legal & Privacy
                                </a>
                            </div>

                            <div class="mt-4 p-4 rounded-4 bg-dark text-white text-center shadow">
                                <h6>Need more help?</h6>
                                <p class="small opacity-75">Our support team is available 24/7.</p>
                                <a href="{{ route('contact') }}"
                                    class="btn btn-outline-light btn-sm w-100 rounded-pill">Contact Us</a>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Contents -->
                    <div class="col-lg-9">
                        @foreach($faqs as $category => $items)
                            <div class="faq-group mb-5" id="category-{{ Str::slug($category) }}">
                                <h3 class="fw-bold mb-4 d-flex align-items-center">
                                    <span class="badge bg-primary rounded-circle p-2 me-3"
                                        style="width: 10px; height: 10px; display: inline-block;"></span>
                                    {{ $category }}
                                </h3>
                                <div class="accordion accordion-flush bg-white rounded-4 shadow-sm overflow-hidden"
                                    id="accordion-{{ Str::slug($category) }}">
                                    @foreach($items as $index => $faq)
                                        <div class="accordion-item border-bottom">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed py-4 px-4 fw-semibold" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#faq-{{ $faq->id }}">
                                                    {{ $faq->question }}
                                                </button>
                                            </h2>
                                            <div id="faq-{{ $faq->id }}" class="accordion-collapse collapse"
                                                data-bs-parent="#accordion-{{ Str::slug($category) }}">
                                                <div class="accordion-body p-4">
                                                    {!! $faq->answer !!}
                                                    <div
                                                        class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                                                        <span class="small">Was this helpful?</span>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-success helpful-btn"
                                                                data-faq="{{ $faq->id }}" data-type="yes">
                                                                <i class="bi bi-hand-thumbs-up me-1"></i> Yes
                                                            </button>
                                                            <button class="btn btn-outline-danger helpful-btn"
                                                                data-faq="{{ $faq->id }}" data-type="no">
                                                                <i class="bi bi-hand-thumbs-down me-1"></i> No
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Support Form / Ticket System Section -->
        <section class="support-ticket py-5 bg-primary-subtle">
            <div class="container">
                <div class="row justify-content-center">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('support-ticket.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Your Name</label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-3"
                                    placeholder="Full Name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light border-0 py-3"
                                    placeholder="email@example.com" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Subject</label>
                                <select name="subject" class="form-select bg-light border-0 py-3" required>
                                    <option value="">Choose issue type...</option>
                                    <option value="Order Tracking" {{ old('subject') == 'Order Tracking' ? 'selected' : '' }}>
                                        Order Tracking</option>
                                    <option value="Return/Refund Request" {{ old('subject') == 'Return/Refund Request' ? 'selected' : '' }}>Return/Refund Request</option>
                                    <option value="Payment Issue" {{ old('subject') == 'Payment Issue' ? 'selected' : '' }}>
                                        Payment Issue</option>
                                    <option value="Technical Error" {{ old('subject') == 'Technical Error' ? 'selected' : '' }}>Technical Error</option>
                                    <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea name="message" class="form-control bg-light border-0 py-3" rows="5"
                                    placeholder="Detailed description of your problem..."
                                    required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Attachments (Optional)</label>
                                <input type="file" name="attachment" class="form-control bg-light border-0 py-3">
                            </div>
                            <div class="col-md-12 text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">Submit
                                    Ticket</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
    <style>
        .help-hero {
            background: linear-gradient(135deg, #112d4e 0%, #3f72af 100%);
            padding: 80px 0 120px;
            position: relative;
        }

        .mt-n5 {
            margin-top: -80px !important;
        }

        .action-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            background: #fff;
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
            border-color: var(--primary-blue);
        }

        .icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .list-group-item-action:hover {
            background-color: #f8fafc !important;
            color: var(--primary-blue) !important;
            padding-left: 2rem !important;
            border-left: 4px solid var(--primary-blue) !important;
        }

        .accordion-button:not(.collapsed) {
            background-color: #f8fafc !important;
            color: var(--primary-blue) !important;
            box-shadow: none !important;
        }

        /* FAQ VISIBILITY FIX */
        .help-center-wrapper .accordion-body,
        .help-center-wrapper .accordion-body *,
        .help-center-wrapper .accordion-collapse.show .accordion-body,
        .help-center-wrapper .accordion-collapse.show .accordion-body *,
        .help-center-wrapper .collapsing .accordion-body,
        .help-center-wrapper .collapsing .accordion-body * {
            background-color: #ffffff !important;
            color: #111111 !important;
            opacity: 1 !important;
            visibility: visible !important;
            transition: none !important;
            -webkit-text-fill-color: #111111 !important;
        }

        .accordion-body {
            padding: 2rem !important;
            min-height: 50px;
        }

        /* FAQ Search Box Styling */
        .faq-search-box {
            background: #fff;
            border-radius: 50px;
            display: flex;
            align-items: center;
            padding: 8px;
            overflow: hidden;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .faq-search-box:focus-within {
            border-color: #3f72af;
            box-shadow: 0 0 0 6px rgba(63, 114, 175, 0.1) !important;
        }

        .search-input-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            padding-left: 20px;
        }

        .search-icon {
            color: #94a3b8;
            font-size: 1.25rem;
        }

        .faq-search-box .form-control {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 12px 15px !important;
            font-size: 1.1rem;
            color: #112d4e;
        }

        .faq-search-box .search-btn {
            border-radius: 40px;
            padding: 12px 35px;
            font-weight: 700;
            background-color: #3f72af;
            border: none;
        }

        .faq-search-box .search-btn:hover {
            background-color: #112d4e;
        }

        @media (max-width: 575.98px) {
            .faq-search-box {
                flex-direction: column;
                border-radius: 20px;
                padding: 12px;
                gap: 12px;
            }

            .search-input-wrapper {
                width: 100%;
                padding-left: 10px;
            }

            .faq-search-box .search-btn {
                width: 100%;
                border-radius: 12px;
                padding: 15px;
            }

            .faq-search-box .form-control {
                font-size: 1rem;
            }
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: transparent;
        }

        .sticky-top {
            transition: top 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 4px rgba(63, 114, 175, 0.1) !important;
        }

        /* Responsive Adjustments */
        @media (max-width: 991.98px) {
            .help-hero {
                padding: 60px 0 100px;
            }

            .display-4 {
                font-size: 2.5rem;
            }

            .mt-n5 {
                margin-top: -60px !important;
            }

            .sticky-top {
                position: relative !important;
                top: 0 !important;
                margin-bottom: 30px;
            }
        }

        @media (max-width: 767.98px) {
            .help-hero {
                padding: 40px 0 80px;
            }

            .display-4 {
                font-size: 2rem;
            }

            .lead {
                font-size: 1rem;
            }

            .mt-n5 {
                margin-top: -40px !important;
            }

            .support-ticket .card {
                padding: 2rem !important;
            }

            .accordion-button {
                padding: 1rem !important;
                font-size: 0.9rem;
            }

            .quick-actions .col-md-3 {
                width: 50% !important;
            }
        }

        @media (max-width: 575.98px) {
            .quick-actions .col-md-3 {
                width: 100% !important;
            }

            .support-ticket .card {
                padding: 1.5rem !important;
            }

            .display-4 {
                font-size: 1.75rem;
            }
        }
    </style>
    @push('scripts')
        <script> // Smooth scroll for anchors

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    const target = document.querySelector(targetId);

                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 120,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Helpful Buttons Logic
            document.querySelectorAll('.helpful-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const faqId = this.dataset.faq;
                    const type = this.dataset.type;
                    const parent = this.closest('.btn-group');

                    fetch(`/faq/${faqId}/helpful`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ type: type })
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                parent.innerHTML = '<span class="text-success small fw-bold">Thanks for your feedback!</span>';
                            } else {
                                alert(data.message);
                            }
                        });
                });
            });

            // Simple FAQ Filter/Search
            const faqSearch = document.getElementById('faqSearchInput');

            if (faqSearch) {
                faqSearch.addEventListener('input', function () {
                    const query = this.value.toLowerCase();
                    const accordionItems = document.querySelectorAll('.accordion-item');

                    accordionItems.forEach(item => {
                        const question = item.querySelector('.accordion-button').textContent.toLowerCase();
                        const answer = item.querySelector('.accordion-body').textContent.toLowerCase();

                        if (question.includes(query) || answer.includes(query)) {
                            item.style.display = 'block';
                        }

                        else {
                            item.style.display = 'none';
                        }
                    });

                    // Hide empty category headings
                    document.querySelectorAll('.faq-group').forEach(group => {
                        const visibleItems = group.querySelectorAll('.accordion-item[style="display: block;"]').length;
                        const allItems = group.querySelectorAll('.accordion-item').length;

                        // If input is empty, reset display
                        if (query === "") {
                            group.style.display = 'block';
                            group.querySelectorAll('.accordion-item').forEach(i => i.style.display = 'block');
                            return;
                        }

                        group.style.display = visibleItems > 0 ? 'block' : 'none';
                    });
                });
            }

</script>@endpush @endsection