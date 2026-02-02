<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::getInstance();

        if (! $settings->sitemap_enabled) {
            abort(404);
        }

        $products = collect();
        if ($settings->sitemap_include_products) {
            $products = Product::where('status', 'active')->latest()->get();
        }

        $content = view('sitemap.index', compact('products', 'settings'))->render();

        return Response::make($content, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
