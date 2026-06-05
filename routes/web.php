<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\SedeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/confirmar-llegada/movil/{token}', [EquipoController::class, 'confirmarLlegadaMovil'])->name('equipos.confirmarLlegada.movil');
Route::post('/confirmar-llegada/movil/{token}', [EquipoController::class, 'procesarConfirmacionMovil'])->name('equipos.procesarConfirmacion.movil');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
    Route::get('/transfers/{transfer}/estado', [TransferController::class, 'estado'])->name('transfers.estado');


    Route::middleware('role:Administrador')->group(function () {

        Route::resource('sedes', SedeController::class);
        Route::resource('usuarios', UserController::class);
        Route::resource('categorias', CategoriaController::class);
        Route::resource('departamentos', DepartamentoController::class);

    });

    Route::middleware('role:Administrador|Tecnico')->group(function () {
        Route::get('/equipos/create', [EquipoController::class, 'create'])->name('equipos.create');
        Route::get('/equipos/{equipo}/edit', [EquipoController::class, 'edit'])->name('equipos.edit');
        Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])->name('equipos.update');
        Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])->name('equipos.destroy');
        Route::patch('/equipos/{equipo}/restore', [EquipoController::class, 'restore'])->name('equipos.restore');
        Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');
        Route::get('/informes/equipos/excel', [InformeController::class, 'exportExcel'])->name('informes.equipos.excel');
        Route::get('/informes/equipos/pdf', [InformeController::class, 'exportPdf'])->name('informes.equipos.pdf');
        Route::get('/equipos/{equipo}/export/pdf', [EquipoController::class, 'exportarFichaPdf'])->name('equipos.ficha.pdf');
        Route::get('/equipos/{equipo}/export/excel', [EquipoController::class, 'exportarFichaExcel'])->name('equipos.ficha.excel');
    });

    Route::middleware('role:Administrador|Tecnico|Sede')->group(function () {
        Route::get('/equipos/{equipo}/transfer', [TransferController::class, 'create'])->name('transfers.create');
        Route::post('/equipos/{equipo}/transfer', [TransferController::class, 'store'])->name('transfers.store');
        Route::patch('/transfers/{transfer}/confirmar-envio', [TransferController::class, 'confirmarEnvio'])->name('transfers.confirmarEnvio');
        Route::patch('/equipos/{equipo}/confirmar-llegada', [EquipoController::class, 'confirmarLlegada'])->name('equipos.confirmarLlegada');
        Route::post('/equipos/{equipo}/generar-token-qr', [EquipoController::class, 'generarTokenQr'])->name('equipos.generarTokenQr');
        Route::get('/equipos/{equipo}/qr', [EquipoController::class, 'descargarQr'])->name('equipos.qr'); // ← añadida aquí
    });

    Route::middleware('role:Administrador|Tecnico')->group(function () {
        Route::patch('/transfers/{transfer}/aprobar', [TransferController::class, 'aprobar'])->name('transfers.aprobar');
        Route::patch('/transfers/{transfer}/rechazar', [TransferController::class, 'rechazar'])->name('transfers.rechazar');
        Route::patch('/equipos/{equipo}/forzar-llegada', [EquipoController::class, 'forzarLlegada'])->name('equipos.forzarLlegada'); // ← añade esto
    });

    Route::middleware('role:Administrador|Tecnico|Sede')->group(function () {
        Route::get('/transfers/pendientes', [TransferController::class, 'pendientes'])->name('transfers.pendientes');

        Route::get('/transfers/historial', [TransferController::class, 'historialGeneral'])
            ->name('transfers.historial.general');
    });

    Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])->name('equipos.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/foto', [ProfileController::class, 'updateFoto'])->name('profile.foto');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


});

require __DIR__ . '/auth.php';