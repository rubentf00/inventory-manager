<x-app-layout>
    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">
        <div class="max-w-4xl mx-auto p-8">

            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-4xl font-bold text-slate-900 dark:text-white">
                        Ficha de usuario
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400 mt-2">
                        {{ $usuario->name }}
                    </p>
                </div>

                <a href="{{ route('usuarios.index') }}" class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 
                           text-white px-5 py-3 rounded-xl transition shrink-0">
                    Volver a usuarios
                </a>
            </div>

            <div class="mb-8">
                @if($usuario->foto)
                    <div class="rounded-full overflow-hidden border-4 border-slate-200 dark:border-slate-700 shadow-lg"
                        style="width: 350px; height: 350px; min-width: 350px; min-height: 350px;">
                        <img src="{{ asset('storage/' . $usuario->foto) }}" alt="{{ $usuario->name }}"
                            style="width: 350px; height: 350px; object-fit: cover; object-position: center; display: block;">
                    </div>
                @else
                    <div class="rounded-full bg-orange-500 text-white flex items-center justify-center text-2xl font-bold shadow-lg"
                        style="width: 350px; height: 350px; min-width: 350px; min-height: 350px;">
                        {{ strtoupper(substr($usuario->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg 
                        border border-slate-200 dark:border-slate-700 overflow-hidden">
                <table class="w-full text-slate-700 dark:text-slate-300">

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left bg-slate-100 dark:bg-slate-700 
                                   text-slate-900 dark:text-white p-4 w-1/3">
                            Nombre
                        </th>
                        <td class="p-4">{{ $usuario->name }}</td>
                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left bg-slate-100 dark:bg-slate-700 
                                   text-slate-900 dark:text-white p-4 w-1/3">
                            Email
                        </th>
                        <td class="p-4">{{ $usuario->email }}</td>
                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left bg-slate-100 dark:bg-slate-700 
                                   text-slate-900 dark:text-white p-4 w-1/3">
                            Rol
                        </th>
                        <td class="p-4">{{ $usuario->roles->first()->name ?? 'Sin rol' }}</td>
                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left bg-slate-100 dark:bg-slate-700 
                                   text-slate-900 dark:text-white p-4 w-1/3">
                            Ubicación
                        </th>
                        <td class="p-4">{{ $usuario->ubicacion ?? 'Sin ubicación' }}</td>
                    </tr>

                    <tr>
                        <th class="text-left bg-slate-100 dark:bg-slate-700 
                                   text-slate-900 dark:text-white p-4 w-1/3">
                            Departamento
                        </th>
                        <td class="p-4">{{ $usuario->departamento ?? 'Sin departamento' }}</td>
                    </tr>

                </table>
            </div>

        </div>
    </div>
</x-app-layout>