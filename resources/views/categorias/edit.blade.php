<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-3xl mx-auto p-8 text-slate-900 dark:text-white">

            <div class="mb-10">
                <h1 class="text-4xl font-bold">Editar categoría</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Modifica los datos de la categoría {{ $categoria->nombre }}
                </p>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categorias.update', $categoria) }}" method="POST"
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 space-y-6">

                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold mb-2">Nombre</label>

                    <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Observaciones</label>

                    <textarea name="observaciones" rows="4"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('observaciones', $categoria->observaciones) }}</textarea>
                </div>

                <div class="flex gap-4">

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">
                        Actualizar categoría
                    </button>

                    <a href="{{ route('categorias.index') }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>