<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();

            $table->string('etiqueta')->unique();
            $table->string('numero_serie')->nullable();

            $table->string('categoria');
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();

            $table->enum('estado', ['en_almacen', 'en_uso', 'en_reparacion', 'baja'])
                ->default('en_almacen');

            $table->foreignId('empleado_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('ubicacion')->nullable();
            $table->date('fecha_compra')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->integer('garantia_meses')->nullable();
            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
