<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\HomePageSection;
use App\Models\Product;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index()
    {
        $sections = HomePageSection::orderBy('sort_order')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $flashSale = FlashSale::latest()->first();

        // Seed default sections if empty
        if ($sections->isEmpty()) {
            $defaults = [
                ['identifier' => 'flash_deals', 'title' => 'Flash Deals ⚡', 'subtitle' => 'Limited time offers - Hurry up!', 'sort_order' => 1],
                ['identifier' => 'top_deals', 'title' => 'Top Deals 💎', 'subtitle' => 'Best value products handpicked for you', 'sort_order' => 2],
                ['identifier' => 'trending_now', 'title' => 'Trending Now 🔥', 'subtitle' => 'Most popular products this week', 'sort_order' => 3],
                ['identifier' => 'just_for_you', 'title' => 'Just For You ✨', 'subtitle' => 'Personalized recommendations for you', 'sort_order' => 4],
                ['identifier' => 'also_like', 'title' => 'You May Also Like ✨', 'subtitle' => 'Handpicked products just for you', 'sort_order' => 5],
            ];

            foreach ($defaults as $default) {
                HomePageSection::create($default);
            }
            $sections = HomePageSection::orderBy('sort_order')->get();
        }

        return view('admin.home-page.index', compact('sections', 'products', 'flashSale'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'sections' => 'required|array',
            'sections.*.title' => 'required|string|max:255',
            'sections.*.subtitle' => 'nullable|string|max:255',
            'flash_sale.start_time' => 'nullable|date',
            'flash_sale.end_time' => 'nullable|date|after:flash_sale.start_time',
            'flash_sale_products' => 'nullable|array',
            'flash_sale_products.*' => 'exists:products,id',
        ]);

        // Update Sections
        foreach ($request->sections as $id => $data) {
            $section = HomePageSection::findOrFail($id);
            $section->update([
                'title' => $data['title'],
                'subtitle' => $data['subtitle'],
                'is_active' => isset($data['is_active']),
            ]);
        }

        // Update Flash Sale Details
        if ($request->has('flash_sale')) {
            $flashSale = FlashSale::latest()->first();
            if (! $flashSale) {
                $flashSale = FlashSale::create([
                    'name' => 'Main Flash Sale',
                    'start_time' => $request->input('flash_sale.start_time') ?? now(),
                    'end_time' => $request->input('flash_sale.end_time') ?? now()->addDays(7),
                    'is_active' => true,
                ]);
            } else {
                $flashSale->update([
                    'start_time' => $request->input('flash_sale.start_time'),
                    'end_time' => $request->input('flash_sale.end_time'),
                ]);
            }

            // Sync Products
            if ($request->has('flash_sale_products')) {
                $flashSale->products()->sync($request->flash_sale_products);
            } else {
                $flashSale->products()->detach();
            }
        }

        return back()->with('success', 'Home page setup updated successfully!');
    }

    public function edit($id)
    {
        $section = HomePageSection::with('products')->findOrFail($id);
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $flashSale = null;
        if ($section->identifier === 'flash_deals') {
            $flashSale = FlashSale::latest()->first();
        }

        return view('admin.home-page.edit', compact('section', 'products', 'flashSale'));
    }

    public function updateProducts(Request $request, $id)
    {
        $section = HomePageSection::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $section->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->has('product_ids')) {
            $section->products()->sync($request->product_ids);
        } else {
            $section->products()->detach();
        }

        // Handle Flash Sale specifics if it's the flash deals section
        if ($section->identifier === 'flash_deals' && $request->has('flash_sale')) {
            $flashSale = FlashSale::latest()->first();
            if ($flashSale) {
                $flashSale->update([
                    'start_time' => $request->input('flash_sale.start_time'),
                    'end_time' => $request->input('flash_sale.end_time'),
                ]);
                // Sync to FlashSale model too for compatibility
                $flashSale->products()->sync($request->product_ids);
            }
        }

        return redirect()->route('admin.home-page.index')->with('success', 'Section products updated successfully!');
    }
}
