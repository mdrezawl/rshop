<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hero_media', function (Blueprint $table) {
            $table->string('bg_color')->nullable()->after('video_url');
        });
    }

    public function down()
    {
        Schema::table('hero_media', function (Blueprint $table) {
            $table->dropColumn('bg_color');
        });
    }
};
