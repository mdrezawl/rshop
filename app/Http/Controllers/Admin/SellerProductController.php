<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;

class SellerProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_admin_product', false)
            ->with('seller');

        // Filter by seller
        if ($request->has('seller_id') && $request->seller_id) {
            $query->where('seller_id', $request->seller_id);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $products = $query->latest()->paginate(20);
        $sellers = Seller::where('status', 'approved')->get();

        // Statistics
        $stats = [
            'total_products' => Product::where('is_admin_product', false)->count(),
            'total_sellers' => Seller::where('status', 'approved')->count(),
            'low_stock' => Product::where('is_admin_product', false)->where('stock', '<', 10)->count(),
        ];

        return view('admin.seller-products.index', compact('products', 'sellers', 'stats'));
    }

    public function show($id)
    {
        $product = Product::with('seller')->findOrFail($id);

        return view('admin.seller-products.show', compact('product'));
    }

    public function updateCommission(Request $request, $sellerId)
    {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        $seller = Seller::findOrFail($sellerId);
        $seller->update(['commission_rate' => $request->commission_rate]);

        return back()->with('success', 'Commission rate updated successfully!');
    }
}
