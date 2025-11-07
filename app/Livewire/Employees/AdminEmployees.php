<?php

namespace App\Livewire\Employees;

use App\Models\cajasModel;
use App\Models\Details;
use App\Models\SucursalModel;
use App\Models\UsuariosModel;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AdminEmployees extends Component
{
    use WithPagination;

    public $search = "";
    public $cajas = [];
    public $nombre, $cedula, $password, $telefono, $correo, $sucursal, $caja, $isEdit = false, $id_empleado;

    protected function rules()
    {
        $rules = [
            'nombre' => 'required',
            'cedula' => 'required',
            'telefono' => 'required|numeric|min:5',
            'correo' => 'required|email',
            'sucursal' => 'required',
            'caja' => 'required',
        ];

        if (!$this->isEdit) { // Solo agregar password si es un nuevo usuario
            $rules['password'] = 'required|min:8';
        }

        return $rules;
    }

    public function updatedSucursal($value)
    {
        $addSelected = collect();

        $cajas = cajasModel::where('fk_id_suc', $value)
            ->where('estado_caja', 'ACTIVA')
            ->get();

        if ($this->isEdit) {
            $addSelected = cajasModel::where('id_caja', $this->caja)->get();
            $this->cajas = $addSelected->merge($cajas)->unique('id_caja');
        } else {
            $this->cajas = $cajas;
        }
    }


    public function render()
    {
        $historial = Details::get();

        return view('livewire.employees.admin-employees', [
            'usuarios' => UsuariosModel::where('perfil_usu', 'EMPLEADO')->paginate(10),
            'sucursales' => SucursalModel::all(),
            'details' => $historial
        ]);
    }

    public function save()
    {
        $this->validate();
        UsuariosModel::create([
            "nombre_usu" => $this->nombre,
            "correo_usu" => $this->correo,
            "telefono_usu" => $this->telefono,
            "cedula_usu" => $this->cedula,
            "perfil_usu" => "EMPLEADO",
            'contrasenia' => $this->password,
            "estado_usu" => 'INACTIVO',
            "fk_id_suc" => $this->sucursal,
            "fk_id_caja" => $this->caja,
        ]);
        $caja = cajasModel::find($this->caja);

        if ($caja && $caja->estado_caja == 'ACTIVA') {
            $caja->estado_caja = 'INACTIVA';
            $caja->save();
        }
        $this->reset('nombre', 'cedula', 'telefono', 'correo', 'sucursal', 'caja');
        $this->dispatch('empleado-creado');
        $this->isEdit = false;
    }

    public function show($id)
    {
        $this->isEdit = true;
        $empleado = UsuariosModel::find($id);
        $this->id_empleado = $empleado->id_usu;
        $this->nombre = $empleado->nombre_usu;
        $this->cedula = $empleado->cedula_usu;
        $this->telefono = $empleado->telefono_usu;
        $this->correo = $empleado->correo_usu;
        $this->sucursal = $empleado->fk_id_suc;
        $this->caja = $empleado->fk_id_caja;
        $this->cajas = cajasModel::where('id_caja', $empleado->fk_id_caja)->get();
        $this->dispatch('show-empleado');
    }

    public function update()
    {
        $this->validate();

        UsuariosModel::where('id_usu', $this->id_empleado)->update([
            "nombre_usu" => $this->nombre,
            "correo_usu" => $this->correo,
            "telefono_usu" => $this->telefono,
            "cedula_usu" => $this->cedula,
            'contrasenia' => $this->password,
            "fk_id_suc" => $this->sucursal,
            "fk_id_caja" => $this->caja,
        ]);
        $this->reset('nombre', 'cedula', 'telefono', 'correo', 'sucursal', 'caja');
        $this->dispatch('empleado-creado');
        $this->isEdit = false;
    }

    #[On('empleado-delete')]
    public function delete($id){
        $empleado = UsuariosModel::find($id);
        $caja = cajasModel::find($empleado->fk_id_caja);
        $caja->estado_caja = 'INACTIVA';
        $caja->save();
        UsuariosModel::destroy($id);
        $this->dispatch('empleado-creado');
    }
}
