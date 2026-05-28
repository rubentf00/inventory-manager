<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-3xl mx-auto p-8">

            <div class="mb-10">

                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">
                    Editar departamento
                </h1>

                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Modifica los datos del departamento {{ $departamento->nombre }}
                </p>

            </div>

            @if ($errors->any())

                <div
                    class="bg-red-100 dark:bg-red-900/40 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl mb-6">

                    <ul class="list-disc ml-5">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('departamentos.update', $departamento) }}" method="POST"
                class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-slate-200 dark:border-slate-700 p-8">

                @csrf
                @method('PUT')

                <div class="mb-6">

                    <label class="block font-semibold mb-2 text-slate-900 dark:text-white">
                        Nombre
                    </label>

                    <input type="text" name="nombre" value="{{ old('nombre', $departamento->nombre) }}" required
                        class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <div class="mb-6">

                    <label class="block font-semibold mb-2 text-slate-900 dark:text-white">
                        Observaciones
                    </label>

                    <textarea name="observaciones" rows="4"
                        class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('observaciones', $departamento->observaciones) }}</textarea>

                </div>

                <div class="flex gap-4">

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">
                        Actualizar
                    </button>

                    <a href="{{ route('departamentos.index') }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>