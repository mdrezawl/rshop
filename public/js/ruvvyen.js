// Hero Slider Functionality
document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll(".hero-slide");
  const heroDotsContainer = document.getElementById("heroDots");
  const heroNext = document.getElementById("heroNext");
  const heroPrev = document.getElementById("heroPrev");

  if (slides.length > 0 && heroDotsContainer) {
    let currentSlide = 0;

    // Create dots for hero slider
    slides.forEach((_, index) => {
      const dot = document.createElement("div");
      dot.classList.add("hero-dot");
      if (index === 0) dot.classList.add("active");
      dot.addEventListener("click", () => goToSlide(index));
      heroDotsContainer.appendChild(dot);
    });

    const dots = document.querySelectorAll(".hero-dot");

    function goToSlide(n) {
      if (slides[currentSlide]) slides[currentSlide].classList.remove("active");
      if (dots[currentSlide]) dots[currentSlide].classList.remove("active");
      currentSlide = (n + slides.length) % slides.length;
      if (slides[currentSlide]) slides[currentSlide].classList.add("active");
      if (dots[currentSlide]) dots[currentSlide].classList.add("active");
    }

    function nextSlide() {
      goToSlide(currentSlide + 1);
    }

    function prevSlide() {
      goToSlide(currentSlide - 1);
    }

    // Auto-play hero slider
    let autoplayInterval = setInterval(nextSlide, 5000);

    // Reset autoplay on manual navigation
    function resetAutoplay() {
      clearInterval(autoplayInterval);
      autoplayInterval = setInterval(nextSlide, 5000);
    }

    if (heroNext) {
      heroNext.addEventListener("click", () => {
        nextSlide();
        resetAutoplay();
      });
    }

    if (heroPrev) {
      heroPrev.addEventListener("click", () => {
        prevSlide();
        resetAutoplay();
      });
    }
  }
});

// Countdown Timer removed - handled in home.blade.php


// Smooth Scroll for Product Sliders
const productSliders = document.querySelectorAll(".products-slider");

productSliders.forEach((slider) => {
  let isDown = false;
  let startX;
  let scrollLeft;

  slider.addEventListener("mousedown", (e) => {
    isDown = true;
    slider.style.cursor = "grabbing";
    startX = e.pageX - slider.offsetLeft;
    scrollLeft = slider.scrollLeft;
  });

  slider.addEventListener("mouseleave", () => {
    isDown = false;
    slider.style.cursor = "grab";
  });

  slider.addEventListener("mouseup", () => {
    isDown = false;
    slider.style.cursor = "grab";
  });

  slider.addEventListener("mousemove", (e) => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - slider.offsetLeft;
    const walk = (x - startX) * 2;
    slider.scrollLeft = scrollLeft - walk;
  });
});

// Add to Cart Functionality
window.addToCart = function (productId, quantity = 1, variantId = null, btnElement = null, buyNow = false, selectedFormat = null) {
  const btn = btnElement || (typeof event !== 'undefined' ? (event.target.closest('.add-to-cart-btn') || event.target) : null);
  const originalHtml = btn ? btn.innerHTML : null;

  if (btn) {
    btn.disabled = true;
    if (btn.tagName === 'BUTTON') {
      btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
    }
  }

  const formData = new FormData();
  formData.append('product_id', productId);
  formData.append('quantity', quantity);
  if (variantId) formData.append('variant_id', variantId);
  if (selectedFormat) formData.append('selected_format', selectedFormat);

  return fetch('/cart/add', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    },
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        if (buyNow) {
          window.location.href = '/checkout';
          return data;
        }

        if (btn) {
          btn.innerHTML = '✓ Added!';
          btn.classList.add('btn-success');
          btn.style.background = "#10b981";

          setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('btn-success');
            btn.style.background = "";
            btn.disabled = false;
          }, 2000);
        }

        // Update Cart Badge
        const cartBadge = document.getElementById('cart-count-badge');
        if (cartBadge) {
          cartBadge.textContent = data.cart_count;
          cartBadge.style.display = data.cart_count > 0 ? 'flex' : 'none';
        }

        // Bounce Animation
        const cartBtn = document.querySelector(".cart-btn");
        if (cartBtn) {
          cartBtn.style.animation = "bounce 0.5s ease";
          setTimeout(() => { cartBtn.style.animation = ""; }, 500);
        }

        if (window.showToast) window.showToast('Product added to cart!', 'success');
        return data;
      } else {
        if (btn) {
          btn.innerHTML = originalHtml;
          btn.disabled = false;
        }
        if (window.showToast) window.showToast(data.message || 'Failed to add to cart', 'error');
        else alert(data.message || 'Failed to add to cart');
      }
    })
    .catch(error => {
      console.error('Cart Error:', error);
      if (btn) {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
      }
    });
};

