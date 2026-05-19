<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\User;
use App\Models\Transfer;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $estado = $request->input('estado');
        $empleadoId = $request->input('empleado_id');

        $query = Equipo::query();

        if (auth()->user()->hasRole('Empleado')) {
            $query->where('empleado_id', auth()->id());
        }

        $equipos = $query
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('etiqueta', 'like', '%' . $buscar . '%')
                        ->orWhere('numero_serie', 'like', '%' . $buscar . '%')
                        ->orWhere('categoria', 'like', '%' . $buscar . '%')
                        ->orWhere('marca', 'like', '%' . $buscar . '%')
                        ->orWhere('modelo', 'like', '%' . $buscar . '%')
                        ->orWhere('estado', 'like', '%' . $buscar . '%');
                });
            })
            ->when($estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->when($empleadoId, function ($query, $empleadoId) {
                $query->where('empleado_id', $empleadoId);    
            })
            ->orderBy('etiqueta')
            ->get();

            $empleados = User::role('Empleado')->orderBy('name')->get();

        return view('equipos.index', compact('equipos', 'buscar', 'estado', 'empleadoId', 'empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $empleados = User::role('Empleado')->orderBy('name')->get();
        return view('equipos.create', compact('empleados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'etiqueta' => 'required|unique:equipos,etiqueta',
            'categoria' => 'required',
            'empleado_id' => 'nullable|exists:users,id',
        ]);

        $equipo = Equipo::create([
            'etiqueta' => $request->etiqueta,
            'numero_serie' => $request->numero_serie,
            'categoria' => $request->categoria,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'estado' => $request->empleado_id ? 'en_uso' : $request->estado,
            'empleado_id' => $request->empleado_id,
            'ubicacion' => $request->ubicacion,
            'fecha_compra' => $request->fecha_compra,
            'precio' => $request->precio,
            'garantia_meses' => $request->garantia_meses,
            'observaciones' => $request->observaciones,

        ]);

        if ($equipo->empleado_id) {

            Transfer::create([
                'equipo_id' => $equipo->id,
                'from_user_id' => null,
                'to_user_id' => $equipo->empleado_id,
                'motivo' => 'Asignación inicial del equipo',
                'fecha_traspaso' => now(),
            ]);
        }

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo)
    {
        $equipo->load([
            'empleado',
            'transfers.fromUser',
            'transfers.toUser'
        ]);
        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        return view('equipos.edit', compact('equipo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $request->validate([
            'etiqueta' => 'required|unique:equipos,etiqueta,' . $equipo->getKey(),
            'categoria' => 'required',
        ]);

        $equipo->update([
            'etiqueta' => $request->etiqueta,
            'numero_serie' => $request->numero_serie,
            'categoria' => $request->categoria,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'estado' => $request->estado,
            'ubicacion' => $request->ubicacion,
            'fecha_compra' => $request->fecha_compra,
            'precio' => $request->precio,
            'garantia_meses' => $request->garantia_meses,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Equipo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        $equipo->update([
            'estado' => 'baja',
        ]);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo dado de baja correctamente');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(Equipo $equipo)
    {
        $equipo->update([
            'estado' => 'en_almacen',
        ]);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo restaurado correctamente');
        
    }

    public function confirmarLlegada(Equipo $equipo)
    {
        $equipo->update([
            'estado' => 'en_uso',
        ]);

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Llegada confirmada correctamente');

    }

}
