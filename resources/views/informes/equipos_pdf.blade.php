<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UT-8">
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

        th, td {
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
                <th>Categoría</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Empleado</th>
            </tr>
        </thead>

        <tbody>
            @foreach($equipos as $equipo)
            <tr>
                <td>{{ $equipo->etiqueta }}</td>
                <td>{{ $equipo->categoria }}</td>
                <td>{{ $equipo->marca }}</td>
                <td>{{ $equipo->modelo }}</td>
                <td>{{ $equipo->estado }}</td>
                <td>{{ $equipo->empleado->name ?? 'En almacén'}}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>