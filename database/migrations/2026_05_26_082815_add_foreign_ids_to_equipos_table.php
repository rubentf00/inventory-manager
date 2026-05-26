<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->foreignId('categoria_id')
                ->nullable()
                ->after('categoria')
                ->constrained('categorias')
                ->nullOnDelete();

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
        Schema::table('equipos', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
            $table->dropForeign(['sede_id']);
            $table->dropForeign(['departamento_id']);
            $table->dropColumn(['categoria_id', 'sede_id', 'departamento_id']);
        });
    }
};