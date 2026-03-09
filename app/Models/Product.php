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

    // Accessor for main image
    public function getMainImageAttribute()
    {
        $primary = $this->images()->where('is_primary', true)->first();
        if ($primary) {
            return $primary->image_url;
        }

        $cover = $this->images()->where('cover', true)->first();
        if ($cover) {
            return $cover->image_url;
        }

        $first = $this->images()->orderBy('sort_order')->first();
        if ($first) {
            return $first->image_url;
        }

        if ($this->image && strpos($this->image, 'http') === false) {
            return asset('storage/' . $this->image);
        }

        return $this->image ?: 'https://via.placeholder.com/600x600?text=No+Image';
    }
}
