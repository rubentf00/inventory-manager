<x-app-layout>

    <div>

        <div class="max-w-3xl mx-auto p-8 text-slate-900 dark:text-white">

            <div class="mb-10">
                <h1 class="text-4xl font-bold">
                    @role('Sede')
                        Solicitar traspaso
                    @else
                        Traspasar equipo
                    @endrole
                </h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    @role('Sede')
                        Tu solicitud quedará pendiente de aprobación por el técnico o administrador.
                    @else
                        El traspaso se ejecutará de forma inmediata.
                    @endrole
                </p>
            </div>

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8">

                <div class="mb-8">
                    <h2 class="text-xl font-bold mb-4 text-slate-900 dark:text-white">
                        Información actual
                    </h2>
                    <div class="grid grid-cols-2 gap-4 text-sm text-slate-700 dark:text-slate-300">
                        <div>
                            <span class="font-semibold">Etiqueta:</span>
                            {{ $equipo->etiqueta }}
                        </div>
                        <div>
                            <span class="font-semibold">Categoría:</span>
                            {{ $equipo->categoria }}
                        </div>
                        <div>
                            <span class="font-semibold">Marca:</span>
                            {{ $equipo->marca ?? 'Sin indicar' }}
                        </div>
                        <div>
                            <span class="font-semibold">Modelo:</span>
                            {{ $equipo->modelo ?? 'Sin indicar' }}
                        </div>
                        <div>
                            <span class="font-semibold">Sede actual:</span>
                            {{ $equipo->sede->nombre ?? 'Sin asignar' }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('transfers.store', $equipo) }}" method="POST" class="space-y-6">

                    @csrf

                    <div>
                        <label class="block font-semibold mb-2">
                            Destino del traspaso
                        </label>

                        <select name="to_sede_id" id="to_sede_id" required
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">

                            <option value="">Selecciona una sede destino</option>

                            @foreach ($sedesDestino as $sede)
                                <option value="{{ $sede->id }}">
                                    {{ $sede->nombre }}{{ $sede->es_tecnica ? ' ⭐' : '' }}
                                </option>
                            @endforeach

                        </select>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Las sedes marcadas con ⭐ son de servicio técnico.
                        </p>
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">
                            Motivo del traspaso
                        </label>
                        <textarea name="motivo" required
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 min-h-[120px] focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl transition">
                            @role('Sede')
                                Enviar solicitud
                            @else
                                Confirmar traspaso
                            @endrole
                        </button>
                        <a href="{{ route('equipos.show', $equipo) }}"
                            class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white px-6 py-3 rounded-xl transition">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
