@extends('admin.app')

@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">EDITAR CUENTA</p>
</div>
    <div class="card">
        <form action="{{ route('cuentas.actualizar',['id_cuenta'=>$cuenta->id_cuenta]) }}" method="post">
            @csrf
            <div class="card-body">

                <!-- Campo oculto fk_id_emp (empresa relacionada) -->
                <input value="{{ $cuenta->fk_id_emp }}" hidden name="fk_id_emp" id="fk_id_emp" value="1" />

                <div class="row">
                    <!-- Nombre de la cuenta -->
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_cuenta" class="form-label">Nombre de la cuenta</label>
                            <input value="{{ $cuenta->nombre_cuenta }}" type="text" class="form-control @error('nombre_cuenta') is-invalid @enderror"
                                name="nombre_cuenta" id="nombre_cuenta" placeholder="Ingrese el nombre de la cuenta"
                                value="{{ old('nombre_cuenta') }}" />
                            @error('nombre_cuenta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Número de cuenta -->
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="numero_cuenta" class="form-label">Número de cuenta</label>
                            <input value="{{ $cuenta->numero_cuenta }}" type="number" class="form-control @error('numero_cuenta') is-invalid @enderror"
                                name="numero_cuenta" id="numero_cuenta" placeholder="Ingrese el número de la cuenta"
                                value="{{ old('numero_cuenta') }}" />
                            @error('numero_cuenta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Banco -->
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="banco_cuenta" class="form-label">Banco / Cooperativa</label>
                            <input value="{{ $cuenta->banco_cuenta }}" type="text" class="form-control @error('banco_cuenta') is-invalid @enderror"
                                name="banco_cuenta" id="banco_cuenta"
                                placeholder="Ingrese el nombre del banco o cooperativa" value="{{ old('banco_cuenta') }}" />
                            @error('banco_cuenta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Saldo -->
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="saldo" class="form-label">Saldo</label>
                            <input value="{{ $cuenta->saldo }}" type="text" class="form-control @error('saldo') is-invalid @enderror" name="saldo"
                                id="saldo" placeholder="Ingrese el saldo" value="{{ old('saldo') }}" />
                            @error('saldo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Estado de la cuenta -->
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="estado_cuenta" class="form-label">Estado de la cuenta</label>
                            <select class="form-select @error('estado_cuenta') is-invalid @enderror" name="estado_cuenta"
                                id="estado_cuenta">
                                <option value="{{ $cuenta->estado_cuenta }}" selected>{{ $cuenta->estado_cuenta }}</option>
                                <option value="ACTIVA" {{ old('estado_cuenta') == 'ACTIVA' ? 'selected' : '' }}>ACTIVA
                                </option>
                                <option value="INACTIVA" {{ old('estado_cuenta') == 'INACTIVA' ? 'selected' : '' }}>
                                    INACTIVA</option>
                            </select>
                            @error('estado_cuenta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <br><br>

                <!-- Botones -->
                <div class="row">
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                        <a href="{{ route('cuentas.index') }}" class="btn btn-danger">Cancelar</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
