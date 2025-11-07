@extends('admin.app')

@section('content')
    <main class="content">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col mt-0">
                                <h5 class="card-title">SUCURSALES ACTIVAS</h5>
                            </div>

                            <div class="col-auto">
                                <div class="stat text-primary">
                                    <i class="align-middle" data-feather="briefcase"></i>

                                </div>
                            </div>
                        </div>
                        <h1 class="mt-1 mb-3">{{ $totalSucursalesActivas }}</h1>
                        <div class="mb-0">
                            @foreach ($sucursalesActivas as $suc)
                                <span class="text-danger"> <i
                                        class="mdi mdi-arrow-bottom-right"></i>{{ $suc->nombre_suc }}</span>
                                <span class="text-muted">{{ $suc->direccion_suc }}</span>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col mt-0">
                                <h5 class="card-title">PERSONAL REGISTRADO</h5>
                            </div>

                            <div class="col-auto">
                                <div class="stat text-primary">
                                    <i class="align-middle" data-feather="users"></i>
                                </div>
                            </div>
                        </div>
                        <h1 class="mt-1 mb-3">{{ $totalEmpleadosRegistrados }}</h1>
                        <div class="mb-0">
                            {{-- <span class="text-success"> <i class="mdi mdi-arrow-bottom-right"></i> 6.65% </span> --}}
                            <span class="text-muted">EMPLEADOS</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card col">
                    <div class="card-body">
                        <div class="row">
                            <div class="col mt-0">
                                <h5 class="card-title">SALDO DISPONIBLE</h5>
                            </div>

                            <div class="col-auto">
                                <div class="stat text-primary">
                                    <i class="align-middle" data-feather="dollar-sign"></i>
                                </div>
                            </div>
                        </div>
                        <h1 class="mt-1 mb-3">{{ $saldoTotalCuentas }}</h1>
                        <div class="mb-0">
                            {{-- <span class="text-success"> <i class="mdi mdi-arrow-bottom-right"></i> 6.65% </span> --}}
                            <span class="text-muted">CUENTAS ACTIVAS</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col mt-0">
                                <h5 class="card-title">ÓDENES DE PAGO</h5>
                            </div>

                            <div class="col-auto">
                                <div class="stat text-primary">
                                    <i class="align-middle" data-feather="shopping-cart"></i>
                                </div>
                            </div>
                        </div>
                        <h1 class="mt-1 mb-3">{{ $totalOrdenesCanceladasHoy }}</h1>
                        <div class="mb-0">
                            {{-- <span class="text-danger"> <i class="mdi mdi-arrow-bottom-right"></i> -2.25% </span> --}}
                            <span class="text-muted">DÍA <?php echo date('d-m-Y'); ?></span>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6 col-xxl-5 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">SALDO DE CAJAS</h5>
                    </div>
                    <div class="card-body py-3">
                        <div class="chart chart-sm">
                            <canvas id="graficaCajasSaldo"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-xxl-7">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">INGRESOS POR MÉTODOS DE PAGOS</h5>
                    </div>
                    <div class="card-body py-3">
                        <div class="chart chart-sm">
                            <canvas id="graficaMetodosPago"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @auth
                @if (auth()->user()->perfil_usu === 'EMPLEADO')
                    <div class="card shadow-lg">
                        <div class="card-header bg-primary text-white">
                            <center>

                                <h4 class="mb-0">CAMBIO DE SUCURSAL/CAJA</h4>
                            </center>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('caja.actualizarEmp', ['id_usu' => $datos->id_caja]) }}" method="post">
                                @csrf
                                <div class="row g-4" id="empleado-fields">
                                    <!-- Sucursal -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fk_id_suc" class="form-label">SUCURSAL</label>
                                            <select class="form-select @error('fk_id_suc') is-invalid @enderror"
                                                name="fk_id_suc" id="fk_id_suc" onchange="fetchCajasDisponibles()">
                                                <option value="" selected>Seleccione una sucursal</option>
                                                @foreach ($sucursales as $sucursal)
                                                    <option value="{{ $sucursal->id_suc }}"
                                                        {{ old('fk_id_suc') == $sucursal->id_suc ? 'selected' : '' }}>
                                                        {{ $sucursal->nombre_suc }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('fk_id_suc')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Caja -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fk_id_caja" class="form-label">CAJA</label>
                                            <select class="form-select @error('fk_id_caja') is-invalid @enderror"
                                                name="fk_id_caja" id="fk_id_caja">
                                                <option value="" selected>Seleccione una caja</option>
                                            </select>
                                            @error('fk_id_caja')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-primary px-4">Cambiar</button>
                                    </div>
                                </div>
                            </form>

                            <hr class="my-5">

                            <form action="{{ route('salida.dinero') }}" method="post">
                                <h4 class="mb-4 text-center">INGRESO Y SALIDA DE DINERO</h4>
                                @csrf
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="tipo" class="form-label">TIPO DE MOVIMIENTO</label>
                                            <select name="tipo" id="tipo" class="form-select">
                                                <option value="ENTRADA">ENTRADA</option>
                                                <option value="SALIDA">SALIDA</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Monto -->
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="monto" class="form-label">MONTO DE DINERO</label>
                                            <input type="number" class="form-control" name="monto" id="monto"
                                                placeholder="Ingrese el monto" step="0.01" min="0" />
                                        </div>
                                    </div>

                                    <!-- Descripción -->
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="descripcion" class="form-label">DESCRIPCÍON</label>
                                            <input type="text" class="form-control" name="descripcion" id="descripcion"
                                                placeholder="Ingrese una descripción" />
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-primary px-4">Guardar</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                @endif
            @endauth
            <script>
                function fetchCajasDisponibles() {
                    const sucursalId = document.getElementById('fk_id_suc').value; // Obtener el ID de la sucursal seleccionada
                    const cajaSelect = document.getElementById('fk_id_caja'); // Obtener el select de las cajas
                    console.log(sucursalId)

                    if (sucursalId) {
                        // Generar la URL con el ID de la sucursal
                        const url = `{{ url('cajas/disponibles') }}/${sucursalId}`;

                        // Hacer la solicitud fetch a la ruta generada
                        fetch(url)
                            .then(response => response.json()) // Convertir la respuesta a JSON
                            .then(data => {
                                cajaSelect.innerHTML =
                                    '<option value="">Seleccione una caja</option>'; // Vaciar el select y agregar un placeholder

                                // Verificar si hay datos (cajas disponibles)
                                if (data.length > 0) {
                                    // Iterar sobre los datos de las cajas y agregar opciones al select
                                    data.forEach(caja => {
                                        cajaSelect.innerHTML +=
                                            `<option value="${caja.id_caja}">${caja.nombre_caja}</option>`;
                                    });
                                } else {
                                    cajaSelect.innerHTML += `<option value="">No hay cajas disponibles</option>`;
                                }
                            })
                            .catch(error => {
                                console.error('Error al cargar las cajas:', error); // Mostrar el error si algo falla
                            });
                    } else {
                        // Si no se seleccionó una sucursal, mostrar un mensaje adecuado
                        cajaSelect.innerHTML = '<option value="">Seleccione una sucursal primero</option>';
                    }
                }


                // Configura el estado inicial al cargar la página
                document.addEventListener('DOMContentLoaded', () => {
                    toggleEmpleadoFields();
                });
            </script>
            <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

            <script>
                // ======================= Gráfica 1: Métodos de Pago =======================
                const ctxMetodosPago = document.getElementById('graficaMetodosPago').getContext('2d');

                // Datos desde Laravel para Métodos de Pago
                const metodosPago = @json($metodosPago);

                // Extraer nombres de métodos de pago y el total de ingresos
                const nombresMetodos = metodosPago.map(metodo => metodo.metodo_pago);
                const totalIngresos = metodosPago.map(metodo => metodo.total_ingresos);

                // Configuración del gráfico
                const chartMetodosPago = new Chart(ctxMetodosPago, {
                    type: 'bar',
                    data: {
                        labels: nombresMetodos,
                        datasets: [{
                            label: 'Ingresos por Método de Pago',
                            data: totalIngresos,
                            backgroundColor: '#007bff',
                            borderColor: '#0056b3',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: (tooltipItem) =>
                                        `Ingresos: ${tooltipItem.raw.toLocaleString('es-ES', { style: 'currency', currency: 'USD' })}`
                                }
                            }
                        }
                    }
                });

                const ctxCajasSaldo = document.getElementById('graficaCajasSaldo').getContext('2d');

                // Datos desde Laravel para Cajas
                const cajas = @json($datosGrafica);

                // Extraer nombres de cajas y sus respectivos saldos
                const nombresCajas = cajas.map(caja => caja.nombre);
                const saldosActuales = cajas.map(caja => caja.saldo);

                // Configuración del gráfico
                const chartCajasSaldo = new Chart(ctxCajasSaldo, {
                    type: 'line',
                    data: {
                        labels: nombresCajas,
                        datasets: [{
                            label: 'Saldo Actual en Cajas',
                            data: saldosActuales,
                            fill: false,
                            borderColor: '#28a745',
                            borderWidth: 2,
                            pointBackgroundColor: '#28a745',
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: (tooltipItem) =>
                                        `Saldo: ${tooltipItem.raw.toLocaleString('es-ES', { style: 'currency', currency: 'USD' })}`
                                }
                            },
                            datalabels: { // Agregar etiquetas sobre los puntos
                                align: 'top', // Posición de la etiqueta sobre el punto
                                anchor: 'end',
                                color: '#000', // Color del texto
                                font: {
                                    weight: 'bold',
                                    size: 12
                                },
                                formatter: (value) => value.toLocaleString('es-ES', {
                                    style: 'currency',
                                    currency: 'USD'
                                }) // Formato moneda
                            }
                        }
                    },
                    plugins: [ChartDataLabels] // Activar el plugin de etiquetas
                });
            </script>


    </main>
@endsection
