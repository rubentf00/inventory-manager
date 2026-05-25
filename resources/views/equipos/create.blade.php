<x-app-layout>

    <div class="max-w-4xl mx-auto p-8">

        <div class="mb-10">
            <h1 class="text-4xl font-bold">Crear equipo</h1>
            <p class="text-slate-600 mt-2">Registra un nuevo equipo en el inventario</p>
        </div>



        <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-2xl shadow-lh border border-slate-200 p-8 space-y-5">

            @csrf

            <div>
                <label class="block font-semibold mb-2">Etiqueta interna</label>
                <input type="text" name="etiqueta" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div>
                <label class="block font-semibold mb-2">Número de serie</label>
                <input type="text" name="numero_serie"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div>
                <label class="block font-semibold mb-2">Categoría</label>
                <select name="categoria" class="w-full border rounded-xl px-4 py-3" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->nombre }}" {{ old('categoria') == $categoria->nombre ? 'selected' : '' }}>{{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block font-semibold mb-2">Marca</label>
                    <input type="text" name="marca"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Modelo</label>
                    <input type="text" name="modelo"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-2">Estado</label>
                <select name="estado" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="en_almacen">En almacén</option>
                    <option value="en_uso">En uso</option>
                    <option value="en_reparacion">En reparación</option>
                    <option value="baja">Baja</option>
                    <option value="en_transito">En tránsito</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-2">Empleado asignado</label>

                <select name="empleado_id" id="empleado_id"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    <option value="">Sin asignar / En almacén</option>

                    @foreach($empleados as $empleado)
                        <option value="{{ $empleado->id }}" data-ubicacion="{{ $empleado->ubicacion }}"
                            data-departamento="{{ $empleado->departamento }}">{{ $empleado->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-5 mt-4">
                <div>
                    <label class="block font-semibold mb-2">Ubicación</label>
                    <input type="text" name="ubicacion" id="ubicacion" value="{{ old('ubicacion') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Departamento</label>
                    <input type="text" name="departamento" id="departamento" value="{{ old('departamento') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-5">
                <div>
                    <label class="block font-semibold mb-2">Fecha compra</label>
                    <input type="date" name="fecha_compra"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Precio</label>
                    <input type="number" step="0.01" name="precio"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Garantía meses</label>
                    <input type="number" name="garantia_meses"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-2">Observaciones</label>
                <textarea name="observaciones"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 min-h-[120px] focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
            </div>

            <div>
                <label class="block font-semibold mb-2">Foto del equipo</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3">
                <p>Tamaño máximo de la imagen: 2048 KB</p>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">Guardar equipo
                </button>
                <a href="{{ route('equipos.index') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl transition">Volver</a>
            </div>

        </form>

    </div>
    
    <script>
        const empleadoSelect = document.getElementById('empleado_id');
        const ubicacionInput = document.getElementById('ubicacion');
        const departamentoInput = document.getElementById('departamento');

        empleadoSelect.addEventListener('change', function () {
            const opcion = this.options[this.selectedIndex];

            ubicacionInput.value = opcion.dataset.ubicacion || '';
            departamentoInput.value = opcion.dataset.departamento || '';
        });
    </script>
    

</x-app-layout>