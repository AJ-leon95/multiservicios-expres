@extends('admin.app')
@section('content')
<style>
    .text-PENDIENTE {
        color: red;
        font-weight: bold;
    }

    .text-CANCELADO {
        color: green;
        font-weight: bold;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
</style>
<div class="container mt-4">
    <!-- Información de la Orden de Pago -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4>Detalles de la Orden de Pago</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Cliente:</strong> {{ $orden->cliente->nombre_cli }}</p>
                    <p><strong>Metodo de Pago:</strong> {{ $orden->metodo_pago }}</p>
                    <p><strong>Fecha de la Orden:</strong> {{ $orden->fecha_orde }}</p>
                    <p><strong>Hora de la Orden:</strong> {{ $orden->hora_orde }}</p>
                    <p><strong>Total:</strong> ${{ number_format($orden->total_orden, 2) }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Estado:</strong>
                        @if($orden->estado_orde == 'CANCELADO')
                        <span class="badge bg-danger">No Pagado</span>
                        @elseif($orden->estado_orde == 'FINALIZADO')
                        <span class="badge bg-success">Pagado</span>
                        @else
                        <span class="badge bg-warning">{{ $orden->estado_orde }}</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-4">
                    <!-- Agregar cualquier otra información relevante si es necesario -->
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Servicios -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5>Servicios Realizados</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Costo Original</th>
                        <th>Costo Final</th>
                        <th>Estado</th>

                        <th>Seleccionar Cuenta</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detalles as $detalle)
                    <tr>
                        <td colspan="7">
                            <form method="POST" action="{{ route('detalles.pagos') }}" class="form-pago">
                                @csrf
                                <div class="row">
                                    <div class="col">{{ $detalle->servicio->nombre_ser }}</div>
                                    <div class="col">{{ $detalle->costo_emp + $detalle->costo_comicion }}</div>
                                    <div class="col">
                                        <input type="number" name="costo_emp" min="0" step="0.01" class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <span class="{{ $detalle->estado_det == 'PENDIENTE' ? 'text-PENDIENTE' : 'text-CANCELADO' }}">
                                            {{ ucfirst($detalle->estado_det) }}
                                        </span>
                                    </div>
                                    <div class="col">
                                        <input type="hidden" name="id_det_ord" value="{{ $detalle->id_det_ord }}">
                                        <input type="hidden" name="costo_total" value="{{ $detalle->costo_emp + $detalle->costo_comicion }}">
                                        <select name="id_cuenta" class="form-control" required>
                                            <option value="">Seleccionar Cuenta</option>
                                            @foreach($cuentas as $cuenta)
                                            <option value="{{ $cuenta->id_cuenta }}">{{ $cuenta->banco_cuenta }} - {{ $cuenta->saldo }} disponible</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col">
                                        @if (auth()->user()->perfil_usu === 'EMPLEADO' && $detalle->estado_det == 'PENDIENTE')
                                        <button type="button" class="btn btn-primary btn-pagar">Pagar</button>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn-pagar').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');
                if (!form) {
                    console.error('No se encontró el formulario');
                    return;
                }

                Swal.fire({
                        title: "Antes de confirmar la transacción, asegúrese de revisar cuidadosamente los valores.",
                    text: "Esta acción registrará el pago.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, pagar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                      
                    }
                });
            });
        });
    });
</script>