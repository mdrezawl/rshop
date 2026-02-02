<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('resellers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->text('address')->nullable();
            $table->string('image')->nullable();
            $table->string('social_media')->nullable();
            $table->string('social_link')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('reseller_wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reseller_id')->unique();
            $table->decimal('balance', 10, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('reseller_id')->references('id')->on('resellers')->onDelete('cascade');
        });

        Schema::create('reseller_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reseller_id');
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('invoice_number')->unique();
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->decimal('delivery_charge', 10, 2)->default(0.00);
            $table->enum('payment_method', ['cash_on_delivery', 'bank_transfer', 'mobile_banking'])->default('cash_on_delivery');
            $table->string('account_number')->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->foreign('reseller_id')->references('id')->on('resellers')->onDelete('cascade');
        });

        Schema::create('reseller_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id');
            $table->string('product_name');
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('line_total', 10, 2);
            $table->timestamps();

            $table->foreign('invoice_id')->references('id')->on('reseller_invoices')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reseller_invoice_items');
        Schema::dropIfExists('reseller_invoices');
        Schema::dropIfExists('reseller_wallets');
        Schema::dropIfExists('resellers');
    }
};
