<?php $__env->startSection('title', 'My Account - Rubbyn'); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .account-layout {
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: var(--spacing-lg);
      margin-top: var(--spacing-lg);
      margin-bottom: var(--spacing-xl);
      max-width: 100%;
      overflow: hidden;
    }

    .account-sidebar-wrapper,
    .account-content-wrapper {
      min-width: 0;
      width: 100%;
    }

    .account-card {
      background: var(--bg-card);
      border-radius: var(--radius-xl);
      box-shadow: var(--shadow-sm);
      border: 1px solid rgba(0, 0, 0, 0.05);
      padding: var(--spacing-lg);
      animation: fadeIn 0.4s ease;
    }

    .scroll-y-container {
      max-height: 580px;
      overflow-y: auto;
      border-radius: var(--radius-md);
      padding-right: 5px;
    }

    .scroll-y-container::-webkit-scrollbar {
      width: 6px;
    }

    .scroll-y-container::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    .scroll-y-container::-webkit-scrollbar-thumb {
      background: var(--primary-blue);
      border-radius: 10px;
    }

    .scroll-y-container::-webkit-scrollbar-thumb:hover {
      background: var(--primary-dark);
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .section-title {
      font-family: 'Outfit', sans-serif;
      font-weight: 600;
      margin-bottom: var(--spacing-md);
      color: var(--primary-dark);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    /* Stat Cards */
    .stat-card {
      background: var(--bg-card);
      border: 1px solid var(--light-gray);
      border-radius: var(--radius-lg);
      padding: var(--spacing-md);
      display: flex;
      align-items: center;
      gap: var(--spacing-md);
      transition: all var(--transition-fast);
      height: 100%;
      position: relative;
      overflow: hidden;
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 4px;
      height: 100%;
      background: var(--primary-blue);
      opacity: 0;
      transition: opacity var(--transition-fast);
    }

    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-md);
      border-color: var(--primary-blue);
    }

    .stat-card:hover::after {
      opacity: 1;
    }

    .stat-icon {
      width: 56px;
      height: 56px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      background: rgba(63, 114, 175, 0.1);
      color: var(--primary-blue);
      flex-shrink: 0;
    }

    .stat-info {
      flex: 1;
    }

    .stat-label {
      color: var(--text-muted);
      font-size: 0.875rem;
      margin-bottom: 2px;
    }

    .stat-value {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-dark);
      font-family: 'Outfit', sans-serif;
    }

    /* Table Styles */
    .table-custom {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
    }

    .table-custom th {
      background: var(--bg-primary);
      color: var(--text-muted);
      font-weight: 600;
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid var(--light-gray);
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .table-custom tbody tr {
      transition: background-color var(--transition-fast);
    }

    .table-custom tbody tr:hover {
      background-color: var(--bg-primary);
    }

    .table-custom td {
      padding: 1rem;
      border-bottom: 1px solid var(--light-gray);
      vertical-align: middle;
      color: var(--text-primary);
    }

    .thumb-img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: var(--radius-md);
      border: 1px solid var(--light-gray);
    }

    /* Address Box */
    .address-card {
      border: 1px solid var(--light-gray);
      border-radius: var(--radius-lg);
      padding: var(--spacing-md);
      height: 100%;
      transition: all var(--transition-fast);
      position: relative;
    }

    .address-card:hover {
      border-color: var(--primary-blue);
      box-shadow: var(--shadow-sm);
    }

    .address-actions {
      position: absolute;
      top: 1rem;
      right: 1rem;
      opacity: 0;
      transition: opacity var(--transition-fast);
    }

    .address-card:hover .address-actions {
      opacity: 1;
    }

    @media (max-width: 991px) {
      .account-layout {
        grid-template-columns: 1fr;
        gap: var(--spacing-md);
      }

      .account-card {
        padding: var(--spacing-md);
      }
    }

    @media (max-width: 768px) {
      .stat-card {
        padding: var(--spacing-sm);
        gap: var(--spacing-sm);
      }

      .stat-icon {
        width: 48px;
        height: 48px;
        font-size: 1.25rem;
      }

      .stat-value {
        font-size: 1.25rem;
      }

      .thumb-img {
        width: 40px;
        height: 40px;
      }
    }

    @media (max-width: 576px) {
      .section-title {
        font-size: 1.05rem;
        flex-direction: column;
        align-items: flex-start;
        gap: var(--spacing-sm);
      }

      .section-title .btn {
        width: 100%;
        text-align: center;
      }

      .table-custom th,
      .table-custom td {
        padding: 0.6rem 0.4rem;
        font-size: 0.75rem;
      }

      .scroll-y-container {
        max-height: 380px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      .container {
        padding: 0 var(--spacing-sm) !important;
        max-width: 100vw !important;
        overflow-x: hidden !important;
      }

      .stat-label {
        font-size: 0.7rem;
      }
    }

    @media (max-width: 480px) {
      .stat-card {
        flex-direction: row !important;
        text-align: left !important;
        padding: var(--spacing-sm);
        align-items: center;
        width: 100%;
      }

      .stat-icon {
        width: 40px;
        height: 40px;
        margin-bottom: 0;
        font-size: 1.1rem;
        flex-shrink: 0;
      }

      .stat-info {
        width: auto;
        margin-left: 10px;
      }

      .stat-value {
        font-size: 1rem;
        word-break: break-all;
      }

      .stat-label {
        font-size: 0.65rem;
      }

      .form-control,
      .form-select {
        font-size: 16px !important;
      }

      .btn-primary,
      .btn-secondary {
        width: 100%;
      }

      .account-layout {
        margin-top: var(--spacing-sm);
        padding: 0 5px;
      }

      .account-card {
        padding: var(--spacing-sm);
      }

      .row.g-3>.col-6 {
        width: 100% !important;
      }
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container">
    <div class="account-layout">
      <!-- Left menu -->
      <aside class="account-sidebar-wrapper">
        <?php echo $__env->make('components.user-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </aside>

      <!-- Right content -->
      <main class="account-content-wrapper">
        <?php if(session('error')): ?>
          <div class="alert alert-danger mb-4 shadow-sm border-0 rounded-3 d-flex align-items-center">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo e(session('error')); ?>

          </div>
        <?php elseif(session('success')): ?>
          <div class="alert alert-success mb-4 shadow-sm border-0 rounded-3 d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

          </div>
        <?php endif; ?>

        <?php if($tab == 'dashboard'): ?>
          <div class="mb-4">
            <h4 class="section-title">Dashboard Overview</h4>
            <div class="row g-3">
              <div class="col-6 col-md-3">
                <div class="stat-card">
                  <div class="stat-icon">
                    <i class="bi bi-bag-check"></i>
                  </div>
                  <div class="stat-info">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?php echo e($stats['total_orders']); ?></div>
                  </div>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="stat-card">
                  <div class="stat-icon text-warning" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                    <i class="bi bi-hourglass-split"></i>
                  </div>
                  <div class="stat-info">
                    <div class="stat-label">Pending</div>
                    <div class="stat-value"><?php echo e($stats['pending_cnt']); ?></div>
                  </div>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="stat-card">
                  <div class="stat-icon text-success" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
                    <i class="bi bi-truck"></i>
                  </div>
                  <div class="stat-info">
                    <div class="stat-label">Delivered</div>
                    <div class="stat-value"><?php echo e($stats['delivered_cnt']); ?></div>
                  </div>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="stat-card">
                  <div class="stat-icon text-danger" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                    <i class="bi bi-wallet2"></i>
                  </div>
                  <div class="stat-info">
                    <div class="stat-label">Total Spent</div>
                    <div class="stat-value text-nowrap">
                      <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($stats['total_spent'], 2)); ?>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="account-card">
            <div class="section-title">
              <span>Recent Orders</span>
              <a href="<?php echo e(route('account.index')); ?>?tab=orders"
                class="btn btn-sm btn-outline-primary rounded-pill px-3">View all</a>
            </div>
            <div class="table-responsive">
              <table class="table-custom">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(count($orders) == 0): ?>
                    <tr>
                      <td colspan="7" class="text-center py-4 text-muted">
                        <div class="d-flex flex-column align-items-center">
                          <i class="bi bi-bag-x fs-1 opacity-25 mb-2"></i>
                          <p>No recent orders found.</p>
                        </div>
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td class="fw-semibold">#<?php echo e($o->order_number); ?></td>
                        <td><?php echo e($o->created_at->format('M j, Y')); ?></td>
                        <td>
                          <span
                            class="badge rounded-pill <?php echo e($o->order_status == 'delivered' ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e(ucfirst($o->order_status)); ?>

                          </span>
                        </td>
                        <td>
                          <span
                            class="badge rounded-pill <?php echo e($o->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark'); ?>">
                            <?php echo e(ucfirst($o->payment_status)); ?>

                          </span>
                        </td>
                        <td><?php echo e($o->items->sum('quantity')); ?> items</td>
                        <td class="fw-bold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($o->total_price, 2)); ?></td>
                        <td>
                          <a class="btn btn-sm btn-light text-primary border d-flex align-items-center justify-content-center"
                            href="<?php echo e(route('order.show', $o->order_number)); ?>" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-eye"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php elseif($tab == 'orders'): ?>
          <div class="account-card">
            <h5 class="section-title">Your Order History</h5>
            <div class="scroll-y-container border">
              <div class="table-responsive">
                <table class="table-custom">
                  <thead style="position: sticky; top: 0; z-index: 10;">
                    <tr>
                      <th>Order ID</th>
                      <th>Date</th>
                      <th>Status</th>
                      <th>Payment</th>
                      <th>Items</th>
                      <th>Total</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(count($allOrders) == 0): ?>
                      <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                          <i class="bi bi-cart-x fs-1 opacity-25 mb-3 d-block"></i>
                          No orders found. <a href="<?php echo e(url('/')); ?>" class="text-primary">Start shopping</a>
                        </td>
                      </tr>
                    <?php else: ?>
                      <?php $__currentLoopData = $allOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td class="fw-semibold">#<?php echo e($o->order_number); ?></td>
                          <td><?php echo e($o->created_at->format('M j, Y g:i a')); ?></td>
                          <td>
                            <span
                              class="badge rounded-pill <?php echo e($o->order_status == 'delivered' ? 'bg-success' : 'bg-secondary'); ?>">
                              <?php echo e(ucfirst($o->order_status)); ?>

                            </span>
                          </td>
                          <td>
                            <span
                              class="badge rounded-pill <?php echo e($o->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark'); ?>">
                              <?php echo e(ucfirst($o->payment_status)); ?>

                            </span>
                          </td>
                          <td><?php echo e($o->items->sum('quantity')); ?></td>
                          <td class="fw-bold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($o->total_price, 2)); ?></td>
                          <td>
                            <a class="btn btn-sm btn-light text-primary border d-flex align-items-center justify-content-center"
                              href="<?php echo e(route('order.show', $o->order_number)); ?>" style="width: 32px; height: 32px; padding: 0;">
                              <i class="bi bi-eye"></i>
                            </a>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="mt-3 d-flex justify-content-end">
              <?php if(is_object($allOrders) && method_exists($allOrders, 'links')): ?>
                <?php echo e($allOrders->links()); ?>

              <?php endif; ?>
            </div>
          </div>

        <?php elseif($tab == 'addresses'): ?>
          <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="section-title mb-0">Saved Addresses</h5>
            </div>

            <?php if(count($addresses) == 0): ?>
              <div class="alert alert-light border text-center py-4">
                <i class="bi bi-geo-alt fs-2 text-muted mb-2 d-block"></i>
                No saved addresses found. Please add one below.
              </div>
            <?php else: ?>
              <div class="scroll-y-container" style="max-height: 480px;">
                <div class="row g-3">
                  <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6">
                      <div class="address-card">
                        <div class="d-flex align-items-center gap-2 mb-2">
                          <div class="bg-light rounded-circle p-2 text-primary">
                            <i class="bi bi-house"></i>
                          </div>
                          <span class="fw-bold text-dark"><?php echo e($a->name); ?></span>
                        </div>
                        <div class="text-muted small ps-1 mb-2">
                          <?php echo e($a->line1); ?><?php echo e($a->line2 ? ', ' . $a->line2 : ''); ?><br>
                          <?php echo e($a->city); ?><?php echo e($a->state ? ', ' . $a->state : ''); ?>

                          <?php echo e($a->postcode ? '- ' . $a->postcode : ''); ?><br>
                          <?php echo e($a->country); ?>

                        </div>
                        <div class="small fw-semibold text-primary"><i class="bi bi-phone me-1"></i> <?php echo e($a->phone); ?></div>

                        <div class="address-actions">
                          <form action="<?php echo e(route('addresses.destroy', $a->id)); ?>" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this address?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle shadow-sm" title="Delete">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <div class="account-card">
            <h6 class="section-title">Add New Address</h6>
            <form method="POST" action="<?php echo e(route('addresses.store')); ?>" class="row g-3">
              <?php echo csrf_field(); ?>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Full name*</label>
                <input type="text" class="form-control <?php $__errorArgs = ['addr_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="addr_name" required
                  value="<?php echo e(old('addr_name')); ?>" placeholder="Ex. John Doe">
                <?php $__errorArgs = ['addr_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Phone*</label>
                <input type="text" class="form-control <?php $__errorArgs = ['addr_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="addr_phone" required
                  value="<?php echo e(old('addr_phone')); ?>" placeholder="+1 234 567 8900">
                <?php $__errorArgs = ['addr_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-12">
                <label class="form-label small fw-bold text-muted">Address line 1*</label>
                <input type="text" class="form-control <?php $__errorArgs = ['addr_line1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="addr_line1" required
                  value="<?php echo e(old('addr_line1')); ?>" placeholder="Street address, P.O. box, company name, c/o">
                <?php $__errorArgs = ['addr_line1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-12">
                <label class="form-label small fw-bold text-muted">Address line 2</label>
                <input type="text" class="form-control" name="addr_line2" value="<?php echo e(old('addr_line2')); ?>"
                  placeholder="Apartment, suite, unit, building, floor, etc.">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">City*</label>
                <input type="text" class="form-control <?php $__errorArgs = ['addr_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="addr_city" required
                  value="<?php echo e(old('addr_city')); ?>">
                <?php $__errorArgs = ['addr_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">State</label>
                <input type="text" class="form-control" name="addr_state" value="<?php echo e(old('addr_state')); ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Postcode</label>
                <input type="text" class="form-control" name="addr_postcode" value="<?php echo e(old('addr_postcode')); ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Country</label>
                <input type="text" class="form-control" name="addr_country"
                  value="<?php echo e(old('addr_country', 'United States')); ?>">
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Save Address</button>
              </div>
            </form>
          </div>

        <?php elseif($tab == 'wishlist'): ?>
          <div class="account-card">
            <h5 class="section-title">My Wishlist</h5>
            <?php if($wishlistItems->isEmpty()): ?>
              <div class="text-center py-5 text-muted">
                <i class="bi bi-heart-break fs-1 opacity-25 mb-3 d-block"></i>
                Your wishlist is empty.
              </div>
            <?php else: ?>
              <div class="scroll-y-container border">
                <div class="table-responsive">
                  <table class="table-custom">
                    <thead>
                      <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $__currentLoopData = $wishlistItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                          $imageUrl = $it->product ? $it->product->main_image : 'https://via.placeholder.com/48?text=No+Img';
                          $purl = $it->product ? route('product.show', $it->product->slug) : '#';
                        ?>
                        <tr>
                          <td>
                            <div class="d-flex align-items-center gap-3">
                              <a href="<?php echo e($purl); ?>">
                                <img src="<?php echo e($imageUrl); ?>" class="thumb-img" loading="lazy"
                                  onerror="this.src='https://via.placeholder.com/48?text=No+Img'">
                              </a>
                              <div>
                                <?php if($it->product): ?>
                                  <a href="<?php echo e($purl); ?>"
                                    class="text-decoration-none fw-semibold text-dark hover-primary"><?php echo e($it->product->name); ?></a>
                                  <?php if($it->product->stock > 0): ?>
                                    <div class="x-small text-success"><i class="bi bi-check-circle-fill"></i> In Stock</div>
                                  <?php else: ?>
                                    <div class="x-small text-danger"><i class="bi bi-x-circle-fill"></i> Out of Stock</div>
                                  <?php endif; ?>
                                <?php else: ?>
                                  <span class="text-muted fst-italic">Product unavailable</span>
                                <?php endif; ?>
                              </div>
                            </div>
                          </td>
                          <td>
                            <?php if($it->product && $it->product->discount_price): ?>
                              <div class="d-flex flex-column">
                                <span
                                  class="text-danger fw-bold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($it->product->discount_price, 2)); ?></span>
                                <small
                                  class="text-muted text-decoration-line-through"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($it->product->price, 2)); ?></small>
                              </div>
                            <?php elseif($it->product): ?>
                              <span
                                class="fw-bold"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($it->product->price, 2)); ?></span>
                            <?php else: ?>
                              N/A
                            <?php endif; ?>
                          </td>
                          <td class="text-end">
                            <?php if($it->product): ?>
                              <div class="d-flex justify-content-end gap-2">
                                <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="d-inline">
                                  <?php echo csrf_field(); ?>
                                  <input type="hidden" name="product_id" value="<?php echo e($it->product->id); ?>">
                                  <input type="hidden" name="quantity" value="1">
                                  <button type="submit"
                                    class="btn btn-sm btn-outline-success d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px; padding: 0;" title="Add to Cart">
                                    <i class="bi bi-cart-plus"></i>
                                  </button>
                                </form>
                                <a href="<?php echo e($purl); ?>"
                                  class="btn btn-sm btn-light border text-primary d-flex align-items-center justify-content-center"
                                  style="width: 32px; height: 32px; padding: 0;" title="View Product">
                                  <i class="bi bi-eye"></i>
                                </a>
                              </div>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                  </table>
                </div>
              </div>
            <?php endif; ?>

          </div>

        <?php elseif($tab == 'downloads'): ?>
          <div class="account-card">
            <h5 class="section-title">Digital Library & Subscriptions</h5>
            <div class="table-responsive">
              <table class="table-custom">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Access</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(count($downloadableItems) == 0): ?>
                    <tr>
                      <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-cloud-slash fs-1 opacity-25 mb-3 d-block"></i>
                        No digital products or subscriptions found.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php $__currentLoopData = $downloadableItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center gap-3">
                            <?php
                              $imageUrl = $item->product ? $item->product->main_image : 'https://via.placeholder.com/40?text=No+Img';
                             ?>
                            <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($item->name); ?>" class="thumb-img"
                              style="width: 40px; height: 40px;">
                            <div>
                              <span class="fw-semibold text-dark d-block"><?php echo e($item->name); ?></span>
                              <?php if($item->product && $item->product->product_type == 'subscription'): ?>
                                <span class="badge bg-soft-primary text-primary px-2 py-0 mb-1"
                                  style="font-size: 0.65rem;">Subscription</span>
                                <?php if(isset($item->product->custom_attributes['plan_features'])): ?>
                                  <div class="mt-1">
                                    <?php $__currentLoopData = array_slice(explode(',', $item->product->custom_attributes['plan_features']), 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <div class="text-muted extra-small" style="font-size: 0.6rem; line-height: 1;">
                                        <i class="bi bi-dot"></i> <?php echo e(trim($feature)); ?>

                                      </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </div>
                                <?php endif; ?>
                              <?php endif; ?>
                            </div>
                          </div>
                        </td>
                        <td>
                          <a href="<?php echo e(route('order.show', $item->order->order_number)); ?>"
                            class="text-primary text-decoration-none fw-medium">
                            #<?php echo e($item->order->order_number); ?>

                          </a>
                        </td>
                        <td><span class="text-muted small"><?php echo e($item->order->created_at->format('M j, Y')); ?></span></td>
                        <td>
                          <div class="d-flex flex-wrap gap-2">
                            
                            <?php if($item->product && $item->product->product_type == 'digital'): ?>
                              <?php if($item->product->files->count() > 0): ?>
                                <?php $__currentLoopData = $item->product->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <a href="<?php echo e($file->file_path); ?>" target="_blank"
                                    class="btn btn-sm btn-success rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                    <?php if($file->file_type == 'link'): ?>
                                      <i class="bi bi-link-45deg me-1"></i> Open
                                    <?php else: ?>
                                      <i class="bi bi-download me-1"></i> Download
                                    <?php endif; ?>
                                  </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              <?php else: ?>
                                <span class="text-muted small italic">Processing files...</span>
                              <?php endif; ?>
                            <?php elseif($item->product && $item->product->product_type == 'subscription'): ?>
                              
                              <?php if(isset($item->product->custom_attributes['analysis_url'])): ?>
                                <a href="<?php echo e($item->product->custom_attributes['analysis_url']); ?>" target="_blank"
                                  class="btn btn-sm btn-primary rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                  <i class="bi bi-box-arrow-up-right me-1"></i> Access Analysis
                                </a>
                              <?php endif; ?>
                              <?php if(isset($item->product->custom_attributes['billing_cycle'])): ?>
                                <span
                                  class="badge bg-light text-primary border border-primary-subtle rounded-pill fw-normal d-flex align-items-center"
                                  style="font-size: 0.7rem;">
                                  <i class="bi bi-arrow-repeat me-1"></i>
                                  <?php echo e(ucfirst($item->product->custom_attributes['billing_cycle'])); ?>

                                </span>
                              <?php endif; ?>
                            <?php endif; ?>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            <?php if($downloadableItems instanceof \Illuminate\Pagination\LengthAwarePaginator && $downloadableItems->hasPages()): ?>
              <div class="mt-4">
                <?php echo e($downloadableItems->links()); ?>

              </div>
            <?php endif; ?>
          </div>

        <?php elseif($tab == 'following'): ?>
          <div class="account-card">
            <h5 class="section-title">Following Shops</h5>
            <?php if(count($followedSellers) == 0): ?>
              <div class="text-center py-5 text-muted">
                <i class="bi bi-shop fs-1 opacity-25 mb-3 d-block"></i>
                You are not following any shops yet.
              </div>
            <?php else: ?>
              <div class="row g-4">
                <?php $__currentLoopData = $followedSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seller): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border shadow-sm">
                      <div class="card-body text-center">
                        <div
                          class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm"
                          style="width: 80px; height: 80px; font-size: 2rem;">
                          <?php echo e(strtoupper(substr($seller->shop_name, 0, 1))); ?>

                        </div>
                        <h5 class="card-title fw-bold"><?php echo e($seller->shop_name); ?></h5>
                        <p class="text-muted small mb-3">Member since <?php echo e($seller->created_at->format('M Y')); ?></p>
                        <a href="<?php echo e(route('vendor.shop', $seller->id)); ?>" class="btn btn-outline-primary btn-sm w-100">Visit
                          Shop</a>
                      </div>
                    </div>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
              <div class="mt-4">
                <?php echo e($followedSellers->links()); ?>

              </div>
            <?php endif; ?>
          </div>

        <?php elseif($tab == 'profile'): ?>
          <div class="account-card">
            <h5 class="section-title">Profile Settings</h5>
            <form method="POST" action="<?php echo e(route('account.update')); ?>" class="row g-4 mt-1">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PUT'); ?>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Full Name</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                  <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="name"
                    value="<?php echo e(old('name', Auth::user()->name)); ?>" required>
                </div>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                  <input type="email" class="form-control bg-light" value="<?php echo e(Auth::user()->email); ?>" disabled>
                  <span class="input-group-text bg-light text-muted"><i class="bi bi-lock-fill"></i></span>
                </div>
                <div class="form-text">Email address cannot be changed.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Phone Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i class="bi bi-phone"></i></span>
                  <input type="text" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="phone"
                    value="<?php echo e(old('phone', Auth::user()->phone)); ?>">
                </div>
                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-12 pt-2">
                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Save Changes</button>
              </div>
            </form>
          </div>

        <?php elseif($tab == 'password'): ?>
          <div class="account-card">
            <h5 class="section-title">Change Password</h5>
            <form method="POST" action="<?php echo e(route('password.update')); ?>" class="row g-4 mt-1">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PUT'); ?>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Current Password</label>
                <input type="password" class="form-control <?php $__errorArgs = ['old_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="old_password"
                  required placeholder="••••••••">
                <?php $__errorArgs = ['old_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-md-6 d-none d-md-block"></div> <!-- Spacer -->

              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">New Password</label>
                <input type="password" class="form-control <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="new_password"
                  required minlength="8" placeholder="At least 8 characters">
                <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Confirm Password</label>
                <input type="password" class="form-control <?php $__errorArgs = ['repeat_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                  name="repeat_password" required placeholder="Repeat new password">
                <?php $__errorArgs = ['repeat_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="col-12 pt-2">
                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Update Password</button>
              </div>
            </form>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/account.blade.php ENDPATH**/ ?>