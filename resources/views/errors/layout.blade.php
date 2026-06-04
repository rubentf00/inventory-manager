<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error {{ $code }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>

<body class="font-sans antialiased bg-slate-100 dark:bg-slate-900 min-h-screen flex items-center justify-center p-8">
    <div
        class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-12 max-w-lg w-full text-center">

        <span
            class="inline-flex items-center gap-1.5 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-xs font-medium px-3 py-1 rounded-full border border-red-100 dark:border-red-800 mb-6 mt-2">
            <x-heroicon-o-exclamation-triangle class="w-3.5 h-3.5" />
            Error {{ $code }}
        </span>

        <img src="{{ asset('images/errores/' . $imagen) }}" alt="Error {{ $code }}"
            class="{{ $imgClass ?? 'mx-auto mb-6 w-40 h-40 object-contain shrink-0' }}">

        <div class="text-7xl font-bold text-indigo-500 dark:text-indigo-400 tracking-tight leading-none mb-3">
            {{ $code }}
        </div>

        <h1 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
            {{ $title }}
        </h1>

        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-8">
            {{ $message }}
        </p>

        <a href="{{ url('/dashboard') }}"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition">
            <x-heroicon-o-arrow-left class="w-4 h-4" />
            Volver al inicio
        </a>

        <div class="border-t border-slate-100 dark:border-slate-700 mt-8 pt-6 mb-2">
            <p class="text-xs text-slate-400 dark:text-slate-500">
                ¿El problema persiste? Contacta con el administrador del sistema.
            </p>
        </div>

    </div>
</body>

</html>
