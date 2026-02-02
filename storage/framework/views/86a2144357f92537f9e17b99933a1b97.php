<?php $__env->startSection('title', 'Shopping Cart — ' . config('app.name')); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    body {
      background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
    }

    .cart-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      box-shadow: 0 10px 40px rgba(16, 24, 40, .08);
      transition: all 0.3s ease;
    }

    .cart-card:hover {
      box-shadow: 0 20px 60px rgba(16, 24, 40, .12);
    }

    .cart-title {
      font-weight: 700;
      letter-spacing: -.025em;
      color: #1f2937;
      font-size: 1.75rem;
    }

    .qty-input {
      max-width: 90px;
      border-radius: 8px;
      border: 1px solid #d1d5db;
      transition: border-color 0.2s ease;
    }

    .qty-input:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .price-cell,
    .line-cell {
      font-variant-numeric: tabular-nums;
      font-weight: 600;
      color: #374151;
    }

    .sticky-actions {
      position: sticky;
      bottom: 0;
      background: linear-gradient(180deg, rgba(248, 250, 252, 0) 0%, #f8fafc 45%, #f8fafc 100%);
      padding-top: 1rem;
      border-top: 1px solid #e5e7eb;
      margin-top: 2rem;
    }

    .cart-item-card {
      display: none;
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 1rem;
      margin-bottom: 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
      transition: all 0.3s ease;
    }

    .cart-item-card:hover {
      box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
    }

    @media (max-width: 767.98px) {
      .cart-table {
        display: none;
      }

      .cart-item-card {
        display: block;
      }

      .cart-card {
        border-radius: 12px;
      }

      .sticky-actions {
        padding: 1.5rem 0;
      }
    }

    .empty-cart {
      text-align: center;
      padding: 3rem 1rem;
      color: #6b7280;
    }

    .empty-cart i {
      font-size: 4rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    .product-link {
      color: #1f2937;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .product-link:hover {
      color: #3b82f6;
    }

    .remove-btn {
      transition: all 0.2s ease;
    }

    .remove-btn:hover {
      transform: scale(1.05);
    }

    @media (max-width: 768px) {
      .btn {
        width: auto !important;
      }
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container py-4" style="max-width: 90vw;">
    <div class="cart-card p-3 p-md-4">
      <h5 class="mb-3 cart-title">Shopping Cart</h5>

      <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
      <?php endif; ?>

      <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
      <?php endif; ?>

      <?php if(count($items) > 0): ?>
        <form method="POST" id="cart-form" novalidate>
          <?php echo csrf_field(); ?>
          <?php echo method_field('POST'); ?>

          <!-- Desktop Table View -->
          <div class="table-responsive d-none d-md-block">
            <table class="table align-middle cart-table" id="cart-table">
              <thead class="table-light">
                <tr>
                  <th>Product</th>
                  <th class="text-end" width="120">Price</th>
                  <th class="text-center" width="120">Qty</th>
                  <th class="text-end" width="140">Line total</th>
                  <th width="80"></th>
                </tr>
              </thead>
              <tbody id="cart-body">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr id="row-<?php echo e($it->id); ?>" data-item-id="<?php echo e($it->id); ?>">
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <?php
                          $img = $it->variant && $it->variant->image ? $it->variant->image : ($it->product ? $it->product->mainImage : null);
                          $imgSrc = $img ? ((strpos($img, 'http') === 0) ? $img : asset('uploads/' . $img)) : '';
                          $pName = $it->product ? $it->product->name : 'Unknown Product';
                          $vName = $it->variant ? $it->variant->name : null;
                        ?>

                        <a href="<?php echo e($it->product ? route('product.show', $it->product->slug ?? $it->product->id) : '#'); ?>"
                          class="flex-shrink-0">
                          <img src="<?php echo e($imgSrc); ?>" style="width:50px;height:50px;object-fit:cover" class="rounded border"
                            alt="<?php echo e($pName); ?>" onerror="this.style.display='none'">
                        </a>

                        <div>
                          <a href="<?php echo e($it->product ? route('product.show', $it->product->slug ?? $it->product->id) : '#'); ?>"
                            class="product-link fw-semibold"><?php echo e($pName); ?></a>

                          <?php if($vName): ?>
                            <div class="text-muted small">Option: <?php echo e($vName); ?></div>
                          <?php endif; ?>

                          <div class="text-muted small">Item ID: <?php echo e($it->id); ?></div>
                        </div>
                      </div>
                    </td>
                    <td class="text-end price-cell">
                      $<span class="price"
                        data-price="<?php echo e(number_format($it->price_at_add, 2, '.', '')); ?>"><?php echo e(number_format($it->price_at_add, 2)); ?></span>
                    </td>
                    <td class="text-center">
                      <input type="number" class="form-control form-control-sm qty-input" name="qty[<?php echo e($it->id); ?>]"
                        value="<?php echo e(max(1, $it->quantity)); ?>" min="1" inputmode="numeric" pattern="[0-9]*"
                        aria-label="Quantity">
                    </td>
                    <td class="text-end line-cell"><?php echo e($currentCurrency ?? '$'); ?><span
                        class="line"><?php echo e(number_format($it->price_at_add * $it->quantity, 2)); ?></span></td>
                    <td class="text-end">
                      <button type="button" class="btn btn-sm btn-outline-danger remove-btn js-remove" data-id="<?php echo e($it->id); ?>"
                        aria-label="Remove item">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
            </table>
          </div>

          <!-- Mobile Card View -->
          <div class="d-md-none" id="mobile-cart">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="cart-item-card" id="card-<?php echo e($it->id); ?>" data-item-id="<?php echo e($it->id); ?>">
                <div class="d-flex gap-3">
                  <?php
                    $img = $it->variant && $it->variant->image ? $it->variant->image : ($it->product ? $it->product->mainImage : null);
                    $imgSrc = $img ? ((strpos($img, 'http') === 0) ? $img : asset('uploads/' . $img)) : '';
                    $pName = $it->product ? $it->product->name : 'Unknown Product';
                    $vName = $it->variant ? $it->variant->name : null;
                  ?>

                  <a href="<?php echo e($it->product ? route('product.show', $it->product->slug ?? $it->product->id) : '#'); ?>"
                    class="flex-shrink-0">
                    <img src="<?php echo e($imgSrc); ?>" style="width:64px;height:64px;object-fit:cover" class="rounded border"
                      alt="<?php echo e($pName); ?>" onerror="this.style.display='none'">
                  </a>

                  <div class="flex-grow-1">
                    <a href="<?php echo e($it->product ? route('product.show', $it->product->slug ?? $it->product->id) : '#'); ?>"
                      class="product-link fw-semibold d-block mb-1"
                      style="font-size: 0.95rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.2;"><?php echo e($pName); ?></a>

                    <?php if($vName): ?>
                      <div class="text-muted small mb-1">Option: <?php echo e($vName); ?></div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.85rem;">
                      <span class="fw-semibold">Price: $<span class="price"
                          data-price="<?php echo e(number_format($it->price_at_add, 2, '.', '')); ?>"><?php echo e(number_format($it->price_at_add, 2)); ?></span></span>
                      <span class="fw-semibold text-primary">Total: $<span
                          class="line"><?php echo e(number_format($it->price_at_add * $it->quantity, 2)); ?></span></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                      <div class="d-flex align-items-center gap-2">
                        <label for="qty-mobile-<?php echo e($it->id); ?>" class="form-label mb-0 fw-semibold small">Qty:</label>
                        <input type="number" id="qty-mobile-<?php echo e($it->id); ?>" class="form-control form-control-sm qty-input"
                          name="qty[<?php echo e($it->id); ?>]" value="<?php echo e(max(1, $it->quantity)); ?>" min="1" inputmode="numeric"
                          pattern="[0-9]*" style="width: 60px; height: 30px; padding: 0.25rem 0.5rem;" aria-label="Quantity">
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-danger remove-btn js-remove" data-id="<?php echo e($it->id); ?>"
                        aria-label="Remove item" style="padding: 0.25rem 0.5rem;">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-arrow-left me-1"></i>Apply Shop
            </a>
            <div class="text-end">
              <div class="text-muted small mb-1">Cart Total</div>
              <div class="h5 mb-0 text-primary fw-bold"><?php echo e($currentCurrency ?? '$'); ?><span
                  id="cart-total"><?php echo e(number_format($total, 2)); ?></span></div>
            </div>
          </div>

          <div
            class="sticky-actions d-flex justify-content-between justify-content-md-end align-items-center gap-2 gap-md-3">
            <button class="btn btn-outline-primary btn-sm flex-fill flex-md-grow-0" type="button" id="btn-update">
              <i class="bi bi-arrow-repeat me-2"></i><span class="d-none d-md-inline">Update Cart</span><span
                class="d-md-none">Update</span>
            </button>
            <a class="btn btn-primary btn-sm flex-fill flex-md-grow-0" id="btn-checkout"
              href="<?php echo e(route('checkout.index')); ?>">
              <i class="bi bi-credit-card me-2"></i><span class="d-none d-md-inline">Proceed to Checkout</span><span
                class="d-md-none">Checkout</span>
            </a>
          </div>
        </form>
      <?php else: ?>
        <div class="empty-cart">
          <i class="bi bi-cart-x"></i>
          <h5>Your cart is empty</h5>
          <p>Add some products to get started!</p>
          <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary">Browse Products</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php $__env->startPush('scripts'); ?>
    <script>
      const fmt = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      const csrfToken = '<?php echo e(csrf_token()); ?>';



      function setCartCount(n) {
        const toHide = (n <= 0);
        document.querySelectorAll('#cart-count, .cart-count, [data-cart-count], #cart-count-badge').forEach(el => {
          if ('textContent' in el) el.textContent = toHide ? '' : String(n);
          el.style.display = toHide ? 'none' : (el.tagName === 'SPAN' && el.classList.contains('badge') ? 'flex' : '');
        });
      }

      function parseNum(str) {
        return parseFloat(String(str).replace(/[^0-9.]/g, '')) || 0;
      }

      function recalcRow(row) {
        const priceEl = row.querySelector('.price');
        const qtyEl = row.querySelector('.qty-input');
        const lineEl = row.querySelector('.line');
        if (!priceEl || !qtyEl || !lineEl) return;

        const unit = Number(priceEl.dataset.price || parseNum(priceEl.textContent));
        const qty = Math.max(1, parseInt(qtyEl.value || '1', 10));
        const line = unit * qty;
        lineEl.textContent = fmt.format(line);
        return line;
      }

      function recalcTotal() {
        let total = 0;
        // Check desktop rows
        document.querySelectorAll('#cart-body tr[data-item-id]').forEach(row => {
          total += recalcRow(row) || 0;
        });
        // Check mobile cards (synced by input listener)
        document.querySelectorAll('#mobile-cart .cart-item-card').forEach(card => {
          recalcRow(card);
        });

        document.getElementById('cart-total').textContent = fmt.format(total);
        return total;
      }

      let updateTimeout;
      async function updateCartAsync() {
        const formData = new FormData();
        formData.append('_token', csrfToken);

        const itemIds = new Set();
        document.querySelectorAll('.qty-input').forEach(el => {
          const match = el.name.match(/qty\[(\d+)\]/);
          if (match) itemIds.add(match[1]);
        });

        itemIds.forEach(id => {
          const inputs = document.querySelectorAll(`input[name="qty[${id}]"]`);
          if (inputs.length > 0) formData.append(`qty[${id}]`, inputs[0].value);
        });

        try {
          const res = await fetch('<?php echo e(route('cart.update')); ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
          });
          const data = await res.json();
          if (data.ok) {
            document.getElementById('cart-total').textContent = fmt.format(Number(data.cart_total));
            setCartCount(Number(data.cart_count));
          }
        } catch (err) {
          console.error('Update failed:', err);
        }
      }

      document.addEventListener('input', (e) => {
        if (!e.target.classList.contains('qty-input')) return;

        const val = e.target.value;
        const name = e.target.name;

        // Sync desktop/mobile inputs
        document.querySelectorAll(`input[name="${name}"]`).forEach(inp => {
          if (inp !== e.target) inp.value = val;
        });

        recalcTotal();

        // Debounce server update
        clearTimeout(updateTimeout);
        updateTimeout = setTimeout(updateCartAsync, 1000);
      });

      document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-remove');
        if (!btn) return;
        const id = btn.dataset.id;
        if (!id) return;

        const result = await Swal.fire({
          title: 'Remove Item?',
          text: "Do you want to remove this item from your cart?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#ef4444',
          cancelButtonColor: '#6b7280',
          confirmButtonText: 'Yes, remove'
        });

        if (!result.isConfirmed) return;
        btn.disabled = true;

        try {
          const res = await fetch(`/cart/remove/${id}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' }
          });
          const data = await res.json();
          if (data.ok) {
            document.getElementById(`row-${id}`)?.remove();
            document.getElementById(`card-${id}`)?.remove();
            document.getElementById('cart-total').textContent = fmt.format(Number(data.cart_total));
            setCartCount(Number(data.cart_count));
            if (data.empty) location.reload();
            showToast('Item removed successfully', 'success');
          }
        } catch (err) {
          console.error(err);
        } finally {
          btn.disabled = false;
        }
      });

      document.getElementById('btn-update')?.addEventListener('click', (e) => {
        e.preventDefault();
        updateCartAsync();
        showToast('Cart updated successfully.');
      });

      recalcTotal();
    </script>
  <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/cart.blade.php ENDPATH**/ ?>