// Global Listener for Add to Cart Buttons
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.add-to-cart-btn');
  if (!btn) return;

  // If the button has an onclick attribute that ISN'T our addToCart, let it be.
  // But if it's a simple button with data-product-id and no onclick, handle it.
  if (btn.tagName === 'A' || (!btn.onclick && btn.getAttribute('data-product-id'))) {
    e.preventDefault();
    const productId = btn.getAttribute('data-product-id');
    if (productId) {
      window.addToCart(productId, 1, null, btn);
    } else if (btn.tagName === 'A') {
      window.location.href = btn.href;
    }
  }
});

// Global Wishlist Function
window.addToWishlist = function (productId, btnElement) {
  const btn = btnElement || (event ? event.target.closest('.wishlist-btn') : null);

  if (!btn) return;

  // Optimistic UI Update first (optional, but makes it snappy)
  const originalText = btn.innerHTML;
  // btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

  fetch('/wishlist/add/' + productId, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Accept': 'application/json'
    },
    body: JSON.stringify({})
  })
    .then(response => {
      if (response.status === 401) {
        window.location.href = '/login';
        return null;
      }
      return response.json();
    })
    .then(data => {
      if (!data) return;

      if (data.success) {
        // Visual update
        btn.innerHTML = '<i class="bi bi-heart-fill"></i>'; // Filled heart icon
        btn.style.color = '#ef4444'; // Red color
        btn.classList.add('active'); // Add active class if you have styling for it

        // Update Badge
        const badge = document.getElementById('wishlist-count-badge');
        if (badge) {
          if (data.count !== undefined) {
            badge.textContent = data.count;
            badge.style.display = data.count > 0 ? '' : 'none';
          } else {
            // Fallback increment
            let count = parseInt(badge.textContent || '0');
            badge.textContent = count + 1;
            badge.style.display = '';
          }
        }

        if (window.showToast) window.showToast(data.message, 'success');
      } else {
        // Revert if failed
        // btn.innerHTML = originalText;
        if (window.showToast) window.showToast(data.message || 'Error', 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      // btn.innerHTML = originalText;
    });
};

// Category Menu Toggle (for desktop dropdown and mobile)
const allCategoriesBtn = document.getElementById("allCategoriesBtn");
const allCategoriesDropdown = document.getElementById("allCategoriesDropdown");

if (allCategoriesBtn && allCategoriesDropdown) {
  const overlay = document.getElementById('mobileSidebarOverlay');

  allCategoriesBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    const isShowing = allCategoriesDropdown.classList.contains("show");

    if (isShowing) {
      allCategoriesDropdown.classList.remove("show");
      if (overlay) overlay.classList.remove("active");
      document.body.style.overflow = '';
    } else {
      allCategoriesDropdown.classList.add("show");
      if (overlay) overlay.classList.add("active");
      document.body.style.overflow = 'hidden';
    }
  });

  document.addEventListener("click", (e) => {
    if (!allCategoriesBtn.contains(e.target) && !allCategoriesDropdown.contains(e.target)) {
      if (allCategoriesDropdown.classList.contains("show")) {
        allCategoriesDropdown.classList.remove("show");
        if (overlay) overlay.classList.remove("active");
        document.body.style.overflow = '';
      }
    }
  });

  if (overlay) {
    overlay.addEventListener("click", () => {
      allCategoriesDropdown.classList.remove("show");
      overlay.classList.remove("active");
      document.body.style.overflow = '';
    });
  }
}

