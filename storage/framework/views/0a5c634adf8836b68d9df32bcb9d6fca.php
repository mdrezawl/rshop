<div class="user-sidebar-card">
    <div class="user-profile-header">
        <div class="user-avatar">
            <span class="avatar-initials"><?php echo e(substr(Auth::user()->name ?: 'U', 0, 1)); ?></span>
        </div>
        <div class="user-info">
            <h6 class="user-name"><?php echo e(Auth::user()->name ?: 'Valued Customer'); ?></h6>
            <span class="user-email text-muted"><?php echo e(Auth::user()->email); ?></span>
        </div>
    </div>

    <div class="user-nav-menu">
        <?php $currentTab = $tab ?? ''; ?>

        <a class="nav-item <?php echo e($currentTab == 'dashboard' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=dashboard">
            <span class="nav-icon"><i class="bi bi-grid"></i></span>
            <span class="nav-text">Dashboard</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e($currentTab == 'orders' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=orders">
            <span class="nav-icon"><i class="bi bi-bag"></i></span>
            <span class="nav-text">My Orders</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e($currentTab == 'downloads' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=downloads">
            <span class="nav-icon"><i class="bi bi-cloud-download"></i></span>
            <span class="nav-text">My Downloads</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e($currentTab == 'addresses' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=addresses">
            <span class="nav-icon"><i class="bi bi-geo-alt"></i></span>
            <span class="nav-text">Addresses</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e($currentTab == 'wishlist' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=wishlist">
            <span class="nav-icon"><i class="bi bi-heart"></i></span>
            <span class="nav-text">Wishlist</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e($currentTab == 'following' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=following">
            <span class="nav-icon"><i class="bi bi-shop"></i></span>
            <span class="nav-text">Following</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e(request()->routeIs('user.chat.*') ? 'active' : ''); ?>"
            href="<?php echo e(route('user.chat.index')); ?>">
            <span class="nav-icon"><i class="bi bi-chat-dots"></i></span>
            <span class="nav-text">Messages</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <li class="nav-divider"></li>

        <a class="nav-item <?php echo e($currentTab == 'profile' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=profile">
            <span class="nav-icon"><i class="bi bi-person-gear"></i></span>
            <span class="nav-text">Profile Settings</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item <?php echo e($currentTab == 'password' ? 'active' : ''); ?>"
            href="<?php echo e(route('account.index')); ?>?tab=password">
            <span class="nav-icon"><i class="bi bi-shield-lock"></i></span>
            <span class="nav-text">Change Password</span>
            <i class="bi bi-chevron-right ms-auto nav-arrow"></i>
        </a>

        <a class="nav-item text-danger mt-2 nav-logout" href="<?php echo e(route('logout')); ?>"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>
            <span class="nav-text">Log Out</span>
        </a>

        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
            <?php echo csrf_field(); ?>
        </form>
    </div>
</div>

<style>
    .user-sidebar-card {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        padding: var(--spacing-md);
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 100px;
        transition: all var(--transition-normal);
    }

    .user-profile-header {
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
        padding-bottom: var(--spacing-md);
        margin-bottom: var(--spacing-md);
        border-bottom: 1px solid var(--light-gray);
    }

    .user-avatar {
        width: 48px;
        height: 48px;
        background: var(--primary-blue);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .user-info {
        overflow: hidden;
        min-width: 0;
    }

    .user-name {
        margin: 0;
        font-weight: 600;
        color: var(--primary-dark);
        font-size: 0.95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-email {
        display: block;
        font-size: 0.75rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-nav-menu {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .nav-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        border-radius: var(--radius-md);
        color: var(--text-muted);
        text-decoration: none;
        transition: all var(--transition-fast);
        font-weight: 500;
        font-size: 0.9rem;
    }

    .nav-item:hover {
        background: var(--bg-primary);
        color: var(--primary-blue);
    }

    .nav-item.active {
        background: var(--primary-blue);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .nav-item.active .nav-icon {
        color: white;
    }

    .nav-icon {
        margin-right: 0.75rem;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        transition: color var(--transition-fast);
    }

    .nav-arrow {
        font-size: 0.75rem;
        opacity: 0;
        transition: opacity var(--transition-fast);
        margin-left: auto;
    }

    .nav-item:hover .nav-arrow,
    .nav-item.active .nav-arrow {
        opacity: 1;
    }

    .nav-divider {
        height: 1px;
        background: var(--light-gray);
        margin: 0.5rem 0;
        list-style: none;
    }

    /* Responsive Optimizataions */
    @media (max-width: 991px) {
        .user-sidebar-card {
            position: static;
            margin-bottom: var(--spacing-lg);
            padding: var(--spacing-sm);
            border-radius: var(--radius-lg);
        }

        .user-nav-menu {
            flex-direction: row;
            overflow-x: auto;
            overflow-y: hidden;
            gap: 0.75rem;
            padding-bottom: 4px;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            /* Firefox */
        }

        .user-nav-menu::-webkit-scrollbar {
            display: none;
            /* Chrome/Safari/Webkit */
        }

        .nav-item {
            white-space: nowrap;
            flex-shrink: 0;
            border: 1px solid var(--light-gray);
            padding: 0.5rem 1rem;
            margin-right: 0;
            background: var(--bg-primary);
        }

        .nav-item.active {
            border-color: var(--primary-blue);
        }

        .nav-arrow {
            display: none;
        }

        .nav-divider {
            display: none;
        }

        .nav-logout {
            margin-top: 0 !important;
            color: var(--danger) !important;
            border-color: rgba(239, 68, 68, 0.2);
        }

        .user-profile-header {
            margin-bottom: var(--spacing-sm);
            padding-bottom: var(--spacing-sm);
        }
    }
</style><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/components/user-sidebar.blade.php ENDPATH**/ ?>