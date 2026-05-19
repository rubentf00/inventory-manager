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
        DB::statement("ALTER TABLE equipos MODIFY estado ENUM('en_uso', 'en_almacen', 'en_reparacion', 'baja', 'en_transito') DEFAULT 'en_almacen'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE equipos MODIFY estado ENUM('en_uso', 'en_almacen', 'en_reparacion', 'baja') DEFAULT 'en_almacen'");
    }
};