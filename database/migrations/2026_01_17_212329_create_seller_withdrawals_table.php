<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('seller_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('withdrawal_method_id');
            $table->decimal('amount', 10, 2);
            $table->decimal('fee', 10, 2)->default(0);
            $table->decimal('net_amount', 10, 2); // Amount after fee
            $table->enum('status', ['pending', 'processing', 'completed', 'rejected'])->default('pending');
            $table->json('payment_details'); // Seller's payment info (bank account, PayPal email, etc.)
            $table->text('note')->nullable(); // Seller's note
            $table->text('admin_note')->nullable(); // Admin's note for rejection/processing
            $table->string('transaction_id')->nullable(); // Payment transaction ID
            $table->timestamp('processed_at')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable(); // Admin who processed
            $table->timestamps();

            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            $table->foreign('withdrawal_method_id')->references('id')->on('withdrawal_methods')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('seller_withdrawals');
    }
};
