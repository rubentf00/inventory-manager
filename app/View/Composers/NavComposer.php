<?php

namespace App\View\Composers;

use App\Models\Incidencia;
use App\Models\Transfer;
use Illuminate\View\View;

class NavComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();

        if (!$user)
            return;

        $incidenciasPendientes = 0;
        $traspasosPendientes = 0;

        if ($user->hasRole('Administrador') || $user->hasRole('Tecnico')) {
            $incidenciasPendientes = Incidencia::whereIn('estado', [
                'pendiente_revision',
                'en_transito_taller',
                'en_taller',
                'en_reparacion',
                'resuelta',
            ])->count();
            $traspasosPendientes = Transfer::where('estado', 'pendiente')->count();
        } elseif ($user->hasRole('Sede')) {
            $incidenciasPendientes = Incidencia::whereIn('estado', Incidencia::$estadosActivos)
                ->where('sede_id', $user->sede_id)->count();
            $traspasosPendientes = Transfer::where('estado', 'pendiente')
                ->where('from_sede_id', $user->sede_id)->count();
        }

        $view->with([
            'navIncidenciasPendientes' => $incidenciasPendientes,
            'navTraspasosPendientes' => $traspasosPendientes,
        ]);
    }
}