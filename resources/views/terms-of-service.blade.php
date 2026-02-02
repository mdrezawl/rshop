@extends('layouts.master')

@section('title', 'Terms of Service - ' . config('app.name'))

@section('content')
    <main class="main bg-light">
        <!-- Hero Section -->
        <div class="terms-hero">
            <div class="container relative z-10">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <span
                            class="badge badge-pill badge-light text-primary mb-3 px-3 py-2 font-weight-bold shadow-sm">Legal
                            Agreement</span>
                        <h1 class="text-white font-weight-bold mb-3 display-4">Terms of Service</h1>
                        <p class="lead text-white-50 mb-0">Please read these terms carefully before using our services.</p>
                        <p class="text-white-50 mt-3 small"><i class="fas fa-clock"></i> Last Updated: {{ date('F j, Y') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="hero-shape">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#f9f9f9" fill-opacity="1"
                        d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,261.3C960,256,1056,224,1152,197.3C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
        </div>

        <div class="page-content pb-5">
            <div class="container">
                <div class="row">
                    <!-- Table of Commons (Sticky Sidebar) -->
                    <div class="col-lg-3 d-none d-lg-block">
                        <div class="sticky-sidebar">
                            <h5 class="sidebar-title">Contents</h5>
                            <ul class="nav flex-column sidebar-nav" id="terms-nav">
                                <li class="nav-item"><a class="nav-link active" href="#introduction">1. Introduction</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#intellectual-property">2. Intellectual
                                        Property</a></li>
                                <li class="nav-item"><a class="nav-link" href="#user-responsibilities">3. User
                                        Responsibilities</a></li>
                                <li class="nav-item"><a class="nav-link" href="#account">4. Account & Security</a></li>
                                <li class="nav-item"><a class="nav-link" href="#purchases">5. Purchases & Payment</a></li>
                                <li class="nav-item"><a class="nav-link" href="#prohibited">6. Prohibited Activities</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#disclaimer">7. Disclaimer</a></li>
                                <li class="nav-item"><a class="nav-link" href="#liability">8. Limitation of Liability</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#changes">9. Changes to Terms</a></li>
                                <li class="nav-item"><a class="nav-link" href="#contact">10. Contact Us</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-lg-9">
                        <div class="terms-content bg-white shadow-sm p-4 p-md-5 rounded-lg">

                            <section id="introduction" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-primary-light text-primary">
                                        <i class="fas fa-handshake"></i>
                                    </div>
                                    <h2 class="section-title">1. Introduction</h2>
                                </div>
                                <p>Welcome to <strong>{{ config('app.name') }}</strong>. These Terms of Service ("Terms")
                                    govern your use of our website and services. By accessing or using our website, you
                                    agree to be bound by these Terms and our Privacy Policy. If you disagree with any part
                                    of the terms, then you may not access the service.</p>
                            </section>

                            <section id="intellectual-property" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-success-light text-success">
                                        <i class="fas fa-copyright"></i>
                                    </div>
                                    <h2 class="section-title">2. Intellectual Property Rights</h2>
                                </div>
                                <p>Other than the content you own, under these Terms,
                                    <strong>{{ config('app.name') }}</strong> and/or its licensors own all the intellectual
                                    property rights and materials contained in this website.</p>
                                <p>You are granted limited license only for purposes of viewing the material contained on
                                    this website.</p>
                                <div class="alert alert-warning border-0 shadow-sm" role="alert">
                                    <i class="fas fa-exclamation-triangle mr-2"></i> Unauthorized use of this website may
                                    give rise to a claim for damages and/or be a criminal offense.
                                </div>
                            </section>

                            <section id="user-responsibilities" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-info-light text-info">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <h2 class="section-title">3. User Responsibilities</h2>
                                </div>
                                <p>When using our website, you agree to:</p>
                                <ul class="list-styled">
                                    <li><i class="fas fa-check-circle text-success"></i> Provide accurate and complete
                                        information.</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Mantain the confidentiality of your
                                        account.</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Us the website for lawful purposes
                                        only.</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Not compromise the security of the
                                        website.</li>
                                </ul>
                            </section>

                            <section id="account" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-warning-light text-warning">
                                        <i class="fas fa-user-lock"></i>
                                    </div>
                                    <h2 class="section-title">4. Account & Security</h2>
                                </div>
                                <p>If you create an account on our website, you are responsible for maintaining the security
                                    of your account and you are fully responsible for all activities that occur under the
                                    account and any other actions taken in connection with it. We may, but have no
                                    obligation to, monitor and review new accounts before you may sign in and start using
                                    the Services.</p>
                            </section>

                            <section id="purchases" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-danger-light text-danger">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <h2 class="section-title">5. Purchases & Payment</h2>
                                </div>
                                <p>If you wish to purchase any product or service made available through the Service
                                    ("Purchase"), you may be asked to supply certain information relevant to your Purchase
                                    including, without limitation, your credit card number, the expiration date of your
                                    credit card, your billing address, and your shipping information.</p>
                                <p>You represent and warrant that: (i) you have the legal right to use any credit card(s) or
                                    other payment method(s) in connection with any Purchase; and that (ii) the information
                                    you supply to us is true, correct and complete.</p>
                            </section>

                            <section id="prohibited" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-dark text-white">
                                        <i class="fas fa-ban"></i>
                                    </div>
                                    <h2 class="section-title">6. Prohibited Activities</h2>
                                </div>
                                <p>You are specifically restricted from all of the following:</p>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light border-0 h-100">
                                            <div class="card-body">
                                                <h6 class="font-weight-bold text-danger"><i
                                                        class="fas fa-times-circle mr-2"></i> Illegal Acts</h6>
                                                <p class="small mb-0">Using this website in any way that is or may be
                                                    damaging to this website or contrary to applicable laws and regulations.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light border-0 h-100">
                                            <div class="card-body">
                                                <h6 class="font-weight-bold text-danger"><i
                                                        class="fas fa-times-circle mr-2"></i> Data Mining</h6>
                                                <p class="small mb-0">Engaging in any data mining, data harvesting, data
                                                    extracting or any other similar activity in relation to this website.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>


                            <section id="disclaimer" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-secondary-light text-secondary">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                    <h2 class="section-title">7. Disclaimer</h2>
                                </div>
                                <p>This website is provided "as is," with all faults, and {{ config('app.name') }} express
                                    no representations or warranties, of any kind related to this website or the materials
                                    contained on this website. Also, nothing contained on this website shall be interpreted
                                    as advising you.</p>
                            </section>

                            <section id="liability" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-primary-light text-primary">
                                        <i class="fas fa-gavel"></i>
                                    </div>
                                    <h2 class="section-title">8. Limitation of Liability</h2>
                                </div>
                                <p>In no event shall {{ config('app.name') }}, nor any of its officers, directors and
                                    employees, be held liable for anything arising out of or in any way connected with your
                                    use of this website whether such liability is under contract. {{ config('app.name') }},
                                    including its officers, directors and employees shall not be held liable for any
                                    indirect, consequential or special liability arising out of or in any way related to
                                    your use of this website.</p>
                            </section>

                            <section id="changes" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-success-light text-success">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <h2 class="section-title">9. Changes to Terms</h2>
                                </div>
                                <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any
                                    time. If a revision is material we will try to provide at least 30 days' notice prior to
                                    any new terms taking effect. What constitutes a material change will be determined at
                                    our sole discretion.</p>
                            </section>

                            <section id="contact" class="mb-0">
                                <div class="section-header">
                                    <div class="icon-box bg-purple-light text-purple">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <h2 class="section-title">10. Contact Us</h2>
                                </div>
                                <p>If you have any questions about these Terms, please contact us at <a
                                        href="mailto:support@rubbyn.com">support@rubbyn.com</a> or by post to:</p>
                                <address class="p-3 bg-light rounded border-left border-primary"
                                    style="border-left-width: 4px !important;">
                                    <strong>{{ config('app.name') }}</strong><br>
                                    78/2, B-Block, 2nd floor<br>
                                    Dhaka, 1200<br>
                                    Bangladesh
                                </address>
                            </section>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        /* Modern Variables & Utilities - Consistent with Privacy Policy */
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-light {
            background-color: #f9fafb !important;
        }

        .text-purple {
            color: #6f42c1;
        }

        .bg-purple-light {
            background-color: rgba(111, 66, 193, 0.1);
        }

        .bg-primary-light {
            background-color: rgba(13, 110, 253, 0.1);
        }

        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .bg-info-light {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .bg-warning-light {
            background-color: rgba(255, 193, 7, 0.1);
        }

        .bg-danger-light {
            background-color: rgba(220, 53, 69, 0.1);
        }

        .bg-secondary-light {
            background-color: rgba(108, 117, 125, 0.1);
        }

        /* Icon Box */
        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0;
            letter-spacing: -0.5px;
        }

        /* Hero Section */
        .terms-hero {
            background: var(--primary-gradient);
            padding: 80px 0 100px;
            position: relative;
            color: white;
            overflow: hidden;
        }

        .hero-shape {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            line-height: 0;
        }

        /* Sticky Sidebar */
        .sticky-sidebar {
            position: sticky;
            top: 20px;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
        }

        .sidebar-title {
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a0aec0;
        }

        .sidebar-nav .nav-link {
            color: #4a5568;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.2s;
            font-size: 0.95rem;
            border-left: 3px solid transparent;
        }

        .sidebar-nav .nav-link:hover {
            background-color: #f7fafc;
            color: #3182ce;
        }

        .sidebar-nav .nav-link.active {
            background-color: #ebf8ff;
            color: #3182ce;
            border-left-color: #3182ce;
            font-weight: 600;
        }

        /* Content */
        .terms-content {
            border-radius: 12px;
            font-size: 1.05rem;
            line-height: 1.8;
            color: #4a5568;
        }

        .list-styled {
            list-style: none;
            padding-left: 0;
        }

        .list-styled li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .list-styled li i {
            margin-right: 10px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .terms-hero {
                padding: 60px 0 80px;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Active state
        window.addEventListener('scroll', () => {
            let current = '';
            document.querySelectorAll('section').forEach(section => {
                const sectionTop = section.offsetTop;
                if (scrollY >= sectionTop - 100) {
                    current = section.getAttribute('id');
                }
            });

            document.querySelectorAll('.sidebar-nav .nav-link').forEach(li => {
                li.classList.remove('active');
                if (li.getAttribute('href').includes(current)) {
                    li.classList.add('active');
                }
            });
        });
    </script>
@endsection