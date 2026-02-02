<?php $__env->startSection('content'); ?>
    <div class="chat-container-wrapper">
        <div class="chat-layout <?php echo e(request()->routeIs('user.chat.show') ? 'chat-active' : ''); ?>">
            <!-- Left sidebar (hidden on mobile when chat is active) -->
            <aside class="chat-sidebar d-none d-md-block">
                <?php echo $__env->make('components.user-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </aside>

            <!-- Main chat area -->
            <main class="chat-main">
                <div class="messenger-wrapper d-flex flex-column">
                    <!-- Chat Header -->
                    <div class="messenger-header py-2 px-3 border-bottom d-flex justify-content-between align-items-center bg-white sticky-top">
                        <div class="d-flex align-items-center">
                            <a href="<?php echo e(route('user.chat.index')); ?>" class="btn btn-link link-dark p-2 d-md-none me-2">
                                <i class="bi bi-chevron-left fs-5"></i>
                            </a>
                            <div class="messenger-avatar me-2">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                    style="width: 40px; height: 40px; font-size: 14px;">
                                    <?php echo e(strtoupper(substr($conversation->seller->shop_name ?? 'S', 0, 1))); ?>

                                </div>
                            </div>
                            <div class="messenger-info overflow-hidden">
                                <h6 class="mb-0 fw-bold text-truncate" style="font-size: 0.95rem;"><?php echo e($conversation->seller->shop_name ?? 'Seller'); ?></h6>
                                <div class="d-flex align-items-center">
                                    <span class="online-indicator me-1"></span>
                                    <small class="text-muted" style="font-size: 0.75rem;">Active now</small>
                                </div>
                            </div>
                        </div>
                        <?php if($conversation->product): ?>
                            <div class="messenger-product d-flex align-items-center gap-2">
                                <div class="text-end d-none d-sm-block">
                                    <div class="small fw-bold text-truncate" style="max-width: 120px; font-size: 0.8rem;"><?php echo e($conversation->product->name); ?></div>
                                    <div class="text-primary fw-bold" style="font-size: 0.75rem;"><?php echo e($currentCurrency ?? '$'); ?><?php echo e(number_format($conversation->product->final_price, 2)); ?></div>
                                </div>
                                <img src="<?php echo e($conversation->product->mainImage); ?>" class="rounded" style="width: 36px; height: 36px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Messages -->
                    <div class="messenger-body flex-grow-1 p-3 overflow-auto" id="chatWindow">
                        <div class="d-flex flex-column gap-2">
                            <?php $lastDate = null; ?>
                            <?php $__currentLoopData = $conversation->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php 
                                    $currentDate = $message->created_at->format('M j, Y');
                                    $showDate = ($lastDate !== $currentDate);
                                    $lastDate = $currentDate;
                                ?>

                                <?php if($showDate): ?>
                                    <div class="text-center my-3">
                                        <span class="badge bg-light text-muted fw-normal" style="font-size: 0.7rem;"><?php echo e($currentDate); ?></span>
                                    </div>
                                <?php endif; ?>

                                <div class="message-row d-flex <?php echo e($message->sender_role == 'user' ? 'justify-content-end' : 'justify-content-start'); ?> mb-1">
                                    <div class="message-content <?php echo e($message->sender_role == 'user' ? 'user-content' : 'seller-content'); ?>">
                                        <?php if($message->sender_role != 'user'): ?>
                                            <!-- Seller Avatar in Row (Optional) -->
                                        <?php endif; ?>
                                        <div class="bubble-wrapper">
                                            <div class="messenger-bubble <?php echo e($message->sender_role == 'user' ? 'bg-primary text-white user-bubble' : 'bg-light text-dark seller-bubble'); ?>">
                                                <?php echo e($message->message); ?>

                                            </div>
                                            <div class="message-meta d-flex <?php echo e($message->sender_role == 'user' ? 'justify-content-end' : 'justify-content-start'); ?> px-1 mt-1">
                                                <small class="text-muted" style="font-size: 0.65rem;">
                                                    <?php echo e($message->created_at->format('h:i A')); ?>

                                                    <?php if($message->sender_role == 'user'): ?>
                                                        <i class="bi bi-check2<?php echo e($message->is_read ? '-all text-primary' : ''); ?> ms-1"></i>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Chat Input -->
                    <div class="messenger-footer bg-white p-3 border-top">
                        <form action="<?php echo e(route('user.chat.send', $conversation->id)); ?>" method="POST" id="chatForm">
                            <?php echo csrf_field(); ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="input-wrapper flex-grow-1 position-relative">
                                    <input type="text" name="message" class="form-control messenger-input" 
                                        placeholder="Aa" required autocomplete="off">
                                </div>
                                <button class="btn btn-primary d-flex align-items-center justify-content-center rounded-circle" 
                                    type="submit" style="width: 40px; height: 40px; padding: 0;">
                                    <i class="bi bi-send-fill" style="margin-left: 2px;"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <style>
        .chat-container-wrapper {
            background-color: #f0f2f5;
            min-height: calc(100vh - 100px);
            display: flex;
            align-items: stretch;
        }

        .chat-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .chat-sidebar {
            border-right: 1px solid #e5e5e5;
            background: #fff;
            padding: 1rem;
            overflow-y: auto;
        }

        .chat-main {
            display: flex;
            flex-direction: column;
            background: #fff;
            height: calc(100vh - 100px);
            min-height: 500px;
            position: relative;
        }

        .messenger-wrapper {
            height: 100%;
        }

        .messenger-header {
            z-index: 10;
        }

        .online-indicator {
            width: 8px;
            height: 8px;
            background-color: #31a24c;
            border-radius: 50%;
            display: inline-block;
        }

        .messenger-body {
            background-color: #fff;
            scrollbar-width: thin;
        }

        .messenger-bubble {
            padding: 8px 14px;
            border-radius: 18px;
            font-size: 0.93rem;
            line-height: 1.4;
            max-width: fit-content;
            word-break: break-word;
        }

        .user-bubble {
            border-bottom-right-radius: 4px;
        }

        .seller-bubble {
            border-bottom-left-radius: 4px;
            background-color: #f0f2f5 !important;
        }

        .message-content {
            max-width: 80%;
        }

        .user-content {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .seller-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .messenger-input {
            background-color: #f0f2f5;
            border: none;
            border-radius: 20px;
            padding: 10px 20px;
            font-size: 0.95rem;
        }

        .messenger-input:focus {
            box-shadow: none;
            background-color: #e4e6eb;
        }

        .messenger-footer {
            padding-bottom: 2rem !important; /* "Keep button littlebit down" */
        }

        @media (max-width: 991px) {
            .chat-layout {
                grid-template-columns: 1fr;
            }
            .chat-sidebar {
                display: none !important;
            }
            .chat-container-wrapper {
                min-height: calc(100vh - 60px);
            }
            .chat-main {
                height: calc(100vh - 60px);
            }
        }

        #chatWindow::-webkit-scrollbar {
            width: 6px;
        }
        #chatWindow::-webkit-scrollbar-thumb {
            background: #bcc0c4;
            border-radius: 10px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var chatWindow = document.getElementById('chatWindow');
            chatWindow.scrollTop = chatWindow.scrollHeight;

            // Auto-focus input
            document.querySelector('.messenger-input').focus();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/user/chat/show.blade.php ENDPATH**/ ?>