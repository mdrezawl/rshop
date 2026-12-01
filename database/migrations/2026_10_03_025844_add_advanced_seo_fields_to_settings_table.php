<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('google_site_verification')->nullable();
            $table->string('bing_site_verification')->nullable();
            $table->string('yandex_site_verification')->nullable();
            $table->string('pinterest_site_verification')->nullable();
            $table->string('meta_robots')->default('index, follow')->nullable();
            $table->string('canonical_url')->nullable();
            $table->text('robots_txt_content')->nullable();
            $table->text('schema_jsonld_custom')->nullable();
            $table->string('schema_organization_type')->default('OnlineStore')->nullable();
            $table->boolean('sitemap_include_categories')->default(true);
            $table->boolean('sitemap_include_vendors')->default(true);
            $table->boolean('sitemap_include_pages')->default(true);
            $table->string('sitemap_categories_frequency')->default('weekly')->nullable();
            $table->decimal('sitemap_categories_priority', 3, 1)->default(0.8)->nullable();
            $table->string('sitemap_products_frequency')->default('daily')->nullable();
            $table->decimal('sitemap_products_priority', 3, 1)->default(0.9)->nullable();
            $table->string('sitemap_pages_frequency')->default('monthly')->nullable();
            $table->decimal('sitemap_pages_priority', 3, 1)->default(0.7)->nullable();
            $table->boolean('enable_rich_snippets')->default(true);
            $table->boolean('enable_breadcrumbs_schema')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
