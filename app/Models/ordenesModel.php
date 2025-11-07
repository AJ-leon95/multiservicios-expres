<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenesModel extends Model
{
    // Especifica el nombre de la tabla si no sigue la convención
    protected $table = 'ordenes_pago';

    // Define la clave primaria de la tabla
    protected $primaryKey = 'id_or_pa';

    // Desactiva las marcas de tiempo si la tabla no las tiene
    public $timestamps = true;

    // Especifica los campos que pueden ser llenados masivamente
    protected $fillable = [
        'total_orden',
        'numero_servicios',
        'estado_orde',
        'fecha_orde',
        'hora_orde',
        'fk_id_usu',
        'metodo_pago',
        'valor_efectivo',
        'valor_trasferencia',
        'fk_id_cliente',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(UsuariosModel::class, 'fk_id_usu', 'id_usu');
    }

    public function detalles()
    {
        return $this->hasMany(DetallesModel::class, 'fk_id_ord_pag', 'id_or_pa');
    }
    public function cliente()
    {
        return $this->belongsTo(ClientesModel::class, 'fk_id_cliente', 'id_cli');
    }
     public function detalle_ordenes()
{
    return $this->hasMany(DetallesModel::class, 'fk_id_ord_pag', 'id_or_pa');
}

  
}
