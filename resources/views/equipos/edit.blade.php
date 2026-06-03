<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-4xl mx-auto p-8 text-slate-900 dark:text-white">

            <div class="mb-10">

                <h1 class="text-4xl font-bold">Editar equipo</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">Modifica la información del equipo
                    {{ $equipo->etiqueta }}
                </p>

            </div>

            <form action="{{ route('equipos.update', $equipo) }}" method="POST" enctype="multipart/form-data"
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 space-y-5">

                @csrf
                @method('PUT')

                <div>

                    <label class="block font-semibold mb-2">Etiqueta interna</label>
                    <input type="text" name="etiqueta" required value="{{ old('etiqueta', $equipo->etiqueta) }}"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <div>

                    <label class="block font-semibold mb-2">Número de serie</label>
                    <input type="text" name="numero_serie" value="{{ old('numero_serie', $equipo->numero_serie) }}"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <div>
                    <label class="block font-semibold mb-2">Categoría</label>
                    <select name="categoria"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3"
                        required>
                        <option value="">Selecciona una categoría</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->nombre }}" {{ old('categoria', $equipo->categoria) == $categoria->nombre ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid md:grid-cols-2 gap-5">

                    <div>

                        <label class="block font-semibold mb-2">Marca</label>
                        <input type="text" name="marca" value="{{ old('marca', $equipo->marca) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">Modelo</label>
                        <input type="text" name="modelo" value="{{ old('modelo', $equipo->modelo) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    </div>

                </div>

                <div>

                    <label class="block font-semibold mb-2">Estado</label>

                    <select name="estado" required
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3">

                        <option value="en_almacen" @selected(old('estado', $equipo->estado) == 'en_almacen')>En almacén
                        </option>
                        <option value="en_uso" @selected(old('estado', $equipo->estado) == 'en_uso')>En uso</option>
                        <option value="en_reparacion" @selected(old('estado', $equipo->estado) == 'en_reparacion')>En
                            reparación</option>
                        <option value="baja" @selected(old('estado', $equipo->estado) == 'baja')>Baja</option>
                        <option value="en_transito" @selected(old('estado', $equipo->estado) == 'en_transito')>En tránsito
                        </option>

                    </select>

                </div>

                <div>
                    <label class="block font-semibold mb-2">Sede asignada</label>
                    <select name="sede_id" id="sede_id"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3">

                        <option value="">Sin asignar / En almacén</option>

                        @foreach($ubicaciones as $sede)
                            <option value="{{ $sede->id }}" {{ old('sede_id', $equipo->sede_id) == $sede->id ? 'selected' : '' }}>
                                {{ $sede->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid md:grid-cols-2 gap-5 mt-4">
                    <div>
                        <label class="block font-semibold mb-2">Ubicación</label>
                        <input type="text" name="ubicacion" id="ubicacion"
                            value="{{ old('ubicacion', $equipo->ubicacion) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">Departamento</label>
                        <input type="text" name="departamento" id="departamento"
                            value="{{ old('departamento', $equipo->departamento) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                </div>


                <div class="grid md:grid-cols-3 gap-5">

                    <div>

                        <label class="block font-semibold mb-2">Fecha compra</label>
                        <input type="date" name="fecha_compra" value="{{ old('fecha_compra', $equipo->fecha_compra) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">Precio</label>
                        <input type="number" step="0.01" name="precio" value="{{ old('precio', $equipo->precio) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">Garantía meses</label>
                        <input type="number" name="garantia_meses"
                            value="{{ old('garantia_meses', $equipo->garantia_meses) }}"
                            class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    </div>

                </div>

                <div>
                    <label class="block font-semibold mb-2">Observaciones</label>
                    <textarea name="observaciones"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 min-h-[120px] focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('observaciones', $equipo->observaciones) }}</textarea>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Foto del equipo</label>
                    <input type="file" name="foto" accept="image/*"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3">
                    <p class="text-slate-500 dark:text-slate-400 mt-2">Tamaño máximo de la imagen: 2048 KB</p>
                </div>

                <div class="flex gap-4">

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">Actualizar
                        equipo
                    </button>

                    <a href="{{ route('equipos.index', $equipo) }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>