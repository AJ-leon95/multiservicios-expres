@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">NUEVO ADMINISTRADOR / EMPLEADO</p>
</div>
    <div class="card">
        <form action="{{ route('guardar.usuario.admin') }}" method="post">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_usu" class="form-label">Nombre</label>
                            <input type="text" class="form-control @error('nombre_usu') is-invalid @enderror"
                                   name="nombre_usu" id="nombre_usu" placeholder="Ingrese el nombre del usuario"
                                   value="{{ old('nombre_usu') }}">
                            @error('nombre_usu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="correo_usu" class="form-label">Correo</label>
                            <input type="email" class="form-control @error('correo_usu') is-invalid @enderror"
                                   name="correo_usu" id="correo_usu" placeholder="Ingrese el correo"
                                   value="{{ old('correo_usu') }}">
                            @error('correo_usu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="telefono_usu" class="form-label">Teléfono</label>
                            <input type="number" class="form-control @error('telefono_usu') is-invalid @enderror"
                                   name="telefono_usu" id="telefono_usu" placeholder="Ingrese el número de teléfono"
                                   value="{{ old('telefono_usu') }}">
                            @error('telefono_usu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="cedula_usu" class="form-label">Cédula</label>
                            <input type="number" class="form-control @error('cedula_usu') is-invalid @enderror"
                                   name="cedula_usu" id="cedula_usu" placeholder="Ingrese la cédula"
                                   value="{{ old('cedula_usu') }}">
                            @error('cedula_usu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="perfil_usu" class="form-label">Perfil</label>
                            <select class="form-select @error('perfil_usu') is-invalid @enderror" name="perfil_usu" id="perfil_usu" onchange="toggleEmpleadoFields()">
                                <option value="" selected>Seleccione una</option>
                                <option value="ADMINISTRADOR" {{ old('perfil_usu') == 'ADMINISTRADOR' ? 'selected' : '' }}>ADMINISTRADOR</option>
                                <option value="EMPLEADO" {{ old('perfil_usu') == 'EMPLEADO' ? 'selected' : '' }}>EMPLEADO</option>
                            </select>
                            @error('perfil_usu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="contrasenia" class="form-label">Contraseña</label>
                            <input type="text" class="form-control @error('contrasenia') is-invalid @enderror"
                                   name="contrasenia" id="contrasenia" placeholder="Ingrese la contraseña"
                                   value="{{ old('contrasenia') }}">
                            @error('contrasenia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row" id="empleado-fields" style="display: none;">
                    <div class="col-4">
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
                    <div class="col-4">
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
                    <div  class="col-4">
                        <div class="mb-3">
                            <label for="estado_usu" class="form-label">Estado</label>
                            <select class="form-select @error('estado_usu') is-invalid @enderror" name="estado_usu" id="estado_usu">
                                <option value="INACTIVO" {{ old('estado_usu') == 'INACTIVO' ? 'selected' : '' }}>INACTIVO</option>
                                <option value="ACTIVO" {{ old('estado_usu') == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                              
                            </select>
                            @error('estado_usu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <br>
                    <center>
                        <button class="btn btn-warning" type="submit">Guardar</button>
                        <a class="btn btn-danger" href="{{ route('usuarios.index') }}" role="button">Cancelar</a>
                    </center>
                </div>
            </div>
        </form>
    </div>
@endsection

<script>
    function toggleEmpleadoFields() {
        const perfil = document.getElementById('perfil_usu').value;
        const empleadoFields = document.getElementById('empleado-fields');
        empleadoFields.style.display = perfil === 'EMPLEADO' ? 'block' : 'none';
    }

    function fetchCajasDisponibles() {
    const sucursalId = document.getElementById('fk_id_suc').value;  // Obtener el ID de la sucursal seleccionada
    const cajaSelect = document.getElementById('fk_id_caja');  // Obtener el select de las cajas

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
