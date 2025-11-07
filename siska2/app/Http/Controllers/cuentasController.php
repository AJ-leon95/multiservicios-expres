<?php

namespace App\Http\Controllers;

use App\Models\CuentasModel;
use Illuminate\Http\Request;

class cuentasController extends Controller
{
    public function index(){
        $cuentas = CuentasModel::all();
        return view("cuentas.index",compact("cuentas"));
    }
    public function nuevo(){
        
        return  view("cuentas.nuevo");
    }
    public function guardar(Request $request)
    {
        // Validar los datos del formulario
        $datosValidados = $request->validate([
            "nombre_cuenta" => "required|string|max:255",
            "numero_cuenta" => "required|numeric|digits_between:10,20",
            "banco_cuenta" => "required|string|max:255",
            "saldo" => "required|numeric",
            "estado_cuenta" => "required|string|in:ACTIVA,INACTIVA",
            "fk_id_emp"=> "required",
        ], [
            // Mensajes personalizados
            "nombre_cuenta.required" => "El nombre de la cuenta es obligatorio.",
            "nombre_cuenta.string" => "El nombre de la cuenta debe ser una cadena de texto.",
            "nombre_cuenta.max" => "El nombre de la cuenta no debe exceder los 255 caracteres.",
            
            "numero_cuenta.required" => "El número de cuenta es obligatorio.",
            "numero_cuenta.numeric" => "El número de cuenta debe ser un valor numérico.",
            "numero_cuenta.digits_between" => "El número de cuenta debe tener entre 10 y 20 dígitos.",
            
            "banco_cuenta.required" => "El banco o cooperativa es obligatorio.",
            "banco_cuenta.string" => "El banco o cooperativa debe ser una cadena de texto.",
            "banco_cuenta.max" => "El nombre del banco no debe exceder los 255 caracteres.",
            
            "saldo.required" => "El saldo es obligatorio.",
            "saldo.numeric" => "El saldo debe ser un valor numérico.",
            
            "estado_cuenta.required" => "El estado de la cuenta es obligatorio.",
            "estado_cuenta.in" => "El estado de la cuenta debe ser 'ACTIVA' o 'INACTIVA'.",
        ]);
        // dd  ($datosValidados);
    
        // Crear la cuenta usando el modelo correspondiente
        $cuenta = new CuentasModel();
        $cuenta->nombre_cuenta = $datosValidados['nombre_cuenta'];
        $cuenta->numero_cuenta = $datosValidados['numero_cuenta'];
        $cuenta->banco_cuenta = $datosValidados['banco_cuenta'];
        $cuenta->saldo = $datosValidados['saldo'];
        $cuenta->estado_cuenta = $datosValidados['estado_cuenta'];
        $cuenta->fk_id_emp = $datosValidados['fk_id_emp']; // Si lo necesitas
        $cuenta->save();
    
        // Redirigir al índice de cuentas con un mensaje de éxito
        return redirect()->route('cuentas.index')->with('success', 'Cuenta creada exitosamente.');
    }
    public function editar($id_cuenta){
        $cuenta = CuentasModel::find($id_cuenta);
        return  view("cuentas.editar",compact("cuenta"));
    }
    public function actualizar(Request $request, $id_cuenta)
    {
        // Encontrar la cuenta por ID
        $cuenta = CuentasModel::find($id_cuenta);
    
        // Verificar si la cuenta existe
        if (!$cuenta) {
            return redirect()->route('cuentas.index')->with('error', 'La cuenta no fue encontrada.');
        }
    
        // Validar los datos del formulario
        $datosValidados = $request->validate([
            "nombre_cuenta" => "required|string|max:255",
            "numero_cuenta" => "required|numeric|digits_between:10,20",
            "banco_cuenta" => "required|string|max:255",
            "saldo" => "required|numeric",
            "estado_cuenta" => "required|string|in:ACTIVA,INACTIVA",
            "fk_id_emp"=> "required",
        ], [
            // Mensajes personalizados
            "nombre_cuenta.required" => "El nombre de la cuenta es obligatorio.",
            "nombre_cuenta.string" => "El nombre de la cuenta debe ser una cadena de texto.",
            "nombre_cuenta.max" => "El nombre de la cuenta no debe exceder los 255 caracteres.",
            
            "numero_cuenta.required" => "El número de cuenta es obligatorio.",
            "numero_cuenta.numeric" => "El número de cuenta debe ser un valor numérico.",
            "numero_cuenta.digits_between" => "El número de cuenta debe tener entre 10 y 20 dígitos.",
            
            "banco_cuenta.required" => "El banco o cooperativa es obligatorio.",
            "banco_cuenta.string" => "El banco o cooperativa debe ser una cadena de texto.",
            "banco_cuenta.max" => "El nombre del banco no debe exceder los 255 caracteres.",
            
            "saldo.required" => "El saldo es obligatorio.",
            "saldo.numeric" => "El saldo debe ser un valor numérico.",
            
            "estado_cuenta.required" => "El estado de la cuenta es obligatorio.",
            "estado_cuenta.in" => "El estado de la cuenta debe ser 'ACTIVA' o 'INACTIVA'.",
        ]);
    
        // Actualizar los datos de la cuenta
        $cuenta->nombre_cuenta = $datosValidados['nombre_cuenta'];
        $cuenta->numero_cuenta = $datosValidados['numero_cuenta'];
        $cuenta->banco_cuenta = $datosValidados['banco_cuenta'];
        $cuenta->saldo = $datosValidados['saldo'];
        $cuenta->estado_cuenta = $datosValidados['estado_cuenta'];
        $cuenta->fk_id_emp = $datosValidados['fk_id_emp']; // Si lo necesitas
        $cuenta->save();
    
        // Redirigir con un mensaje de éxito
        return redirect()->route('cuentas.index')->with('success', 'Cuenta actualizada exitosamente.');
        
    }
    public function eliminar($id_caja) {
        $cuenta = CuentasModel::find($id_caja);  
        $cuenta->delete();
        return redirect()->route('cuentas.index')->with('success','Cuenta eliminada correctamente');
    }
}
