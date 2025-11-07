<?php

namespace App\Livewire\Employees;

use App\Models\Details;
use App\Models\UsuariosModel;
use Livewire\Component;


class ActivitiesEmployes extends Component
{
    public $inicio, $fin,$idDet;
    public function render()
    {
        return view('livewire.employees.activities-employes', [
            'empleado' => UsuariosModel::where('id_usu', auth()->user()->id_usu)->first()
        ]);
    }

    public $isPlaying = false; // Estado inicial: no está reproduciendo (pausa)

    public function togglePlayPause()
    {
        // Obtén al usuario autenticado
        $empleado = UsuariosModel::where('id_usu', auth()->user()->id_usu)->first();

        if ($this->isPlaying) {
            // Actualiza la hora_fin_session con la fecha y hora actual cuando el usuario presiona "Pausa"
            $empleado->hora_fin_session = now();
            $empleado->estado_usu = "INACTIVO";
            $this->fin = now();
            Details::where('id',$this->idDet->id)->update([
                'usuario' => auth()->user()->nombre_usu,
                'sucursal' => $empleado->sucursal->nombre_suc,
                'caja' => $empleado->caja->nombre_caja,
                'salida' => now(),
                'fecha' => now(),
                'valor_inicial' => $empleado->caja->saldo_inicial,
                'valor_final' => $empleado->caja->saldo_actual,
            ]);
        } else {
            $this->idDet = Details::create([
                'usuario' => auth()->user()->nombre_usu,
                'sucursal' => $empleado->sucursal->nombre_suc,
                'caja' => $empleado->caja->nombre_caja,
                'inicio' => now(),
                'fecha' => now(),
                'valor_inicial' => $empleado->caja->saldo_inicial,
                'valor_final' => $empleado->caja->saldo_actual,
            ]);
            $this->inicio = now();
            // Actualiza la hora_inicio_session con la fecha y hora actual cuando el usuario presiona "Play"
            $empleado->hora_inicio_session = now();
            $empleado->estado_usu = "ACTIVO";
        }

        // Guarda los cambios en la base de datos
        $empleado->save();

        // Cambiar el estado de reproducción
        $this->isPlaying = !$this->isPlaying;
    }
}
