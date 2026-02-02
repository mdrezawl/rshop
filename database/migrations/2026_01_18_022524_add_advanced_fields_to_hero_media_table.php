<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hero_media', function (Blueprint $table) {
            $table->string('image_2')->nullable()->after('image');
            $table->string('image_3')->nullable()->after('image_2');
            $table->string('badge_1_text')->nullable()->default('Verified Products')->after('description');
            $table->string('badge_2_text')->nullable()->default('2M+ Customers')->after('badge_1_text');
            $table->string('video_url')->nullable()->after('link_url');
        });
    }

    public function down()
    {
        Schema::table('hero_media', function (Blueprint $table) {
            $table->dropColumn(['image_2', 'image_3', 'badge_1_text', 'badge_2_text', 'video_url']);
        });
    }
};
