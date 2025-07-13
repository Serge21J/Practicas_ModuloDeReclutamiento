<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Data Interna</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Reporte de Data Interna</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Celular</th>
                <th>N° Referencia</th>
                <th>Programa</th>
                <th>Mención</th>
                <th>Periodo</th>
                <th>Asesor Venta</th>
                <th>Sede</th>
                <th>Fecha Recepción</th>
                <th>Leyenda</th>
                <th>Observación</th>
                <th>Origen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datos as $registro)
                <tr>
                    <td>{{ $registro->id }}</td>
                    <td>{{ $registro->nombres }}</td>
                    <td>{{ $registro->celular }}</td>
                    <td>{{ $registro->nro_referencia ?? '-' }}</td>
                    <td>{{ $registro->programa->nombre ?? '-' }}</td>
                    <td>{{ $registro->mencion->nombre ?? '-' }}</td>
                    <td>{{ $registro->periodo->periodo ?? '-' }}</td>
                    <td>{{ $registro->asesorVenta->name ?? '-' }}</td>
                    <td>{{ $registro->sede ?? '-' }}</td>
                    <td>{{ optional($registro->fecha_recepcion)->format('d/m/Y H:i') }}</td>
                    <td>{{ $registro->leyenda ?? '-' }}</td>
                    <td>{{ $registro->observacion ?? '-' }}</td>
                    <td>{{ $registro->origen ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
