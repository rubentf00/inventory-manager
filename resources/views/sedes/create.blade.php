<x-app-layout>
    <div class="max-w-3xl mx-auto p-8">

        <div class="mb-10">
            <h1 class="text-4xl font-bold">Nueva ubicación</h1>
            <p class="text-slate-600 mt-2">Registra una nueva ubicación</p>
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

        <form action="{{ route('sedes.store') }}" method="POST" class="bg-white rounded-2xl shadow-lg border border-slate-200 p-8 space-y-6">
            @csrf

            <div>
                <label class="block font-semibold mb-2">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Dirección</label>
                <input type="text" name="direccion" value="{{ old('direccion') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div>
                <label class="block font-semibold mb-2">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div>
                <label class="block font-semibold mb-2">Observaciones</label>
                <textarea name="observaciones" rows="4" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('observaciones') }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">Guardar ubicación</button>
                <a href="{{ route('sedes.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl transition">Cancelar</a>
            </div>
        </form>

    </div>

</x-app-layout>