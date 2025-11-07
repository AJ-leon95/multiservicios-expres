<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordenes de Pago</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            margin: 10px; /* Reducir los márgenes */
            font-size: 8px; /* Reducir el tamaño de la fuente para todo el documento */
        }
        
        /* Estilos de la tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid; /* Evitar el salto de página dentro de la tabla */
        }

        th, td {
            padding: 4px; /* Reducir el padding */
            text-align: left;
            border: 1px solid #ddd;
            word-wrap: break-word; /* Asegurar que el texto largo se ajuste dentro de las celdas */
            max-width: 100px; /* Reducir el ancho máximo de las celdas */
            overflow: hidden;
            text-overflow: ellipsis;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Estilos para el título */
        h1 {
            text-align: center;
            font-size: 12px; /* Reducir el tamaño del título */
            margin-bottom: 0;
        }

        h4 {
            text-align: center;
            font-size: 10px; /* Reducir el tamaño de los mensajes */
        }

        /* Asegurar que la tabla se ajuste a la página */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
        }

        /* Evitar que la tabla se divida entre páginas */
        .tabla {
            page-break-before: avoid;
            page-break-inside: avoid;
        }

        @page {
            margin: 10mm; /* Ajustar márgenes para evitar saltos innecesarios */
        }

    </style>
</head>
<body>
    {{-- <center> 
        <img src="{{ asset(path: 'img/empresa_logo.jpg') }}" alt="Logo de Multiservicios Express" style="width: 200px;height: 80px;">
    </center> --}}
    <h1>Reporte de movimientos cajas del dia <?php echo date('d/m/Y'); ?>
    </h1>
    <br>
    <br>
    @if ($reportes && $reportes->isNotEmpty())
        <div class="table-responsive">
            <table id="tbl" class="table table-light display nowrap table-hover">
                <thead class="table table-success">
                    <tr>
                        <th scope="col">Nombre cliente</th>
                        <th scope="col">Empleado</th>
                        <th scope="col">caja</th>
                        <th scope="col">Entrada/Salida</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">metodo de pago</th>
                        <th scope="col">fecha-hora</th>
                        <th scope="col">monto servicio</th>
                        <th scope="col">sucursal</th>
                        <th scope="col">servicio</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reportes as $repor)
                        <tr>
                            <td>{{ $repor->cliente }}</td>
                            <td>{{ $repor->empleado }}</td>
                            <td>{{ $repor->nombre_caja }}</td>
                            <td>{{ $repor->tipo_movimiento }}</td>
                            <td>{{ $repor->descripcion }}</td>
                            <td>{{ $repor->metodo_pago }}</td>
                            <td>{{ $repor->fecha_movimiento }}</td>
                            <td>{{ $repor->monto }}</td>
                            <td>{{ $repor->sucursal }}</td>
                            <td>{{ $repor->servicios }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <h4>No hay clientes en este momento</h4>
    @endif
</body>
</html>
