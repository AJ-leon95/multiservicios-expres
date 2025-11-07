<?php

namespace App\Livewire\Admin;

use App\Models\movimientoCajas;
use App\Models\OrdenesModel;
use Livewire\Component;
use Livewire\WithPagination;

class MovimientosCaja extends Component
{
    use WithPagination;
    public $search = '';
    public $caja;
    public $total,$estado,$fecha,$vendedor,$metodo_pago,$cliente;

    public function mount($caja)
    {
        $this->caja = $caja;
    }
    public function render()
    {
        return view('livewire.admin.movimientos-caja',[
            'movimientos' => movimientoCajas::search($this->search)->where('fk_id_caja', $this->caja)->paginate(5)
        ]);
    }

    public function show($id){
        $orden = OrdenesModel::where('id_or_pa',$id)->first();
        $this->total = $orden->total_orden;
        $this->estado = $orden->estado_orde;
        $this->fecha = $orden->fecha_orde;
        $this->metodo_pago = $orden->metodo_pago;
        $this->vendedor = $orden->usuario->nombre_usu;
        $this->cliente = $orden->cliente->nombre_cli;
    }
}
