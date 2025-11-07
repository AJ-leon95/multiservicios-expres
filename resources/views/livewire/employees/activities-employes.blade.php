<div>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">SUCURSAL</h5>
                        </div>

                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="briefcase"></i>

                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3">{{ $empleado->sucursal->nombre_suc }}</h1>
                    <div class="mb-0">
                        <span class="text-danger"> <i
                                class="mdi mdi-arrow-bottom-right"></i>{{ $empleado->caja->nombre_caja }}</span>
                        <span class="text-muted">{{ $empleado->sucursal->direccion_suc }}</span>

                    </div>
                </div>
            </div>
        </div>
        <?php
        $saldo = $empleado->caja->saldo_actual;
        $billetes = [50, 20, 10, 5, 1]; // Billetes disponibles
        $monedas = [0.25, 0.1, 0.05, 0.01]; // Monedas disponibles
        
        $billetesResult = [];
        $monedasResult = [];
        
        // Calcular billetes
        foreach ($billetes as $billete) {
            $cantidadBilletes = floor($saldo / $billete);
            if ($cantidadBilletes > 0) {
                $billetesResult[] = ['billete' => $billete, 'cantidad' => $cantidadBilletes];
                $saldo -= $cantidadBilletes * $billete;
            }
        }
        
        // Calcular monedas
        foreach ($monedas as $moneda) {
            $cantidadMonedas = floor($saldo / $moneda);
            if ($cantidadMonedas > 0) {
                $monedasResult[] = ['moneda' => $moneda, 'cantidad' => $cantidadMonedas];
                $saldo -= $cantidadMonedas * $moneda;
            }
        }
        ?>
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">CAJA</h5>
                        </div>

                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="users"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3">${{ $empleado->caja->saldo_actual }} USD</h1>
                    <div class="mb-0">
                        {{-- <span class="text-success"> <i class="mdi mdi-arrow-bottom-right"></i> 6.65% </span> --}}
                        <span class="text-muted">Saldo inicial: ${{ $empleado->caja->inicial }} USD</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card col">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">BILLETES EN CAJA</h5>
                        </div>

                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                    @foreach ($billetesResult as $billete)
                        <li>{{ $billete['cantidad'] }} billetes de ${{ $billete['billete'] }} USD</li>
                    @endforeach
                    {{-- <h1 class="mt-1 mb-3">{{ $billetesResult }}</h1> --}}
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">ÓRDENES DE PAGO</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                    @foreach ($monedasResult as $moneda)
                        <li>{{ $moneda['cantidad'] }} monedas de ${{ number_format($moneda['moneda'], 2) }} USD</li>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row py-4">
        <div class="mb-0">
            <div class="text-center gap-3">
                <button wire:click="togglePlayPause" class="btn btn-lg {{ $isPlaying ? 'btn-danger' : 'btn-success' }}">
                    <i class="fas {{ $isPlaying ? 'fa-pause' : 'fa-play' }}"></i>
                    {{ $isPlaying ? 'Terminar jornada' : 'Empezar jornada laboral' }}
                </button>
                @if ($empleado->hora_fin_session)
                    <a href="{{ route('reporteCaja') }}" class="btn btn-lg btn-warning">
                        DESCARGAR REPORTE
                    </a>
                @endif
            </div>

        </div>
        <div>
            <p>HORA DE INICIO LABORAL: {{ $inicio }}</p>
            <p>HORA DE FIN LABORAL: {{ $fin }}</p>
        </div>
    </div>
</div>
