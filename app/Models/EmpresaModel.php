<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpresaModel extends Model
{
    protected $table = "empresas";
    protected $primaryKey = 'id_emp';
    public $timestamps = false;
    protected $fillable = ['nombre', 'ruc','hora_entrada','hora_salida'];
}
