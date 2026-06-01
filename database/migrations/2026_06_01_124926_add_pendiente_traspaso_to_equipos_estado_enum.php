<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            DB::statement("ALTER TABLE equipos MODIFY estado ENUM('en_uso', 'en_almacen', 'en_reparacion', 'baja', 'en_transito', 'pendiente_traspaso') DEFAULT 'en_almacen'");
        });
    }

    public function down(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            DB::statement("ALTER TABLE equipos MODIFY estado ENUM('en_uso','en_almacen','en_reparacion','baja','en_transito') DEFAULT 'en_almacen'");
        });
    }
};
