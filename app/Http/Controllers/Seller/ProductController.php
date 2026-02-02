<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $products = Product::where('seller_id', $seller->id)
            ->with(['categories'])
            ->latest()
            ->paginate(20);

        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request, CloudinaryService $cloudinary)
    {
        $seller = Auth::guard('seller')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => $request->product_type === 'variable' ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => $request->product_type === 'variable' ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'category' => 'required|string',
            'product_image' => 'nullable|image|max:5120',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $imageUrl = null;
        if ($request->hasFile('product_image')) {
            $uploadResult = $cloudinary->upload($request->file('product_image')->getRealPath(), 'products');
            $imageUrl = $uploadResult['secure_url'];
        }

        $slug = Str::slug($request->name) . '-' . time() . '-' . Str::random(4);

        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'price' => $request->price ?? 0,
            'discount_price' => $request->discount_price,
            'sku' => $request->sku,
            'brand' => $request->brand,
            'category' => $request->category,
            'stock' => $request->stock ?? 0,
            'image' => $imageUrl,
            'is_admin_product' => false,
            'seller_id' => $seller->id,
            'product_type' => $request->product_type ?? 'simple',
            'custom_attributes' => $request->custom_attributes,
            'weight' => $request->weight,
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'tags' => $request->tags ? (is_array($request->tags) ? $request->tags : explode(',', $request->tags)) : [],
        ]);

        // Sync Category Relation
        if ($request->category) {
            $cat = Category::where('name', $request->category)->first();
            if ($cat) {
                $product->categories()->sync([$cat->id]);
            }
        }

        // Handle Digital Assets (Multiple)
        if ($request->has('digital_assets')) {
            foreach ($request->digital_assets as $index => $assetData) {
                $type = $assetData['type'] ?? 'download';
                $limit = $assetData['limit'] ?? null;

                if ($type === 'link') {
                    if (!empty($assetData['link'])) {
                        \App\Models\ProductFile::create([
                            'product_id' => $product->id,
                            'file_path' => $assetData['link'],
                            'file_name' => 'External Link',
                            'file_type' => 'link',
                            'download_limit' => $limit,
                        ]);
                    }
                } else {
                    if ($request->hasFile("digital_assets.{$index}.file")) {
                        try {
                            $file = $request->file("digital_assets.{$index}.file");
                            $fileResult = $cloudinary->upload($file->getRealPath(), 'digital_products', 'auto');
                            \App\Models\ProductFile::create([
                                'product_id' => $product->id,
                                'file_path' => $fileResult['secure_url'],
                                'file_name' => $file->getClientOriginalName(),
                                'file_type' => $type,
                                'download_limit' => $limit,
                            ]);
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::error('Seller digital file upload failed: ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        // Handle Gallery Images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $imageFile) {
                try {
                    $uploadResult = $cloudinary->upload($imageFile->getRealPath(), 'products/gallery');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $uploadResult['secure_url'],
                        'sort_order' => $index,
                        'is_primary' => false,
                    ]);
                } catch (\Exception $e) {
                }
            }
        }

        // Handle Variants
        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $index => $variantData) {
                if (!empty($variantData['name'])) {
                    $variantImg = null;
                    if ($request->hasFile("variants.{$index}.image")) {
                        try {
                            $uploadResult = $cloudinary->upload($request->file("variants.{$index}.image")->getRealPath(), 'products/variants');
                            $variantImg = $uploadResult['secure_url'];
                        } catch (\Exception $e) {
                        }
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'price' => $variantData['price'] ?? 0,
                        'stock' => $variantData['stock'] ?? 0,
                        'color' => $variantData['color'] ?? null,
                        'size' => $variantData['size'] ?? null,
                        'attributes' => $variantData['attributes'] ?? null,
                        'image' => $variantImg,
                    ]);
                }
            }

            // After variants are created, update main product price and stock if variable
            if ($product->product_type === 'variable') {
                $totalStock = $product->variants()->sum('stock');
                $minPrice = $product->variants()->min('price');
                $product->update([
                    'stock' => $totalStock,
                    'price' => $minPrice ?? 0
                ]);
            }
        }

        // Handle Attributes
        if ($request->has('attributes') && is_array($request->attributes)) {
            foreach ($request->attributes as $attr) {
                if (!empty($attr['name']) && !empty($attr['value'])) {
                    ProductAttribute::create([
                        'product_id' => $product->id,
                        'attr_name' => $attr['name'],
                        'attr_value' => $attr['value'],
                    ]);
                }
            }
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show($id)
    {
        $seller = Auth::guard('seller')->user();
        $product = Product::where('seller_id', $seller->id)
            ->with(['images', 'variants', 'attributes', 'categories'])
            ->findOrFail($id);

        return view('seller.products.show', compact('product'));
    }

    public function edit($id)
    {
        $seller = Auth::guard('seller')->user();
        $product = Product::where('seller_id', $seller->id)
            ->with(['images', 'variants', 'attributes', 'categories'])
            ->findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id, CloudinaryService $cloudinary)
    {
        $seller = Auth::guard('seller')->user();
        $product = Product::where('seller_id', $seller->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => $request->product_type === 'variable' ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => $request->product_type === 'variable' ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'category' => 'required|string',
            'product_image' => 'nullable|image|max:5120',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $data = $request->only([
            'name',
            'short_description',
            'description',
            'price',
            'discount_price',
            'sku',
            'brand',
            'category',
            'stock',
            'product_type',
            'custom_attributes',
            'weight',
            'length',
            'width',
            'height',
            'meta_title',
            'meta_description',
            'meta_keywords'
        ]);

        if ($request->hasFile('product_image')) {
            $uploadResult = $cloudinary->upload($request->file('product_image')->getRealPath(), 'products');
            $data['image'] = $uploadResult['secure_url'];
        }

        if ($request->has('tags')) {
            $data['tags'] = is_array($request->tags) ? $request->tags : explode(',', $request->tags);
        }

        // Always ensure price/stock on main product update for variable types if they came in empty
        if ($request->product_type === 'variable') {
            $data['price'] = $data['price'] ?? 0;
            $data['stock'] = $data['stock'] ?? 0;
        }

        $product->update($data);

        // Sync Category Relation
        if ($request->category) {
            $cat = Category::where('name', $request->category)->first();
            if ($cat) {
                $product->categories()->sync([$cat->id]);
            }
        }

        // Handle Digital File Updates (Multiple)
        if ($request->has('delete_assets')) {
            \App\Models\ProductFile::whereIn('id', $request->delete_assets)
                ->where('product_id', $product->id)
                ->delete();
        }

        if ($request->has('digital_assets')) {
            foreach ($request->digital_assets as $index => $assetData) {
                $type = $assetData['type'] ?? 'download';
                $limit = $assetData['limit'] ?? null;

                if ($type === 'link') {
                    if (!empty($assetData['link'])) {
                        \App\Models\ProductFile::create([
                            'product_id' => $product->id,
                            'file_path' => $assetData['link'],
                            'file_name' => 'External Link',
                            'file_type' => 'link',
                            'download_limit' => $limit,
                        ]);
                    }
                } else {
                    if ($request->hasFile("digital_assets.{$index}.file")) {
                        try {
                            $file = $request->file("digital_assets.{$index}.file");
                            $fileResult = $cloudinary->upload($file->getRealPath(), 'digital_products', 'auto');
                            \App\Models\ProductFile::create([
                                'product_id' => $product->id,
                                'file_path' => $fileResult['secure_url'],
                                'file_name' => $file->getClientOriginalName(),
                                'file_type' => $type,
                                'download_limit' => $limit,
                            ]);
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::error('Seller digital file update failed: ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        // Handle Gallery Images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $imageFile) {
                try {
                    $uploadResult = $cloudinary->upload($imageFile->getRealPath(), 'products/gallery');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $uploadResult['secure_url'],
                        'sort_order' => $index,
                        'is_primary' => false,
                    ]);
                } catch (\Exception $e) {
                }
            }
        }

        // Handle Variants
        // Delete old variants and metrics will be recalculated
        if ($request->has('variants')) {
            $product->variants()->delete();
            foreach ($request->variants as $index => $variantData) {
                if (!empty($variantData['name'])) {
                    $variantImg = $variantData['existing_image'] ?? null;
                    if ($request->hasFile("variants.{$index}.image")) {
                        try {
                            $uploadResult = $cloudinary->upload($request->file("variants.{$index}.image")->getRealPath(), 'products/variants');
                            $variantImg = $uploadResult['secure_url'];
                        } catch (\Exception $e) {
                        }
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'price' => $variantData['price'] ?? 0,
                        'stock' => $variantData['stock'] ?? 0,
                        'color' => $variantData['color'] ?? null,
                        'size' => $variantData['size'] ?? null,
                        'attributes' => $variantData['attributes'] ?? null,
                        'image' => $variantImg,
                    ]);
                }
            }

            // Recalculate main product metrics
            if ($product->product_type === 'variable') {
                $totalStock = $product->variants()->sum('stock');
                $minPrice = $product->variants()->min('price');
                $product->update([
                    'stock' => $totalStock,
                    'price' => $minPrice ?? 0
                ]);
            }
        }

        // Handle Attributes
        $product->attributes()->delete();
        if ($request->has('attributes') && is_array($request->attributes)) {
            foreach ($request->attributes as $attr) {
                if (!empty($attr['name']) && !empty($attr['value'])) {
                    ProductAttribute::create([
                        'product_id' => $product->id,
                        'attr_name' => $attr['name'],
                        'attr_value' => $attr['value'],
                    ]);
                }
            }
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $seller = Auth::guard('seller')->user();
        $product = Product::where('seller_id', $seller->id)->findOrFail($id);
        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $seller = Auth::guard('seller')->user();
        $ids = json_decode($request->ids, true);

        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'No products selected');
        }

        $count = Product::where('seller_id', $seller->id)
            ->whereIn('id', $ids)
            ->delete();

        return redirect()->route('seller.products.index')
            ->with('success', "{$count} product(s) deleted successfully!");
    }

    public function deleteImage($id)
    {
        $seller = Auth::guard('seller')->user();
        $image = ProductImage::whereHas('product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->findOrFail($id);

        $image->delete();

        return back()->with('success', 'Image removed from gallery!');
    }
}
