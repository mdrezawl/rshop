<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

class SettingsController extends Controller
{
    public function edit()
    {
        $settings = Setting::getInstance();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        \Log::info('Settings update started.');
        \Log::info('Request data:', $request->except(['logo_base64', 'logo'])); // Don't log huge base64 string
        if ($request->hasFile('logo'))
            \Log::info('Has logo file.');
        if ($request->filled('logo_base64'))
            \Log::info('Has logo base64.');

        $request->validate([
            'company_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'facebook_pixel_id' => 'nullable|string|max:255',
            'ga_property_id' => 'nullable|string|max:255',
            'ga_service_account_json' => 'nullable|string',
            'currency_symbol' => 'required|string|max:10',
            'currency_code' => 'required|string|max:10',
            'global_commission_enabled' => 'nullable',
            'default_commission_rate' => 'nullable|numeric|min:0|max:100',
            'android_min_version' => 'nullable|string',
            'ios_min_version' => 'nullable|string',
            'app_maintenance_mode' => 'nullable',
        ]);

        $settings = Setting::getInstance();
        $data = $request->except(['logo', 'logo_base64']);
        $data['global_commission_enabled'] = $request->has('global_commission_enabled');
        $data['app_maintenance_mode'] = $request->has('app_maintenance_mode');

        // Handle logo upload
        // Handle logo upload (Base64 from cropper or Standard File)
        if ($request->filled('logo_base64')) {
            try {
                \Log::info('Processing base64 logo...');
                // Handle Base64 Cropped Image
                $image_parts = explode(";base64,", $request->input('logo_base64'));

                if (count($image_parts) == 2) {
                    $image_type_aux = explode("image/", $image_parts[0]);
                    $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'png';
                    $image_base64 = base64_decode($image_parts[1]);

                    // unique name
                    $filename = 'logo_' . time() . '.' . $image_type;
                    $dbPath = 'logos/' . $filename; // Relative path for public disk

                    // Make sure we delete old one
                    if ($settings->logo && Storage::disk('public')->exists($settings->logo)) {
                        Storage::disk('public')->delete($settings->logo);
                    }

                    Storage::disk('public')->put($dbPath, $image_base64);
                    $data['logo'] = $dbPath;
                    \Log::info('Base64 logo saved to: ' . $dbPath);
                } else {
                    \Log::warning('Base64 image format invalid.');
                }
            } catch (\Exception $e) {
                \Log::error('Settings update - Base64 error: ' . $e->getMessage());
                // Return with error if base64 processing fails
                return back()->with('error', 'Failed to process logo image. Please try again or use standard upload.');
            }

        } elseif ($request->hasFile('logo')) {
            \Log::info('Processing standard file upload...');
            // Standard File Upload Fallback
            if ($settings->logo && Storage::disk('public')->exists($settings->logo)) {
                Storage::disk('public')->delete($settings->logo);
            }

            $logoPath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $logoPath;
            \Log::info('File logo saved to: ' . $logoPath);
        }

        $settings->update($data);
        \Log::info('Settings updated successfully.');

        return back()->with('success', 'Settings updated successfully!');
    }

    public function removeLogo()
    {
        try {
            \Log::info('Attempting to remove logo.');
            $settings = Setting::getInstance();
            \Log::info('Current logo setting: ' . ($settings->logo ?? 'null'));

            if ($settings->logo && Storage::disk('public')->exists($settings->logo)) {
                \Log::info('File exists on disk, deleting...');
                Storage::disk('public')->delete($settings->logo);
            } else {
                \Log::info('File does not exist on disk or setting is null.');
            }
        } catch (\Exception $e) {
            // Log error but continue to clear DB setting
            \Log::error('Error removing logo file: ' . $e->getMessage());
        }

        try {
            $settings = Setting::getInstance(); // Re-fetch to be safe
            $settings->update(['logo' => null]);
            \Log::info('Database updated: Logo set to null.');

            return back()->with('success', 'Logo removed successfully!');
        } catch (\Exception $e) {
            \Log::error('Error updating settings DB: ' . $e->getMessage());
            return back()->with('error', 'Error removing logo: ' . $e->getMessage());
        }
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        Artisan::call('optimize:clear');

        return back()->with('success', 'System cache cleared successfully!');
    }

    public function mailSettings()
    {
        $settings = Setting::getInstance();

        return view('admin.settings.mail', compact('settings'));
    }

    public function updateMailSettings(Request $request)
    {
        $request->validate([
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|integer',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
            'mail_incoming_host' => 'nullable|string',
            'mail_incoming_port' => 'nullable|string',
            'mail_incoming_type' => 'nullable|string|in:imap,pop3',
            'mail_incoming_encryption' => 'nullable|string',
        ]);

        $settings = Setting::getInstance();
        $settings->update($request->only([
            'mail_mailer',
            'mail_host',
            'mail_port',
            'mail_username',
            'mail_password',
            'mail_encryption',
            'mail_from_address',
            'mail_from_name',
            'mail_incoming_host',
            'mail_incoming_port',
            'mail_incoming_type',
            'mail_incoming_encryption'
        ]));

        return back()->with('success', 'Mail settings updated successfully!');
    }

