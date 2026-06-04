<nav x-data="{ open: false }"
    class="bg-white dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700 transition-colors">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-white" />
                    </a>

                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('equipos.index')" :active="request()->routeIs('equipos.*')">
                        Equipos
                    </x-nav-link>

                    @role('Administrador')
                        <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')">
                            Usuarios
                        </x-nav-link>

                        <x-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
                            Categorías
                        </x-nav-link>

                        <x-nav-link :href="route('sedes.index')" :active="request()->routeIs('sedes.*')">
                            Ubicaciones
                        </x-nav-link>

                        <x-nav-link :href="route('departamentos.index')" :active="request()->routeIs('departamentos.*')">
                            Departamentos
                        </x-nav-link>
                    @endrole

                    @role('Administrador|Tecnico|Sede')
                        <x-nav-link :href="route('transfers.pendientes')" :active="request()->routeIs('transfers.pendientes')">
                            Traspasos
                        </x-nav-link>

                        <x-nav-link :href="route('transfers.historial.general')" :active="request()->routeIs('transfers.historial.general')">
                            Historial
                        </x-nav-link>
                    @endrole



                </div>

            </div>

            <!-- Right Section -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                <!-- Toggle Dark Mode -->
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

                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-slate-300 bg-white dark:bg-slate-800 hover:text-gray-700 dark:hover:text-white focus:outline-none transition ease-in-out duration-150">

                            <div class="flex items-center gap-3">

                                @if (Auth::user()->foto)
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                                        class="w-9 h-9 rounded-full object-cover border-2 border-slate-200 dark:border-slate-700">
                                @else
                                    <div
                                        class="w-9 h-9 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif

                                <span>{{ Auth::user()->name }}</span>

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

                        <!-- Authentication -->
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

            <!-- Hamburger -->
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

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            @role('Administrador|Tecnico|Sede')
                <x-responsive-nav-link :href="route('transfers.pendientes')" :active="request()->routeIs('transfers.pendientes')">
                    Traspasos
                </x-responsive-nav-link>
            @endrole

            @role('Administrador|Tecnico|Sede')
                <x-responsive-nav-link :href="route('transfers.historial.general')" :active="request()->routeIs('transfers.historial.general')">
                    Historial
                </x-responsive-nav-link>
            @endrole

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">

                Dashboard

            </x-responsive-nav-link>

        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-slate-700">

            <div class="px-4">

                <div class="font-medium text-base text-gray-800 dark:text-white">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-500 dark:text-slate-400">
                    {{ Auth::user()->email }}
                </div>

            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    Perfil
                </x-responsive-nav-link>

                <!-- Authentication -->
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
