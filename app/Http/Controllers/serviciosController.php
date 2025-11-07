<?php

namespace App\Http\Controllers;

use App\Models\ServiciosModel;
use Illuminate\Http\Request;

class serviciosController extends Controller
{
    public function index(){
        $servicios = ServiciosModel::all();
        return view("servicios.index",compact("servicios"));
    }
    
    public function editar($id_ser){
        $servicios = ServiciosModel::find($id_ser);
        return view("servicios.editar",compact("servicios"));
    }
    public function actualizar(Request $request, $id_ser)
    {
        // Encuentra el registro en la base de datos
        $servicio = ServiciosModel::find($id_ser);
    
        // Verifica si el registro existe
        if (!$servicio) {
            return redirect()->back()->with('error', 'El servicio no existe.');
        }
    
        // Validación de los datos de entrada con mensajes personalizados
        $request->validate([
            "codigo_ser" => "required|max:255",
            "nombre_ser" => "required|string|max:255",
            "descripcion_ser" => "required|string|max:500",
        ], [
            'codigo_ser.required' => 'El código del servicio es obligatorio.',
            'nombre_ser.required' => 'El nombre del servicio es obligatorio.',
            'descripcion_ser.required' => 'La descripción del servicio es obligatoria.',
          
            'nombre_ser.string' => 'El nombre del servicio debe ser un texto.',
            'descripcion_ser.string' => 'La descripción del servicio debe ser un texto.',
            'codigo_ser.max' => 'El código del servicio no puede superar los 255 caracteres.',
            'nombre_ser.max' => 'El nombre del servicio no puede superar los 255 caracteres.',
            'descripcion_ser.max' => 'La descripción del servicio no puede superar los 500 caracteres.',
        ]);
    
        // Actualiza el registro con los datos validados
        $servicio->codigo_ser = $request->input('codigo_ser');
        $servicio->nombre_ser = $request->input('nombre_ser');
        $servicio->descripcion_ser = $request->input('descripcion_ser');
        $servicio->save();
    
        // Redirige con un mensaje de éxito
        return redirect()->route('servicios.index')->with('success', 'El servicio se ha actualizado correctamente.');
    }
    public function nuevo(){
        return view('servicios.nuevo');
    }
    public function guardar(Request $request){
        $request->validate([
            "codigo_ser" => "required|max:255",
            "nombre_ser" => "required|string|max:255",
            "descripcion_ser" => "required|string|max:500",
        ], [
            'codigo_ser.required' => 'El código del servicio es obligatorio.',
            'nombre_ser.required' => 'El nombre del servicio es obligatorio.',
            'descripcion_ser.required' => 'La descripción del servicio es obligatoria.',
          
            'nombre_ser.string' => 'El nombre del servicio debe ser un texto.',
            'descripcion_ser.string' => 'La descripción del servicio debe ser un texto.',
            'codigo_ser.max' => 'El código del servicio no puede superar los 255 caracteres.',
            'nombre_ser.max' => 'El nombre del servicio no puede superar los 255 caracteres.',
            'descripcion_ser.max' => 'La descripción del servicio no puede superar los 500 caracteres.',
        ]);
        // dd($request->all());
        ServiciosModel::create( $request->all() );
        return redirect()->route('servicios.index')->with('success', 'Servicio creado exitosamente.');
    }
    public function eliminar($id_ser){
        $servicio = ServiciosModel::find($id_ser);
        $servicio->delete();
        return redirect()->route('servicios.index')->with('success','Servicio eliminado correctamente');
    }
}
