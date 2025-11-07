@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">EDITAR CLIENTE</p>
</div>
    <div class="card">
        <form action="{{ route('clientes.actualizar', ['id_cli' => $cliente->id_cli]) }}" method="post">{{--  --}}
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_cli" class="form-label">Nombre</label>
                            <input type="text" class="form-control @error('nombre_cli') is-invalid @enderror"
                                name="nombre_cli" id="nombre_cli" aria-describedby="helpId"
                                placeholder="Ingrese el nombre del usuario"
                                value="{{ old('nombre_cli', $cliente->nombre_cli) }}" />
                            @error('nombre_cli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="telefono_cli" class="form-label">Tipo documento</label>
                            <select name="tipo_doc" id="tipo_doc" class="form-select">
                                <option value="CEDULA"
                                    {{ old('tipo_doc', $cliente->tipo_doc) == 'CEDULA' ? 'selected' : '' }}>CEDULA</option>
                                <option value="PASAPORTE"
                                    {{ old('tipo_doc', $cliente->tipo_doc) == 'PASAPORTE' ? 'selected' : '' }}>PASAPORTE
                                </option>
                            </select>
                            @error('tipo_doc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    <div class="col-4">
                        <div class="mb-3">
                            <label for="cedula_cli" class="form-label">Cédula</label>
                            <input type="number" class="form-control @error('cedula_cli') is-invalid @enderror"
                                name="cedula_cli" id="cedula_cli" aria-describedby="helpId" placeholder="Ingrese la cédula"
                                value="{{ old('cedula_cli', $cliente->cedula_cli) }}" />
                            @error('cedula_cli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="placa_cli" class="form-label">Placa</label>
                            <input type="text" class="form-control @error('placa_cli') is-invalid @enderror"
                                name="placa_cli" id="placa_cli" aria-describedby="helpId" placeholder="Ingrese la placa"
                                value="{{ old('placa_cli', $cliente->placa_cli) }}" />
                            @error('placa_cli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="mb-3">
                            <label for="ncuenta_cli" class="form-label">Número de cuenta</label>
                            <input type="text" class="form-control @error('ncuenta_cli') is-invalid @enderror"
                                name="ncuenta_cli" id="ncuenta_cli" aria-describedby="helpId"
                                placeholder="Ingrese el número de cuenta"
                                value="{{ old('ncuenta_cli', $cliente->ncuenta_cli) }}" />
                            @error('ncuenta_cli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="telefono_cli" class="form-label">Teléfono</label>
                            <input type="number" class="form-control @error('telefono_cli') is-invalid @enderror"
                                name="telefono_cli" id="telefono_cli" aria-describedby="helpId"
                                placeholder="Ingrese el número de teléfono"
                                value="{{ old('telefono_cli', $cliente->telefono_cli) }}" />
                            @error('telefono_cli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <br>
                    <center>
                        <button class="btn btn-warning" type="submit">Actualizar</button>
                        <a class="btn btn-danger" href="{{ route('cliente.index') }}" role="button">Cancelar</a>
                    </center>
                </div>
            </div>
        </form>
    </div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const placaInput = document.getElementById("placa_cli");

        placaInput.addEventListener("input", function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>
