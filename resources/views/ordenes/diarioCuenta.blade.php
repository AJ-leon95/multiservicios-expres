@extends('admin.app')

@section('content')
<br><br>
    <div class="card">
        <center>
            <h1>ÓRDENES DEL DÍA</h1>

            <a name="" id="" class="btn btn-primary" href="{{ route('reportes.diario.caja') }}" role="button">PDF</a>
            <a name="" id="" class="btn btn-primary" href="{{ route('diario.excel') }}" role="button">EXCEL</a>
        </center>


        <div class="card-body">
            <!-- Botón alineado a la derecha -->

            @if ($reportes->isNotEmpty())
                <div class="table-responsive">
                    <table id="tbl" class="table table-light display nowrap table-hover" style="width:100%">
                        <thead class="table table-success">
                            <tr>

                                <th scope="col">NOMBRE CLIENTE</th>
                                <th scope="col">EMPLEADO</th>
                                <th scope="col">CAJA</th>
                                <th scope="col">ENTRADA/SALIDA</th>
                                <th scope="col">FECHA/HORA</th>
                                <th scope="col">MONTO SERVICIO</th>
                                <th scope="col">SUCURSAL</th>
                                <th scope="col">BANCO</th>
                                <th scope="col">CUENTA</th>
                                <th scope="col">SERVICIOS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reportes as $repor)
                                <tr>
                                    <td>
                                        {{ empty($repor->cliente) ? 'Multiservicios Expres' : $repor->cliente }}
                                    </td>
                                    <td>{{ $repor->empleado }}</td>
                                    <td>{{ $repor->caja }}</td>
                                    <td>{{ $repor->tipo_movimiento }}</td>
                                    <td>{{ $repor->fecha_movimiento }}</td>
                                    <td>{{ $repor->monto }}</td>
                                    <td>{{ $repor->sucursal }}</td>
                                    <td>{{ $repor->banco_cuenta }}</td>
                                    <td>{{ $repor->numero_cuenta }}</td>
                                    <td>{{ $repor->servicios }}</td>



                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <h4>No hay clientes en este momento</h4>
            @endif
        </div>
    </div>
@endsection

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Script personalizado -->
<script>
    $(document).ready(function() {
        $('#tbl').DataTable({
            language: {
                decimal: "",
                emptyTable: "No hay información",
                info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                infoEmpty: "Mostrando 0 a 0 de 0 Entradas",
                infoFiltered: "(Filtrado de _MAX_ total entradas)",
                infoPostFix: "",
                thousands: ",",
                lengthMenu: "Mostrar _MENU_ Entradas",
                loadingRecords: "Cargando...",
                processing: "Procesando...",
                search: "Buscar:",
                zeroRecords: "Sin resultados encontrados",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            responsive: true, // Hacer tabla responsiva
            lengthMenu: [5, 10, 25, 50], // Opciones de registros por página
            pageLength: 7, // Registros mostrados por defecto
            dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                '<"row"<"col-sm-12"tr>>' +
                '<"row mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            // Personalizar estilos de columnas
            columnDefs: [{
                    targets: 0,
                    className: 'text-center bg-light'
                }, // Centrar texto y dar fondo claro
                {
                    targets: '_all',
                    className: 'align-middle'
                } // Centrar verticalmente todas las columnas
            ]
        });
    });
</script>
