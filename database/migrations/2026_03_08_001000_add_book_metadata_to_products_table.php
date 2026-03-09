<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('author')->nullable()->after('preview_pdf');
            $table->string('narrator')->nullable()->after('author');
            $table->string('listening_length')->nullable()->after('narrator');
            $table->date('publication_date')->nullable()->after('listening_length');
            $table->string('language')->nullable()->after('publication_date');
            $table->string('publisher')->nullable()->after('language');
            $table->string('book_format')->nullable()->after('publisher'); // e.g., Unabridged, Deluxe Edition
            $table->boolean('is_best_seller')->default(false)->after('book_format');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'author',
                'narrator',
                'listening_length',
                'publication_date',
                'language',
                'publisher',
                'book_format',
                'is_best_seller'
            ]);
        });
    }
};
