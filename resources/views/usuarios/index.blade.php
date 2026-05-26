<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold">Gestión de usuarios</h1>
                <p class="text-slate-600 mt-2">Administra usuarios y roles del sistema.</p>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('dashboard') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">Volver a la
                    página principal
                </a>

                <a href="{{ route('usuarios.create') }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl transition">Nuevo usuario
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

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-200">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">Nombre</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Rol</th>
                        <th class="p-4 text-left">Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($usuarios as $usuario)

                        <tr class="border-b hover:bg-slate-50 transition">

                            <td class="p-4 font-semibold">{{ $usuario->name }}
                            </td>

                            <td class="p-4">{{ $usuario->email }}
                            </td>

                            <td class="p-4">

                                @if($usuario->hasRole('Administrador'))

                                    <span
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">Administrador
                                    </span>

                                @elseif($usuario->hasRole('Tecnico'))

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">Técnico
                                    </span>

                                @else

                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Empleado
                                    </span>

                                @endif

                            </td>

                            <td class="p-4 flex gap-3 flex-wrap">

                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm">Editar
                                </a>

                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST"
                                    onsubmit="return confirm('¿Seguro que quieres eliminar este usuario?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm">Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="p-8 text-center text-slate-500">No hay usuarios registrados.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>