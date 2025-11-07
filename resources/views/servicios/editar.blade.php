@extends('admin.app')
@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">EDITAR SERVICIO</p>
</div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('servicios.actualizar',["id_ser"=>$servicios->id_ser]) }}" method="post">
                <div class="row">
                
                    @csrf
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="codigo_ser" class="form-label">Codigo</label>
                            <input value="{{ $servicios->codigo_ser }}"  type="text" class="form-control" name="codigo_ser" id="codigo_ser" placeholder="" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_ser" class="form-label">Nombre</label>
                            <input value="{{ $servicios->nombre_ser }}" type="text" class="form-control" name="nombre_ser" id="nombre_ser" placeholder="" />
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="descripcion_ser" class="form-label">Descripción</label>
                            <input value="{{ $servicios->descripcion_ser }}" type="text" class="form-control" name="descripcion_ser" id="descripcion_ser"
                                placeholder="" />
                        </div>

                    </div>
                
                    <center>
                        <button class="btn btn-warning" type="submit">Actualizar</button>
                        <a name="" id="" class="btn btn-danger" href="{{ route('servicios.index') }}" role="button">Cancelar</a>

                    </center>
                </div>
            </form>
        </div>
    </div>
@endsection
