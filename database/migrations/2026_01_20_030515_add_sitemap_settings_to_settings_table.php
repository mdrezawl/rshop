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
            $table->boolean('sitemap_enabled')->default(true);
            $table->boolean('sitemap_include_products')->default(true);
            $table->string('sitemap_frequency')->default('weekly'); // daily, weekly, monthly
            $table->decimal('sitemap_priority', 2, 1)->default(0.8);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'sitemap_enabled',
                'sitemap_include_products',
                'sitemap_frequency',
                'sitemap_priority',
            ]);
        });
    }
};
