<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])
                ->default('aprobado')
                ->after('fecha_traspaso');

            $table->foreignId('from_sede_id')
                ->nullable()
                ->after('estado')
                ->constrained('sedes')
                ->nullOnDelete();

            $table->foreignId('to_sede_id')
                ->nullable()
                ->after('from_sede_id')
                ->constrained('sedes')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropForeign(['from_sede_id']);
            $table->dropForeign(['to_sede_id']);
            $table->dropColumn(['estado', 'from_sede_id', 'to_sede_id']);
        });
    }
};