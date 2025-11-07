<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentasModel extends Model
{
    protected $table = 'cuentas_bancarias'; // Nombre de la tabla
    protected $primaryKey = 'id_cuenta';  // Clave primaria
    protected $fillable = ['id_cuenta','nombre_cuenta', 'numero_cuenta', 'banco_cuenta', 'saldo', 'estado_cuenta', 'fk_id_emp']; // Campos que se pueden llenar

    // Relación con la tabla Empresas
    public function empresa()
    {
        return $this->belongsTo(EmpresaModel::class, 'fk_id_emp');  // Relación de uno a muchos inversa

    }
    // Relación con los movimientos de cuenta
    public function movimientos()
    {
        return $this->hasMany(movimientosCuentas::class, 'fk_id_cuenta');  // Relación uno a muchos
    }

     public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query) use ($search) {
            $query->where('nombre_cuenta', 'like', '%' . $search . '%');
        });
    }
}
