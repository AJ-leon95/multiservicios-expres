<div class="">
    <div class="d-flex px-4">
        <input type="text" class="form-control m-2" wire:model.live='search' placeholder="Buscar.......">
        <div></div>
    </div>
    @foreach ($cajas as $item)
        @if ($item->movimientos->count() > 0)
            <div class="py-2 px-4 m-2">
                <div class="p-2 shadow-lg rounded bg-light" x-data="{ show: false }">
                    <div class="d-flex px-4 align-items-center mt-2">
                        <div>
                            <p class="fs-3">
                                <i class="fa-solid fa-cash-register"></i> Caja: {{ $item->nombre_caja }}
                                <span
                                    class="badge text-bg-{{ $item->estado_caja == 'INACTIVA' ? 'danger' : 'success' }}">
                                    {{ $item->estado_caja }}
                                </span>
                            </p>
                            <p class="fs-4">
                                <i class="fa-solid fa-location-dot"></i> {{ $item->sucursal->nombre_suc }}
                            </p>
                            <p class="fs-5">
                                <i class="fa-solid fa-coins text-success"></i> Saldo actual: ${{ $item->saldo_actual }}
                                USD
                            </p>
                        </div>
                        <button type="button" class="btn btn-lg ms-auto" wire:click='section'>
                            <i class="fa-regular fa-square-plus text-primary" style="font-size: 2rem;"></i>
                        </button>
                    </div>
                    @if ($open)
                        <div class="bg-white shadow-lg rounded">
                            <hr>
                            <div class="p-4">
                                @livewire('admin.movimientos-caja', ['caja' => $item->id_caja], key('movimientos-caja-' . $item->id_caja))
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @endforeach
</div>
