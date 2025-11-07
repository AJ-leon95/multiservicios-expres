@extends('admin.app')

@section('content')
    <div class="px-4">
        <div class="py-4 px-4">
            <p class="fs-4 text-gray-800 fw-semibold">ADMINISTRACIÓN DE EMPLEADOS</p>
        </div>

        <div class="card">
            <div class="card-body">

                @livewire('employees.admin-employees')
            </div>
        </div>
    </div>
@endsection

