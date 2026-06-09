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
use App\Http\Controllers\IncidenciaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/confirmar-llegada/movil/{token}', [EquipoController::class, 'confirmarLlegadaMovil'])
    ->name('equipos.confirmarLlegada.movil');

Route::post('/confirmar-llegada/movil/{token}', [EquipoController::class, 'procesarConfirmacionMovil'])
    ->name('equipos.procesarConfirmacion.movil');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/equipos', [EquipoController::class, 'index'])
        ->name('equipos.index');

    Route::middleware('role:Administrador')->group(function () {
        Route::resource('sedes', SedeController::class);
        Route::resource('usuarios', UserController::class);
        Route::resource('categorias', CategoriaController::class);
        Route::resource('departamentos', DepartamentoController::class);

        Route::patch('/equipos/{equipo}/forzar-llegada', [EquipoController::class, 'forzarLlegada'])
            ->name('equipos.forzarLlegada');
    });

    Route::middleware('role:Administrador|Tecnico')->group(function () {
        Route::get('/equipos/create', [EquipoController::class, 'create'])
            ->name('equipos.create');

        Route::post('/equipos', [EquipoController::class, 'store'])
            ->name('equipos.store');

        Route::get('/equipos/{equipo}/edit', [EquipoController::class, 'edit'])
            ->name('equipos.edit');

        Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])
            ->name('equipos.update');

        Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])
            ->name('equipos.destroy');

        Route::patch('/equipos/{equipo}/restore', [EquipoController::class, 'restore'])
            ->name('equipos.restore');

        Route::get('/informes/equipos/excel', [InformeController::class, 'exportExcel'])
            ->name('informes.equipos.excel');

        Route::get('/informes/equipos/pdf', [InformeController::class, 'exportPdf'])
            ->name('informes.equipos.pdf');

        Route::get('/equipos/{equipo}/export/pdf', [EquipoController::class, 'exportarFichaPdf'])
            ->name('equipos.ficha.pdf');

        Route::get('/equipos/{equipo}/export/excel', [EquipoController::class, 'exportarFichaExcel'])
            ->name('equipos.ficha.excel');
    });

    Route::middleware('role:Administrador|Sede')->group(function () {
        Route::get('/equipos/{equipo}/transfer', [TransferController::class, 'create'])
            ->name('transfers.create');

        Route::post('/equipos/{equipo}/transfer', [TransferController::class, 'store'])
            ->name('transfers.store');

        Route::patch('/transfers/{transfer}/aprobar', [TransferController::class, 'aprobar'])
            ->name('transfers.aprobar');

        Route::patch('/transfers/{transfer}/rechazar', [TransferController::class, 'rechazar'])
            ->name('transfers.rechazar');

        Route::patch('/transfers/{transfer}/confirmar-envio', [TransferController::class, 'confirmarEnvio'])
            ->name('transfers.confirmarEnvio');

        Route::patch('/equipos/{equipo}/confirmar-llegada', [EquipoController::class, 'confirmarLlegada'])
            ->name('equipos.confirmarLlegada');

        Route::post('/equipos/{equipo}/generar-token-qr', [EquipoController::class, 'generarTokenQr'])
            ->name('equipos.generarTokenQr');

        Route::get('/equipos/{equipo}/qr', [EquipoController::class, 'descargarQr'])
            ->name('equipos.qr');

        Route::get('/transfers/{transfer}/estado', [TransferController::class, 'estado'])
            ->name('transfers.estado');

        Route::get('/transfers/pendientes', [TransferController::class, 'pendientes'])
            ->name('transfers.pendientes');

        Route::get('/transfers/historial', [TransferController::class, 'historialGeneral'])
            ->name('transfers.historial.general');

        Route::patch('/equipos/{equipo}/poner-en-uso', [EquipoController::class, 'ponerEnUso'])
            ->name('equipos.ponerEnUso');
    });

    Route::middleware('role:Administrador|Tecnico|Sede')->group(function () {

        Route::get('/incidencias', [IncidenciaController::class, 'index'])
            ->name('incidencias.index');

        Route::get('/incidencias/historial', [IncidenciaController::class, 'historial'])
            ->name('incidencias.historial');

        Route::get('/incidencias/{incidencia}', [IncidenciaController::class, 'show'])
            ->name('incidencias.show');

        Route::get('/equipos/{equipo}/incidencia', [IncidenciaController::class, 'create'])
            ->name('incidencias.create');

        Route::post('/equipos/{equipo}/incidencia', [IncidenciaController::class, 'store'])
            ->name('incidencias.store');

        Route::patch('/incidencias/{incidencia}/confirmar-envio-sede', [IncidenciaController::class, 'confirmarEnvioSede'])
            ->name('incidencias.confirmarEnvioSede');

        Route::patch('/incidencias/{incidencia}/confirmar-recepcion-sede', [IncidenciaController::class, 'confirmarRecepcionSede'])
            ->name('incidencias.confirmarRecepcionSede');
    });

    Route::middleware('role:Administrador|Sede')->group(function () {
        Route::patch(
            '/incidencias/{incidencia}/confirmar-envio-taller',
            [IncidenciaController::class, 'confirmarEnvioTaller']
        )
            ->name('incidencias.confirmarEnvioTaller');
    });

    Route::middleware('role:Administrador|Tecnico')->group(function () {
        Route::patch(
            '/incidencias/{incidencia}/aceptar',
            [IncidenciaController::class, 'aceptar']
        )
            ->name('incidencias.aceptar');

        Route::patch(
            '/incidencias/{incidencia}/rechazar',
            [IncidenciaController::class, 'rechazar']
        )
            ->name('incidencias.rechazar');

        Route::patch(
            '/incidencias/{incidencia}/confirmar-recepcion-taller',
            [IncidenciaController::class, 'confirmarRecepcionTaller']
        )
            ->name('incidencias.confirmarRecepcionTaller');

        Route::patch(
            '/incidencias/{incidencia}/resolver',
            [IncidenciaController::class, 'resolver']
        )
            ->name('incidencias.resolver');

        Route::patch(
            '/incidencias/{incidencia}/baja',
            [IncidenciaController::class, 'darDeBaja']
        )
            ->name('incidencias.darDeBaja');
    });

    Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])
        ->name('equipos.show');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/foto', [ProfileController::class, 'updateFoto'])
        ->name('profile.foto');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';