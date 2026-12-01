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
        Schema::table('affiliates', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('name');
            $table->string('profile_image')->nullable()->after('password');
            
            // Payment Information
            $table->string('bank_name')->nullable()->after('payment_details');
            $table->string('account_number')->nullable()->after('bank_name');
            $table->string('routing_code')->nullable()->after('account_number');
            $table->string('paypal_email')->nullable()->after('routing_code');
            $table->string('payoneer_email')->nullable()->after('paypal_email');
            
            // Address Information
            $table->string('country')->nullable()->after('payoneer_email');
            $table->string('city')->nullable()->after('country');
            $table->text('address')->nullable()->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'profile_image',
                'bank_name',
                'account_number',
                'routing_code',
                'paypal_email',
                'payoneer_email',
                'country',
                'city',
                'address'
            ]);
        });
    }
};
