@php
    $settings = \App\Models\Setting::getInstance();
    $footerTheme = $activeTheme ?? ($masterActiveTheme ?? ($globalActiveTheme ?? null));
    if (!$footerTheme) {
        try {
            $footerTheme = \App\Models\Theme::getActive();
        } catch (\Throwable $e) {
            $footerTheme = null;
        }
    }
    $footerArchetype = $footerTheme->archetype ?? 'ecommerce';
    $showEcommerceFooter = ($footerArchetype === 'ecommerce') && is_feature_enabled('Ecommerce', true);
@endphp

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <!-- About Column -->
            <div class="footer-column">
                <h3 class="footer-title">{{ $settings->footer_about_title ?? 'About ' . get_site_name() }}</h3>
                <p class="footer-description">
                    @if($showEcommerceFooter)
                        {{ $settings->footer_about_description ?? 'Your trusted multi-vendor marketplace for quality products at the best prices. Shop with confidence from thousands of verified sellers.' }}
                    @elseif($footerArchetype === 'blog')
                        {{ $footerTheme->description ?? 'Editorial publication dedicated to deep dives in software engineering, architecture, security, and modern digital innovation.' }}
                    @elseif($footerArchetype === 'business')
                        {{ $footerTheme->description ?? 'Strategic digital consulting, cloud infrastructure engineering, and AI automation for modern enterprises.' }}
                    @else
                        {{ $footerTheme->description ?? 'Curated properties, architectural listings, and digital portal experiences built with precision.' }}
                    @endif
                </p>
                <div class="social-links">
                    @if($settings->facebook_url)<a href="{{ $settings->facebook_url }}"
                    class="social-link">Facebook</a>@endif
                    @if($settings->twitter_url)<a href="{{ $settings->twitter_url }}"
                    class="social-link">Twitter</a>@endif
                    @if($settings->instagram_url)<a href="{{ $settings->instagram_url }}"
                    class="social-link">Instagram</a>@endif
                    @if($settings->linkedin_url)<a href="{{ $settings->linkedin_url }}"
                    class="social-link">LinkedIn</a>@endif
                </div>
            </div>

            <!-- Column 1 -->
            <div class="footer-column">
                @if($showEcommerceFooter)
                    <h4 class="footer-heading">{{ $settings->footer_col1_title ?? 'Customer Service' }}</h4>
                    <ul class="footer-links">
                        @if(!empty($settings->footer_col1_links))
                            @foreach($settings->footer_col1_links as $link)
                                <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                            @endforeach
                        @else
                            <!-- Defaults if empty -->
                            <li><a href="{{ route('help-center') }}">Customer Service</a></li>
                            <li><a href="{{ route('track-order') }}">Track Order</a></li>
                            <li><a href="{{ route('help-center.category', 'returns') }}">Returns &amp; Refunds</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        @endif
                    </ul>
                @else
                    <h4 class="footer-heading">Explore</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        @if($footerArchetype === 'blog')
                            <li><a href="{{ url('/#featuredStory') }}">Editor's Choice</a></li>
                            <li><a href="{{ url('/#articlesFeed') }}">Latest Articles</a></li>
                            <li><a href="{{ url('/#topicsBar') }}">Editorial Topics</a></li>
                        @elseif($footerArchetype === 'business')
                            <li><a href="{{ url('/#servicesSection') }}">Our Services</a></li>
                            <li><a href="{{ url('/#caseStudiesSection') }}">Case Studies</a></li>
                            <li><a href="{{ url('/#consultationSection') }}">Book Consultation</a></li>
                        @else
                            <li><a href="{{ url('/#listingsSection') }}">Featured Listings</a></li>
                            <li><a href="{{ url('/#mortgageCalculatorSection') }}">Mortgage Estimator</a></li>
                        @endif
                    </ul>
                @endif
            </div>

            <!-- Column 2 -->
            <div class="footer-column">
                @if($showEcommerceFooter)
                    <h4 class="footer-heading">{{ $settings->footer_col2_title ?? 'Quick Links' }}</h4>
                    <ul class="footer-links">
                        @if(!empty($settings->footer_col2_links))
                            @foreach($settings->footer_col2_links as $link)
                                <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                            @endforeach
                        @else
                            <!-- Defaults if empty -->
                            <li><a href="{{ route('page.show', 'about') }}">About Us</a></li>
                            @if(is_feature_enabled('MultiVendor'))
                                <li><a href="{{ route('seller.login') }}">🏪 Sell on {{ get_site_name() }}</a></li>
                                <li>
                                    @if(auth('seller')->check())
                                        <a href="{{ route('seller.dashboard') }}">Seller Dashboard</a>
                                    @else
                                        <a href="{{ route('seller.login') }}">Seller Login</a>
                                    @endif
                                </li>
                            @endif
                            @if(is_feature_enabled('Affiliate'))
                                <li>
                                    <a
                                        href="{{ auth('affiliate')->check() ? route('affiliate.dashboard') : route('affiliate.register') }}">
                                        💰 Affiliate Program
                                    </a>
                                </li>
                            @endif
                            <li><a href="{{ route('page.show', 'advertise') }}">📢 Advertise with Us</a></li>
                        @endif
                    </ul>
                @else
                    <h4 class="footer-heading">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('page.show', 'about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('page.show', 'terms-of-service') }}">Terms of Service</a></li>
                    </ul>
                @endif
            </div>

            <!-- Newsletter Column -->
            <div class="footer-column">
                <h4 class="footer-heading">{{ $settings->footer_newsletter_title ?? 'Newsletter' }}</h4>
                <p class="newsletter-text">
                    {{ $showEcommerceFooter ? ($settings->footer_newsletter_text ?? 'Subscribe to get special offers and updates') : 'Subscribe to receive curated insights, updates, and announcements.' }}
                </p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email" class="newsletter-input" id="newsletterEmail" />
                    <button class="newsletter-btn" id="newsletterBtn">
                        Subscribe
                    </button>
                </div>
                @if($showEcommerceFooter)
                <div class="payment-methods">
                    <span class="payment-label">We Accept:</span>
                    <div class="payment-icons">
                        @if($settings->footer_payment_image)
                            <img src="{{ asset('storage/' . $settings->footer_payment_image) }}" alt="Payment Methods"
                                style="max-height: 30px; border-radius: 4px;">
                        @else
                            <span class="payment-icon" title="Credit Card">💳</span>
                            <span class="payment-icon" title="Bank Transfer">🏦</span>
                            <span class="payment-icon" title="Mobile Payment">📱</span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                @if($showEcommerceFooter && $settings->footer_copyright_text)
                    {!! $settings->footer_copyright_text !!}
                @else
                    &copy; {{ date('Y') }} {{ get_site_name() }}{{ $showEcommerceFooter ? ' Marketplace' : '' }}. All rights reserved.
                @endif

            </p>
            <div class="footer-legal">
                @if($showEcommerceFooter)
                    <a href="{{ route('help-center') }}">Help Center</a>
                @endif
                <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>
                <a href="{{ route('page.show', 'terms-of-service') }}">Terms of Service</a>
                <a href="{{ route('page.show', 'cookie-policy') }}">Cookie Policy</a>
                @if($showEcommerceFooter)
                    <a href="{{ route('page.show', 'advertise') }}">Advertise</a>
                @endif
            </div>
        </div>
    </div>
</footer>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav" id="mobileBottomNav">
    <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        <span>Home</span>
    </a>
    @if($showEcommerceFooter)
        @if(is_feature_enabled('ProductCompare'))
            <a href="{{ route('compare.index') }}"
                class="mobile-nav-item {{ request()->routeIs('compare.index') ? 'active' : '' }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
        <a href="{{ route('wishlist.index') }}"
            class="mobile-nav-item {{ request()->routeIs('wishlist.index') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path
                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                </path>
            </svg>
            <span>Wishlist</span>
        </a>
        @endif
    @else
        <a href="{{ route('page.show', 'about') }}" class="mobile-nav-item">
            <i class="fas fa-info-circle" style="font-size: 1.1rem;"></i>
            <span>About</span>
        </a>
        <a href="{{ route('contact') }}" class="mobile-nav-item">
            <i class="fas fa-envelope" style="font-size: 1.1rem;"></i>
            <span>Contact</span>
        </a>
    @endif
    @auth
        <a href="{{ route('account.index') }}"
            class="mobile-nav-item {{ request()->routeIs('account.index') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Account</span>
        </a>
    @else
        @if(is_feature_enabled('UserAuth', true))
        <a href="{{ route('login') }}" class="mobile-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Login</span>
        </a>
        @endif
    @endauth
</nav>

@push('scripts')
    <script>
        // Newsletter Subscription
        const newsletterBtn = document.getElementById("newsletterBtn");
        const newsletterInput = document.getElementById("newsletterEmail");

        if (newsletterBtn && newsletterInput) {
            newsletterBtn.addEventListener("click", function (e) {
                e.preventDefault();
                const email = newsletterInput.value.trim();

                if (email && validateEmail(email)) {
                    const originalText = this.innerText;
                    fetch('{{ route("cms.newsletter.subscribe") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ email: email, archetype: '{{ $footerArchetype }}' })
                    }).then(r => r.json()).then(d => {
                        this.innerText = "✓ Subscribed!";
                        this.style.background = "linear-gradient(135deg, #10b981 0%, #059669 100%)";
                        newsletterInput.value = "";
                        setTimeout(() => {
                            this.innerText = originalText;
                            this.style.background = "";
                        }, 3000);
                    }).catch(() => {});
                } else {
                    alert("Please enter a valid email address");
                    newsletterInput.focus();
                }
            });

            newsletterInput.addEventListener("keypress", function (e) {
                if (e.key === "Enter") {
                    newsletterBtn.click();
                }
            });
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Mobile Bottom Nav Interaction
        const mobileNavItems = document.querySelectorAll(".mobile-nav-item");
        if (mobileNavItems.length > 0) {
            mobileNavItems.forEach((item) => {
                item.addEventListener("click", function (e) {
                    // Remove active class from all
                    // mobileNavItems.forEach((navItem) => navItem.classList.remove("active"));
                    // Add active class to clicked (Handled by Blade logic usually, but useful for instant feedback)
                    // this.classList.add("active");

                    // Allow default link behavior to navigate
                });
            });
        }
    </script>
@endpush