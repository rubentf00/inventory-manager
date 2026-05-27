<div class="mb-10">
    <span class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
        Empleado
    </span>

    <h1 class="text-4xl font-bold text-slate-900 dark:text-white mt-4">
        Panel de empleado
    </h1>

    <p class="text-slate-600 dark:text-slate-400 mt-2 text-lg">
        Consulta los equipos que tienes asignados actualmente.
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
            Ver únicamente los equipos asignados a tu usuario.
        </p>

        <div class="mt-6 text-sm font-semibold text-emerald-600">
            Consultar →
        </div>
    </a>

</div>