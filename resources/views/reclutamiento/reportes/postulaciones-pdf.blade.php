<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Postulaciones</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #333;
            margin: 20px;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center; 
            border-bottom: 3px solid #7B241C;
            padding-bottom: 8px;
            margin-bottom: 15px;
            width: 100%;
        }
        .header img {
            max-width: 120px;
            height: auto;
            margin-right: 20px; 
        }
        .header-text {
            text-align: center;
        }
        .header-text .title {
            margin: 0;
            font-size: 20px;
            color: #7B241C;
            font-weight: bold;
        }
        .header-text .sub-title {
            margin: 4px 0 0;
            font-size: 11px;
            color: #A86C32;
        }
        
        .table-container {
            display: flex;
            justify-content: center;
            overflow-x: auto;
        }

        table {
            width: 95%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
            word-wrap: break-word;
        }

        th {
            background-color: #7B241C;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover td {
            background-color: #fceceb;
        }

        /* Ajuste de anchos específicos */
        th:nth-child(1) { width: 4%; }   /* ID */
        th:nth-child(2) { width: 15%; }  /* Postulante */
        th:nth-child(3) { width: 10%; }  /* DNI */
        th:nth-child(4) { width: 14%; }  /* Vacante */
        th:nth-child(5) { width: 10%; }  /* Estado */
        th:nth-child(6) { width: 12%; }  /* Fuente */
        th:nth-child(7) { width: 12%; }  /* Responsable */
        th:nth-child(8) { width: 10%; }  /* Fecha */
        th:nth-child(9) { width: 13%; }  /* Observaciones */

        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center; 
            font-size: 10px;
            color: #666;
            width: 100%;
        }

        @media screen and (max-width: 768px) {
            body {
                margin: 10px;
                font-size: 10px;
            }
            table {
                width: 100%;
            }
            th, td {
                padding: 4px 6px;
            }
            .header img {
                max-width: 90px;
            }
            .header-text .title {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    
    <div class="header">
        <img src="{{ public_path('img/logo.png') }}" alt="Logo Empresa Elías Capellán"> 
        <div class="header-text">
            <div class="title">REPORTE DE POSTULACIONES</div>
            <div class="sub-title">Generado Automáticamente por el Sistema</div>
        </div>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Postulante</th>
                    <th>DNI</th>
                    <th>Vacante</th>
                    <th>Estado</th>
                    <th>Fuente</th>
                    <th>Responsable</th>
                    <th>Fecha Postulación</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($postulaciones as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->postulante->nombre ?? '—' }} {{ $p->postulante->apellido ?? '' }}</td>
                        <td>{{ $p->postulante->dni ?? '—' }}</td>
                        <td>{{ $p->vacante->cargo ?? '—' }}</td>
                        <td>{{ $p->estadoPostulacion->nombre ?? '—' }}</td>
                        <td>{{ $p->fuente->nombre ?? '—' }}</td>
                        <td>{{ $p->usuarioRegistro->nombre ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->fecha_postulacion)->format('d/m/Y') }}</td>
                        <td>{{ $p->observaciones ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Elías Capellán ERP — Reporte generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>