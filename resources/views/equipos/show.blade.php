<x-app-layout>

    <div class="max-w-5xl mx-auto p-8">

        @if(session('success'))

            <div
                class="bg-green-100 dark:bg-green-900/40 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-300 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>

        @endif

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Ficha del equipo</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">Información completa del equipo
                    {{ $equipo->etiqueta }}
                </p>
            </div>

            <div class="flex gap-3">

                @role('Administrador|Tecnico')

                @if($equipo->estado == 'en_transito')

                    <form action="{{ route('equipos.confirmarLlegada', $equipo) }}" method="POST"
                        onsubmit="return confirm('¿Confirmas que este equipo ha llegado correctamente?');">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl transition">Confirmar
                            llegada
                        </button>
                    </form>

                @endif
                @endrole

                <a href="{{ route('equipos.index') }}"
                    class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-5 py-3 rounded-xl transition">Volver
                    a equipos
                </a>

            </div>
        </div>

        @role('Administrador|Tecnico')
        <div
            class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 shadow-sm mb-8 transition-colors">

            <div class="flex flex-wrap items-center justify-center gap-6">

                <div class="flex items-center gap-3">

                    <a href="{{ route('equipos.ficha.excel', $equipo) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl text-sm transition">Excel
                    </a>

                    <a href="{{ route('equipos.ficha.pdf', $equipo) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl text-sm transition">PDF
                    </a>

                </div>

                <div class="flex items-center gap-2">
                    <div class="text-center">
                        <a href="{{ route('equipos.qr', $equipo) }}"
                            class="bg-white p-3 border border-slate-200 dark:border-slate-700 rounded-xl inline-flex items-center justify-center hover:scale-105 hover:shadow-lg transition"
                            title="Descargar QR">

                            {!! QrCode::format('svg')->size(90)->generate(route('equipos.show', $equipo)) !!}

                        </a>
                    </div>
                </div>
            </div>

        </div>
        @endrole

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden transition-colors">
            <table class="w-full text-slate-700 dark:text-white">

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Foto
                        del equipo</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        @if($equipo->foto)
                            <img src="{{ asset('storage/' . $equipo->foto) }}" alt="Foto del equipo"
                                class="w-48 rounded-xl border border-slate-300 dark:border-slate-700 shadow">
                        @else
                            Sin foto
                        @endif
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Etiqueta interna</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->etiqueta ?? 'Sin indicar'}}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Número de
                        serie</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->numero_serie ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Categoría</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->categoria ?? 'Sin indicar'}}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Marca
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->marca ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Modelo
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->modelo ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Estado
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        @if($equipo->estado == 'en_uso')
                            En uso
                        @elseif($equipo->estado == 'en_almacen')
                            En almacén
                        @elseif($equipo->estado == 'en_reparacion')
                            En reparación

                        @elseif($equipo->estado == 'en_transito')
                            En tránsito

                        @elseif($equipo->estado == 'baja')
                            Baja

                        @endif
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Empleado asignado</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->empleado->name ?? 'Sin asignar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Ubicación</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->ubicacion ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Departamento</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->departamento ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Fecha
                        compra</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">{{ $equipo->fecha_compra ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">Precio
                    </th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->precio ? $equipo->precio . ' €' : 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Garantía</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->garantia_meses ? $equipo->garantia_meses . ' meses' : 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white p-4 w-1/3 border-b border-r border-slate-200 dark:border-slate-600">
                        Observaciones</th>
                    <td class="p-4 border-b border-slate-200 dark:border-slate-700">
                        {{ $equipo->observaciones ?? 'Sin observaciones' }}
                    </td>
                </tr>
            </table>
        </div>

        @role('Administrador|Tecnico')

        <div
            class="mt-10 bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 transition-colors">

            <h2 class="text-2xl font-bold mb-6 text-slate-900 dark:text-white">
                Historial de traspasos
            </h2>

            @forelse($equipo->transfers->sortByDesc('fecha_traspaso') as $transfer)

                <div
                    class="border-l-4 border-purple-500 pl-5 py-4 mb-6 bg-slate-50 dark:bg-slate-700 rounded-r-xl text-slate-900 dark:text-white">

                    <div class="flex flex-col md:flex-row md:items-center gap-2">

                        <div class="font-semibold text-lg text-slate-900 dark:text-white">
                            {{ $transfer->fromUser->name ?? 'Almacén' }}
                            →
                            {{ $transfer->toUser->name ?? 'Almacén' }}
                        </div>

                        <div class="text-sm text-slate-300 md:ml-6">
                            {{ \Carbon\Carbon::parse($transfer->fecha_traspaso)->format('d/m/Y H:i') }}
                        </div>

                    </div>

                    <div class="mt-3 text-sm text-slate-300">
                        <span class="font-bold mb-6 text-slate-900 dark:text-white">Motivo:</span>
                        {{ $transfer->motivo ?? 'Sin motivo indicado' }}
                    </div>

                </div>

            @empty

                <div class="text-slate-500 dark:text-slate-400">
                    Este equipo todavía no tiene historial de traspasos.
                </div>

            @endforelse

        </div>

        @endrole

    </div>

</x-app-layout>