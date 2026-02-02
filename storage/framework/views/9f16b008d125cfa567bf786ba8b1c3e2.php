<?php $__env->startSection('title', 'Checkout'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Checkout Page Specific Styles */
    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-top: 2rem;
        padding-bottom: 4rem;
    }

    /* Stepper */
    .stepper {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    .step-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #64748b;
        font-weight: 500;
        font-size: 0.9rem;
    }
    .step-item.active {
        color: #0f172a;
        font-weight: 600;
    }
    .step-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        background-color: #e2e8f0;
        color: #64748b;
    }
    .step-item.active .step-icon {
        background-color: #2563eb;
        color: white;
    }
    .step-item.completed .step-icon {
        background-color: #dbeafe;
        color: #2563eb;
    }

    /* Left Panel */
    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 1.5rem;
    }
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 1rem;
    }

    /* Custom Toggle */
    .delivery-toggle {
        display: flex;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px;
        margin-bottom: 2rem;
    }
    .delivery-toggle-option {
        flex: 1;
        text-align: center;
        padding: 10px;
        cursor: pointer;
        border-radius: 6px;
        font-weight: 500;
        color: #64748b;
        transition: all 0.2s;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .delivery-toggle-option:hover {
        background-color: #f8fafc;
    }
    .delivery-toggle-option.active {
        background-color: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
        font-weight: 600;
    }
    .delivery-toggle-option input {
        display: none;
    }

    /* Form Inputs */
    .form-control, .form-select {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border-color: #e2e8f0;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }
    .input-label {
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #334155;
    }
    .required-star {
        color: #ef4444;
    }

    /* Right Panel (Order Summary) */
    .order-summary-card {
        background-color: #fff;
        padding: 2rem;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .product-item {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .product-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        background-color: #f1f5f9;
    }
    .product-info h6 {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 4px;
        color: #0f172a;
    }
    .product-info p {
        font-size: 0.85rem;
        color: #64748b;
        margin: 0;
    }
    .product-price {
        font-weight: 600;
        color: #0f172a;
    }
    
    .coupon-input-group {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }
    .coupon-input-group input {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .coupon-input-group button {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
        font-weight: 500;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 0.95rem;
        color: #475569;
    }
    .summary-row.total {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .pay-btn {
        width: 100%;
        padding: 1rem;
        background-color: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        margin-top: 1.5rem;
        transition: background-color 0.2s;
    }
    .pay-btn:hover {
        background-color: #1d4ed8;
    }
    
    .secure-note {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        font-size: 0.85rem;
        color: #64748b;
        justify-content: center;
    }

    /* Delivery Service Cards (Hidden by default, shown if needed or styled simpler) */
    .delivery-service-option {
      border: 1px solid #e2e8f0;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .delivery-service-option.active {
      border-color: #2563eb;
      background-color: #eff6ff;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="checkout-container">
    <!-- Header with Stepper -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">

    </div>

    <form method="POST" action="<?php echo e(route('checkout.store')); ?>" id="checkoutForm">
        <?php echo csrf_field(); ?>
        
        <div class="row g-5">
            <!-- Left Column: Information -->
            <div class="col-lg-7">
                <h1 class="section-title">Checkout</h1>
                
                <!-- Errors -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger mb-4 rounded-3 border-0 bg-danger-subtle text-danger">
                        <ul class="mb-0 ps-3">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="mb-5">
                    <h5 class="form-section-title">Address Type</h5>
                     <!-- Saved Addresses Toggle -->
                     <?php if($savedAddresses->count() > 0): ?>
                        <div class="mb-4">
                             <div class="delivery-toggle w-50">
                                <label class="delivery-toggle-option active" onclick="toggleAddressMode('saved')">
                                    <input type="radio" name="address_type" value="saved" checked id="type_saved">
                                    <i class="fas fa-bookmark"></i> Saved
                                </label>
                                <label class="delivery-toggle-option" onclick="toggleAddressMode('new')">
                                    <input type="radio" name="address_type" value="new" id="type_new">
                                    <i class="fas fa-plus"></i> New
                                </label>
                            </div>

                            <!-- Saved Address List -->
                            <div id="saved-address-section">
                                <div class="row g-3">
                                    <?php $__currentLoopData = $savedAddresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6">
                                        <div class="card h-100 <?php echo e($loop->first ? 'border-primary bg-light' : ''); ?> address-card" 
                                             style="cursor: pointer; border-radius: 8px;"
                                             onclick="selectSavedAddress(this, <?php echo e($addr->id); ?>)">
                                            <div class="card-body p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="saved_address_id" 
                                                           value="<?php echo e($addr->id); ?>" id="addr_<?php echo e($addr->id); ?>" 
                                                           <?php echo e($loop->first ? 'checked' : ''); ?>>
                                                    <label class="form-check-label fw-bold text-dark" for="addr_<?php echo e($addr->id); ?>">
                                                        <?php echo e($addr->name); ?>

                                                    </label>
                                                </div>
                                                <p class="text-muted small mt-2 mb-0 ps-4">
                                                    <?php echo e($addr->phone); ?><br>
                                                    <?php echo e($addr->line1); ?><br>
                                                    <?php echo e($addr->city); ?>, <?php echo e($addr->state); ?> <?php echo e($addr->postcode); ?>

                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="address_type" value="new">
                    <?php endif; ?>

                    <h5 class="form-section-title mt-4">Shipping Information</h5>
                    
                    <!-- Hidden Delivery Location (Default: Inside) -->
                    <input type="hidden" name="delivery_location" value="inside">

                    <!-- New Address Form -->
                    <div id="new-address-form" style="<?php echo e($savedAddresses->count() > 0 ? 'display: none;' : ''); ?>">
                        <div class="mb-3">
                            <label class="input-label">Full name <span class="required-star">*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="Enter full name" value="<?php echo e(old('name', auth()->user()->name ?? '')); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="input-label">Email address <span class="required-star">*</span></label>
                            <input type="email" class="form-control" placeholder="Enter email address" value="<?php echo e(auth()->user()->email ?? ''); ?>" readonly style="background-color: #f8fafc;">
                        </div>

                        <div class="mb-3">
                            <label class="input-label">Phone number <span class="required-star">*</span></label>
                            <input type="tel" class="form-control" name="phone" placeholder="Enter phone number" value="<?php echo e(old('phone', auth()->user()->phone ?? '')); ?>">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="input-label">City</label>
                                <input type="text" class="form-control" name="city" placeholder="Enter city" value="<?php echo e(old('city')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="input-label">State</label>
                                <input type="text" class="form-control" name="state" placeholder="Enter state" value="<?php echo e(old('state')); ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="input-label">ZIP Code</label>
                                <input type="text" class="form-control" name="postcode" placeholder="Enter ZIP code" value="<?php echo e(old('postcode')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="input-label">Address Line 1 <span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="line1" placeholder="Street address" value="<?php echo e(old('line1')); ?>">
                            </div>
                        </div>
                        
                         <div class="form-check mt-2">
                              <input class="form-check-input" type="checkbox" name="save_address" id="save_address" value="1" checked>
                              <label class="form-check-label small text-muted" for="save_address">
                                Save this address for future use
                              </label>
                        </div>
                    </div>

                    <!-- Delivery Address Textarea (Always Visible as per logic, or maybe hide if address selected? Keeping it simple consistent with logic) -->
                     <div class="mb-3 mt-3">
                        <label class="input-label">Delivery Notes / Specific Address <span class="text-muted fw-normal">(Optional)</span></label>
                        <textarea class="form-control" name="delivery_address" rows="2" placeholder="Exact delivery location details..."><?php echo e(old('delivery_address')); ?></textarea>
                    </div>

                    <!-- Hidden Delivery Services (Logic requires id, we verify and auto-select) -->
                    <div class="mt-4">
                         <h5 class="form-section-title">Courier Service</h5>
                         <div class="row g-3">
                            <?php $__empty_1 = true; $__currentLoopData = $deliveryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col-md-6">
                                    <div class="delivery-service-option <?php echo e($loop->first ? 'active' : ''); ?>" onclick="selectService(this)">
                                        <div class="d-flex align-items-center">
                                            <input type="radio" name="delivery_option_id" value="<?php echo e($option->id); ?>" 
                                                   id="opt_<?php echo e($option->id); ?>" 
                                                   data-inside="<?php echo e($option->inside_price); ?>" 
                                                   data-outside="<?php echo e($option->outside_price); ?>"
                                                   <?php echo e($loop->first ? 'checked' : ''); ?>

                                                   class="form-check-input me-2 mt-0">
                                            <div>
                                                 <?php if($option->logo): ?>
                                                    <img src="<?php echo e(asset('uploads/'.$option->logo)); ?>" alt="" style="height: 16px; width: auto;" class="me-1">
                                                 <?php endif; ?>
                                                <span class="small fw-semibold"><?php echo e($option->title); ?></span>
                                            </div>
                                        </div>
                                        <div class="small fw-bold text-primary price-display" id="price_display_<?php echo e($option->id); ?>">
                                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($option->inside_price, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-12">
                                    <div class="alert alert-warning small">
                                        No delivery options available. Please contact support.
                                    </div>
                                </div>
                            <?php endif; ?>
                         </div>
                    </div>

                    <div class="mt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" required checked>
                            <label class="form-check-label small" for="terms">
                                I have read and agree to the <a href="#" class="text-primary text-decoration-none">Terms and Conditions</a>.
                            </label>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="col-lg-5">
                <div class="order-summary-card">
                    <h5 class="form-section-title mb-4">Review your cart</h5>

                    <div class="cart-items mb-4" style="max-height: 300px; overflow-y: auto;">
                        <?php $subtotal = 0; ?>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php 
                            $line = $item->price_at_add * $item->quantity;
                            $subtotal += $line; 
                        ?>
                        <div class="product-item">
                            <div class="position-relative">
                                <?php if($item->product->image): ?>
                                    <img src="<?php echo e(Str::startsWith($item->product->image, ['http', 'https']) ? $item->product->image : asset('uploads/' . $item->product->image)); ?>" class="product-img" alt="<?php echo e($item->product_name); ?>">
                                <?php else: ?>
                                    <div class="product-img d-flex align-items-center justify-content-center text-muted">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary" style="font-size: 0.6rem;">
                                    <?php echo e($item->quantity); ?>

                                </span>
                            </div>
                            <div class="product-info flex-grow-1">
                                <h6><?php echo e($item->product_name); ?></h6>
                                <?php if($item->variant): ?>
                                    <p><?php echo e($item->variant->name); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="product-price">
                                <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($line, 2)); ?>

                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <!-- Coupon -->
                    <div class="coupon-input-group">
                        <input type="text" class="form-control" name="coupon_code" id="coupon_code" placeholder="Discount code">
                        <button type="button" class="btn btn-light border" onclick="applyCoupon()">Apply</button>
                    </div>
                    <div id="coupon_message" class="mb-3 small"></div>

                    <!-- Totals -->
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span class="fw-semibold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($subtotal, 2)); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span class="fw-semibold" id="delivery_cost_amount"><?php echo e($currentCurrency ?? '$'); ?>0.00</span>
                    </div>
                    <div class="summary-row text-success" id="coupon_discount_row" style="display: none;">
                        <span>Discount</span>
                        <span class="fw-semibold" id="coupon_discount_amount">-$0.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total_amount"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($subtotal, 2)); ?></span>
                    </div>

                    <button type="submit" class="pay-btn">Proceed to Payment</button>

                    <div class="secure-note">
                        <i class="fas fa-lock"></i> Secure Checkout - SSL Encrypted
                    </div>
                    <p class="text-center small text-muted mt-2">
                        Ensuring your financial and personal details are secure during every transaction.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initial setup
        updateDeliveryPrices();
    });

    // Toggle Address Mode (Saved vs New)
    window.toggleAddressMode = function(mode) {
        const savedSection = document.getElementById('saved-address-section');
        const newForm = document.getElementById('new-address-form');
        const savedOptions = document.querySelectorAll('.delivery-toggle-option');
        
        // Update toggle UI
        savedOptions.forEach(opt => opt.classList.remove('active'));
        if(mode === 'saved') {
            document.querySelector('input[value="saved"]').parentElement.classList.add('active');
            if(savedSection) savedSection.style.display = 'block';
            if(newForm) newForm.style.display = 'none';
        } else {
            document.querySelector('input[value="new"]').parentElement.classList.add('active');
            if(savedSection) savedSection.style.display = 'none';
            if(newForm) newForm.style.display = 'block';
        }

        // Handle required attributes
        const newInputs = newForm ? newForm.querySelectorAll('input[type="text"], input[type="tel"]') : [];
        if(mode === 'saved') {
             newInputs.forEach(inp => inp.required = false);
        } else {
             newInputs.forEach(inp => inp.required = true);
        }
    };

    // Select Saved Address
    window.selectSavedAddress = function(card, id) {
        document.querySelectorAll('.address-card').forEach(c => {
            c.classList.remove('border-primary', 'bg-light');
        });
        card.classList.add('border-primary', 'bg-light');
        const radio = card.querySelector('input[type="radio"]');
        if(radio) radio.checked = true;
    };



    // Select Delivery Service
    window.selectService = function(card) {
        document.querySelectorAll('.delivery-service-option').forEach(c => {
            c.classList.remove('active');
        });
        card.classList.add('active');
        const radio = card.querySelector('input[type="radio"]');
        if(radio) {
            radio.checked = true;
            updateTotal();
        }
    };

    function updateDeliveryPrices() {
        // Default to inside price now that toggle is removed
        const location = 'inside';
        const currency = '<?php echo e($currentCurrency ?? '$'); ?>';

        // Update displayed prices for each service option
        document.querySelectorAll('input[name="delivery_option_id"]').forEach(radio => {
            // Since we default to inside, we just show inside price or whatever logic holds.
            // If you want to use the hidden input value:
            // const location = document.querySelector('input[name="delivery_location"]').value; 
            
            const price = location === 'inside' ? radio.dataset.inside : radio.dataset.outside;
            const displayId = 'price_display_' + radio.value;
            const displayEl = document.getElementById(displayId);
            if(displayEl) {
                displayEl.textContent = currency + parseFloat(price).toFixed(2);
            }
        });

        updateTotal();
    }

    function updateTotal() {
        const subtotal = <?php echo e($subtotal ?? 0); ?>;
        // Default to inside
        const location = 'inside';
        
        const selectedOption = document.querySelector('input[name="delivery_option_id"]:checked');
        
        let deliveryCost = 0;
        if (selectedOption) {
            deliveryCost = parseFloat(location === 'inside' ? selectedOption.dataset.inside : selectedOption.dataset.outside);
        }

        document.getElementById('delivery_cost_amount').textContent = '<?php echo e($currentCurrency ?? '$'); ?>' + deliveryCost.toFixed(2);

        const couponDiscount = window.couponDiscount || 0;
        const total = subtotal + deliveryCost - couponDiscount;

        document.getElementById('total_amount').textContent = '<?php echo e($currentCurrency ?? '$'); ?>' + total.toFixed(2);
    }

    window.applyCoupon = function() {
        const couponCode = document.getElementById('coupon_code').value.trim();
        if (!couponCode) return;

        fetch('<?php echo e(route('coupon.apply')); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: 'coupon_code=' + encodeURIComponent(couponCode)
        })
        .then(response => response.json())
        .then(data => {
            const messageDiv = document.getElementById('coupon_message');
            if (data.success) {
                window.couponDiscount = data.discount;
                document.getElementById('coupon_discount_row').style.display = 'flex';
                document.getElementById('coupon_discount_amount').textContent = '-<?php echo e($currentCurrency ?? '$'); ?>' + data.discount.toFixed(2);
                updateTotal();
                messageDiv.innerHTML = '<div class="text-success">' + data.message + '</div>';
            } else {
                window.couponDiscount = 0;
                document.getElementById('coupon_discount_row').style.display = 'none';
                updateTotal();
                messageDiv.innerHTML = '<div class="text-danger">' + data.message + '</div>';
            }
        })
        .catch(error => console.error('Error:', error));
    };
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/checkout.blade.php ENDPATH**/ ?>