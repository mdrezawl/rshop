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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('mail_incoming_host')->nullable();
            $table->string('mail_incoming_port')->nullable();
            $table->string('mail_incoming_type')->nullable()->default('imap'); // imap or pop3
            $table->string('mail_incoming_encryption')->nullable()->default('ssl');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'mail_incoming_host',
                'mail_incoming_port',
                'mail_incoming_type',
                'mail_incoming_encryption'
            ]);
        });
    }
};
