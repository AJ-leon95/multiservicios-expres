@extends('admin.app')

@section('content')


<main class="content">
    <div class="container-fluid p-0">

        <div class="mb-3">
            <h1 class="h3 d-inline align-middle">{{ strtoupper($empresa->nombre) }}</h1>
         
        </div>
        <div class="row">
            

            <div class="col-12 col-md-12">
                <div class="card">
                    {{-- <img class="card-img-top" src="{{ asset('plantilla/img/photos/unsplash-2.jpg') }}" alt="Unsplash"> --}}
                    {{-- <div class="card-header">
                        <h5 class="card-title mb-0">{{ $empresa->nombre }}</h5>
                    </div> --}}
                    <div class="card-body">
                        <p class="card-text">Ruc:{{ $empresa->ruc }}</p>
                        <hr>
                        <h4>Parametros de empresa</h4>
                        <p class="card-text">Hora de entrada empleado: {{ $empresa->hora_entrada }}</p>
                        <p class="card-text">Hora de salida empleado: {{ $empresa->hora_salida }}</p>
                        <a href="{{ route('editar.empresa', ['id_emp' => $empresa->id_emp]) }}" class="btn btn-primary">Editar</a>
                    </div>
                </div>
            </div>

            

    </div>
</main>



@endsection