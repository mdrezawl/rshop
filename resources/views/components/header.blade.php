<!-- Top Header Bar -->
@push('styles')
    <style>
        .search-bar-enhanced {
            position: relative;
        }

        .search-input-wrapper {
            position: relative;
        }



        .dropdown-arrow {
            transition: transform var(--transition-fast);
        }

        .account-btn.active .dropdown-arrow {
            transform: rotate(180deg);
        }

        .account-btn span {
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Compact Mobile Header */
        @media (max-width: 991px) {
            .main-header {
                padding: 8px 0 0 0 !important;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06) !important;
            }

            .logo img {
                max-height: 36px !important;
            }

            .search-bar-enhanced {
                border-radius: 12px !important;
                background: #f1f5f9 !important;
                border: 1px solid #e2e8f0 !important;
                box-shadow: none !important;
            }

            .search-bar-enhanced .search-input {
                padding: 8px 0 !important;
                font-size: 0.875rem !important;
            }

            .search-input-wrapper {
                padding: 0 12px !important;
                gap: 8px !important;
            }

            .nav-icon-btn {
                padding: 4px 8px !important;
            }

            .nav-icon-btn svg {
                width: 20px !important;
                height: 20px !important;
            }

            .mobile-menu-toggle {
                margin-right: 12px !important;
            }

            .mobile-menu-toggle svg {
                width: 21px !important;
                height: 21px !important;
            }

            .container {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            /* Professional Category Pills on Mobile */
            .category-nav {
                padding: 4px 0 12px 0 !important;
                background: #fff !important;
                border-bottom: 1px solid #f1f5f9 !important;
            }

            .category-links {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                gap: 8px !important;
                padding: 4px 0 !important;
                margin: 0 -4px !important;
                -webkit-overflow-scrolling: touch;
            }

            .category-links::-webkit-scrollbar {
                display: none;
            }

            .category-link {
                white-space: nowrap !important;
                padding: 6px 14px !important;
                background: #fff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 99px !important;
                font-size: 0.8125rem !important;
                font-weight: 500 !important;
                color: #475569 !important;
                transition: all 0.2s ease !important;
            }

            .category-link:active {
                background: #f1f5f9 !important;
            }

            .category-link::after {
                display: none !important;
            }
        }
    </style>
@endpush

<div class="top-header d-none d-md-block">
    <div class="container">
        @php
            $settings = \App\Models\Setting::getInstance();
            $content = $settings->home_page_content ?? [];
        @endphp
        <div class="top-header-content">
            <div class="top-left">
                <div class="top-left">
                    <span>{{ $content['top_left_text_1'] ?? '🛍️ Shop your favorite products' }}</span>
                </div>
            </div>
            <div class="top-right">
                <a href="{{ $content['top_link_1_url'] ?? route('seller.register') }}"
                    class="top-link">{{ $content['top_link_1_text'] ?? '🏪 Sell on ' . get_site_name() }}</a>
                <span class="divider">|</span>
                @if(auth('seller')->check())
                    <a href="{{ route('seller.dashboard') }}" class="top-link">Seller Dashboard</a>
                @else
                    <a href="{{ route('seller.login') }}" class="top-link">Seller Login</a>
                @endif
                <span class="divider">|</span>
                <a href="{{ route('affiliate.login') }}" class="top-link">💰 Affiliate Program</a>
                <span class="divider">|</span>
                <a href="{{ $content['top_link_2_url'] ?? '#' }}"
                    class="top-link">{{ $content['top_link_2_text'] ?? 'Help & Support' }}</a>
                <span class="divider">|</span>
                <a href="{{ $content['top_link_3_url'] ?? route('account.index', ['tab' => 'orders']) }}"
                    class="top-link">{{ $content['top_link_3_text'] ?? 'Track Order' }}</a>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<header class="main-header">
    <div class="container">
        <nav class="navbar">
            <div class="nav-left">
                <!-- Mobile Menu Toggle -->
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
                            <span class="logo-tagline">Marketplace</span>
                        @endif
                    </a>
                </div>
            </div>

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
                    <button type="submit" class="search-btn" id="searchBtn">
                        <span>Search</span>
                    </button>
                </form>
            </div>

            <div class="nav-right">
                <!-- Quick Actions -->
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

                <a href="{{ route('compare.index') }}" class="nav-icon-btn d-none d-lg-flex" title="Compare Products">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="16 3 21 3 21 8 16 8"></polyline>
                        <line x1="4" y1="20" x2="21" y2="3"></line>
                        <polyline points="21 16 21 21 16 21"></polyline>
                        <line x1="15" y1="15" x2="21" y2="21"></line>
                        <line x1="4" y1="4" x2="9" y2="9"></line>
                    </svg>
                    <span>Compare</span>
                    @if(session('compare_count', 0) > 0)
                        <span class="badge">{{ session('compare_count') }}</span>
                    @endif
                </a>
                <a href="{{ route('wishlist.index') }}" class="nav-icon-btn d-none d-lg-flex">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                        </path>
                    </svg>
                    <span>Wishlist</span>
                    @php
                        $wishlistCount = 0;
                        if (auth()->check() && auth()->user()->wishlist) {
                            $wishlistCount = auth()->user()->wishlist->items->count();
                        }
                    @endphp
                    <span class="badge" id="wishlist-count-badge"
                        style="{{ $wishlistCount > 0 ? '' : 'display: none;' }}">{{ $wishlistCount }}</span>
                </a>
                <a href="{{ route('cart.index') }}" class="nav-icon-btn cart-btn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="d-none d-lg-block">Cart</span>
                    <span class="badge" id="cart-count-badge">{{ $sharedCartCount ?? 0 }}</span>
                </a>

                <!-- User Account with Dropdown -->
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
                                <a href="{{ route('account.index', ['tab' => 'orders']) }}" class="dropdown-link">My
                                    Orders</a>
                                @if(auth('affiliate')->check())
                                    <a href="{{ route('affiliate.dashboard') }}" class="dropdown-link">💰 Affiliate
                                        Dashboard</a>
                                @else
                                    <a href="{{ route('affiliate.register') }}" class="dropdown-link">💰 Join Affiliate
                                        Program</a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-link border-0 bg-transparent w-100 text-start"
                                        style="padding: 10px 15px;">Logout</button>
                                </form>
                            </div>
                        @else
                            <div class="dropdown-header">
                                <p class="dropdown-greeting">Welcome back!</p>
                                <p class="dropdown-subtitle">Sign in to access your account</p>
                            </div>
                            <div class="dropdown-actions">
                                <a href="{{ route('login') }}" class="dropdown-btn dropdown-btn-primary">Sign In</a>
                                <a href="{{ route('register') }}" class="dropdown-btn dropdown-btn-secondary">Create
                                    Account</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile Search Bar (Visible only on mobile) -->
        <div class="d-lg-none py-0 mb-1">
            <form action="{{ route('products.index') }}" method="GET" class="search-bar-enhanced w-100">
                <div class="search-input-wrapper w-100">
                    <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" name="q" placeholder="Search..." class="search-input w-100"
                        id="mobileSearchInput" value="{{ request('q') }}" autocomplete="off" />

                </div>
            </form>
        </div>
    </div>
</header>

<!-- Category Navigation (Desktop) -->
<div class="category-nav">
    <div class="container">
        <div class="category-menu">
            <div class="category-menu-btn d-none d-lg-flex" style="cursor: default;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                All Categories
            </div>
            <div class="category-links">
                @if(isset($menuCategories) && count($menuCategories) > 0)
                    @foreach((is_array($menuCategories) ? array_slice($menuCategories, 0, 9) : $menuCategories->take(9)) as $cat)
                        <a href="{{ route('category.show', $cat->id) }}" class="category-link">{{ $cat->name }}</a>
                    @endforeach
                @else
                    <a href="{{ route('products.index', ['deals' => 1]) }}" class="category-link">Today's Deals</a>
                    <a href="#" class="category-link">Electronics</a>
                    <a href="#" class="category-link">Fashion</a>
                    <a href="#" class="category-link">Home & Living</a>
                    <a href="#" class="category-link">Beauty & Health</a>
                    <a href="#" class="category-link">Sports</a>
                    <a href="#" class="category-link">Groceries</a>
                    <a href="#" class="category-link">Toys & Games</a>
                    <a href="#" class="category-link">Gift Cards</a>
                @endif
            </div>
        </div>
    </div>
</div>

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
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">Create Account</a>
                </div>
            @endauth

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
                    <a href="#" class="mobile-link"><span class="icon">📁</span> Home & Garden</a>
                @endif
                <a href="{{ route('products.index') }}" class="mobile-link text-primary fw-bold">View All Categories
                    →</a>
            </nav>
        </div>

        <hr class="my-3 opacity-25">

        <div class="mobile-menu-title">Main Menu</div>
        <nav class="mobile-nav-links">
            <a href="{{ route('home') }}" class="mobile-link">
                <span class="icon">🏠</span> Home
            </a>
            <a href="{{ route('products.index') }}" class="mobile-link">
                <span class="icon">🛍️</span> All Products
            </a>
            <a href="{{ route('products.index', ['deals' => 1]) }}" class="mobile-link">
                <span class="icon">🔥</span> Today's Deals
            </a>
            <a href="{{ route('compare.index') }}" class="mobile-link">
                <span class="icon">⚖️</span> Compare Products
            </a>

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

            <a href="{{ auth('affiliate')->check() ? route('affiliate.dashboard') : route('affiliate.login') }}"
                class="mobile-link">
                <span class="icon">💰</span>
                {{ auth('affiliate')->check() ? 'Affiliate Dashboard' : 'Affiliate Program' }}
            </a>
        </nav>

        <hr class="my-3 opacity-25">

        <div class="mobile-menu-title">Settings & Support</div>
        <nav class="mobile-nav-links">
            <a href="#" class="mobile-link">Help Center</a>
            <a href="{{ route('account.index', ['tab' => 'orders']) }}" class="mobile-link">Track Order</a>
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
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
            const closeSidebarBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                mobileSidebar.classList.add('active');
                mobileSidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';

                // Reset scroll position
                const content = mobileSidebar.querySelector('.mobile-sidebar-content');
                if (content) {
                    content.scrollTop = 0;
                }
            }

            function closeSidebar() {
                mobileSidebar.classList.remove('active');
                mobileSidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', openSidebar);
            }

            if (closeSidebarBtn) {
                closeSidebarBtn.addEventListener('click', closeSidebar);
            }

            if (mobileSidebarOverlay) {
                mobileSidebarOverlay.addEventListener('click', closeSidebar);
            }



            // Account Dropdown Logic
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
        });
    </script>
@endpush