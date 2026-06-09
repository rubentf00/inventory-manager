<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Sede;
use App\Models\Departamento;
use App\Models\Transfer;
use App\Models\Incidencia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $equipos = collect();
        $usuarios = collect();
        $categorias = collect();
        $sedes = collect();
        $departamentos = collect();

        if ($buscar) {

            $equipos = Equipo::where(function ($query) use ($buscar) {
                $query->where('etiqueta', 'like', "%$buscar%")
                    ->orWhere('marca', 'like', "%$buscar%")
                    ->orWhere('modelo', 'like', "%$buscar%")
                    ->orWhere('numero_serie', 'like', "%$buscar%")
                    ->orWhere('estado', 'like', "%$buscar%")
                    ->orWhere('categoria', 'like', "%$buscar%")
                    ->orWhere('departamento', 'like', "%$buscar%")
                    ->orWhereHas('categoriaRel', function ($q) use ($buscar) {
                        $q->where('nombre', 'like', "%$buscar%");
                    });
            })
                ->when(auth()->user()->hasRole('Tecnico') || auth()->user()->hasRole('Sede'), function ($query) {
                    $query->where('sede_id', auth()->user()->sede_id);
                })
                ->limit(5)
                ->get();

            if (auth()->user()->hasRole('Administrador')) {

                $usuarios = User::where(function ($query) use ($buscar) {
                    $query->where('name', 'like', "%$buscar%")
                        ->orWhere('email', 'like', "%$buscar%");
                })
                    ->limit(5)
                    ->get();

                $categorias = Categoria::where('nombre', 'like', "%$buscar%")
                    ->orWhere('observaciones', 'like', "%$buscar%")
                    ->limit(5)
                    ->get();

                $sedes = Sede::where(function ($query) use ($buscar) {
                    $query->where('nombre', 'like', "%$buscar%")
                        ->orWhere('direccion', 'like', "%$buscar%")
                        ->orWhere('telefono', 'like', "%$buscar%")
                        ->orWhere('observaciones', 'like', "%$buscar%");
                })
                    ->limit(5)
                    ->get();

                $departamentos = Departamento::where('nombre', 'like', "%$buscar%")
                    ->limit(5)
                    ->get();
            }
        }

        $contadorTraspasos = 0;

        if (auth()->check()) {
            $user = auth()->user();
            $sedeId = $user->sede_id;

            if ($user->hasRole('Sede')) {
                $contadorTraspasos = Transfer::where('estado', 'pendiente')
                    ->where('from_sede_id', $sedeId)
                    ->count()
                    + Transfer::where('estado', 'aprobado')
                        ->where(function ($q) use ($sedeId) {
                            $q->where('from_sede_id', $sedeId)
                                ->orWhere('to_sede_id', $sedeId);
                        })
                        ->whereHas('equipo', fn($q) => $q->whereIn('estado', ['pendiente_envio', 'en_transito']))
                        ->count();
            } elseif ($user->hasRole('Tecnico') || $user->hasRole('Administrador')) {
                $contadorTraspasos = Transfer::where('estado', 'pendiente')->count()
                    + Transfer::where('estado', 'aprobado')
                        ->whereHas('equipo', fn($q) => $q->whereIn('estado', ['pendiente_envio', 'en_transito']))
                        ->count();
            }
        }

        $contadorIncidencias = 0;

        if (auth()->check()) {
            $user = auth()->user();

            if ($user->hasRole('Sede')) {
                $contadorIncidencias = Incidencia::where('sede_id', $user->sede_id)
                    ->where(function ($q) {
                        $q->whereIn('estado', Incidencia::$estadosActivos)
                            ->orWhere(function ($q2) {
                                $q2->where('estado', 'resuelta')
                                    ->whereHas('equipo', fn($q3) => $q3->whereIn('estado', ['pendiente_envio_sede', 'en_transito_sede']));
                            });
                    })
                    ->count();
            } elseif ($user->hasRole('Tecnico') || $user->hasRole('Administrador')) {
                $contadorIncidencias = Incidencia::where('estado', 'pendiente_revision')->count();
            }
        }

        return view('dashboard', compact(
            'buscar',
            'equipos',
            'usuarios',
            'categorias',
            'sedes',
            'departamentos',
            'contadorTraspasos',
            'contadorIncidencias'
        ));
    }
}