    public function sendTestEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $settings = Setting::getInstance();

        if (!$settings->mail_host) {
            return back()->with('error', 'Please configure and save mail settings first.');
        }

        try {
            // Override Config
            config([
                'mail.default' => $settings->mail_mailer ?? 'smtp',
                'mail.mailers.smtp.host' => $settings->mail_host,
                'mail.mailers.smtp.port' => (int) $settings->mail_port,
                'mail.mailers.smtp.encryption' => $settings->mail_encryption ?: null,
                'mail.mailers.smtp.username' => $settings->mail_username,
                'mail.mailers.smtp.password' => $settings->mail_password,
                'mail.mailers.smtp.timeout' => 10, // 10 second timeout to prevent server hanging
                'mail.from.address' => $settings->mail_from_address,
                'mail.from.name' => $settings->mail_from_name,
            ]);

            // Clear cached mailers to force re-initialization with new config
            Mail::forgetMailers();

            Mail::raw('This is a test email from ' . config('app.name') . ".\n\nIf you are reading this, your email configuration is working correctly!", function ($message) use ($request) {
                $message->to($request->test_email)
                    ->subject('Test Email - ' . config('app.name'));
            });

            return back()->with('success', 'Test email sent successfully to ' . $request->test_email);
        } catch (\Exception $e) {
            \Log::error('Test Email Failed: ' . $e->getMessage());
            $errorMessage = $e->getMessage();

            // Clean up common error messages for user display
            if (str_contains($errorMessage, 'Connection could not be established')) {
                $errorMessage = "Could not connect to the mail server. Please check your Host and Port. (" . $errorMessage . ")";
            } elseif (str_contains($errorMessage, 'Authentication failed')) {
                $errorMessage = "Authentication failed. Please check your Username and Password.";
            }

            return back()->with('error', 'Mail Error: ' . $errorMessage);
        }
    }

    public function footerSettings()
    {
        $settings = Setting::getInstance();

        return view('admin.settings.footer', compact('settings'));
    }

    public function updateFooterSettings(Request $request)
    {
        $request->validate([
            'footer_about_title' => 'nullable|string|max:255',
            'footer_about_description' => 'nullable|string',
            'footer_col1_title' => 'nullable|string|max:255',
            'footer_col1_links' => 'nullable|array',
            'footer_col1_links.*.label' => 'required_with:footer_col1_links|string|max:255',
            'footer_col1_links.*.url' => 'required_with:footer_col1_links|string|max:255',
            'footer_col2_title' => 'nullable|string|max:255',
            'footer_col2_links' => 'nullable|array',
            'footer_col2_links.*.label' => 'required_with:footer_col2_links|string|max:255',
            'footer_col2_links.*.url' => 'required_with:footer_col2_links|string|max:255',
            'footer_newsletter_title' => 'nullable|string|max:255',
            'footer_newsletter_text' => 'nullable|string',
            'footer_copyright_text' => 'nullable|string|max:255',
            'footer_payment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Filter out empty links
        $col1Links = array_filter($request->footer_col1_links ?? [], function ($link) {
            return !empty($link['label']) && !empty($link['url']);
        });

        $col2Links = array_filter($request->footer_col2_links ?? [], function ($link) {
            return !empty($link['label']) && !empty($link['url']);
        });

        $settings = Setting::getInstance();
        $data = [
            'footer_about_title' => $request->footer_about_title,
            'footer_about_description' => $request->footer_about_description,
            'footer_col1_title' => $request->footer_col1_title,
            'footer_col1_links' => array_values($col1Links),
            'footer_col2_title' => $request->footer_col2_title,
            'footer_col2_links' => array_values($col2Links),
            'footer_newsletter_title' => $request->footer_newsletter_title,
            'footer_newsletter_text' => $request->footer_newsletter_text,
            'footer_copyright_text' => $request->footer_copyright_text,
        ];

        if ($request->hasFile('footer_payment_image')) {
            // Delete old image if exists
            if ($settings->footer_payment_image && Storage::disk('public')->exists($settings->footer_payment_image)) {
                Storage::disk('public')->delete($settings->footer_payment_image);
            }
            $data['footer_payment_image'] = $request->file('footer_payment_image')->store('settings', 'public');
        }

        $settings->update($data);

        return back()->with('success', 'Footer settings updated successfully!');
    }

    public function contactSettings()
    {
        $settings = Setting::getInstance();

        return view('admin.settings.contact', compact('settings'));
    }

    public function updateContactSettings(Request $request)
    {
        $request->validate([
            'email' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'working_hours' => 'nullable|string',
            'map_iframe' => 'nullable|string',
        ]);

        $settings = Setting::getInstance();
        $settings->update($request->all());

        return back()->with('success', 'Contact settings updated successfully!');
    }
}
