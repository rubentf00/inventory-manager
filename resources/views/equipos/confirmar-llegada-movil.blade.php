<x-app-layout>
    <div class="max-w-lg mx-auto p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Confirmar llegada</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">
                Equipo: <span class="font-semibold text-slate-700 dark:text-white">{{ $equipo->etiqueta }}</span>
            </p>
        </div>

        <div id="error-msg"
            class="hidden bg-red-100 dark:bg-red-900/40 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl text-sm mb-4">
            El QR escaneado no coincide con el equipo esperado.
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow border border-slate-200 dark:border-slate-700 p-4 mb-4">

            <div class="flex justify-center mb-3">
                <x-heroicon-o-qr-code class="w-10 h-10 text-green-600 dark:text-green-400" />
            </div>

            <p class="text-sm text-slate-500 dark:text-slate-400 mb-3 text-center">
                Apunta la cámara al código QR del equipo físico
            </p>

            <div id="qr-reader" class="w-full rounded-xl overflow-hidden"></div>

            <p id="qr-estado" class="text-xs text-center text-slate-400 mt-3">
                Iniciando cámara...
            </p>
        </div>

        <form id="form-confirmar" action="{{ route('equipos.confirmarLlegada', $equipo) }}" method="POST"
            class="hidden">
            @csrf
            @method('PATCH')
            <input type="hidden" name="qr_escaneado" id="qr-escaneado-input">
        </form>

    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const QR_ESPERADO = "{{ route('equipos.show', $equipo) }}";
        const normalizar = url => url.replace(/\/$/, '').replace(/^http:/, 'https:');

        const scanner = new Html5Qrcode("qr-reader");

        scanner.start({
                facingMode: "environment"
            }, {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            },
            (decoded) => {
                if (normalizar(decoded) === normalizar(QR_ESPERADO)) {
                    document.getElementById('qr-estado').textContent = 'QR correcto. Confirmando...';
                    document.getElementById('qr-estado').classList.add('text-green-600');
                    document.getElementById('error-msg').classList.add('hidden');
                    scanner.stop().then(() => {
                        document.getElementById('qr-escaneado-input').value = decoded;
                        document.getElementById('form-confirmar').submit();
                    });
                } else {
                    document.getElementById('error-msg').classList.remove('hidden');
                }
            },
            () => {} // errores de frame, ignorar
        ).catch(err => {
            document.getElementById('qr-estado').textContent = 'No se pudo acceder a la cámara: ' + err;
        });
    </script>

</x-app-layout>
