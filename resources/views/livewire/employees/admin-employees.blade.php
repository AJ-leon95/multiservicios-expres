<div>
    <div class="d-flex justify-content-end mb-3">
        @if (auth()->user()->perfil_usu === 'ADMINISTRADOR')
            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#exampleModal" type="button">
                <i class="fa-regular fa-square-plus"></i> Nuevo
            </button>
        @endif
    </div>
    <div class="table-responsive">
        <table id="tbl" class="table table-light display nowrap table-hover" style="width:100%">
            <thead class="table table-success">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Empleado</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Caja</th>
                    <th scope="col">Cédula</th>
                    <th scope="col">H. inicio</th>
                    <th scope="col">H. fin</th>
                    <th scope="col">Cuenta</th>
                    <th scope="col">Sesión</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody wire:poll.1000ms>
                @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id_usu }}</td>
                        <td>
                            <span class="d-block fw-bold">{{ $usuario->nombre_usu }}</span>
                            <span class="d-block text-muted small">{{ $usuario->correo_usu }}</span>
                        </td>
                        <td><span
                                class="badge text-{{ $usuario->estado_usu === 'ACTIVO' ? 'bg-success' : 'bg-danger' }}"><i
                                    class="fa-regular fa-clock"></i> {{ $usuario->estado_usu }}</span>
                        </td>
                        <td>{{ $usuario->telefono_usu }}</td>
                        <td>{{ $usuario->caja->nombre_caja }}</td>
                        <td>{{ $usuario->cedula_usu }}</td>
                        <td>{{ $usuario->hora_inicio_session ? \Carbon\Carbon::parse($usuario->hora_inicio_session)->format('H:i') : '' }}
                        </td>
                        <td>{{ $usuario->hora_fin_session ? \Carbon\Carbon::parse($usuario->hora_fin_session)->format('H:i') : '' }}
                        </td>
                        <td>{{ $usuario->ncuenta_usu }}</td>
                        <td><span class="badge text-bg-success"><i class="fa-regular fa-hourglass-half"></i>
                                {{ $usuario->getTiempoActivo() }}</span></td>
                        <td>
                            <button type="button" wire:click='show({{ $usuario->id_usu }})'
                                class="btn btn-xxl btn-warning"><i class="fa-solid fa-pen-to-square"></i></button>
                            <button type="button" wire:click="$dispatch('delete',{{ $usuario->id_usu }})"
                                class="btn btn-xxl btn-danger"><i class="fa-solid fa-trash-can"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $usuarios->links() }}
    </div>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Registrar Empleado</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" wire:submit="{{ $isEdit ? 'update' : 'save' }}">
                    <div class="modal-body">

                        <div class="">
                            <div class="mb-3">
                                <label for="nombre_usu" class="form-label">Nombre</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                    name="nombre" wire:model='nombre' placeholder="Ingrese el nombre del usuario">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="">
                            <div class="mb-3">
                                <label for="correo_usu" class="form-label">Correo</label>
                                <input type="email" class="form-control @error('correo') is-invalid @enderror"
                                    wire:model='correo' name="correo" placeholder="Ingrese el correo">
                                @error('correo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="">
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="number" class="form-control @error('telefono') is-invalid @enderror"
                                    wire:model='telefono' name="telefono" placeholder="Ingrese el número de teléfono">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="">
                            <div class="mb-3">
                                <label for="cedula_usu" class="form-label">Cédula</label>
                                <input type="number" class="form-control @error('cedula') is-invalid @enderror"
                                    wire:model='cedula' name="cedula" placeholder="Ingrese la cédula">
                                @error('cedula')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="text" class="form-control @error('password') is-invalid @enderror"
                                wire:model='password' name="password" placeholder="Ingrese la password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sucursal" class="form-label">Sucursal</label>
                            <select class="form-select @error('sucursal') is-invalid @enderror" name="sucursal"
                                wire:model.live='sucursal'>
                                <option value="" selected>Seleccione una</option>
                                @foreach ($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id_suc }}">
                                        {{ $sucursal->nombre_suc }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sucursal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="aja" class="form-label">Caja</label>
                            <select class="form-select @error('caja') is-invalid @enderror" wire:model='caja'
                                name="caja">
                                <option value="">Seleccione una sucursal primero</option>
                                @foreach ($cajas as $cajaItem)
                                    {{-- Cambiamos $caja por $cajaItem --}}
                                    <option value="{{ $cajaItem->id_caja }}"
                                        {{ $caja == $cajaItem->id_caja ? 'selected' : '' }}>
                                        {{ $cajaItem->nombre_caja }}
                                    </option>
                                @endforeach
                            </select>
                            @error('caja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <hr>
    <div class="py-4 px-4">
        <p class="fs-4 text-gray-800 fw-semibold">Historial</p>
        <br>
        <div class="table-responsive">
            <table id="tbl" class="table table-light display nowrap table-hover" style="width:100%">
                <thead class="table table-success">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Empleado</th>
                        <th scope="col">Sucursal</th>
                        <th scope="col">Caja</th>
                        <th scope="col">Inicio</th>
                        <th scope="col">Salida</th>
                        <th scope="col">Valor inicial</th>
                        <th scope="col">Total caja</th>
                    </tr>
                </thead>
                <tbody wire:poll.1000ms>
                    @foreach ($details as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>
                                <span class="d-block fw-bold">{{ $item->usuario }}</span>
                            </td>
                            <td><span class="d-block fw-bold">{{ $item->sucursal }}</span>
                            </td>
                            <td>{{ $item->caja }}</td>
                            <td>{{ $item->inicio }}</td>
                            <td>{{ $item->salida }}</td>
                            <td>{{ $item->valor_inicial }}
                            </td>
                            <td>{{ $item->valor_final }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@script
    <script>
        $wire.on('empleado-creado', () => {
            $('#exampleModal').modal('hide');

            setTimeout(() => {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
            }, 300);

            iziToast.success({
                title: 'Éxito',
                message: "Accion ejecutada con éxito",
                color: 'green',
                position: 'topRight',
                transitionIn: 'fadeIn',
                transitionOut: 'fadeOut',
            });
        });
        $wire.on('show-empleado', () => {
            $('#exampleModal').modal('show');
        });
        $wire.on('delete', (id) => {
            Swal.fire({
                title: "Estas segur@?",
                text: "No se pdra revertir!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, Eliminalo!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.dispatch('empleado-delete', {
                        id: id
                    });
                }
            });
        });
    </script>
@endscript
