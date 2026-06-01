<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Sede;
use App\Models\Departamento;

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
                    ->orWhere('departamento', 'like', "%$buscar%");
            })
                ->orWhereHas('categoriaRel', function ($query) use ($buscar) {
                    $query->where('nombre', 'like', "%$buscar%");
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

        return view('dashboard', compact(
            'buscar',
            'equipos',
            'usuarios',
            'categorias',
            'sedes',
            'departamentos'
        ));
    }
}