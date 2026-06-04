<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->string('qr_token')->nullable()->unique()->after('estado');
            $table->timestamp('qr_token_expires_at')->nullable()->after('qr_token');
            $table->boolean('qr_token_used')->default(false)->after('qr_token_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropColumn(['qr_token', 'qr_token_expires_at', 'qr_token_used']);
        });
    }
};