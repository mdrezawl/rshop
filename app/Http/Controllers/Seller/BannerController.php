<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $seller = auth('seller')->user();
        $banners = SellerBanner::where('seller_id', $seller->id)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('seller.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('seller.banners.create');
    }

    public function store(Request $request)
    {
        $seller = auth('seller')->user();

        $request->validate([
            'title' => 'nullable|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $imagePath = $request->file('image')->store('seller_banners', 'public');

        SellerBanner::create([
            'seller_id' => $seller->id,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'link' => $request->link,
            'button_text' => $request->button_text ?? 'Shop Now',
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('seller.banners.index')->with('success', 'Shop banner created successfully!');
    }

    public function edit($id)
    {
        $seller = auth('seller')->user();
        $banner = SellerBanner::where('seller_id', $seller->id)->findOrFail($id);

        return view('seller.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $seller = auth('seller')->user();
        $banner = SellerBanner::where('seller_id', $seller->id)->findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'link' => $request->link,
            'button_text' => $request->button_text ?? 'Shop Now',
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && Storage::disk('public')->exists($banner->image)) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('seller_banners', 'public');
        }

        $banner->update($data);

        return redirect()->route('seller.banners.index')->with('success', 'Shop banner updated successfully!');
    }

    public function toggle($id)
    {
        $seller = auth('seller')->user();
        $banner = SellerBanner::where('seller_id', $seller->id)->findOrFail($id);

        $banner->is_active = !$banner->is_active;
        $banner->save();

        return redirect()->back()->with('success', 'Banner status updated.');
    }

    public function destroy($id)
    {
        $seller = auth('seller')->user();
        $banner = SellerBanner::where('seller_id', $seller->id)->findOrFail($id);

        if ($banner->image && Storage::disk('public')->exists($banner->image)) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return redirect()->route('seller.banners.index')->with('success', 'Banner deleted successfully.');
    }
}
