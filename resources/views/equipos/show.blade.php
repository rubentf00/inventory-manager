<x-app-layout>

    <div class="max-w-5xl mx-auto p-8">

        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>

        @endif

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold">Ficha del equipo</h1>
                <p class="text-slate-600 mt-2">Información completa del equipo {{ $equipo->etiqueta }}</p>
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
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">Volver a equipos
                </a>

            </div>
        </div>

        @role('Administrador|Tecnico')
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm mb-8">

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
                        <div class="bg-white p-2 border border-slate-200 rounded-xl inline-block">
                            {!! QrCode::format('svg')->size(90)->generate(route('equipos.show', $equipo)) !!}
                            <a href="{{ route('equipos.qr', $equipo) }}"
                            class="mt-3 inline-block text-sm bg-slate-900 hover:bg-slate-800 text-white px-3 py-2 rounded-xl transition">Descargar QR
                        </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
        @endrole

        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <table class="w-full">

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Foto del equipo</th>
                    <td class="p-4">
                        @if($equipo->foto)
                            <img src="{{ asset('storage/' . $equipo->foto) }}" alt="Foto del equipo"
                                class="w-48 rounded-xl border border-slate-300 shadow">
                        @else
                            Sin foto
                        @endif
                    </td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Etiqueta interna</th>
                    <td class="p-4">{{ $equipo->etiqueta }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4">Número de serie</th>
                    <td class="p-4">{{ $equipo->numero_serie ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Categoría</th>
                    <td class="p-4">{{ $equipo->categoria }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Marca</th>
                    <td class="p-4">{{ $equipo->marca ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Modelo</th>
                    <td class="p-4">{{ $equipo->modelo ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Estado</th>
                    <td class="p-4">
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

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Empleado asignado</th>
                    <td class="p-4">
                        {{ $equipo->empleado->name ?? 'Sin asignar' }}
                    </td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Ubicación</th>
                    <td class="p-4">{{ $equipo->ubicacion ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Departamento</th>
                    <td class="p-4">{{ $equipo->departamento ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Fecha compra</th>
                    <td class="p-4">{{ $equipo->fecha_compra ?? 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Precio</th>
                    <td class="p-4">{{ $equipo->precio ? $equipo->precio . ' €' : 'Sin indicar' }}</td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Garantía</th>
                    <td class="p-4">{{ $equipo->garantia_meses ? $equipo->garantia_meses . ' meses' : 'Sin indicar' }}
                    </td>
                </tr>

                <tr class="border-b">
                    <th class="text-left bg-slate-100 p-4 w-1/3">Observaciones</th>
                    <td class="p-4">{{ $equipo->observaciones ?? 'Sin observaciones' }}</td>
                </tr>
            </table>
        </div>

        @role('Administrador|Tecnico')

        <div class="mt-10 bg-white rounded-2xl shadow-lg border border-slate-200 p-8">

            <h2 class="text-2xl font-bold mb-6">Historial de traspasos</h2>

            @forelse($equipo->transfers->sortByDesc('fecha_traspaso') as $transfer)

                <div class="border-l-4 border-purple-500 pl-5 py-4 mb-6 bg-slate-50 rounded-r-xl">

                    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-2">

                        <div class="font-semibold text-lg">

                            @if($transfer->fromUser)

                                {{ $transfer->fromUser->name }}

                            @else

                                Almacén

                            @endif

                            →

                            @if($transfer->toUser)

                                {{ $transfer->toUser->name }}

                            @else

                                Almacén

                            @endif

                        </div>

                        <div class="text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($transfer->fecha_traspaso)->format('d/m/Y H:i') }}
                        </div>

                    </div>

                    <div class="mt-3 text-slate-700">
                        <span class="font-semibold">Motivo:</span>{{ $transfer->motivo }}
                    </div>

                </div>

            @empty

                <div class="text-slate-500">
                    Este equipo todavía no tiene historial de traspasos.
                </div>

            @endforelse

        </div>
        @endrole
    </div>

</x-app-layout>