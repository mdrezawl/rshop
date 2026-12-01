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
        // Default values from global settings
        $meta = [
            'title' => $this->setting->meta_title ?? config('app.name'),
            'description' => $this->setting->meta_description ?? 'Welcome to ' . config('app.name') . ' - your premier online shopping destination.',
            'keywords' => $this->setting->meta_keywords ?? 'ecommerce, online shop, store, buy online',
            'canonical' => $this->setting->canonical_url ?: Request::url(),
            'robots' => $this->setting->meta_robots ?: 'index, follow',
            'og_title' => $this->setting->og_title ?: ($this->setting->meta_title ?? config('app.name')),
            'og_description' => $this->setting->og_description ?: $this->setting->meta_description,
            'og_image' => $this->setting->og_image ? asset('storage/' . $this->setting->og_image) : null,
            'twitter_handle' => $this->setting->twitter_handle,
            'twitter_title' => $this->setting->og_title ?: ($this->setting->meta_title ?? config('app.name')),
            'twitter_description' => $this->setting->og_description ?: $this->setting->meta_description,
            'twitter_image' => $this->setting->og_image ? asset('storage/' . $this->setting->og_image) : null,
            'google_site_verification' => $this->setting->google_site_verification,
            'bing_site_verification' => $this->setting->bing_site_verification,
            'yandex_site_verification' => $this->setting->yandex_site_verification,
            'pinterest_site_verification' => $this->setting->pinterest_site_verification,
            'head_code' => $this->setting->head_code,
            'body_code' => $this->setting->body_code,
            'footer_code' => $this->setting->footer_code,
            'schema' => null,
            'custom_schema' => $this->setting->schema_jsonld_custom,
        ];

        if ($model) {
            // Check polymorphic relation first
            if (method_exists($model, 'seoMeta') && $model->seoMeta) {
                $seo = $model->seoMeta;
                $meta['title'] = $seo->meta_title ?: $meta['title'];
                $meta['description'] = $seo->meta_description ?: $meta['description'];
                $meta['keywords'] = $seo->meta_keywords ?: $meta['keywords'];
                $meta['canonical'] = $seo->canonical_url ?: $meta['canonical'];
                $meta['robots'] = $seo->robots ?: $meta['robots'];
                $meta['og_title'] = $seo->og_title ?: $meta['og_title'];
                $meta['og_description'] = $seo->og_description ?: $meta['og_description'];
                $meta['og_image'] = $seo->og_image ? asset('storage/' . $seo->og_image) : $meta['og_image'];
                $meta['twitter_title'] = $seo->twitter_title ?: $meta['twitter_title'];
                $meta['twitter_description'] = $seo->twitter_description ?: $meta['twitter_description'];
                $meta['twitter_image'] = $seo->twitter_image ? asset('storage/' . $seo->twitter_image) : $meta['twitter_image'];
                $meta['schema'] = $seo->schema_jsonld;
            }
            // Fallback for Product model
            elseif ($model instanceof \App\Models\Product) {
                $meta['title'] = ($model->meta_title ?: $model->name) . ' | ' . config('app.name');
                $descSource = $model->meta_description ?: ($model->short_description ?: $model->description);
                $meta['description'] = Str::limit(strip_tags($descSource ?? ''), 160);
                $meta['keywords'] = $model->meta_keywords ?: $meta['keywords'];

                $productImg = $model->main_image ?: $model->image;
                if ($productImg) {
                    $meta['og_image'] = str_starts_with($productImg, 'http') ? $productImg : asset('storage/' . $productImg);
                    $meta['twitter_image'] = $meta['og_image'];
                }
                $meta['og_title'] = $meta['title'];
                $meta['og_description'] = $meta['description'];
                $meta['twitter_title'] = $meta['title'];
                $meta['twitter_description'] = $meta['description'];
                
                if ($this->setting->enable_rich_snippets) {
                    $meta['schema'] = $this->generateProductSchema($model);
                }
            }
            // Fallback for Category model
            elseif ($model instanceof \App\Models\Category) {
                $meta['title'] = ($model->meta_title ?: $model->name) . ' - Shop by Category | ' . config('app.name');
                $meta['description'] = Str::limit(strip_tags($model->meta_description ?: $model->description ?: 'Browse ' . $model->name . ' collection at ' . config('app.name')), 160);
                if ($model->image) {
                    $meta['og_image'] = str_starts_with($model->image, 'http') ? $model->image : asset('storage/' . $model->image);
                    $meta['twitter_image'] = $meta['og_image'];
                }
            }
            // Fallback for Page model
            elseif ($model instanceof \App\Models\Page) {
                $meta['title'] = ($model->meta_title ?: $model->title) . ' | ' . config('app.name');
                $meta['description'] = Str::limit(strip_tags($model->meta_description ?: $model->content), 160);
            }
        }

        return (object) $meta;
    }

    public function generateOrganizationSchema()
    {
        $orgType = $this->setting->schema_organization_type ?: 'OnlineStore';
        $logo = $this->setting->logo ? asset('storage/' . $this->setting->logo) : asset('logo.png');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $orgType,
            'name' => $this->setting->company_name ?: config('app.name'),
            'url' => url('/'),
            'logo' => $logo,
            'description' => $this->setting->meta_description,
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $this->setting->phone ?? '',
                'contactType' => 'customer service',
                'email' => $this->setting->email ?? '',
            ],
            'sameAs' => array_values(array_filter([
                $this->setting->facebook_url,
                $this->setting->instagram_url,
                $this->setting->twitter_url,
                $this->setting->linkedin_url,
                $this->setting->youtube_url,
                $this->setting->tiktok_url,
            ]))
        ];

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function generateWebsiteSchema()
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $this->setting->company_name ?: config('app.name'),
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/products?q={search_term_string}'),
                'query-input' => 'required name=search_term_string'
            ]
        ];

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function generateProductSchema($product)
    {
        $currency = $this->setting->currency_code ?: 'USD';
        $img = $product->main_image ?: $product->image;
        $imageUrl = $img ? (str_starts_with($img, 'http') ? $img : asset('storage/' . $img)) : null;

        $schema = [
            '@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => $imageUrl ? [$imageUrl] : [],
            'description' => strip_tags($product->short_description ?: $product->description ?: $product->name),
            'brand' => [
                '@type' => 'Brand',
                'name' => $product->brand ?? ($product->seller->shop_name ?? config('app.name')),
            ],
            'sku' => $product->sku ?? ('SKU-' . $product->id),
            'offers' => [
                '@type' => 'Offer',
                'url' => route('product.show', $product->slug ?? $product->id),
                'priceCurrency' => $currency,
                'price' => number_format((float)($product->discount_price > 0 ? $product->discount_price : $product->price), 2, '.', ''),
                'availability' => ($product->stock_quantity ?? $product->stock ?? 1) > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => $product->seller->shop_name ?? config('app.name')
                ]
            ],
        ];

        if (method_exists($product, 'reviews') && $product->reviews && $product->reviews()->count() > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($product->reviews()->avg('rating') ?: 5, 1),
                'reviewCount' => $product->reviews()->count(),
            ];
        }

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function generateBreadcrumbsSchema(array $items)
    {
        $list = [];
        $position = 1;
        foreach ($items as $name => $url) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $name,
                'item' => $url
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list
        ];

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
