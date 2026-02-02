<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('productsByName')->latest()->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $allCategories = Category::where('parent_id', null)->with('children')->get();
        return view('admin.categories.create', compact('allCategories'));
    }

    public function store(Request $request, CloudinaryService $cloudinary)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $uploadResult = $cloudinary->upload($request->file('image')->getRealPath(), 'categories');
            $imageUrl = $uploadResult['secure_url'];
        }

        // Process Attributes Schema
        $attributesSchema = null;
        if ($request->has('attr_name')) {
            $names = $request->attr_name;
            $types = $request->attr_type;
            $options = $request->attr_options;

            $schema = [];
            foreach ($names as $index => $name) {
                if (!empty($name)) {
                    $schema[] = [
                        'name' => $name,
                        'type' => $types[$index] ?? 'text',
                        'options' => $options[$index] ?? '',
                    ];
                }
            }
            $attributesSchema = $schema;
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'description' => $request->description,
            'image' => $imageUrl,
            'is_menu' => $request->has('is_menu'),
            'is_header' => $request->has('is_header'),
            'is_under_slider' => $request->has('is_under_slider'),
            'attributes_schema' => $attributesSchema,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $allCategories = Category::where('id', '!=', $id)->get();

        return view('admin.categories.edit', compact('category', 'allCategories'));
    }

    public function update(Request $request, $id, CloudinaryService $cloudinary)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $data = $request->only(['name', 'description', 'parent_id']);
        $data['slug'] = Str::slug($request->name);
        $data['is_menu'] = $request->has('is_menu');
        $data['is_header'] = $request->has('is_header');
        $data['is_under_slider'] = $request->has('is_under_slider');

        if ($request->hasFile('image')) {
            $uploadResult = $cloudinary->upload($request->file('image')->getRealPath(), 'categories');
            $data['image'] = $uploadResult['secure_url'];
        }

        // Process Attributes Schema
        if ($request->has('attr_name')) {
            $names = $request->attr_name;
            $types = $request->attr_type;
            $options = $request->attr_options;

            $schema = [];
            foreach ($names as $index => $name) {
                if (!empty($name)) {
                    $schema[] = [
                        'name' => $name,
                        'type' => $types[$index] ?? 'text',
                        'options' => $options[$index] ?? '',
                    ];
                }
            }
            $data['attributes_schema'] = $schema;
        } else {
            $data['attributes_schema'] = null;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully!');
    }

    public function getAttributes($id)
    {
        $category = Category::findOrFail($id);
        $attributes = $category->attributes_schema ?? [];

        // Optional: Inheritance logic
        $parent = $category->parent;
        while ($parent) {
            if ($parent->attributes_schema) {
                // Merge/Prepend
                $attributes = array_merge($parent->attributes_schema, $attributes);
            }
            $parent = $parent->parent;
        }

        return response()->json($attributes);
    }
}
