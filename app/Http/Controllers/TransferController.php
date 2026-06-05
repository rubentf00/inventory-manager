<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Transfer;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EquipoAsignado;
use App\Mail\EquipoRecibido;

class TransferController extends Controller
{
    public function create(Equipo $equipo)
    {
        if (
            auth()->user()->hasRole('Sede')
            && (int) $equipo->sede_id !== (int) auth()->user()->sede_id
        ) {
            abort(403);
        }

        if (
            auth()->user()->hasRole('Tecnico')
            && (int) $equipo->sede_id !== (int) auth()->user()->sede_id
        ) {
            abort(403);
        }

        $sedesDestino = Sede::where('id', '!=', $equipo->sede_id)
            ->when(auth()->user()->hasRole('Sede'), function ($q) {
                $q->where('es_tecnica', false);
            })
            ->orderBy('nombre')
            ->get();

        return view('transfers.create', compact('equipo', 'sedesDestino'));
    }

    public function store(Request $request, Equipo $equipo)
    {
        if (
            auth()->user()->hasRole('Sede')
            && (int) $equipo->sede_id !== (int) auth()->user()->sede_id
        ) {
            abort(403);
        }

        if (
            auth()->user()->hasRole('Tecnico')
            && (int) $equipo->sede_id !== (int) auth()->user()->sede_id
        ) {
            abort(403);
        }

        if (in_array($equipo->estado, ['baja', 'pendiente_traspaso', 'pendiente_envio', 'en_transito'])) {
            return redirect()
                ->route('equipos.show', $equipo)
                ->with('error', 'Este equipo no se puede traspasar en su estado actual.');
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

        if (auth()->user()->hasRole('Sede')) {
            $sedeDestino = Sede::findOrFail($request->to_sede_id);
            if ($sedeDestino->es_tecnica) {
                return back()->with('error', 'No puedes solicitar reubicación hacia una sede técnica. Usa "Reportar incidencia" si el equipo tiene una avería.');
            }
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
            : 'Traspaso aprobado. Queda pendiente confirmar el envío físico';

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', $mensaje);
    }

    public function aprobar(Transfer $transfer)
    {

        $this->autorizarTransferTecnico($transfer);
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

        return back()->with('success', 'Traspaso aprobado. El equipo aparece ahora como pendiente de envío.');
    }

    public function confirmarEnvio(Transfer $transfer)
    {
        $this->autorizarTransferTecnico($transfer);
        if ($transfer->estado !== 'aprobado') {
            return back()->with('error', 'Este traspaso todavía no está aprobado.');
        }

        $equipo = $transfer->equipo;

        if ($equipo->estado !== 'pendiente_envio') {
            return back()->with('error', 'Este equipo no está pendiente de envío.');
        }

        if (auth()->user()->hasRole('Tecnico')) {
            $sedeOrigen = Sede::find($transfer->from_sede_id);
            if (!$sedeOrigen || !$sedeOrigen->es_tecnica) {
                abort(403);
            }
        }

        if (
            auth()->user()->hasRole('Sede')
            && (int) $equipo->sede_id !== (int) auth()->user()->sede_id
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
        $this->autorizarTransferTecnico($transfer);
        if ($transfer->estado !== 'pendiente') {
            return back()->with('error', 'Este traspaso ya fue procesado.');
        }

        $transfer->update(['estado' => 'rechazado']);

        $transfer->equipo->update([
            'sede_id' => $transfer->from_sede_id,
            'estado' => 'en_almacen',
        ]);

        return back()->with('success', 'Traspaso rechazado.');
    }

    public function pendientes(Request $request)
    {
        $esSede = auth()->user()->hasRole('Sede');
        $esAdmin = auth()->user()->hasRole('Administrador');
        $esTecnico = auth()->user()->hasRole('Tecnico');
        $sedeId = auth()->user()->sede_id;

        $fromSedeId = $request->input('from_sede_id');
        $toSedeId = $request->input('to_sede_id');

        $pendientesQuery = Transfer::with(['equipo', 'fromUser', 'toUser', 'fromSede', 'toSede'])
            ->where('estado', 'pendiente');

        if ($esSede) {
            $pendientesQuery->where('from_sede_id', $sedeId);
        }

        if ($esTecnico) {
            $pendientesQuery->where(function ($q) use ($sedeId) {
                $q->where('from_sede_id', $sedeId)
                    ->orWhere('to_sede_id', $sedeId);
            });
        }

        if ($esAdmin && $fromSedeId) {
            $pendientesQuery->where('from_sede_id', $fromSedeId);
        }

        if ($esAdmin && $toSedeId) {
            $pendientesQuery->where('to_sede_id', $toSedeId);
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

        if ($esTecnico) {
            $pendientesEnvioQuery->where(function ($q) use ($sedeId) {
                $q->where('from_sede_id', $sedeId)
                    ->orWhere('to_sede_id', $sedeId);
            });
        }

        if ($esAdmin && $fromSedeId) {
            $pendientesEnvioQuery->where('from_sede_id', $fromSedeId);
        }

        if ($esAdmin && $toSedeId) {
            $pendientesEnvioQuery->where('to_sede_id', $toSedeId);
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

        if ($esTecnico) {
            $enTransitoQuery->where(function ($q) use ($sedeId) {
                $q->where('from_sede_id', $sedeId)
                    ->orWhere('to_sede_id', $sedeId);
            });
        }

        if ($esAdmin && $fromSedeId) {
            $enTransitoQuery->where('from_sede_id', $fromSedeId);
        }

        if ($esAdmin && $toSedeId) {
            $enTransitoQuery->where('to_sede_id', $toSedeId);
        }

        $enTransito = $enTransitoQuery->orderBy('created_at', 'desc')->get();

        $sedes = Sede::orderBy('nombre')->get();

        return view('transfers.pendientes', compact(
            'pendientes',
            'pendientesEnvio',
            'enTransito',
            'esSede',
            'sedes',
            'fromSedeId',
            'toSedeId'
        ));
    }

    public function estado(Transfer $transfer)
    {
        return response()->json([
            'estado' => $transfer->estado,
            'completado' => $transfer->estado === 'completado',
        ]);
    }

    public function historialGeneral(Request $request)
    {
        $user = auth()->user();

        $fromSedeId = $request->input('from_sede_id');
        $toSedeId = $request->input('to_sede_id');
        $estado = $request->input('estado');

        $query = Transfer::with(['equipo', 'fromSede', 'toSede', 'fromUser', 'toUser']);

        if ($user->hasRole('Sede')) {
            $query->where(function ($q) use ($user) {
                $q->where('from_sede_id', $user->sede_id)
                    ->orWhere('to_sede_id', $user->sede_id);
            });
        }

        if ($user->hasRole('Tecnico')) {
            $sedeTecnicaId = $user->sede_id;
            $query->where(function ($q) use ($sedeTecnicaId) {
                $q->where('from_sede_id', $sedeTecnicaId)
                    ->orWhere('to_sede_id', $sedeTecnicaId);
            });
        }

        if ($user->hasRole('Administrador')) {
            $query->when($fromSedeId, function ($q) use ($fromSedeId) {
                $q->where('from_sede_id', $fromSedeId);
            });

            $query->when($toSedeId, function ($q) use ($toSedeId) {
                $q->where('to_sede_id', $toSedeId);
            });
        }

        $query->when($estado, function ($q) use ($estado) {
            $q->where('estado', $estado);
        });

        $transfers = $query->orderBy('created_at', 'desc')->get();

        $sedes = Sede::orderBy('nombre')->get();

        return view('transfers.historial-general', compact(
            'transfers',
            'sedes',
            'fromSedeId',
            'toSedeId',
            'estado'
        ));
    }

    private function autorizarTransferTecnico(Transfer $transfer): void
    {
        $user = auth()->user();

        if (!$user->hasRole('Tecnico')) {
            return;
        }

        if (
            (int) $transfer->from_sede_id !== (int) $user->sede_id &&
            (int) $transfer->to_sede_id !== (int) $user->sede_id
        ) {
            abort(403);
        }
    }

}