const categoryMenuBtn = document.getElementById("categoryMenuBtn");
let categoryMenuOpen = false;

if (categoryMenuBtn) {
  categoryMenuBtn.addEventListener("click", () => {
    categoryMenuOpen = !categoryMenuOpen;
    const categoryLinks = document.querySelector(".category-links");

    if (categoryMenuOpen) {
      categoryLinks.style.display = "flex";
      categoryLinks.style.position = "absolute";
      categoryLinks.style.top = "100%";
      categoryLinks.style.left = "0";
      categoryLinks.style.background = "var(--dark-card)";
      categoryLinks.style.padding = "var(--spacing-md)";
      categoryLinks.style.borderRadius = "var(--radius-md)";
      categoryLinks.style.boxShadow = "var(--shadow-lg)";
      categoryLinks.style.zIndex = "1000";
    } else {
      categoryLinks.style.display = "";
      categoryLinks.style.position = "";
      categoryLinks.style.top = "";
      categoryLinks.style.left = "";
      categoryLinks.style.background = "";
      categoryLinks.style.padding = "";
      categoryLinks.style.borderRadius = "";
      categoryLinks.style.boxShadow = "";
    }
  });
}

// Scroll animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: "0px 0px -100px 0px",
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = "1";
      entry.target.style.transform = "translateY(0)";
    }
  });
}, observerOptions);

// Observe all sections for scroll animations
const sections = document.querySelectorAll("section");
sections.forEach((section) => {
  section.style.opacity = "0";
  section.style.transform = "translateY(30px)";
  section.style.transition = "opacity 0.6s ease, transform 0.6s ease";
  observer.observe(section);
});

// Newsletter Form removed - handled in footer.blade.php

// Quick View Modal Functionality
function initQuickView() {
  const quickViewModal = document.getElementById("quickViewModal");
  if (!quickViewModal) return;

  const bModal = bootstrap.Modal.getOrCreateInstance(quickViewModal);

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.overlay-btn');
    if (!btn) return;

    // Check if it's a Quick View button (some overlay-btns might be for chat)
    if (!btn.textContent.includes('Quick View') && !btn.querySelector('.bi-eye') && !btn.hasAttribute('data-product-id')) return;

    e.preventDefault();
    const productId = btn.getAttribute('data-product-id');

    if (!productId) {
      console.warn("No data-product-id found on Quick View button");
      return;
    }

    console.log("Fetching quick view for product:", productId);

    fetch(`/product-quick-view/${productId}`)
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          const p = data.product;

          // Populate modal
          document.getElementById('qv-product-name').textContent = p.name;
          document.getElementById('qv-product-image').src = p.image;
          document.getElementById('qv-product-category').textContent = p.category;
          document.getElementById('qv-product-vendor').textContent = p.shop_name || "Official Store";

          // Clean HTML from description
          const tempDiv = document.createElement("div");
          tempDiv.innerHTML = p.description || "No description available.";
          document.getElementById('qv-product-description').textContent = tempDiv.textContent || tempDiv.innerText || "";

          document.getElementById('qv-view-details-btn').href = p.link;

          // Set product ID on add to cart and buy now buttons
          const qvAddToCartBtn = document.querySelector('.add-to-cart-qv');
          if (qvAddToCartBtn) {
            qvAddToCartBtn.setAttribute('data-product-id', p.id);
          }

          const qvBuyNowBtn = document.querySelector('.buy-now-qv');
          if (qvBuyNowBtn) {
            qvBuyNowBtn.setAttribute('data-product-id', p.id);
          }

          // Price handling
          const priceEl = document.getElementById('qv-product-price');
          const oldPriceEl = document.getElementById('qv-product-old-price');

          if (p.discount_price) {
            priceEl.textContent = `$${p.discount_price}`;
            oldPriceEl.textContent = `$${p.price}`;
            oldPriceEl.style.display = 'inline';
          } else {
            priceEl.textContent = `$${p.price}`;
            oldPriceEl.style.display = 'none';
          }

          bModal.show();
        } else {
          showToast("Error loading product details.", "error");
        }
      })
      .catch(error => {
        console.error("Quick view error:", error);
        showToast("Something went wrong. Please try again.", "error");
      });
  });
}

