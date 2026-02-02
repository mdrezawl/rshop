<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('delivery_options', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location'); // inside/outside Dhaka or general
            $table->decimal('inside_price', 10, 2)->default(0.00);
            $table->decimal('outside_price', 10, 2)->default(0.00);
            $table->integer('delivery_days')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // cod, bkash, nagad, etc.
            $table->string('label'); // Display name
            $table->text('instructions')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('delivery_options');
    }
};
