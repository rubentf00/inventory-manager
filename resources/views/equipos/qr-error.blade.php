<x-public-layout>
    <div class="max-w-lg mx-auto p-8 text-center">

        <div class="bg-red-100 dark:bg-red-900/40 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 px-6 py-8 rounded-2xl">
            <x-heroicon-o-exclamation-triangle class="w-12 h-12 mx-auto mb-4" />
            <h1 class="text-xl font-bold mb-2">Enlace no válido</h1>
            <p class="text-sm">{{ $mensaje }}</p> 
        </div>

    </div>
</x-public-layout>