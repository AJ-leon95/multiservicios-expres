@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">CREAR CAJA</p>
</div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('caja.guardar') }}" method="post">
                @csrf <!-- Asegura que el formulario sea seguro -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="nombre_caja" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre_caja" id="nombre_caja"
                                placeholder="Ingrese el nombre de la caja" required />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="saldo_inicial" class="form-label">Saldo inicial</label>
                            <input type="number" class="form-control" name="saldo_inicial" id="saldo_inicial"
                                step="0.01" min="0" placeholder="0.00" required />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="saldo_actual" class="form-label">Saldo Actual</label>
                            <input type="number" class="form-control" name="saldo_actual" id="saldo_actual" step="0.01"
                                min="0" placeholder="0.00" required />
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="estado_caja" class="form-label">Estado</label>
                            <select class="form-select" name="estado_caja" id="estado_caja" required>
                                <option value="" disabled selected>Seleccione uno</option>
                                <option value="ACTIVA">ACTIVA</option>
                                <option value="INACTIVA">INACTIVA</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fk_id_suc" class="form-label">Sucursal</label>
                            <select class="form-select" name="fk_id_suc" id="fk_id_suc" required>
                                <option value="" disabled selected>Seleccione una</option>
                                @foreach ($sucursal as $suc)
                                    <option value="{{ $suc->id_suc }}">{{ $suc->nombre_suc }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <br>
                <div class="row">
                    <center>
                        <button class="btn btn-warning" type="submit">Guardar</button>
                        <a class="btn btn-danger" href="{{ route('cajas.index') }}" role="button">Cancelar</a>
                    </center>
                </div>
            </form>
        </div>
    </div>
@endsection
