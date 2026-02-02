<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeoController extends Controller
{
    public function index()
    {
        $settings = Setting::getInstance();

        return view('admin.seo.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'twitter_handle' => 'nullable|string|max:255',
            'head_code' => 'nullable|string',
            'body_code' => 'nullable|string',
            'sitemap_frequency' => 'nullable|string|in:daily,weekly,monthly',
            'sitemap_priority' => 'nullable|numeric|min:0|max:1',
        ]);

        $settings = Setting::getInstance();
        $data = $request->except(['og_image', '_token', '_method']);

        // Handle boolean fields (checkboxes) that are mostly missing from request if unchecked
        $data['sitemap_enabled'] = $request->has('sitemap_enabled');
        $data['sitemap_include_products'] = $request->has('sitemap_include_products');

        if ($request->hasFile('og_image')) {
            // Delete old image if exists
            if ($settings->og_image) {
                Storage::delete('public/'.$settings->og_image);
            }
            $path = $request->file('og_image')->store('seo', 'public');
            $data['og_image'] = $path;
        }

        $settings->update($data);

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated successfully.');
    }
}
