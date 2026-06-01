<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-7xl mx-auto p-8">

            <div class="flex justify-between items-center mb-10">

                <div>
                    <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Gestión de usuarios</h1>
                    <p class="text-slate-600 dark:text-slate-400 mt-2">Administra usuarios y roles del sistema.</p>
                </div>

                <div class="flex items-center gap-4">

                    <a href="{{ route('dashboard') }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                        Volver a la página principal
                    </a>

                    <a href="{{ route('usuarios.create') }}"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl transition">
                        Nuevo usuario
                    </a>
                </div>

            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex gap-6 items-start">

                <aside
                    class="w-52 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-lg p-6 pt-8 h-fit sticky top-24">

                    <h2 class="text-2xl font-bold text-center mb-8 text-slate-900 dark:text-white">Filtros</h2>

                    <form method="GET" class="space-y-6">

                        <div>
                            <label class="block font-semibold text-center mb-3 dark:text-slate-200">Buscar</label>
                            <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Nombre, email..."
                                class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-center mb-3 dark:text-slate-200">Rol</label>
                            <select name="rol"
                                class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todos los roles</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r }}" @selected($rol == $r)>
                                        {{ $r }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-center mb-3 dark:text-slate-200">Ubicación</label>
                            <select name="ubicacion"
                                class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas las ubicaciones</option>
                                @foreach($ubicaciones as $ubi)
                                    <option value="{{ $ubi->nombre }}" @selected($ubicacion == $ubi->nombre)>
                                        {{ $ubi->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-center mb-3 dark:text-slate-200">Departamento</label>
                            <select name="departamento"
                                class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todos los departamentos</option>
                                @foreach($departamentos as $dep)
                                    <option value="{{ $dep->nombre }}" @selected($departamento == $dep->nombre)>
                                        {{ $dep->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-semibold transition shadow-md">
                            Aplicar filtros
                        </button>

                        <a href="{{ route('usuarios.index') }}"
                            class="block w-full bg-slate-900 dark:bg-slate-700 text-white px-6 py-3 rounded-xl hover:bg-slate-800 dark:hover:bg-slate-600 transition text-center">
                            Limpiar filtros
                        </a>

                    </form>
                </aside>

                <section class="flex-1 min-w-0">

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg overflow-x-auto border border-slate-200 dark:border-slate-700">

                        <table class="w-full min-w-[950px] text-slate-700 dark:text-slate-300">

                            <thead class="bg-slate-100 dark:bg-slate-700">

                                <tr>
                                    <th class="p-4 text-left text-slate-900 dark:text-white">Nombre</th>
                                    <th class="p-4 text-left text-slate-900 dark:text-white">Email</th>
                                    <th class="p-4 text-left text-slate-900 dark:text-white">Rol</th>
                                    <th class="p-4 text-left text-slate-900 dark:text-white min-w-[260px]">Acciones</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($usuarios as $usuario)

                                    <tr
                                        class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition {{ request('destacado') == $usuario->id ? 'bg-green-100 dark:bg-green-900/30 ring-2 ring-green-400' : '' }}">

                                        <td class="p-4">
                                            <div class="flex items-center gap-3 min-w-[190px]">

                                                @if($usuario->foto)
                                                    <img src="{{ asset('storage/' . $usuario->foto) }}"
                                                        class="w-9 h-9 rounded-full object-cover border-2 border-slate-200 dark:border-slate-700 shrink-0">
                                                @else
                                                    <div
                                                        class="w-9 h-9 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold shrink-0">
                                                        {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                                    </div>
                                                @endif

                                                <div class="min-w-0">
                                                    <p class="font-semibold text-slate-900 dark:text-white truncate">
                                                        {{ $usuario->name }}
                                                    </p>
                                                </div>

                                            </div>
                                        </td>

                                        <td class="p-4 text-slate-700 dark:text-slate-300">
                                            {{ $usuario->email }}
                                        </td>

                                        <td class="p-4">

                                            @if($usuario->hasRole('Administrador'))

                                                <span
                                                    class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                    Administrador
                                                </span>

                                            @elseif($usuario->hasRole('Tecnico'))

                                                <span
                                                    class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                    Técnico
                                                </span>

                                            @else

                                                <span
                                                    class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                    Empleado
                                                </span>

                                            @endif

                                        </td>

                                        <td class="p-4 text-slate-700 dark:text-slate-200">
                                            <div class="flex gap-2 flex-nowrap whitespace-nowrap">

                                                <a href="{{ route('usuarios.show', $usuario) }}"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm">
                                                    Ver
                                                </a>

                                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm">
                                                    Editar
                                                </a>

                                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST"
                                                    onsubmit="return confirm('¿Seguro que quieres eliminar este usuario?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm">
                                                        Eliminar
                                                    </button>

                                                </form>
                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-slate-500 dark:text-slate-400">
                                            No hay usuarios registrados.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>

            </div>

        </div>

    </div>

</x-app-layout>