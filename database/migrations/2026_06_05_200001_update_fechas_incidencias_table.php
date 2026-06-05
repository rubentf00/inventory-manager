<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->renameColumn('fecha_revision', 'fecha_recepcion_taller');

            $table->timestamp('fecha_resolucion')->nullable()->after('fecha_recepcion_taller');
        });
    }

    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->renameColumn('fecha_recepcion_taller', 'fecha_revision');
            $table->dropColumn('fecha_resolucion');
        });
    }
};