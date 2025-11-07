@extends('admin.app')
@section('content')
    <div class="py-4 px-4">
        <p class="fs-4 text-gray-800 fw-semibold">LISTA DE ORDENES DEL DÍA</p>
    </div>
    <div class="card">
        <div class="card-body">
            <!-- Botón alineado a la derecha -->

            @if ($reportes->isNotEmpty())
                <div class="table-responsive">
                    <table id="tbl" class="table table-light display nowrap table-hover" style="width:100%">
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
                                <th scope="col">servico</th>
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
        </div>
        <hr>
        @livewire('cajas.admin-cajas')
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
