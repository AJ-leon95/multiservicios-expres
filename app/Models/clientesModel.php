<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clientesModel extends Model
{
    use HasFactory;

    // El nombre de la tabla asociada al modelo
    protected $table = 'clientes';
    protected $primaryKey = 'id_cli';


    // Los campos que pueden ser asignados masivamente
    protected $fillable = [
        'nombre_cli',
        'telefono_cli',
        'placa_cli',
        'cedula_cli',
        'ncuenta_cli',
        'tipo_doc'
    ];

    // Si la tabla tiene timestamps (created_at y updated_at), Laravel los maneja automáticamente.
    // Si no tienes timestamps en tu tabla, puedes desactivarlos con:
    // public $timestamps = false;
}
