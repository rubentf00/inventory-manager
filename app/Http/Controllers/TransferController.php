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
                'sede_id' => $fromSedeId,
                'empleado_id' => null,
                'estado' => 'pendiente_envio',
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
            'sede_id' => $transfer->to_sede_id,
            'estado' => 'pendiente_envio',
        ]);

        return back()->with('success', 'Traspaso aprobado. El equipo aparece ahora como pendiente de envío.');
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

        if (auth()->user()->hasRole('Tecnico') && $transfer->from_sede_id !== 11) {
            abort(403);
        }

        if (
            auth()->user()->hasRole('Sede')
            && $transfer->from_sede_id !== auth()->user()->sede_id
        ) {
            abort(403);
        }

        $equipo->update([
            'sede_id' => $transfer->to_sede_id,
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

        $transfer->equipo->update([
            'sede_id' => $transfer->from_sede_id,
            'estado' => $transfer->equipo->empleado_id ? 'en_uso' : 'en_almacen',
        ]);

        return back()->with('success', 'Traspaso rechazado.');
    }

    public function pendientes()
    {
        $esSede = auth()->user()->hasRole('Sede');
        $sedeId = auth()->user()->sede_id;

        $pendientesQuery = Transfer::with(['equipo', 'fromUser', 'toUser', 'fromSede', 'toSede'])
            ->where('estado', 'pendiente');

        if ($esSede) {
            $pendientesQuery->where('from_sede_id', $sedeId);
        }

        $pendientes = $pendientesQuery->orderBy('created_at', 'desc')->get();

        $pendientesEnvioQuery = Transfer::with(['equipo', 'fromSede', 'toSede'])
            ->where('estado', 'aprobado')
            ->whereHas('equipo', function ($q) {
                $q->where('estado', 'pendiente_envio');
            });

        if ($esSede) {
            $pendientesEnvioQuery->where(function ($q) use ($sedeId) {
                $q->where('from_sede_id', $sedeId)
                    ->orWhere('to_sede_id', $sedeId);
            });
        }

        $pendientesEnvio = $pendientesEnvioQuery->orderBy('created_at', 'desc')->get();

        $enTransitoQuery = Transfer::with(['equipo', 'fromSede', 'toSede'])
            ->where('estado', 'aprobado')
            ->whereHas('equipo', function ($q) {
                $q->where('estado', 'en_transito');
            });

        if ($esSede) {
            $enTransitoQuery->where(function ($q) use ($sedeId) {
                $q->where('from_sede_id', $sedeId)
                    ->orWhere('to_sede_id', $sedeId);
            });
        }

        $enTransito = $enTransitoQuery->orderBy('created_at', 'desc')->get();

        return view('transfers.pendientes', compact('pendientes', 'pendientesEnvio', 'enTransito', 'esSede'));
    }
}