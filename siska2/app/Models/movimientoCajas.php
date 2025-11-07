<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class movimientoCajas extends Model
{
    use HasFactory;

    protected $table = 'movimientos_caja';
    public $timestamps = true;
    protected $fillable = [
        'fk_id_caja',
        'tipo_movimiento',
        'monto',
        'descripcion',
        'fk_id_usu',
        'fk_id_or_pa',
    ];

    public function orden(){
        $this->belongsTo(OrdenesModel::class,'fk_id_or_pa');
    }
     public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query) use ($search) {
            $query->where('descripcion', 'like', '%' . $search . '%');
        });
    }
}
