<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['seller', 'categories'])
            ->latest()
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'variants', 'attributes', 'categories', 'seller'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $sellers = Seller::where('status', 'approved')->get();

        return view('admin.products.create', compact('categories', 'sellers'));
    }

    public function store(Request $request, CloudinaryService $cloudinary)
    {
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

        $slug = Str::slug($request->name) . '-' . time();

        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'price' => $request->price ?? 0,
            'discount_price' => $request->discount_price,
            'reselling_price' => $request->reselling_price,
            'sku' => $request->sku,
            'brand' => $request->brand,
            'category' => $request->category,
            'stock' => $request->stock ?? 0,
            'image' => $imageUrl,
            'is_admin_product' => true,
            'seller_id' => null,
            'product_type' => $request->product_type ?? 'simple',
            'custom_attributes' => $request->custom_attributes,
            'weight' => $request->weight,
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'tags' => $request->tags ? explode(',', $request->tags) : [],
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
                            \Illuminate\Support\Facades\Log::error('Digital file upload failed: ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $imageFile) {
                $galResult = $cloudinary->upload($imageFile->getRealPath(), 'product_gallery');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $galResult['secure_url'],
                    'sort_order' => $index,
                    'is_primary' => false,
                ]);
            }
        }

        // Create variants if provided
        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $index => $variantData) {
                if (!empty($variantData['name'])) {
                    $variantImg = null;
                    if ($request->hasFile("variants.{$index}.image")) {
                        $vRes = $cloudinary->upload($request->file("variants.{$index}.image")->getRealPath(), 'product_variants');
                        $variantImg = $vRes['secure_url'];
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'sku' => $variantData['sku'] ?? null,
                        'price' => $variantData['price'] ?? 0,
                        'discount_price' => $variantData['discount_price'] ?? null,
                        'stock' => $variantData['stock'] ?? 0,
                        'color' => $variantData['color'] ?? null,
                        'size' => $variantData['size'] ?? null,
                        'attributes' => $variantData['attributes'] ?? null,
                        'image' => $variantImg,
                    ]);
                }
            }
        }

        // Create attributes if provided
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

        // Update product stock and price for variable products
        if ($product->product_type === 'variable' && $product->variants()->exists()) {
            $totalStock = $product->variants()->sum('stock');
            $minPrice = $product->variants()->min('price');
            $product->update([
                'stock' => $totalStock,
                'price' => $minPrice ?? $product->price
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::with(['images', 'variants', 'attributes'])->findOrFail($id);
        $categories = Category::all();
        $sellers = Seller::where('status', 'approved')->get();

        return view('admin.products.edit', compact('product', 'categories', 'sellers'));
    }

    public function update(Request $request, $id, CloudinaryService $cloudinary)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => $request->product_type === 'variable' ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'stock' => $request->product_type === 'variable' ? 'nullable|integer|min:0' : 'required|integer|min:0',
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
            'reselling_price',
            'sku',
            'brand',
            'category',
            'stock',
            'product_type',
            'custom_attributes',
            'meta_title',
            'meta_description',
            'meta_keywords',
        ]);

        $data['price'] = $data['price'] ?? 0;
        $data['stock'] = $data['stock'] ?? 0;

        $data['tags'] = $request->tags ? explode(',', $request->tags) : [];

        if ($request->hasFile('product_image')) {
            $uploadResult = $cloudinary->upload($request->file('product_image')->getRealPath(), 'products');
            $data['image'] = $uploadResult['secure_url'];
        }

        $product->update($data);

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
                            \Illuminate\Support\Facades\Log::error('Digital file upload failed: ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $imageFile) {
                $galResult = $cloudinary->upload($imageFile->getRealPath(), 'product_gallery');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $galResult['secure_url'],
                    'sort_order' => $product->images()->count() + $index,
                    'is_primary' => false,
                ]);
            }
        }

        // Sync Variants
        if ($request->has('variants')) {
            $product->variants()->delete();
            foreach ($request->variants as $index => $variantData) {
                if (!empty($variantData['name'])) {
                    $variantImg = $variantData['existing_image'] ?? null;
                    if ($request->hasFile("variants.{$index}.image")) {
                        $vRes = $cloudinary->upload($request->file("variants.{$index}.image")->getRealPath(), 'product_variants');
                        $variantImg = $vRes['secure_url'];
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'sku' => $variantData['sku'] ?? null,
                        'price' => $variantData['price'] ?? 0,
                        'discount_price' => $variantData['discount_price'] ?? null,
                        'stock' => $variantData['stock'] ?? 0,
                        'color' => $variantData['color'] ?? null,
                        'size' => $variantData['size'] ?? null,
                        'image' => $variantImg,
                    ]);
                }
            }
        }

        // Sync Attributes
        if ($request->has('attributes')) {
            $product->attributes()->delete();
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

        // Update product stock and price for variable products
        if ($product->product_type === 'variable') {
            $totalStock = $product->variants()->sum('stock');
            $minPrice = $product->variants()->min('price');
            $product->update([
                'stock' => $totalStock,
                'price' => $minPrice ?? $product->price
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();

        return back()->with('success', 'Product status updated!');
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        // Optional: Delete from Cloudinary if public_id is stored
        $image->delete();

        return back()->with('success', 'Image removed from gallery!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = json_decode($request->ids, true);

        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'No products selected');
        }

        $count = Product::whereIn('id', $ids)->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "{$count} product(s) deleted successfully!");
    }

    public function bulkStatus(Request $request)
    {
        $ids = json_decode($request->ids, true);
        $status = $request->status;

        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'No products selected');
        }

        if (!in_array($status, ['active', 'inactive'])) {
            return back()->with('error', 'Invalid status');
        }

        $count = Product::whereIn('id', $ids)->update(['status' => $status]);

        return redirect()->route('admin.products.index')
            ->with('success', "{$count} product(s) updated to {$status}!");
    }

    public function import(Request $request, CloudinaryService $cloudinary)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);

        $importedCount = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            try {
                $data = array_combine($header, $row);

                // Advanced Mapping (WordPress/WooCommerce & Custom)
                $name = $data['post_title'] ?? $data['Name'] ?? $data['name'] ?? null;
                if (!$name) {
                    continue;
                }

                $price = $data['Regular price'] ?? $data['Regular Price'] ?? $data['price'] ?? 0;
                $salePrice = $data['Sale price'] ?? $data['Sale Price'] ?? $data['discount_price'] ?? null;
                $sku = $data['sku'] ?? $data['SKU'] ?? null;
                $stockInput = $data['stock'] ?? $data['Stock'] ?? null;
                $stock = ($stockInput === '' || $stockInput === null) ? 10 : intval($stockInput); // Default to 10 if empty

                $description = $data['Description'] ?? $data['description'] ?? $data['post_content'] ?? '';
                $shortDescription = $data['Short description'] ?? $data['short_description'] ?? $data['post_excerpt'] ?? '';

                $categories = $data['tax:product_cat'] ?? $data['Categories'] ?? $data['category'] ?? '';
                $brand = $data['tax:product_brand'] ?? $data['Brand'] ?? $data['brand'] ?? '';
                $images = $data['Images'] ?? $data['image'] ?? '';

                $statusInput = $data['post_status'] ?? $data['status'] ?? 'active';
                $status = ($statusInput === 'publish') ? 'active' : $statusInput;

                $slug = ($data['post_name'] ?? null) ?: (Str::slug($name) . '-' . time() . '-' . rand(100, 999));

                $imageUrl = null;
                $galleryUrls = [];

                if (!empty($images)) {
                    $imageLinks = explode(',', $images);
                    $imageUrl = trim($imageLinks[0]);
                    if (count($imageLinks) > 1) {
                        $galleryUrls = array_slice($imageLinks, 1);
                    }
                }

                $product = Product::create([
                    'name' => $name,
                    'slug' => $slug,
                    'short_description' => $shortDescription,
                    'description' => $description,
                    'price' => floatval($price),
                    'discount_price' => $salePrice ? floatval($salePrice) : null,
                    'sku' => $sku,
                    'brand' => $brand,
                    'category' => explode(',', $categories)[0] ?? 'Uncategorized',
                    'stock' => $stock,
                    'image' => $imageUrl,
                    'is_admin_product' => true,
                    'status' => $status,
                    'product_type' => $data['product_type'] ?? 'simple',
                ]);

                // Handle Categories
                if (!empty($categories)) {
                    $catNames = explode(',', $categories);
                    foreach ($catNames as $catName) {
                        $catName = trim($catName);
                        if (empty($catName)) {
                            continue;
                        }

                        $category = Category::firstOrCreate(
                            ['name' => $catName],
                            ['slug' => Str::slug($catName)]
                        );
                        $product->categories()->attach($category->id);
                    }
                }

                // Handle Attributes (Columns starting with 'attribute:')
                foreach ($data as $key => $value) {
                    if (strpos($key, 'attribute:') === 0 && !empty($value)) {
                        $attrName = str_replace('attribute:', '', $key);
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'attr_name' => trim($attrName),
                            'attr_value' => trim($value),
                        ]);
                    }
                }

                // Handle Gallery
                if (!empty($galleryUrls)) {
                    foreach ($galleryUrls as $index => $gUrl) {
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_url' => trim($gUrl),
                            'sort_order' => $index,
                            'is_primary' => false,
                        ]);
                    }
                }

                $importedCount++;
            } catch (\Exception $e) {
                $errors[] = 'Row error: ' . $e->getMessage();
            }
        }

        fclose($handle);

        if (count($errors) > 0) {
            return redirect()->route('admin.products.index')
                ->with('warning', "Imported {$importedCount} products. Some rows had errors.");
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Successfully imported {$importedCount} products!");
    }

    public function export()
    {
        $products = Product::with(['categories'])->get();
        $filename = "products_export_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = [
            'ID',
            'Name',
            'SKU',
            'Regular price',
            'Sale price',
            'Stock',
            'Short description',
            'Description',
            'Categories',
            'Brand',
            'Status',
            'Image'
        ];

        $callback = function () use ($products, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($products as $product) {
                $categories = $product->categories->pluck('name')->implode(',');

                $row = [
                    $product->id,
                    $product->name,
                    $product->sku,
                    $product->price,
                    $product->discount_price,
                    $product->stock,
                    $product->short_description,
                    $product->description,
                    $categories,
                    $product->brand,
                    $product->status,
                    $product->image
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
