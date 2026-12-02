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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'category' => 'nullable|string',
            'product_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,jfif,heic,heif,bmp,mp4,mov,avi,wmv|max:204800',
            'gallery_images.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,jfif,heic,heif,bmp,mp4,mov,avi,wmv|max:204800',
            'preview_audio_file' => 'nullable|file|mimes:mp3,wav,ogg,mp4|max:102400',
            'preview_pdf_file' => 'nullable|file|mimes:pdf|max:102400',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $imageUrl = null;
        $isCoverVideo = false;
        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $isCoverVideo = Str::startsWith($file->getMimeType(), 'video/');
            $uploadResult = $cloudinary->upload($file, 'products', 'auto');
            $imageUrl = $uploadResult['secure_url'];
        }

        $slug = Str::slug($request->name) . '-' . time();

        $previewAudio = $request->preview_audio;
        if ($request->hasFile('preview_audio_file')) {
            $audioRes = $cloudinary->upload($request->file('preview_audio_file'), 'product_previews', 'video'); // Video type for audio
            $previewAudio = $audioRes['secure_url'];
        }

        $previewPdf = $request->preview_pdf;
        if ($request->hasFile('preview_pdf_file')) {
            $pdfRes = $cloudinary->upload($request->file('preview_pdf_file'), 'product_previews', 'auto');
            $previewPdf = $pdfRes['secure_url'];
        }

        $bookPricing = $request->book_pricing;
        if ($request->product_type === 'book' && is_array($bookPricing)) {
            foreach ($bookPricing as $index => &$item) {
                if ($request->hasFile("book_pricing_files.{$index}")) {
                    try {
                        $file = $request->file("book_pricing_files.{$index}");
                        $res = $cloudinary->upload($file, 'book_assets', 'auto');
                        $item['file_url'] = $res['secure_url'];
                        $item['file_name'] = $file->getClientOriginalName();
                        $item['type'] = 'file';
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Book asset upload failed: ' . $e->getMessage());
                    }
                }
            }
        }
        
        $digitalFiles = [];
        if ($request->has('digital_assets')) {
            foreach ($request->digital_assets as $index => $assetData) {
                if (($assetData['type'] ?? 'download') !== 'link' && $request->hasFile("digital_assets.{$index}.file")) {
                    try {
                        $file = $request->file("digital_assets.{$index}.file");
                        $fileResult = $cloudinary->upload($file, 'digital_products', 'auto');
                        $digitalFiles[$index] = [
                            'path' => $fileResult['secure_url'],
                            'name' => $file->getClientOriginalName(),
                            'type' => $assetData['type'] ?? 'download',
                            'limit' => $assetData['limit'] ?? null
                        ];
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Digital file upload failed: ' . $e->getMessage());
                    }
                }
            }
        }

        $galleryData = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                try {
                    $type = Str::startsWith($file->getMimeType(), 'video/') ? 'video' : 'image';
                    $galResult = $cloudinary->upload($file, 'product_gallery', 'auto');
                    $galleryData[] = [
                        'url' => $galResult['secure_url'],
                        'type' => $type
                    ];
                } catch (\Exception $e) {
                }
            }
        }

        $variantsData = [];
        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $index => $variantData) {
                $variantImg = null;
                if ($request->hasFile("variants.{$index}.image")) {
                    try {
                        $vRes = $cloudinary->upload($request->file("variants.{$index}.image"), 'product_variants');
                        $variantImg = $vRes['secure_url'];
                    } catch (\Exception $e) {
                    }
                }
                $variantsData[$index] = array_merge($variantData, ['uploaded_image' => $variantImg]);
            }
        }

        // Force a fresh DB connection after long uploads to prevent 'MySQL server has gone away'
        if (DB::getDriverName() === 'mysql') {
            DB::purge('mysql');
            DB::reconnect('mysql');

            // Increase timeouts for this session to handle long-running operations
            try {
                DB::statement('SET SESSION wait_timeout = 3600');
                DB::statement('SET SESSION net_read_timeout = 3600');
                DB::statement('SET SESSION net_write_timeout = 3600');
            } catch (\Exception $e) {
                // Ignore if session set fails
            }
        }

        DB::beginTransaction();
        try {
            $categoryName = $request->category ?: 'Uncategorized';
            $uncat = Category::firstOrCreate(['name' => 'Uncategorized'], ['slug' => 'uncategorized']);

            // Determine status: if missing important info, save as draft
            $status = 'published';
            if (!$request->price || !$request->category || !$imageUrl || !$request->description) {
                $status = 'draft';
            }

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
                'category' => $categoryName,
                'stock' => $request->stock ?? 0,
                'image' => $imageUrl,
                'is_cover_video' => $isCoverVideo,
                'is_admin_product' => true,
                'seller_id' => null,
                'product_type' => $request->product_type ?? 'simple',
                'is_digital' => ($request->product_type === 'digital' || $request->product_type === 'book' || $request->is_digital),
                'is_external' => ($request->product_type === 'external' || $request->is_external),
                'external_url' => $request->external_url,
                'external_button_text' => $request->external_button_text,
                'preview_audio' => $previewAudio,
                'preview_pdf' => $previewPdf,
                'author' => $request->author,
                'narrator' => $request->narrator,
                'listening_length' => $request->listening_length,
                'publication_date' => $request->publication_date,
                'language' => $request->language,
                'publisher' => $request->publisher,
                'book_format' => $request->book_format,
                'is_best_seller' => $request->has('is_best_seller'),
                'book_pricing' => $bookPricing,
                'status' => $status,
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
            $cat = Category::where('name', $categoryName)->first() ?: $uncat;
            $product->categories()->sync([$cat->id]);

            // Handle Digital Assets (Multiple) - Use pre-uploaded data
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
                    } elseif (isset($digitalFiles[$index])) {
                        \App\Models\ProductFile::create([
                            'product_id' => $product->id,
                            'file_path' => $digitalFiles[$index]['path'],
                            'file_name' => $digitalFiles[$index]['name'],
                            'file_type' => $digitalFiles[$index]['type'],
                            'download_limit' => $digitalFiles[$index]['limit'],
                        ]);
                    }
                }
            }

            // Handle Gallery Media - Use pre-uploaded data
            foreach ($galleryData as $index => $data) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $data['url'],
                    'type' => $data['type'],
                    'sort_order' => $index,
                    'is_primary' => false,
                ]);
            }

            // Handle Variants - Use pre-uploaded data
            if (!empty($variantsData)) {
                foreach ($variantsData as $variant) {
                    if (!empty($variant['name'])) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'name' => $variant['name'],
                            'sku' => $variant['sku'] ?? null,
                            'price' => $variant['price'] ?? 0,
                            'discount_price' => $variant['discount_price'] ?? null,
                            'stock' => $variant['stock'] ?? 0,
                            'color' => $variant['color'] ?? null,
                            'size' => $variant['size'] ?? null,
                            'attributes' => $variant['attributes'] ?? null,
                            'image' => $variant['uploaded_image'] ?? null,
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

        // Auto-create Book Attributes for Specifications Tab
        if ($product->product_type === 'book') {
            $bookAttrs = [
                'Author' => $product->author,
                'Narrator' => $product->narrator,
                'Publisher' => $product->publisher,
                'Publication Date' => $product->publication_date ? \Carbon\Carbon::parse($product->publication_date)->format('M d, Y') : null,
                'Language' => $product->language,
                'Listening Length' => $product->listening_length,
                'Format' => $product->book_format,
            ];

            foreach ($bookAttrs as $name => $value) {
                if (!empty($value)) {
                    ProductAttribute::updateOrCreate(
                        ['product_id' => $product->id, 'attr_name' => $name],
                        ['attr_value' => $value]
                    );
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

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product storage failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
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
            'product_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,jfif,heic,heif,bmp,mp4,mov,avi,wmv|max:204800',
            'gallery_images.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,jfif,heic,heif,bmp,mp4,mov,avi,wmv|max:204800',
            'preview_audio_file' => 'nullable|file|mimes:mp3,wav,ogg,mp4|max:102400',
            'preview_pdf_file' => 'nullable|file|mimes:pdf|max:102400',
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
            'is_digital',
            'is_external',
            'external_url',
            'external_button_text',
            'preview_audio',
            'preview_pdf',
            'author',
            'narrator',
            'listening_length',
            'publication_date',
            'language',
            'publisher',
            'book_format',
            'book_pricing',
            'custom_attributes',
            'weight',
            'length',
            'width',
            'height',
            'meta_title',
            'meta_description',
            'meta_keywords',
        ]);

        if ($request->product_type === 'book') {
            $pricing = $request->book_pricing ?? [];
            foreach ($pricing as $index => &$item) {
                if ($request->hasFile("book_pricing_files.{$index}")) {
                    try {
                        $file = $request->file("book_pricing_files.{$index}");
                        $res = $cloudinary->upload($file, 'book_assets', 'auto');
                        $item['file_url'] = $res['secure_url'];
                        $item['file_name'] = $file->getClientOriginalName();
                        $item['type'] = 'file';
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Book asset upload failed: ' . $e->getMessage());
                    }
                }
            }
            $data['book_pricing'] = $pricing;
        }

        if ($request->hasFile('preview_audio_file')) {
            $audioRes = $cloudinary->upload($request->file('preview_audio_file'), 'product_previews', 'video');
            $data['preview_audio'] = $audioRes['secure_url'];
        }

        if ($request->hasFile('preview_pdf_file')) {
            $pdfRes = $cloudinary->upload($request->file('preview_pdf_file'), 'product_previews', 'auto');
            $data['preview_pdf'] = $pdfRes['secure_url'];
        }

        $data['is_digital'] = ($request->product_type === 'digital' || $request->product_type === 'book' || $request->is_digital);
        $data['is_external'] = ($request->product_type === 'external' || $request->is_external);

        $data['price'] = $data['price'] ?? 0;
        $data['stock'] = $data['stock'] ?? 0;

        $data['tags'] = $request->tags ? explode(',', $request->tags) : [];

        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $isCoverVideo = Str::startsWith($file->getMimeType(), 'video/');
            $uploadResult = $cloudinary->upload($file, 'products', 'auto');
            $data['image'] = $uploadResult['secure_url'];
            $data['is_cover_video'] = $isCoverVideo;
        }

        $data['is_best_seller'] = $request->has('is_best_seller');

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
                            $fileResult = $cloudinary->upload($file, 'digital_products', 'auto');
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
            foreach ($request->file('gallery_images') as $index => $file) {
                $type = Str::startsWith($file->getMimeType(), 'video/') ? 'video' : 'image';
                $galResult = $cloudinary->upload($file, 'product_gallery', 'auto');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $galResult['secure_url'],
                    'type' => $type,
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
                        $vRes = $cloudinary->upload($request->file("variants.{$index}.image"), 'product_variants');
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

        // Auto-sync Book Attributes for Specifications Tab
        if ($product->product_type === 'book') {
            $bookAttrs = [
                'Author' => $product->author,
                'Narrator' => $product->narrator,
                'Publisher' => $product->publisher,
                'Publication Date' => $product->publication_date ? \Carbon\Carbon::parse($product->publication_date)->format('M d, Y') : null,
                'Language' => $product->language,
                'Listening Length' => $product->listening_length,
                'Format' => $product->book_format,
            ];

            foreach ($bookAttrs as $name => $value) {
                if (!empty($value)) {
                    ProductAttribute::updateOrCreate(
                        ['product_id' => $product->id, 'attr_name' => $name],
                        ['attr_value' => $value]
                    );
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

        if (!in_array($status, ['active', 'inactive', 'published', 'draft'])) {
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
