<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EquipoAsignado;

class TransferController extends Controller
{
    public function create(Equipo $equipo)
    {
        if (
            auth()->user()->hasRole('Sede')
            && $equipo->sede_id !== auth()->user()->sede_id
        ) {
            abort(403);
        }

        if (auth()->user()->hasRole('Sede')) {

            $sedesDestino = Sede::where('id', 11)
                ->orderBy('nombre')
                ->get();

        } else {

            $sedesDestino = Sede::where('id', '!=', $equipo->sede_id)
                ->orderBy('nombre')
                ->get();

        }

        return view('transfers.create', compact('equipo', 'sedesDestino'));
    }

    public function store(Request $request, Equipo $equipo)
    {
        if (
            auth()->user()->hasRole('Sede')
            && $equipo->sede_id !== auth()->user()->sede_id
        ) {
            abort(403);
        }

        $request->validate([
            'to_sede_id' => 'required|exists:sedes,id',
            'motivo' => 'required|string|max:1000',
        ]);

        $fromSedeId = $equipo->sede_id;
        $toSedeId = $request->to_sede_id;

        if ($fromSedeId == $toSedeId) {
            return back()->with('error', 'El equipo ya pertenece a esa sede.');
        }

        $esSede = auth()->user()->hasRole('Sede');
        $estado = $esSede ? 'pendiente' : 'aprobado';

        $transfer = Transfer::create([
            'equipo_id' => $equipo->getKey(),
            'from_user_id' => auth()->id(),
            'to_user_id' => null,
            'from_sede_id' => $fromSedeId,
            'to_sede_id' => $toSedeId,
            'motivo' => $request->motivo,
            'fecha_traspaso' => now(),
            'estado' => $estado,
        ]);

        if ($esSede) {

            $equipo->update([
                'estado' => 'pendiente_traspaso',
            ]);

        } else {

            $equipo->update([
                'sede_id' => $toSedeId,
                'empleado_id' => null,
                'estado' => 'en_transito',
            ]);

        }

        $mensaje = $esSede
            ? 'Solicitud de traspaso enviada. Pendiente de aprobación.'
            : 'Traspaso realizado correctamente.';

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', $mensaje);
    }

    public function aprobar(Transfer $transfer)
    {
        if ($transfer->estado !== 'pendiente') {
            return back()->with('error', 'Este traspaso ya fue procesado.');
        }

        $equipo = $transfer->equipo;

        $transfer->update([
            'estado' => 'aprobado',
        ]);

        $equipo->update([
            'estado' => 'pendiente_envio',
        ]);

        return back()->with('success', 'Traspaso aprobado correctamente.');
    }

    public function confirmarEnvio(Transfer $transfer)
    {
        if ($transfer->estado !== 'aprobado') {
            return back()->with('error', 'Este traspaso todavía no está aprobado.');
        }

        $equipo = $transfer->equipo;

        if ($equipo->estado !== 'pendiente_envio') {
            return back()->with('error', 'Este equipo no está pendiente de envío.');
        }

        if (
            auth()->user()->hasRole('Sede')
            && $transfer->from_sede_id !== auth()->user()->sede_id
        ) {
            abort(403);
        }

        $equipo->update([
            'estado' => 'en_transito',
        ]);

        return back()->with('success', 'Envío confirmado. El equipo está en tránsito.');
    }

    public function rechazar(Transfer $transfer)
    {
        if ($transfer->estado !== 'pendiente') {
            return back()->with('error', 'Este traspaso ya fue procesado.');
        }

        $transfer->update(['estado' => 'rechazado']);

        $transfer->equipo->update(['estado' => 'en_uso']);

        return back()->with('success', 'Traspaso rechazado.');
    }

    public function pendientes()
    {
        $transfers = Transfer::with(['equipo', 'fromUser', 'toUser', 'fromSede', 'toSede'])
            ->where('estado', 'pendiente')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transfers.pendientes', compact('transfers'));
    }
}