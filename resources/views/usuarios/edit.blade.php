<x-app-layout>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-900">

        <div class="max-w-3xl mx-auto p-8 text-slate-900 dark:text-white">

            <div class="mb-10">
                <h1 class="text-4xl font-bold">Editar usuario</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-2">
                    Modifica los datos y/o rol de {{ $usuario->name }}
                </p>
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

            <form action="{{ route('usuarios.update', $usuario) }}" method="POST" enctype="multipart/form-data"
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-8 space-y-6">

                @csrf
                @method('PUT')



                <div>
                    <label class="block font-semibold mb-2">Nombre</label>

                    <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Correo electrónico</label>

                    <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Contraseña</label>

                    <input type="password" name="password" value="{{ old('password') }}"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                        Deja este campo vacío para mantener la contraseña actual
                    </p>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Rol</label>

                    <select name="rol" required
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                        @foreach($roles as $rol)
                            <option value="{{ $rol }}" @selected($usuario->hasRole($rol))>
                                {{ $rol }}
                            </option>
                        @endforeach

                    </select>
                </div>



                <div>
                    <label class="block font-semibold mb-2">Ubicación</label>

                    <select name="ubicacion"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                        <option value="">Selecciona una ubicación</option>

                        @foreach($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->nombre }}" @selected(old('ubicacion', $usuario->ubicacion) == $ubicacion->nombre)>
                                {{ $ubicacion->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Departamento</label>

                    <select name="departamento"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                        <option value="">Selecciona un departamento</option>

                        @foreach($departamentos as $departamento)
                            <option value="{{ $departamento->nombre }}" @selected(old('departamento', $usuario->departamento) == $departamento->nombre)>
                                {{ $departamento->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Foto de perfil</label>

                    @if($usuario->foto)

                        <img src="{{ asset('storage/' . $usuario->foto) }}"
                            class="w-24 h-24 rounded-full object-cover mb-4 border-4 border-slate-200 dark:border-slate-700">

                    @endif

                    <input type="file" name="foto" accept="image/*"
                        class="w-full border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl px-4 py-3">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                        JPG o PNG · máximo 2 MB
                    </p>
                </div>

                <div class="flex gap-4">

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl transition">
                        Actualizar usuario
                    </button>

                    <a href="{{ route('usuarios.index') }}"
                        class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>