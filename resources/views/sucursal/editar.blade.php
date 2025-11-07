@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">{{ strtoupper('EDITAR SUCURSAL'.' '. $sucursal->nombre_suc ) }}</p>
</div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('sucursal.actualizar',['id_suc'=>$sucursal->id_suc]) }}" method="post">
                @csrf
                <input hidden type="text" class="form-control" name="fk_id_emp" id="fk_id_emp" value="{{ $sucursal->fk_id_emp }}"/>

                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_suc" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre_suc" id="nombre_suc"
                                aria-describedby="helpId" placeholder="" value="{{ $sucursal->nombre_suc }}" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="direccion_suc" class="form-label">Direccion</label>
                            <input type="text" class="form-control" name="direccion_suc" id="direccion_suc"
                                aria-describedby="helpId" placeholder="" value="{{ $sucursal->direccion_suc }}" />
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="estado_suc" class="form-label">Estado</label>
                            <select class="form-select form-select" name="estado_suc" id="estado_suc">
                                <option selected value="{{ $sucursal->estado_suc }}">{{ $sucursal->estado_suc }}</option>
                                <option value="ACTIVA">ACTIVA</option>
                                <option value="INACTIVA">INACTIVA</option>
                            </select>
                        </div>

                    </div>
                </div>
                <br><br>
                <div class="row">
                    <center>
                        <button class="btn btn-warning" type="submit">Actualizar</button>
                        <a name="" id="" class="btn btn-danger" href="{{ route('sucursal.index') }}"
                            role="button">Cancelar</a>

                    </center>
                </div>
            </form>
        </div>
    </div>
@endsection
