<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Setting;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $settings = Setting::getInstance();

        if (! $settings->sitemap_enabled) {
            abort(404, 'Sitemap is disabled by administrator.');
        }

        $products = collect();
        if ($settings->sitemap_include_products) {
            $products = Product::where('status', 'active')->latest()->get();
        }

        $categories = collect();
        if ($settings->sitemap_include_categories ?? true) {
            $categories = Category::all();
        }

        $vendors = collect();
        if ($settings->sitemap_include_vendors ?? true) {
            $vendors = Seller::where('status', 'approved')->latest()->get();
        }

        $pages = collect();
        if ($settings->sitemap_include_pages ?? true) {
            $pages = Page::where('is_active', true)->latest()->get();
        }

        $content = view('sitemap.index', compact('products', 'categories', 'vendors', 'pages', 'settings'))->render();

        return Response::make($content, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
