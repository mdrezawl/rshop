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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('android_min_version')->default('1.0.0')->nullable();
            $table->string('ios_min_version')->default('1.0.0')->nullable();
            $table->boolean('app_maintenance_mode')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['android_min_version', 'ios_min_version', 'app_maintenance_mode']);
        });
    }
};
