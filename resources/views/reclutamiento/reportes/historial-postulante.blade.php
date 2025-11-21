<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial del Postulante</title>
    <style>
        :root {
            --primary-color: #7B241C;
            --secondary-color: #E9ECEF;
            --accent-color: #A86C32;
        }
        
        body {
            font-family: "DejaVu Sans", sans-serif; 
            font-size: 11.5px;
            color: #333;
            margin: 30px;
            line-height: 1.4;
        }

        h1 {
            color: var(--primary-color);
            font-size: 24px;
            margin-bottom: 0;
        }

        h2 {
            color: var(--primary-color);
            font-size: 16px;
            margin-top: 25px;
            margin-bottom: 10px;
            border-bottom: 2px solid var(--primary-color); 
            padding-bottom: 3px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 4px solid var(--primary-color);
            padding-bottom: 15px;
            margin-bottom: 25px;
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
            font-size: 24px;
            color: var(--primary-color);
            font-weight: bold;
        }

        .header-text .sub-title {
            font-size: 11px;
            color: var(--accent-color); 
            margin: 5px 0 0 0;
        }

        .header h1, .header p {
            display: none;
        }

        .section {
            margin-top: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            border: 1px solid #dee2e6; 
        }

        th, td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        thead tr {
            background-color: var(--primary-color);
            color: #fff;
        }
        
        th {
            font-weight: bold;
            border-color: var(--primary-color);
        }

        tbody tr:nth-child(even) {
            background-color: var(--secondary-color);
        }
        
        /* Estilos para tablas */
        td table {
            margin: 0;
            border: none;
        }
        
        td table th, td table td {
            border: none;
            padding: 4px 8px;
        }
        
        td table tr:nth-child(even) {
            background-color: #f1f1f1;
        }
        
        td table thead tr {
            background-color: #999;
        }
        
        .datos-personales tr th {
            width: 15%;
            background-color: var(--secondary-color);
            color: #333;
            font-weight: bold;
            border-color: #dee2e6;
        }
        
        /* --- Lista de Documentos --- */
        .documentos-list {
            list-style-type: none;
            padding-left: 10px;
        }
        
        .documentos-list li {
            margin-bottom: 5px;
            padding-left: 15px;
            position: relative;
        }

        .documentos-list li::before {
            content: "•";
            color: var(--primary-color);
            font-weight: bold;
            display: inline-block; 
            width: 1em;
            margin-left: -1em;
        }

        /* --- Pie de Página --- */
        .footer {
            position: fixed; 
            bottom: 15px;
            left: 0;
            right: 0;
            
            text-align: center;
            font-size: 9px;
            color: #666;
            margin-top: 40px;
            border-top: 1px dashed #ccc;
            padding-top: 5px;
            width: 100%;
        }
    </style>
</head>
<body>
    
    <div class="header">
        <img src="{{ public_path('img/logo.png') }}" alt="Logo Empresa Elías Capellán"> 
        <div class="header-text">
            <div class="title">HISTORIAL DETALLADO DEL POSTULANTE</div>
            <div class="sub-title">Generado Automáticamente por el Sistema</div>
        </div>
    </div>
    

    <h2><span role="img" aria-label="icono de usuario"> </span> Datos Personales</h2>
    <table class="datos-personales">
        <tr><th>Nombre</th><td>{{ $postulante->nombre }}</td></tr>
        <tr><th>Apellido</th><td>{{ $postulante->apellido }}</td></tr>
        <tr><th>DNI</th><td>{{ $postulante->dni }}</td></tr>
        <tr><th>Correo</th><td>{{ $postulante->email }}</td></tr>
        <tr><th>Teléfono</th><td>{{ $postulante->telefono }}</td></tr>
    </table>

    <div class="section">
        <h2><span role="img" aria-label="icono de maletín"> </span> Postulaciones</h2>
        <table>
            <thead>
                <tr>
                    <th>Vacante</th>
                    <th>Estado</th>
                    <th>Fuente</th>
                    <th>Fecha</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($postulante->postulaciones as $p)
                    <tr>
                        <td>{{ $p->vacante->cargo ?? '—' }}</td>
                        <td>{{ $p->estadoPostulacion->nombre ?? '—' }}</td>
                        <td>{{ $p->fuente->nombre ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->fecha_postulacion)->format('d/m/Y') }}</td>
                        <td>{{ $p->observaciones ?? '—' }}</td>
                    </tr>

                    @if ($p->evaluaciones && $p->evaluaciones->isNotEmpty())
                        <tr>
                            <td colspan="5">
                                <strong>Evaluaciones:</strong>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Resultado</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($p->evaluaciones as $eva)
                                            <tr>
                                                <td>{{ $eva->tipo ?? '—' }}</td>
                                                <td>{{ $eva->puntaje ?? '—' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($eva->created_at)->format('d/m/Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif

                    @if ($p->entrevistas && $p->entrevistas->isNotEmpty())
                        <tr>
                            <td colspan="5">
                                <strong>Entrevistas:</strong>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Entrevistador</th>
                                            <th>Fecha</th>
                                            <th>Resultado</th>
                                            <th>Comentario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($p->entrevistas as $ent)
                                            <tr>
                                                <td>{{ $ent->evaluador->nombre ?? '—' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($ent->fecha)->format('d/m/Y') }}</td>
                                                <td>{{ $ent->resultado ?? '—' }}</td>
                                                <td>{{ $ent->comentario ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    @if (isset($observaciones) && $observaciones->isNotEmpty())
        <div class="section">
            <h2><span role="img" aria-label="icono de nota"> </span> Observaciones Registradas</h2>
            <table>
                <thead>
                    <tr>
                        <th style="width: 10%;">Postulación</th>
                        <th style="width: 15%;">Usuario</th>
                        <th>Comentario</th>
                        <th style="width: 15%;">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($observaciones as $obs)
                        <tr>
                            <td>{{ $obs->postulacion_id }}</td>
                            <td>{{ $obs->usuario->nombre ?? '—' }}</td>
                            <td>{{ $obs->comentario }}</td>
                            <td>{{ \Carbon\Carbon::parse($obs->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($postulante->documentos->isNotEmpty())
        <div class="section">
            <h2><span role="img" aria-label="icono de documento"> </span> Documentos Presentados</h2>
            <ul class="documentos-list">
                @foreach ($postulante->documentos as $doc)
                    <li>
                        <strong>{{ $doc->tipoDocumento->nombre ?? 'Documento' }}</strong> — 
                        <span style="font-style: italic; color: #6c757d;">{{ $doc->archivo }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="footer">
        &copy; {{ date('Y') }} Elías Capellán ERP — Historial generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>