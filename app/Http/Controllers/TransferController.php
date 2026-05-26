<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EquipoAsignado;

/**
 * @property int|null $empleado_id
 */
class TransferController extends Controller
{
    public function create(Equipo $equipo)
    {
        $empleados = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['Empleado', 'Tecnico']);
        })
            ->where('id', '!=', $equipo->empleado_id)
            ->orderBy('name')
            ->get();

        return view('transfers.create', compact('equipo', 'empleados'));
    }

    public function store(Request $request, Equipo $equipo)
    {
        $request->validate([
            'to_user_id' => 'nullable|exists:users,id',
            'motivo' => 'required|string|max:1000',
        ]);

        $fromUserId = $equipo->empleado_id;
        $toUserId = $request->to_user_id ?: null;
        if ($fromUserId == $toUserId) {
            return back()->with('error', 'El equipo ya pertenece a ese empleado.');
        }
        Transfer::create([
            'equipo_id' => $equipo->getKey(),
            'from_user_id' => $fromUserId,
            'to_user_id' => $toUserId,
            'motivo' => $request->motivo,
            'fecha_traspaso' => now(),
        ]);

        $equipo->update([
            'empleado_id' => $toUserId,
            'estado' => $toUserId ? 'en_transito' : 'en_almacen',
        ]);

        if ($toUserId) {
            $equipo->load('empleado');
            try {
                Mail::to($equipo->empleado->email)
                    ->send(new EquipoAsignado($equipo, auth()->user()));
            } catch (\Exception $e) {
                \Log::warning('No se puede enviar el email de asignación: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Traspaso realizado correctamente.');
    }
}