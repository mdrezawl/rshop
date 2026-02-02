@extends('layouts.master')

@section('title', 'Privacy Policy - ' . config('app.name'))

@section('content')
    <main class="main bg-light">
        <!-- Hero Section -->
        <div class="privacy-hero">
            <div class="container relative z-10">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <span
                            class="badge badge-pill badge-light text-primary mb-3 px-3 py-2 font-weight-bold shadow-sm">Legal
                            & Compliance</span>
                        <h1 class="text-white font-weight-bold mb-3 display-4">Privacy Policy</h1>
                        <p class="lead text-white-50 mb-0">We believe in transparency and keeping your data safe. Here’s
                            what you need to know.</p>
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
                            <ul class="nav flex-column sidebar-nav" id="privacy-nav">
                                <li class="nav-item"><a class="nav-link active" href="#introduction">1. Introduction</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#info-collect">2. Information We Collect</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#how-use">3. How We Use Data</a></li>
                                <li class="nav-item"><a class="nav-link" href="#sharing">4. Sharing & Disclosure</a></li>
                                <li class="nav-item"><a class="nav-link" href="#security">5. Data Security</a></li>
                                <li class="nav-item"><a class="nav-link" href="#rights">6. Your Rights</a></li>
                                <li class="nav-item"><a class="nav-link" href="#cookies">7. Cookies Policy</a></li>
                                <li class="nav-item"><a class="nav-link" href="#changes">8. Changes to Policy</a></li>
                                <li class="nav-item"><a class="nav-link" href="#contact">9. Contact Us</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-lg-9">
                        <div class="privacy-content bg-white shadow-sm p-4 p-md-5 rounded-lg">

                            <section id="introduction" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-primary-light text-primary">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <h2 class="section-title">1. Introduction</h2>
                                </div>
                                <p>Welcome to <strong>{{ config('app.name') }}</strong> ("we," "our," or "us"). We are
                                    committed to protecting your personal information and your right to privacy. If you have
                                    any questions or concerns about this privacy notice, or our practices with regards to
                                    your personal information, please contact us.</p>
                                <p>When you visit our website and use our services, you trust us with your personal
                                    information. We take your privacy very seriously. In this privacy policy, we seek to
                                    explain to you in the clearest way possible what information we collect, how we use it,
                                    and what rights you have in relation to it.</p>
                            </section>

                            <section id="info-collect" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-success-light text-success">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <h2 class="section-title">2. Information We Collect</h2>
                                </div>
                                <p>We collect personal information that you voluntarily provide to us when you register on
                                    the website, express an interest in obtaining information about us or our products and
                                    services, when you participate in activities on the website (such as by posting messages
                                    in our online forums or entering competitions, contests or giveaways) or otherwise when
                                    you contact us.</p>
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title text-dark"><i class="fas fa-user mr-2"></i>Personal Data</h5>
                                        <p class="card-text mb-0">Name, email address, postal address, phone number, and
                                            other similar contact data.</p>
                                    </div>
                                </div>
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title text-dark"><i class="fas fa-credit-card mr-2"></i>Payment Data
                                        </h5>
                                        <p class="card-text mb-0">We may collect data necessary to process your payment if
                                            you make purchases, such as your payment instrument number (such as a credit
                                            card number), and the security code associated with your payment instrument.</p>
                                    </div>
                                </div>
                            </section>

                            <section id="how-use" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-info-light text-info">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <h2 class="section-title">3. How We Use Your Information</h2>
                                </div>
                                <p>We use personal information collected via our website for a variety of business purposes
                                    described below. We process your personal information for these purposes in reliance on
                                    our legitimate business interests, in order to enter into or perform a contract with
                                    you, with your consent, and/or for compliance with our legal obligations.</p>
                                <ul class="list-styled">
                                    <li><i class="fas fa-check text-success"></i> To facilitate account creation and logon
                                        process.</li>
                                    <li><i class="fas fa-check text-success"></i> To send you marketing and promotional
                                        communications.</li>
                                    <li><i class="fas fa-check text-success"></i> To fulfill and manage your orders.</li>
                                    <li><i class="fas fa-check text-success"></i> To post testimonials (with your consent).
                                    </li>
                                    <li><i class="fas fa-check text-success"></i> To deliver targeted advertising to you.
                                    </li>
                                </ul>
                            </section>

                            <section id="sharing" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-warning-light text-warning">
                                        <i class="fas fa-share-alt"></i>
                                    </div>
                                    <h2 class="section-title">4. Sharing & Disclosure</h2>
                                </div>
                                <p>We only share information with your consent, to comply with laws, to provide you with
                                    services, to protect your rights, or to fulfill business obligations.</p>
                                <p>We may process or share your data that we hold based on the following legal basis:</p>
                                <div class="row text-center mt-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 border rounded">
                                            <h6 class="font-weight-bold">Consent</h6>
                                            <p class="small text-muted mb-0">Specific consent to use your personal info.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 border rounded">
                                            <h6 class="font-weight-bold">Legal Obligations</h6>
                                            <p class="small text-muted mb-0">To comply with applicable laws.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 border rounded">
                                            <h6 class="font-weight-bold">Vital Interests</h6>
                                            <p class="small text-muted mb-0">To protect your vital interests.</p>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section id="security" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-danger-light text-danger">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <h2 class="section-title">5. Data Security</h2>
                                </div>
                                <p>We have implemented appropriate technical and organizational security measures designed
                                    to protect the security of any personal information we process. However, please also
                                    remember that we cannot guarantee that the internet itself is 100% secure. Although we
                                    will do our best to protect your personal information, transmission of personal
                                    information to and from our website is at your own risk.</p>
                            </section>

                            <section id="rights" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-primary-light text-primary">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <h2 class="section-title">6. Your Privacy Rights</h2>
                                </div>
                                <p>In some regions, you have certain rights under applicable data protection laws. These may
                                    include the right (i) to request access and obtain a copy of your personal information,
                                    (ii) to request rectification or erasure; (iii) to restrict the processing of your
                                    personal information; and (iv) if applicable, to data portability.</p>
                                <div class="alert alert-info border-0 shadow-sm" role="alert">
                                    If you are a resident in the European Economic Area (EEA), you also have the right to
                                    complain to your local data protection supervisory authority.
                                </div>
                            </section>

                            <section id="cookies" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-success-light text-success">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <h2 class="section-title">7. Cookies and Tracking</h2>
                                </div>
                                <p>We may use cookies and similar tracking technologies (like web beacons and pixels) to
                                    access or store information. Specific information about how we use such technologies and
                                    how you can refuse certain cookies is set out in our Cookie Notice.</p>
                            </section>

                            <section id="changes" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-secondary-light text-secondary">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <h2 class="section-title">8. Updates to this Policy</h2>
                                </div>
                                <p>We may update this privacy notice from time to time. The updated version will be
                                    indicated by an updated "Revised" date and the updated version will be effective as soon
                                    as it is accessible. We encourage you to review this privacy notice frequently to be
                                    informed of how we are protecting your information.</p>
                            </section>

                            <section id="contact" class="mb-0">
                                <div class="section-header">
                                    <div class="icon-box bg-purple-light text-purple">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <h2 class="section-title">9. Contact Us</h2>
                                </div>
                                <p>If you have questions or comments about this policy, you may email us at <a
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
        /* Modern Variables & Utilities */
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --header-bg: #1a1c23;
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
        .privacy-hero {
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
            /* Adjust based on navbar height */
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

        /* Content Card */
        .privacy-content {
            border-radius: 12px;
            font-size: 1.05rem;
            line-height: 1.8;
            color: #4a5568;
        }

        .privacy-content h3 {
            font-size: 1.4rem;
            font-weight: 600;
            margin-top: 1.5rem;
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
            .privacy-hero {
                padding: 60px 0 80px;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>

    <script>
        // Smooth scroll for sidebar links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Active state for sidebar on scroll (Optional simple implementation)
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