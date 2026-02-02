<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function getAttributes($id)
    {
        $category = Category::findOrFail($id);
        $attributes = $category->attributes_schema ?? [];

        // Inheritance logic (same as admin)
        $parent = $category->parent;
        while ($parent) {
            if ($parent->attributes_schema) {
                // Prepend parent attributes
                $attributes = array_merge($parent->attributes_schema, $attributes);
            }
            $parent = $parent->parent;
        }

        return response()->json($attributes);
    }
}
