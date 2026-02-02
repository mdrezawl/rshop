<?php $__env->startSection('content'); ?>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-3">
                <?php echo $__env->make('components.user-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-md-9">
                <div class="card-soft">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-chat-dots me-2 text-primary"></i>My Messages</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if($conversations->count() > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('user.chat.show', $conversation->id)); ?>"
                                        class="list-group-item list-group-item-action py-3 <?php echo e($conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role == 'seller' ? 'bg-light' : ''); ?>">
                                        <div class="d-flex w-100 justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width: 45px; height: 45px;">
                                                        <?php echo e(strtoupper(substr($conversation->seller->shop_name ?? 'S', 0, 1))); ?>

                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-dark">
                                                        <?php echo e($conversation->seller->shop_name ?? 'Seller'); ?>

                                                    </h6>
                                                    <?php if($conversation->product): ?>
                                                        <small class="text-muted d-block mb-1">Product:
                                                            <?php echo e($conversation->product->name); ?></small>
                                                    <?php endif; ?>
                                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 300px;">
                                                        <?php echo e($conversation->latestMessage->message ?? 'No messages yet'); ?>

                                                    </p>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <small
                                                    class="text-muted d-block"><?php echo e($conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : ''); ?></small>
                                                <?php if($conversation->latestMessage && !$conversation->latestMessage->is_read && $conversation->latestMessage->sender_role == 'seller'): ?>
                                                    <span class="badge bg-primary rounded-pill mt-1">New</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-chat-left-text text-muted" style="font-size: 3rem;"></i>
                                <p class="mt-3 text-muted">You don't have any conversations yet.</p>
                                <a href="<?php echo e(route('home')); ?>" class="btn btn-primary btn-sm px-4 rounded-pill">Shop Now</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .list-group-item {
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
            border-left: 3px solid #3F72AF;
        }

        .list-group-item.bg-light {
            border-left: 3px solid #3F72AF;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/user/chat/index.blade.php ENDPATH**/ ?>