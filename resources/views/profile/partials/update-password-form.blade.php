<section>
    <header>
        <h2 class="text-lg font-medium text-slate-900 dark:text-white">
            Actualizar contraseña
        </h2>

        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
            Asegúrese de que su cuenta utilice una contraseña larga y aleatoria para mantenerla segura.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Contraseña actual"
                class="text-slate-700 dark:text-slate-300" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="mt-1 block w-full text-slate-900 dark:text-white bg-white dark:bg-slate-700 border-slate-300 dark:border-slate-600"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Nueva contraseña"
                class="text-slate-700 dark:text-slate-300" />
            <x-text-input id="update_password_password" name="password" type="password"
                class="mt-1 block w-full text-slate-900 dark:text-white bg-white dark:bg-slate-700 border-slate-300 dark:border-slate-600"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Confirmar contraseña"
                class="text-slate-700 dark:text-slate-300" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full text-slate-900 dark:text-white bg-white dark:bg-slate-700 border-slate-300 dark:border-slate-600"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-600 dark:text-slate-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>