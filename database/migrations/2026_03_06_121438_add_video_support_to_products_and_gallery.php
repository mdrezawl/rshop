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
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_cover_video')->default(false)->after('image');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->string('type')->default('image')->after('image_url'); // 'image' or 'video'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_cover_video');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
