<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">
                    Historial de traspasos
                </h1>

                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Consulta los traspasos registrados en el sistema.
                </p>
            </div>

            <a href="{{ route('transfers.pendientes') }}"
                class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                Volver a traspasos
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
                class="w-52 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-lg p-6 pt-8 h-fit sticky top-24 transition-colors">

                <h2 class="text-2xl font-bold text-center mb-8 text-slate-900 dark:text-white">
                    Filtros
                </h2>

                <form method="GET" action="{{ route('transfers.historial.general') }}" class="space-y-6">

                    @role('Administrador')
                        <div>
                            <label class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">
                                Sede origen
                            </label>

                            <select name="from_sede_id"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas</option>

                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" @selected($fromSedeId == $sede->id)>
                                        {{ $sede->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">
                                Sede destino
                            </label>

                            <select name="to_sede_id"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas</option>

                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" @selected($toSedeId == $sede->id)>
                                        {{ $sede->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endrole

                    <div>
                        <label class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">
                            Estado
                        </label>

                        <select name="estado"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">Todos</option>
                            <option value="pendiente" @selected($estado == 'pendiente')>Pendiente</option>
                            <option value="aprobado" @selected($estado == 'aprobado')>Aprobado</option>
                            <option value="rechazado" @selected($estado == 'rechazado')>Rechazado</option>
                            <option value="completado" @selected($estado == 'completado')>Completado</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-semibold transition shadow-md">
                        Aplicar filtros
                    </button>

                    <a href="{{ route('transfers.historial.general') }}"
                        class="block w-full bg-slate-900 text-white px-6 py-3 rounded-xl hover:bg-slate-800 transition text-center">
                        Limpiar filtros
                    </a>

                </form>

            </aside>

            <section class="flex-1 min-w-0">

                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg overflow-x-auto border border-slate-200 dark:border-slate-700 transition-colors">

                    <table class="w-full text-sm">

                        <thead class="bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white">
                            <tr>
                                <th class="px-3 py-3 text-left">Equipo</th>
                                <th class="px-3 py-3 text-left">Desde</th>
                                <th class="px-3 py-3 text-left">Hacia</th>
                                <th class="px-3 py-3 text-left">Motivo</th>
                                <th class="px-3 py-3 text-left">Estado</th>
                                <th class="px-3 py-3 text-left">Fecha</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($transfers as $transfer)
                                <tr
                                    class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition">

                                    <td class="px-3 py-3 font-semibold text-slate-900 dark:text-white">
                                        @if ($transfer->equipo)
                                            <a href="{{ route('equipos.show', $transfer->equipo) }}"
                                                class="text-blue-600 dark:text-blue-400 hover:underline">
                                                {{ $transfer->equipo->etiqueta }}
                                            </a>
                                        @else
                                            Equipo eliminado
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300">  {{-- desde --}}
                                        {{ $transfer->fromSede->nombre ?? 'Sin sede' }}
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300">  {{-- hacia --}}
                                        {{ $transfer->toSede->nombre ?? 'Sin sede' }}
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300 max-w-[160px] truncate" title="{{ $transfer->motivo }}">
                                        {{ $transfer->motivo ?? 'Sin motivo' }}
                                    </td>

                                    <td class="px-3 py-3">
                                        @if ($transfer->estado == 'pendiente')
                                            <span
                                                class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                Pendiente
                                            </span>
                                        @elseif ($transfer->estado == 'aprobado')
                                            <span
                                                class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                Aprobado
                                            </span>
                                        @elseif ($transfer->estado == 'rechazado')
                                            <span
                                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                Rechazado
                                            </span>
                                        @elseif ($transfer->estado == 'completado')
                                            <span
                                                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                Completado
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300 whitespace-nowrap">  {{-- fecha --}}
                                        {{ \Carbon\Carbon::parse($transfer->created_at)->format('d/m/Y H:i') }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-500 dark:text-slate-400">
                                        No hay traspasos registrados.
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
