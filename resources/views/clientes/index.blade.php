@extends('admin.app')

@section('content')
    <div class="py-4 px-4">
        <p class="fs-4 text-gray-800 fw-semibold">ADMINISTRACIÓN DE CLIENTES</p>
    </div>
    <div class="card">


        <div class="card-body">
            <!-- Botón alineado a la derecha -->
            <div class="d-flex justify-content-end mb-3">
                <a name="" id="" class="btn btn-info" href="{{ route('cliente.nuevo') }}" role="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                    </svg>
                    Nuevo Cliente
                </a>
            </div>
            @if ($clientes->isNotEmpty())
                <div class="table-responsive">
                    <table id="tbl" class="table table-light display nowrap table-hover" style="width:100%">
                        <thead class="table table-success">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">NOMBRE</th>
                                <th scope="col">TELÉFONO</th>
                                <th scope="col">PLACA</th>
                                <th scope="col">CÉDULA</th>
                                <th scope="col">CUENTA</th>
                                <th scope="col">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $usuario)
                                <tr>
                                    <td>{{ $usuario->id_cli }}</td>
                                    <td>{{ strtoupper($usuario->nombre_cli) }}</td>
                                    <td>{{ $usuario->telefono_cli }}</td>
                                    <td>{{ $usuario->placa_cli }}</td>
                                    <td>{{ $usuario->cedula_cli }}</td>
                                    <td>{{ $usuario->ncuenta_cli }}</td>
                                    <td>
                                        <a href="{{ route('clientes.editar', ['id_cli' => $usuario->id_cli]) }}"
                                            class="btn btn-xxl btn-warning">Editar</a>
                                        <a href="{{ route('ordenes.crear', ['id_cli' => $usuario->id_cli]) }}"
                                            class="btn btn-xxl btn-warning" id="btnOrden">
                                            Orden
                                        </a>

                                    </td>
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
<style>
    .text-success {
        color: green;
    }

    .text-danger {
        color: red;
    }

    .bg-success {
        background-color: green;
        color: white;
        padding: 0.25em 0.5em;
        border-radius: 0.25em;
    }

    .bg-danger {
        background-color: red;
        color: white;
        padding: 0.25em 0.5em;
        border-radius: 0.25em;
    }
</style>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Inicializar DataTables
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
            responsive: true,
            lengthMenu: [5, 10, 25, 50],
            pageLength: 5,
            dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                '<"row"<"col-sm-12"tr>>' +
                '<"row mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            columnDefs: [{
                    targets: 0,
                    className: 'text-center bg-light'
                },
                {
                    targets: '_all',
                    className: 'align-middle'
                }
            ]
        });

        // Delegación de eventos para el botón "Orden"
        $(document).on('click', '#btnOrden', function(e) {
            const empresa = {!! json_encode($empresa) !!};

            // Crear objeto Date para hora de entrada y salida
            const horaEntrada = empresa.hora_entrada.split(':'); // Separar hora y minutos
            const horaSalida = empresa.hora_salida.split(':')

            // Obtener la hora actual
            const horaActual = new Date();
            const horaActualHoras = horaActual.getHours();
            const horaActualMinutos = horaActual.getMinutes();

            // Crear variables solo para la hora y minutos de entrada y salida
            const entradaHoras = parseInt(horaEntrada[0]);
            const entradaMinutos = parseInt(horaEntrada[1]);

            const salidaHoras = parseInt(horaSalida[0]);
            const salidaMinutos = parseInt(horaSalida[1]);

            // Comparar si la hora actual está dentro del horario laboral
            const horaActualEnMinutos = horaActualHoras * 60 + horaActualMinutos;
            const horaEntradaEnMinutos = entradaHoras * 60 + entradaMinutos;
            const horaSalidaEnMinutos = salidaHoras * 60 + salidaMinutos;

            console.log("hora de salida: " + horaSalida);
            console.log("hora actual: " + horaActual);

            // Verificar si la hora actual está dentro del rango
            if (horaActualEnMinutos < horaEntradaEnMinutos || horaActualEnMinutos >
                horaSalidaEnMinutos) {
                e.preventDefault(); // Detener el envío
                console.log("El envío ha sido detenido, fuera de horario laboral.");

                Swal.fire({
                    icon: 'error',
                    title: 'Fuera de horario laboral',
                    text: 'No puedes realizar esta acción fuera del horario laboral.',
                });
            } else {
                console.log("Dentro del horario laboral, proceso permitido");
                // Si estamos dentro del horario, dejamos que el enlace se ejecute (se redirige a la ruta)
                window.location.href = $(this).attr('href');
            }
        });
    });
</script>

