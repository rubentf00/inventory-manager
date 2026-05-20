<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                Panel principal
            </h2>

            <span class="text-sm text-gray-500">
                Bienvenido, {{ auth()->user()->name }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @role('Administrador')
                @include('dashboard.admin')
            @endrole

            @role('Tecnico')
                @include('dashboard.tecnico')
            @endrole

            @role('Empleado')
                @include('dashboard.empleado')
            @endrole

        </div>
    </div>
</x-app-layout>