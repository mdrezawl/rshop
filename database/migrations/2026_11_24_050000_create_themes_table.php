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
        if (!Schema::hasTable('themes')) {
            Schema::create('themes', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('archetype')->default('ecommerce'); // ecommerce, business, blog, custom
                $table->text('description')->nullable();
                $table->string('author')->default('Rshop AI Studio');
                $table->string('version')->default('1.0.0');
                $table->string('preview_image')->nullable();
                $table->boolean('is_active')->default(false)->index();
                $table->boolean('is_system')->default(false); // protected from deletion
                $table->json('colors')->nullable();
                $table->json('typography')->nullable();
                $table->json('layout')->nullable();
                $table->longText('custom_css')->nullable();
                $table->longText('custom_js')->nullable();
                $table->json('home_sections')->nullable();
                $table->json('prompt_history')->nullable();
                $table->timestamp('mcp_synced_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
