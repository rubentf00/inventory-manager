<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\User;
use App\Models\Transfer;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Models\Sede;
use App\Models\Departamento;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\EquipoFichaExport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\EquipoAsignado;
use App\Mail\EquipoRecibido;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $estado = $request->input('estado');
        $sedeId = $request->input('sede_id');
        $ubicacion = $request->input('ubicacion');
        $departamento = $request->input('departamento');

        $query = Equipo::query();

        if (auth()->user()->hasRole('Sede')) {
            $userSedeId = auth()->user()->sede_id;

            $transfersPendientesIds = Transfer::where('from_sede_id', $userSedeId)
                ->where('estado', 'aprobado')
                ->whereHas('equipo', function ($q) {
                    $q->where('estado', 'pendiente_envio');
                })
                ->pluck('equipo_id');

            $query->where(function ($q) use ($userSedeId, $transfersPendientesIds) {
                $q->where('sede_id', $userSedeId)
                    ->orWhereIn('id', $transfersPendientesIds);
            });
        }

        if (auth()->user()->hasRole('Tecnico')) {
            $query->where('sede_id', auth()->user()->sede_id);
        }

        $equipos = $query
            ->with(['sede', 'transfers', 'incidenciaAbierta', 'ultimaIncidencia'])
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
            ->when($sedeId, function ($query, $sedeId) {
                $query->where('sede_id', $sedeId);
            })
            ->when($ubicacion, function ($query, $ubicacion) {
                $query->where('ubicacion', $ubicacion);
            })
            ->when($departamento, function ($query, $departamento) {
                $query->where('departamento', $departamento);
            })
            ->orderBy('etiqueta')
            ->get();

        $sedes = Sede::orderBy('nombre')->get();
        $ubicaciones = Equipo::whereNotNull('ubicacion')
            ->distinct()
            ->orderBy('ubicacion')
            ->pluck('ubicacion');
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('equipos.index', compact(
            'equipos',
            'buscar',
            'estado',
            'sedeId',
            'sedes',
            'ubicacion',
            'departamento',
            'ubicaciones',
            'departamentos'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $empleados = User::role(['Sede', 'Tecnico'])->orderBy('name')->get();
        $sedes = Sede::orderBy('nombre')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        $ubicaciones = Equipo::whereNotNull('ubicacion')
            ->distinct()
            ->orderBy('ubicacion')
            ->pluck('ubicacion');
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('equipos.create', compact('empleados', 'sedes', 'categorias', 'ubicaciones', 'departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'etiqueta' => 'required|string|max:255|unique:equipos,etiqueta',
            'numero_serie' => 'nullable|string|max:255',
            'categoria' => 'required|string|max:255',
            'marca' => 'nullable|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'estado' => 'nullable|string',
            'empleado_id' => 'nullable|exists:users,id',
            'sede_id' => 'nullable|exists:sedes,id',
            'ubicacion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'fecha_compra' => 'nullable|date',
            'precio' => 'nullable|numeric',
            'garantia_meses' => 'nullable|integer',
            'observaciones' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('equipos', 'public');
        }

        $equipo = Equipo::create([
            'etiqueta' => $request->etiqueta,
            'numero_serie' => $request->numero_serie,
            'categoria' => $request->categoria,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'estado' => $request->empleado_id ? 'en_uso' : ($request->estado ?? 'en_almacen'),
            'empleado_id' => $request->empleado_id,
            'sede_id' => auth()->user()->hasRole('Tecnico')
                ? auth()->user()->sede_id
                : $request->sede_id,
            'ubicacion' => $request->ubicacion,
            'departamento' => $request->departamento,
            'fecha_compra' => $request->fecha_compra,
            'precio' => $request->precio,
            'garantia_meses' => $request->garantia_meses,
            'observaciones' => $request->observaciones,
            'foto' => $foto,
        ]);

        if ($equipo->empleado_id) {

            Transfer::create([
                'estado' => 'completado',
                'from_sede_id' => $equipo->sede_id,
                'to_sede_id' => $equipo->sede_id,
                'equipo_id' => $equipo->getKey(),
                'from_user_id' => null,
                'to_user_id' => $equipo->empleado_id,
                'motivo' => 'Asignación inicial del equipo',
                'fecha_traspaso' => now(),
            ]);

            try {
                Mail::to($equipo->empleado->email)
                    ->send(new EquipoAsignado($equipo, auth()->user()));
            } catch (\Exception $e) {
                // El equipo se guarda aunque falle el envío del email
            }
        }

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo creado correctamente');
    }

    private function autorizarEquipo(Equipo $equipo): void
    {
        if (!auth()->user()->hasRole('Tecnico')) {
            return;
        }

        $userSedeId = auth()->user()->sede_id;

        $equipoEnSuSede = (int) $equipo->sede_id === (int) $userSedeId;

        $transferHaciaSuSede = $equipo->transfers()
            ->where('estado', 'aprobado')
            ->where('to_sede_id', $userSedeId)
            ->exists();

        if (!$equipoEnSuSede && !$transferHaciaSuSede) {
            abort(403);
        }
    }

    public function show(Equipo $equipo)
    {

        $this->autorizarEquipo($equipo);

        if (auth()->user()->hasRole('Sede')) {
            $userSedeId = auth()->user()->sede_id;

            $tieneTransferDesdeSuSede = $equipo->transfers()
                ->where('from_sede_id', $userSedeId)
                ->where('estado', 'aprobado')
                ->exists();

            if ((int) $equipo->sede_id !== (int) $userSedeId && !$tieneTransferDesdeSuSede) {
                abort(403);
            }
        }

        $equipo->load([
            'sede',
            'transfers.fromSede',
            'transfers.toSede',
        ]);

        if (
            auth()->user()->hasRole('Tecnico')
            && $equipo->estado === 'en_transito'
        ) {
            $transferActivo = $equipo->transfers()
                ->where('estado', 'aprobado')
                ->latest('fecha_traspaso')
                ->first();

            if (
                $transferActivo &&
                (int) $transferActivo->to_sede_id !== (int) auth()->user()->sede_id
            ) {
                return redirect()
                    ->route('transfers.pendientes')
                    ->with('info', 'Este equipo está en tránsito hacia otra sede. Puedes seguirlo desde aquí.');
            }
        }

        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        $empleados = User::role(['Sede', 'Tecnico'])->orderBy('name')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        $ubicaciones = Sede::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('equipos.edit', compact('equipo', 'empleados', 'categorias', 'ubicaciones', 'departamentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        $request->validate([
            'etiqueta' => 'required|string|max:255|unique:equipos,etiqueta,' . $equipo->getKey(),
            'numero_serie' => 'nullable|string|max:255',
            'categoria' => 'required|string|max:255',
            'marca' => 'nullable|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'estado' => 'required|string',
            'empleado_id' => 'nullable|exists:users,id',
            'sede_id' => 'nullable|exists:sedes,id',
            'ubicacion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'fecha_compra' => 'nullable|date',
            'precio' => 'nullable|numeric',
            'garantia_meses' => 'nullable|integer',
            'observaciones' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $foto = $equipo->foto;

        if ($request->hasFile('foto')) {

            if ($equipo->foto) {
                Storage::disk('public')->delete($equipo->foto);
            }

            $foto = $request->file('foto')->store('equipos', 'public');
        }

        $empleadoAnterior = $equipo->empleado_id;

        $equipo->update([
            'etiqueta' => $request->etiqueta,
            'numero_serie' => $request->numero_serie,
            'categoria' => $request->categoria,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'estado' => $request->empleado_id
                ? 'en_uso'
                : ($request->estado === 'en_uso' ? 'en_almacen' : $request->estado),
            'empleado_id' => $request->empleado_id,
            'sede_id' => auth()->user()->hasRole('Tecnico')
                ? auth()->user()->sede_id
                : $request->sede_id,
            'ubicacion' => $request->ubicacion,
            'departamento' => $request->departamento,
            'fecha_compra' => $request->fecha_compra,
            'precio' => $request->precio,
            'garantia_meses' => $request->garantia_meses,
            'observaciones' => $request->observaciones,
            'foto' => $foto,
        ]);

        if ($empleadoAnterior != $equipo->empleado_id) {

            Transfer::create([
                'equipo_id' => $equipo->getKey(),
                'from_user_id' => $empleadoAnterior,
                'to_user_id' => $equipo->empleado_id,
                'estado' => 'completado',
                'from_sede_id' => $equipo->sede_id,
                'to_sede_id' => $equipo->sede_id,
                'motivo' => 'Cambio de empleado asignado desde edición',
                'fecha_traspaso' => now(),
            ]);

            if ($equipo->empleado_id) {
                try {
                    Mail::to($equipo->empleado->email)
                        ->send(new EquipoAsignado($equipo, auth()->user()));
                } catch (\Exception $e) {
                    // El equipo se guarda aunque falle el envío del email
                }
            }
        }

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Equipo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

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
        $this->autorizarEquipo($equipo);

        $equipo->update([
            'estado' => $equipo->empleado_id ? 'en_uso' : 'en_almacen',
        ]);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo restaurado correctamente');

    }

    public function confirmarLlegada(Request $request, Equipo $equipo)
    {
        if ($equipo->estado !== 'en_transito') {
            return back()->with('error', 'Este equipo no está en tránsito.');
        }

        $transfer = $equipo->transfers()
            ->where('estado', 'aprobado')
            ->latest()
            ->first();

        if (!$transfer) {
            return back()->with('error', 'No se encontró un traspaso aprobado para este equipo.');
        }

        $sedeDestino = Sede::find($transfer->to_sede_id);
        $esTecnicoDestino = $sedeDestino && $sedeDestino->es_tecnica;

        if ($esTecnicoDestino) {
            if (!auth()->user()->hasRole('Administrador') && !auth()->user()->hasRole('Tecnico')) {
                abort(403);
            }
        } else {
            if (auth()->user()->hasRole('Tecnico')) {
                abort(403);
            }
            if (
                auth()->user()->hasRole('Sede')
                && (int) $transfer->to_sede_id !== (int) auth()->user()->sede_id
            ) {
                abort(403);
            }
        }

        $qrEsperado = route('equipos.show', $equipo);
        $qrEscaneado = $request->input('qr_escaneado');

        if (!$qrEscaneado) {
            return back()->with('error', 'No se recibió ningún código QR escaneado.');
        }

        $normalizar = fn($url) => rtrim(preg_replace('/^http:/', 'https:', $url), '/');

        if ($normalizar($qrEscaneado) !== $normalizar($qrEsperado)) {
            return back()->with('error', 'El QR escaneado no coincide con el equipo esperado.');
        }

        $updateData = ['estado' => 'completado'];
        if ($transfer->qr_token) {
            $updateData['qr_token_used'] = true;
        }
        $transfer->update($updateData);

        $equipo->update([
            'sede_id' => $transfer->to_sede_id,
            'empleado_id' => null,
            'estado' => 'en_almacen',
        ]);

        try {
            $destinatarios = User::role(['Administrador', 'Tecnico'])->get();
            foreach ($destinatarios as $destinatario) {
                Mail::to($destinatario->email)->send(new EquipoRecibido($equipo, $transfer, auth()->user()));
            }
        } catch (\Exception $e) {
            // La llegada se confirma aunque falle el email
        }

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Llegada confirmada correctamente.');
    }

    public function generarTokenQr(Equipo $equipo)
    {
        if ($equipo->estado !== 'en_transito') {
            return response()->json(['error' => 'El equipo no está en tránsito.'], 422);
        }

        $transfer = $equipo->transfers()
            ->where('estado', 'aprobado')
            ->latest()
            ->first();

        if (!$transfer) {
            return response()->json(['error' => 'No se encontró un traspaso aprobado.'], 422);
        }

        $usuario = auth()->user();

        $puedeGenerarToken =
            $usuario->hasRole('Administrador') ||
            (
                $usuario->hasRole('Tecnico') &&
                (int) $transfer->to_sede_id === (int) $usuario->sede_id
            ) ||
            (
                $usuario->hasRole('Sede') &&
                (int) $transfer->to_sede_id === (int) $usuario->sede_id
            );

        if (!$puedeGenerarToken) {
            abort(403);
        }

        $token = Str::random(64);

        $transfer->update([
            'qr_token' => $token,
            'qr_token_expires_at' => now()->addMinutes(10),
            'qr_token_used' => false,
        ]);

        $url = route('equipos.confirmarLlegada.movil', ['token' => $token]);

        $qrTemporal = QrCode::format('svg')
            ->size(180)
            ->generate($url);

        return response()->json([
            'url' => $url,
            'qr' => (string) $qrTemporal,
        ]);
    }

    public function confirmarLlegadaMovil(Request $request, string $token)
    {
        $transfer = Transfer::where('qr_token', $token)
            ->where('estado', 'aprobado')
            ->first();

        if (!$transfer) {
            return view('equipos.qr-error', ['mensaje' => 'El enlace no es válido o ya fue utilizado.']);
        }

        if ($transfer->qr_token_used) {
            return view('equipos.qr-error', ['mensaje' => 'Este enlace ya fue utilizado.']);
        }

        if (now()->isAfter($transfer->qr_token_expires_at)) {
            return view('equipos.qr-error', ['mensaje' => 'Este enlace ha caducado. Genera uno nuevo desde el PC.']);
        }

        $equipo = $transfer->equipo;

        return view('equipos.confirmar-llegada-movil', compact('equipo', 'transfer', 'token'));
    }

    public function procesarConfirmacionMovil(Request $request, string $token)
    {
        $transfer = Transfer::where('qr_token', $token)
            ->where('estado', 'aprobado')
            ->first();

        if (!$transfer) {
            return view('equipos.qr-error', ['mensaje' => 'El enlace no es válido o ya fue utilizado.']);
        }

        if ($transfer->qr_token_used) {
            return view('equipos.qr-error', ['mensaje' => 'Este enlace ya fue utilizado.']);
        }

        if (now()->isAfter($transfer->qr_token_expires_at)) {
            return view('equipos.qr-error', ['mensaje' => 'Este enlace ha caducado. Genera uno nuevo desde el PC.']);
        }

        $equipo = $transfer->equipo;

        $qrEsperado = route('equipos.show', $equipo);
        $qrEscaneado = $request->input('qr_escaneado');

        if (!$qrEscaneado) {
            return back()->with('error', 'No se recibió ningún código QR escaneado.');
        }

        $normalizar = fn($url) => rtrim(preg_replace('/^http:/', 'https:', $url), '/');

        if ($normalizar($qrEscaneado) !== $normalizar($qrEsperado)) {
            return back()->with('error', 'El QR escaneado no coincide con el equipo esperado.');
        }

        $sedeDestino = Sede::find($transfer->to_sede_id);
        $esTecnicoDestino = $sedeDestino && $sedeDestino->es_tecnica;

        $transfer->update([
            'estado' => 'completado',
            'qr_token_used' => true,
        ]);

        $equipo->update([
            'sede_id' => $transfer->to_sede_id,
            'empleado_id' => null,
            'estado' => 'en_almacen',
        ]);

        try {
            $destinatarios = User::role(['Administrador', 'Tecnico'])->get();
            foreach ($destinatarios as $destinatario) {
                Mail::to($destinatario->email)->send(new EquipoRecibido($equipo, $transfer, null));
            }
        } catch (\Exception $e) {
            // La llegada se confirma aunque falle el email
        }

        return view('equipos.llegada-confirmada', compact('equipo'));
    }

    public function exportarFichaPdf(Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        $equipo->load([
            'sede',
            'transfers.fromUser',
            'transfers.toUser'
        ]);

        $pdf = Pdf::loadView('equipos.ficha-pdf', compact('equipo'));
        return $pdf->download('ficha-equipo-' . $equipo->etiqueta . '.pdf');
    }

    public function exportarFichaExcel(Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        return Excel::download(
            new EquipoFichaExport($equipo),
            'ficha-equipo-' . $equipo->etiqueta . '.xlsx',
        );
    }

    public function descargarQr(Request $request, Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);
        if (
            auth()->user()->hasRole('Sede') &&
            (int) $equipo->sede_id !== (int) auth()->user()->sede_id
        ) {
            abort(403);
        }

        $transferActivo = $equipo->transfers()
            ->where('estado', 'aprobado')
            ->latest('fecha_traspaso')
            ->first();

        if (
            $transferActivo &&
            in_array($equipo->estado, ['pendiente_envio', 'en_transito']) &&
            !auth()->user()->hasRole('Administrador') &&
            (int) $transferActivo->to_sede_id === (int) auth()->user()->sede_id
        ) {
            return redirect()
                ->route('equipos.show', $equipo)
                ->with('error', 'No puedes descargar el identificativo QR de un equipo que todavía no has recibido físicamente.');
        }

        $formato = in_array($request->input('formato'), ['svg', 'png', 'jpg'])
            ? $request->input('formato')
            : 'svg';

        $url = route('equipos.show', $equipo);
        $nombre = 'qr-equipo-' . $equipo->etiqueta;

        if ($formato === 'svg') {
            $qr = QrCode::format('svg')->size(400)->generate($url);
            return response($qr)
                ->header('Content-Type', 'image/svg+xml')
                ->header('Content-Disposition', 'attachment; filename="' . $nombre . '.svg"');
        }

        $qr = QrCode::format('png')->size(400)->generate($url);

        if ($formato === 'jpg') {
            $src = imagecreatefromstring($qr);
            $jpg = imagecreatetruecolor(imagesx($src), imagesy($src));
            imagefill($jpg, 0, 0, imagecolorallocate($jpg, 255, 255, 255));
            imagecopy($jpg, $src, 0, 0, 0, 0, imagesx($src), imagesy($src));
            ob_start();
            imagejpeg($jpg, null, 95);
            $data = ob_get_clean();
            imagedestroy($src);
            imagedestroy($jpg);

            return response($data)
                ->header('Content-Type', 'image/jpeg')
                ->header('Content-Disposition', 'attachment; filename="' . $nombre . '.jpg"');
        }

        return response($qr)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $nombre . '.png"');
    }

    public function forzarLlegada(Equipo $equipo)
    {
        if ($equipo->estado !== 'en_transito') {
            return back()->with('error', 'Este equipo no está en tránsito.');
        }

        $transfer = $equipo->transfers()
            ->where('estado', 'aprobado')
            ->latest()
            ->first();

        if (!$transfer) {
            return back()->with('error', 'No se encontró un traspaso aprobado para este equipo.');
        }

        $transfer->update([
            'estado' => 'completado',
            'qr_token_used' => true,
        ]);

        $equipo->update([
            'sede_id' => $transfer->to_sede_id,
            'empleado_id' => null,
            'estado' => 'en_almacen',
        ]);

        try {
            $destinatarios = User::role(['Administrador', 'Tecnico'])->get();
            foreach ($destinatarios as $destinatario) {
                Mail::to($destinatario->email)->send(new EquipoRecibido($equipo, $transfer, auth()->user()));
            }
        } catch (\Exception $e) {
            // La llegada se confirma aunque falle el email
        }

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('success', 'Llegada forzada confirmada manualmente por administrador.');
    }

    public function ponerEnUso(Equipo $equipo)
    {
        $user = auth()->user();

        if ($user->hasRole('Sede') && (int) $equipo->sede_id !== (int) $user->sede_id) {
            abort(403);
        }

        if ($equipo->estado !== 'en_almacen') {
            return back()->with('error', 'El equipo no está en almacén.');
        }

        $equipo->update(['estado' => 'en_uso']);

        return back()->with('success', 'Equipo marcado como en uso.');
    }

}