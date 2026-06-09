<div class="mb-10">
    <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
        Técnico
    </span>

    <h1 class="text-4xl font-bold text-slate-900 dark:text-white mt-4">
        Panel técnico
    </h1>

    <p class="text-slate-600 dark:text-slate-400 mt-2 text-lg">
        Gestiona equipos, realiza traspasos y consulta informes del inventario.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <a href="{{ route('equipos.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-computer-desktop class="w-full h-full text-indigo-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 transition">
            Equipos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Crear, editar y borrar equipos del inventario.
        </p>

        <div class="mt-6 text-sm font-semibold text-indigo-600">
            Entrar →
        </div>
    </a>


    <a href="{{ route('equipos.create') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-plus-circle class="w-full h-full text-green-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-green-600 transition">
            Nuevo equipo
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Registrar un nuevo equipo en el sistema.
        </p>

        <div class="mt-6 text-sm font-semibold text-green-600">
            Crear →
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
            Incidencias
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Revisa y gestiona las incidencias técnicas de los equipos.
        </p>

        <div class="mt-6 text-sm font-semibold text-red-600">
            Ver incidencias →
        </div>
    </a>

    <a href="{{ route('incidencias.historial') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-arrow-path class="w-full h-full text-purple-600" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-purple-600 transition">
            Historial de incidencias
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Consulta el historial de incidencias.
        </p>

        <div class="mt-6 text-sm font-semibold text-purple-600">
            Ver historial →
        </div>

    </a>

</div>
