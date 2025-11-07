<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallesModel extends Model
{
    // Especifica el nombre de la tabla
    protected $table = 'detalle_ordenes';

    // Define la clave primaria de la tabla
    protected $primaryKey = 'id_det_ord';

    // Desactiva las marcas de tiempo si la tabla no las tiene
    public $timestamps = false;

    // Especifica los campos que pueden ser llenados masivamente
    protected $fillable = [
        'costo_emp',
        'costo_comicion',
        'costo_local',
        'costo_total',
        'fk_id_ord_pag',
        'fk_id_ser',
        'cantidad',
        'fecha_de',
        'hora_de',
    ];

    // Relaciones
    public function orden()
    {
        return $this->belongsTo(OrdenesModel::class, 'fk_id_ord_pag', 'id_or_pa');
    }

    public function servicio()
    {
        return $this->belongsTo(ServiciosModel::class, 'fk_id_ser', 'id_ser');
    }
        
}
