<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Inventario</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 4px 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <h2>Reporte de Inventario</h2>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Cantidad</th>
                <th>Clasificación</th>
                <th>Descripción</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Serie</th>
                <th>Color</th>
                <th>Estado</th>
                <th>Área</th>
                <th>Piso</th>
                <th>Vida útil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventarios as $item)
                <tr>
                    <td>{{ $item->codigo }}</td>
                    <td>{{ $item->cantidad }}</td>
                    <td>{{ $item->clasificacion }}</td>
                    <td>{{ $item->descripcion }}</td>
                    <td>{{ $item->marca }}</td>
                    <td>{{ $item->modelo }}</td>
                    <td>{{ $item->serie }}</td>
                    <td>{{ $item->color }}</td>
                    <td>{{ $item->estado }}</td>
                    <td>{{ $item->area }}</td>
                    <td>{{ $item->piso }}</td>
                    <td>{{ $item->vida_util }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
