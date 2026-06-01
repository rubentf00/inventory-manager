<x-app-layout>

    <div class="max-w-5xl mx-auto p-8">

        @if(session('success'))
            <div
                class="bg-green-100 dark:bg-green-900/40 border border-green-300 text-green-700 dark:text-green-300 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div
                class="bg-red-100 dark:bg-red-900/40 border border-red-300 text-red-700 dark:text-red-300 px-5 py-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-10">
            <h1 class="text-4xl font-bold text-slate-900 dark:text-white">Traspasos pendientes</h1>
            <p class="text-slate-600 dark:text-slate-400 mt-2">
                Solicitudes de traspaso que esperan aprobación.
            </p>
        </div>

        @if($transfers->isEmpty())
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl p-8 text-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                No hay traspasos pendientes.
            </div>
        @else
            <div class="space-y-6">
                @foreach($transfers as $transfer)
                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow border border-slate-200 dark:border-slate-700 p-6">

                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                            <div>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ $transfer->equipo->etiqueta ?? 'Equipo eliminado' }}
                                </p>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    Solicitado el {{ \Carbon\Carbon::parse($transfer->created_at)->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div class="flex gap-3">

                                <form action="{{ route('transfers.aprobar', $transfer) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl transition">
                                        Aprobar
                                    </button>
                                </form>

                                <form action="{{ route('transfers.rechazar', $transfer) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-xl transition">
                                        Rechazar
                                    </button>
                                </form>

                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-slate-700 dark:text-slate-300">
                            <div>
                                <span class="font-semibold">Desde:</span>
                                {{ $transfer->fromSede->nombre ?? ($transfer->fromUser->name ?? 'Almacén') }}
                            </div>
                            <div>
                                <span class="font-semibold">Hacia:</span>
                                {{ $transfer->toSede->nombre ?? ($transfer->toUser->name ?? 'Almacén') }}
                            </div>
                            <div>
                                <span class="font-semibold">Motivo:</span>
                                {{ $transfer->motivo }}
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>

</x-app-layout>