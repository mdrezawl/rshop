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
use Illuminate\Support\Facades\DB;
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

        $slug = Str::slug($request->name) . '-' . time() . '-' . Str::random(4);

        $previewAudio = $request->preview_audio;
        if ($request->hasFile('preview_audio_file')) {
            $audioRes = $cloudinary->upload($request->file('preview_audio_file'), 'product_previews', 'video');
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
                        \Illuminate\Support\Facades\Log::error('Seller book asset upload failed: ' . $e->getMessage());
                    }
                }
            }
        }

        // --- UPLOAD ALL OTHER ASSETS BEFORE TRANSACTION ---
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
                        \Illuminate\Support\Facades\Log::error('Seller digital file upload failed: ' . $e->getMessage());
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
                    \Illuminate\Support\Facades\Log::error('Seller gallery upload failed: ' . $e->getMessage());
                }
            }
        }

        $variantsData = [];
        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $index => $variantData) {
                $variantImg = null;
                if ($request->hasFile("variants.{$index}.image")) {
                    try {
                        $vRes = $cloudinary->upload($request->file("variants.{$index}.image"), 'products/variants');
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
        $status = 'active'; // For sellers, auto-approve to active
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
            'sku' => $request->sku,
            'brand' => $request->brand,
            'category' => $categoryName,
            'stock' => $request->stock ?? 0,
            'image' => $imageUrl,
            'is_cover_video' => $isCoverVideo,
            'is_admin_product' => false,
            'seller_id' => $seller->id,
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
            'tags' => $request->tags ? (is_array($request->tags) ? $request->tags : explode(',', $request->tags)) : [],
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
                        'price' => $variant['price'] ?? 0,
                        'stock' => $variant['stock'] ?? 0,
                        'color' => $variant['color'] ?? null,
                        'size' => $variant['size'] ?? null,
                        'attributes' => $variant['attributes'] ?? null,
                        'image' => $variant['uploaded_image'] ?? null,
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

            DB::commit();

            return redirect()->route('seller.products.index')
                ->with('success', $status === 'draft' ? 'Product saved as draft!' : 'Product created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Seller product storage failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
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
            'meta_keywords'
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
                        \Illuminate\Support\Facades\Log::error('Seller book asset upload failed: ' . $e->getMessage());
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

        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $isCoverVideo = Str::startsWith($file->getMimeType(), 'video/');
            $uploadResult = $cloudinary->upload($file, 'products', 'auto');
            $data['image'] = $uploadResult['secure_url'];
            $data['is_cover_video'] = $isCoverVideo;
        }

        if ($request->has('tags')) {
            $data['tags'] = is_array($request->tags) ? $request->tags : explode(',', $request->tags);
        }

        $data['is_best_seller'] = $request->has('is_best_seller');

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
                            $fileResult = $cloudinary->upload($file, 'digital_products', 'auto');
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

        // Handle Gallery Media (Images & Videos)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                try {
                    $type = Str::startsWith($file->getMimeType(), 'video/') ? 'video' : 'image';
                    $galResult = $cloudinary->upload($file, 'product_gallery', 'auto');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $galResult['secure_url'],
                        'type' => $type,
                        'sort_order' => $product->images()->count() + $index,
                        'is_primary' => false,
                    ]);
                } catch (\Exception $e) {
                }
            }
        }

        // Handle Variants
        if ($request->product_type === 'variable') {
            $submittedVariantIds = [];

            if ($request->has('variants') && is_array($request->variants)) {
                foreach ($request->variants as $index => $variantData) {
                    if (!empty($variantData['name'])) {
                        $variantImg = $variantData['existing_image'] ?? null;
                        if ($request->hasFile("variants.{$index}.image")) {
                            try {
                                $uploadResult = $cloudinary->upload($request->file("variants.{$index}.image"), 'products/variants');
                                $variantImg = $uploadResult['secure_url'];
                            } catch (\Exception $e) {
                            }
                        }

                        $variantAttrs = [
                            'name' => $variantData['name'],
                            'price' => $variantData['price'] ?? 0,
                            'stock' => $variantData['stock'] ?? 0,
                            'color' => $variantData['color'] ?? null,
                            'size' => $variantData['size'] ?? null,
                            'attributes' => $variantData['attributes'] ?? null,
                            'image' => $variantImg,
                        ];

                        if (!empty($variantData['id'])) {
                            $variant = ProductVariant::where('product_id', $product->id)->find($variantData['id']);
                            if ($variant) {
                                $variant->update($variantAttrs);
                                $submittedVariantIds[] = $variant->id;
                            }
                        } else {
                            $variant = $product->variants()->create($variantAttrs);
                            $submittedVariantIds[] = $variant->id;
                        }
                    }
                }
            }

            // Delete variants that were removed
            $product->variants()->whereNotIn('id', $submittedVariantIds)->delete();

            // Recalculate main product metrics
            $totalStock = $product->variants()->sum('stock');
            $minPrice = $product->variants()->min('price');
            $product->update([
                'stock' => $totalStock,
                'price' => $minPrice ?? 0
            ]);
        } else {
            // Product is not variable anymore, delete all variants
            $product->variants()->delete();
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
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $seller = Auth::guard('seller')->user();
        $file = $request->file('csv_file');
        
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $importedCount = 0;

        if ($header) {
            // Normalize header
            $header = array_map(function($val) { return trim(strtolower($val)); }, $header);
            
            while (($row = fgetcsv($handle)) !== false) {
                if (count($header) !== count($row)) {
                    continue; // Skip invalid rows
                }
                $data = array_combine($header, $row);
                
                if (empty($data['name'])) {
                    continue; // Skip if name is empty
                }

                $categoryName = !empty($data['category']) ? $data['category'] : 'Uncategorized';
                $uncat = Category::firstOrCreate(['name' => $categoryName], ['slug' => Str::slug($categoryName)]);

                $product = Product::create([
                    'seller_id' => $seller->id,
                    'name' => $data['name'],
                    'slug' => Str::slug($data['name']) . '-' . time() . '-' . Str::random(4),
                    'short_description' => $data['short_description'] ?? null,
                    'description' => $data['description'] ?? 'No description',
                    'price' => $data['price'] ?? 0,
                    'discount_price' => $data['discount_price'] ?? null,
                    'sku' => $data['sku'] ?? null,
                    'brand' => $data['brand'] ?? null,
                    'category' => $categoryName,
                    'stock' => isset($data['stock']) ? (int)$data['stock'] : 0,
                    'product_type' => $data['product_type'] ?? 'simple',
                    'status' => 'active',
                    'is_admin_product' => false,
                    'is_digital' => false,
                    'is_external' => false,
                    'image' => $data['image'] ?? null,
                ]);

                $product->categories()->sync([$uncat->id]);
                $importedCount++;
            }
        }
        
        fclose($handle);

        return redirect()->route('seller.products.index')
            ->with('success', "{$importedCount} products imported successfully!");
    }
}
