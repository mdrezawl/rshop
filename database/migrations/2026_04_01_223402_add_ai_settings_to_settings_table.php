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
            $table->string('openai_api_key')->nullable()->after('meta_keywords');
            $table->string('openrouter_api_key')->nullable()->after('openai_api_key');
            $table->string('ai_model')->nullable()->default('gpt-4o-mini')->after('openrouter_api_key');
            $table->longText('ai_instruction')->nullable()->after('ai_model');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['openai_api_key', 'openrouter_api_key', 'ai_model', 'ai_instruction']);
        });
    }
};
