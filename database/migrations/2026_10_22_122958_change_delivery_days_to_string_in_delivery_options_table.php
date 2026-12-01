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
        if (Schema::hasTable('delivery_options') && Schema::hasColumn('delivery_options', 'delivery_days')) {
            Schema::table('delivery_options', function (Blueprint $table) {
                $table->string('delivery_days', 50)->default('2-3 Days')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('delivery_options') && Schema::hasColumn('delivery_options', 'delivery_days')) {
            Schema::table('delivery_options', function (Blueprint $table) {
                $table->integer('delivery_days')->default(3)->change();
            });
        }
    }
};
