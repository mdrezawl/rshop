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
        Schema::table('sellers', function (Blueprint $table) {
            $table->string('personal_id')->nullable()->after('status');
            $table->string('business_tax_id')->nullable()->after('personal_id');
            $table->string('business_entity_classification')->nullable()->after('business_tax_id');
            $table->string('non_us_entity_type')->nullable()->after('business_entity_classification');
            $table->string('gs1_company_prefix')->nullable()->after('non_us_entity_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn([
                'personal_id',
                'business_tax_id',
                'business_entity_classification',
                'non_us_entity_type',
                'gs1_company_prefix'
            ]);
        });
    }
};
