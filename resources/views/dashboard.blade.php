<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">

            <h2 class="font-semibold text-2xl text-gray-800 dark:text-white leading-tight whitespace-nowrap">
                Bienvenido
            </h2>

            @role('Administrador')
                <form method="GET" action="{{ route('dashboard') }}" class="flex-1 max-w-md md:max-w-2xl">
                    <div class="flex gap-3">
                        <input type="text" name="buscar" value="{{ $buscar }}"
                            placeholder="Buscar equipos, usuarios, categorías, ubicaciones..."
                            class="w-full bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder:text-slate-400 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                        <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold transition">
                            Buscar
                        </button>
                    </div>
                </form>
            @endrole

        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if ($buscar)

                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 mb-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <h2 class="text-3xl font-bold mb-2 text-slate-900 dark:text-white">Resultados de búsqueda
                            </h2>
                            <p class="text-slate-600 dark:text-slate-400">Resultados para: <span
                                    class="font-semibold">{{ $buscar }}</span></p>
                        </div>

                        <a href="{{ route('dashboard') }}"
                            class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition font-semibold text-center">Volver
                            al panel principal</a>

                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    @foreach ($equipos as $equipo)
                        <a href="{{ route('equipos.index', ['buscar' => $equipo->etiqueta, 'destacado' => $equipo->id]) }}"
                            class="group block bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-xl hover:-translate-y-1 hover:border-orange-300 dark:hover:bg-slate-700/60 transition">
                            <span
                                class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-semibold">Equipo</span>
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mt-4 group-hover:text-orange-600 transition">
                                {{ $equipo->etiqueta }}
                            </h3>
                            <p class="text-slate-600 dark:text-slate-400 mt-2">{{ $equipo->marca }} -
                                {{ $equipo->modelo }}</p>
                        </a>
                    @endforeach

                    @role('Administrador')
                        @foreach ($usuarios as $usuario)
                            <a href="{{ route('usuarios.index', ['buscar' => $usuario->name, 'destacado' => $usuario->id]) }}"
                                class="group block bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-xl hover:-translate-y-1 hover:border-green-300 dark:hover:bg-slate-700/60 transition">
                                <span
                                    class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">Usuario</span>
                                <h3
                                    class="text-xl font-bold text-slate-900 dark:text-white mt-4 group-hover:text-green-600 transition">
                                    {{ $usuario->name }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 mt-2">{{ $usuario->email }}</p>
                            </a>
                        @endforeach

                        @foreach ($categorias as $categoria)
                            <a href="{{ route('categorias.index', ['buscar' => $categoria->nombre, 'destacado' => $categoria->id]) }}"
                                class="group block bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-xl hover:-translate-y-1 hover:border-orange-300 dark:hover:bg-slate-700/60 transition">
                                <span
                                    class="text-xs bg-orange-100 text-orange-700 px-3 py-1 rounded-full font-semibold">Categoría</span>
                                <h3
                                    class="text-xl font-bold text-slate-900 dark:text-white mt-4 group-hover:text-orange-600 transition">
                                    {{ $categoria->nombre }}
                                </h3>
                                <p class="text-slate-600 dark:text-slate-400 mt-2">
                                    {{ $categoria->observaciones ?? 'Sin observaciones' }}</p>
                            </a>
                        @endforeach

                        @foreach ($sedes as $sede)
                            <a href="{{ route('sedes.index', ['buscar' => $sede->nombre, 'destacado' => $sede->id]) }}"
                                class="group block bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-xl hover:-translate-y-1 hover:border-purple-300 dark:hover:bg-slate-700/60 transition">
                                <span
                                    class="text-xs bg-purple-100 text-purple-700 px-3 py-1 rounded-full font-semibold">Ubicación</span>
                                <h3
                                    class="text-xl font-bold text-slate-900 dark:text-white mt-4 group-hover:text-purple-600 transition">
                                    {{ $sede->nombre }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 mt-2">
                                    {{ $sede->direccion ?? 'Sin dirección' }}</p>
                            </a>
                        @endforeach

                        @foreach ($departamentos as $departamento)
                            <a href="{{ route('departamentos.index', ['buscar' => $departamento->nombre, 'destacado' => $departamento->id]) }}"
                                class="group block bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-xl hover:-translate-y-1 hover:border-cyan-300 dark:hover:bg-slate-700/60 transition">
                                <span
                                    class="text-xs bg-cyan-100 text-cyan-700 px-3 py-1 rounded-full font-semibold">Departamento</span>
                                <h3
                                    class="text-xl font-bold text-slate-900 dark:text-white mt-4 group-hover:text-cyan-600 transition">
                                    {{ $departamento->nombre }}
                                </h3>
                                <p class="text-slate-600 dark:text-slate-400 mt-2">
                                    {{ $departamento->observaciones ?? 'Sin observaciones' }}</p>
                            </a>
                        @endforeach
                    @endrole

                </div>

                @if (
                    $equipos->isEmpty() &&
                        $usuarios->isEmpty() &&
                        $categorias->isEmpty() &&
                        $sedes->isEmpty() &&
                        $departamentos->isEmpty())
                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-10 text-center">
                        <h3 class="text-2xl font-bold mb-2 text-slate-900 dark:text-white">No se encontraron resultados
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400">Prueba con otro término de búsqueda.</p>
                    </div>
                @endif
            @else
                @role('Administrador')
                    @include('dashboard.admin')
                @endrole

                @role('Tecnico')
                    @include('dashboard.tecnico')
                @endrole

                @role('Sede')
                    @include('dashboard.sede')
                @endrole

            @endif

        </div>
    </div>
</x-app-layout>
