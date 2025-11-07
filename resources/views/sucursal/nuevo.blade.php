@extends('admin.app')

@section('content')
    <div class="py-4 px-4">
        <p class="fs-4 text-gray-800 fw-semibold">NUEVA SUCURSAL</p>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('guardarDatos') }}" method="post">
                @csrf
                @foreach ($empresas as $empresa)
                    <input hidden ="text" class="form-control" name="fk_id_emp" id="fk_id_emp" value="{{ $empresa->id_emp }}" />
                @endforeach
                <div class="row">
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="nombre_suc" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre_suc" id="nombre_suc"
                                aria-describedby="helpId" placeholder="Ingrese el nombre" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="direccion_suc" class="form-label">Direccion</label>
                            <input type="text" class="form-control" name="direccion_suc" id="direccion_suc"
                                aria-describedby="helpId" placeholder="Ingrese la direccion" />
                        </div>

                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <label for="estado_suc" class="form-label">Estado</label>
                            <select class="form-select form-select" name="estado_suc" id="estado_suc">
                                <option selected>Seleccione una</option>
                                <option value="ACTIVA">ACTIVA</option>
                                <option value="INACTIVA">INACTIVA</option>

                            </select>
                        </div>

                    </div>

                </div>
                <br>
                <center>


                    <button class="btn btn-warning" type="submit">Guardar</button>
                    <a name="" id="" class="btn btn-danger" href="{{ route('sucursal.index') }}"
                        role="button">Cancelar</a>
                </center>
            </form>
        </div>
    </div>
@endsection
