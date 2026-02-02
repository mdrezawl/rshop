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
        if (Schema::hasTable('delivery_options')) {
            Schema::table('delivery_options', function (Blueprint $table) {
                if (!Schema::hasColumn('delivery_options', 'logo')) {
                    $table->string('logo')->nullable()->after('title');
                }
                if (Schema::hasColumn('delivery_options', 'location')) {
                    $table->dropColumn('location');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('delivery_options')) {
            Schema::table('delivery_options', function (Blueprint $table) {
                if (Schema::hasColumn('delivery_options', 'logo')) {
                    $table->dropColumn('logo');
                }
                if (!Schema::hasColumn('delivery_options', 'location')) {
                    $table->string('location')->nullable();
                }
            });
        }
    }
};
