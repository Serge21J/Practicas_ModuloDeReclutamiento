<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Interesados</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Reporte de Interesados</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>DNI</th>
                <th>Celular</th>
                <th>N° Referencia</th>
                <th>Programa</th>
                <th>Mención</th>
                <th>Periodo</th>
                <th>Sede</th>
                <th>Asesor Venta</th>
                <th>Fecha</th>
                <th>Leyenda</th>
                <th>Observación</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datos as $interesado)
                <tr>
                    <td>{{ $interesado->id }}</td>
                    <td>{{ $interesado->nombres }}</td>
                    <td>{{ $interesado->apellidos }}</td>
                    <td>{{ $interesado->dni }}</td>
                    <td>{{ $interesado->celular }}</td>
                    <td>{{ $interesado->nro_referencia ?? '-' }}</td>
                    <td>{{ optional($interesado->programa)->nombre ?? '-' }}</td>
                    <td>{{ optional($interesado->mencion)->nombre ?? '-' }}</td>
                    <td>{{ optional($interesado->periodo)->periodo ?? '-' }}</td>
                    <td>{{ $interesado->sede ?? '-' }}</td>
                    <td>{{ optional($interesado->asesorVenta)->name ?? '-' }}</td>
                    <td>{{ $interesado->fecha ? \Carbon\Carbon::parse($interesado->fecha)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $interesado->leyenda ?? '-' }}</td>
                    <td>{{ $interesado->observacion ?? '-' }}</td>
                    <td>{{ $interesado->estado ? 'Activo' : 'Inactivo' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
