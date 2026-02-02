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
     * Get the site logo URL or return "Rubbyn" text as fallback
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

            return $setting && $setting->company_name ? $setting->company_name : config('app.name', 'Rubbyn');
        } catch (\Exception $e) {
            return config('app.name', 'Rubbyn');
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
