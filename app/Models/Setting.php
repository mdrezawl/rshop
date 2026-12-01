<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'facebook_pixel_id',
        'home_page_content',
        'company_name',
        'logo',
        'email',
        'phone',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'tiktok_url',
        'twitter_url',
        'ga_property_id',
        'ga_service_account_json',
        'default_seller_commission',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'twitter_handle',
        'head_code',
        'body_code',
        'footer_code',
        'sitemap_enabled',
        'sitemap_include_products',
        'sitemap_frequency',
        'sitemap_priority',
        'currency_symbol',
        'currency_code',
        'mail_mailer',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'mail_incoming_host',
        'mail_incoming_port',
        'mail_incoming_type',
        'mail_incoming_encryption',
        'footer_about_title',
        'footer_about_description',
        'footer_col1_title',
        'footer_col1_links',
        'footer_col2_title',
        'footer_col2_links',
        'footer_newsletter_title',
        'footer_newsletter_text',
        'footer_payment_image',
        'footer_copyright_text',
        'address',
        'working_hours',
        'map_iframe',
        'android_min_version',
        'ios_min_version',
        'app_maintenance_mode',
        'global_commission_enabled',
        'default_affiliate_commission_rate',
        'min_affiliate_withdrawal',
        'min_seller_withdrawal',
        'openai_api_key',
        'openrouter_api_key',
        'ai_model',
        'ai_instruction',
        'default_ai_provider',
        'custom_css',
        'header_settings',
        'google_site_verification',
        'bing_site_verification',
        'yandex_site_verification',
        'pinterest_site_verification',
        'meta_robots',
        'canonical_url',
        'robots_txt_content',
        'schema_jsonld_custom',
        'schema_organization_type',
        'sitemap_include_categories',
        'sitemap_include_vendors',
        'sitemap_include_pages',
        'sitemap_categories_frequency',
        'sitemap_categories_priority',
        'sitemap_products_frequency',
        'sitemap_products_priority',
        'sitemap_pages_frequency',
        'sitemap_pages_priority',
        'enable_rich_snippets',
        'enable_breadcrumbs_schema',
    ];

    protected $casts = [
        'home_page_content' => 'array',
        'sitemap_enabled' => 'boolean',
        'sitemap_include_products' => 'boolean',
        'sitemap_include_categories' => 'boolean',
        'sitemap_include_vendors' => 'boolean',
        'sitemap_include_pages' => 'boolean',
        'enable_rich_snippets' => 'boolean',
        'enable_breadcrumbs_schema' => 'boolean',
        'footer_col1_links' => 'array',
        'footer_col2_links' => 'array',
        'app_maintenance_mode' => 'boolean',
        'global_commission_enabled' => 'boolean',
        'header_settings' => 'array',
    ];

    protected static $instance = null;

    public static function getInstance()
    {
        if (static::$instance) {
            return static::$instance;
        }

        try {
            static::$instance = static::first() ?: static::create([]);
            return static::$instance;
        } catch (\Exception $e) {
            return new static;
        }
    }
}
