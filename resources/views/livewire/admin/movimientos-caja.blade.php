<div>
    <div class="">
        <div class="shadow-lg rounded bg-white">
            <div class="px-4 d-flex gap-4 py-4">
                <div>
                    <input type="text" wire:model.live='search' class="form-control" placeholder="Buscar.....">
                </div>
            </div>
        </div>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Movimiento</th>
                <th scope="col">Monto</th>
                <th scope="col">Descripción</th>
                <th scope="col">Fecha</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($movimientos as $item)
                <tr>
                    <th scope="row">{{ $item->tipo_movimiento }}</th>
                    <td>{{ $item->monto }}</td>
                    <td>{{ $item->descripcion }}</td>
                    <td>{{ $item->fecha_movimiento }}</td>
                    <td class="text-center">
                        @if ($item->fk_id_or_pa)
                            <a href="#" type="button" data-bs-toggle="modal"
                                data-bs-target="#exampleModal{{ $caja }}"
                                wire:click='show({{ $item->fk_id_or_pa }})'>
                                <i class="fa-solid fa-eye text-success"></i>
                            </a>
                        @else
                            SIN ORDEN
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModal{{ $caja }}" tabindex="-1"
        aria-labelledby="exampleModalLabel{{ $caja }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel{{ $caja }}">Detalles</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Total de orden: ${{ $total }} USD</p>
                    <p>Estado: {{ $estado }}</p>
                    <p>Fecha: {{ $fecha }}</p>
                    <p>Metodo de pago: {{ $metodo_pago }}</p>
                    <p>Vendedor: {{ $vendedor }}</p>
                    <p>Cliente: {{ $cliente }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>
