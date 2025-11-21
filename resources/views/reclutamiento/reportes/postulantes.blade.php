<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Postulantes</title>
    <style>
        :root {
            --primary-color: #7B241C;
            --accent-color: #A86C32;
            --light-bg: #f3f4f6;
        }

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
            border-bottom: 3px solid var(--primary-color); 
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
            color: var(--primary-color);
            font-weight: bold;
        }
        .header-text .sub-title {
            margin: 4px 0 0;
            font-size: 11px;
            color: var(--accent-color); 
        }
        
        h1 { display: none; }

        .table-container {
            display: flex;
            overflow-x: auto;
        }

        table { 
            width: 100%;
            border-collapse: collapse; 
            margin-top: 10px; 
            table-layout: fixed;
        }
        
        th, td { 
            border: 1px solid #ddd; 
            padding: 6px; 
            text-align: left;
            word-wrap: break-word;
        }
        
        th { 
            background-color: var(--primary-color); 
            color: white; 
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        
        tr:nth-child(even) { 
            background-color: var(--light-bg); 
        }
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
    </style>
</head>
<body>
    
    <div class="header">
        <img src="{{ public_path('img/logo.png') }}" alt="Logo Empresa Elías Capellán"> 
        <div class="header-text">
            <div class="title">LISTADO DE POSTULANTES</div>
            <div class="sub-title">Generado Automáticamente por el Sistema</div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>DNI</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Fecha Nacimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($postulantes as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->nombre }}</td>
                        <td>{{ $p->apellido }}</td>
                        <td>{{ $p->dni }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->telefono }}</td>
                        <td>{{ $p->direccion }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->fecha_nacimiento)->format('d/m/Y') }}</td>
                        <td>{{ $p->estado == 1 ? 'Activo' : 'Inactivo' }}</td>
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