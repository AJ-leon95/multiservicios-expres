@extends('admin.app')

@section('content')
    <div class="px-4">
        <div class="py-4 px-4">
            <p class="fs-4 text-gray-800 fw-semibold">ACTIVIDAD EMPLEADO</p>
        </div>

        <div class="card">
            <div class="card-body">
                @livewire('employees.activities-employes')
                <hr>
                @livewire('cajas.admin-cajas')
            </div>
        </div>
    </div>
@endsection

