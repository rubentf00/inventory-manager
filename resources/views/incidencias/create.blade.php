<x-app-layout>

    <div class="max-w-2xl mx-auto p-8 text-slate-900 dark:text-white">

        <div class="mb-8">
            <h1 class="text-3xl font-bold">Reportar incidencia</h1>
            <p class="text-slate-600 dark:text-slate-400 mt-1">
                Equipo: <span class="font-semibold">{{ $equipo->etiqueta }}</span>
                — {{ $equipo->marca ?? '' }} {{ $equipo->modelo ?? '' }}
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 dark:bg-red-900/40 border border-red-300 dark:border-red-600
                        text-red-700 dark:text-red-300 px-5 py-4 rounded-xl mb-6">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8">

            <form action="{{ route('incidencias.store', $equipo) }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block font-semibold mb-2 text-sm">
                        Tipo de incidencia <span class="text-red-500">*</span>
                    </label>
                    <select name="tipo" id="tipo" required
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700
                               text-slate-900 dark:text-white rounded-xl px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="">Selecciona el tipo de problema</option>
                        @foreach ($tipos as $valor => $etiqueta)
                            <option value="{{ $valor }}" {{ old('tipo') === $valor ? 'selected' : '' }}>
                                {{ $etiqueta }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="descripcion-wrap" class="{{ old('tipo') ? '' : 'hidden' }}">
                    <label class="block font-semibold mb-2 text-sm">
                        Descripción del problema <span class="text-red-500">*</span>
                    </label>
                    <textarea name="descripcion" id="descripcion" rows="5"
                        placeholder="Describe con detalle qué le pasa al equipo..."
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700
                               text-slate-900 dark:text-white rounded-xl px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('descripcion') }}</textarea>
                </div>

                <div class="flex gap-4 pt-2">
                    <button type="submit" id="btn-submit" {{ old('tipo') ? '' : 'disabled' }}
                        class="bg-orange-600 hover:bg-orange-700 disabled:opacity-50 disabled:cursor-not-allowed
                               text-white px-6 py-3 rounded-xl transition font-semibold">
                        Enviar incidencia
                    </button>
                    <a href="{{ route('equipos.show', $equipo) }}"
                        class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script>
        const tipoSelect   = document.getElementById('tipo');
        const descWrap     = document.getElementById('descripcion-wrap');
        const descTextarea = document.getElementById('descripcion');
        const btnSubmit    = document.getElementById('btn-submit');

        function actualizarVista() {
            if (tipoSelect.value) {
                descWrap.classList.remove('hidden');
                descTextarea.required = true;
                btnSubmit.disabled = false;
            } else {
                descWrap.classList.add('hidden');
                descTextarea.required = false;
                btnSubmit.disabled = true;
            }
        }

        tipoSelect.addEventListener('change', actualizarVista);
        actualizarVista();
    </script>

</x-app-layout>