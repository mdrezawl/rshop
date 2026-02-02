@extends('layouts.master')

@section('title', 'Cookie Policy - ' . config('app.name'))

@section('content')
    <main class="main bg-light">
        <!-- Hero Section -->
        <div class="cookie-hero">
            <div class="container relative z-10">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <span
                            class="badge badge-pill badge-light text-primary mb-3 px-3 py-2 font-weight-bold shadow-sm">Transparency</span>
                        <h1 class="text-white font-weight-bold mb-3 display-4">Cookie Policy</h1>
                        <p class="lead text-white-50 mb-0">Understanding how and why we use cookies to improve your
                            experience.</p>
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
                            <ul class="nav flex-column sidebar-nav" id="cookie-nav">
                                <li class="nav-item"><a class="nav-link active" href="#what-are-cookies">1. What are
                                        Cookies?</a></li>
                                <li class="nav-item"><a class="nav-link" href="#why-use">2. Why We Use Them</a></li>
                                <li class="nav-item"><a class="nav-link" href="#types">3. Types of Cookies</a></li>
                                <li class="nav-item"><a class="nav-link" href="#control">4. Your Choices</a></li>
                                <li class="nav-item"><a class="nav-link" href="#third-party">5. Third-Party Cookies</a></li>
                                <li class="nav-item"><a class="nav-link" href="#updates">6. Policy Updates</a></li>
                                <li class="nav-item"><a class="nav-link" href="#contact">7. Contact Us</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-lg-9">
                        <div class="cookie-content bg-white shadow-sm p-4 p-md-5 rounded-lg">

                            <section id="what-are-cookies" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-primary-light text-primary">
                                        <i class="fas fa-cookie-bite"></i>
                                    </div>
                                    <h2 class="section-title">1. What are Cookies?</h2>
                                </div>
                                <p>Cookies are small data files that are placed on your computer or mobile device when you
                                    visit a website. Cookies are widely used by website owners in order to make their
                                    websites work, or to work more efficiently, as well as to provide reporting information.
                                </p>
                                <p>Cookies set by the website owner (in this case,
                                    <strong>{{ config('app.name') }}</strong>) are called "first party cookies". Cookies set
                                    by parties other than the website owner are called "third party cookies".</p>
                            </section>

                            <section id="why-use" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-success-light text-success">
                                        <i class="fas fa-question-circle"></i>
                                    </div>
                                    <h2 class="section-title">2. Why Do We Use Cookies?</h2>
                                </div>
                                <p>We use first party and third party cookies for several reasons. Some cookies are required
                                    for technical reasons in order for our Websites to operate, and we refer to these as
                                    "essential" or "strictly necessary" cookies. Other cookies also enable us to track and
                                    target the interests of our users to enhance the experience on our Online Properties.
                                </p>
                            </section>

                            <section id="types" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-info-light text-info">
                                        <i class="fas fa-list-ul"></i>
                                    </div>
                                    <h2 class="section-title">3. Types of Cookies We Use</h2>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-0 bg-light">
                                            <div class="card-body">
                                                <h5 class="card-title font-weight-bold text-dark"><i
                                                        class="fas fa-shield-alt text-primary mr-2"></i> Essential Cookies
                                                </h5>
                                                <p class="card-text small text-muted">Strictly necessary for the website to
                                                    function. They cannot be switched off.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-0 bg-light">
                                            <div class="card-body">
                                                <h5 class="card-title font-weight-bold text-dark"><i
                                                        class="fas fa-tachometer-alt text-success mr-2"></i> Performance
                                                    Cookies</h5>
                                                <p class="card-text small text-muted">Allow us to count visits and traffic
                                                    sources so we can measure and improve performance.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-0 bg-light">
                                            <div class="card-body">
                                                <h5 class="card-title font-weight-bold text-dark"><i
                                                        class="fas fa-user-cog text-info mr-2"></i> Functional Cookies</h5>
                                                <p class="card-text small text-muted">Enable the website to provide enhanced
                                                    functionality and personalization.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-0 bg-light">
                                            <div class="card-body">
                                                <h5 class="card-title font-weight-bold text-dark"><i
                                                        class="fas fa-bullhorn text-warning mr-2"></i> Targeting Cookies
                                                </h5>
                                                <p class="card-text small text-muted">Used to build a profile of your
                                                    interests and show you relevant adverts.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section id="control" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-warning-light text-warning">
                                        <i class="fas fa-sliders-h"></i>
                                    </div>
                                    <h2 class="section-title">4. How Can I Control Cookies?</h2>
                                </div>
                                <p>You have the right to decide whether to accept or reject cookies. You can exercise your
                                    cookie rights by setting your preferences in the Cookie Consent Manager. In addition,
                                    most advertising networks offer you a way to opt out of targeted advertising.</p>
                                <div class="alert alert-info border-0 shadow-sm">
                                    <i class="fas fa-info-circle mr-2"></i> If you choose to reject cookies, you may still
                                    use our website though your access to some functionality and areas of our website may be
                                    restricted.
                                </div>
                            </section>

                            <section id="third-party" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-danger-light text-danger">
                                        <i class="fas fa-network-wired"></i>
                                    </div>
                                    <h2 class="section-title">5. Third-Party Cookies</h2>
                                </div>
                                <p>In addition to our own cookies, we may also use various third-parties cookies to report
                                    usage statistics of the Service, deliver advertisements on and through the Service, and
                                    so on. These third parties may track you across the Internet.</p>
                            </section>

                            <section id="updates" class="mb-5">
                                <div class="section-header">
                                    <div class="icon-box bg-secondary-light text-secondary">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <h2 class="section-title">6. Updates to this Policy</h2>
                                </div>
                                <p>We may update this Cookie Policy from time to time in order to reflect, for example,
                                    changes to the cookies we use or for other operational, legal or regulatory reasons.
                                    Please therefore re-visit this Cookie Policy regularly to stay informed about our use of
                                    cookies and related technologies.</p>
                            </section>

                            <section id="contact" class="mb-0">
                                <div class="section-header">
                                    <div class="icon-box bg-purple-light text-purple">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <h2 class="section-title">7. Contact Us</h2>
                                </div>
                                <p>If you have any questions about our use of cookies or other technologies, please email us
                                    at <a href="mailto:support@rubbyn.com">support@rubbyn.com</a> or by post to:</p>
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
        .cookie-hero {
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
        .cookie-content {
            border-radius: 12px;
            font-size: 1.05rem;
            line-height: 1.8;
            color: #4a5568;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .cookie-hero {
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