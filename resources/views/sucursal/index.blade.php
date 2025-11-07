@extends('admin.app')

@section('content')
    <div class="py-4 px-4">
        <p class="fs-4 text-gray-800 fw-semibold">ADMINISTRACIÓN DE SUCURSALES</p>
    </div>
    <div class="card">
        <div class="card-body">
            <!-- Botón alineado a la derecha -->
            <div class="d-flex justify-content-end mb-3">
                <a name="" id="" class="btn btn-info" href="{{ route('sucursal.nuevo') }}" role="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                    </svg>
                    Nuevo
                </a>
            </div>
            <div class="table-responsive">
                <table id="tbl" class="table table-striped table-bordered table-hover display nowrap"
                    style="width:100%">
                    <thead class="text-white" style="background-color: #c2eeee;">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Direccion</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Empresa</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sucursales as $sucursal)
                            <tr>
                                <td>{{ $sucursal->id_suc }}</td>
                                <td>{{ $sucursal->nombre_suc }}</td>
                                <td>{{ $sucursal->direccion_suc }}</td>
                                <td>
                                    <span class="{{ $sucursal->estado_suc === 'ACTIVA' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $sucursal->estado_suc }}
                                    </span>
                                </td>
                                <td>{{ $sucursal->empresa->nombre ?? 'Sin empresa' }}</td>
                                <td>
                                    <a href="{{ route('sucursal.editar', ['id_suc' => $sucursal->id_suc]) }}"
                                        class="btn btn-xxl btn-warning">Editar</a>
                                    <a href="{{ route('sucursal.eliminar', ['id_suc' => $sucursal->id_suc]) }}"
                                        class="btn btn-xxl btn-danger">Eliminar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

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
