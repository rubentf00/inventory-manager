<section>
    <header>
        <h2 class="text-lg font-medium text-slate-900 dark:text-white">
            Foto de perfil
        </h2>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
            Sube una foto para personalizar tu perfil.
        </p>
    </header>

    <div class="mt-6">
        @if(auth()->user()->foto)
            <div class="rounded-full overflow-hidden border-4 border-slate-200 dark:border-slate-700 shadow-lg"
                style="width: 140px; height: 140px; min-width: 140px; min-height: 140px;">
                <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="{{ auth()->user()->name }}"
                    style="width: 140px; height: 140px; object-fit: cover; object-position: center; display: block;">
            </div>
        @else
            <div class="rounded-full bg-orange-500 text-white flex items-center justify-center text-3xl font-bold shadow-lg"
                style="width: 140px; height: 140px; min-width: 140px; min-height: 140px;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('profile.foto') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf

        <div>
            <label for="foto" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                Seleccionar imagen
            </label>
            <input type="file" id="foto" name="foto" accept="image/*" class="w-full text-sm text-slate-700 dark:text-slate-300
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-xl file:border-0
                       file:bg-orange-500 file:text-white file:font-semibold
                       file:cursor-pointer hover:file:bg-orange-600
                       bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600
                       rounded-xl px-3 py-2">

            @error('foto')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>GUARDAR</x-primary-button>

            @if(session('status') === 'foto-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-600 dark:text-slate-400">
                    Foto actualizada correctamente.
                </p>
            @endif
        </div>
    </form>
</section>