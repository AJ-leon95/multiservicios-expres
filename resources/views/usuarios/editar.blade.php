@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">EDITAR ADMINISTRADOR / EMPLEADOS</p>
</div>
    <div class="card">
        <form action="{{ route('actualizar.usuario.admin',['id_usu'=>$usuario->id_usu]) }}" method="post">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_usu" class="form-label">Nombre</label>
                            <input value="{{ $usuario->nombre_usu }}" type="text" class="form-control" name="nombre_usu" id="nombre_usu"
                                aria-describedby="helpId" placeholder="ingrese el nombre del usuario" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="correo_usu" class="form-label">Correo</label>
                            <input value="{{ $usuario->correo_usu }}" type="email" class="form-control" name="correo_usu" id="correo_usu"
                                aria-describedby="helpId" placeholder="ingrese el correo" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="telefono_usu" class="form-label">Telefono</label>
                            <input value="{{ $usuario->telefono_usu }}" type="number" class="form-control" name="telefono_usu" id="telefono_usu"
                                aria-describedby="helpId" placeholder="ingrese el numero del telefono" />
                        </div>

                    </div>

                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="cedula_usu" class="form-label">Cedula</label>
                            <input value="{{ $usuario->cedula_usu }}" type="number" class="form-control" name="cedula_usu" id="cedula_usu"
                                aria-describedby="helpId" placeholder="" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="perfil_usu" class="form-label">Perfil</label>
                            <select class="form-select form-select" name="perfil_usu" id="perfil_usu" onchange="toggleSucursalField()">
                                <option value="{{ $usuario->perfil_usu }}" selected>{{ $usuario->perfil_usu }}</option>
                                <option value="ADMINISTRADOR">ADMINISTRADOR</option>
                                <option value="EMPLEADO">EMPLEADO</option>
                            </select>
                        </div>
                    </div>
                  
                </div>
                <div class="row">
                    
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="estado_usu" class="form-label">Estado</label>
                            <select class="form-select form-select" name="estado_usu" id="estado_usu">
                                <option value="{{ $usuario->estado_usu }}" selected></option>
                                <option value="ACTIVO" selected>ACTIVO</option>
                                <option value="INACTIVO">INACTIVO</option>
                            </select>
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
                                    <option value="ACTIVO" {{ old('estado_usu') == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                                    <option value="INACTIVO" {{ old('estado_usu') == 'INACTIVO' ? 'selected' : '' }}>INACTIVO</option>
                                </select>
                                @error('estado_usu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <br>
                    <center>
                        <button class="btn btn-warning" type="submit">Actualizar</button>
                        <a name="" id="" class="btn btn-danger" href="{{ route('usuarios.index') }}"
                            role="button">Cancelar</a>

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
console.log(cajaSelect);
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
