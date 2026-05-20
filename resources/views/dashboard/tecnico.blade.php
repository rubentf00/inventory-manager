<div class="mb-10">
    <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
        Técnico
    </span>

    <h1 class="text-4xl font-bold text-gray-900 mt-4">
        Panel técnico
    </h1>

    <p class="text-gray-500 mt-2 text-lg">
        Gestiona equipos, realiza traspasos y consulta informes del inventario.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <a href="{{ route('equipos.index') }}"
       class="group bg-white rounded-3xl shadow-sm border border-gray-100 p-7 hover:shadow-xl hover:-translate-y-1 transition duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-computer-desktop class="w-full h-full text-indigo-600" />
        </div>

        <h2 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
            Equipos
        </h2>

        <p class="text-gray-500 mt-2 leading-relaxed">
            Crear, editar y borrar equipos del inventario.
        </p>

        <div class="mt-6 text-sm font-semibold text-indigo-600">
            Entrar →
        </div>
    </a>


    <a href="{{ route('equipos.create') }}"
       class="group bg-white rounded-3xl shadow-sm border border-gray-100 p-7 hover:shadow-xl hover:-translate-y-1 transition duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-plus-circle class="w-full h-full text-green-600" />
        </div>

        <h2 class="text-xl font-bold text-gray-900 group-hover:text-green-600 transition">
            Nuevo equipo
        </h2>

        <p class="text-gray-500 mt-2 leading-relaxed">
            Registrar un nuevo equipo en el sistema.
        </p>

        <div class="mt-6 text-sm font-semibold text-green-600">
            Crear →
        </div>
    </a>


    <a href="{{ route('informes.equipos.pdf') }}"
       class="group bg-white rounded-3xl shadow-sm border border-gray-100 p-7 hover:shadow-xl hover:-translate-y-1 transition duration-300">

        <div class="w-14 h-14 mb-5">
            <x-heroicon-o-document-text class="w-full h-full text-rose-500" />
        </div>

        <h2 class="text-xl font-bold text-gray-900 group-hover:text-rose-500 transition">
            Informes
        </h2>

        <p class="text-gray-500 mt-2 leading-relaxed">
            Consultar y exportar informes del inventario.
        </p>

        <div class="mt-6 text-sm font-semibold text-rose-500">
            Ver informes →
        </div>
    </a>

</div>