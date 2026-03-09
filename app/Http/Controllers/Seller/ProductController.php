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
            'product_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,mp4,mov,avi,wmv|max:204800',
            'gallery_images.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,mp4,mov,avi,wmv|max:204800',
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
            $uploadResult = $cloudinary->upload($file->getRealPath(), 'products', 'auto');
            $imageUrl = $uploadResult['secure_url'];
            $isCoverVideo = Str::startsWith($file->getMimeType(), 'video/');
        }

        $slug = Str::slug($request->name) . '-' . time() . '-' . Str::random(4);

        $previewAudio = $request->preview_audio;
        if ($request->hasFile('preview_audio_file')) {
            $audioRes = $cloudinary->upload($request->file('preview_audio_file')->getRealPath(), 'product_previews', 'video');
            $previewAudio = $audioRes['secure_url'];
        }

        $previewPdf = $request->preview_pdf;
        if ($request->hasFile('preview_pdf_file')) {
            $pdfRes = $cloudinary->upload($request->file('preview_pdf_file')->getRealPath(), 'product_previews', 'auto');
            $previewPdf = $pdfRes['secure_url'];
        }

        $bookPricing = $request->book_pricing;
        if ($request->product_type === 'book' && is_array($bookPricing)) {
            foreach ($bookPricing as $index => &$item) {
                if ($request->hasFile("book_pricing_files.{$index}")) {
                    try {
                        $file = $request->file("book_pricing_files.{$index}");
                        $res = $cloudinary->upload($file->getRealPath(), 'book_assets', 'auto');
                        $item['file_url'] = $res['secure_url'];
                        $item['file_name'] = $file->getClientOriginalName();
                        $item['type'] = 'file';
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Seller book asset upload failed: ' . $e->getMessage());
                    }
                }
            }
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
            'category' => $request->category,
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

        // Handle Gallery Media (Images & Videos)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                try {
                    $galResult = $cloudinary->upload($file->getRealPath(), 'product_gallery', 'auto');
                    $type = Str::startsWith($file->getMimeType(), 'video/') ? 'video' : 'image';
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $galResult['secure_url'],
                        'type' => $type,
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
            'product_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,mp4,mov,avi,wmv|max:204800',
            'gallery_images.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,mp4,mov,avi,wmv|max:204800',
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
                        $res = $cloudinary->upload($file->getRealPath(), 'book_assets', 'auto');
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
            $audioRes = $cloudinary->upload($request->file('preview_audio_file')->getRealPath(), 'product_previews', 'video');
            $data['preview_audio'] = $audioRes['secure_url'];
        }

        if ($request->hasFile('preview_pdf_file')) {
            $pdfRes = $cloudinary->upload($request->file('preview_pdf_file')->getRealPath(), 'product_previews', 'auto');
            $data['preview_pdf'] = $pdfRes['secure_url'];
        }

        $data['is_digital'] = ($request->product_type === 'digital' || $request->product_type === 'book' || $request->is_digital);
        $data['is_external'] = ($request->product_type === 'external' || $request->is_external);

        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $uploadResult = $cloudinary->upload($file->getRealPath(), 'products', 'auto');
            $data['image'] = $uploadResult['secure_url'];
            $data['is_cover_video'] = Str::startsWith($file->getMimeType(), 'video/');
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

        // Handle Gallery Media (Images & Videos)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                try {
                    $galResult = $cloudinary->upload($file->getRealPath(), 'product_gallery', 'auto');
                    $type = Str::startsWith($file->getMimeType(), 'video/') ? 'video' : 'image';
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
                                $uploadResult = $cloudinary->upload($request->file("variants.{$index}.image")->getRealPath(), 'products/variants');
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
}
