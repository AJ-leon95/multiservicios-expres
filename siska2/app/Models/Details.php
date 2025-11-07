<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Details extends Model
{
    public $fillable = [
        'usuario',
        'sucursal',
        'caja',
        'inicio',
        'fecha',
        'salida',
        'valor_inicial',
        'valor_final'
    ];

}
