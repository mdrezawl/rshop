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
        // 1. Subscription Plans
        if (!Schema::hasTable('subscription_plans')) {
            Schema::create('subscription_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // e.g., Basic, Pro, Enterprise
                $table->string('slug')->unique();
                $table->enum('billing_cycle', ['monthly', 'quarterly', 'semi_annual', 'annual']);
                $table->decimal('price', 10, 2);
                $table->text('description')->nullable();
                $table->json('features')->nullable(); // List of features
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 2. Seller Subscriptions
        if (!Schema::hasTable('seller_subscriptions')) {
            Schema::create('seller_subscriptions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('seller_id');
                $table->unsignedBigInteger('plan_id');
                $table->date('start_date');
                $table->date('end_date');
                $table->decimal('amount_paid', 10, 2);
                $table->string('payment_method')->nullable(); // e.g., stripe, paypal
                $table->string('transaction_id')->nullable();
                $table->enum('status', ['active', 'expired', 'cancelled', 'pending'])->default('pending');
                $table->boolean('auto_renew')->default(false);
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();

                $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
                $table->foreign('plan_id')->references('id')->on('subscription_plans')->onDelete('restrict');
            });
        }

        // 3. Commission Fields in Sellers Table
        Schema::table('sellers', function (Blueprint $table) {
            if (!Schema::hasColumn('sellers', 'is_commission_enabled')) {
                $table->boolean('is_commission_enabled')->default(true)->after('commission_rate');
            }
        });

        // 4. Global Commission Settings
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'global_commission_enabled')) {
                $table->boolean('global_commission_enabled')->default(true);
            }
        });

        // 5. Commission in Orders
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'commission_amount')) {
                $table->decimal('commission_amount', 10, 2)->default(0.00)->after('total_price');
                $table->decimal('commission_rate_applied', 5, 2)->default(0.00)->after('commission_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['commission_amount', 'commission_rate_applied']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['global_commission_rate', 'global_commission_enabled']);
        });

        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'is_commission_enabled']);
        });

        Schema::dropIfExists('seller_subscriptions');
        Schema::dropIfExists('subscription_plans');
    }
};
