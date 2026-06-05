<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up(): void
    {
        DB::statement("ALTER TABLE equipos MODIFY COLUMN estado ENUM(
            'en_uso',
            'en_almacen',
            'en_reparacion',
            'baja',
            'en_transito',
            'pendiente_traspaso',
            'pendiente_envio',
            'pendiente_revision'
        ) DEFAULT 'en_almacen'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE equipos MODIFY COLUMN estado ENUM(
            'en_uso',
            'en_almacen',
            'en_reparacion',
            'baja',
            'en_transito',
            'pendiente_traspaso',
            'pendiente_envio'
        ) DEFAULT 'en_almacen'");
    }
};