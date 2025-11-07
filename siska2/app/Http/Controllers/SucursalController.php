<?php

namespace App\Http\Controllers;

use App\Models\SucursalModel;
use App\Models\EmpresaModel;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    public function index()
    {
        $sucursales = SucursalModel::with('empresa')->get(); // Cargar sucursales junto con las empresas relacionadas
        return view("sucursal/index", compact("sucursales"));
    }
    public function nuevo(){
        $empresas = EmpresaModel::all();
        return view("sucursal/nuevo", compact("empresas"));
    }
    public function guardarDatos(Request $request) {
        // Validar los datos enviados desde el formulario
        $request->validate([
            'nombre_suc' => 'required|string|max:255|unique:sucursales,nombre_suc',
            'direccion_suc' => 'required|string|max:255',
            'fk_id_emp' => 'required|exists:empresas,id_emp', // Asegura que la empresa exista en la base de datos
            'estado_suc' => 'required|in:ACTIVA,INACTIVA', // Solo se permiten estos valores
        ], [
            'nombre_suc.required' => 'El nombre de la sucursal es obligatorio.',
            'nombre_suc.string' => 'El nombre de la sucursal debe ser una cadena de texto.',
            'nombre_suc.max' => 'El nombre de la sucursal no debe exceder los 255 caracteres.',
            'nombre_suc.unique' => 'El nombre de la sucursal ya está registrado.',
        
            'direccion_suc.required' => 'La dirección de la sucursal es obligatoria.',
            'direccion_suc.string' => 'La dirección debe ser una cadena de texto.',
            'direccion_suc.max' => 'La dirección no debe exceder los 255 caracteres.',
        
            'fk_id_emp.required' => 'Debe seleccionar una empresa para la sucursal.',
            'fk_id_emp.exists' => 'La empresa seleccionada no existe en la base de datos.',
        
            'estado_suc.required' => 'Debe seleccionar el estado de la sucursal.',
            'estado_suc.in' => 'El estado de la sucursal debe ser "ACTIVA" o "INACTIVA".',
        ]);
        
        // dd($request->all());
    
        // Crear una nueva sucursal con los datos validados
        SucursalModel::create([
            'nombre_suc' => strtoupper($request->input('nombre_suc')),
            'direccion_suc' => $request->input('direccion_suc'),
            'fk_id_emp' => $request->input('fk_id_emp'),
            'estado_suc' => $request->input('estado_suc'),
        ]);
    
        // Redirigir al listado de sucursales con un mensaje de éxito
        return redirect()->route('sucursal.index')->with('success', 'Sucursal creada exitosamente.');
    }
    public function editar($id_suc){
         $sucursal = SucursalModel::findOrFail($id_suc);
        return view('sucursal.editar', compact('sucursal'));
    }
    public function actualizar(Request $request,$id_suc){

        $request->validate([
            'nombre_suc' => 'required|string|max:255',
            'direccion_suc' => 'required|string|max:255',
            'fk_id_emp' => 'required|exists:empresas,id_emp', // Validar que la empresa exista
            'estado_suc' => 'required|in:ACTIVA,INACTIVA', // Validar que el estado sea válido
        ]);
        // dd($request->all());

        $sucursal = SucursalModel::findOrFail($id_suc);
        $sucursal->nombre_suc = $request->input('nombre_suc');
        $sucursal->direccion_suc = $request->input('direccion_suc');
        $sucursal->fk_id_emp = $request->input('fk_id_emp');
        $sucursal->estado_suc = $request->input('estado_suc');
        $sucursal->save();
        return redirect()->route('sucursal.index')->with('success', 'Sucursal actualizada correctamente');
    }
    public function eliminar($id_suc){
        $sucursal = SucursalModel::findOrFail($id_suc);

    // Eliminar la sucursal
    $sucursal->delete();

    // Redirigir al usuario a la lista de sucursales con un mensaje de éxito
    return redirect()->route('sucursal.index')->with('success', 'Sucursal eliminada correctamente');
}
    
    
}
