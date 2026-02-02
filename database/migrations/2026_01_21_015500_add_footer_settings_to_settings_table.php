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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('footer_about_title')->nullable()->default('About Us');
            $table->text('footer_about_description')->nullable();

            $table->string('footer_col1_title')->nullable()->default('Customer Service');
            $table->json('footer_col1_links')->nullable(); // [{"label": "Link Name", "url": "http://..."}]

            $table->string('footer_col2_title')->nullable()->default('Quick Links');
            $table->json('footer_col2_links')->nullable();

            $table->string('footer_newsletter_title')->nullable()->default('Newsletter');
            $table->text('footer_newsletter_text')->nullable();

            $table->string('footer_copyright_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_about_title',
                'footer_about_description',
                'footer_col1_title',
                'footer_col1_links',
                'footer_col2_title',
                'footer_col2_links',
                'footer_newsletter_title',
                'footer_newsletter_text',
                'footer_copyright_text',
            ]);
        });
    }
};
