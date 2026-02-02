<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);

            $query = Product::with('images')
                ->whereHas('categories', function ($q) use ($id) {
                    $q->where('categories.id', $id);
                })
                ->where('stock', '>', 0);

            // Sorting
            $sort = $request->get('sort', 'new');
            switch ($sort) {
                case 'price_asc':
                    $query->orderByRaw('COALESCE(discount_price, price) ASC');
                    break;
                case 'price_desc':
                    $query->orderByRaw('COALESCE(discount_price, price) DESC');
                    break;
                default:
                    $query->latest();
            }

            $products = $query->paginate(20)->appends($request->query());

            // Get filter options
            $categoriesList = Category::whereHas('products')->pluck('name');
            $brandsList = Product::whereHas('categories', function ($q) use ($id) {
                $q->where('categories.id', $id);
            })
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->distinct()
                ->pluck('brand');

            $brand = $request->get('brand');
            $min = $request->get('min');
            $max = $request->get('max');
            $title = $category->name;
        } catch (\Exception $e) {
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                abort(404);
            }
            $category = new Category(['name' => 'Category (Limited Mode)']);
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $categoriesList = collect();
            $brandsList = collect();
            $brand = null;
            $min = null;
            $max = null;
            $sort = 'new';
            $title = 'Category Unavailable';
        }

        return view('products', compact(
            'products',
            'category',
            'categoriesList',
            'brandsList',
            'brand',
            'min',
            'max',
            'sort',
            'title'
        ));
    }
}
