<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE equipos MODIFY estado ENUM('en_uso', 'en_almacen', 'en_reparacion', 'baja', 'en_transito') DEFAULT 'en_almacen'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE equipos MODIFY estado ENUM('en_uso', 'en_almacen', 'en_reparacion', 'baja') DEFAULT 'en_almacen'");
        }
    }
};