<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('withdrawal_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., Bank Transfer, PayPal, Stripe
            $table->string('code')->unique(); // e.g., bank_transfer, paypal, stripe
            $table->text('description')->nullable();
            $table->json('required_fields')->nullable(); // Fields seller needs to provide
            $table->decimal('min_amount', 10, 2)->default(0);
            $table->decimal('max_amount', 10, 2)->nullable();
            $table->decimal('fee_percentage', 5, 2)->default(0);
            $table->decimal('fee_fixed', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('processing_days')->default(3);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('withdrawal_methods');
    }
};
