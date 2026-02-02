<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $flashSales = FlashSale::withCount('products')->latest()->paginate(20);

        return view('admin.flash-sales.index', compact('flashSales'));
    }

    public function create()
    {
        return view('admin.flash-sales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        FlashSale::create($request->all() + ['is_active' => $request->has('is_active')]);

        return redirect()->route('admin.flash-sales.index')
            ->with('success', 'Flash sale created successfully!');
    }

    public function edit($id)
    {
        $flashSale = FlashSale::findOrFail($id);

        return view('admin.flash-sales.edit', compact('flashSale'));
    }

    public function update(Request $request, $id)
    {
        $flashSale = FlashSale::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $flashSale->update($request->all() + ['is_active' => $request->has('is_active')]);

        return redirect()->route('admin.flash-sales.index')
            ->with('success', 'Flash sale updated successfully!');
    }

    public function show($id)
    {
        $flashSale = FlashSale::with('products')->findOrFail($id);
        $products = Product::whereNotIn('id', $flashSale->products->pluck('id'))->get();

        return view('admin.flash-sales.show', compact('flashSale', 'products'));
    }

    public function addProducts(Request $request, $id)
    {
        $flashSale = FlashSale::findOrFail($id);
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $flashSale->products()->attach($request->product_ids);

        return back()->with('success', 'Products added to flash sale!');
    }

    public function removeProduct($flashSaleId, $productId)
    {
        $flashSale = FlashSale::findOrFail($flashSaleId);
        $flashSale->products()->detach($productId);

        return back()->with('success', 'Product removed from flash sale!');
    }

    public function toggleStatus($id)
    {
        $flashSale = FlashSale::findOrFail($id);
        $flashSale->is_active = ! $flashSale->is_active;
        $flashSale->save();

        return back()->with('success', 'Flash sale status updated!');
    }

    public function destroy($id)
    {
        $flashSale = FlashSale::findOrFail($id);
        $flashSale->delete();

        return redirect()->route('admin.flash-sales.index')
            ->with('success', 'Flash sale deleted successfully!');
    }
}
