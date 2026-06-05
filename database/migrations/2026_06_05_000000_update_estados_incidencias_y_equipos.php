<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateEstadosIncidenciasYEquipos extends Migration
{
    public function up(): void
    {

        DB::statement("ALTER TABLE incidencias MODIFY COLUMN estado ENUM(
            'abierta',
            'en_revision',
            'pendiente_revision',
            'aceptada',
            'rechazada',
            'en_transito_taller',
            'en_taller',
            'en_reparacion',
            'resuelta',
            'baja'
        ) NOT NULL DEFAULT 'pendiente_revision'");

        DB::statement("UPDATE incidencias SET estado = 'pendiente_revision' WHERE estado = 'abierta'");
        DB::statement("UPDATE incidencias SET estado = 'en_reparacion' WHERE estado = 'en_revision'");

        DB::statement("UPDATE incidencias SET estado = 'resuelta' WHERE estado NOT IN (
            'pendiente_revision',
            'aceptada',
            'rechazada',
            'en_transito_taller',
            'en_taller',
            'en_reparacion',
            'resuelta',
            'baja'
        )");

        DB::statement("ALTER TABLE incidencias MODIFY COLUMN estado ENUM(
            'pendiente_revision',
            'aceptada',
            'rechazada',
            'en_transito_taller',
            'en_taller',
            'en_reparacion',
            'resuelta',
            'baja'
        ) NOT NULL DEFAULT 'pendiente_revision'");

        DB::statement("ALTER TABLE equipos MODIFY COLUMN estado ENUM(
            'en_uso',
            'en_almacen',
            'en_reparacion',
            'baja',
            'en_transito',
            'pendiente_traspaso',
            'pendiente_envio',
            'pendiente_revision',
            'pendiente_envio_taller',
            'en_transito_taller'
        ) NOT NULL DEFAULT 'en_almacen'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE incidencias MODIFY COLUMN estado ENUM(
            'abierta',
            'en_revision',
            'resuelta',
            'rechazada'
        ) NOT NULL DEFAULT 'abierta'");

        DB::statement("ALTER TABLE equipos MODIFY COLUMN estado ENUM(
            'en_uso',
            'en_almacen',
            'en_reparacion',
            'baja',
            'en_transito',
            'pendiente_traspaso',
            'pendiente_envio',
            'pendiente_revision'
        ) NOT NULL DEFAULT 'en_almacen'");
    }
}