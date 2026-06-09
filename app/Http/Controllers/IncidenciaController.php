<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Incidencia;
use App\Models\Sede;
use Illuminate\Http\Request;

class IncidenciaController extends Controller
{

    public function index(Request $request)
    {
        $user = auth()->user();
        $sedeId = $request->input('sede_id');
        $tipo = $request->input('tipo');

        $base = Incidencia::with(['equipo', 'sede', 'usuario', 'tecnico'])
            ->whereIn('estado', Incidencia::$estadosActivos);

        if ($user->hasRole('Sede')) {
            $base->where('sede_id', $user->sede_id);
        }

        if ($user->hasRole('Administrador') && $sedeId) {
            $base->where('sede_id', $sedeId);
        }

        if ($tipo) {
            $base->where('tipo', $tipo);
        }

        $pendientesRevision = (clone $base)
            ->where('estado', 'pendiente_revision')
            ->orderBy('created_at', 'desc')->get();

        $aceptadas = (clone $base)
            ->where('estado', 'aceptada')
            ->orderBy('updated_at', 'desc')->get();

        $enTransito = (clone $base)
            ->where('estado', 'en_transito_taller')
            ->orderBy('updated_at', 'desc')->get();

        $enTaller = (clone $base)
            ->whereIn('estado', ['en_taller', 'en_reparacion'])
            ->orderBy('updated_at', 'desc')->get();

        $sedes = Sede::orderBy('nombre')->get();

        $enRetorno = Incidencia::with(['equipo', 'sede', 'usuario', 'tecnico'])
            ->where('estado', 'resuelta')
            ->whereHas('equipo', function ($q) {
                $q->whereIn('estado', ['pendiente_envio_sede', 'en_transito_sede']);
            })
            ->whereIn('id', function ($sub) {
                $sub->selectRaw('MAX(id)')
                    ->from('incidencias')
                    ->where('estado', 'resuelta')
                    ->groupBy('equipo_id');
            })
            ->when($user->hasRole('Sede'), function ($q) use ($user) {
                $q->where('sede_id', $user->sede_id);
            })
            ->when($user->hasRole('Administrador') && $sedeId, function ($q) use ($sedeId) {
                $q->where('sede_id', $sedeId);
            })
            ->when($tipo, function ($q) use ($tipo) {
                $q->where('tipo', $tipo);
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('incidencias.index', compact(
            'pendientesRevision',
            'aceptadas',
            'enTransito',
            'enTaller',
            'enRetorno',
            'sedes',
            'sedeId',
            'tipo'
        ));
    }

    public function historial(Request $request)
    {
        $user = auth()->user();
        $sedeId = $request->input('sede_id');
        $estado = $request->input('estado');
        $tipo = $request->input('tipo');
        $equipoId = $request->input('equipo_id');

        $query = Incidencia::with(['equipo', 'sede', 'usuario', 'tecnico']);

        if ($equipoId) {
            $query->where('equipo_id', $equipoId);
        }

        if ($user->hasRole('Sede')) {
            $query->where('sede_id', $user->sede_id);
        } elseif ($user->hasRole('Administrador') && $sedeId) {
            $query->where('sede_id', $sedeId);
        }

        if ($estado) {
            $query->where('estado', $estado);
        }

        if ($tipo) {
            $query->where('tipo', $tipo);
        }

        $incidencias = $query->orderBy('created_at', 'desc')->paginate(20);
        $sedes = Sede::orderBy('nombre')->get();

        return view('incidencias.historial', compact(
            'incidencias',
            'sedes',
            'sedeId',
            'estado',
            'tipo'
        ));
    }

    public function create(Equipo $equipo)
    {
        $user = auth()->user();

        if ($user->hasRole('Sede') && (int) $equipo->sede_id !== (int) $user->sede_id) {
            abort(403);
        }

        if ($equipo->incidenciaAbierta()->exists()) {
            return redirect()
                ->route('equipos.show', $equipo)
                ->with('error', 'Este equipo ya tiene una incidencia activa.');
        }

        $bloqueados = [
            'baja',
            'pendiente_traspaso',
            'pendiente_envio',
            'en_transito',
            'pendiente_revision',
            'pendiente_envio_taller',
            'en_transito_taller'
        ];

        if (in_array($equipo->estado, $bloqueados)) {
            return redirect()
                ->route('equipos.show', $equipo)
                ->with('error', 'No se puede reportar una incidencia en el estado actual del equipo.');
        }

        $tipos = Incidencia::$tipos;

        return view('incidencias.create', compact('equipo', 'tipos'));
    }

    public function store(Request $request, Equipo $equipo)
    {
        $user = auth()->user();

        if ($user->hasRole('Sede') && (int) $equipo->sede_id !== (int) $user->sede_id) {
            abort(403);
        }

        if ($equipo->incidenciaAbierta()->exists()) {
            return redirect()
                ->route('equipos.show', $equipo)
                ->with('error', 'Este equipo ya tiene una incidencia activa.');
        }

        $bloqueados = [
            'baja',
            'pendiente_traspaso',
            'pendiente_envio',
            'en_transito',
            'pendiente_revision',
            'pendiente_envio_taller',
            'en_transito_taller'
        ];

        if (in_array($equipo->estado, $bloqueados)) {
            abort(403);
        }

        $request->validate([
            'tipo' => 'required|in:fallo_tecnico,danado,no_enciende,otro',
            'descripcion' => 'required|string|max:2000',
        ]);

        Incidencia::create([
            'equipo_id' => $equipo->id,
            'sede_id' => $equipo->sede_id,
            'user_id' => $user->id,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'estado' => 'pendiente_revision',
        ]);

        $equipo->update(['estado' => 'pendiente_revision']);

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Incidencia reportada. El técnico la revisará en breve.');
    }

    public function show(Incidencia $incidencia)
    {
        $user = auth()->user();

        if ($user->hasRole('Sede') && (int) $incidencia->sede_id !== (int) $user->sede_id) {
            abort(403);
        }

        $incidencia->load(['equipo', 'sede', 'usuario', 'tecnico']);

        return view('incidencias.show', compact('incidencia'));
    }

    public function aceptar(Request $request, Incidencia $incidencia)
    {
        $this->requireTecnicoOAdmin();

        if ($incidencia->estado !== 'pendiente_revision') {
            return back()->with('error', 'Solo se pueden aceptar incidencias en estado pendiente de revisión.');
        }

        $request->validate([
            'respuesta_tecnico' => 'nullable|string|max:2000',
        ]);

        $incidencia->update([
            'estado' => 'aceptada',
            'tecnico_id' => $incidencia->tecnico_id ?? auth()->id(),
            'respuesta_tecnico' => $request->respuesta_tecnico,
        ]);

        $incidencia->equipo->update(['estado' => 'pendiente_envio_taller']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Incidencia aceptada. La sede puede ahora confirmar el envío al taller.');
    }

    public function rechazar(Request $request, Incidencia $incidencia)
    {
        $this->requireTecnicoOAdmin();

        if ($incidencia->estado !== 'pendiente_revision') {
            return back()->with('error', 'Solo se pueden rechazar incidencias en estado pendiente de revisión.');
        }

        $request->validate([
            'respuesta_tecnico' => 'required|string|max:2000',
        ]);

        $incidencia->update([
            'estado' => 'rechazada',
            'tecnico_id' => $incidencia->tecnico_id ?? auth()->id(),
            'respuesta_tecnico' => $request->respuesta_tecnico,
        ]);

        $equipo = $incidencia->equipo;
        $equipo->update([
            'estado' => $equipo->empleado_id ? 'en_uso' : 'en_almacen',
        ]);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Incidencia rechazada.');
    }

    public function confirmarEnvioTaller(Incidencia $incidencia)
    {
        $user = auth()->user();

        if ($user->hasRole('Sede') && (int) $incidencia->sede_id !== (int) $user->sede_id) {
            abort(403);
        }

        if ($incidencia->estado !== 'aceptada') {
            return back()->with('error', 'Solo se puede confirmar el envío de incidencias aceptadas.');
        }

        $incidencia->update(['estado' => 'en_transito_taller']);
        $incidencia->equipo->update(['estado' => 'en_transito_taller']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Envío confirmado. El técnico recibirá el equipo en el taller.');
    }

    public function confirmarRecepcionTaller(Incidencia $incidencia)
    {
        $this->requireTecnicoOAdmin();

        if ($incidencia->estado !== 'en_transito_taller') {
            return back()->with('error', 'El equipo debe estar en tránsito para confirmar la recepción.');
        }

        $incidencia->update([
            'estado' => 'en_reparacion',
            'tecnico_id' => $incidencia->tecnico_id ?? auth()->id(),
            'fecha_recepcion_taller' => now(),
        ]);

        $incidencia->equipo->update(['estado' => 'en_reparacion']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Recepción confirmada. El equipo está en el taller.');
    }

    public function resolver(Request $request, Incidencia $incidencia)
    {
        $this->requireTecnicoOAdmin();

        if (!in_array($incidencia->estado, ['en_taller', 'en_reparacion'])) {
            return back()->with('error', 'Solo se pueden resolver incidencias que están en el taller.');
        }

        $request->validate([
            'respuesta_tecnico' => 'required|string|max:2000',
        ]);

        $incidencia->update([
            'estado' => 'resuelta',
            'respuesta_tecnico' => $request->respuesta_tecnico,
            'fecha_resolucion' => now(),
        ]);

        $equipo = $incidencia->equipo;
        $equipo->update(['estado' => 'pendiente_envio_sede']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Incidencia resuelta correctamente.');
    }

    public function darDeBaja(Request $request, Incidencia $incidencia)
    {
        $this->requireTecnicoOAdmin();

        if (!in_array($incidencia->estado, ['en_taller', 'en_reparacion'])) {
            return back()->with('error', 'Solo se puede dar de baja desde el taller.');
        }

        $request->validate([
            'respuesta_tecnico' => 'required|string|max:2000',
        ]);

        $incidencia->update([
            'estado' => 'baja',
            'respuesta_tecnico' => $request->respuesta_tecnico,
            'fecha_resolucion' => now(),
        ]);

        $incidencia->equipo->update(['estado' => 'baja']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Equipo dado de baja correctamente.');
    }

    private function requireTecnicoOAdmin(): void
    {
        $user = auth()->user();
        if (!$user->hasRole('Administrador') && !$user->hasRole('Tecnico')) {
            abort(403);
        }
    }

    public function confirmarEnvioSede(Incidencia $incidencia)
    {
        $this->requireTecnicoOAdmin();

        if ($incidencia->equipo->estado !== 'pendiente_envio_sede') {
            return back()->with('error', 'El equipo no está pendiente de envío a la sede.');
        }

        $incidencia->equipo->update(['estado' => 'en_transito_sede']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Envío a la sede confirmado.');
    }

    public function confirmarRecepcionSede(Incidencia $incidencia)
    {
        $user = auth()->user();

        if ($user->hasRole('Sede') && (int) $incidencia->sede_id !== (int) $user->sede_id) {
            abort(403);
        }

        if ($incidencia->equipo->estado !== 'en_transito_sede') {
            return back()->with('error', 'El equipo no está en tránsito hacia la sede.');
        }

        $incidencia->equipo->update(['estado' => 'en_almacen']);

        return redirect()
            ->route('incidencias.show', $incidencia)
            ->with('success', 'Recepción confirmada. El equipo está de vuelta en almacén.');
    }
}