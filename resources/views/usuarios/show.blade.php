<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-4xl mx-auto p-8">

            <div class="flex justify-between items-center mb-10">

                <div>
                    <h1 class="text-4xl font-bold text-slate-900 dark:text-white">
                        Ficha de usuario
                    </h1>

                    <p class="text-slate-600 dark:text-slate-400 mt-2">
                        {{ $usuario->name }}
                    </p>
                </div>

                <a href="{{ route('usuarios.index') }}"
                    class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                    Volver a usuarios
                </a>

            </div>

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">

                <table class="w-full text-slate-700 dark:text-slate-300">

                    <tr class="border-b border-slate-200 dark:border-slate-700">

                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Nombre
                        </th>

                        <td class="p-4">
                            {{ $usuario->name }}
                        </td>

                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">

                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Email
                        </th>

                        <td class="p-4">
                            {{ $usuario->email }}
                        </td>

                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">

                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Rol
                        </th>

                        <td class="p-4">
                            {{ $usuario->roles->first()->name ?? 'Sin rol' }}
                        </td>

                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">

                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Ubicación
                        </th>

                        <td class="p-4">
                            {{ $usuario->ubicacion ?? 'Sin ubicación' }}
                        </td>

                    </tr>

                    <tr>

                        <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3">
                            Departamento
                        </th>

                        <td class="p-4">
                            {{ $usuario->departamento ?? 'Sin departamento' }}
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>