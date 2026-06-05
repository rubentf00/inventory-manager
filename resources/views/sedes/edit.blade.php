<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-3xl mx-auto p-8">

            <div class="mb-10">
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">
                    Editar ubicación
                </h1>

                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Modifica los datos de la ubicación {{ $sede->nombre }}
                </p>
            </div>

            @if ($errors->any())
                <div
                    class="bg-red-100 dark:bg-red-900/40 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 px-5 py-4 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sedes.update', $sede) }}" method="POST"
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 space-y-6">

                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold mb-2 text-slate-900 dark:text-white">
                        Nombre
                    </label>

                    <input type="text" name="nombre" value="{{ old('nombre', $sede->nombre) }}" required
                        class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2 text-slate-900 dark:text-white">
                        Teléfono
                    </label>

                    <input type="text" name="telefono" value="{{ old('telefono', $sede->telefono) }}"
                        class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2 text-slate-900 dark:text-white">
                        Dirección
                    </label>

                    <input type="text" name="direccion" value="{{ old('direccion', $sede->direccion) }}"
                        class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2 text-slate-900 dark:text-white">
                        Observaciones
                    </label>

                    <textarea name="observaciones" rows="4"
                        class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('observaciones', $sede->observaciones) }}</textarea>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="es_tecnica" id="es_tecnica" value="1"
                        {{ old('es_tecnica', $sede->es_tecnica) ? 'checked' : '' }}
                        class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-orange-500 focus:ring-orange-500">
                    <label for="es_tecnica" class="font-semibold text-slate-900 dark:text-white">
                        Es sede técnica
                    </label>
                </div>

                <div class="flex gap-4">

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">
                        Actualizar sede
                    </button>

                    <a href="{{ route('sedes.index') }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
