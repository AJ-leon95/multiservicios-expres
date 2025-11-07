@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">ADMINISTRACIÓN DE ÓRDENES GENERADAS</p>
</div>
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">

        </div>
        @if ($ordenes)
        <!-- Botón alineado a la derecha -->

        <div class="table-responsive">
            <table id="tbl" class="table table-hover" style="width:100%">
                <thead class="table-success">
                    <tr>
                        <th>Cliente</th>
                        <th>Método de Pago</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Total</th>
                        <th>Valor Efectivo</th>
                        <th>Valor Trasferencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordenes as $or)
                    <tr>
                        <td>{{ $or->cliente->nombre_cli }}</td>
                        <td>{{ $or->metodo_pago }}</td>
                        <td>
                            @if($or->estado_orde == 'CANCELADO')
                            <span class="estado-cancelado">No pagado</span> <!-- Rojo -->
                            @elseif($or->estado_orde == 'FINALIZADO')
                            <span class="estado-finalizado">Pagado</span> <!-- Verde -->
                            @elseif($or->estado_orde == 'EN PROCESO')
                            <span class="estado-en-proceso">{{ $or->estado_orde }}</span>
                            @endif
                        </td>
                        <td>{{ $or->fecha_orde }}</td>
                        <td>{{ $or->hora_orde }}</td>
                        <td>{{ $or->total_orden }}</td>
                        <td>{{ $or->valor_efectivo ?? 'Solo mixto' }}</td>
                        <td>{{ $or->valor_trasferencia ?? 'Solo mixto' }}</td>

                        <td>
                            <a href="{{ route('ordenes.detalles', ['id_or_pa' => $or->id_or_pa]) }}" class="btn btn-warning btn-lg">ver detalles</a>
                            <a href="{{ route('nota.venta', ['id_or_pa' => $or->id_or_pa]) }}" class="btn btn-success btn-lg"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-pdf-fill" viewBox="0 0 16 16">
                                    <path d="M5.523 12.424q.21-.124.459-.238a8 8 0 0 1-.45.606c-.28.337-.498.516-.635.572l-.035.012a.3.3 0 0 1-.026-.044c-.056-.11-.054-.216.04-.36.106-.165.319-.354.647-.548m2.455-1.647q-.178.037-.356.078a21 21 0 0 0 .5-1.05 12 12 0 0 0 .51.858q-.326.048-.654.114m2.525.939a4 4 0 0 1-.435-.41q.344.007.612.054c.317.057.466.147.518.209a.1.1 0 0 1 .026.064.44.44 0 0 1-.06.2.3.3 0 0 1-.094.124.1.1 0 0 1-.069.015c-.09-.003-.258-.066-.498-.256M8.278 6.97c-.04.244-.108.524-.2.829a5 5 0 0 1-.089-.346c-.076-.353-.087-.63-.046-.822.038-.177.11-.248.196-.283a.5.5 0 0 1 .145-.04c.013.03.028.092.032.198q.008.183-.038.465z" />
                                    <path fill-rule="evenodd" d="M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m5.5 1.5v2a1 1 0 0 0 1 1h2zM4.165 13.668c.09.18.23.343.438.419.207.075.412.04.58-.03.318-.13.635-.436.926-.786.333-.401.683-.927 1.021-1.51a11.7 11.7 0 0 1 1.997-.406c.3.383.61.713.91.95.28.22.603.403.934.417a.86.86 0 0 0 .51-.138c.155-.101.27-.247.354-.416.09-.181.145-.37.138-.563a.84.84 0 0 0-.2-.518c-.226-.27-.596-.4-.96-.465a5.8 5.8 0 0 0-1.335-.05 11 11 0 0 1-.98-1.686c.25-.66.437-1.284.52-1.794.036-.218.055-.426.048-.614a1.24 1.24 0 0 0-.127-.538.7.7 0 0 0-.477-.365c-.202-.043-.41 0-.601.077-.377.15-.576.47-.651.823-.073.34-.04.736.046 1.136.088.406.238.848.43 1.295a20 20 0 0 1-1.062 2.227 7.7 7.7 0 0 0-1.482.645c-.37.22-.699.48-.897.787-.21.326-.275.714-.08 1.103" />
                                </svg></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
        @else
        <div class="alert alert-warning text-center">
            <strong>No hay ordenes en este momento</strong>
        </div>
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
<style>
    .estado-cancelado {
        color: white;
        background-color: red;
        padding: 5px;
        border-radius: 5px;
    }

    .estado-finalizado {
        color: white;
        background-color: green;
        padding: 5px;
        border-radius: 5px;
    }

    .estado-en-proceso {
        color: white;
        background-color: rgb(149, 143, 29);
        padding: 5px;
        border-radius: 5px;
    }
</style>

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
            pageLength: 5, // Registros mostrados por defecto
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