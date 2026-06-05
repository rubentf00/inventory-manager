<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llegada confirmada</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 1.25rem;
            padding: 2.5rem 2rem;
            text-align: center;
            max-width: 420px;
            width: 100%;
        }

        .icon {
            width: 64px;
            height: 64px;
            background: #166534;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .icon svg {
            width: 36px;
            height: 36px;
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 0.5rem;
        }

        .equipo {
            font-size: 0.95rem;
            color: #94a3b8;
            margin-bottom: 0.25rem;
        }

        .etiqueta {
            font-weight: 600;
            color: #e2e8f0;
        }

        .badge {
            display: inline-block;
            margin-top: 1rem;
            background: #14532d;
            border: 1px solid #166534;
            color: #4ade80;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 0.9rem;
            border-radius: 9999px;
        }

        .note {
            margin-top: 1.5rem;
            font-size: 0.82rem;
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="icon">
            <svg fill="none" stroke="#4ade80" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
        </div>
        <h1>¡Llegada confirmada!</h1>
        <p class="equipo">Equipo: <span class="etiqueta">{{ $equipo->etiqueta }}</span></p>
        @if ($equipo->nombre)
            <p class="equipo">{{ $equipo->nombre }}</p>
        @endif
        <span class="badge">✓ Traspaso completado</span>
        <p class="note">Ya puedes cerrar esta ventana.</p>
        <p class="note">Recarga esta página para ver los cambios.</p>
    </div>
</body>

</html>
