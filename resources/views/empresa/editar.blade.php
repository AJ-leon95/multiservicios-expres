@extends('admin.app')
@section('content')
    <div class="card">
        <center>
            <h3>Editar Empresa</h3>
        </center>
        <div class="card-body">
            <form action="{{ route('empresa.actualizar') }}" method="post">
                @csrf
                <div class="row">
                    <input type="text" class="form-control" name="id_emp" id="id_emp" hidden
                        value="{{ $empresa->id_emp }}" aria-describedby="helpId" placeholder="" />
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="nombre"
                                value="{{ $empresa->nombre }}" aria-describedby="helpId" placeholder="" />
                        </div>


                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="ruc" class="form-label">Ruc</label>
                            <input type="text" class="form-control" name="ruc" id="ruc"
                                value="{{ $empresa->ruc }}" aria-describedby="helpId" placeholder="" />
                        </div>
                    </div>
                </div>
                <div class="row py-2">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Hora de entrada</label>
                            <input type="time" class="form-control" name="hora_entrada" id="hora_entrada"
                                value="{{ $empresa->hora_entrada }}" placeholder="" />
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="ruc" class="form-label">Hora de salida</label>
                            <input type="time" class="form-control" name="hora_salida" id="hora_salida"
                                value="{{ $empresa->hora_salida }}" placeholder="" />
                        </div>
                    </div>
                </div>
                <br>
                <center>

                    <button name="" id="" class="btn btn-warning" type="submit">Actualizar</button>
                </center>

            </form>
        </div>
    </div>
@endsection