// Global function for old onclick access (like in products.blade.php)
window.openQuickView = function (id) {
  const quickViewModal = document.getElementById("quickViewModal");
  if (!quickViewModal) return;
  const bModal = bootstrap.Modal.getOrCreateInstance(quickViewModal);

  fetch(`/product-quick-view/${id}`)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const p = data.product;
        document.getElementById('qv-product-name').textContent = p.name;
        document.getElementById('qv-product-image').src = p.image;
        document.getElementById('qv-product-category').textContent = p.category;
        document.getElementById('qv-product-vendor').textContent = p.shop_name || "Official Store";

        const tempDiv = document.createElement("div");
        tempDiv.innerHTML = p.description || "No description available.";
        document.getElementById('qv-product-description').textContent = tempDiv.textContent || tempDiv.innerText || "";

        document.getElementById('qv-view-details-btn').href = p.link;

        const qvAddToCartBtn = document.querySelector('.add-to-cart-qv');
        if (qvAddToCartBtn) qvAddToCartBtn.setAttribute('data-product-id', p.id);

        const qvBuyNowBtn = document.querySelector('.buy-now-qv');
        if (qvBuyNowBtn) qvBuyNowBtn.setAttribute('data-product-id', p.id);

        const priceEl = document.getElementById('qv-product-price');
        const oldPriceEl = document.getElementById('qv-product-old-price');

        if (p.discount_price) {
          priceEl.textContent = `$${p.discount_price}`;
          oldPriceEl.textContent = `$${p.price}`;
          oldPriceEl.style.display = 'inline';
        } else {
          priceEl.textContent = `$${p.price}`;
          oldPriceEl.style.display = 'none';
        }
        bModal.show();
      }
    });
};

document.addEventListener("DOMContentLoaded", initQuickView);

// Handle Quick View Action Buttons (Add to Cart / Buy Now)
document.addEventListener('click', function (e) {
  const qvAddToCartBtn = e.target.closest('.add-to-cart-qv');
  if (qvAddToCartBtn) {
    e.preventDefault();
    const productId = qvAddToCartBtn.getAttribute('data-product-id');
    if (!productId) return;

    window.addToCart(productId, 1, null, qvAddToCartBtn).then(data => {
      if (data && data.success) {
        setTimeout(() => {
          const modalEl = document.getElementById('quickViewModal');
          if (modalEl) {
            const bModal = bootstrap.Modal.getInstance(modalEl);
            if (bModal) bModal.hide();
          }
        }, 1000);
      }
    });
    return;
  }

  const qvBuyNowBtn = e.target.closest('.buy-now-qv');
  if (qvBuyNowBtn) {
    e.preventDefault();
    const productId = qvBuyNowBtn.getAttribute('data-product-id');
    if (!productId) return;

    window.addToCart(productId, 1, null, qvBuyNowBtn, true);
    return;
  }
});

// Vendor Visit Button
const vendorVisitButtons = document.querySelectorAll(".vendor-visit-btn");

vendorVisitButtons.forEach((button) => {
  button.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("Visit vendor store clicked");
    alert("Redirecting to vendor store...");
  });
});

// Banner Promotion Buttons
const bannerButtons = document.querySelectorAll(".banner-btn");

bannerButtons.forEach((button) => {
  button.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("Banner promotion clicked");
    alert("Redirecting to promotion page...");
  });
});

