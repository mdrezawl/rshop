<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'is_menu',
        'is_header',
        'is_under_slider',
        'attributes_schema',
    ];

    protected $casts = [
        'is_menu' => 'boolean',
        'is_header' => 'boolean',
        'is_under_slider' => 'boolean',
        'attributes_schema' => 'array',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_categories');
    }

    public function productsByName()
    {
        return $this->hasMany(Product::class, 'category', 'name');
    }
}
