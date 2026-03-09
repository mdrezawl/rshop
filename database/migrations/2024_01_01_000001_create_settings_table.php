<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('facebook_pixel_id')->nullable();
            $table->text('home_page_content')->nullable();
            $table->string('company_name')->default('rubbyanbd');
            $table->string('email')->default('gadgetexpress.onlineshop@gmail.com');
            $table->string('phone')->default('+31684328575');
            $table->string('facebook_url')->default('https://www.facebook.com/gadgetexpress07');
            $table->string('instagram_url')->default('#');
            $table->string('linkedin_url')->default('#');
            $table->string('youtube_url')->default('#');
            $table->string('tiktok_url')->default('#');
            $table->string('twitter_url')->default('#');
            $table->string('ga_property_id')->nullable();
            $table->text('ga_service_account_json')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            'id' => 1,
            'company_name' => 'rubbyanbd',
            'email' => 'gadgetexpress.onlineshop@gmail.com',
            'phone' => '+31684328575',
            'facebook_url' => 'https://www.facebook.com/gadgetexpress07',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
