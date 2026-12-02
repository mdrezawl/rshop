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
        $request->validate([
            'company_name' => $request->has('company_name') ? 'required|string|max:255' : 'nullable',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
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
            'currency_symbol' => $request->has('currency_symbol') ? 'required|string|max:10' : 'nullable',
            'currency_code' => $request->has('currency_code') ? 'required|string|max:10' : 'nullable',
            'global_commission_enabled' => 'nullable',
            'default_commission_rate' => 'nullable|numeric|min:0|max:100',
            'android_min_version' => 'nullable|string',
            'ios_min_version' => 'nullable|string',
            'app_maintenance_mode' => 'nullable',
        ]);

        $settings = Setting::getInstance();
        $data = $request->except(['logo', 'logo_base64', '_token', '_method']);
        $data['global_commission_enabled'] = $request->has('global_commission_enabled');
        $data['app_maintenance_mode'] = $request->has('app_maintenance_mode');

        // Handle logo upload
        if ($request->filled('logo_base64')) {
            try {
                $image_parts = explode(";base64,", $request->input('logo_base64'));
                if (count($image_parts) == 2) {
                    $image_type_aux = explode("image/", $image_parts[0]);
                    $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'png';
                    $image_base64 = base64_decode($image_parts[1]);
                    $filename = 'logo_' . time() . '.' . $image_type;
                    $dbPath = 'logos/' . $filename;

                    if ($settings->logo && Storage::disk('public')->exists($settings->logo)) {
                        Storage::disk('public')->delete($settings->logo);
                    }

                    Storage::disk('public')->put($dbPath, $image_base64);
                    $data['logo'] = $dbPath;
                }
            } catch (\Exception $e) {
                \Log::error('Settings update - Base64 error: ' . $e->getMessage());
            }
        } elseif ($request->hasFile('logo')) {
            if ($settings->logo && Storage::disk('public')->exists($settings->logo)) {
                Storage::disk('public')->delete($settings->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $settings->update($data);

        return back()->with('success', 'Settings updated successfully!');
    }

    public function headerSettings()
    {
        $settings = Setting::getInstance();
        return view('admin.settings.header', compact('settings'));
    }

    public function updateHeaderSettings(Request $request)
    {
        $request->validate([
            'header_top_strip_text' => 'nullable|string|max:255',
            'header_top_strip_url' => 'nullable|string|max:255',
            'header_sticky' => 'nullable|boolean',
            'header_menu_json' => 'nullable|array',
        ]);

        $settings = Setting::getInstance();
        $headerSettings = [
            'top_strip_text' => $request->header_top_strip_text,
            'top_strip_url' => $request->header_top_strip_url,
            'sticky' => $request->has('header_sticky'),
            'menu' => $request->header_menu_json ?? [],
        ];

        $settings->update(['header_settings' => $headerSettings]);

        return back()->with('success', 'Header settings updated successfully!');
    }

    public function styleSettings()
    {
        $settings = Setting::getInstance();
        $histories = \App\Models\StyleHistory::latest()->limit(15)->get();
        return view('admin.settings.style', compact('settings', 'histories'));
    }

    public function updateStyle(Request $request)
    {
        $request->validate([
            'custom_css' => 'nullable|string',
        ]);

        $settings = Setting::getInstance();
        
        // Save current to history before updating if it has changed
        if ($settings->custom_css !== $request->custom_css) {
            \App\Models\StyleHistory::create([
                'custom_css' => $settings->custom_css,
                'description' => "Manual Style Update",
            ]);
            
            $settings->update(['custom_css' => $request->custom_css]);
        }

        return back()->with('success', 'Styles updated successfully!');
    }

    public function updateStyleAi(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
        ]);

        $settings = Setting::getInstance();
        $currentCss = $settings->custom_css;

        // AI Logic
        $provider = $settings->default_ai_provider ?: 'openai';
        $apiKey = $provider === 'openrouter' ? $settings->openrouter_api_key : $settings->openai_api_key;

        if (!$apiKey) {
            return response()->json(['error' => 'Please set AI API Key in Settings.'], 400);
        }

        $isOpenRouter = ($provider === 'openrouter');
        $url = $isOpenRouter ? 'https://openrouter.ai/api/v1/chat/completions' : 'https://api.openai.com/v1/chat/completions';
        $model = $settings->ai_model ?: ($isOpenRouter ? 'openai/gpt-4o-mini' : 'gpt-4o-mini');

        $systemPrompt = "You are a professional CSS designer. You provide ONLY raw CSS code. No markdown boxes, no explanations. Just valid CSS that will be injected into a <style> tag. Your changes should be modern, clean, and professional. Focus on enhancing the existing layout.";
        $userPrompt = "Provide CSS based on this instruction: " . $request->prompt;
        if ($currentCss) {
            $userPrompt .= "\n\nCurrent CSS to build upon:\n\n" . $currentCss;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

            if ($response->failed()) {
                \Log::error('Settings AI Error: ' . $response->body());
                return response()->json(['error' => 'AI API Error: ' . ($response->json('error.message') ?? 'Unknown error')], 500);
            }

            $newCss = $response->json('choices.0.message.content');
            
            // Clean up if AI still returned markdown
            $newCss = preg_replace('/^```css\n?/', '', $newCss);
            $newCss = preg_replace('/^```\n?/', '', $newCss);
            $newCss = preg_replace('/\n?```$/', '', $newCss);

            // Save History
            \App\Models\StyleHistory::create([
                'custom_css' => $settings->custom_css, // Save the PREVIOUS state
                'description' => "AI: " . \Illuminate\Support\Str::limit($request->prompt, 100),
            ]);

            $settings->update(['custom_css' => trim($newCss)]);

            return response()->json(['success' => true, 'message' => 'Styles updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Exception: ' . $e->getMessage()], 500);
        }
    }

    public function rollbackStyle(Request $request)
    {
        $historyId = $request->id;
        $history = \App\Models\StyleHistory::find($historyId);

        if (!$history) {
            return back()->with('error', 'History not found.');
        }

        $settings = Setting::getInstance();
        
        // Save current to history before rolling back so we can undo the rollback
        \App\Models\StyleHistory::create([
            'custom_css' => $settings->custom_css,
            'description' => "Pre-Rollback State",
        ]);

        $settings->update(['custom_css' => $history->custom_css]);

        return back()->with('success', 'Styles rolled back successfully!');
    }

    public function resetStyle()
    {
        $settings = Setting::getInstance();
        
        // Save history before resetting
        if ($settings->custom_css) {
            \App\Models\StyleHistory::create([
                'custom_css' => $settings->custom_css,
                'description' => "Manual Reset to Default",
            ]);
        }

        $settings->update(['custom_css' => null]);

        return back()->with('success', 'Styles reset to default successfully!');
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
        try {
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            \Illuminate\Support\Facades\Artisan::call('route:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('view:clear');
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            
            // Try to fix storage link if it doesn't exist (safe when symlink() is disabled on shared hosting)
            if (!file_exists(public_path('storage'))) {
                if (function_exists('symlink')) {
                    try {
                        \Illuminate\Support\Facades\Artisan::call('storage:link');
                    } catch (\Throwable $e) {
                        // fallback below
                    }
                }
                if (!file_exists(public_path('storage')) && \Illuminate\Support\Facades\File::isDirectory(storage_path('app/public'))) {
                    \Illuminate\Support\Facades\File::copyDirectory(storage_path('app/public'), public_path('storage'));
                }
            }
            
            return back()->with('success', 'System cache cleared and storage checked!');
        } catch (\Throwable $e) {
            \Log::error('Clear Cache Error: ' . $e->getMessage());
            return back()->with('error', 'Error clearing cache: ' . $e->getMessage());
        }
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
            'footer_payment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,webp|max:2048',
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

    public function aiSettings()
    {
        $settings = Setting::getInstance();
        return view('admin.settings.ai', compact('settings'));
    }

    public function updateAiSettings(Request $request)
    {
        $request->validate([
            'openai_api_key' => 'nullable|string|max:255',
            'openrouter_api_key' => 'nullable|string|max:255',
            'ai_model' => 'nullable|string|max:255',
            'ai_instruction' => 'nullable|string',
            'default_ai_provider' => 'nullable|string|in:openai,openrouter',
        ]);

        $settings = Setting::getInstance();
        $settings->update($request->only([
            'openai_api_key',
            'openrouter_api_key',
            'ai_model',
            'ai_instruction',
            'default_ai_provider'
        ]));

        return back()->with('success', 'AI settings updated successfully!');
    }

    public function customCode()
    {
        $settings = Setting::getInstance();
        $phpCode = '';
        if (file_exists(app_path('custom_functions.php'))) {
            $phpCode = file_get_contents(app_path('custom_functions.php'));
        }
        return view('admin.settings.developer', compact('settings', 'phpCode'));
    }

    public function updateCustomCode(Request $request)
    {
        $request->validate([
            'head_code' => 'nullable|string',
            'body_code' => 'nullable|string',
            'footer_code' => 'nullable|string',
            'php_code' => 'nullable|string',
        ]);

        $settings = Setting::getInstance();
        $settings->update($request->only(['head_code', 'body_code', 'footer_code']));

        // Handle PHP code separately (write to file)
        if ($request->has('php_code')) {
            try {
                file_put_contents(app_path('custom_functions.php'), $request->php_code);
            } catch (\Exception $e) {
                return back()->with('error', 'Error saving PHP code: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Custom code snippets and logic updated successfully!');
    }
}