// Add bounce animation keyframes dynamically
const style = document.createElement("style");
style.textContent = `
    .search-bar, .search-bar-enhanced, .search-input-wrapper {
         overflow: visible !important;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Search Results Dropdown */
    .search-input-wrapper {
        position: relative !important;
    }
    
    .search-results-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        z-index: 99999;
        max-height: 400px;
        overflow-y: auto;
        display: none;
        margin-top: 5px;
    }

    .search-result-item {
        padding: 10px 15px;
        border-bottom: 1px solid #f3f4f6;
        transition: background-color 0.2s;
        cursor: pointer;
        display: block;
        text-decoration: none;
    }

    .search-result-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .search-result-image {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
        background-color: #f3f4f6;
        flex-shrink: 0;
    }

    .search-result-info {
        flex: 1;
        min-width: 0; /* Text truncation fix */
    }

    .search-result-name {
        color: #1f2937;
        font-weight: 500;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }
    
    .search-result-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 2px;
    }

    .search-result-price {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary-blue); /* Used var from css */
    }

    .search-result-old-price {
        font-size: 0.75rem;
        text-decoration: line-through;
        color: #9ca3af;
    }
    
    .search-result-type-badge {
         font-size: 0.65rem;
         text-transform: uppercase;
         letter-spacing: 0.05em;
         background-color: #f3f4f6;
         color: #6b7280;
         padding: 1px 5px;
         border-radius: 3px;
    }

    .no-results {
        padding: 12px 16px;
        color: #6b7280;
        font-size: 0.9rem;
        text-align: center;
    }
`;
document.head.appendChild(style);

// Live Search Functionality
const searchInputs = document.querySelectorAll('#searchInput, #mobileSearchInput, #overlaySearchInput');

searchInputs.forEach(input => {
  // Create results container
  const resultsContainer = document.createElement('div');
  resultsContainer.className = 'search-results-dropdown';
  input.parentNode.appendChild(resultsContainer);

  let debounceTimer;

  input.addEventListener('input', function () {
    clearTimeout(debounceTimer);
    const query = this.value.trim();
    const categorySelect = document.getElementById('categorySelect');
    const category = categorySelect ? categorySelect.value : 'all';

    if (query.length < 2) {
      resultsContainer.style.display = 'none';
      return;
    }

    debounceTimer = setTimeout(() => {
      fetch(`/ajax-search?q=${encodeURIComponent(query)}&category=${encodeURIComponent(category)}`)
        .then(res => res.json())
        .then(data => {
          renderResults(data, resultsContainer);
          resultsContainer.style.display = 'block';
        })
        .catch(err => {
          console.error('Search error:', err);
          resultsContainer.style.display = 'none';
        });
    }, 300);
  });

  // Hide when clicking outside
  document.addEventListener('click', function (e) {
    if (!input.contains(e.target) && !resultsContainer.contains(e.target)) {
      resultsContainer.style.display = 'none';
    }
  });

  // Reuse results on focus if input has value
  input.addEventListener('focus', function () {
    if (this.value.trim().length >= 2 && resultsContainer.hasChildNodes()) {
      resultsContainer.style.display = 'block';
    }
  });

  // Handle Enter key on result items (accessibility)
  input.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowDown' && resultsContainer.style.display === 'block') {
      e.preventDefault();
      const firstLink = resultsContainer.querySelector('a');
      if (firstLink) firstLink.focus();
    }
  });
});

