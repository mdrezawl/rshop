<?php $__env->startSection('admin-title', 'Dashboard'); ?>

<?php $__env->startSection('admin-content'); ?>
    <div class="row g-4 mb-4">
        <!-- Total Sales -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($totalSales, 0)); ?></div>
                        <div class="stat-label">Total Sales</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    <i class="fas fa-arrow-up text-success"></i>
                    <span class="text-success">12%</span> from last month
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo e($totalOrders); ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    <span class="text-muted">Total processed orders</span>
                </div>
            </div>
        </div>

        <!-- Active Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo e($activeOrders); ?></div>
                        <div class="stat-label">Active Orders</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="fas fa-spinner"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    Processing & Pending
                </div>
            </div>
        </div>

        <!-- Real Visitors -->
        <div class="col-md-6 col-xl-3">
            <a href="<?php echo e(route('admin.analytics')); ?>" class="text-decoration-none">
                <div class="stat-card h-100 transition-hover">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-value"><?php echo e(number_format($visitors)); ?></div>
                            <div class="stat-label">Total Visits</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small d-flex align-items-center">
                        <span>Click for detailed analytics</span>
                        <i class="fas fa-arrow-right ms-2 small"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Pending Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning-subtle text-warning rounded-circle p-3 me-3">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold"><?php echo e($pendingOrders); ?></h5>
                        <div class="text-muted small">Pending Orders</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancelled Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle p-3 me-3">
                        <i class="fas fa-times-circle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold"><?php echo e($cancelledOrders); ?></h5>
                        <div class="text-muted small">Cancelled Orders</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Sellers -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-store fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold"><?php echo e($totalSellers); ?></h5>
                        <div class="text-muted small">Total Sellers</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sellers Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-secondary-subtle text-secondary rounded-circle p-3 me-3">
                        <i class="fas fa-file-invoice fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold"><?php echo e($sellerOrders); ?></h5>
                        <div class="text-muted small">Seller Orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seller Stats Row -->
    <h6 class="mb-3 text-muted fw-bold text-uppercase small">Seller Statistics</h6>
    <div class="row g-4 mb-4">
        <!-- Total Seller Sales -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-primary">
                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($totalSellerSales, 0)); ?></div>
                        <div class="stat-label">Total Seller Sales</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Earnings from Sellers -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-success">
                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($totalSellerEarnings, 2)); ?></div>
                        <div class="stat-label">Earnings from Sellers</div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    Commission Revenue
                </div>
            </div>
        </div>

        <!-- Total Seller Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-info">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo e(number_format($sellerOrders)); ?></div>
                        <div class="stat-label">Total Seller Orders</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Seller Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo e(number_format($pendingSellerOrders)); ?></div>
                        <div class="stat-label">Pending Seller Orders</div>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    Needs Attention
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i>Sales Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0 fw-bold">Recent Orders</h6>
                    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold">#<?php echo e($order->order_number ?? $order->id); ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                                        style="width: 32px; height: 32px;">
                                                        <i class="fas fa-user text-muted small"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold small"><?php echo e($order->user->name ?? 'Guest'); ?></div>
                                                        <div class="small text-muted" style="font-size: 0.75rem;">
                                                            <?php echo e($order->user->phone ?? ''); ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold">
                                                <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($order->total_price, 2)); ?>

                                            </td>
                                            <td>
                                    <?php
                                        $statusClass = match ($order->order_status) {
                                            'completed', 'delivered' => 'success',
                                            'pending' => 'warning',
                                            'cancelled' => 'danger',
                                            'processing' => 'info',
                                            default => 'secondary'
                                        };
                                    ?>
                                                <span
                                                    class="badge bg-<?php echo e($statusClass); ?>-subtle text-<?php echo e($statusClass); ?> border border-<?php echo e($statusClass); ?>-subtle rounded-pill px-3">
                                                    <?php echo e(ucfirst($order->order_status)); ?>

                                                </span>
                                            </td>
                                            <td class="text-muted small"><?php echo e($order->created_at->format('M d, Y')); ?></td>
                                            <td class="text-end pe-4">
                                                <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>"
                                                    class="btn btn-sm btn-light text-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No recent orders</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Top Selling Products</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item d-flex align-items-center px-4 py-3 border-bottom-0">
                                <?php if($product->image): ?>
                                    <img src="<?php echo e(Str::startsWith($product->image, ['http', 'https']) ? $product->image : asset('uploads/' . $product->image)); ?>"
                                        alt="" style="width: 50px; height: 50px; object-fit: cover;" class="rounded me-3 border">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3 border"
                                        style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-semibold text-truncate"><?php echo e($product->name); ?></div>
                                    <div class="small text-muted d-flex align-items-center mt-1">
                                        <span
                                            class="badge bg-success-subtle text-success me-2"><?php echo e($product->order_items_count); ?>

                                            sold</span>
                                        <span
                                            class="text-secondary"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($product->price, 0)); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center text-muted py-4">
                                No products yet
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 text-center pb-3">
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="text-decoration-none small fw-bold">View All
                        Products <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Active User Carts & Most Viewed -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-shopping-cart me-2"></i>Live Cart Activity</h6>
                    <span class="badge bg-primary-subtle text-primary"><?php echo e($cartActivity->count()); ?> active</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">User Info</th>
                                    <th>Cart Items</th>
                                    <th>Potential Value</th>
                                    <th>Last Updated</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $cartActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="fas fa-<?php echo e($cart->user ? 'user' : 'user-secret'); ?> text-muted"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold"><?php echo e($cart->user->name ?? 'Guest User'); ?></div>
                                                    <div class="small text-muted" style="font-size: 0.75rem;">
                                                        <?php echo e($cart->user->email ?? 'ID: ' . Str::limit($cart->guest_token, 8)); ?>

                                                    </div>
                                                    <?php if($cart->user && $cart->user->phone): ?>
                                                        <div class="small text-muted" style="font-size: 0.75rem;"><i
                                                                class="fas fa-phone me-1"></i><?php echo e($cart->user->phone); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php $__currentLoopData = $cart->items->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="position-relative"
                                                        title="<?php echo e($item->product->name ?? 'Unknown Product'); ?> (x<?php echo e($item->quantity); ?>)"
                                                        data-bs-toggle="tooltip">
                                                        <?php if($item->product && $item->product->image): ?>
                                                            <img src="<?php echo e(Str::startsWith($item->product->image, ['http', 'https']) ? $item->product->image : asset('uploads/' . $item->product->image)); ?>"
                                                                class="rounded border"
                                                                style="width: 40px; height: 40px; object-fit: cover;">
                                                        <?php else: ?>
                                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                                                                style="width: 40px; height: 40px;">
                                                                <i class="fas fa-box text-muted small"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                        <span
                                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark border border-white p-0 d-flex align-items-center justify-content-center"
                                                            style="width: 16px; height: 16px; font-size: 0.6rem;">
                                                            <?php echo e($item->quantity); ?>

                                                        </span>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($cart->items->count() > 4): ?>
                                                    <div class="bg-light rounded border d-flex align-items-center justify-content-center small text-muted fw-bold"
                                                        style="width: 40px; height: 40px;">
                                                        +<?php echo e($cart->items->count() - 4); ?>

                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">
                                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($cart->total_price, 2)); ?>

                                        </td>
                                        <td class="text-muted small">
                                            <?php echo e($cart->updated_at->diffForHumans()); ?>

                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if($cart->user): ?>
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#userModal<?php echo e($cart->id); ?>" title="View User Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-secondary" disabled title="Guest User">
                                                    <i class="fas fa-eye-slash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No active carts at the moment</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Most Viewed Products -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Most Viewed</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $mostViewedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $viewedProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item d-flex align-items-center px-4 py-3 border-bottom-0">
                                <?php if($viewedProduct->image): ?>
                                    <img src="<?php echo e(Str::startsWith($viewedProduct->image, ['http', 'https']) ? $viewedProduct->image : asset('uploads/' . $viewedProduct->image)); ?>"
                                        style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-3 border">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3 border"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-eye text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-semibold text-truncate"><?php echo e($viewedProduct->name); ?></div>
                                    <div class="small text-muted d-flex align-items-center mt-1">
                                        <span class="badge bg-info-subtle text-info">
                                            <i class="fas fa-eye me-1"></i><?php echo e(number_format($viewedProduct->views)); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center text-muted py-4">No views yet</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modals -->
    <?php $__currentLoopData = $cartActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($cart->user): ?>
            <div class="modal fade text-start" id="userModal<?php echo e($cart->id); ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold">Customer Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 80px; height: 80px;">
                                    <i class="fas fa-user fa-3x"></i>
                                </div>
                                <h5 class="fw-bold mb-1"><?php echo e($cart->user->name); ?></h5>
                                <p class="text-muted small mb-0">Customer ID: #<?php echo e($cart->user->id); ?></p>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <div class="small text-muted mb-1">Email</div>
                                        <div class="fw-semibold text-break" style="font-size: 0.9rem;"><?php echo e($cart->user->email); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <div class="small text-muted mb-1">Phone</div>
                                        <div class="fw-semibold"><?php echo e($cart->user->phone ?? 'N/A'); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h5 mb-0 fw-bold text-primary"><?php echo e($cart->user->orders_count); ?></div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Total Orders</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h5 mb-0 fw-bold text-success"><?php echo e($cart->user->completed_orders_count); ?></div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Received</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h5 mb-0 fw-bold text-danger"><?php echo e($cart->user->cancelled_orders_count); ?></div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Cancelled</small>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-grid">
                                <a href="<?php echo e(route('admin.users.show', $cart->user->id)); ?>" class="btn btn-outline-primary btn-sm">
                                    View Full Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('admin-scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesData = <?php echo json_encode($sales, 15, 512) ?>;
            const dates = <?php echo json_encode($dates, 15, 512) ?>;

            // Gradient for chart
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
            gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Daily Sales (' + <?php echo json_encode($currentCurrency ?? '$', 15, 512) ?> + ')',
                        data: salesData,
                        borderColor: '#3b82f6',
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#3b82f6',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255, 255, 255, 0.9)',
                            titleColor: '#1f2937',
                            bodyColor: '#1f2937',
                            borderColor: '#e5e7eb',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false,
                            },
                            ticks: {
                                font: {
                                    size: 11
                                },
                                callback: function (value) {
                                    return '$' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>