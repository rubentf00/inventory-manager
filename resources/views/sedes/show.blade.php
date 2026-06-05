<x-app-layout>
    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">
        <div class="max-w-4xl mx-auto p-8">

            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Ficha de ubicación</h1>
                    <p class="text-slate-600 dark:text-slate-400 mt-2">{{ $sede->nombre }}</p>
                </div>

                <a href="{{ route('sedes.index') }}"
                    class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">
                    Volver a ubicaciones
                </a>
            </div>

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
                <table class="w-full text-slate-700 dark:text-slate-300">
                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Nombre</th>
                        <td class="p-4 text-slate-700 dark:text-slate-300">{{ $sede->nombre }}</td>
                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Dirección</th>
                        <td class="p-4 text-slate-700 dark:text-slate-300">{{ $sede->direccion ?? 'Sin indicar' }}</td>
                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Teléfono
                        </th>
                        <td class="p-4 text-slate-700 dark:text-slate-300">{{ $sede->telefono ?? 'Sin indicar' }}</td>
                    </tr>

                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th
                            class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-slate-200 dark:border-slate-700">
                            Tipo
                        </th>
                        <td class="p-4 text-slate-700 dark:text-slate-300">
                            {{ $sede->es_tecnica ? 'Sede técnica' : 'Sede normal' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3">
                            Observaciones</th>
                        <td class="p-4 text-slate-700 dark:text-slate-300">
                            {{ $sede->observaciones ?? 'Sin observaciones' }}</td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
