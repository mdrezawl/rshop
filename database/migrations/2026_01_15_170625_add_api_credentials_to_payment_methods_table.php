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
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->string('type')->default('manual')->after('name'); // manual, automated
            $table->string('client_id')->nullable()->after('image');
            $table->string('client_secret')->nullable()->after('client_id');
            $table->string('mode')->default('sandbox')->after('client_secret'); // sandbox, live
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn(['type', 'client_id', 'client_secret', 'mode']);
        });
    }
};
