<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'android_version' => $settings['android_min_version'] ?? '1.0.0',
                'ios_version' => $settings['ios_min_version'] ?? '1.0.0',
                'maintenance_mode' => (bool) ($settings['app_maintenance_mode'] ?? false),
                'update_message' => $settings['app_update_message'] ?? 'Please update app.',
                'contact_email' => $settings['site_email'] ?? 'support@example.com',
                'currency' => $settings['currency_symbol'] ?? '$',
                // Add more global config here
            ]
        ]);
    }
}
