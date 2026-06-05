<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Historial de incidencias</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Registro completo de todas las incidencias del sistema.
                </p>
            </div>
            <a href="{{ route('incidencias.index') }}"
                class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">
                Volver a incidencias
            </a>
        </div>

        @if (session('success'))
            <div
                class="bg-green-100 dark:bg-green-900/40 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-300 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex gap-6 items-start">

            <aside
                class="w-52 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-lg p-6 pt-8 h-fit sticky top-24">
                <h2 class="text-xl font-bold text-center mb-6 text-slate-900 dark:text-white">Filtros</h2>

                <form method="GET" action="{{ route('incidencias.historial') }}" class="space-y-5">

                    @role('Administrador')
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
                    @endrole

                    <div>
                        <label
                            class="block font-semibold text-center mb-2 text-slate-700 dark:text-slate-300 text-sm">Estado</label>
                        <select name="estado"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">Todos</option>
                            @foreach (\App\Models\Incidencia::$etiquetasEstado as $val => $label)
                                <option value="{{ $val }}" @selected($estado == $val)>{{ $label }}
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
                        Aplicar filtros
                    </button>

                    <a href="{{ route('incidencias.historial') }}"
                        class="block w-full bg-slate-900 text-white px-4 py-2 rounded-xl hover:bg-slate-800 transition text-center text-sm">
                        Limpiar filtros
                    </a>
                </form>
            </aside>

            <section class="flex-1 min-w-0">
                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg overflow-x-auto border border-slate-200 dark:border-slate-700">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white">
                            <tr>
                                <th class="px-3 py-3 text-left">Equipo</th>
                                <th class="px-3 py-3 text-left">Sede</th>
                                <th class="px-3 py-3 text-left">Tipo</th>
                                <th class="px-3 py-3 text-left">Estado</th>
                                <th class="px-3 py-3 text-left">Reportado por</th>
                                <th class="px-3 py-3 text-left">Técnico</th>
                                <th class="px-3 py-3 text-left">Respuesta</th>
                                <th class="px-3 py-3 text-left">Fecha</th>
                                <th class="px-3 py-3 text-left">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($incidencias as $inc)
                                <tr
                                    class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition">

                                    <td class="px-3 py-3 font-semibold text-slate-900 dark:text-white">
                                        @if ($inc->equipo)
                                            <a href="{{ route('equipos.show', $inc->equipo) }}"
                                                class="text-blue-600 dark:text-blue-400 hover:underline">
                                                {{ $inc->equipo->etiqueta }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">Eliminado</span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300">
                                        {{ $inc->sede->nombre ?? '—' }}
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300">
                                        {{ $inc->etiquetaTipo() }}
                                    </td>

                                    <td class="px-3 py-3">
                                        @php
                                            $badges = [
                                                'pendiente_revision' => 'bg-red-100 text-red-700',
                                                'aceptada' => 'bg-orange-100 text-orange-700',
                                                'rechazada' => 'bg-slate-200 text-slate-600',
                                                'en_transito_taller' => 'bg-blue-100 text-blue-700',
                                                'en_taller' => 'bg-purple-100 text-purple-700',
                                                'en_reparacion' => 'bg-purple-100 text-purple-700',
                                                'resuelta' => 'bg-green-100 text-green-700',
                                                'baja' => 'bg-slate-300 text-slate-700',
                                            ];
                                            $badge = $badges[$inc->estado] ?? 'bg-slate-100 text-slate-500';
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                            {{ $inc->etiquetaEstado() }}
                                        </span>
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300">
                                        {{ $inc->usuario->name ?? '—' }}
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300">
                                        {{ $inc->tecnico->name ?? '—' }}
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300 max-w-[180px] truncate"
                                        title="{{ $inc->respuesta_tecnico }}">
                                        {{ $inc->respuesta_tecnico ? Str::limit($inc->respuesta_tecnico, 40) : '—' }}
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                        {{ $inc->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-3 py-3">
                                        <a href="{{ route('incidencias.show', $inc) }}"
                                            class="bg-slate-700 hover:bg-slate-600 text-white px-3 py-1 rounded-lg text-xs transition">
                                            Ver
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="p-8 text-center text-slate-500 dark:text-slate-400">
                                        No hay incidencias registradas con esos filtros.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>

</x-app-layout>
