@extends('admin.app')
@section('content')
    <script>
        $('#form-agregar-servicio').on('submit', function(e) {
            e.preventDefault(); // Evita el envío normal del formulario

            $.ajax({
                url: '{{ route('detalles.guardar') }}',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    // Si la solicitud es exitosa, actualiza la tabla de detalles
                    $('#tabla-detalles-container').html(response.html);
                    $('#exampleModal').modal('hide'); // Cierra el modal
                },
                error: function(xhr) {
                    alert('Error al agregar el servicio.');
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const servicioSelect = document.getElementById('fk_id_ser');
            const costoEmpInput = document.getElementById('costo_emp');
            const costoComisionInput = document.getElementById('costo_comicion');
            const costoLocalInput = document.getElementById('costo_local');
            const cantidadInput = document.getElementById('cantidad');
            const costoTotalInput = document.getElementById('costo_total');

            servicioSelect.addEventListener('change', function() {
                const selectedService = servicioSelect.options[servicioSelect.selectedIndex].text
                    .toLowerCase();

                if (selectedService.includes('recargas') || selectedService.includes('depositos') ||
                    selectedService.includes('recarga')) {
                    // Solo habilitar costo_emp
                    costoEmpInput.readOnly = false;
                    costoEmpInput.value = '';
                    costoComisionInput.value = 0;
                    costoLocalInput.value = 0;
                    costoComisionInput.readOnly = true;
                    costoLocalInput.readOnly = true;
                } else {
                    // Configurar costo_comision y costo_local
                    costoEmpInput.readOnly = false;
                    costoComisionInput.value = 0.6;
                    costoLocalInput.value = 1.0;
                    costoComisionInput.readOnly = true;
                    costoLocalInput.readOnly = true;
                }

                // Actualizar costo total
                actualizarCostoTotal();
            });

            // Actualizar costo total en tiempo real
            function actualizarCostoTotal() {
                const costoEmp = parseFloat(costoEmpInput.value) || 0;
                const costoComision = parseFloat(costoComisionInput.value) || 0;
                const costoLocal = parseFloat(costoLocalInput.value) || 0;
                const cantidad = parseInt(cantidadInput.value) || 1;

                const total = (costoEmp + costoComision + costoLocal) * cantidad;
                costoTotalInput.value = total.toFixed(2);
            }

            // Escuchar cambios en los campos relevantes
            costoEmpInput.addEventListener('input', actualizarCostoTotal);
            cantidadInput.addEventListener('input', actualizarCostoTotal);
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Obtén todos los valores de costo total de la tabla
            const totalServicios = Array.from(document.querySelectorAll('.total-servicio')).map(function(element) {
                return parseFloat(element.textContent.trim()) || 0;
            });

            // Sumar los valores de los costos totales
            const totalCosto = totalServicios.reduce((acc, currentValue) => acc + currentValue, 0);

            // Asignar la suma al campo oculto
            document.getElementById('costo_total_hidden').value = totalCosto.toFixed(2);
        });
    </script>

    <div class="container mt-4">
        <div class="row">
            <!-- Card con detalles de la orden -->
            <div class="col-4">
                <div class="card">
                    <br>
                    <center>
                        <h4>Datos de cliente y la orden
                        </h4>
                    </center>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title">Detalles de la Orden</h5>

                                <p><strong>Fecha:</strong> {{ $orden->fecha_orde }}</p>
                                <p><strong>Hora:</strong> {{ $orden->hora_orde }}</p>
                                <p><strong>Estado:</strong> {{ $orden->estado_orde }}</p>


                                <!-- Selección del Método de Pago -->
                            </div>
                            <div class="col-6">
                                <h5 class="card-title">Detalles del cliente</h5>


                                <p><strong>Cliente:</strong> {{ $cliente->nombre_cli }}</p>
                                <p><strong>Telefono:</strong> {{ $cliente->telefono_cli }}</p>
                                <p><strong>Placa:</strong> {{ $cliente->placa_cli }}</p>
                                <p><strong>Cedula:</strong> {{ $cliente->cedula_cli }}</p>
                                <p><strong>Numero Cuenta:</strong> {{ $cliente->ncuenta_cli }}</p>



                                <!-- Selección del Método de Pago -->
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="col-8">
                <div class="card">
                    <br>
                    <center>
                        <h4>Escojer el servicio solicitado
                        </h4>
                    </center>
                    <div class="card-body">

                        <form id="form-servicios" method="POST" action="{{ route('detalles.guardar') }}">
                            @csrf <!-- Importante para Laravel, agrega un token CSRF para seguridad -->
                            <button type="button" id="addRow" class="btn btn-success">Agregar Fila</button>
                            <table class="table" id="tabla-servicios">
                                <thead>
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Costo Original</th>
                                        <th>Costo Total</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <input type="hidden" name="fk_id_ord_pag" value="{{ $orden->id_or_pa }}" />
                                    <input type="hidden" name="id_cli" value="{{ $id_cli }}" />
                                    <input type="hidden" name="id_or_pa" value="{{ $id_or_pa }}" />
                                    <tr class="fila">
                                        <td>
                                            <input type="hidden" name="costo_comicion[]" class="costo_comicion" readonly />
                                            <input type="hidden" name="costo_local[]" class="costo_local" readonly />

                                            <select class="form-select" name="fk_id_ser[]">
                                                <option selected>Seleccione</option>
                                                @foreach ($servicios as $servicio)
                                                    <option value="{{ $servicio->id_ser }}">{{ $servicio->nombre_ser }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" class="form-control costo_emp" name="costo_emp[]"
                                                step="0.01" min="1" /></td>
                                        <td><input type="number" class="form-control costo_total" name="costo_total[]"
                                                readonly step="0.01" min="0" /></td>
                                        <td><button type="button" class="btn btn-danger removeRow">Eliminar</button></td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const tablaServicios = document.getElementById('tableBody'); // Contenedor de las filas

                function calcularValoresEnFila(row) {
                    const costoOriginal = parseFloat(row.querySelector('.costo-original')?.value || 0);
                    const cantidad = parseInt(row.querySelector('.cantidad')?.value || 1);
                    const servicioSeleccionado = row.querySelector('.form-select')?.selectedOptions[0]?.text.trim()
                        .toUpperCase();
                    const costoEmp = parseFloat(row.querySelector('.costo_emp')?.value || 0); // Nuevo campo a sumar

                    let comision = 0;
                    let costoLocal = 0;

                    if (servicioSeleccionado.includes("RECARGA")) {
                        comision = 0;
                        costoLocal = 0;
                    } else {
                        comision = 0.60;
                        costoLocal = 1.00;
                    }

                    let costoTotal = (costoOriginal + comision + costoLocal) * cantidad;
                    costoTotal += costoEmp; // Sumar el costo_emp al costo_total

                    row.querySelector('.costo_comicion').value = comision.toFixed(2);
                    row.querySelector('.costo_local').value = costoLocal.toFixed(2);
                    row.querySelector('.costo_total').value = costoTotal.toFixed(2);
                }

                function recalcularTabla() {
                    tablaServicios.querySelectorAll('tr').forEach(row => calcularValoresEnFila(row));
                }

                // Evento para cambios en cualquier fila (costo, cantidad, servicio o costo_emp)
                tablaServicios.addEventListener('input', function(event) {
                    const target = event.target;
                    if (target.matches('.costo-original, .cantidad, .form-select, .costo_emp')) {
                        const row = target.closest('tr');
                        calcularValoresEnFila(row);
                    }
                });

                // Evento para agregar filas dinámicamente
                document.getElementById('addRow').addEventListener('click', function() {
                    let newRow = document.querySelector('.fila').cloneNode(true);
                    newRow.querySelectorAll('input').forEach(input => input.value = ""); // Limpia valores
                    tablaServicios.appendChild(newRow);
                });

                // Evento para eliminar filas dinámicamente
                tablaServicios.addEventListener('click', function(event) {
                    if (event.target.classList.contains('removeRow')) {
                        if (tablaServicios.querySelectorAll('tr').length > 1) {
                            event.target.closest('tr').remove();
                        } else {
                            alert('Debe haber al menos una fila.');
                        }
                    }
                });
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.getElementById('form-servicios').addEventListener('submit', function(event) {
                event.preventDefault(); // Evita el envío del formulario si hay errores

                let inputsRequeridos = document.querySelectorAll('#form-servicios input');
                let camposVacios = [];

                inputsRequeridos.forEach(input => {
                    if (input.value.trim() === '') {
                        camposVacios.push(input.name); // Guardamos el nombre del campo vacío
                    }
                });

                if (camposVacios.length > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos vacíos',
                        text: 'Por favor, completa todos los campos antes de enviar el formulario.',
                        confirmButtonText: 'OK'
                    });
                } else {
                    this.submit(); // Si todo está bien, enviamos el formulario
                }
            });
        </script>
        <div class="row">
            <div class="card">
                <br>
                <div id="tabla-detalles-container">
                    @include('detalles._tabla-detalles', ['detalles' => $detalles])
                    <center>
                        <div>
                            <strong>Total a pagar: </strong> $<span id="total-a-pagar">0.00</span>
                        </div>
                </div>
                </center>
                <div class="card-body">
                    <div class="row">
                        <div class="col-10">
                            <form action="{{ route('ordenes.actualizar', ['id_or_pa' => $orden->id_or_pa]) }}"
                                method="post">
                                @csrf
                                <input type="hidden" id="costo_total_hidden" name="costo_total" value="">
                                <input type="text" value="CANCELADO" hidden id="estado_orde" name="estado_orde">
                                <input hidden value="{{ $orden->id_or_pa }}" hidden id="fk_id_or_pa" name="fk_id_or_pa">

                                <div class="row">
                                    <div class="col-6">

                                        <label for="metodo_pago" class="form-label">Método de Pago</label>
                                        <select class="form-select" id="metodo_pago" name="metodo_pago"
                                            onchange="mostrarCampos()">
                                            <option value="" selected disabled>Seleccione uno</option>
                                            <option value="EFECTIVO">EFECTIVO</option>
                                            <option value="TRANSFERENCIA">TRANSFERENCIA</option>
                                            <option value="MIXTO">MIXTO</option>
                                        </select>


                                    </div>
                                    <div class="col-5">


                                        <div class="row">
                                            <div class="col-10">
                                                <label for="pago-cliente">Monto</label>
                                                <input type="number" class="form-control" id="pago-cliente"
                                                    placeholder="Pago de cliente" />
                                                <br>
                                                <h6>Total de cambio es: $<span id="cambio-cliente">0.00</span></h6>

                                            </div>

                                            <script>
                                                // Obtenemos los elementos
                                                const inputPago = document.getElementById('pago-cliente');
                                                const totalAPagar = document.getElementById('total-a-pagar');
                                                const cambioCliente = document.getElementById('cambio-cliente');

                                                // Evento cuando el cliente escribe
                                                inputPago.addEventListener('input', function() {
                                                    // Convertimos los valores a número
                                                    const total = parseFloat(totalAPagar.textContent);
                                                    const pagado = parseFloat(inputPago.value);

                                                    // Verificamos que el pago sea válido
                                                    if (!isNaN(pagado) && pagado >= total) {
                                                        const cambio = (pagado - total).toFixed(2);
                                                        cambioCliente.textContent = cambio;
                                                    } else {
                                                        cambioCliente.textContent = '0.00';
                                                    }
                                                });
                                            </script>


                                        </div>

                                    </div>


                                </div>


                                <!-- Select de bancos para TRANSFERENCIA y MIXTO -->
                                <div id="div_banco" class="mb-4" style="display: none;">
                                    <label for="banco" class="form-label">Seleccione Banco</label>
                                    <select required class="form-select" id="banco" name="banco">
                                        <option value="" selected disabled>Seleccione un banco</option>
                                        <!-- Opciones de bancos cargadas por JavaScript -->
                                    </select>
                                </div>

                                <!-- Input para valor en efectivo (MIXTO) -->
                                <div id="div_valor_efectivo" class="mb-4" style="display: none;">
                                    <label for="valor_efectivo" class="form-label">Valor en Efectivo</label>
                                    <input step="0.01" min="0" type="number" class="form-control"
                                        id="valor_efectivo" name="valor_efectivo"
                                        placeholder="Ingrese el valor en efectivo">
                                </div>

                                <!-- Input para valor en transferencia (MIXTO) -->
                                <div id="div_valor_trasferencia" class="mb-4" style="display: none;">
                                    <label for="valor_trasferencia" class="form-label">Valor en Transferencia</label>
                                    <input step="0.01" min="0" type="number" class="form-control"
                                        id="valor_trasferencia" name="valor_trasferencia"
                                        placeholder="Ingrese el valor en transferencia">
                                </div>

                                <button type="submit" class="btn btn-success">Terminar</button>
                            </form>

                            <script>
                                function mostrarCampos() {
                                    var metodoPago = document.getElementById("metodo_pago").value;
                                    var divBanco = document.getElementById("div_banco");
                                    var divValorEfectivo = document.getElementById("div_valor_efectivo");
                                    var divValorTransferencia = document.getElementById("div_valor_trasferencia");

                                    // Obtener los campos input
                                    var bancoSelect = document.getElementById("banco");
                                    var valorEfectivoInput = document.getElementById("valor_efectivo");
                                    var valorTransferenciaInput = document.getElementById("valor_trasferencia");

                                    // Resetear estilos y atributos
                                    divBanco.style.display = "none";
                                    divValorEfectivo.style.display = "none";
                                    divValorTransferencia.style.display = "none";

                                    bancoSelect.removeAttribute("required");
                                    valorEfectivoInput.removeAttribute("required");
                                    valorTransferenciaInput.removeAttribute("required");

                                    // Mostrar y configurar campos según el método de pago seleccionado
                                    if (metodoPago === "TRANSFERENCIA") {
                                        divBanco.style.display = "block";
                                        bancoSelect.setAttribute("required", "required");
                                        cargarBancos(); // Cargar los bancos activos
                                    } else if (metodoPago === "MIXTO") {
                                        divBanco.style.display = "block";
                                        divValorEfectivo.style.display = "block";
                                        divValorTransferencia.style.display = "block";
                                        bancoSelect.setAttribute("required", "required");
                                        valorEfectivoInput.setAttribute("required", "required");
                                        valorTransferenciaInput.setAttribute("required", "required");
                                        cargarBancos(); // Cargar los bancos activos
                                    }
                                }

                                function cargarBancos() {
                                    // Obtener los bancos desde la variable pasada por el controlador
                                    var bancos =
                                        @json($bancos); // Esta línea convierte el array de bancos en formato JSON y lo pasa a JavaScript
                                    var selectBanco = document.getElementById("banco");
                                    selectBanco.innerHTML =
                                        '<option value="" selected disabled>Seleccione un banco</option>'; // Limpiar opciones anteriores

                                    bancos.forEach(function(banco) {
                                        var option = document.createElement("option");
                                        option.value = banco.id_cuenta; // id de la cuenta bancaria

                                        // Concatenar nombre de cuenta, número de cuenta y saldo
                                        option.textContent = banco.banco_cuenta + ' - ' + banco.numero_cuenta + ' (Saldo: ' + banco.saldo +
                                            ')';

                                        // Agregar la opción al select
                                        selectBanco.appendChild(option);
                                    });
                                }
                            </script>
                        </div>
                        <div class="col-2">
                            <div class="col-2">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    <svg style="width: 50px;height:50px; " xmlns="http://www.w3.org/2000/svg"
                                        width="8" height="8" fill="currentColor" class="bi bi-calculator"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                                        <path
                                            d="M4 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zm0 4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z" />
                                    </svg>
                                </button>

                                <!-- Modal -->
                                <!-- Modal -->
                                <div class="modal fade" id="exampleModal" cla tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content shadow bg-dark text-white bg-dark text-white">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="exampleModalLabel">Calculadora
                                                    Multipagos Express</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">

                                                <!-- Display -->
                                                <input type="text" id="display"
                                                    class="form-control text-end mb-3 fs-4 bg-secondary text-white border-0"
                                                    disabled>

                                                <!-- Buttons -->
                                                <div class="row g-2">
                                                    <!-- Row 5 -->
                                                    <div class="col-6"><button class="btn btn-danger w-100"
                                                            onclick="clearDisplay()">C</button></div>
                                                    <div class="col-6"><button class="btn btn-secondary w-100"
                                                            onclick="deleteLast()">←</button></div>

                                                    <!-- Row 1 -->
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('7')">7</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('8')">8</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('9')">9</button></div>
                                                    <div class="col-3"><button class="btn btn-warning w-100"
                                                            onclick="appendValue('/')">÷</button></div>

                                                    <!-- Row 2 -->
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('4')">4</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('5')">5</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('6')">6</button></div>
                                                    <div class="col-3"><button class="btn btn-warning w-100"
                                                            onclick="appendValue('*')">×</button></div>

                                                    <!-- Row 3 -->
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('1')">1</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('2')">2</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('3')">3</button></div>
                                                    <div class="col-3"><button class="btn btn-warning w-100"
                                                            onclick="appendValue('-')">−</button></div>

                                                    <!-- Row 4 -->
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('0')">0</button></div>
                                                    <div class="col-3"><button class="btn btn-light w-100"
                                                            onclick="appendValue('.')">.</button></div>
                                                    <div class="col-3"><button class="btn btn-success w-100"
                                                            onclick="calculate()">=</button></div>
                                                    <div class="col-3"><button class="btn btn-warning w-100"
                                                            onclick="appendValue('+')">+</button></div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- JavaScript -->
                                <script>
                                    document.addEventListener('keydown', function(event) {
                                        const key = event.key;

                                        if (!document.getElementById('exampleModal').classList.contains('show')) return;

                                        if (!isNaN(key) || ['+', '-', '*', '/', '.'].includes(key)) {
                                            appendValue(key);
                                        } else if (key === 'Enter') {
                                            event.preventDefault();
                                            calculate();
                                        } else if (key === 'Backspace') {
                                            deleteLast();
                                        } else if (key.toLowerCase() === 'c') {
                                            clearDisplay();
                                        }
                                    });

                                    function appendValue(val) {
                                        document.getElementById("display").value += val;
                                    }

                                    function clearDisplay() {
                                        document.getElementById("display").value = '';
                                    }

                                    function deleteLast() {
                                        let current = document.getElementById("display").value;
                                        document.getElementById("display").value = current.slice(0, -1);
                                    }

                                    function calculate() {
                                        try {
                                            document.getElementById("display").value = eval(document.getElementById("display").value).toFixed(2);
                                        } catch {
                                            document.getElementById("display").value = "Error";
                                        }
                                    }
                                    // // Hacer modal arrastrable
                                    // dragElement(document.getElementById("exampleModal"));

                                    // function dragElement(elmnt) {
                                    //     let pos1 = 0,
                                    //         pos2 = 0,
                                    //         pos3 = 0,
                                    //         pos4 = 0;
                                    //     const header = elmnt.querySelector(".modal-header");

                                    //     if (header) {
                                    //         header.style.cursor = "move";
                                    //         header.onmousedown = dragMouseDown;
                                    //     }

                                    //     function dragMouseDown(e) {
                                    //         e = e || window.event;
                                    //         e.preventDefault();
                                    //         pos3 = e.clientX;
                                    //         pos4 = e.clientY;
                                    //         document.onmouseup = closeDragElement;
                                    //         document.onmousemove = elementDrag;
                                    //     }

                                    //     function elementDrag(e) {
                                    //         e = e || window.event;
                                    //         e.preventDefault();
                                    //         pos1 = pos3 - e.clientX;
                                    //         pos2 = pos4 - e.clientY;
                                    //         pos3 = e.clientX;
                                    //         pos4 = e.clientY;
                                    //         elmnt.style.position = "absolute";
                                    //         elmnt.style.margin = "0"; // Quitar margen por defecto
                                    //         elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
                                    //         elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
                                    //         elmnt.style.zIndex = "1055"; // Asegura que esté sobre fondo oscuro
                                    //     }

                                    //     function closeDragElement() {
                                    //         document.onmouseup = null;
                                    //         document.onmousemove = null;
                                    //     }
                                    // }
                                </script>


                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
        <style>
            /* Asegúrate de que el contenedor ocupe todo el ancho posible */
            .choices__container {
                width: 100%;
            }

            /* Estilo para la caja de búsqueda de 'Choices' */
            .choices__input {
                font-size: 14px;
                padding: 10px;
                height: 40px;
                border-radius: 5px;
                border: 1px solid #ccc;
                box-sizing: border-box;
            }

            /* Ajusta la lista de opciones para que se vea bien */
            .choices__list {
                max-height: 300px;
                overflow-y: auto;
            }

            /* Estilo de las opciones */
            .choices__item {
                padding: 8px;
                font-size: 14px;
                background-color: #f8f8f8;
                border: 1px solid #ddd;
                border-radius: 4px;
                margin: 2px 0;
            }

            /* Mejorar la visibilidad de las opciones seleccionadas */
            .choices__item--selectable {
                background-color: #fafafa;
            }

            /* Estilo del contenedor cuando está en foco */
            .choices__input--cloned {
                border-color: #007bff;
            }

            /* Mejorar el estilo de la opción seleccionada */
            .choices__item--selected {
                background-color: #007bff;
                color: white;
            }

            /* Ajuste para hacer que se vea bien en pantallas pequeñas */
            @media (max-width: 768px) {
                .choices__input {
                    font-size: 12px;
                    padding: 8px;
                }
            }
        </style>
    @endsection
