<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SucursalModel extends Model
{
    protected $table = "sucursales";    
    protected $primaryKey = "id_suc";
    protected $fillable = ["nombre_suc","direccion_suc","fk_id_emp","estado_suc"];

    // Si tus tablas usan los campos 'created_at' y 'updated_at', deja que Laravel los maneje
    public $timestamps = true;

    // Relación con el modelo Empresa (si aplica)
    public function empresa()
    {
        return $this->belongsTo(EmpresaModel::class, 'fk_id_emp', 'id_emp');
    }

    // Mutador para asegurarte que el nombre siempre sea mayúscula
    public function setNombreSucAttribute($value)
    {
        $this->attributes['nombre_suc'] = strtoupper($value);
    }

    // Accesor para formatear la fecha de creación
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('d/m/Y');
    }

    // Reglas de validación (si es necesario)
    public static $rules = [
        'nombre_suc' => 'required|string|max:255',
        'direccion_suc' => 'required|string|max:500',
        'fk_id_emp' => 'required|integer|exists:empresas,id_emp',
        'estado_suc' => 'required|string|max:255',
    ];

    // Casting de atributos (si es necesario)
    protected $casts = [
      
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Método para desactivar la sucursal
    public function deactivate()
    {
        $this->estado_suc = false;
        $this->save();
    }



}
