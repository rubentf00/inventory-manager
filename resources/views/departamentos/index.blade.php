<x-app-layout>
    <div class="max-w-7xl mx-auto py-10">

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold">Gestión de departamentos</h1>
                <p class="text-slate-600 mt-2">Administra los departamentos de la empresa</p>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('dashboard') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">Volver a
                    la página principal
                </a>

                <a href="{{ route('departamentos.create') }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold">Nuevo
                    departamento</a>
            </div>


        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-4 text-left">Nombre</th>
                        <th class="p-4 text-left">Observaciones</th>
                        <th class="p-4 text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($departamentos as $departamento)
                        <tr class="border-b hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold">{{ $departamento->nombre }}</td>
                            <td class="p-4">{{ $departamento->observaciones ?? '-' }}</td>
                            <td class="p-4 flex gap-3 flex-wrap">
                                <a href="{{ route('departamentos.edit', $departamento) }}"
                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm">Editar</a>
                                <form action="{{ route('departamentos.destroy', $departamento) }}" method="POST"
                                    onsubmit="return confirm('¿Seguro que quieres eliminar este departamento?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">Eliminar</button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-6 text-center text-slate-500">No hay departamentos registrados</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>