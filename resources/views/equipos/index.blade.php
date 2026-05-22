<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold">Gestión de equipos</h1>
                <p class="text-slate-600 mt-2">Consulta y administra los equipos registrados.</p>
            </div>

            <div class="flex items-center gap-4">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mt-6">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('dashboard') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">Volver a la
                    página principal
                </a>

                @role('Administrador|Tecnico')
                <a href="{{ route('equipos.create') }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl transition">Nuevo equipo
                </a>
                @endrole
            </div>

        </div>

        <form method="GET" class="mb-8">

            <div class="flex flex-col md:flex-row gap-4">

                <input type="text" name="buscar" placeholder="Buscar por etiqueta, marca, modelo..." value="{{ $buscar }}" class="w-full md:w-[420px] bg-white border border-slate-300 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                <select name="estado" class="w-full md:w-56 bg-white border border-slate-300 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    <option value="">Todos los estados</option>

                    <option value="en_uso" @selected($estado == 'en_uso')>En uso
                    </option>

                    <option value="en_almacen" @selected($estado == 'en_almacen')>En almacén
                    </option>

                    <option value="en_reparacion" @selected($estado == 'en_reparacion')>En reparación
                    </option>

                    <option value="baja" @selected($estado == 'baja')>Baja
                    </option>

                    <option value="en_transito" @selected($estado == 'en_transito')>En tránsito
                    </option>

                </select>

                @role('Administrador|Tecnico')

                <select name="empleado_id"
                    class="w-full md:w-[220px] bg-white border border-slate-300 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    <option value="">Todos los empleados
                    </option>

                    @foreach($empleados as $empleado)

                        <option value="{{ $empleado->id }}" @selected($empleadoId == $empleado->id)>{{ $empleado->name }}
                        </option>

                    @endforeach

                </select>

                <select name="ubicacion" class="border rounded-xl px-4 py-3">
                    <option value="">Todas las ubicaciones</option>

                    @foreach($ubicaciones as $ubi)
                        <option value="{{ $ubi->nombre }}" {{ $ubicacion == $ubi->nombre ? 'selected' : '' }}>
                            {{ $ubi->nombre }}
                        </option>
                    @endforeach
                </select>

                <select name="departamento" class="border rounded-xl px-4 py-3">
                    <option value="">Todos los departamentos</option>

                    @foreach($departamentos as $dep)
                        <option value="{{ $dep->nombre }}" {{ $departamento == $dep->nombre ? 'selected' : '' }}>
                            {{ $dep->nombre }}
                        </option>
                    @endforeach
                </select>

                @endrole

                <button type="submit"
                    class="bg-orange-500 text-white px-6 py-3 rounded-xl hover:bg-orange-600 transition">Buscar
                </button>

                <a href="{{ route('equipos.index') }}"
                    class="bg-slate-900 text-white px-6 py-3 rounded-xl hover:bg-slate-800 transition text-center">Limpiar
                </a>

            </div>

        </form>

        @role('Administrador|Tecnico')

        <div class="flex gap-4 mb-8">

            <a href="{{ route('informes.equipos.excel', request()->query()) }}"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl transition">Exportar Excel
            </a>

            <a href="{{ route('informes.equipos.pdf', request()->query()) }}"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl transition">Exportar PDF
            </a>

        </div>

        @endrole

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-200">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="p-4 text-left">Etiqueta</th>
                        <th class="p-4 text-left">Categoría</th>
                        <th class="p-4 text-left">Marca</th>
                        <th class="p-4 text-left">Modelo</th>
                        <th class="p-4 text-left">Estado</th>
                        <th class="p-4 text-left">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($equipos as $equipo)

                        <tr
                            class="border-b hover:bg-slate-50 transition {{ $equipo->estado == 'baja' ? 'opacity-50' : '' }}">

                            <td class="p-4 font-semibold">{{ $equipo->etiqueta }}</td>
                            <td class="p-4">{{ $equipo->categoria }}</td>
                            <td class="p-4">{{ $equipo->marca }}</td>
                            <td class="p-4">{{ $equipo->modelo }}</td>
                            <td class="p-4">

                                @if($equipo->estado == 'en_uso')

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">En
                                        uso
                                    </span>

                                @elseif($equipo->estado == 'en_almacen')

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">En
                                        almacén
                                    </span>

                                @elseif($equipo->estado == 'en_reparacion')

                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">En
                                        reparación
                                    </span>

                                @elseif($equipo->estado == 'en_transito')

                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">En
                                        tránsito
                                    </span>

                                @elseif($equipo->estado == 'baja')

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">Baja
                                    </span>

                                @endif

                            </td>

                            <td class="p-4 flex gap-2 flex-wrap">
                                <a href="{{ route('equipos.show', $equipo) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm">Ver
                                </a>

                                @role('Administrador|Tecnico')
                                <a href="{{ route('equipos.edit', $equipo) }}"
                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm">Editar
                                </a>

                                <a href="{{ route('transfers.create', $equipo) }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm">Traspasar
                                </a>

                                @if($equipo->estado == 'en_transito')

                                    <form action="{{ route('equipos.confirmarLlegada', $equipo) }}" method="POST"
                                        onsubmit="return confirm('¿Confirmas que este equipo ha llegado correctamente?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm">Confirmar
                                            llegada
                                        </button>

                                    </form>

                                @endif

                                @if($equipo->estado != 'baja')
                                    <form action="{{ route('equipos.destroy', $equipo) }}" method="POST"
                                        onsubmit="return confirm('¿Seguro que quieres dar de baja este equipo?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm">Dar de
                                            baja
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('equipos.restore', $equipo) }}" method="POST"
                                        onsubmit="return confirm('Seguro que quieres dar de alta este equipos?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm">Dar
                                            de alta
                                        </button>
                                    </form>
                                @endif
                                @endrole
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-500">No hay equipos registrados.</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>