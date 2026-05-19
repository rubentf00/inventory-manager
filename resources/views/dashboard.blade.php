<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h1 class="text-2xl font-bold mb-4">
                    Bienvenido, {{ auth()->user()->name }}
                </h1>

                @role('Administrador')
                    <p class="text-green-600 font-bold">Has entrado como Administrador.</p>
                @endrole

                @role('Tecnico')
                    <p class="text-blue-600 font-bold">Has entrado como Técnico.</p>
                @endrole

                @role('Empleado')
                    <p class="text-gray-600 font-bold">Has entrado como Empleado.</p>
                @endrole

            </div>
        </div>
    </div>
</x-app-layout>