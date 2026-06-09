<div class="mb-10">
    <span class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
        Sede
    </span>

    <h1 class="text-4xl font-bold text-slate-900 dark:text-white mt-4">
        Panel de sede
    </h1>

    <p class="text-slate-600 dark:text-slate-400 mt-2 text-lg">
        Consulta los equipos asignados a tu sede y gestiona los traspasos.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <a href="{{ route('equipos.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-computer-desktop class="w-full h-full text-emerald-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 transition">
            Mis equipos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Ver los equipos asignados a tu sede.
        </p>

        <div class="mt-6 text-sm font-semibold text-emerald-600">
            Consultar →
        </div>

    </a>

    <a href="{{ route('transfers.pendientes') }}"
        class="relative group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        @if ($contadorTraspasos > 0)
            <div
                class="absolute top-4 right-4 inline-flex items-center gap-1.5 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-lg">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                {{ $contadorTraspasos }}
            </div>
        @endif

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-truck class="w-full h-full text-blue-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-blue-600 transition">
            Mis traspasos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Seguimiento de tus solicitudes de traspaso y equipos en tránsito.
        </p>

        <div class="mt-6 text-sm font-semibold text-blue-600">
            Ver →
        </div>

    </a>

    <a href="{{ route('transfers.historial.general') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-arrow-path class="w-full h-full text-purple-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-purple-600 transition">
            Historial de traspasos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Consulta el historial de traspasos relacionados con tu sede.
        </p>

        <div class="mt-6 text-sm font-semibold text-purple-600">
            Ver historial →
        </div>

    </a>

    <a href="{{ route('incidencias.index') }}"
        class="relative group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        @if ($contadorIncidencias > 0)
            <div
                class="absolute top-4 right-4 inline-flex items-center gap-1.5 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-lg">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                {{ $contadorIncidencias }}
            </div>
        @endif

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-exclamation-triangle class="w-full h-full text-red-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-red-600 transition">
            Mis incidencias
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Reporta fallos técnicos y consulta el estado de tus incidencias.
        </p>

        <div class="mt-6 text-sm font-semibold text-red-600">
            Ver incidencias →
        </div>
    </a>

    <a href="{{ route('incidencias.historial') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-arrow-path class="w-full h-full text-yellow-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-yellow-600 transition">
            Historial de incidencias
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Consulta el historial de incidencias relacionadas con tu sede.
        </p>

        <div class="mt-6 text-sm font-semibold text-yellow-600">
            Ver historial →
        </div>

    </a>

</div>
