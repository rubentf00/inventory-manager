<x-app-layout>

    <div class="max-w-4xl mx-auto p-8">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Ficha de incidencia</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">
                    Equipo:
                    <a href="{{ route('equipos.show', $incidencia->equipo) }}"
                        class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                        {{ $incidencia->equipo->etiqueta ?? 'Eliminado' }}
                    </a>
                </p>
            </div>
            <a href="{{ route('incidencias.index') }}"
                class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition text-sm">
                Volver a incidencias
            </a>
            <a href="{{ route('equipos.show', $incidencia->equipo) }}"
                class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition text-sm">
                Ver equipo
            </a>
        </div>

        @foreach (['success', 'error'] as $msg)
            @if (session($msg))
                @php $c = $msg === 'success' ? 'green' : 'red'; @endphp
                <div
                    class="bg-{{ $c }}-100 dark:bg-{{ $c }}-900/40 border border-{{ $c }}-300 dark:border-{{ $c }}-700 text-{{ $c }}-700 dark:text-{{ $c }}-300 px-5 py-4 rounded-xl mb-6">
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

        <div
            class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-8 shadow-sm mb-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                <div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Estado</p>
                    @php
                        $badges = [
                            'pendiente_revision' => 'bg-red-100 text-red-700',
                            'aceptada' => 'bg-orange-100 text-orange-700',
                            'rechazada' => 'bg-slate-200 text-slate-600',
                            'en_transito_taller' => 'bg-blue-100 text-blue-700',
                            'en_taller' => 'bg-purple-100 text-purple-700',
                            'en_reparacion' => 'bg-purple-200 text-purple-800',
                            'resuelta' => 'bg-green-100 text-green-700',
                            'baja' => 'bg-slate-300 text-slate-700',
                        ];
                        $badge = $badges[$incidencia->estado] ?? 'bg-slate-100 text-slate-500';
                    @endphp
                    <span class="inline-block px-4 py-1 rounded-full font-bold text-base {{ $badge }}">
                        {{ $incidencia->etiquetaEstado() }}
                    </span>
                </div>

                <div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Tipo</p>
                    <p class="text-slate-900 dark:text-white font-medium">{{ $incidencia->etiquetaTipo() }}</p>
                </div>

                <div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Sede</p>
                    <p class="text-slate-900 dark:text-white">{{ $incidencia->sede->nombre ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Reportado por</p>
                    <p class="text-slate-900 dark:text-white">{{ $incidencia->usuario->name ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Técnico asignado</p>
                    <p class="text-slate-900 dark:text-white">{{ $incidencia->tecnico->name ?? 'Sin asignar' }}</p>
                </div>

                <div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Fecha de reporte</p>
                    <p class="text-slate-900 dark:text-white">{{ $incidencia->created_at->format('d/m/Y H:i') }}</p>
                </div>

                @if ($incidencia->fecha_recepcion_taller)
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Recepción en taller</p>
                        <p class="text-slate-900 dark:text-white">
                            {{ $incidencia->fecha_recepcion_taller->format('d/m/Y H:i') }}</p>
                    </div>
                @endif

                @if ($incidencia->fecha_resolucion)
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Fecha de resolución</p>
                        <p class="text-slate-900 dark:text-white">
                            {{ $incidencia->fecha_resolucion->format('d/m/Y H:i') }}</p>
                    </div>
                @endif

                <div class="md:col-span-2">
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Descripción del problema</p>
                    <p
                        class="text-slate-900 dark:text-white bg-slate-50 dark:bg-slate-900 rounded-xl p-4 leading-relaxed">
                        {{ $incidencia->descripcion }}
                    </p>
                </div>

                @if ($incidencia->respuesta_tecnico)
                    <div class="md:col-span-2">
                        <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1">Respuesta del técnico</p>
                        <p
                            class="text-slate-900 dark:text-white bg-slate-50 dark:bg-slate-900 rounded-xl p-4 leading-relaxed">
                            {{ $incidencia->respuesta_tecnico }}
                        </p>
                    </div>
                @endif

            </div>
        </div>

        <div id="accion">

            @if ($incidencia->estado === 'pendiente_revision')
                @role('Administrador|Tecnico')
                    <div
                        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm mb-6 space-y-6">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Decisión del técnico</h2>

                        <form action="{{ route('incidencias.aceptar', $incidencia) }}" method="POST" class="space-y-3">
                            @csrf @method('PATCH')
                            <textarea name="respuesta_tecnico" rows="2"
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Comentario opcional al aceptar..."></textarea>
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                                <x-heroicon-o-check class="w-4 h-4 inline-block mr-1" /> Aceptar incidencia
                            </button>
                        </form>

                        <hr class="border-slate-200 dark:border-slate-700">

                        <form action="{{ route('incidencias.rechazar', $incidencia) }}" method="POST" class="space-y-3">
                            @csrf @method('PATCH')
                            <textarea name="respuesta_tecnico" rows="2" required
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500"
                                placeholder="Motivo del rechazo (obligatorio)..."></textarea>
                            <button type="submit" onclick="return confirm('¿Seguro que quieres rechazar esta incidencia?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                                <x-heroicon-o-x-mark class="w-4 h-4 inline-block mr-1" /> Rechazar incidencia
                            </button>
                        </form>
                    </div>
                @endrole
            @endif

            @if ($incidencia->estado === 'aceptada')
                @if (auth()->user()->hasRole('Administrador') ||
                        (auth()->user()->hasRole('Sede') && (int) $incidencia->sede_id === (int) auth()->user()->sede_id))
                    <div
                        class="bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-700 rounded-2xl p-6 shadow-sm mb-6">
                        <h2 class="text-xl font-bold text-orange-800 dark:text-orange-300 mb-2">Confirmar envío al
                            taller</h2>
                        <p class="text-sm text-orange-700 dark:text-orange-400 mb-4">
                            La incidencia ha sido aceptada. Cuando hayas enviado físicamente el equipo al taller,
                            confírmalo aquí.
                        </p>
                        <form action="{{ route('incidencias.confirmarEnvioTaller', $incidencia) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                onclick="return confirm('¿Confirmas que el equipo ha sido enviado físicamente al taller?')"
                                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold transition">
                                Confirmar envío al taller
                            </button>
                        </form>
                    </div>
                @else
                    <div
                        class="bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-700 rounded-2xl p-6 mb-6">
                        <p class="text-orange-700 dark:text-orange-300 font-semibold">
                            Incidencia aceptada. Esperando que la sede confirme el envío físico al taller.
                        </p>
                    </div>
                @endif
            @endif

            @if ($incidencia->estado === 'en_transito_taller')
                @role('Administrador|Tecnico')
                    <div
                        class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-2xl p-6 shadow-sm mb-6">
                        <h2 class="text-xl font-bold text-blue-800 dark:text-blue-300 mb-2">Confirmar recepción en el taller
                        </h2>
                        <p class="text-sm text-blue-700 dark:text-blue-400 mb-4">
                            Cuando el equipo llegue físicamente al taller, confirma su recepción. No se usa QR.
                        </p>
                        <form action="{{ route('incidencias.confirmarRecepcionTaller', $incidencia) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                onclick="return confirm('¿Confirmas que has recibido el equipo en el taller?')"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                                Confirmar recepción en taller
                            </button>
                        </form>
                    </div>
                @endrole
            @endif

            @if (in_array($incidencia->estado, ['en_taller', 'en_reparacion']))
                @role('Administrador|Tecnico')
                    <div
                        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm mb-6 space-y-6">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Resolución del taller</h2>

                        <form action="{{ route('incidencias.resolver', $incidencia) }}" method="POST" class="space-y-3">
                            @csrf @method('PATCH')
                            <textarea name="respuesta_tecnico" rows="3" required
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Descripción de la reparación realizada (obligatorio)..."></textarea>
                            <button type="submit"
                                onclick="return confirm('¿Marcar como resuelta? El equipo volverá a su estado de uso.')"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                                <x-heroicon-o-check class="w-4 h-4 inline-block mr-1" /> Marcar como resuelta / reparada
                            </button>
                        </form>

                        <hr class="border-slate-200 dark:border-slate-700">

                        <form action="{{ route('incidencias.darDeBaja', $incidencia) }}" method="POST" class="space-y-3">
                            @csrf @method('PATCH')
                            <textarea name="respuesta_tecnico" rows="3" required
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500"
                                placeholder="Motivo para dar de baja (obligatorio)..."></textarea>
                            <button type="submit"
                                onclick="return confirm('⚠ Esta acción dará de baja el equipo permanentemente. ¿Continuar?')"
                                class="bg-red-700 hover:bg-red-800 text-white px-6 py-3 rounded-xl font-semibold transition">
                                <x-heroicon-o-x-mark class="w-4 h-4 inline-block mr-1" /> Dar de baja el equipo
                            </button>
                        </form>
                    </div>
                @endrole
            @endif

            @if ($incidencia->estado === 'resuelta' && $incidencia->equipo->estado === 'pendiente_envio_sede')
                @role('Administrador|Tecnico')
                    <div
                        class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-2xl p-6 shadow-sm mb-6">
                        <h2 class="text-xl font-bold text-green-800 dark:text-green-300 mb-2">Enviar equipo a la sede</h2>
                        <p class="text-sm text-green-700 dark:text-green-400 mb-4">
                            La incidencia está resuelta. Cuando envíes físicamente el equipo de vuelta a la sede, confírmalo
                            aquí.
                        </p>
                        <form action="{{ route('incidencias.confirmarEnvioSede', $incidencia) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                onclick="return confirm('¿Confirmas que has enviado el equipo de vuelta a la sede?')"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                                Confirmar envío a la sede
                            </button>
                        </form>
                    </div>
                @endrole
            @endif

            @if ($incidencia->estado === 'resuelta' && $incidencia->equipo->estado === 'en_transito_sede')
                @if (auth()->user()->hasRole('Administrador') ||
                        (auth()->user()->hasRole('Sede') && (int) $incidencia->sede_id === (int) auth()->user()->sede_id))
                    <div
                        class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-2xl p-6 shadow-sm mb-6">
                        <h2 class="text-xl font-bold text-green-800 dark:text-green-300 mb-2">Confirmar recepción del
                            equipo</h2>
                        <p class="text-sm text-green-700 dark:text-green-400 mb-4">
                            El equipo está en camino desde el taller. Confírmalo cuando lo hayas recibido físicamente.
                        </p>
                        <form action="{{ route('incidencias.confirmarRecepcionSede', $incidencia) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                onclick="return confirm('¿Confirmas que has recibido el equipo en la sede?')"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                                Confirmar recepción en sede
                            </button>
                        </form>
                    </div>
                @endif
            @endif

        </div>{{-- fin #accion --}}

    </div>

</x-app-layout>
