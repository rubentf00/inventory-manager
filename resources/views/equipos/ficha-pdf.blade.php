<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ficha de equipo</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            color: #1e293b;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            width: 35%;
            background: #f1f5f9;
            text-align: left;
            padding: 12px;
            border: 1px solid #cbd5e1;
        }

        td {
            padding: 12px;
            border: 1px solid #cbd5e1;
        }

        .estado {
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            text-align: right;
            color: #64748b;
        }

        .historial-title {
            margin-top: 40px;
            margin-bottom: 15px;
            font-size: 22px;
            border-bottom 2px solid #cbd5e1;
            padding-bottom: 8px;
        }

        .historial-table {
            margin-top: 10px;
        }


        .historial-table thead {
            background: #f8fafc
        }

        .historial-table tbody tr:nth-clid(even) {
            background: #f8fafc;
        }

        .historial-table th {
            background: #f1f5f9;
        }

    </style>
</head>

<body>

    <h1>Ficha técnica del equipo</h1>

    <table>

        <th>Foto del equipo</th>
        <td>
            @if($equipo->foto)
                <img src="{{ public_path('storage/' . $equipo->foto) }}" style="width: 180px; height: auto">
            @endif
        </td>
        
        <tr>
            <th>Etiqueta interna</th>
            <td>{{ $equipo->etiqueta }}</td>
        </tr>

        <tr>
            <th>Número de serie</th>
            <td>{{ $equipo->numero_serie ?? '-' }}</td>
        </tr>

        <tr>
            <th>Categoría</th>
            <td>{{ $equipo->categoria ?? '-' }}</td>
        </tr>

        <tr>
            <th>Marca</th>
            <td>{{ $equipo->marca ?? '-' }}</td>
        </tr>

        <tr>
            <th>Modelo</th>
            <td>{{ $equipo->modelo ?? '-' }}</td>
        </tr>

        <tr>
            <th>Estado</th>
            <td class="estado">{{ [
                'en_uso' => 'En uso',
                'en_almacen' => 'En almacén',
                'en_reparacion' => 'En reparación',
                'baja' => 'Dado de baja',
             'en_transito' => 'En tránsito',
            ][$equipo->estado] ?? $equipo->estado }}</td>
        </tr>

        <tr>
            <th>Empleado asignado</th>
            <td>{{ $equipo->empleado->name ?? 'Sin asignar / En almacén' }}</td>
        </tr>

        <tr>
            <th>Ubicación</th>
            <td>{{ $equipo->ubicacion ?? '-' }}</td>
        </tr>

        <tr>
            <th>Departamento</th>
            <td>{{ $equipo->departamento ?? '-' }}</td>
        </tr>

        <tr>
            <th>Fecha de compra</th>
            <td>{{ $equipo->fecha_compra ?? '-' }}</td>
        </tr>

        <tr>
            <th>Precio</th>
            <td>
                {{ $equipo->precio ? number_format($equipo->precio, 2, ',', '.') . ' €' : '-' }}
            </td>
        </tr>

        <tr>
            <th>Garantía</th>
            <td>
                {{ $equipo->garantia_meses ? $equipo->garantia_meses . ' meses' : '-' }}
            </td>
        </tr>

        <tr>
            <th>Observaciones</th>
            <td>{{ $equipo->observaciones ?? '-' }}</td>
        </tr>

    </table>

    @if($equipo->transfers->count())
        <h2 class="historial-title">Historial de traspasos</h2>
        <table class="historial-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>De</th>
                    <th>A</th>
                    <th>Motivo</th>
                </tr>
            </thead>

            <tbody>
                @foreach($equipo->transfers as $transfer)
                    <tr>
                        <td> {{ \Carbon\Carbon::parse($transfer->fecha_traspaso)->format('d/m/Y') }}</td>
                        <td> {{ $transfer->fromUser->name ?? 'Almacén' }}</td>
                        <td> {{ $transfer->toUser->name ?? 'Almacén'}}</td>
                        <td> {{ $transfer->motivo ?? 'Sin especificar'}}</td>
                    </tr>
                @endforeach 
            </tbody
        </table>
    @endif

    <br><br><br><br>
    
    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }}
    </div>

</body>

</html>