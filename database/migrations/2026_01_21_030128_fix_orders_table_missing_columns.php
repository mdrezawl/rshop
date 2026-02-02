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
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'delivery_option_id')) {
                $table->unsignedBigInteger('delivery_option_id')->nullable()->after('coupon_discount');
                $table->foreign('delivery_option_id')->references('id')->on('delivery_options')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['delivery_option_id']);
            $table->dropColumn('delivery_option_id');
        });
    }
};
