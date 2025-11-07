@extends('admin.app') <!-- Asegúrate de tener un layout principal -->

@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">INFORMACIÓN</p>
</div>
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5 class="text-secondary">Datos personales</h5>
                    <p><strong>Nombre:</strong> {{ $datos->nombre_usuario }}</p>
                    <p><strong>Correo:</strong> {{ $datos->correo_usuario }}</p>
                    <p><strong>Teléfono:</strong> {{ $datos->telefono_usuario }}</p>
                    <p><strong>Estado:</strong> 
                        <span class="badge bg-{{ $datos->estado_usuario === 'ACTIVO' ? 'success' : 'danger' }}">
                            {{ $datos->estado_usuario }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <h5 class="text-secondary">Información de la sucursal</h5>
                    <p><strong>Sucursal:</strong> {{ $datos->nombre_sucursal }}</p>
                    {{-- <p><strong>ID Sucursal:</strong> {{ $datos->id_sucursal }}</p> --}}
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-secondary">Detalles de la caja</h5>
                    <p><strong>Caja actual:</strong> {{ $datos->nombre_caja }}</p>
                    {{-- <p><strong>ID Caja:</strong> {{ $datos->id_caja }}</p> --}}
                    <p><strong>Saldo actual:</strong> ${{ number_format($datos->saldo_actual_caja, 2) }}</p>
                    <p><strong>Estado caja:</strong> 
                        <span class="badge bg-{{ $datos->estado_caja === 'ACTIVA' ? 'success' : 'danger' }}">
                            {{ $datos->estado_caja }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <h5 class="text-secondary">Última actividad</h5>
                    <p><strong>Último cambio de caja:</strong> 
                        {{ $datos->ultimo_cambio ? $datos->ultimo_cambio : 'No registrado' }}
                    </p>
                </div>
            </div>
        </div>

    </div>
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <center>

                <h4 class="mb-0">Cambio de sucursal/caja</h4>
            </center>
        </div>
        <div class="card-body">
          <form action="{{ route('caja.actualizarEmp',['id_usu'=>$datos->id_caja]) }}" method="post">
     
            @csrf
            <div class="row"  id="empleado-fields">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="fk_id_suc" class="form-label">Sucursal</label>
                        <select class="form-select @error('fk_id_suc') is-invalid @enderror" name="fk_id_suc" id="fk_id_suc" onchange="fetchCajasDisponibles()">
                            <option value="" selected>Seleccione una</option>
                            @foreach ($sucursales as $sucursal)
                                <option value="{{ $sucursal->id_suc }}" {{ old('fk_id_suc') == $sucursal->id_suc ? 'selected' : '' }}>
                                    {{ $sucursal->nombre_suc }}
                                </option>
                            @endforeach
                        </select>
                        @error('fk_id_suc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-6">
                    <div class="mb-3">
                        <label for="fk_id_caja" class="form-label">Caja</label>
                        <select class="form-select @error('fk_id_caja') is-invalid @enderror" name="fk_id_caja" id="fk_id_caja">
                            <option value="" selected>Seleccione una sucursal primero</option>
                        </select>
                        @error('fk_id_caja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
               <div class="row">
                <center>
                    <br>
                    <button type="submit" class="btn btn-primary"> Cambiar</button>
                </center>
               </div>
            </div>
          </form>
        </div>

    </div>
</div>

<script>


    function fetchCajasDisponibles() {
    const sucursalId = document.getElementById('fk_id_suc').value;  // Obtener el ID de la sucursal seleccionada
    const cajaSelect = document.getElementById('fk_id_caja');  // Obtener el select de las cajas
    console.log(sucursalId)

    if (sucursalId) {
        // Generar la URL con el ID de la sucursal
        const url = `{{ url('cajas/disponibles') }}/${sucursalId}`;

        // Hacer la solicitud fetch a la ruta generada
        fetch(url)
            .then(response => response.json())  // Convertir la respuesta a JSON
            .then(data => {
                cajaSelect.innerHTML = '<option value="">Seleccione una caja</option>';  // Vaciar el select y agregar un placeholder

                // Verificar si hay datos (cajas disponibles)
                if (data.length > 0) {
                    // Iterar sobre los datos de las cajas y agregar opciones al select
                    data.forEach(caja => {
                        cajaSelect.innerHTML += `<option value="${caja.id_caja}">${caja.nombre_caja}</option>`;
                    });
                } else {
                    cajaSelect.innerHTML += `<option value="">No hay cajas disponibles</option>`;
                }
            })
            .catch(error => {
                console.error('Error al cargar las cajas:', error);  // Mostrar el error si algo falla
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
@endsection
