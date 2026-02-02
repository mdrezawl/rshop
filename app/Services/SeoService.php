<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class SeoService
{
    protected $setting;

    public function __construct()
    {
        $this->setting = Setting::getInstance();
    }

    public function getMeta($model = null)
    {
        // defaults
        $meta = [
            'title' => $this->setting->meta_title ?? config('app.name'),
            'description' => $this->setting->meta_description,
            'keywords' => $this->setting->meta_keywords,
            'canonical' => Request::url(),
            'robots' => 'index, follow',
            'og_title' => $this->setting->og_title,
            'og_description' => $this->setting->og_description,
            'og_image' => $this->setting->og_image ? asset('storage/'.$this->setting->og_image) : null,
            'twitter_handle' => $this->setting->twitter_handle,
            'schema' => null,
        ];

        if ($model) {
            // Check for polymorphic relation first (future proof)
            if (method_exists($model, 'seoMeta') && $model->seoMeta) {
                $seo = $model->seoMeta;
                $meta['title'] = $seo->meta_title ?: $meta['title'];
                $meta['description'] = $seo->meta_description ?: $meta['description'];
                $meta['keywords'] = $seo->meta_keywords ?: $meta['keywords'];
                $meta['canonical'] = $seo->canonical_url ?: $meta['canonical'];
                $meta['robots'] = $seo->robots ?: $meta['robots'];
                $meta['og_title'] = $seo->og_title ?: $meta['og_title'];
                $meta['og_description'] = $seo->og_description ?: $meta['og_description'];
                $meta['og_image'] = $seo->og_image ? asset('storage/'.$seo->og_image) : $meta['og_image'];
                $meta['schema'] = $seo->schema_jsonld;
            }
            // Fallback to direct columns (current Product implementation)
            elseif (isset($model->meta_title)) {
                $meta['title'] = $model->meta_title ?: $model->name.' | '.config('app.name');
                $meta['description'] = $model->meta_description ?: Str::limit(strip_tags($model->description ?? $model->short_description), 160);
                $meta['keywords'] = $model->meta_keywords ?: $meta['keywords'];

                // Smart defaults for Products
                if (get_class($model) === 'App\Models\Product') {
                    $meta['og_image'] = $model->image ? (strpos($model->image, 'http') === 0 ? $model->image : asset('uploads/'.$model->image)) : $meta['og_image'];
                    $meta['og_title'] = $meta['title'];
                    $meta['og_description'] = $meta['description'];
                }
            }
        }

        return (object) $meta;
    }

    public function generateProductSchema($product)
    {
        $schema = [
            '@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => $product->image ? (strpos($product->image, 'http') === 0 ? $product->image : asset('uploads/'.$product->image)) : null,
            'description' => strip_tags($product->short_description),
            'brand' => [
                '@type' => 'Brand',
                'name' => $product->brand ?? config('app.name'),
            ],
            'sku' => $product->sku ?? $product->id,
            'offers' => [
                '@type' => 'Offer',
                'url' => route('product.show', $product->slug), // Assuming this route exists
                'priceCurrency' => 'BDT',
                'price' => $product->discount_price > 0 ? $product->discount_price : $product->price,
                'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ];

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
