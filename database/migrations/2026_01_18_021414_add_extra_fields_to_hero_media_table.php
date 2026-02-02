<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hero_media', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('title');
            $table->text('description')->nullable()->after('subtitle');
        });
    }

    public function down()
    {
        Schema::table('hero_media', function (Blueprint $table) {
            $table->dropColumn(['subtitle', 'description']);
        });
    }
};
