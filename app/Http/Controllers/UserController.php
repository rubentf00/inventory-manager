<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Departamento;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $rol = $request->input('rol');
        $ubicacion = $request->input('ubicacion');
        $departamento = $request->input('departamento');

        $usuarios = User::with('roles')
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('name', 'like', "%$buscar%")
                        ->orWhere('email', 'like', "%$buscar%");
                });
            })
            ->when($rol, function ($query) use ($rol) {
                $query->role($rol);
            })
            ->when($ubicacion, function ($query) use ($ubicacion) {
                $query->where('ubicacion', $ubicacion);
            })
            ->when($departamento, function ($query) use ($departamento) {
                $query->where('departamento', $departamento);
            })
            ->orderBy('name')
            ->get();

        $roles = ['Administrador', 'Tecnico', 'Empleado'];
        $ubicaciones = Sede::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('usuarios.index', compact(
            'usuarios',
            'buscar',
            'rol',
            'roles',
            'ubicacion',
            'ubicaciones',
            'departamento',
            'departamentos'
        ));
    }

    public function create()
    {
        $roles = ['Administrador', 'Tecnico', 'Empleado'];
        $ubicaciones = Sede::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('usuarios.create', compact('roles', 'ubicaciones', 'departamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'rol' => 'required|in:Administrador,Tecnico,Empleado',
            'ubicacion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
        ]);

        $usuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'ubicacion' => $request->ubicacion,
            'departamento' => $request->departamento,
        ]);

        $usuario->assignRole($request->rol);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente');
    }

    public function show(User $usuario)
    {
        return redirect()->route('usuarios.edit', $usuario);
    }

    public function edit(User $usuario)
    {
        $roles = ['Administrador', 'Tecnico', 'Empleado'];
        $ubicaciones = Sede::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('usuarios.edit', compact('usuario', 'roles', 'ubicaciones', 'departamentos'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:8',
            'rol' => 'required|in:Administrador,Tecnico,Empleado',
            'ubicacion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
        ]);

        $usuario->update([
            'name' => $request->name,
            'email' => $request->email,
            'ubicacion' => $request->ubicacion,
            'departamento' => $request->departamento,
        ]);

        if ($request->filled('password')) {
            $usuario->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $usuario->syncRoles([$request->rol]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $admins = User::role('Administrador')->count();
        if ($usuario->hasRole('Administrador') && $admins <= 1) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No puedes eliminar al único administrador del sistema.');
        }

        $usuario->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente');
    }

}