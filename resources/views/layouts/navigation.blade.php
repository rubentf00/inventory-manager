<nav x-data="{ open: false }"
    class="bg-white dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700 transition-colors relative z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <div class="flex h-16">

                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-white" />
                    </a>
                </div>

                {{-- Navigation Links --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex h-16 items-center">

                    {{-- EQUIPOS --}}
                    <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                        <button type="button" @click="openDropdown = !openDropdown"
                            @click.outside="openDropdown = false"
                            class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                            {{ request()->routeIs('equipos.*')
                                ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">

                            Equipos

                            <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                x-bind:class="openDropdown ? 'rotate-180' : ''" />
                        </button>

                        <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                            class="absolute mt-0 w-56 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                            <a href="{{ route('equipos.index') }}"
                                class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                Ver todos
                            </a>

                            @role('Administrador|Tecnico')
                                <a href="{{ route('equipos.create') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Crear equipo
                                </a>
                            @endrole
                        </div>
                    </div>

                    {{-- USUARIOS --}}
                    @role('Administrador')
                        <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown"
                                @click.outside="openDropdown = false"
                                class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                                {{ request()->routeIs('usuarios.*')
                                    ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                    : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">

                                Usuarios

                                <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                    x-bind:class="openDropdown ? 'rotate-180' : ''" />
                            </button>

                            <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                                class="absolute mt-0 w-56 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                                <a href="{{ route('usuarios.index') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Ver todos
                                </a>

                                <a href="{{ route('usuarios.create') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Crear usuario
                                </a>
                            </div>
                        </div>
                    @endrole

                    {{-- CATEGORÍAS --}}
                    @role('Administrador')
                        <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown"
                                @click.outside="openDropdown = false"
                                class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                                {{ request()->routeIs('categorias.*')
                                    ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                    : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">

                                Categorías

                                <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                    x-bind:class="openDropdown ? 'rotate-180' : ''" />
                            </button>

                            <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                                class="absolute mt-0 w-56 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                                <a href="{{ route('categorias.index') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Ver categorías
                                </a>

                                <a href="{{ route('categorias.create') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Crear categoría
                                </a>
                            </div>
                        </div>
                    @endrole

                    {{-- UBICACIONES --}}
                    @role('Administrador')
                        <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown"
                                @click.outside="openDropdown = false"
                                class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                                {{ request()->routeIs('sedes.*')
                                    ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                    : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">
                                Ubicaciones

                                <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                    x-bind:class="openDropdown ? 'rotate-180' : ''" />
                            </button>

                            <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                                class="absolute mt-0 w-56 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                                <a href="{{ route('sedes.index') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Ver todos
                                </a>

                                <a href="{{ route('sedes.create') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Crear ubicación
                                </a>
                            </div>
                        </div>
                    @endrole

                    {{-- DEPARTAMENTOS --}}
                    @role('Administrador')
                        <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown"
                                @click.outside="openDropdown = false"
                                class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                                {{ request()->routeIs('departamentos.*')
                                    ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                    : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">

                                Departamentos

                                <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                    x-bind:class="openDropdown ? 'rotate-180' : ''" />
                            </button>

                            <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                                class="absolute mt-0 w-60 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                                <a href="{{ route('departamentos.index') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Ver todos
                                </a>

                                <a href="{{ route('departamentos.create') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Crear departamento
                                </a>
                            </div>
                        </div>
                    @endrole

                    @role('Administrador|Sede')
                        <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown"
                                @click.outside="openDropdown = false"
                                class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                                {{ request()->routeIs('transfers.*')
                                    ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                    : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">

                                Traspasos
                                @if ($navTraspasosPendientes > 0)
                                    <span class="ml-1 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                        {{ $navTraspasosPendientes }}
                                    </span>
                                @endif

                                <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                    x-bind:class="openDropdown ? 'rotate-180' : ''" />
                            </button>

                            <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                                class="absolute mt-0 w-60 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                                <a href="{{ route('transfers.pendientes') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Ver todos
                                </a>

                                <a href="{{ route('transfers.historial.general') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Historial de traspasos
                                </a>
                            </div>
                        </div>
                    @endrole

                    @role('Administrador|Tecnico|Sede')
                        <div class="relative h-16 flex items-center" x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown"
                                @click.outside="openDropdown = false"
                                class="h-16 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition
                                {{ request()->routeIs('incidencias.*')
                                    ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                    : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' }}">

                                Incidencias
                                @if ($navIncidenciasPendientes > 0)
                                    <span class="ml-1 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                        {{ $navIncidenciasPendientes }}
                                    </span>
                                @endif

                                <x-heroicon-o-chevron-down class="w-4 h-4 ml-1 transition-transform"
                                    x-bind:class="openDropdown ? 'rotate-180' : ''" />
                            </button>

                            <div x-cloak x-show="openDropdown" x-transition style="top: 100%; left: 0;"
                                class="absolute mt-0 w-64 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-b-xl shadow-xl z-[9999] overflow-hidden">

                                <a href="{{ route('incidencias.index') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Ver todos
                                </a>

                                <a href="{{ route('incidencias.historial') }}"
                                    class="block px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    Historial de incidencias
                                </a>
                            </div>
                        </div>
                    @endrole

                </div>

            </div>

            {{-- Right Section --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                {{-- Toggle Dark Mode --}}
                <button type="button" x-data="{
                    dark: document.documentElement.classList.contains('dark'),
                    ready: false
                }" x-init="$nextTick(() => ready = true)"
                    x-on:click="
                        dark = !dark;
                        if (dark) {
                            document.documentElement.classList.add('dark');
                            localStorage.theme = 'dark';
                        } else {
                            document.documentElement.classList.remove('dark');
                            localStorage.theme = 'light';
                        }
                    "
                    x-bind:class="[
                        dark ? 'bg-[#07384a] border-[#0b4b60]' : 'bg-[#fff0b8] border-[#ffe08a]',
                        ready ? 'transition-all duration-300 ease-in-out' : ''
                    ]"
                    class="w-9 h-9 rounded-full border shadow flex items-center justify-center overflow-hidden">

                    <template x-if="!dark">
                        <x-heroicon-o-sun class="w-5 h-5 text-yellow-500" />
                    </template>

                    <template x-if="dark">
                        <x-heroicon-o-moon class="w-5 h-5 text-sky-300" />
                    </template>

                </button>

                {{-- Settings Dropdown --}}
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-slate-300 bg-white dark:bg-slate-800 hover:text-gray-700 dark:hover:text-white focus:outline-none transition ease-in-out duration-150">

                            <div class="flex items-center gap-3">

                                @auth
                                    @if (Auth::user()->foto)
                                        <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                                            class="w-9 h-9 rounded-full object-cover border-2 border-slate-200 dark:border-slate-700">
                                    @else
                                        <div
                                            class="w-9 h-9 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                @endauth

                                <span>{{ Auth::user()?->name }}</span>

                            </div>

                            <div class="ms-1">

                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">

                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />

                                </svg>

                            </div>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                this.closest('form').submit();">
                                Cerrar sesión
                            </x-dropdown-link>
                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-slate-300 hover:text-gray-500 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-slate-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-slate-700 focus:text-gray-500 dark:focus:text-white transition duration-150 ease-in-out">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>

    {{-- Responsive Navigation Menu --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                Equipos
            </div>

            <x-responsive-nav-link :href="route('equipos.index')" :active="request()->routeIs('equipos.index') ||
                request()->routeIs('equipos.show') ||
                request()->routeIs('equipos.edit')">
                Equipos
            </x-responsive-nav-link>

            @role('Administrador|Tecnico')
                <x-responsive-nav-link :href="route('equipos.create')" :active="request()->routeIs('equipos.create')">
                    Crear equipo
                </x-responsive-nav-link>
            @endrole

            @role('Administrador')
                <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                    Usuarios
                </div>

                <x-responsive-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.index') ||
                    request()->routeIs('usuarios.show') ||
                    request()->routeIs('usuarios.edit')">
                    Usuarios
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('usuarios.create')" :active="request()->routeIs('usuarios.create')">
                    Crear usuario
                </x-responsive-nav-link>

                <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                    Categorías
                </div>

                <x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.index') ||
                    request()->routeIs('categorias.show') ||
                    request()->routeIs('categorias.edit')">
                    Categorías
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('categorias.create')" :active="request()->routeIs('categorias.create')">
                    Crear categoría
                </x-responsive-nav-link>

                <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                    Ubicaciones
                </div>

                <x-responsive-nav-link :href="route('sedes.index')" :active="request()->routeIs('sedes.index') ||
                    request()->routeIs('sedes.show') ||
                    request()->routeIs('sedes.edit')">
                    Ubicaciones
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('sedes.create')" :active="request()->routeIs('sedes.create')">
                    Crear ubicación
                </x-responsive-nav-link>

                <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                    Departamentos
                </div>

                <x-responsive-nav-link :href="route('departamentos.index')" :active="request()->routeIs('departamentos.index') ||
                    request()->routeIs('departamentos.show') ||
                    request()->routeIs('departamentos.edit')">
                    Departamentos
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('departamentos.create')" :active="request()->routeIs('departamentos.create')">
                    Crear departamento
                </x-responsive-nav-link>
            @endrole

            @role('Administrador|Sede')
                <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                    Traspasos
                </div>

                <x-responsive-nav-link :href="route('transfers.pendientes')" :active="request()->routeIs('transfers.pendientes')">
                    Traspasos
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('transfers.historial.general')" :active="request()->routeIs('transfers.historial.general')">
                    Historial de traspasos
                </x-responsive-nav-link>
            @endrole

            @role('Administrador|Tecnico|Sede')
                <div class="px-4 pt-4 pb-1 text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                    Incidencias
                </div>

                <x-responsive-nav-link :href="route('incidencias.index')" :active="request()->routeIs('incidencias.index') || request()->routeIs('incidencias.show')">
                    Incidencias
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('incidencias.historial')" :active="request()->routeIs('incidencias.historial')">
                    Historial de incidencias
                </x-responsive-nav-link>
            @endrole

        </div>

        {{-- Responsive Settings Options --}}
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-slate-700">

            <div class="px-4">

                @auth
                    <div class="font-medium text-base text-gray-800 dark:text-white">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="font-medium text-sm text-gray-500 dark:text-slate-400">
                        {{ Auth::user()->email }}
                    </div>
                @endauth

            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    Perfil
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                        this.closest('form').submit();">
                        Cerrar sesión
                    </x-responsive-nav-link>
                </form>

            </div>

        </div>

    </div>

</nav>
