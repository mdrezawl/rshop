<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\SeoMeta;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public function index()
    {
        $settings = Setting::getInstance();
        $pages = Page::latest()->get();
        $topProducts = Product::where('status', 'active')->latest()->take(10)->get();

        // Calculate Comprehensive SEO Health Score & Audit Checklist
        $checks = [
            [
                'title' => 'Meta Title Tag',
                'status' => !empty($settings->meta_title) && strlen($settings->meta_title) >= 10,
                'weight' => 15,
                'message' => !empty($settings->meta_title) 
                    ? 'Title configured (' . strlen($settings->meta_title) . ' characters)'
                    : 'Missing meta title tag. Recommended: 50-60 characters.'
            ],
            [
                'title' => 'Meta Description',
                'status' => !empty($settings->meta_description) && strlen($settings->meta_description) >= 50,
                'weight' => 15,
                'message' => !empty($settings->meta_description)
                    ? 'Description configured (' . strlen($settings->meta_description) . ' characters)'
                    : 'Missing or short meta description. Recommended: 140-160 characters.'
            ],
            [
                'title' => 'Open Graph (Social Share) Image',
                'status' => !empty($settings->og_image),
                'weight' => 10,
                'message' => !empty($settings->og_image)
                    ? 'Social preview image is active'
                    : 'Missing Open Graph image for Facebook/LinkedIn/Twitter shares.'
            ],
            [
                'title' => 'XML Sitemap (sitemap.xml)',
                'status' => (bool) $settings->sitemap_enabled,
                'weight' => 15,
                'message' => $settings->sitemap_enabled
                    ? 'Sitemap is active and indexing products, categories, and pages'
                    : 'XML Sitemap is disabled. Search engines will not discover new URLs automatically.'
            ],
            [
                'title' => 'Robots.txt Directives',
                'status' => true,
                'weight' => 10,
                'message' => 'Robots.txt is active and serving dynamic crawl directives'
            ],
            [
                'title' => 'Structured Data (Schema.org JSON-LD)',
                'status' => (bool) ($settings->enable_rich_snippets ?? true),
                'weight' => 15,
                'message' => ($settings->enable_rich_snippets ?? true)
                    ? 'Organization, WebSite & Product schemas enabled'
                    : 'Structured data rich snippets are disabled.'
            ],
            [
                'title' => 'Search Console / Webmaster Verification',
                'status' => !empty($settings->google_site_verification) || !empty($settings->bing_site_verification),
                'weight' => 10,
                'message' => (!empty($settings->google_site_verification) || !empty($settings->bing_site_verification))
                    ? 'Search engine verification token linked'
                    : 'Google or Bing site verification not yet linked.'
            ],
            [
                'title' => 'Social Handles & Branding',
                'status' => !empty($settings->twitter_handle) || !empty($settings->facebook_url),
                'weight' => 10,
                'message' => (!empty($settings->twitter_handle) || !empty($settings->facebook_url))
                    ? 'Social profiles linked for entity authority'
                    : 'Add social links to boost brand authority on search engines.'
            ]
        ];

        $healthScore = 0;
        foreach ($checks as $c) {
            if ($c['status']) {
                $healthScore += $c['weight'];
            }
        }

        return view('admin.seo.index', compact('settings', 'pages', 'topProducts', 'checks', 'healthScore'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|url|max:255',
            'meta_robots' => 'nullable|string|max:100',
            'google_site_verification' => 'nullable|string|max:255',
            'bing_site_verification' => 'nullable|string|max:255',
            'yandex_site_verification' => 'nullable|string|max:255',
            'pinterest_site_verification' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
            'twitter_handle' => 'nullable|string|max:100',
            'schema_organization_type' => 'nullable|string|max:100',
            'schema_jsonld_custom' => 'nullable|string',
            'head_code' => 'nullable|string',
            'body_code' => 'nullable|string',
            'footer_code' => 'nullable|string',
            'robots_txt_content' => 'nullable|string',
            'sitemap_frequency' => 'nullable|string|in:always,hourly,daily,weekly,monthly,yearly,never',
            'sitemap_priority' => 'nullable|numeric|min:0.1|max:1.0',
            'sitemap_products_frequency' => 'nullable|string|in:always,hourly,daily,weekly,monthly,yearly,never',
            'sitemap_products_priority' => 'nullable|numeric|min:0.1|max:1.0',
            'sitemap_categories_frequency' => 'nullable|string|in:always,hourly,daily,weekly,monthly,yearly,never',
            'sitemap_categories_priority' => 'nullable|numeric|min:0.1|max:1.0',
            'sitemap_pages_frequency' => 'nullable|string|in:always,hourly,daily,weekly,monthly,yearly,never',
            'sitemap_pages_priority' => 'nullable|numeric|min:0.1|max:1.0',
        ]);

        $settings = Setting::getInstance();
        $data = $request->except(['og_image', '_token', '_method']);

        // Checkboxes
        $data['sitemap_enabled'] = $request->has('sitemap_enabled');
        $data['sitemap_include_products'] = $request->has('sitemap_include_products');
        $data['sitemap_include_categories'] = $request->has('sitemap_include_categories');
        $data['sitemap_include_vendors'] = $request->has('sitemap_include_vendors');
        $data['sitemap_include_pages'] = $request->has('sitemap_include_pages');
        $data['enable_rich_snippets'] = $request->has('enable_rich_snippets');
        $data['enable_breadcrumbs_schema'] = $request->has('enable_breadcrumbs_schema');

        if ($request->hasFile('og_image')) {
            if ($settings->og_image) {
                Storage::delete('public/' . $settings->og_image);
            }
            $path = $request->file('og_image')->store('seo', 'public');
            $data['og_image'] = $path;
        }

        $settings->update($data);

        return redirect()->route('admin.seo.index')->with('success', 'All SEO Configurations & Meta Settings updated successfully.');
    }

    public function updatePageMeta(Request $request, $id)
    {
        $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|url|max:255',
            'robots' => 'nullable|string|max:100',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
        ]);

        $page = Page::findOrFail($id);

        $seo = SeoMeta::updateOrCreate(
            [
                'seoable_type' => Page::class,
                'seoable_id' => $page->id,
            ],
            [
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords,
                'canonical_url' => $request->canonical_url,
                'robots' => $request->robots ?? 'index, follow',
                'og_title' => $request->og_title,
                'og_description' => $request->og_description,
            ]
        );

        // Also update direct page columns for compatibility
        $page->meta_title = $request->meta_title;
        $page->meta_description = $request->meta_description;
        $page->meta_keywords = $request->meta_keywords;
        $page->save();

        return back()->with('success', 'SEO Meta updated successfully for page: ' . $page->title);
    }

    public function robotsTxt()
    {
        $settings = Setting::getInstance();
        $sitemapUrl = url('/sitemap.xml');

        if (!empty($settings->robots_txt_content)) {
            $content = $settings->robots_txt_content;
            if (!str_contains($content, 'Sitemap:')) {
                $content .= "\n\nSitemap: " . $sitemapUrl . "\n";
            }
        } else {
            $content = "User-agent: *\n";
            $content .= "Allow: /\n";
            $content .= "Disallow: /admin/\n";
            $content .= "Disallow: /seller/\n";
            $content .= "Disallow: /cart\n";
            $content .= "Disallow: /checkout\n";
            $content .= "Disallow: /account/\n";
            $content .= "Disallow: /api/\n";
            $content .= "\nSitemap: " . $sitemapUrl . "\n";
        }

        return Response::make($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8'
        ]);
    }
}
