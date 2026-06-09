<x-app-layout>

    <div class="max-w-5xl mx-auto p-8">

        @if (session('info'))
            <div
                class="bg-blue-100 dark:bg-blue-900/40 border border-blue-300 dark:border-blue-700 text-blue-700 dark:text-blue-300 px-5 py-4 rounded-xl mb-6">
                {{ session('info') }}
            </div>
        @endif

        @if (session('success'))
            <div
                class="bg-green-100 dark:bg-green-900/40 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-300 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-red-100 dark:bg-red-900/40 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 px-5 py-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Ficha del equipo</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Información completa del equipo {{ $equipo->etiqueta }}
                </p>
            </div>

            <div class="flex gap-3">

                @if ($equipo->estado == 'en_transito')
                    @php
                        $transferActivo = $equipo->transfers
                            ->where('estado', 'aprobado')
                            ->sortByDesc('fecha_traspaso')
                            ->first();
                    @endphp

                    @if ($transferActivo)
                        @php
                            $puedeConfirmar = false;

                            if (auth()->user()->hasRole('Administrador')) {
                                $puedeConfirmar = true;
                            } elseif (auth()->user()->hasRole('Tecnico')) {
                                $puedeConfirmar = (int) $transferActivo->to_sede_id === (int) auth()->user()->sede_id;
                            } elseif (auth()->user()->hasRole('Sede')) {
                                $puedeConfirmar = (int) $transferActivo->to_sede_id === (int) auth()->user()->sede_id;
                            }
                        @endphp

                        @if ($puedeConfirmar)
                            <button type="button" onclick="abrirModalLlegada()"
                                class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl transition">
                                <x-heroicon-o-qr-code class="w-5 h-5" />
                                Confirmar llegada
                            </button>
                        @endif

                        @role('Administrador')
                            <form id="form-forzar-llegada" action="{{ route('equipos.forzarLlegada', $equipo) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('PATCH')
                            </form>

                            <button type="button" onclick="confirmarForzarLlegada()"
                                class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl transition">
                                <x-heroicon-o-shield-exclamation class="w-5 h-5" />
                                Forzar llegada
                            </button>
                        @endrole
                    @endif
                @endif

                @if ($equipo->estado == 'pendiente_envio')
                    @php
                        $transferActivo = $equipo->transfers
                            ->where('estado', 'aprobado')
                            ->sortByDesc('fecha_traspaso')
                            ->first();
                    @endphp

                    @if ($transferActivo)
                        @role('Administrador')
                            <form action="{{ route('transfers.confirmarEnvio', $transferActivo) }}" method="POST"
                                onsubmit="return confirm('¿Confirmas que el equipo ha sido enviado?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl transition">
                                    Confirmar envío
                                </button>
                            </form>
                        @endrole

                        @role('Sede')
                            @if ($transferActivo->from_sede_id == auth()->user()->sede_id)
                                <form action="{{ route('transfers.confirmarEnvio', $transferActivo) }}" method="POST"
                                    onsubmit="return confirm('¿Confirmas que el equipo ha sido enviado?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl transition">
                                        Confirmar envío
                                    </button>
                                </form>
                            @endif
                        @endrole
                    @endif
                @endif

                @role('Administrador|Sede')
                    @if (
                        !in_array($equipo->estado, [
                            'baja',
                            'pendiente_traspaso',
                            'pendiente_envio',
                            'en_transito',
                            'pendiente_revision',
                            'en_reparacion',
                        ]))
                        <a href="{{ route('transfers.create', $equipo) }}"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-3 rounded-xl transition">
                            @role('Sede')
                                Solicitar reubicación
                            @else
                                Reubicar equipo
                            @endrole
                        </a>
                    @endif
                @endrole

                @role('Sede')
                    @if ((int) $equipo->sede_id === (int) auth()->user()->sede_id)
                        @php $incAbierta = $equipo->incidenciaAbierta; @endphp

                        @if ($incAbierta)
                            <a href="{{ route('incidencias.show', $incAbierta) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-xl transition">
                                Ver incidencia activa
                            </a>
                        @elseif (
                            !in_array($equipo->estado, [
                                'baja',
                                'pendiente_traspaso',
                                'pendiente_envio',
                                'en_transito',
                                'pendiente_revision',
                                'pendiente_envio_taller',
                                'en_transito_taller',
                                'en_reparacion',
                            ]))
                            <a href="{{ route('incidencias.create', $equipo) }}"
                                class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl transition font-semibold">
                                Reportar incidencia
                            </a>
                        @endif
                    @endif
                @endrole

                @role('Administrador|Tecnico')
                    @if ($equipo->incidencias->isNotEmpty())
                        <a href="{{ route('incidencias.historial', ['equipo_id' => $equipo->id]) }}"
                            class="bg-yellow-600 hover:bg-yellow-700 text-white px-5 py-3 rounded-xl transition text-sm">
                            Historial incidencias ({{ $equipo->incidencias->count() }})
                        </a>
                    @endif
                @endrole

                <a href="{{ route('equipos.index') }}"
                    class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                    Volver a equipos
                </a>

            </div>
        </div>

        @role('Administrador|Tecnico|Sede')
            <div
                class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 shadow-sm mb-8 transition-colors">

                <div class="flex flex-wrap items-center justify-center gap-6">

                    @role('Administrador|Tecnico')
                        <div class="flex items-center gap-3">

                            <a href="{{ route('equipos.ficha.excel', $equipo) }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl text-sm transition">
                                Informe EXCEL
                            </a>

                            <a href="{{ route('equipos.ficha.pdf', $equipo) }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl text-sm transition">
                                Informe PDF
                            </a>

                        </div>
                    @endrole

                    @php
                        $transferActivoQr = $equipo->transfers
                            ->where('estado', 'aprobado')
                            ->sortByDesc('fecha_traspaso')
                            ->first();

                        $esDestinoDelTraspaso =
                            $transferActivoQr &&
                            in_array($equipo->estado, ['pendiente_envio', 'en_transito']) &&
                            (int) $transferActivoQr->to_sede_id === (int) auth()->user()->sede_id;

                        $puedeVerIdentificativoQr = auth()->user()->hasRole('Administrador') || !$esDestinoDelTraspaso;
                    @endphp

                    @if ($puedeVerIdentificativoQr)
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false"
                                class="flex items-center gap-1.5 bg-slate-700 hover:bg-slate-800 dark:bg-slate-600 dark:hover:bg-slate-500 text-white px-5 py-2 rounded-xl text-sm transition">
                                Identificativo QR
                                <x-heroicon-o-chevron-down class="w-3.5 h-3.5 transition-transform duration-200"
                                    x-bind:class="open ? 'rotate-180' : ''" />
                            </button>

                            <div x-show="open" x-transition
                                class="absolute right-0 mt-2 w-44 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl shadow-lg z-20 overflow-hidden">

                                <a href="{{ route('equipos.qr', ['equipo' => $equipo, 'formato' => 'svg']) }}"
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-white hover:bg-slate-100 dark:hover:bg-slate-600 transition">
                                    <span
                                        class="font-mono text-xs bg-slate-200 dark:bg-slate-500 px-1.5 py-0.5 rounded w-8 text-center">
                                        SVG
                                    </span>
                                    Vectorial
                                </a>

                                <a href="{{ route('equipos.qr', ['equipo' => $equipo, 'formato' => 'png']) }}"
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-white hover:bg-slate-100 dark:hover:bg-slate-600 transition">
                                    <span
                                        class="font-mono text-xs bg-slate-200 dark:bg-slate-500 px-1.5 py-0.5 rounded w-8 text-center">
                                        PNG
                                    </span>
                                    Imagen
                                </a>

                                <a href="{{ route('equipos.qr', ['equipo' => $equipo, 'formato' => 'jpg']) }}"
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-white hover:bg-slate-100 dark:hover:bg-slate-600 transition">
                                    <span
                                        class="font-mono text-xs bg-slate-200 dark:bg-slate-500 px-1.5 py-0.5 rounded w-8 text-center">
                                        JPG
                                    </span>
                                    Comprimido
                                </a>

                            </div>
                        </div>
                    @endif

                </div>

            </div>
        @endrole

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden transition-colors">
            <table class="w-full text-slate-700 dark:text-white">

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Foto del equipo
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        @if ($equipo->foto)
                            <img src="{{ asset('storage/' . $equipo->foto) }}" alt="Foto del equipo"
                                class="w-48 rounded-xl border border-slate-300 dark:border-slate-700 shadow">
                        @else
                            Sin foto
                        @endif
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Etiqueta interna
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->etiqueta ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Número de serie
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->numero_serie ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Categoría
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->categoria ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Marca
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->marca ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Modelo
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->modelo ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Estado
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        @if ($equipo->estado == 'en_uso')
                            En uso
                        @elseif($equipo->estado == 'en_almacen')
                            En almacén
                        @elseif($equipo->estado == 'en_reparacion')
                            En reparación
                        @elseif($equipo->estado == 'en_transito')
                            En tránsito
                        @elseif($equipo->estado == 'pendiente_traspaso')
                            Pendiente de traspaso
                        @elseif($equipo->estado == 'pendiente_envio')
                            Pendiente de envío
                        @elseif($equipo->estado == 'baja')
                            Baja
                        @elseif($equipo->estado == 'pendiente_revision')
                            Incidencia pendiente de revisión
                        @elseif($equipo->estado == 'pendiente_envio_taller')
                            Pendiente de envío al taller
                        @elseif($equipo->estado == 'en_transito_taller')
                            En tránsito al taller
                        @elseif($equipo->estado == 'en_reparacion')
                            En reparación
                        @elseif($equipo->estado == 'pendiente_envio_sede')
                            Reparado — pendiente de envío a sede
                        @elseif($equipo->estado == 'en_transito_sede')
                            En tránsito de vuelta a sede
                        @endif
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Sede asignada
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->sede->nombre ?? 'Sin asignar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Ubicación
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->ubicacion ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Departamento
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->departamento ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Fecha compra
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->fecha_compra ?? 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Precio
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->precio ? $equipo->precio . ' €' : 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Garantía
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->garantia_meses ? $equipo->garantia_meses . ' meses' : 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th
                        class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Observaciones
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->observaciones ?? 'Sin observaciones' }}
                    </td>
                </tr>

            </table>
        </div>

        @role('Administrador|Tecnico')
            <div
                class="mt-10 bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 transition-colors">

                <h2 class="text-2xl font-bold mb-6 text-slate-900 dark:text-white">
                    Historial de traspasos
                </h2>

                @forelse($equipo->transfers->sortByDesc('fecha_traspaso') as $transfer)
                    <div class="flex flex-col md:flex-row md:items-center gap-2 mb-3">

                        <div class="font-semibold text-lg text-slate-900 dark:text-white">
                            {{ $transfer->fromSede->nombre ?? 'Sin sede' }}
                            →
                            {{ $transfer->toSede->nombre ?? 'Sin sede' }}
                        </div>

                        <div class="text-sm text-slate-500 dark:text-slate-300 md:ml-6">
                            {{ \Carbon\Carbon::parse($transfer->fecha_traspaso)->format('d/m/Y H:i') }}
                        </div>

                        <span
                            class="text-xs px-3 py-1 rounded-full font-semibold
                                        {{ $transfer->estado === 'aprobado' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $transfer->estado === 'pendiente' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $transfer->estado === 'rechazado' ? 'bg-red-100 text-red-700' : '' }}
                                        {{ $transfer->estado === 'completado' ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ ucfirst($transfer->estado) }}
                        </span>

                    </div>

                @empty

                    <div class="text-slate-500 dark:text-slate-400">
                        Este equipo todavía no tiene historial de traspasos.
                    </div>
                @endforelse

            </div>
        @endrole

    </div>

    @if ($equipo->estado == 'en_transito' && isset($puedeConfirmar) && $puedeConfirmar)
        <div id="modal-llegada"
            class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4">

                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Confirmar llegada</h2>
                    <button onclick="cerrarModalLlegada()"
                        class="text-slate-400 hover:text-slate-700 dark:hover:text-white">
                        <x-heroicon-o-x-mark class="w-5 h-5" />
                    </button>
                </div>

                <div id="seccion-movil" class="hidden">
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-3 text-center">
                        Apunta la cámara al QR del equipo físico
                    </p>
                    <div id="qr-reader"
                        class="w-full rounded-xl overflow-hidden border border-slate-200 dark:border-slate-600"></div>
                    <p id="qr-estado" class="text-xs text-center text-slate-400 mt-3">Iniciando cámara...</p>
                    <div id="qr-error"
                        class="hidden mt-3 bg-red-100 dark:bg-red-900/40 border border-red-300 text-red-700 dark:text-red-300 px-3 py-2 rounded-xl text-xs">
                        El QR escaneado no coincide con el equipo esperado.
                    </div>
                </div>

                <div id="seccion-pc" class="hidden text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        Escanea este código con tu móvil para continuar desde allí:
                    </p>
                    <div id="qr-temporal-img" class="flex justify-center mb-3">
                        <div class="w-16 h-16 rounded-xl bg-slate-100 dark:bg-slate-700 animate-pulse"></div>
                    </div>
                    <p class="text-xs text-slate-400 dark:text-slate-500">El enlace caduca en 10 minutos</p>
                </div>

                <form id="form-confirmar-llegada" action="{{ route('equipos.confirmarLlegada', $equipo) }}"
                    method="POST" class="hidden">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="qr_escaneado" id="qr-escaneado-input">
                </form>

                <button onclick="cerrarModalLlegada()"
                    class="mt-5 w-full bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-800 dark:text-white py-2 rounded-xl text-sm transition">
                    Cancelar
                </button>

            </div>
        </div>

        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
        <script>
            const QR_ESPERADO = "{{ route('equipos.show', $equipo) }}";
            const TOKEN_URL = "{{ route('equipos.generarTokenQr', $equipo) }}";
            const CSRF_TOKEN = "{{ csrf_token() }}";
            const ES_MOVIL = /Mobi|Android|iPhone|iPad|iPod|tablet/i.test(navigator.userAgent);

            const normalizar = url => url.replace(/\/$/, '').replace(/^http:/, 'https:');

            let scanner = null;

            function abrirModalLlegada() {
                document.getElementById('modal-llegada').classList.remove('hidden');

                if (ES_MOVIL) {
                    document.getElementById('seccion-movil').classList.remove('hidden');
                    iniciarEscaner();
                } else {
                    document.getElementById('seccion-pc').classList.remove('hidden');
                    generarQrTemporal();
                }
            }

            function cerrarModalLlegada() {
                document.getElementById('modal-llegada').classList.add('hidden');
                detenerEscaner();
                // Resetear secciones
                document.getElementById('seccion-movil').classList.add('hidden');
                document.getElementById('seccion-pc').classList.add('hidden');
                document.getElementById('qr-error')?.classList.add('hidden');
            }

            function iniciarEscaner() {
                scanner = new Html5Qrcode("qr-reader");
                scanner.start({
                        facingMode: "environment"
                    }, {
                        fps: 10,
                        qrbox: {
                            width: 220,
                            height: 220
                        }
                    },
                    (decoded) => {
                        if (normalizar(decoded) === normalizar(QR_ESPERADO)) {
                            document.getElementById('qr-estado').textContent = 'QR correcto. Confirmando...';
                            document.getElementById('qr-estado').classList.add('text-green-600');
                            document.getElementById('qr-error').classList.add('hidden');
                            detenerEscaner();
                            setTimeout(() => {
                                document.getElementById('qr-escaneado-input').value = decoded;
                                document.getElementById('form-confirmar-llegada').submit();
                            }, 700);
                        } else {
                            document.getElementById('qr-error').classList.remove('hidden');
                        }
                    },
                    () => {}
                ).catch(err => {
                    document.getElementById('qr-estado').textContent = 'No se pudo acceder a la cámara: ' + err;
                });
            }

            function detenerEscaner() {
                if (scanner) {
                    scanner.stop().catch(() => {});
                    scanner = null;
                }
            }

            function generarQrTemporal() {
                const contenedor = document.getElementById('qr-temporal-img');

                contenedor.innerHTML = `
        <div class="w-16 h-16 rounded-xl bg-slate-100 dark:bg-slate-700 animate-pulse"></div>
    `;

                fetch(TOKEN_URL, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json',
                        }
                    })
                    .then(r => {
                        if (!r.ok) {
                            throw new Error('Error al generar el token');
                        }

                        return r.json();
                    })
                    .then(data => {
                        if (!data.qr) {
                            throw new Error('No se recibió el QR temporal');
                        }

                        contenedor.innerHTML = `
                <div class="bg-white p-3 rounded-xl inline-block shadow border border-slate-200">
                    ${data.qr}
                </div>
            `;
                    })
                    .catch(() => {
                        contenedor.innerHTML = `
                <div class="bg-red-100 dark:bg-red-900/40 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl text-xs">
                    Error al generar el enlace temporal.
                </div>
            `;
                    });
            }

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') cerrarModalLlegada();
            });

            if (!ES_MOVIL && document.getElementById('modal-llegada')) {
                const TRANSFER_ID =
                    {{ $equipo->transfers->where('estado', 'aprobado')->sortByDesc('fecha_traspaso')->first()?->id ?? 'null' }};

                if (TRANSFER_ID) {
                    const intervalo = setInterval(async () => {
                        try {
                            const res = await fetch(`/transfers/${TRANSFER_ID}/estado`, {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });
                            const data = await res.json();
                            if (data.completado) {
                                clearInterval(intervalo);
                                window.location.href = "{{ route('equipos.show', $equipo) }}";
                            }
                        } catch (e) {}
                    }, 3000);
                }
            }

            function confirmarForzarLlegada() {
                if (confirm(
                        '¿Seguro que quieres forzar la llegada?\n\nEsto marcará el traspaso como completado sin verificar el QR físico.'
                    )) {
                    if (confirm('Segunda confirmación: ¿confirmas que el equipo ha llegado físicamente a su destino?')) {
                        document.getElementById('form-forzar-llegada').submit();
                    }
                }
            }
        </script>
    @endif
    @if ($equipo->estado == 'en_transito')
        @php
            $transferParaPolling = $equipo->transfers
                ->where('estado', 'aprobado')
                ->sortByDesc('fecha_traspaso')
                ->first();
        @endphp

        @if ($transferParaPolling)
            <script>
                (function() {
                    const ES_MOVIL = /Mobi|Android|iPhone|iPad|iPod|tablet/i.test(navigator.userAgent);
                    if (ES_MOVIL) return;

                    const TRANSFER_ID = {{ $transferParaPolling->id }};
                    const REDIRECT_URL = "{{ route('equipos.show', $equipo) }}";

                    const intervalo = setInterval(async () => {
                        try {
                            const res = await fetch(`/transfers/${TRANSFER_ID}/estado`, {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });
                            const data = await res.json();
                            if (data.completado) {
                                clearInterval(intervalo);
                                window.location.href = REDIRECT_URL;
                            }
                        } catch (e) {}
                    }, 3000);
                })();
            </script>
        @endif
    @endif
</x-app-layout>
