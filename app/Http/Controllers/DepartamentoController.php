<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $departamentos = Departamento::when($buscar, function ($query) use ($buscar) {
            $query->where('nombre', 'like', "%$buscar%")
                ->orWhere('observaciones', 'like', "%$buscar%");
        })
            ->orderBy('nombre')
            ->get();

        return view('departamentos.index', compact('departamentos', 'buscar'));
    }

    public function create()
    {
        return view('departamentos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:departamentos,nombre',
            'observaciones' => 'nullable|string',
        ]);

        Departamento::create($request->only('nombre', 'observaciones'));

        return redirect()
            ->route('departamentos.index')
            ->with('success', 'Departamento creado correctamente');
    }

    public function show(Departamento $departamento)
    {
        return view('departamentos.show', compact('departamento'));
    }

    public function edit(Departamento $departamento)
    {
        return view('departamentos.edit', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:departamentos,nombre,' . $departamento->id,
            'observaciones' => 'nullable|string',
        ]);

        $departamento->update($request->only('nombre', 'observaciones'));

        return redirect()
            ->route('departamentos.index')
            ->with('success', 'Departamento actualizado correctamente');
    }

    public function destroy(Departamento $departamento)
    {
        $departamento->delete();

        return redirect()
            ->route('departamentos.index')
            ->with('success', 'Departamento eliminado correctamente');
    }
}