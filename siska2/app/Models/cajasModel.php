<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class cajasModel extends Model
{
    use HasFactory;
    protected $table = 'cajas';
    protected $primaryKey = 'id_caja';
    public $timestamps = true;

    protected $fillable = [
        'id_caja',
        'nombre_caja',
        'saldo_inicial',
        'saldo_actual',
        'estado_caja',
        'fk_id_suc',
    ];

    public function sucursal()
    {
        return $this->belongsTo(SucursalModel::class, 'fk_id_suc');
    }

    public function empleados()
    {
        return $this->hasMany(UsuariosModel::class, 'fk_id_caja');
    }

    public function movimientos()
    {
        return $this->hasMany(movimientoCajas::class, 'fk_id_caja');
    }
    // public function movimientos()
    // {
    //     return $this->hasMany(MovimientoCaja::class, 'fk_id_caja');
    // }

    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query) use ($search) {
            $query->where('nombre_caja', 'like', '%' . $search . '%');
        });
    }

    public static function obtenerDatosUsuario($id_usuario)
    {
        $datos = DB::table('usuarios')
            ->join('sucursales', 'usuarios.fk_id_suc', '=', 'sucursales.id_suc')
            ->leftJoin('cajas', 'usuarios.fk_id_caja', '=', 'cajas.id_caja')
            ->select(
                'usuarios.id_usu',
                'usuarios.nombre_usu as nombre_usuario',
                'usuarios.correo_usu as correo_usuario',
                'usuarios.telefono_usu as telefono_usuario',
                'sucursales.id_suc as id_sucursal',
                'sucursales.nombre_suc as nombre_sucursal',
                'cajas.id_caja as id_caja',
                'cajas.nombre_caja as nombre_caja',
                'cajas.saldo_actual as saldo_actual_caja',
                'cajas.estado_caja as estado_caja',
                'usuarios.estado_usu as estado_usuario',
                'cajas.updated_at as ultimo_cambio',
            )
            ->where('usuarios.id_usu', $id_usuario)
            ->first();

        return $datos ?: ['error' => 'No se encontraron datos para el usuario.'];
    }
}
