<x-app-layout>
    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto p-8">

            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Gestión de ubicaciones</h1>
                    <p class="text-slate-600 dark:text-slate-400 mt-2">Administra las ubicaciones de la empresa</p>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                        Volver a la página principal
                    </a>

                    <a href="{{ route('sedes.create') }}"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl transition">
                        Nueva ubicación
                    </a>
                </div>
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
                    <h2 class="text-2xl font-bold text-center mb-8 text-slate-900 dark:text-white">Filtros</h2>

                    <form method="GET" class="space-y-6">
                        <div>
                            <label class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-200">
                                Buscar
                            </label>

                            <input type="text" name="buscar" value="{{ $buscar }}"
                                placeholder="Nombre, dirección..."
                                class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-semibold transition shadow-md">
                            Aplicar filtros
                        </button>

                        <a href="{{ route('sedes.index') }}"
                            class="block w-full bg-slate-900 dark:bg-slate-700 text-white px-6 py-3 rounded-xl hover:bg-slate-800 dark:hover:bg-slate-600 transition text-center">
                            Limpiar filtros
                        </a>
                    </form>
                </aside>

                <section class="flex-1 min-w-0">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">

                        <table class="w-full text-sm text-slate-700 dark:text-slate-300">
                            <thead class="bg-slate-100 dark:bg-slate-700">
                                <tr>
                                    <th class="p-4 text-left text-slate-900 dark:text-white w-[160px]">Nombre</th>
                                    <th class="p-4 text-left text-slate-900 dark:text-white">Dirección</th>
                                    <th class="p-4 text-left text-slate-900 dark:text-white w-[120px]">Teléfono</th>
                                    <th class="p-4 text-left text-slate-900 dark:text-white w-[160px]">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($sedes as $sede)
                                    <tr
                                        class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition {{ request('destacado') == $sede->id ? 'bg-green-100 dark:bg-green-900/30 ring-2 ring-green-400' : '' }}">
                                        <td class="p-4 font-semibold text-slate-900 dark:text-white">
                                            {{ $sede->nombre }}
                                        </td>

                                        <td class="p-4 text-slate-700 dark:text-slate-300">
                                            {{ $sede->direccion ?? '-' }}
                                        </td>

                                        <td class="p-4 text-slate-700 dark:text-slate-300">
                                            {{ $sede->telefono ?? '-' }}
                                        </td>

                                        <td class="p-4 text-slate-700 dark:text-slate-200">
                                            <div class="flex gap-1.5 flex-nowrap">
                                                <a href="{{ route('sedes.show', $sede) }}"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-xl text-sm whitespace-nowrap">
                                                    Ver
                                                </a>

                                                <a href="{{ route('sedes.edit', $sede) }}"
                                                    class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-xl text-sm whitespace-nowrap">
                                                    Editar
                                                </a>

                                                <form action="{{ route('sedes.destroy', $sede) }}" method="POST"
                                                    onsubmit="return confirm('¿Seguro que quieres eliminar esta ubicación?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-xl text-sm whitespace-nowrap">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-slate-500 dark:text-slate-400">
                                            No hay ubicaciones registradas.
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
