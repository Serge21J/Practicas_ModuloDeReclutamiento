<!-- resources/views/reportes/inscritos-pdf.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Inscritos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 5px; text-align: left; }
        th { background-color: #eee; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Reporte de Inscritos</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Programa</th>
                <th>Mención</th>
                <th>Asesor Venta</th>
                <th>Asesor Postventa</th>
                <th>Periodo</th>
                <th>Estado PV</th>
                <th>Observación PV</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inscritos as $inscrito)
                <tr>
                    <td>{{ $inscrito->id }}</td>
                    <td>
                        {{ $inscrito->interesado->nombres ?? '' }}
                        {{ $inscrito->interesado->apellidos ?? '' }}
                    </td>
                    <td>{{ $inscrito->programa->nombre ?? '' }}</td>
                    <td>{{ $inscrito->mencion->nombre ?? '' }}</td>
                    <td>{{ $inscrito->asesorVenta->name ?? 'Sin asesor' }}</td>
                    <td>{{ $inscrito->asesorPostVenta->name ?? 'Sin asesor' }}</td>
                    <td>{{ $inscrito->periodo->periodo ?? '' }}</td>
                    <td>{{ $inscrito->pv_estado }}</td>
                    <td>{{ $inscrito->pv_observacion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
