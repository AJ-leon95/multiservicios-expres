<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class movimientosCuentas extends Model
{
    use HasFactory;

    protected $table = 'movimientos_cuenta';
    protected $primaryKey = 'id_movimiento_cuenta';

    protected $fillable = [
        'fk_id_cuenta',
        'tipo_movimiento',
        'monto',
        'descripcion',
        'fecha_movimiento',
        'hora_movimiento',
        'fk_id_usu',
        'fk_id_caja',
        'fk_id_or_pa',
    ];

    public function empleado(){
        return $this->belongsTo(UsuariosModel::class,'fk_id_usu');
    }
}