function renderResults(data, container) {
  container.innerHTML = '';

  if (data.length === 0) {
    const noResults = document.createElement('div');
    noResults.className = 'no-results';
    noResults.textContent = 'No results found';
    container.appendChild(noResults);
    return;
  }

  data.forEach(item => {
    const a = document.createElement('a');
    a.href = item.url;
    a.className = 'search-result-item';

    // Build rich HTML based on type
    let html = '';

    if (item.type === 'product') {
      // Product display with Image and Price
      let priceHtml = '';
      if (item.discount_price) {
        priceHtml = `<span class="search-result-price">$${item.discount_price}</span> <span class="search-result-old-price">$${item.price}</span>`;
      } else {
        priceHtml = `<span class="search-result-price">$${item.price}</span>`;
      }

      html = `
            <div class="search-result-content">
                <img src="${item.image}" alt="${item.name}" class="search-result-image" onerror="this.src='https://via.placeholder.com/40x40?text=img'">
                <div class="search-result-info">
                    <span class="search-result-name">${item.name}</span>
                    <div class="search-result-meta">
                        ${priceHtml}
                    </div>
                </div>
            </div>
        `;
    } else {
      // Category / Brand display (Simpler)
      let iconHtml = item.type === 'category' ? '📁 ' : '🏷️ ';
      html = `
            <div class="search-result-content">
                <div class="search-result-info">
                    <span class="search-result-name">${iconHtml} ${item.name}</span>
                    <div class="search-result-meta">
                         <span class="search-result-type-badge">${item.type}</span>
                    </div>
                </div>
            </div>
        `;
    }

    a.innerHTML = html;
    container.appendChild(a);
  });
}

// Sticky header effect
let lastScroll = 0;
const header = document.querySelector(".main-header");

window.addEventListener("scroll", () => {
  const currentScroll = window.pageYOffset;

  if (currentScroll > 100) {
    header.style.boxShadow = "0 4px 20px rgba(0, 0, 0, 0.3)";
  } else {
    header.style.boxShadow = "";
  }

  lastScroll = currentScroll;
});

// Product stock bar animation
const stockBars = document.querySelectorAll(".stock-fill");

const stockObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const width = entry.target.style.width;
        entry.target.style.width = "0";
        setTimeout(() => {
          entry.target.style.width = width;
        }, 100);
      }
    });
  },
  { threshold: 0.5 }
);

stockBars.forEach((bar) => {
  stockObserver.observe(bar);
});

console.log(
  "Ruvvyen Marketplace - Premium Multi-Vendor E-commerce Platform Loaded Successfully! 🚀"
);

// ========================================
// PRODUCT CAROUSEL FUNCTIONALITY
// ========================================

// Product Carousel
const carouselTrack = document.getElementById("carouselTrack");
const carouselSlides = document.querySelectorAll(".carousel-slide");
const carouselPrevBtn = document.getElementById("carouselPrev");
const carouselNextBtn = document.getElementById("carouselNext");
const carouselDotsContainer = document.getElementById("carouselDots");

if (carouselTrack && carouselSlides.length > 0) {
  let currentCarouselSlide = 0;

  // Create dots for carousel
  carouselSlides.forEach((_, index) => {
    const dot = document.createElement("div");
    dot.classList.add("carousel-dot");
    if (index === 0) dot.classList.add("active");
    dot.addEventListener("click", () => goToCarouselSlide(index));
    carouselDotsContainer.appendChild(dot);
  });

  const carouselDots = document.querySelectorAll(".carousel-dot");

  function goToCarouselSlide(n) {
    carouselDots[currentCarouselSlide].classList.remove("active");
    currentCarouselSlide = (n + carouselSlides.length) % carouselSlides.length;
    carouselDots[currentCarouselSlide].classList.add("active");

    const offset = -currentCarouselSlide * 100;
    carouselTrack.style.transform = `translateX(${offset}%)`;

    // Update button states
    carouselPrevBtn.disabled = currentCarouselSlide === 0;
    carouselNextBtn.disabled =
      currentCarouselSlide === carouselSlides.length - 1;
  }

  function nextCarouselSlide() {
    if (currentCarouselSlide < carouselSlides.length - 1) {
      goToCarouselSlide(currentCarouselSlide + 1);
    }
  }

  function prevCarouselSlide() {
    if (currentCarouselSlide > 0) {
      goToCarouselSlide(currentCarouselSlide - 1);
    }
  }

  carouselNextBtn.addEventListener("click", nextCarouselSlide);
  carouselPrevBtn.addEventListener("click", prevCarouselSlide);

  // Auto-play carousel
  let carouselAutoplay = setInterval(() => {
    if (currentCarouselSlide < carouselSlides.length - 1) {
      nextCarouselSlide();
    } else {
      goToCarouselSlide(0);
    }
  }, 5000);

  // Pause autoplay on hover
  const carouselContainer = document.getElementById("productCarousel");
  carouselContainer.addEventListener("mouseenter", () => {
    clearInterval(carouselAutoplay);
  });

  carouselContainer.addEventListener("mouseleave", () => {
    carouselAutoplay = setInterval(() => {
      if (currentCarouselSlide < carouselSlides.length - 1) {
        nextCarouselSlide();
      } else {
        goToCarouselSlide(0);
      }
    }, 5000);
  });

  // Initialize button states
  carouselPrevBtn.disabled = true;
}

