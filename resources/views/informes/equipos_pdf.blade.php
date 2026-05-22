<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informe de equipos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e5e7eb;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Informe de equipos</h1>
    <table>
        <thead>
            <tr>
                <th>Etiqueta</th>
                <th>Numero de serie</th>
                <th>Categoria</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Empleado</th>
                <th>Ubicacion</th>
                <th>Fecha compra</th>
                <th>Precio</th>
                <th>Garantia</th>
                </th>
            </tr>
        </thead>

        <tbody>
            @foreach($equipos as $equipo)
                        <tr>
                            <td>{{ $equipo->etiqueta }}</td>
                            <td>{{ $equipo->numero_serie }}</td>
                            <td>{{ $equipo->categoria }}</td>
                            <td>{{ $equipo->marca }}</td>
                            <td>{{ $equipo->modelo }}</td>
                            <td class="estado">{{ [
                                'en_uso' => 'En uso',
                                'en_almacen' => 'En almacén',
                                'en_reparacion' => 'En reparación',
                                'baja' => 'Dado de baja',
                                'en_transito' => 'En tránsito',
                            ][$equipo->estado] ?? $equipo->estado }}</td>
                            <td>{{ $equipo->empleado ? $equipo->empleado->name : 'En almacén' }}</td>
                            <td>{{ $equipo->ubicacion }}</td>
                            <td>{{ $equipo->fecha_compra }}</td>
                            <td>{{ $equipo->precio }}</td>
                            <td>{{ $equipo->garantia_meses }}</td>
                        </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>