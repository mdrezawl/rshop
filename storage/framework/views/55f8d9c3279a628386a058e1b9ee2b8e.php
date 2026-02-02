<?php
    $settings = \App\Models\Setting::getInstance();
?>

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <!-- About Column -->
            <div class="footer-column">
                <h3 class="footer-title"><?php echo e($settings->footer_about_title ?? 'About ' . get_site_name()); ?></h3>
                <p class="footer-description">
                    <?php echo e($settings->footer_about_description ?? 'Your trusted multi-vendor marketplace for quality products at the best prices. Shop with confidence from thousands of verified sellers.'); ?>

                </p>
                <div class="social-links">
                    <?php if($settings->facebook_url): ?><a href="<?php echo e($settings->facebook_url); ?>"
                    class="social-link">Facebook</a><?php endif; ?>
                    <?php if($settings->twitter_url): ?><a href="<?php echo e($settings->twitter_url); ?>"
                    class="social-link">Twitter</a><?php endif; ?>
                    <?php if($settings->instagram_url): ?><a href="<?php echo e($settings->instagram_url); ?>"
                    class="social-link">Instagram</a><?php endif; ?>
                    <?php if($settings->linkedin_url): ?><a href="<?php echo e($settings->linkedin_url); ?>"
                    class="social-link">LinkedIn</a><?php endif; ?>
                </div>
            </div>

            <!-- Column 1 (Customer Service) -->
            <div class="footer-column">
                <h4 class="footer-heading"><?php echo e($settings->footer_col1_title ?? 'Customer Service'); ?></h4>
                <ul class="footer-links">
                    <?php if(!empty($settings->footer_col1_links)): ?>
                        <?php $__currentLoopData = $settings->footer_col1_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($link['url']); ?>"><?php echo e($link['label']); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <!-- Defaults if empty -->
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns & Refunds</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Contact Us</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Column 2 (Quick Links) -->
            <div class="footer-column">
                <h4 class="footer-heading"><?php echo e($settings->footer_col2_title ?? 'Quick Links'); ?></h4>
                <ul class="footer-links">
                    <?php if(!empty($settings->footer_col2_links)): ?>
                        <?php $__currentLoopData = $settings->footer_col2_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($link['url']); ?>"><?php echo e($link['label']); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <!-- Defaults if empty -->
                        <li><a href="<?php echo e(route('about')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('seller.register')); ?>">🏪 Sell on Rubbyn</a></li>
                        <li>
                            <?php if(auth('seller')->check()): ?>
                                <a href="<?php echo e(route('seller.dashboard')); ?>">Seller Dashboard</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('seller.login')); ?>">Seller Login</a>
                            <?php endif; ?>
                        </li>
                        <li>
                            <a
                                href="<?php echo e(auth('affiliate')->check() ? route('affiliate.dashboard') : route('affiliate.register')); ?>">
                                💰 Affiliate Program
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Newsletter Column -->
            <div class="footer-column">
                <h4 class="footer-heading"><?php echo e($settings->footer_newsletter_title ?? 'Newsletter'); ?></h4>
                <p class="newsletter-text">
                    <?php echo e($settings->footer_newsletter_text ?? 'Subscribe to get special offers and updates'); ?>

                </p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email" class="newsletter-input" id="newsletterEmail" />
                    <button class="newsletter-btn" id="newsletterBtn">
                        Subscribe
                    </button>
                </div>
                <div class="payment-methods">
                    <span class="payment-label">We Accept:</span>
                    <div class="payment-icons">
                        <?php if($settings->footer_payment_image): ?>
                            <img src="<?php echo e(asset('storage/' . $settings->footer_payment_image)); ?>" alt="Payment Methods"
                                style="max-height: 30px; border-radius: 4px;">
                        <?php else: ?>
                            <span class="payment-icon" title="Credit Card">💳</span>
                            <span class="payment-icon" title="Bank Transfer">🏦</span>
                            <span class="payment-icon" title="Mobile Payment">📱</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                <?php if($settings->footer_copyright_text): ?>
                    <?php echo $settings->footer_copyright_text; ?>

                <?php else: ?>
                    &copy; <?php echo e(date('Y')); ?> <?php echo e(get_site_name()); ?> Marketplace. All rights reserved.
                <?php endif; ?>

            </p>
            <div class="footer-legal">
                <a href="<?php echo e(route('privacy-policy')); ?>">Privacy Policy</a>
                <a href="<?php echo e(route('terms-of-service')); ?>">Terms of Service</a>
                <a href="<?php echo e(route('cookie-policy')); ?>">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav" id="mobileBottomNav">
    <a href="<?php echo e(route('home')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        <span>Home</span>
    </a>
    <a href="<?php echo e(route('cart.index')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('cart.index') ? 'active' : ''); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        <span>Cart</span>
        <?php if(isset($sharedCartCount) && $sharedCartCount > 0): ?>
            <span class="mobile-nav-badge"><?php echo e($sharedCartCount); ?></span>
        <?php endif; ?>
    </a>
    <a href="<?php echo e(route('wishlist.index')); ?>"
        class="mobile-nav-item <?php echo e(request()->routeIs('wishlist.index') ? 'active' : ''); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path
                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
            </path>
        </svg>
        <span>Wishlist</span>
        <!-- Optional: Add Wishlist count if available -->
    </a>
    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('account.index')); ?>"
            class="mobile-nav-item <?php echo e(request()->routeIs('account.index') ? 'active' : ''); ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Account</span>
        </a>
    <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Login</span>
        </a>
    <?php endif; ?>
</nav>

<?php $__env->startPush('scripts'); ?>
    <script>
        // Newsletter Subscription
        const newsletterBtn = document.getElementById("newsletterBtn");
        const newsletterInput = document.getElementById("newsletterEmail");

        if (newsletterBtn && newsletterInput) {
            newsletterBtn.addEventListener("click", function (e) {
                e.preventDefault();
                const email = newsletterInput.value.trim();

                if (email && validateEmail(email)) {
                    // Store original button text
                    const originalText = this.innerText; // innerText is safer than textContent for buttons

                    // Show success message
                    this.innerText = "✓ Subscribed!";
                    this.style.background = "linear-gradient(135deg, #10b981 0%, #059669 100%)";

                    // Clear input
                    newsletterInput.value = "";

                    // Reset button after 3 seconds
                    setTimeout(() => {
                        this.innerText = originalText;
                        this.style.background = "";
                    }, 3000);

                    // TODO: Send to backend
                    console.log("Newsletter subscription:", email);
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
<?php $__env->stopPush(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/components/footer.blade.php ENDPATH**/ ?>