// ========================================
// PRODUCTS PAGE FILTERS
// ========================================

// Clear all filters
const clearFiltersBtn = document.getElementById("clearFilters");
if (clearFiltersBtn) {
  clearFiltersBtn.addEventListener("click", () => {
    // Clear all checkboxes
    document
      .querySelectorAll('.filter-checkbox input[type="checkbox"]')
      .forEach((checkbox) => {
        checkbox.checked = false;
      });

    // Reset price inputs
    const minPrice = document.getElementById("minPrice");
    const maxPrice = document.getElementById("maxPrice");
    if (minPrice) minPrice.value = "0";
    if (maxPrice) maxPrice.value = "1000";

    console.log("All filters cleared");
  });
}

// Apply price filter
const applyPriceBtn = document.getElementById("applyPrice");
if (applyPriceBtn) {
  applyPriceBtn.addEventListener("click", () => {
    const minPrice = document.getElementById("minPrice").value;
    const maxPrice = document.getElementById("maxPrice").value;
    console.log(`Price filter applied: $${minPrice} - $${maxPrice}`);
    // In a real app, this would filter the products
  });
}

// Filter checkboxes change handler
document
  .querySelectorAll('.filter-checkbox input[type="checkbox"]')
  .forEach((checkbox) => {
    checkbox.addEventListener("change", (e) => {
      const filterType = e.target.name;
      const filterValue = e.target.value;
      const isChecked = e.target.checked;
      console.log(
        `Filter ${filterType}: ${filterValue} - ${isChecked ? "checked" : "unchecked"
        }`
      );
      // In a real app, this would filter the products
    });
  });

// Sort dropdown
const sortSelect = document.getElementById("sortSelect");
if (sortSelect) {
  sortSelect.addEventListener("change", (e) => {
    const sortValue = e.target.value;
    console.log(`Sorting by: ${sortValue}`);
    // In a real app, this would sort the products
  });
}

console.log("Carousel and filters functionality loaded! 🎠");

// Account Dropdown removed - handled in header component

console.log("Enhanced navbar and premium hero loaded! 🚀");

// ========================================
// SELLER DASHBOARD FUNCTIONALITY
// ========================================

// Sidebar Toggle for Mobile
const sidebarToggle = document.getElementById("sidebarToggle");
const sidebarNav = document.querySelector(".sidebar-nav");

if (sidebarToggle && sidebarNav) {
  sidebarToggle.addEventListener("click", () => {
    sidebarNav.classList.toggle("active");
  });
}

// Sales Chart
const salesChartCanvas = document.getElementById("salesChart");

