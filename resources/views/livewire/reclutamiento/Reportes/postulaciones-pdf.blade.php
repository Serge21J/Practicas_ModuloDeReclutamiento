<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Postulaciones</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte de Postulaciones</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Postulante</th>
                <th>Vacante</th>
                <th>Estado</th>
                <th>Fuente</th>
                <th>Fecha Postulación</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($postulaciones as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->postulante->nombre ?? '—' }}</td>
                    <td>{{ $p->vacante->cargo ?? '—' }}</td>
                    <td>{{ $p->estadoPostulacion->nombre ?? '—' }}</td>
                    <td>{{ $p->fuente->nombre ?? '—' }}</td>
                    <td>{{ $p->fecha_postulacion }}</td>
                    <td>{{ $p->observaciones }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
