<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'discount_price',
        'reselling_price',
        'sku',
        'brand',
        'category',
        'stock',
        'image',
        'is_cover_video',
        'is_admin_product',
        'seller_id',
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
        'is_best_seller',
        'book_pricing',
        'status',
        'custom_attributes',
        'weight',
        'length',
        'width',
        'height',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'tags',
        'views',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'reselling_price' => 'decimal:2',
        'stock' => 'integer',
        'is_admin_product' => 'boolean',
        'custom_attributes' => 'array',
        'book_pricing' => 'array',
        'tags' => 'array',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function compareItems()
    {
        return $this->hasMany(CompareItem::class);
    }

    public function flashSaleProducts()
    {
        return $this->hasMany(FlashSaleProduct::class);
    }

    public function files()
    {
        return $this->hasMany(ProductFile::class);
    }

    public function bundledProducts()
    {
        return $this->belongsToMany(Product::class, 'product_bundles', 'parent_product_id', 'child_product_id')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    // Accessor for final price
    public function getFinalPriceAttribute()
    {
        if ($this->discount_price !== null && $this->discount_price < $this->price) {
            return $this->discount_price;
        }

        return $this->price;
    }

    // Accessor for discount percentage
    public function getDiscountPercentageAttribute()
    {
        if ($this->discount_price !== null && $this->discount_price < $this->price && $this->price > 0) {
            return round(($this->price - $this->discount_price) / $this->price * 100);
        }

        return 0;
    }

    /**
     * Inline SVG placeholder so broken external placeholders (via.placeholder.com) never leave blank cards.
     */
    public static function fallbackImageDataUri(): string
    {
        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">'
            . '<rect width="400" height="400" fill="#f8fafc"/>'
            . '<rect x="135" y="120" width="130" height="110" rx="12" fill="#e2e8f0"/>'
            . '<circle cx="170" cy="155" r="14" fill="#94a3b8"/>'
            . '<path d="M145 215 L185 175 L215 205 L235 185 L255 215 Z" fill="#64748b"/>'
            . '<text x="200" y="265" font-family="Inter,Arial,sans-serif" font-size="16" font-weight="600" fill="#64748b" text-anchor="middle">Product Image</text>'
            . '</svg>'
        );
    }

    /**
     * Resolve a raw image path/URL to a usable public URL, returning null for videos or missing local files.
     */
    protected static function resolveDisplayImage(?string $imageUrl): ?string
    {
        if (empty($imageUrl)) {
            return null;
        }

        $clean = trim($imageUrl);
        if (preg_match('/\.(mp4|webm|mov|avi)(\?.*)?$/i', $clean)) {
            return null;
        }

        if (str_contains($clean, 'via.placeholder.com')) {
            return null;
        }

        if (strpos($clean, 'http') === 0) {
            $parsedHost = parse_url($clean, PHP_URL_HOST);
            $parsedPath = parse_url($clean, PHP_URL_PATH) ?? '';
            if ($parsedHost && in_array($parsedHost, ['127.0.0.1', 'localhost']) && str_starts_with($parsedPath, '/uploads/')) {
                if (!file_exists(public_path(ltrim($parsedPath, '/')))) {
                    return null;
                }
                return asset(ltrim($parsedPath, '/'));
            }
            if ($parsedHost && str_contains($parsedHost, 'rubbyn.com') && str_starts_with($parsedPath, '/uploads/')) {
                if (!file_exists(public_path(ltrim($parsedPath, '/')))) {
                    return null;
                }
                return asset(ltrim($parsedPath, '/'));
            }
            return $clean;
        }

        $relative = ltrim($clean, '/');
        $uploadPath = str_starts_with($relative, 'uploads/') ? $relative : 'uploads/' . $relative;
        if (!file_exists(public_path($uploadPath))) {
            return null;
        }

        return asset($uploadPath);
    }

    /**
     * Whether this product has a valid non-placeholder display image.
     */
    public function hasValidDisplayImage(): bool
    {
        return !str_starts_with($this->mainImage, 'data:image/svg+xml');
    }

    // Accessor for main image
    public function getMainImageAttribute()
    {
        $images = $this->relationLoaded('images')
            ? $this->images->sortBy('sort_order')
            : $this->images()->orderBy('sort_order')->get();

        $orderedCandidates = collect()
            ->merge($images->where('is_primary', true))
            ->merge($images->where('cover', true))
            ->merge($images);

        foreach ($orderedCandidates as $img) {
            $resolved = self::resolveDisplayImage($img->image_url ?? null);
            if ($resolved) {
                return $resolved;
            }
        }

        $resolvedDirect = self::resolveDisplayImage($this->image ?? null);
        if ($resolvedDirect) {
            return $resolvedDirect;
        }

        return self::fallbackImageDataUri();
    }
}
