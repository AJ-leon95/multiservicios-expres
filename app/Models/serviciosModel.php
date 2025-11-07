<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiciosModel extends Model
{
    // Especifica la tabla asociada al modelo
    protected $table = 'servicios';

    // Define la clave primaria
    protected $primaryKey = 'id_ser';

    // Habilita el uso de timestamps (por defecto Laravel espera columnas `created_at` y `updated_at`)
    public $timestamps = true;

    // Especifica los campos que se pueden asignar en masa
    protected $fillable = [
        'codigo_ser',
        'nombre_ser',
        'descripcion_ser',
        'fecha_creacion', // Si usas esta columna para un propósito personalizado
    ];

    // Define los campos que deben ser tratados como fechas
    protected $dates = [
        'fecha_creacion', // Laravel convertirá automáticamente a instancias de Carbon
    ];

    // Cualquier columna que no quieras incluir en las consultas de salida (opcional)
    // protected $hidden = [
    //     // 'alguna_columna_secreta', // Descomenta si necesitas ocultar columnas
    // ];

    // // Define relaciones si es necesario (ejemplo de relación con otra tabla)
    // public function categorias()
    // {
    //     return $this->belongsTo(CategoriaModel::class, 'categoria_id');
    // }

    // Define un accesor para transformar datos al obtenerlos
    public function getNombreSerAttribute($value)
    {
        return ucfirst($value); // Capitaliza el nombre del servicio
    }

    // Define un mutador para transformar datos antes de guardarlos
    public function setNombreSerAttribute($value)
    {
        $this->attributes['nombre_ser'] = strtoupper($value); // Convierte a mayúsculas
    }
}
