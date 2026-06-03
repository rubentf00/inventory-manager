<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Gestión de traspasos</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Solicitudes pendientes de aprobar y equipos en tránsito.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                Volver al panel
            </a>

        </div>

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

        <div class="flex gap-6 items-start">

            @role('Administrador')
                <aside
                    class="w-52 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-lg p-6 pt-8 h-fit sticky top-24 transition-colors">

                    <h2 class="text-2xl font-bold text-center mb-8 text-slate-900 dark:text-white">
                        Filtros
                    </h2>

                    <form method="GET" action="{{ route('transfers.pendientes') }}" class="space-y-6">

                        <div>
                            <label class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">
                                Sede origen
                            </label>

                            <select name="from_sede_id"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas las sedes</option>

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
                                <option value="">Todas las sedes</option>

                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" @selected($toSedeId == $sede->id)>
                                        {{ $sede->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-semibold transition shadow-md">
                            Aplicar filtros
                        </button>

                        <a href="{{ route('transfers.pendientes') }}"
                            class="block w-full bg-slate-900 text-white px-6 py-3 rounded-xl hover:bg-slate-800 transition text-center">
                            Limpiar filtros
                        </a>

                    </form>
                </aside>
            @endrole

            <section class="flex-1 min-w-0">

                <div class="mb-12">

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        Solicitudes pendientes de aprobación
                        <span class="bg-yellow-100 text-yellow-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $pendientes->count() }}
                        </span>
                    </h2>

                    @if ($pendientes->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay solicitudes pendientes.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($pendientes as $transfer)
                                <div
                                    class="bg-white dark:bg-slate-800 rounded-2xl shadow border border-yellow-200 dark:border-yellow-700/40 p-6">

                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                                        <div>
                                            <p class="text-lg font-bold text-slate-900 dark:text-white">
                                                <a href="{{ route('equipos.show', $transfer->equipo) }}"
                                                    class="hover:underline text-blue-600 dark:text-blue-400">
                                                    {{ $transfer->equipo->etiqueta ?? 'Equipo eliminado' }}
                                                </a>
                                            </p>

                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                                Solicitado el
                                                {{ \Carbon\Carbon::parse($transfer->created_at)->format('d/m/Y H:i') }}
                                            </p>
                                        </div>

                                        @if (!$esSede)
                                            <div class="flex gap-3">
                                                <form action="{{ route('transfers.aprobar', $transfer) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl transition">
                                                        Aprobar
                                                    </button>
                                                </form>

                                                <form action="{{ route('transfers.rechazar', $transfer) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Seguro que quieres rechazar esta solicitud? Esta acción no se puede deshacer.');">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-xl transition">
                                                        Rechazar
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span
                                                class="bg-yellow-100 text-yellow-700 text-sm font-semibold px-4 py-2 rounded-xl">
                                                Pendiente de aprobación del técnico
                                            </span>
                                        @endif

                                    </div>

                                    <div
                                        class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-slate-700 dark:text-slate-300">
                                        <div>
                                            <span class="font-semibold">Desde:</span>
                                            {{ $transfer->fromSede->nombre ?? 'Sin sede' }}
                                        </div>

                                        <div>
                                            <span class="font-semibold">Hacia:</span>
                                            {{ $transfer->toSede->nombre ?? 'Sin sede' }}
                                        </div>

                                        <div>
                                            <span class="font-semibold">Motivo:</span>
                                            {{ $transfer->motivo }}
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>

                <div class="mb-12">

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        Pendientes de envío
                        <span class="bg-orange-100 text-orange-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $pendientesEnvio->count() }}
                        </span>
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                        Traspasos aprobados que la sede origen todavía no ha enviado físicamente.
                    </p>

                    @if ($pendientesEnvio->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay equipos pendientes de envío.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($pendientesEnvio as $transfer)
                                <div
                                    class="bg-white dark:bg-slate-800 rounded-2xl shadow border border-orange-200 dark:border-orange-700/40 p-6">

                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                                        <div>
                                            <p class="text-lg font-bold text-slate-900 dark:text-white">
                                                <a href="{{ route('equipos.show', $transfer->equipo) }}"
                                                    class="hover:underline text-blue-600 dark:text-blue-400">
                                                    {{ $transfer->equipo->etiqueta ?? 'Equipo eliminado' }}
                                                </a>
                                            </p>

                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                                Aprobado el
                                                {{ \Carbon\Carbon::parse($transfer->updated_at)->format('d/m/Y H:i') }}
                                            </p>
                                        </div>

                                        @if (auth()->user()->hasRole('Administrador') ||
                                                (auth()->user()->hasRole('Sede') && $transfer->from_sede_id == auth()->user()->sede_id) ||
                                                (auth()->user()->hasRole('Tecnico') && $transfer->from_sede_id == config('inventario.sede_tecnica_id')))
                                            <form action="{{ route('transfers.confirmarEnvio', $transfer) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Confirmas que el equipo ha sido enviado físicamente?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-xl transition font-semibold">
                                                    Confirmar envío
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300 text-sm font-semibold px-4 py-2 rounded-xl">
                                                Esperando envío de la sede origen
                                            </span>
                                        @endif

                                    </div>

                                    <div
                                        class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-slate-700 dark:text-slate-300">
                                        <div>
                                            <span class="font-semibold">Desde:</span>
                                            {{ $transfer->fromSede->nombre ?? 'Sin sede' }}
                                        </div>

                                        <div>
                                            <span class="font-semibold">Hacia:</span>
                                            {{ $transfer->toSede->nombre ?? 'Sin sede' }}
                                        </div>

                                        <div>
                                            <span class="font-semibold">Motivo:</span>
                                            {{ $transfer->motivo }}
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>

                <div class="mb-12">

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-3">
                        Equipos en tránsito
                        <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $enTransito->count() }}
                        </span>
                    </h2>

                    @if ($enTransito->isEmpty())
                        <div
                            class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                            No hay equipos en tránsito actualmente.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($enTransito as $transfer)
                                <div
                                    class="bg-white dark:bg-slate-800 rounded-2xl shadow border border-blue-200 dark:border-blue-700/40 p-6">

                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                                        <div>
                                            <p class="text-lg font-bold text-slate-900 dark:text-white">
                                                <a href="{{ route('equipos.show', $transfer->equipo) }}"
                                                    class="hover:underline text-blue-600 dark:text-blue-400">
                                                    {{ $transfer->equipo->etiqueta ?? 'Equipo eliminado' }}
                                                </a>
                                            </p>

                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                                <span class="font-semibold text-slate-700 dark:text-slate-200">
                                                    {{ $transfer->fromSede->nombre ?? 'Sin sede' }}
                                                </span>
                                                →
                                                <span class="font-semibold text-slate-700 dark:text-slate-200">
                                                    {{ $transfer->toSede->nombre ?? 'Sin sede' }}
                                                </span>
                                            </p>
                                        </div>

                                        <span
                                            class="inline-flex items-center gap-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 px-4 py-2 rounded-xl text-sm font-semibold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path
                                                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                            </svg>
                                            En tránsito
                                        </span>

                                    </div>

                                    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">

                                        <div
                                            class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-700 dark:text-slate-300">
                                            <div>
                                                <span class="font-semibold">Motivo:</span>
                                                {{ $transfer->motivo }}
                                            </div>

                                            <div>
                                                <span class="font-semibold">Enviado el:</span>
                                                {{ \Carbon\Carbon::parse($transfer->updated_at)->format('d/m/Y H:i') }}
                                            </div>
                                        </div>

                                        @if (auth()->user()->hasRole('Administrador') ||
                                                (auth()->user()->hasRole('Sede') && $transfer->to_sede_id == auth()->user()->sede_id) ||
                                                ($transfer->to_sede_id == config('inventario.sede_tecnica_id') && auth()->user()->hasRole('Tecnico')))
                                            <form action="{{ route('equipos.confirmarLlegada', $transfer->equipo) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Confirmas que el equipo ha llegado a tu sede?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl transition font-semibold">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-4 w-4 inline-block mr-1" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    Confirmar llegada
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm font-semibold px-4 py-2 rounded-xl">
                                                En camino a destino
                                            </span>
                                        @endif

                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>

            </section>

        </div>

    </div>

</x-app-layout>
