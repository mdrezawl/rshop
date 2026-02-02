<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->default(10.00)->after('pending_balance');
        });

        // Add default commission to settings
        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('default_seller_commission', 5, 2)->default(10.00)->after('ga_service_account_json');
        });
    }

    public function down()
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn('commission_rate');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('default_seller_commission');
        });
    }
};
