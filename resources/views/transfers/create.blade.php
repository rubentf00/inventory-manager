<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-3xl mx-auto p-8 text-slate-900 dark:text-white">

            <div class="mb-10">
                <h1 class="text-4xl font-bold">Traspasar equipo</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Gestiona la asignación del equipo {{ $equipo->etiqueta }}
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
                            <span class="font-semibold">Empleado actual:</span>
                            {{ $equipo->empleado->name ?? 'En almacén' }}
                        </div>

                    </div>

                </div>

                <form action="{{ route('transfers.store', $equipo) }}" method="POST" class="space-y-6">

                    @csrf

                    <div>
                        <label class="block font-semibold mb-2">
                            Nuevo empleado
                        </label>

                        <select name="to_user_id"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">

                            <option value="">
                                Devolver al almacén
                            </option>

                            @foreach($empleados as $empleado)
                                <option value="{{ $empleado->id }}">
                                    {{ $empleado->name }}
                                </option>
                            @endforeach

                        </select>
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
                            Confirmar traspaso
                        </button>

                        <a href="{{ route('equipos.index') }}"
                            class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                            Cancelar
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>