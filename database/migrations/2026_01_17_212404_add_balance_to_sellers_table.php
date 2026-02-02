<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->decimal('balance', 10, 2)->default(0)->after('status');
            $table->decimal('pending_balance', 10, 2)->default(0)->after('balance');
        });
    }

    public function down()
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['balance', 'pending_balance']);
        });
    }
};
