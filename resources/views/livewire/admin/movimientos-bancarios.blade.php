<div>
    <div class="py-2">
        <input type="text" class="form-control" wire:model.live='search' placeholder="Buscar......">
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Cuenta</th>
                <th scope="col">Número de cuenta</th>
                <th scope="col">Banco</th>
                <th scope="col">Estado</th>
                <th scope="col">Saldo</th>
                <th scope="col">Movimientos</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cuentas as $item)
                <tr>
                    <th scope="row">{{ strtoupper($item->nombre_cuenta) }}</th>
                    <td>{{ $item->numero_cuenta }}</td>
                    <td>{{ strtoupper($item->banco_cuenta) }}</td>
                    <td>{{ $item->estado_cuenta }}</td>
                    <td>{{ $item->saldo }}</td>
                    <td> <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#exampleModal" wire:click='show({{ $item->id_cuenta }})'>
                            Ver movimientos
                        </button></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <!-- Button trigger modal -->
    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Movimientos bancarios</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($movimientos)
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Cuenta</th>
                                    <th scope="col">Monto</th>
                                    <th scope="col">Banco</th>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Empleado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($movimientos as $movimiento)
                                    <tr>
                                        <th scope="row">{{ $movimiento->tipo_movimiento }}</th>
                                        <td>${{ $movimiento->monto }} USD</td>
                                        <td>{{ $movimiento->descripcion }}</td>
                                        <td>{{ $movimiento->fecha_movimiento }}</td>
                                        <td>{{ $movimiento->empleado->nombre_usu }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-danger">
                            Sin registros
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>
