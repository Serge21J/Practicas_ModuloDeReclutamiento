<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Postulaciones</title>
    <style>
        /* Estilos generales */
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            color: #333;
            margin: 30px;
        }

        /* Encabezado */
        .header {
            text-align: center;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #0d6efd;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #555;
        }

        /* Tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #0d6efd;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover td {
            background-color: #e9f3ff;
        }

        /* Pie de página */
        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Postulaciones</h1>
        <p>Generado el {{ now()->format('d/m/Y H:i') }}</p>
    </div>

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
                    <td>{{ \Carbon\Carbon::parse($p->fecha_postulacion)->format('d/m/Y') }}</td>
                    <td>{{ $p->observaciones ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Capellán ERP — Reporte generado automáticamente.
    </div>
</body>
</html>
