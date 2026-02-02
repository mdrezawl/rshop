<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ProductTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductTagController extends Controller
{
    public function search(Request $request)
    {
        $term = $request->input('q');
        $tags = ProductTag::where('name', 'LIKE', "%{$term}%")
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($tags);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $tag = ProductTag::firstOrCreate(
            ['name' => $request->name],
            ['slug' => Str::slug($request->name)]
        );

        return response()->json([
            'success' => true,
            'tag' => $tag
        ]);
    }
}
