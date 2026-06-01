<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE transfers MODIFY estado ENUM('pendiente','aprobado','rechazado','completado') DEFAULT 'pendiente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE transfers MODIFY estado ENUM('pendiente','aprobado','rechazado') DEFAULT 'pendiente'");
    }
};