<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add seller_id to coupons table
        if (Schema::hasTable('coupons') && !Schema::hasColumn('coupons', 'seller_id')) {
            Schema::table('coupons', function (Blueprint $table) {
                $table->unsignedBigInteger('seller_id')->nullable()->after('id');
                $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            });
        }

        // 2. Add shipping and delivery fields to seller_shop_settings table
        if (Schema::hasTable('seller_shop_settings')) {
            Schema::table('seller_shop_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('seller_shop_settings', 'shipping_type')) {
                    $table->string('shipping_type')->default('flat')->after('shop_layout');
                }
                if (!Schema::hasColumn('seller_shop_settings', 'shipping_fee')) {
                    $table->decimal('shipping_fee', 10, 2)->default(0.00)->after('shipping_type');
                }
                if (!Schema::hasColumn('seller_shop_settings', 'inside_city_shipping_fee')) {
                    $table->decimal('inside_city_shipping_fee', 10, 2)->default(0.00)->after('shipping_fee');
                }
                if (!Schema::hasColumn('seller_shop_settings', 'outside_city_shipping_fee')) {
                    $table->decimal('outside_city_shipping_fee', 10, 2)->default(0.00)->after('inside_city_shipping_fee');
                }
                if (!Schema::hasColumn('seller_shop_settings', 'free_shipping_min_amount')) {
                    $table->decimal('free_shipping_min_amount', 10, 2)->nullable()->after('outside_city_shipping_fee');
                }
                if (!Schema::hasColumn('seller_shop_settings', 'estimated_delivery_days')) {
                    $table->string('estimated_delivery_days')->default('2-4 Business Days')->after('free_shipping_min_amount');
                }
                if (!Schema::hasColumn('seller_shop_settings', 'location_shipping_rates')) {
                    $table->json('location_shipping_rates')->nullable()->after('estimated_delivery_days');
                }
            });
        }

        // 3. Create seller_banners table for shop promotional banners & links
        if (!Schema::hasTable('seller_banners')) {
            Schema::create('seller_banners', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('seller_id');
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->string('image');
                $table->string('link')->nullable();
                $table->string('button_text')->nullable()->default('Shop Now');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            });
        }

        // 4. Add tracking and shipping details to orders table
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'tracking_number')) {
                    $table->string('tracking_number')->nullable()->after('order_status');
                }
                if (!Schema::hasColumn('orders', 'courier_name')) {
                    $table->string('courier_name')->nullable()->after('tracking_number');
                }
                if (!Schema::hasColumn('orders', 'tracking_url')) {
                    $table->string('tracking_url')->nullable()->after('courier_name');
                }
                if (!Schema::hasColumn('orders', 'shipping_notes')) {
                    $table->text('shipping_notes')->nullable()->after('tracking_url');
                }
                if (!Schema::hasColumn('orders', 'shipped_at')) {
                    $table->dateTime('shipped_at')->nullable()->after('shipping_notes');
                }
                if (!Schema::hasColumn('orders', 'delivered_at')) {
                    $table->dateTime('delivered_at')->nullable()->after('shipped_at');
                }
            });
        }

        // 5. Create order_tracking_updates table for granular timeline tracking
        if (!Schema::hasTable('order_tracking_updates')) {
            Schema::create('order_tracking_updates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->string('status');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('location')->nullable();
                $table->timestamps();

                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_tracking_updates');
        Schema::dropIfExists('seller_banners');

        if (Schema::hasTable('coupons') && Schema::hasColumn('coupons', 'seller_id')) {
            Schema::table('coupons', function (Blueprint $table) {
                $table->dropForeign(['seller_id']);
                $table->dropColumn('seller_id');
            });
        }

        if (Schema::hasTable('seller_shop_settings')) {
            Schema::table('seller_shop_settings', function (Blueprint $table) {
                $table->dropColumn([
                    'shipping_type',
                    'shipping_fee',
                    'inside_city_shipping_fee',
                    'outside_city_shipping_fee',
                    'free_shipping_min_amount',
                    'estimated_delivery_days',
                    'location_shipping_rates',
                ]);
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn([
                    'tracking_number',
                    'courier_name',
                    'tracking_url',
                    'shipping_notes',
                    'shipped_at',
                    'delivered_at',
                ]);
            });
        }
    }
};
