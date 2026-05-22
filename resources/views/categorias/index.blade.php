<x-app-layout>
    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold">Gestión de categorías</h1>
                <p class="text-slate-600 mt-2">Administra las categorías de equipos</p>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('dashboard') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">Volver a la
                    página principal
                </a>

                <a href="{{ route('categorias.create') }} "
                    class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl transition">Nueva
                    categorías
                </a>
            </div>

        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-200">
            <table class="w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-4 text-left">Nombre</th>
                        <th class="p-4 text-left">Observaciones</th>
                        <th class="p-4 text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categorias as $categoria)
                        <tr class="border-b hover:bg-slate-50 transition"></tr>
                        <td class="p-4 font-semibold">{{ $categoria->nombre }}</td>
                        <td class="p-4">{{ $categoria->observaciones ?? '-' }}</td>
                        <td class="p-4 flex gap-3 flex-wrap"><a href="{{ route('categorias.edit', $categoria) }}"
                                class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm">Editar</a>

                            <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                onsubmit="return confirm('¿Seguro que quieres eliminar esta categoría?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">Eliminar
                                </button>
                            </form>
                        </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-slate-500">
                                No hay categorías registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>