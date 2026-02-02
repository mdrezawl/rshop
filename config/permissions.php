<?php

// Define which pages each role can access
$PERMISSIONS = [
    'super_admin' => [
        'dashboard', 'sub-admins', 'users', 'sellers', 'products',
        'orders', 'coupons', 'categories', 'settings', 'banners', 'popups',
    ],
    'order_manager' => ['dashboard', 'orders'],
    'product_manager' => ['dashboard', 'products', 'categories'],
    'sub_admin' => [], // Permissions handled dynamically from DB
];
