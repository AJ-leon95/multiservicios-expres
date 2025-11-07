<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota de Venta</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .container {
            width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 30px;
            color: #003366;
        }

        .header p {
            font-size: 14px;
            color: #555;
        }

        .info-section {
            margin-bottom: 30px;
        }

        .info-section p {
            font-size: 14px;
            margin: 5px 0;
        }

        .info-section strong {
            color: #003366;
        }

        .table {
            width: 80%;
            margin-bottom: 30px;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table th, .table td {
            padding: 12px 15px; /* Aumentamos el padding */
            border: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background-color: #003366;
            color: white;
            text-align: center;
        }

        .table td {
            background-color: #f4f4f4;
            text-align: center;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f9f9f9; /* Aseguramos un fondo diferente para filas pares */
        }

        .table tbody tr:nth-child(odd) {
            background-color: #ffffff; /* Fondo blanco para filas impares */
        }

        .footer {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
            color: #555;
        }

        .badge {
            padding: 5px 10px;
            font-size: 12px;
            color: #fff;
            border-radius: 20px;
        }

        .badge-danger {
            background-color: #e74c3c;
        }

        .badge-success {
            background-color: #27ae60;
        }

        .badge-warning {
            background-color: #f39c12;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            {{-- <img src="{{ asset('img/empresa_logo.jpg') }}" alt="Logo de Multiservicios Express" style="width: 200px;height: 80px;"> --}}
            <center><h1>Multiservicios Express
            </h1></center>
            <p>Fecha de Emisión: {{ date('d-m-Y') }}</p>
        </div>

        <div class="info-section">
            <p><strong>Cliente:</strong> {{ $orden->cliente->nombre_cli }}</p>
            <p><strong>Teléfono:</strong> {{ $orden->cliente->telefono_cli }}</p>
            <p><strong>Fecha de la Orden:</strong> {{ $orden->fecha_orde }}</p>
            <p><strong>Hora de la Orden:</strong> {{ $orden->hora_orde }}</p>
           
        </div>

        <h3>Servicios Realizados</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Costo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orden->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->servicio->nombre_ser }}</td>
                        <td>${{ number_format($detalle->costo_total, 2) }}</td>
                    </tr>
                @endforeach
                
            </tbody>
        </table>
        <div class="info-section">
        <p><strong>Total a Pagar:</strong> ${{ number_format($orden->total_orden, 2) }}</p>
    </div>
        <div class="footer">
            <p>Gracias por preferirnos.</p>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            _____________________________
            <center>Firma/ Sello</center>
        </div>
    </div>
</body>
</html>