if (salesChartCanvas) {
  const ctx = salesChartCanvas.getContext("2d");

  // Mock data for the chart
  const salesData = {
    labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
    datasets: [
      {
        label: "Sales",
        data: [1200, 1900, 1500, 2100, 1800, 2400, 2200],
        backgroundColor: "rgba(63, 114, 175, 0.1)",
        borderColor: "rgba(63, 114, 175, 1)",
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: "#3f72af",
        pointBorderColor: "#fff",
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
      },
    ],
  };

  const chartConfig = {
    type: "line",
    data: salesData,
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false,
        },
        tooltip: {
          backgroundColor: "#112d4e",
          titleColor: "#fff",
          bodyColor: "#fff",
          padding: 12,
          borderColor: "#3f72af",
          borderWidth: 1,
          displayColors: false,
          callbacks: {
            label: function (context) {
              return "$" + context.parsed.y.toLocaleString();
            },
          },
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: "rgba(219, 226, 239, 0.3)",
            drawBorder: false,
          },
          ticks: {
            color: "#6b7280",
            callback: function (value) {
              return "$" + value.toLocaleString();
            },
          },
        },
        x: {
          grid: {
            display: false,
            drawBorder: false,
          },
          ticks: {
            color: "#6b7280",
          },
        },
      },
      interaction: {
        intersect: false,
        mode: "index",
      },
    },
  };

  new Chart(ctx, chartConfig);
}

// Chart Filter Dropdown
const chartFilter = document.querySelector(".chart-filter");

if (chartFilter) {
  chartFilter.addEventListener("change", (e) => {
    console.log(`Chart filter changed to: ${e.target.value}`);
    // In a real app, this would update the chart data based on the selected time period
  });
}

// Dashboard Quick Actions
const actionButtons = document.querySelectorAll(".action-btn");

actionButtons.forEach((button) => {
  button.addEventListener("click", (e) => {
    const buttonText = button.querySelector("span").textContent;
    console.log(`Quick action clicked: ${buttonText}`);

    // Add visual feedback
    button.style.transform = "scale(0.95)";
    setTimeout(() => {
      button.style.transform = "";
    }, 150);
  });
});

// Table Action Buttons
const tableActionButtons = document.querySelectorAll(".table-action-btn");

tableActionButtons.forEach((button) => {
  button.addEventListener("click", (e) => {
    const row = button.closest("tr");
    const orderId = row.querySelector(".order-id").textContent;
    console.log(`View order clicked: ${orderId}`);
    alert(`Viewing order details for ${orderId}`);
  });
});

// Sidebar Link Active State
const sidebarLinks = document.querySelectorAll(".sidebar-link");

sidebarLinks.forEach((link) => {
  link.addEventListener("click", (e) => {
    // Remove active class from all links
    sidebarLinks.forEach((l) => l.classList.remove("active"));

    // Add active class to clicked link
    link.classList.add("active");

    // On mobile, close sidebar after clicking
    if (window.innerWidth <= 768) {
      sidebarNav.classList.remove("active");
    }
  });
});

// Animate stats on page load
const statValues = document.querySelectorAll(".stat-value");

if (statValues.length > 0) {
  const animateValue = (element, start, end, duration) => {
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;

    const timer = setInterval(() => {
      current += increment;
      if (
        (increment > 0 && current >= end) ||
        (increment < 0 && current <= end)
      ) {
        element.textContent = end.toLocaleString();
        clearInterval(timer);
      } else {
        element.textContent = Math.floor(current).toLocaleString();
      }
    }, 16);
  };

  // Trigger animation when stats are in view
  const statsObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const value = entry.target.textContent.replace(/[^0-9]/g, "");
          const numValue = parseInt(value);

          if (!isNaN(numValue)) {
            entry.target.textContent = "0";
            animateValue(entry.target, 0, numValue, 1000);
          }

          statsObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 }
  );

  statValues.forEach((stat) => {
    statsObserver.observe(stat);
  });
}

// Top Products hover effect
const topProductItems = document.querySelectorAll(".top-product-item");

topProductItems.forEach((item) => {
  item.addEventListener("mouseenter", () => {
    item.style.boxShadow = "0 4px 12px rgba(63, 114, 175, 0.15)";
  });

  item.addEventListener("mouseleave", () => {
    item.style.boxShadow = "";
  });
});

console.log("Seller Dashboard functionality loaded! 📊");
