<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Actividad</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        .content {
            margin-top: 20px;
        }

        .field {
            margin-bottom: 10px;
        }

        .field-label {
            font-weight: bold;
        }

        .field-value {
            margin-left: 10px;
        }

        .observations {
            border: 1px solid #000;
            height: 80px;
            margin-top: 20px;
            padding: 5px;
        }

        .signature {
            margin-top: 30px;
        }

        .signature-line {
            width: 50%;
            border-top: 1px solid #000;
            text-align: center;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .signature-text {
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Reporte de Actividad</h1>
        </div>

        <div class="content">
            <div class="field">
                <span class="field-label">Empleado:</span>
                <span class="field-value">{{ $data->usuario }}</span>
            </div>
            <hr>
            <div class="field">
                <span class="field-label">Hora de entrada:</span>
                <span class="field-value">{{ $data->inicio }}</span>
            </div>
            <div class="field">
                <span class="field-label">Hora de salida:</span>
                <span class="field-value">{{ $data->salida }}</span>
            </div>
            <hr>
            <div class="field">
                <span class="field-label">Sucursal:</span>
                <span class="field-value">{{ $data->sucursal }}</span>
            </div>

            <div class="field">
                <span class="field-label">Caja:</span>
                <span class="field-value">{{ $data->caja }}</span>
            </div>

            <div class="field">
                <span class="field-label">Billetes:</span>
                @foreach ($billetesResult as $billete)
                    <li>{{ $billete['cantidad'] }} billetes de ${{ $billete['billete'] }} USD</li>
                @endforeach
            </div>

            <div class="field">
                <span class="field-label">Monedas:</span>
                @foreach ($monedasResult as $moneda)
                    <li>{{ $moneda['cantidad'] }} monedas de ${{ number_format($moneda['moneda'], 2) }} USD</li>
                @endforeach
            </div>
            <hr>
            <div class="field">
                <span class="field-label">Total Caja:</span>
                <span class="field-value">{{ $data->valor_final }} USD</span>
            </div>

            <div class="observations">
                <strong>Observaciones:</strong>
                <p>____________________________________________________</p>
                <p>____________________________________________________</p>
            </div>

            <div class="signature">
                <div class="signature-line"></div>
                <div class="signature-text">
                    <p>Entrege conforme(salida) ó recibi conforme (ingreso)</p>
                    <p><strong>Firma Empleado</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
