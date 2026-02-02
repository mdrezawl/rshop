<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::getInstance();

        return response()->json([
            'success' => true,
            'data' => [
                'android_version' => $settings->android_min_version ?? '1.0.0',
                'ios_version' => $settings->ios_min_version ?? '1.0.0',
                'maintenance_mode' => (bool) $settings->app_maintenance_mode,
                'update_message' => 'Please update your app to the latest version.',
                'contact_email' => $settings->email ?? 'support@example.com',
                'currency' => $settings->currency_symbol ?? '$',
            ]
        ]);
    }
}
