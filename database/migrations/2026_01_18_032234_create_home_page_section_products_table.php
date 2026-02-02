<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_section_products', function (Blueprint $row) {
            $row->id();
            $row->foreignId('home_page_section_id')->constrained()->onDelete('cascade');
            $row->foreignId('product_id')->constrained()->onDelete('cascade');
            $row->integer('sort_order')->default(0);
            $row->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_section_products');
    }
};
