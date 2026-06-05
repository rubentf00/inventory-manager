<div class="mb-10">
    <span class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold">
        Administrador
    </span>

    <h1 class="text-4xl font-bold text-slate-900 dark:text-white mt-4">
        Panel de administración
    </h1>

    <p class="text-slate-600 dark:text-slate-400 mt-2 text-lg">
        Gestión completa del sistema de inventariado.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <a href="{{ route('equipos.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5 text-indigo-600">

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

    <a href="{{ route('usuarios.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5 text-green-600">

            <x-heroicon-o-users class="w-full h-full text-green-600" />

        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-green-600 transition">
            Usuarios
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Gestionar usuarios, roles y permisos del sistema.
        </p>

        <div class="mt-6 text-sm font-semibold text-green-600">
            Entrar →
        </div>
    </a>

    <a href="{{ route('categorias.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5 text-orange-500">

            <x-heroicon-o-tag class="w-full h-full text-orange-500" />

        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-orange-500 transition">
            Categorías
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Administrar categorías y clasificación de equipos.
        </p>

        <div class="mt-6 text-sm font-semibold text-orange-500">
            Entrar →
        </div>
    </a>


    <a href="{{ route('sedes.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5 text-purple-600">


            <x-heroicon-o-map-pin class="w-full h-full text-purple-600" />


        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-purple-600 transition">
            Ubicaciones
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Gestionar sedes y ubicaciones físicas.
        </p>

        <div class="mt-6 text-sm font-semibold text-purple-600">
            Entrar →
        </div>
    </a>

    <a href="{{ route('departamentos.index') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5 text-cyan-600">

            <x-heroicon-o-building-office-2 class="w-full h-full text-cyan-600" />

        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-cyan-600 transition">
            Departamentos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Crear, editar y organizar departamentos internos.
        </p>

        <div class="mt-6 text-sm font-semibold text-cyan-600">
            Entrar →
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
            <x-heroicon-o-arrows-right-left class="w-full h-full text-red-500" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-red-500 transition">
            Traspasos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Aprobar solicitudes de las sedes y gestionar equipos en tránsito.
        </p>

        <div class="mt-6 text-sm font-semibold text-red-500">
            Revisar →
        </div>

    </a>

    <a href="{{ route('transfers.historial.general') }}"
        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-lg hover:-translate-y-1 hover:shadow-2xl dark:hover:bg-slate-700/60 transition-all duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-arrow-path class="w-full h-full text-amber-500" />
        </div>

        <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-amber-500 transition">
            Historial de traspasos
        </h2>

        <p class="text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            Consulta todos los traspasos registrados en el sistema.
        </p>

        <div class="mt-6 text-sm font-semibold text-amber-500">
            Ver historial →
        </div>

    </a>

    <a href="{{ route('incidencias.index') }}"
        class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 hover:shadow-xl hover:-translate-y-1 transition group">

        <div class="mb-6">
            <x-heroicon-o-exclamation-triangle class="w-10 h-10 text-red-600 dark:text-red-400" />
        </div>

        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
            Mis incidencias
        </h3>

        <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
            Reporta fallos técnicos y consulta el estado de tus incidencias.
        </p>

        <span class="text-red-600 dark:text-red-400 font-semibold">
            Ver incidencias →
        </span>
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
