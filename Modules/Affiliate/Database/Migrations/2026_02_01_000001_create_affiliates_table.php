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
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('affiliate_code')->unique();
            $table->enum('status', ['pending', 'active', 'suspended', 'rejected'])->default('pending');
            $table->decimal('commission_rate', 5, 2)->default(10.00); // Percentage
            $table->decimal('total_earnings', 10, 2)->default(0.00);
            $table->decimal('pending_earnings', 10, 2)->default(0.00);
            $table->decimal('paid_earnings', 10, 2)->default(0.00);
            $table->integer('total_clicks')->default(0);
            $table->integer('total_conversions')->default(0);
            $table->text('payment_details')->nullable(); // Bank info, PayPal, etc.
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliates');
    }
};
