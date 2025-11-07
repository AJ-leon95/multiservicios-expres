<?php

namespace App\Livewire\Admin;

use App\Models\CuentasModel;
use App\Models\movimientosCuentas;
use Livewire\Component;

class MovimientosBancarios extends Component
{
    public $movimientos;
    public $search = '';
    public function render()
    {

        return view(
            'livewire.admin.movimientos-bancarios',
            [
                'cuentas' => CuentasModel::search($this->search)->get()
            ]
        );
    }

    public function show($id)
    {
        $this->reset('movimientos');
        $this->movimientos = movimientosCuentas::with('empleado')->where('fk_id_cuenta', $id)->get();
    }
}
