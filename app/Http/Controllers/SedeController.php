<?php

namespace App\Http\Controllers;

use App\Models\Sede;
use Illuminate\Http\Request;

class SedeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $sedes = Sede::when($buscar, function ($query) use ($buscar) {
            $query->where('nombre', 'like', "%$buscar%")
                ->orWhere('direccion', 'like', "%$buscar%")
                ->orWhere('telefono', 'like', "%$buscar%")
                ->orWhere('observaciones', 'like', "%$buscar%");
        })
            ->orderBy('nombre')
            ->get();

        return view('sedes.index', compact('sedes', 'buscar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sedes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:sedes,nombre'
        ]);

        Sede::create([
            'nombre' => $request->nombre,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'observaciones' => $request->observaciones,
            'es_tecnica' => $request->boolean('es_tecnica'),
        ]);

        return redirect()
            ->route('sedes.index')
            ->with('success', 'Sede creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sede $sede)
    {
        return view('sedes.show', compact('sede'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sede $sede)
    {
        return view('sedes.edit', compact('sede'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sede $sede)
    {
        $request->validate([
            'nombre' => 'required|unique:sedes,nombre,' . $sede->getKey()
        ]);

        $sede->update([
            'nombre' => $request->nombre,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'observaciones' => $request->observaciones,
            'es_tecnica' => $request->boolean('es_tecnica'),
        ]);

        return redirect()
            ->route('sedes.show', $sede)
            ->with('success', 'Sede actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sede $sede)
    {
        $sede->delete();

        return redirect()
            ->route('sedes.index')
            ->with('success', 'Sede eliminada correctamente');
    }
}
