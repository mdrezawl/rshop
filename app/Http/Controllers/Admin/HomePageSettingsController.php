<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomePageSettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::getInstance();
        $content = $settings->home_page_content ?? [];

        return view('admin.home_page_settings', compact('content'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'top_left_text_1' => 'nullable|string|max:255',
            'top_left_text_2' => 'nullable|string|max:255',
            'top_link_1_text' => 'nullable|string|max:255',
            'top_link_1_url' => 'nullable|string|max:255',
            'top_link_2_text' => 'nullable|string|max:255',
            'top_link_2_url' => 'nullable|string|max:255',
            'top_link_3_text' => 'nullable|string|max:255',
            'top_link_3_url' => 'nullable|string|max:255',
            'announcement_text' => 'nullable|string|max:255',
            'announcement_url' => 'nullable|string|max:255',
        ]);

        $settings = Setting::getInstance();

        $currentContent = $settings->home_page_content ?? [];
        $newContent = array_merge($currentContent, $request->only([
            'top_left_text_1',
            'top_left_text_2',
            'top_link_1_text',
            'top_link_1_url',
            'top_link_2_text',
            'top_link_2_url',
            'top_link_3_text',
            'top_link_3_url',
            'announcement_text',
            'announcement_url'
        ]));

        $settings->update(['home_page_content' => $newContent]);

        return back()->with('success', 'Top Header settings updated successfully!');
    }
}
