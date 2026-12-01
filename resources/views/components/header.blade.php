<!-- Top Header Bar -->
<style>
    /* PREMIUM MOBILE HEADER FIXES - STRICTLY SCOPED */
    @media (max-width: 991px) {

        /* Hide unwanted elements */
        .category-nav {
            display: none !important;
        }

        .mobile-search-bar-inline {
            display: none !important;
        }

        .mobile-menu-toggle {
            width: 42px;
            height: 42px;
            display: flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: transparent !important;
            color: #1e293b !important;
            border: 1px solid transparent !important;
            transition: all 0.2s ease;
            margin-right: 12px;
            padding: 0;
        }

        .nav-left {
            display: flex !important;
            align-items: center !important;
        }

        .main-header {
            padding: 12px 0 !important;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 1000 !important;
        }

        .logo img {
            max-height: 28px !important;
        }

        .nav-right {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            flex: 1 !important;
            justify-content: flex-end !important;
        }

        .mobile-search-trigger {
            width: 42px;
            height: 42px;
            display: flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f8fafc !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .cart-btn {
            width: 42px;
            height: 42px;
            background: #112d4e !important;
            color: white !important;
            border-radius: 12px !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            position: relative !important;
        }

        .cart-btn .badge {
            position: absolute !important;
            top: -5px !important;
            right: -5px !important;
            background: #f43f5e !important;
            border: 2px solid #fff !important;
            font-size: 10px !important;
            padding: 2px 5px !important;
        }
    }

    /* SEARCH OVERLAY - HIDDEN ON DESKTOP BY DEFAULT */
    .search-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        z-index: 99999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: none;
        /* Crucial: display none on desktop */
        flex-direction: column;
        padding: 24px;
    }

    /* Show only on mobile when active */
    @media (max-width: 991px) {
        .search-overlay {
            display: flex;
        }
    }

    .search-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .search-overlay-header {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 25px;
    }

    .close-search-overlay {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #f1f5f9;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        font-size: 28px;
    }

    .search-overlay-content {
        width: 100%;
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.4s ease;
    }

    .search-overlay.active .search-overlay-content {
        transform: translateY(0);
        opacity: 1;
    }

    .search-overlay-form {
        position: relative;
        margin-bottom: 30px;
    }

    .search-overlay-input {
        width: 100%;
        padding: 18px 20px 18px 56px;
        font-size: 1.1rem;
        border: 2px solid #e2e8f0;
        border-radius: 18px;
        background: white;
        outline: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .search-overlay-form svg {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .popular-tag {
        display: inline-block;
        padding: 10px 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #475569;
        text-decoration: none;
        margin: 4px;
    }
</style>

@php
    $settings = \App\Models\Setting::getInstance();
    $content = $settings->home_page_content ?? [];
    $headerTheme = $activeTheme ?? ($masterActiveTheme ?? ($globalActiveTheme ?? null));
    if (!$headerTheme) {
        try {
            $headerTheme = \App\Models\Theme::getActive();
        } catch (\Throwable $e) {
            $headerTheme = null;
        }
    }
    $headerArchetype = $headerTheme->archetype ?? 'ecommerce';
    $showEcommerceHeader = ($headerArchetype === 'ecommerce') && is_feature_enabled('Ecommerce', true);
@endphp

@if(is_feature_enabled('AnnouncementBar'))
<div class="top-header d-none d-md-block">
    <div class="container">
        <div class="top-header-content">
            @if($showEcommerceHeader)
                <div class="top-left">
                    <span>{{ $content['top_left_text_1'] ?? '🛍️ Shop your favorite products' }}</span>
                </div>
                <div class="top-right">
                    @if(is_feature_enabled('MultiVendor'))
                        <a href="{{ $content['top_link_1_url'] ?? route('seller.register') }}"
                            class="top-link">{{ $content['top_link_1_text'] ?? '🏪 Sell on ' . get_site_name() }}</a>
                        <span class="divider">|</span>
                        @if(auth('seller')->check())
                            <a href="{{ route('seller.dashboard') }}" class="top-link">Seller Dashboard</a>
                        @else
                            <a href="{{ route('seller.login') }}" class="top-link">Seller Login</a>
                        @endif
                    @endif
                    @if(is_feature_enabled('Affiliate'))
                        <span class="divider">|</span>
                        <a href="{{ route('affiliate.login') }}" class="top-link">💰 Affiliate Program</a>
                    @endif
                    @if(is_feature_enabled('SupportTickets'))
                        <span class="divider">|</span>
                        <a href="{{ $content['top_link_2_url'] ?? route('help-center') }}"
                            class="top-link">{{ $content['top_link_2_text'] ?? 'Help & Support' }}</a>
                    @endif
                    @if(is_feature_enabled('OrderTracking'))
                        <span class="divider">|</span>
                        <a href="{{ $content['top_link_3_url'] ?? route('track-order') }}"
                            class="top-link">{{ $content['top_link_3_text'] ?? 'Track Order' }}</a>
                    @endif
                </div>
            @else
                <div class="top-left">
                    @if($headerArchetype === 'blog')
                        <span>📰 {{ $headerTheme->name ?? get_site_name() }} — Editorial Journal &amp; Deep Dives</span>
                    @elseif($headerArchetype === 'business')
                        <span>🏢 {{ $headerTheme->name ?? get_site_name() }} — Enterprise Solutions &amp; Advisory</span>
                    @elseif($headerArchetype === 'custom')
                        <span>🏛️ {{ $headerTheme->name ?? get_site_name() }} — Curated Estates &amp; Living</span>
                    @else
                        <span>🌐 Welcome to {{ get_site_name() }}</span>
                    @endif
                </div>
                <div class="top-right">
                    <a href="{{ route('page.show', 'about') }}" class="top-link">About Us</a>
                    <span class="divider">|</span>
                    <a href="{{ route('contact') }}" class="top-link">Contact</a>
                    @if($headerArchetype === 'blog')
                        <span class="divider">|</span>
                        <a href="{{ url('/#newsletterSection') }}" class="top-link">Newsletter</a>
                    @elseif($headerArchetype === 'business')
                        <span class="divider">|</span>
                        <a href="{{ url('/#consultationSection') }}" class="top-link">Schedule Consultation</a>
                    @elseif($headerArchetype === 'custom')
                        <span class="divider">|</span>
                        <a href="{{ url('/#mortgageCalculatorSection') }}" class="top-link">Mortgage Estimator</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endif

<header class="main-header">
    <div class="container">
        <nav class="navbar">
            <div class="nav-left">
                <button class="mobile-menu-toggle d-lg-none" id="mobileMenuToggle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="logo">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        @if(get_logo())
                            <img src="{{ get_logo() }}" alt="{{ get_site_name() }}" style="max-height: 50px;">
                        @else
                            <h1>{{ get_site_name() }}</h1>
                            <span class="logo-tagline">
                                @if($showEcommerceHeader)
                                    Marketplace
                                @elseif($headerArchetype === 'blog')
                                    Editorial &amp; Magazine
                                @elseif($headerArchetype === 'business')
                                    Corporate &amp; Solutions
                                @elseif($headerArchetype === 'custom')
                                    Real Estate &amp; Living
                                @else
                                    Content Hub
                                @endif
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            @if($showEcommerceHeader)
            <div class="nav-center d-none d-lg-block">
                <form action="{{ route('products.index') }}" method="GET" class="search-bar-enhanced">
                    <select class="category-dropdown" name="category" id="categorySelect">
                        <option value="all">All</option>
                        @if(isset($menuCategories) && count($menuCategories) > 0)
                            @foreach($menuCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <div class="search-input-wrapper">
                        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input type="text" name="q" placeholder="Search for products, brands and more..."
                            class="search-input" id="searchInput" value="{{ request('q') }}" autocomplete="off" />
                    </div>
                    <button type="submit" class="search-btn" id="searchBtn"><span>Search</span></button>
                </form>
            </div>
            @else
            <div class="nav-center d-none d-lg-flex align-items-center justify-content-center gap-4">
                <a href="{{ route('home') }}" class="text-decoration-none fw-semibold text-dark small">Home</a>
                @if($headerArchetype === 'blog')
                    <a href="{{ url('/#featuredStory') }}" class="text-decoration-none fw-semibold text-secondary small">Editor's Pick</a>
                    <a href="{{ url('/#topicsBar') }}" class="text-decoration-none fw-semibold text-secondary small">Topics</a>
                    <a href="{{ url('/#articlesFeed') }}" class="text-decoration-none fw-semibold text-secondary small">Articles</a>
                    <a href="{{ url('/#newsletterSection') }}" class="text-decoration-none fw-semibold text-secondary small">Newsletter</a>
                @elseif($headerArchetype === 'business')
                    <a href="{{ url('/#servicesSection') }}" class="text-decoration-none fw-semibold text-secondary small">Services</a>
                    <a href="{{ url('/#caseStudiesSection') }}" class="text-decoration-none fw-semibold text-secondary small">Case Studies</a>
                    <a href="{{ url('/#consultationSection') }}" class="text-decoration-none fw-semibold text-secondary small">Consultation</a>
                @elseif($headerArchetype === 'custom')
                    <a href="{{ url('/#listingsSection') }}" class="text-decoration-none fw-semibold text-secondary small">Featured Listings</a>
                    <a href="{{ url('/#mortgageCalculatorSection') }}" class="text-decoration-none fw-semibold text-secondary small">Mortgage Calculator</a>
                @endif
                <a href="{{ route('page.show', 'about') }}" class="text-decoration-none fw-semibold text-secondary small">About</a>
                <a href="{{ route('contact') }}" class="text-decoration-none fw-semibold text-secondary small">Contact</a>
            </div>
            @endif

            <div class="nav-right">
                @if($showEcommerceHeader)
                <button class="mobile-search-trigger d-lg-none" id="mobileSearchTrigger">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>
                @if(is_feature_enabled('FlashSales'))
                    <div class="quick-actions d-none d-lg-flex">
                        <a href="{{ route('products.index', ['deals' => 1]) }}" class="quick-action-btn"
                            title="Today's Deals">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span class="quick-action-label">Deals</span>
                        </a>
                    </div>
                @endif

                @if(is_feature_enabled('ProductCompare'))
                    <a href="{{ route('compare.index') }}" class="nav-icon-btn d-none d-lg-flex" title="Compare Products">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="16 3 21 3 21 8 16 8"></polyline>
                            <line x1="4" y1="20" x2="21" y2="3"></line>
                            <polyline points="21 16 21 21 16 21"></polyline>
                            <line x1="15" y1="15" x2="21" y2="21"></line>
                            <line x1="4" y1="4" x2="9" y2="9"></line>
                        </svg>
                        <span>Compare</span>
                    </a>
                @endif
                @if(is_feature_enabled('WishlistSystem'))
                    <a href="{{ route('wishlist.index') }}" class="nav-icon-btn d-none d-lg-flex">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                            </path>
                        </svg>
                        <span>Wishlist</span>
                    </a>
                @endif
                @if(is_feature_enabled('EcommerceCore', true))
                <a href="{{ route('cart.index') }}" class="nav-icon-btn cart-btn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="d-none d-lg-block">Cart</span>
                    <span class="badge" id="cart-count-badge">{{ $sharedCartCount ?? 0 }}</span>
                </a>
                @endif
                @else
                    <div class="d-none d-lg-flex align-items-center gap-2">
                        @if($headerArchetype === 'blog')
                            <a href="{{ url('/#newsletterSection') }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold">
                                <i class="fas fa-envelope-open-text me-1"></i> Subscribe
                            </a>
                        @elseif($headerArchetype === 'business')
                            <a href="{{ url('/#consultationSection') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                <i class="fas fa-calendar-check me-1"></i> Get a Quote
                            </a>
                        @elseif($headerArchetype === 'custom')
                            <a href="{{ url('/#mortgageCalculatorSection') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                <i class="fas fa-calculator me-1"></i> Mortgage Calc
                            </a>
                        @endif
                    </div>
                @endif
                @if(is_feature_enabled('UserAuth', true) || auth()->check())
                <div class="nav-account-dropdown d-none d-lg-block">
                    <button class="nav-icon-btn account-btn" id="accountBtn">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>{{ auth()->check() ? auth()->user()->name : 'Account' }}</span>
                        <svg class="dropdown-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="account-dropdown-menu" id="accountDropdown">
                        @auth
                            <div class="dropdown-header">
                                <p class="dropdown-greeting">Welcome back, {{ auth()->user()->name }}!</p>
                            </div>
                            <div class="dropdown-links">
                                <a href="{{ route('account.index') }}" class="dropdown-link">My Profile</a>
                                @if($showEcommerceHeader)
                                    <a href="{{ route('account.index', ['tab' => 'orders']) }}" class="dropdown-link">My Orders</a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf<button
                                        type="submit"
                                        class="dropdown-link border-0 bg-transparent w-100 text-start">Logout</button>
                                </form>
                            </div>
                        @else
                            <div class="p-3">
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Sign In</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Create Account</a>
                            </div>
                        @endauth
                    </div>
                </div>
                @endif
            </div>
        </nav>
    </div>
</header>

@if($showEcommerceHeader)
<!-- Category Navigation (Desktop Only on Mobile via CSS) -->
<div class="category-nav">
    <div class="container">
        <div class="category-menu">
            <div class="category-menu-dropdown-wrapper">
                <button class="category-menu-btn d-none d-lg-flex" id="allCategoriesBtn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    All Categories
                </button>
                <div class="category-dropdown-content" id="allCategoriesDropdown">
                    <div class="mobile-sidebar-header"
                        style="position: sticky; top: 0; z-index: 10; background: var(--bg-primary);">
                        <div class="logo">
                            @if(get_logo())
                                <img src="{{ get_logo() }}" alt="{{ get_site_name() }}" style="max-height: 40px;">
                            @else
                                <h3 class="m-0 text-primary fw-bold">{{ get_site_name() }}</h3>
                            @endif
                        </div>
                        <button class="close-sidebar-btn" onclick="document.getElementById('allCategoriesBtn').click()">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                    <div
                        style="padding: 15px 20px; font-weight: bold; color: #94a3b8; font-size: 0.85rem; text-transform: uppercase;">
                        All Categories</div>
                    <div class="dropdown-category-grid">
                        @if(isset($menuCategories) && count($menuCategories) > 0)
                            @foreach($menuCategories as $cat)
                                <a href="{{ route('category.show', $cat->id) }}" class="dropdown-category-item">
                                    <span class="category-icon">📁</span>
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        @else
                            <p class="p-3 text-muted">No categories available</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="category-links">
                @if(isset($menuCategories) && count($menuCategories) > 0)
                    @foreach((is_array($menuCategories) ? array_slice($menuCategories, 0, 9) : $menuCategories->take(9)) as $cat)
                        <a href="{{ route('category.show', $cat->id) }}" class="category-link">{{ $cat->name }}</a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Beautiful Search Overlay (Mobile Only Trigger) -->
<div class="search-overlay" id="searchOverlay">
    <div class="search-overlay-header">
        <button class="close-search-overlay" id="closeSearchOverlay">&times;</button>
    </div>
    <div class="search-overlay-content">
        <form action="{{ route('products.index') }}" method="GET" class="search-overlay-form">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" name="q" placeholder="What are you looking for?" class="search-overlay-input"
                id="overlaySearchInput" autocomplete="off" />
        </form>
        <div class="popular-searches">
            <p class="fw-bold text-muted small text-uppercase mb-3">Popular Categories</p>
            <div class="popular-tags">
                @if(isset($menuCategories))
                    @foreach((is_array($menuCategories) ? array_slice($menuCategories, 0, 8) : $menuCategories->take(8)) as $cat)
                        <a href="{{ route('category.show', $cat->id) }}" class="popular-tag">{{ $cat->name }}</a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Mobile Sidebar (Drawer) -->
<div class="mobile-sidebar-overlay" id="mobileSidebarOverlay"></div>
<div class="mobile-sidebar" id="mobileSidebar">
    <div class="mobile-sidebar-header">
        <div class="logo">
            @if(get_logo())
                <img src="{{ get_logo() }}" alt="{{ get_site_name() }}" style="max-height: 40px;">
            @else
                <h3 class="m-0 text-primary fw-bold">{{ get_site_name() }}</h3>
            @endif
        </div>
        <button class="close-sidebar-btn" id="closeSidebarBtn">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="mobile-sidebar-content">
        <!-- Account Section -->
        <div class="mobile-account-section">
            @auth
                <a href="{{ route('account.index') }}" class="mobile-user-info text-decoration-none">
                    <div class="avatar-circle">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <div>
                        <p class="mb-0 fw-bold text-dark">{{ auth()->user()->name }}</p>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                </a>
            @else
                @if(is_feature_enabled('UserAuth', true))
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">Create Account</a>
                </div>
                @endif
            @endauth

            @if($showEcommerceHeader)
            <div class="mobile-menu-title mt-4">Shop by Category</div>
            <nav class="mobile-nav-links">
                @if(isset($menuCategories) && count($menuCategories) > 0)
                    @foreach($menuCategories as $cat)
                        <a href="{{ route('category.show', $cat->id) }}" class="mobile-link">
                            <span class="icon">📁</span> {{ $cat->name }}
                        </a>
                    @endforeach
                @else
                    <a href="#" class="mobile-link"><span class="icon">📁</span> Electronics</a>
                    <a href="#" class="mobile-link"><span class="icon">📁</span> Fashion</a>
                    <a href="#" class="mobile-link"><span class="icon">📁</span> Home &amp; Garden</a>
                @endif
                <a href="{{ route('products.index') }}" class="mobile-link text-primary fw-bold">View All Categories
                    →</a>
            </nav>
            @endif
        </div>

        <hr class="my-3 opacity-25">

        <div class="mobile-menu-title">Main Menu</div>
        <nav class="mobile-nav-links">
            <a href="{{ route('home') }}" class="mobile-link">
                <span class="icon">🏠</span> Home
            </a>
            @if($showEcommerceHeader)
                <a href="{{ route('products.index') }}" class="mobile-link">
                    <span class="icon">🛍️</span> All Products
                </a>
                @if(is_feature_enabled('FlashSales'))
                    <a href="{{ route('products.index', ['deals' => 1]) }}" class="mobile-link">
                        <span class="icon">🔥</span> Today's Deals
                    </a>
                @endif
                @if(is_feature_enabled('ProductCompare'))
                    <a href="{{ route('compare.index') }}" class="mobile-link">
                        <span class="icon">⚖️</span> Compare Products
                    </a>
                @endif

                @if(is_feature_enabled('MultiVendor'))
                    <a href="{{ route('seller.register') }}" class="mobile-link">
                        <span class="icon">🏪</span> Sell on {{ get_site_name() }}
                    </a>
                    @if(auth('seller')->check())
                        <a href="{{ route('seller.dashboard') }}" class="mobile-link">
                            <span class="icon">📊</span> Seller Dashboard
                        </a>
                    @else
                        <a href="{{ route('seller.login') }}" class="mobile-link">
                            <span class="icon">🔑</span> Seller Login
                        </a>
                    @endif
                @endif

                @if(is_feature_enabled('Affiliate'))
                    <a href="{{ auth('affiliate')->check() ? route('affiliate.dashboard') : route('affiliate.login') }}"
                        class="mobile-link">
                        <span class="icon">💰</span>
                        {{ auth('affiliate')->check() ? 'Affiliate Dashboard' : 'Affiliate Program' }}
                    </a>
                @endif
            @else
                @if($headerArchetype === 'blog')
                    <a href="{{ url('/#featuredStory') }}" class="mobile-link"><span class="icon">⭐</span> Editor's Pick</a>
                    <a href="{{ url('/#articlesFeed') }}" class="mobile-link"><span class="icon">📰</span> All Articles</a>
                    <a href="{{ url('/#newsletterSection') }}" class="mobile-link"><span class="icon">✉️</span> Newsletter</a>
                @elseif($headerArchetype === 'business')
                    <a href="{{ url('/#servicesSection') }}" class="mobile-link"><span class="icon">💼</span> Services</a>
                    <a href="{{ url('/#caseStudiesSection') }}" class="mobile-link"><span class="icon">📁</span> Case Studies</a>
                    <a href="{{ url('/#consultationSection') }}" class="mobile-link"><span class="icon">📅</span> Consultation</a>
                @elseif($headerArchetype === 'custom')
                    <a href="{{ url('/#listingsSection') }}" class="mobile-link"><span class="icon">🏡</span> Featured Listings</a>
                    <a href="{{ url('/#mortgageCalculatorSection') }}" class="mobile-link"><span class="icon">🧮</span> Mortgage Calculator</a>
                @endif
                <a href="{{ route('page.show', 'about') }}" class="mobile-link"><span class="icon">ℹ️</span> About Us</a>
                <a href="{{ route('contact') }}" class="mobile-link"><span class="icon">📞</span> Contact</a>
            @endif
        </nav>

        <hr class="my-3 opacity-25">

        <div class="mobile-menu-title">Settings &amp; Support</div>
        <nav class="mobile-nav-links">
            @if($showEcommerceHeader)
                @if(is_feature_enabled('SupportTickets'))
                    <a href="{{ route('help-center') }}" class="mobile-link">Help Center</a>
                @endif
                @if(is_feature_enabled('OrderTracking'))
                    <a href="{{ route('track-order') }}" class="mobile-link">Track Order</a>
                @endif
            @else
                <a href="{{ route('page.show', 'privacy-policy') }}" class="mobile-link">Privacy Policy</a>
                <a href="{{ route('page.show', 'terms-of-service') }}" class="mobile-link">Terms of Service</a>
            @endif
            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-block mt-2">
                    @csrf
                    <button type="submit" class="mobile-link text-danger w-100 text-start border-0 bg-transparent">
                        <span class="icon">🚪</span> Logout
                    </button>
                </form>
            @endauth
        </nav>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Search Overlay Logic
            const mobileSearchTrigger = document.getElementById('mobileSearchTrigger');
            const searchOverlay = document.getElementById('searchOverlay');
            const closeSearchOverlay = document.getElementById('closeSearchOverlay');
            const overlaySearchInput = document.getElementById('overlaySearchInput');

            if (mobileSearchTrigger && searchOverlay) {
                mobileSearchTrigger.addEventListener('click', () => {
                    searchOverlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    setTimeout(() => overlaySearchInput.focus(), 300);
                });

                closeSearchOverlay.addEventListener('click', () => {
                    searchOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }

            // Account Dropdown Logic (Desktop)
            const accountBtn = document.getElementById('accountBtn');
            const accountDropdown = document.getElementById('accountDropdown');

            if (accountBtn && accountDropdown) {
                accountBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    accountDropdown.classList.toggle('active');
                });
                document.addEventListener('click', function (e) {
                    if (!accountBtn.contains(e.target) && !accountDropdown.contains(e.target)) {
                        accountDropdown.classList.remove('active');
                    }
                });
            }

            // Mobile Sidebar Logic
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
            const closeSidebarBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                if (mobileSidebar) mobileSidebar.classList.add('active');
                if (mobileSidebarOverlay) mobileSidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (mobileSidebar) mobileSidebar.classList.remove('active');
                if (mobileSidebarOverlay) mobileSidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (mobileMenuToggle) mobileMenuToggle.addEventListener('click', openSidebar);
            if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
            if (mobileSidebarOverlay) mobileSidebarOverlay.addEventListener('click', closeSidebar);
        });
    </script>
@endpush