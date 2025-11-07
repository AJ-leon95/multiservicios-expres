@extends('admin.app')

@section('content')
<div class="py-4 px-4">
    <p class="fs-4 text-gray-800 fw-semibold">CREAR SERVICIO</p>
</div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('servicios.guardar') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="codigo_ser" class="form-label">Codigo</label>
                            <input type="text" class="form-control" name="codigo_ser" id="codigo_ser" aria-describedby=""
                                placeholder="" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_ser" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre_ser" id="nombre_ser" aria-describedby=""
                                placeholder="" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="descripcion_ser" class="form-label">Descripción</label>
                            <input type="text" class="form-control" name="descripcion_ser" id="descripcion_ser"
                                aria-describedby="helpId" placeholder="" />
                        </div>
                    </div>
                </div>
                <center>
                    <br>
                    <button class="btn btn-warning"  type="submit">Guardar</button>
                    <a name="" id="" class="btn btn-danger" href="#" role="button">Cancelar</a>

                </center>
            </form>
        </div>
    </div>
@endsection
