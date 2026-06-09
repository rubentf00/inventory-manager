<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Gestión de incidencias</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Equipos con averías o fallos técnicos pendientes de gestión.
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('incidencias.historial') }}"
                    class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition text-sm">
                    Ver historial
                </a>
                <a href="{{ route('dashboard') }}"
                    class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition text-sm">
                    Volver al panel
                </a>
            </div>
        </div>

        @foreach (['success', 'error', 'info'] as $msg)
            @if (session($msg))
                @php
                    $colors = ['success' => 'green', 'error' => 'red', 'info' => 'blue'];
                    $c = $colors[$msg];
                @endphp
                <div
                    class="bg-{{ $c }}-100 dark:bg-{{ $c }}-900/40 border border-{{ $c }}-300 dark:border-{{ $c }}-700 text-{{ $c }}-700 dark:text-{{ $c }}-300 px-5 py-4 rounded-xl mb-6">
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

        <div class="flex gap-6 items-start">

            @role('Administrador')
                <aside
                    class="w-52 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-lg p-6 pt-8 h-fit sticky top-24">
                    <h2 class="text-xl font-bold text-center mb-6 text-slate-900 dark:text-white">Filtros</h2>

                    <form method="GET" action="{{ route('incidencias.index') }}" class="space-y-5">
                        <div>
                            <label
                                class="block font-semibold text-center mb-2 text-slate-700 dark:text-slate-300 text-sm">Sede</label>
                            <select name="sede_id"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" @selected($sedeId == $sede->id)>{{ $sede->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label
                                class="block font-semibold text-center mb-2 text-slate-700 dark:text-slate-300 text-sm">Tipo</label>
                            <select name="tipo"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todos</option>
                                @foreach (\App\Models\Incidencia::$tipos as $val => $label)
                                    <option value="{{ $val }}" @selected($tipo == $val)>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-semibold transition text-sm">
                            Aplicar
                        </button>
                        <a href="{{ route('incidencias.index') }}"
                            class="block w-full bg-slate-900 text-white px-4 py-2 rounded-xl hover:bg-slate-800 transition text-center text-sm">
                            Limpiar
                        </a>
                    </form>
                </aside>
            @endrole

            <section class="flex-1 min-w-0 space-y-12">

                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        Pendientes de revisión
                        <span class="bg-red-100 text-red-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $pendientesRevision->count() }}
                        </span>
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        Incidencias recién reportadas por las sedes. El técnico debe aceptarlas o rechazarlas.
                    </p>

                    @if ($pendientesRevision->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay incidencias pendientes de revisión.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($pendientesRevision as $inc)
                                @include('incidencias._card', ['inc' => $inc, 'color' => 'red'])
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        Aceptadas — pendientes de envío al taller
                        <span class="bg-orange-100 text-orange-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $aceptadas->count() }}
                        </span>
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        Incidencias aceptadas. La sede debe confirmar que ha enviado el equipo al taller.
                    </p>

                    @if ($aceptadas->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay equipos pendientes de envío al taller.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($aceptadas as $inc)
                                @include('incidencias._card', ['inc' => $inc, 'color' => 'orange'])
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        En tránsito al taller
                        <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $enTransito->count() }}
                        </span>
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        La sede ha confirmado el envío. El técnico debe confirmar la recepción.
                    </p>

                    @if ($enTransito->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay equipos en tránsito al taller.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($enTransito as $inc)
                                @include('incidencias._card', ['inc' => $inc, 'color' => 'blue'])
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        En taller / En reparación
                        <span class="bg-purple-100 text-purple-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $enTaller->count() }}
                        </span>
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        Equipos recibidos en el taller. El técnico puede resolver o dar de baja.
                    </p>

                    @if ($enTaller->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay equipos en el taller actualmente.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($enTaller as $inc)
                                @include('incidencias._card', ['inc' => $inc, 'color' => 'purple'])
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        Resueltas — pendientes de retorno
                        <span class="bg-green-100 text-green-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $enRetorno->count() }}
                        </span>
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        Incidencias resueltas. El taller debe enviar el equipo y la sede confirmar la recepción.
                    </p>

                    @if ($enRetorno->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay equipos pendientes de retorno.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($enRetorno as $inc)
                                @include('incidencias._card', ['inc' => $inc, 'color' => 'green'])
                            @endforeach
                        </div>
                    @endif
                </div>

            </section>
        </div>
    </div>

</x-app-layout>
