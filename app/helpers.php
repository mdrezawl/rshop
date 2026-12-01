<?php

use App\Models\Setting;

if (! function_exists('get_setting')) {
    /**
     * Get a setting value by key
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    function get_setting($key, $default = null)
    {
        try {
            $setting = Setting::first();

            return $setting ? ($setting->$key ?? $default) : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }
}

if (! function_exists('get_logo')) {
    /**
     * Get the site logo URL or return "Rshop" text as fallback
     *
     * @return string
     */
    function get_logo()
    {
        try {
            $setting = Setting::first();

            return $setting && $setting->logo ? asset('storage/'.$setting->logo) : null;
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (! function_exists('get_site_name')) {
    /**
     * Get the site name from settings or config
     *
     * @return string
     */
    function get_site_name()
    {
        try {
            $setting = Setting::first();

            return $setting && $setting->company_name ? $setting->company_name : config('app.name', 'Rshop');
        } catch (\Exception $e) {
            return config('app.name', 'Rshop');
        }
    }
}

if (! function_exists('adjust_brightness')) {
    /**
     * Adjust color brightness
     *
     * @param  string  $hex  Original hex color
     * @param  int  $steps  Brightness adjust steps (-255 to 255)
     * @return string
     */
    function adjust_brightness($hex, $steps)
    {
        // Remove # if present
        $hex = str_replace('#', '', $hex);

        if (strlen($hex) == 3) {
            $hex = str_repeat(substr($hex, 0, 1), 2).str_repeat(substr($hex, 1, 1), 2).str_repeat(substr($hex, 2, 1), 2);
        }

        // Convert to RGB
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        // Adjust brightness
        $r = max(0, min(255, $r + $steps));
        $g = max(0, min(255, $g + $steps));
        $b = max(0, min(255, $b + $steps));

        // Convert back to Hex
        return '#'.str_pad(dechex($r), 2, '0', STR_PAD_LEFT).str_pad(dechex($g), 2, '0', STR_PAD_LEFT).str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('is_feature_enabled')) {
    /**
     * Check if a modular feature / plugin is enabled.
     * Enforces the master cascade: when Ecommerce is deactivated, all store-dependent features turn off.
     *
     * @param string $name
     * @param bool $default
     * @return bool
     */
    function is_feature_enabled(string $name, bool $default = false): bool
    {
        try {
            $aliasMap = [
                'Ecommerce' => 'Ecommerce',
                'ecommerce' => 'Ecommerce',
                'ECommerce' => 'Ecommerce',
                'EcommerceCore' => 'Ecommerce',
                'ecommercecore' => 'Ecommerce',
                'e_commerce' => 'Ecommerce',
                'e-commerce' => 'Ecommerce',
                'Cart' => 'Ecommerce',
                'Checkout' => 'Ecommerce',
                'Products' => 'Ecommerce',
                'products' => 'Ecommerce',
                'Orders' => 'Ecommerce',
                'orders' => 'Ecommerce',
                'DeliveryOptions' => 'ShippingMatrix',
                'delivery_options' => 'ShippingMatrix',
                'delivery-options' => 'ShippingMatrix',
                'DeliveryCompany' => 'ShippingMatrix',
                'CourierSystem' => 'ShippingMatrix',
                'courier' => 'ShippingMatrix',
                'Coupons' => 'CouponSystem',
                'Reviews' => 'ProductReviews',
                'Tickets' => 'SupportTickets',
                'Chat' => 'LiveChat',
                'Vendors' => 'MultiVendor',
                'vendor' => 'MultiVendor',
                'vendors' => 'MultiVendor',
                'Subscriptions' => 'Subscription',
                'Deals' => 'FlashSales',
                'deals' => 'FlashSales',
                'FlashDeals' => 'FlashSales',
                'Compare' => 'ProductCompare',
                'compare' => 'ProductCompare',
                'CompareSystem' => 'ProductCompare',
                'ProductComparison' => 'ProductCompare',
                'UserAuth' => 'UserAuth',
                'userauth' => 'UserAuth',
                'user_auth' => 'UserAuth',
                'user-auth' => 'UserAuth',
                'UserRegistration' => 'UserAuth',
                'user_registration' => 'UserAuth',
                'UserLogin' => 'UserAuth',
                'user_login' => 'UserAuth',
                'CustomerAuth' => 'UserAuth',
                'customer_auth' => 'UserAuth',
                'login' => 'UserAuth',
                'register' => 'UserAuth',
            ];

            $lookupName = $aliasMap[$name] ?? $name;

            // Helper to check master Ecommerce status
            $checkEcommerceMaster = function() {
                $statusesFile = base_path('modules_statuses.json');
                $statuses = null;
                if (file_exists($statusesFile)) {
                    $statuses = json_decode(file_get_contents($statusesFile), true);
                    if (is_array($statuses)) {
                        if (array_key_exists('Ecommerce', $statuses)) {
                            return (bool) $statuses['Ecommerce'];
                        }
                        if (array_key_exists('EcommerceCore', $statuses)) {
                            return (bool) $statuses['EcommerceCore'];
                        }
                    }
                }
                if (class_exists(\Nwidart\Modules\Facades\Module::class)) {
                    $mod = \Nwidart\Modules\Facades\Module::find('Ecommerce') ?? \Nwidart\Modules\Facades\Module::find('EcommerceCore');
                    if ($mod) {
                        return $mod->isEnabled();
                    }
                }
                if (is_array($statuses)) {
                    return false;
                }
                return true;
            };

            // E-Commerce dependent features: forced to false if master Ecommerce is off!
            $ecommerceDependent = [
                'Ecommerce',
                'EcommerceCore',
                'MultiVendor',
                'Subscription',
                'CouponSystem',
                'FlashSales',
                'ShippingMatrix',
                'ProductReviews',
                'ProductCompare',
                'WishlistSystem',
                'ProductVariants',
                'CustomerWallet',
                'OrderTracking',
                'Products',
                'Orders',
                'Cart',
                'Checkout',
            ];

            // If checking master Ecommerce itself
            if ($lookupName === 'Ecommerce' || $lookupName === 'EcommerceCore') {
                return $checkEcommerceMaster();
            }

            // If master Ecommerce is disabled, shut down all dependent e-commerce features
            if (in_array($lookupName, $ecommerceDependent, true)) {
                if (!$checkEcommerceMaster()) {
                    return false;
                }
            }

            // Check modules_statuses.json directly first for disk accuracy
            $statusesFile = base_path('modules_statuses.json');
            if (file_exists($statusesFile)) {
                $statuses = json_decode(file_get_contents($statusesFile), true);
                if (is_array($statuses) && array_key_exists($lookupName, $statuses)) {
                    if (!$statuses[$lookupName]) {
                        return false;
                    }
                }
            }

            if (class_exists(\Nwidart\Modules\Facades\Module::class)) {
                $module = \Nwidart\Modules\Facades\Module::find($lookupName);
                if ($module) {
                    return $module->isEnabled();
                }

                if (isset($statuses) && is_array($statuses) && array_key_exists($lookupName, $statuses)) {
                    return (bool) $statuses[$lookupName];
                }

                return false;
            }
            return $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
