@php
    $borders = [
        'red' => 'border-red-200 dark:border-red-700/40',
        'orange' => 'border-orange-200 dark:border-orange-700/40',
        'blue' => 'border-blue-200 dark:border-blue-700/40',
        'purple' => 'border-purple-200 dark:border-purple-700/40',
        'green' => 'border-green-200 dark:border-green-700/40',
    ];
    $border = $borders[$color] ?? 'border-slate-200 dark:border-slate-700';
@endphp

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow border {{ $border }} p-6">

    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">

        <div class="flex-1">
            <p class="text-lg font-bold text-slate-900 dark:text-white">
                <a href="{{ route('equipos.show', $inc->equipo) }}"
                    class="hover:underline text-blue-600 dark:text-blue-400">
                    {{ $inc->equipo->etiqueta ?? 'Equipo eliminado' }}
                </a>
                <span class="text-sm font-normal text-slate-500 dark:text-slate-400 ml-2">
                    {{ $inc->equipo->marca ?? '' }} {{ $inc->equipo->modelo ?? '' }}
                </span>
            </p>

            <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-3 text-sm text-slate-700 dark:text-slate-300">
                <div>
                    <span class="font-semibold">Sede:</span>
                    {{ $inc->sede->nombre ?? '—' }}
                </div>
                <div>
                    <span class="font-semibold">Tipo:</span>
                    {{ $inc->etiquetaTipo() }}
                </div>
                <div>
                    <span class="font-semibold">Reportado por:</span>
                    {{ $inc->usuario->name ?? '—' }}
                </div>
                <div>
                    <span class="font-semibold">Fecha:</span>
                    {{ $inc->created_at->format('d/m/Y H:i') }}
                </div>
            </div>

            @if ($inc->descripcion)
                <div x-data="{ expanded: false }">
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 italic"
                        x-bind:class="expanded ? '' : 'line-clamp-1'">
                        "{{ $inc->descripcion }}"
                    </p>
                    @if (strlen($inc->descripcion) > 80)
                        <button @click="expanded = !expanded" class="text-xs text-blue-500 hover:underline mt-1"
                            x-text="expanded ? 'Leer menos' : 'Leer más'">
                        </button>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap gap-2 items-center shrink-0">

            <a href="{{ route('incidencias.show', $inc) }}"
                class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-xl text-sm transition">
                Ver ficha
            </a>

            @if ($inc->estado === 'pendiente_revision')
                @role('Administrador|Tecnico')
                    <a href="{{ route('incidencias.show', $inc) }}#accion"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm transition">
                        Aceptar / Rechazar
                    </a>
                @endrole

                @role('Sede')
                    <span class="bg-red-100 text-red-700 text-sm font-semibold px-4 py-2 rounded-xl">
                        Esperando revisión del técnico
                    </span>
                @endrole
            @endif

            @if ($inc->estado === 'aceptada')
                @if (auth()->user()->hasRole('Administrador') ||
                        (auth()->user()->hasRole('Sede') && (int) $inc->sede_id === (int) auth()->user()->sede_id))
                    <form action="{{ route('incidencias.confirmarEnvioTaller', $inc) }}" method="POST"
                        onsubmit="return confirm('¿Confirmas que el equipo ha sido enviado físicamente al taller?')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm transition font-semibold">
                            Confirmar envío al taller
                        </button>
                    </form>
                @else
                    <span class="bg-orange-100 text-orange-700 text-sm font-semibold px-4 py-2 rounded-xl">
                        Esperando envío de la sede
                    </span>
                @endif
            @endif

            @if ($inc->estado === 'en_transito_taller')
                @role('Administrador|Tecnico')
                    <form action="{{ route('incidencias.confirmarRecepcionTaller', $inc) }}" method="POST"
                        onsubmit="return confirm('¿Confirmas que has recibido el equipo en el taller?')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm transition font-semibold">
                            Confirmar recepción
                        </button>
                    </form>
                @endrole
            @endif

            @if (in_array($inc->estado, ['en_taller', 'en_reparacion']))
                @role('Administrador|Tecnico')
                    <a href="{{ route('incidencias.show', $inc) }}#accion"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm transition">
                        Resolver / Dar de baja
                    </a>
                @endrole
            @endif

            @if ($inc->estado === 'resuelta' && $inc->equipo->estado === 'pendiente_envio_sede')
                @role('Administrador|Tecnico')
                    <form action="{{ route('incidencias.confirmarEnvioSede', $inc) }}" method="POST"
                        onsubmit="return confirm('¿Confirmas que has enviado el equipo de vuelta a la sede?')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm transition font-semibold">
                            Enviar a sede
                        </button>
                    </form>
                @endrole
            @endif

            @if ($inc->estado === 'resuelta' && $inc->equipo->estado === 'en_transito_sede')
                @if (auth()->user()->hasRole('Administrador') ||
                        (auth()->user()->hasRole('Sede') && (int) $inc->sede_id === (int) auth()->user()->sede_id))
                    <form action="{{ route('incidencias.confirmarRecepcionSede', $inc) }}" method="POST"
                        onsubmit="return confirm('¿Confirmas que has recibido el equipo?')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm transition font-semibold">
                            Confirmar recepción
                        </button>
                    </form>
                @endif
            @endif

        </div>
    </div>

</div>
