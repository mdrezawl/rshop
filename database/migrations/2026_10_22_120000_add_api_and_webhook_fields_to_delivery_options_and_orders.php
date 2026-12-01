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
        if (Schema::hasTable('delivery_options')) {
            Schema::table('delivery_options', function (Blueprint $table) {
                if (!Schema::hasColumn('delivery_options', 'provider')) {
                    $table->string('provider')->default('manual')->after('title');
                }
                if (!Schema::hasColumn('delivery_options', 'api_key')) {
                    $table->text('api_key')->nullable()->after('outside_price');
                }
                if (!Schema::hasColumn('delivery_options', 'api_secret')) {
                    $table->text('api_secret')->nullable()->after('api_key');
                }
                if (!Schema::hasColumn('delivery_options', 'api_endpoint')) {
                    $table->text('api_endpoint')->nullable()->after('api_secret');
                }
                if (!Schema::hasColumn('delivery_options', 'api_environment')) {
                    $table->string('api_environment')->default('live')->after('api_endpoint');
                }
                if (!Schema::hasColumn('delivery_options', 'api_credentials')) {
                    $table->json('api_credentials')->nullable()->after('api_environment');
                }
                if (!Schema::hasColumn('delivery_options', 'auto_send_order')) {
                    $table->boolean('auto_send_order')->default(false)->after('api_credentials');
                }
                if (!Schema::hasColumn('delivery_options', 'auto_send_status')) {
                    $table->string('auto_send_status')->default('confirmed')->after('auto_send_order');
                }
                if (!Schema::hasColumn('delivery_options', 'webhook_token')) {
                    $table->string('webhook_token')->nullable()->after('auto_send_status');
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'consignment_id')) {
                    $table->string('consignment_id')->nullable()->after('tracking_number');
                }
                if (!Schema::hasColumn('orders', 'courier_status')) {
                    $table->string('courier_status')->nullable()->after('courier_name');
                }
                if (!Schema::hasColumn('orders', 'courier_response')) {
                    $table->text('courier_response')->nullable()->after('shipping_notes');
                }
                if (!Schema::hasColumn('orders', 'dispatched_to_courier_at')) {
                    $table->timestamp('dispatched_to_courier_at')->nullable()->after('shipped_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('delivery_options')) {
            Schema::table('delivery_options', function (Blueprint $table) {
                $columns = [
                    'provider',
                    'api_key',
                    'api_secret',
                    'api_endpoint',
                    'api_environment',
                    'api_credentials',
                    'auto_send_order',
                    'auto_send_status',
                    'webhook_token'
                ];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('delivery_options', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $columns = [
                    'consignment_id',
                    'courier_status',
                    'courier_response',
                    'dispatched_to_courier_at'
                ];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('orders', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
