<?php $__env->startSection('title', 'Order Success — ' . config('app.name')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="mb-4">
                    <div class="display-1 text-success mb-3">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Thank you for your order!</h2>
                    <p class="text-muted lead">Your order has been placed successfully. Your order number is
                        <strong>#<?php echo e($order->order_number); ?></strong>.
                    </p>
                </div>

                <div class="card shadow-sm border-0 mb-4 overflow-hidden">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <?php if($item->product && $item->product->mainImage): ?>
                                                        <img src="<?php echo e($item->product->mainImage); ?>" alt="<?php echo e($item->name); ?>"
                                                            class="rounded me-3"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="fw-medium"><?php echo e($item->name); ?></div>
                                                        <?php if($item->sku): ?>
                                                            <small class="text-muted">SKU: <?php echo e($item->sku); ?></small>
                                                        <?php endif; ?>

                                                        <?php if(in_array($order->order_status, ['delivered', 'completed']) && $item->product && $item->product->product_type == 'digital' && $item->product->files->count() > 0): ?>
                                                            <div class="mt-2 text-start">
                                                                <div class="d-flex flex-wrap gap-2">
                                                                    <?php $__currentLoopData = $item->product->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <a href="<?php echo e($file->file_path); ?>" target="_blank"
                                                                            class="btn btn-success btn-sm rounded-pill px-2 py-0"
                                                                            style="font-size: 0.7rem;">
                                                                            <?php if($file->file_type == 'link'): ?>
                                                                                <i class="bi bi-link-45deg"></i> Link
                                                                            <?php else: ?>
                                                                                <i class="bi bi-download"></i> <?php echo e($file->file_name); ?>

                                                                            <?php endif; ?>
                                                                        </a>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>

                                                        
                                                        <?php if(in_array($order->order_status, ['delivered', 'completed']) && $item->product && $item->product->product_type == 'subscription'): ?>
                                                            <div class="mt-2 text-start">
                                                                <?php if(isset($item->product->custom_attributes['billing_cycle'])): ?>
                                                                    <div class="badge bg-soft-primary text-primary border border-primary-subtle rounded-pill px-2 py-0 mb-1"
                                                                        style="font-size: 0.65rem;">
                                                                        <?php echo e(ucfirst($item->product->custom_attributes['billing_cycle'])); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                                <?php if(isset($item->product->custom_attributes['analysis_url'])): ?>
                                                                    <div class="d-block mb-1">
                                                                        <a href="<?php echo e($item->product->custom_attributes['analysis_url']); ?>"
                                                                            target="_blank"
                                                                            class="btn btn-primary btn-sm rounded-pill px-2 py-0"
                                                                            style="font-size: 0.7rem;">
                                                                            <i class="bi bi-box-arrow-up-right me-1"></i> Analysis Tool
                                                                        </a>
                                                                    </div>
                                                                <?php endif; ?>

                                                                <?php if(isset($item->product->custom_attributes['plan_features'])): ?>
                                                                    <div class="mt-1 small">
                                                                        <?php $__currentLoopData = array_slice(explode(',', $item->product->custom_attributes['plan_features']), 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <div class="text-muted" style="font-size: 0.65rem; line-height: 1.2;">
                                                                                <i class="bi bi-check text-success"></i> <?php echo e(trim($feature)); ?>

                                                                            </div>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle"><?php echo e($item->quantity); ?></td>
                                            <td class="text-end pe-4 align-middle">
                                                <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($item->line_total, 2)); ?>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                                <tfoot class="bg-light border-top">
                                    <tr>
                                        <td colspan="2" class="ps-4 py-2">Subtotal</td>
                                        <td class="text-end pe-4 py-2">
                                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($order->total_price - $order->shipping_cost + $order->discount_total, 2)); ?>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="ps-4 py-2">Shipping</td>
                                        <td class="text-end pe-4 py-2">
                                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($order->shipping_cost, 2)); ?>

                                        </td>
                                    </tr>
                                    <?php if($order->discount_total > 0): ?>
                                        <tr class="text-danger">
                                            <td colspan="2" class="ps-4 py-2">Discount</td>
                                            <td class="text-end pe-4 py-2">
                                                -<?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($order->discount_total, 2)); ?>

                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr class="fw-bold fs-5">
                                        <td colspan="2" class="ps-4 py-3">Total</td>
                                        <td class="text-end pe-4 py-3 text-primary">
                                            <?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($order->total_price, 2)); ?>

                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row g-4 text-start mb-5">
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <h6 class="fw-bold mb-3">Shipping Address</h6>
                            <?php if($order->shippingAddress): ?>
                                <p class="mb-1 fw-medium"><?php echo e($order->shippingAddress->name); ?></p>
                                <p class="mb-1 text-muted"><?php echo e($order->shippingAddress->line1); ?></p>
                                <p class="mb-1 text-muted"><?php echo e($order->shippingAddress->city); ?>,
                                    <?php echo e($order->shippingAddress->state); ?> <?php echo e($order->shippingAddress->postcode); ?>

                                </p>
                                <p class="mb-0 text-muted">Phone: <?php echo e($order->shippingAddress->phone); ?></p>
                            <?php else: ?>
                                <p class="mb-0 text-muted"><?php echo e($order->delivery_address); ?></p>
                                <?php if($order->phone_number): ?>
                                    <p class="mb-0 text-muted">Phone: <?php echo e($order->phone_number); ?></p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <h6 class="fw-bold mb-3">Payment Info</h6>
                            <p class="mb-1 text-muted"><span class="fw-medium text-dark">Method:</span>
                                <?php echo e(strtoupper($order->payment_method)); ?></p>
                            <p class="mb-1 text-muted"><span class="fw-medium text-dark">Status:</span>
                                <span
                                    class="badge <?php echo e($order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark'); ?>">
                                    <?php echo e(ucfirst($order->payment_status)); ?>

                                </span>
                            </p>
                            <?php if($order->transaction_id): ?>
                                <p class="mb-0 text-muted small"><span class="fw-medium text-dark">Transaction ID:</span>
                                    <?php echo e($order->transaction_id); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-house-door me-2"></i>Back to Home
                    </a>
                    <a href="<?php echo e(route('order.invoice', $order->order_number)); ?>" class="btn btn-outline-primary px-4 py-2">
                        <i class="bi bi-download me-2"></i>Download Invoice
                    </a>
                    <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-outline-info px-4 py-2">
                        <i class="bi bi-list-ul me-2"></i>Order History
                    </a>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-cart me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bi-check-circle-fill {
            font-size: 5rem;
        }

        .card {
            border-radius: 1rem;
        }

        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05rem;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/order-success.blade.php ENDPATH**/ ?>