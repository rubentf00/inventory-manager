<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('sede_id')
                ->nullable()
                ->after('ubicacion')
                ->constrained('sedes')
                ->nullOnDelete();

            $table->foreignId('departamento_id')
                ->nullable()
                ->after('departamento')
                ->constrained('departamentos')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sede_id']);
            $table->dropForeign(['departamento_id']);
            $table->dropColumn(['sede_id', 'departamento_id']);
        });
    }
};