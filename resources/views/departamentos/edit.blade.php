<x-app-layout>
    <div class="max-w-3xl mx-auto py-10">

        <div class="bg.white shadow-xl rounded-2xl p-8">
            <h1 class="text-3xl font-bold mb-8">Editar departamento</h1>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('departamentos.update', $departamento) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block font-semibold mb-2">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $departamento->nombre) }}"
                        class="w-full border rounded-xl px-4 py-3" required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">Observaciones</label>
                    <textarea name="observaciones" rows="4"
                        class="w-full border rounded-xl px-4 py-3">{{ old('observaciones', $departamento->observaciones) }}</textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl">Actualizar</button>
                    <a href="{{ route('departamentos.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl">Cancelar</a>
                </div>

            </form>

        </div>

    </div>
</x-app-layout>