<x-app-layout>
    <div class="max-w-4xl mx-auto p-8">

        <div class="flex justify-between items-ceter mb-10">
            <div>
                <h1 class="text-4xl font-bold">Ficha de ubicación</h1>
                <p class="text-slate-600 mt-2">{{ $sede->nombre }}</p>
            </div>

            <a href="{{ route('sedes.index') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">Volver a ubicaciones
                </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <table class="w-full">
                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Nombre</th>
                    <td class="p-4">{{ $sede->nombre }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4">Dirección</th>
                    <td class="p-4">{{ $sede->direccion ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4">Teléfono</th>
                    <td class="p-4">{{ $sede->telefono ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4">Observaciones</th>
                    <td class="p-4">{{ $sede->observaciones ?? 'Sin observaciones' }}</td>
                </tr>

            </table>

        </div>

    </div>
    
</x-app-layout>