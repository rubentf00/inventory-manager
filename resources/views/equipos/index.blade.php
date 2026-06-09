<x-app-layout>

    <div class="max-w-7xl mx-auto p-8">

        <div class="flex justify-between items-center mb-6">

            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Gestión de equipos</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">Consulta y administra los equipos registrados.</p>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}"
                    class="bg-green-100 dark:bg-green-900/40 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-300 px-5 py-4 rounded-xl">
                    Volver al panel
                </a>

                @role('Administrador|Tecnico')
                    <a href="{{ route('equipos.create') }}"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl transition">Nuevo equipo
                    </a>
                @endrole
            </div>

        </div>

        @if (session('success'))
            <div
                class="bg-green-100 dark:bg-green-900/40 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-300 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex gap-6 items-start">
            <aside
                class="w-52 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-lg p-6 pt-8 h-fit sticky top-24 transition-colors">
                <h2 class="text-2xl font-bold text-center mb-8 text-slate-900 dark:text-white">Filtros</h2>
                <form method="GET" class="space-y-6">
                    <div>
                        <label
                            class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">Buscar</label>
                        <input type="text" name="buscar" value="{{ $buscar }}"
                            placeholder="Etiqueta, marca..."
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder:text-slate-400 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label
                            class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">Estado</label>
                        <select name="estado"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">Todos los estados</option>
                            <optgroup label="General">
                                <option value="en_uso" @selected($estado == 'en_uso')>En uso</option>
                                <option value="en_almacen" @selected($estado == 'en_almacen')>En almacén</option>
                                <option value="baja" @selected($estado == 'baja')>Baja</option>
                            </optgroup>
                            <optgroup label="Traspasos">
                                <option value="pendiente_traspaso" @selected($estado == 'pendiente_traspaso')>Pendiente traspaso
                                </option>
                                <option value="pendiente_envio" @selected($estado == 'pendiente_envio')>Pendiente envío</option>
                                <option value="en_transito" @selected($estado == 'en_transito')>En tránsito</option>
                            </optgroup>
                            <optgroup label="Incidencias">
                                <option value="pendiente_revision" @selected($estado == 'pendiente_revision')>Incidencia pendiente
                                </option>
                                <option value="pendiente_envio_taller" @selected($estado == 'pendiente_envio_taller')>Pendiente envío
                                    taller</option>
                                <option value="en_transito_taller" @selected($estado == 'en_transito_taller')>En tránsito al taller
                                </option>
                                <option value="en_reparacion" @selected($estado == 'en_reparacion')>En reparación</option>
                                <option value="pendiente_envio_sede" @selected($estado == 'pendiente_envio_sede')>Pendiente envío sede
                                </option>
                                <option value="en_transito_sede" @selected($estado == 'en_transito_sede')>En tránsito a sede
                                </option>
                            </optgroup>
                        </select>
                    </div>

                    @role('Administrador')
                        <div>
                            <label
                                class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">Sede</label>
                            <select name="sede_id"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas las sedes</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" @selected($sedeId == $sede->id)>
                                        {{ $sede->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label
                                class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">Ubicación</label>
                            <select name="ubicacion"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todas las ubicaciones</option>
                                @foreach ($ubicaciones as $ubi)
                                    <option value="{{ $ubi }}" @selected($ubicacion == $ubi)>
                                        {{ $ubi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label
                                class="block font-semibold text-center mb-3 text-slate-700 dark:text-slate-300">Departamento</label>
                            <select name="departamento"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">Todos los departamentos</option>
                                @foreach ($departamentos as $dep)
                                    <option value="{{ $dep->nombre }}" @selected($departamento == $dep->nombre)>{{ $dep->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endrole

                    <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-semibold transition shadow-md">Aplicar
                        filtros</button>
                    <a href="{{ route('equipos.index') }}"
                        class="block w-full bg-slate-900 text-white px-6 py-3 rounded-xl hover:bg-slate-800 transition text-center">Limpiar
                        filtros</a>
                </form>
            </aside>

            <section class="flex-1 min-w-0">

                @role('Administrador|Tecnico')
                    <div class="flex gap-4 mb-8">

                        <a href="{{ route('informes.equipos.excel', request()->query()) }}"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl transition">Exportar
                            Excel
                        </a>

                        <a href="{{ route('informes.equipos.pdf', request()->query()) }}"
                            class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl transition">Exportar PDF
                        </a>

                    </div>
                @endrole

                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 transition-colors">

                    <table class="w-full text-sm">

                        <thead class="bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-white">

                            <tr>
                                <th class="p-3 text-left">Etiqueta</th>
                                <th class="p-3 text-left">Categoría</th>
                                <th class="p-3 text-left">Marca</th>
                                <th class="p-3 text-left">Estado</th>
                                <th class="p-3 text-left">Sede asignada</th>
                                <th class="p-3 text-left">Acciones</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($equipos as $equipo)

                                <tr
                                    class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition {{ request('destacado') == $equipo->id ? 'bg-green-100 dark:bg-green-900/40 ring-2 ring-green-400' : '' }}">
                                    <td class="p-3 font-semibold text-slate-900 dark:text-white">
                                        {{ $equipo->etiqueta }}
                                    </td>
                                    <td class="p-3">{{ $equipo->categoria }}</td>
                                    <td class="p-3">{{ $equipo->marca }}</td>
                                    <td class="p-3 w-[120px]">

                                        @if ($equipo->estado == 'en_uso')
                                            <span
                                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">En
                                                uso</span>
                                        @elseif($equipo->estado == 'en_almacen')
                                            <span
                                                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">En
                                                almacén</span>
                                        @elseif($equipo->estado == 'en_reparacion')
                                            <span
                                                class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">En
                                                reparación</span>
                                        @elseif($equipo->estado == 'en_transito')
                                            <span
                                                class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">En
                                                tránsito</span>
                                        @elseif($equipo->estado == 'pendiente_traspaso')
                                            <span
                                                class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">
                                                Pendiente traspaso
                                            </span>
                                        @elseif($equipo->estado == 'pendiente_envio')
                                            <span
                                                class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">
                                                Pendiente envío
                                            </span>
                                        @elseif($equipo->estado == 'baja')
                                            <span
                                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">Baja</span>
                                        @elseif($equipo->estado == 'pendiente_revision')
                                            <span
                                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">Incidencia
                                                pendiente</span>
                                        @elseif($equipo->estado == 'pendiente_envio_taller')
                                            <span
                                                class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">Pendiente
                                                envío taller</span>
                                        @elseif($equipo->estado == 'en_transito_taller')
                                            <span
                                                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">En
                                                tránsito al taller</span>
                                        @elseif($equipo->estado == 'pendiente_envio_sede')
                                            <span
                                                class="bg-teal-100 text-teal-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">Pendiente
                                                envío sede</span>
                                        @elseif($equipo->estado == 'en_transito_sede')
                                            <span
                                                class="bg-teal-100 text-teal-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">En
                                                tránsito a sede</span>
                                        @endif

                                    </td>

                                    <td class="p-3 text-slate-900 dark:text-white">
                                        {{ $equipo->sede->nombre ?? 'Sin asignar' }}
                                    </td>

                                    <td class="p-3 text-slate-700 dark:text-slate-200">
                                        <div class="flex gap-2 flex-wrap">
                                            <a href="{{ route('equipos.show', $equipo) }}"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm">Ver
                                            </a>

                                            @role('Administrador|Tecnico')
                                                <a href="{{ route('equipos.edit', $equipo) }}"
                                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm">
                                                    Editar
                                                </a>

                                                @role('Administrador')
                                                    @if (!in_array($equipo->estado, ['pendiente_traspaso', 'pendiente_envio', 'en_transito', 'baja']))
                                                        <a href="{{ route('transfers.create', $equipo) }}"
                                                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm">
                                                            Traspasar
                                                        </a>
                                                    @endif
                                                @endrole

                                                @role('Administrador')
                                                    @if ($equipo->estado === 'pendiente_envio')
                                                        @php
                                                            $tPendEnvio = $equipo->transfers
                                                                ->where('estado', 'aprobado')
                                                                ->where('from_sede_id', auth()->user()->sede_id)
                                                                ->sortByDesc('fecha_traspaso')
                                                                ->first();
                                                        @endphp
                                                        @if ($tPendEnvio)
                                                            <form
                                                                action="{{ route('transfers.confirmarEnvio', $tPendEnvio) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('¿Confirmas que has enviado el equipo?');">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit"
                                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm">
                                                                    Confirmar envío
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif

                                                    @if ($equipo->estado === 'en_transito')
                                                        @php
                                                            $tActivo = $equipo->transfers
                                                                ->where('estado', 'aprobado')
                                                                ->where('to_sede_id', auth()->user()->sede_id)
                                                                ->sortByDesc('fecha_traspaso')
                                                                ->first();
                                                        @endphp
                                                        @if ($tActivo)
                                                            <a href="{{ route('equipos.show', $equipo) }}"
                                                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm">
                                                                Ver ficha
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endrole


                                                @if ($equipo->estado != 'baja')
                                                    <form action="{{ route('equipos.destroy', $equipo) }}" method="POST"
                                                        onsubmit="return confirm('¿Seguro que quieres dar de baja este equipo?');">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm">
                                                            Dar de baja
                                                        </button>

                                                    </form>
                                                @else
                                                    <form action="{{ route('equipos.restore', $equipo) }}" method="POST"
                                                        onsubmit="return confirm('¿Seguro que quieres dar de alta este equipo?');">

                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm">
                                                            Dar de alta
                                                        </button>

                                                    </form>
                                                @endif
                                            @endrole

                                            @role('Sede')
                                                @if ($equipo->estado === 'pendiente_envio')
                                                    @php
                                                        $tActivo = $equipo->transfers
                                                            ->where('estado', 'aprobado')
                                                            ->where('from_sede_id', auth()->user()->sede_id)
                                                            ->sortByDesc('fecha_traspaso')
                                                            ->first();
                                                    @endphp
                                                    @if ($tActivo)
                                                        <form action="{{ route('transfers.confirmarEnvio', $tActivo) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('¿Confirmas que has enviado físicamente el equipo?');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm">
                                                                Confirmar envío
                                                            </button>
                                                        </form>
                                                    @endif
                                                @elseif($equipo->estado === 'en_transito')
                                                    @php
                                                        $tActivo = $equipo->transfers
                                                            ->where('estado', 'aprobado')
                                                            ->where('to_sede_id', auth()->user()->sede_id)
                                                            ->sortByDesc('fecha_traspaso')
                                                            ->first();
                                                    @endphp
                                                    @if ($tActivo)
                                                        <a href="{{ route('equipos.show', $equipo) }}"
                                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm">
                                                            Confirmar llegada
                                                        </a>
                                                    @endif
                                                @elseif(
                                                    $equipo->estado !== 'baja' &&
                                                        $equipo->estado !== 'pendiente_traspaso' &&
                                                        !in_array($equipo->estado, [
                                                            'pendiente_revision',
                                                            'pendiente_envio_taller',
                                                            'en_transito_taller',
                                                            'en_reparacion',
                                                            'pendiente_envio_sede',
                                                            'en_transito_sede',
                                                        ]))
                                                    <div class="relative" x-data="{ open: false }">
                                                        <button @click="open = !open" @click.outside="open = false"
                                                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm flex items-center gap-1">
                                                            Acciones
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M19 9l-7 7-7-7" />
                                                            </svg>
                                                        </button>
                                                        <div x-show="open" x-transition
                                                            class="absolute right-0 mt-1 w-48 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg z-50 overflow-hidden">
                                                            <a href="{{ route('transfers.create', $equipo) }}"
                                                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                                                                Solicitar traspaso
                                                            </a>
                                                            @if ($equipo->estado === 'en_almacen')
                                                                <form action="{{ route('equipos.ponerEnUso', $equipo) }}"
                                                                    method="POST">
                                                                    @csrf @method('PATCH')
                                                                    <button type="submit"
                                                                        class="w-full text-left px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                                                                        Poner en uso
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            <a href="{{ route('incidencias.create', $equipo) }}"
                                                                class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                                                                Reportar incidencia
                                                            </a>
                                                        </div>
                                                    </div>
                                                @elseif(in_array($equipo->estado, [
                                                        'pendiente_revision',
                                                        'pendiente_envio_taller',
                                                        'en_transito_taller',
                                                        'en_reparacion',
                                                        'pendiente_envio_sede',
                                                        'en_transito_sede',
                                                    ]))
                                                    @php $incRef = $equipo->incidenciaAbierta ?? $equipo->ultimaIncidencia; @endphp
                                                    @if ($incRef)
                                                        <a href="{{ route('incidencias.show', $incRef) }}"
                                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl text-sm">
                                                            Ver incidencia
                                                        </a>
                                                    @else
                                                        <span
                                                            class="bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 px-4 py-2 rounded-xl text-sm">
                                                            En gestión técnica
                                                        </span>
                                                    @endif
                                                @endif
                                            @endrole
                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-500 dark:text-slate-400">No
                                        hay
                                        equipos registrados.</td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                    <div class="p-4 border-t border-slate-200 dark:border-slate-700">
                        {{ $equipos->withQueryString()->links() }}
                    </div>

                </div>

            </section>
        </div>
    </div>

</x-app-layout>
