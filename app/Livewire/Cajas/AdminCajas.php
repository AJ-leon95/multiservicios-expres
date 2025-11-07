<?php

namespace App\Livewire\Cajas;

use App\Models\cajasModel;
use Livewire\Component;


class AdminCajas extends Component
{
    
    public $search = '';
    public $open = false;

    public function search()
    {
        $this->resetPage();
    }
    public function render()
    {
       
        if (auth()->user()->perfil_usu === 'ADMINISTRADOR') {
            $cajas = cajasModel::search($this->search)->get();
        } else {

            $cajas = cajasModel::where('id_caja',auth()->user()->fk_id_caja)->search($this->search)->get();
        }
        
        return view('livewire.cajas.admin-cajas',[
            'cajas' => $cajas
        ]);
    }

    public function section(){
        $this->open = !$this->open;
    }
}
