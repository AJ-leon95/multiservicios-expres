<?php

namespace App\Http\Controllers;

use App\Models\cajasModel;
use App\Models\SucursalModel;
use App\Models\UsuariosModel;
use Illuminate\Http\Request;

class cajasController extends Controller
{
    public function index(){
        $cajas = cajasModel::with('sucursal','movimientos')->get();
        return view("cajas.index", compact("cajas"));
    }
    public function nuevo(){
        $sucursal = SucursalModel::all();
        return view("cajas.nuevo", compact("sucursal"));
    }
    
    public function guardar(Request $request)
    {
        // Validar los datos del formulario con mensajes personalizados
        $validatedData = $request->validate([
            "nombre_caja" => "required|string|max:255",
            "saldo_inicial" => "required|numeric|min:0",
            "saldo_actual" => "required|numeric|min:0",
            "estado_caja" => "required|in:ACTIVA,INACTIVA",
            "fk_id_suc" => "required|integer|exists:sucursales,id_suc",
        ], [
            // Mensajes de error personalizados
            "nombre_caja.required" => "El campo Nombre es obligatorio.",
            "saldo_inicial.required" => "El campo Saldo inicial es obligatorio.",
            "saldo_inicial.numeric" => "El campo Saldo inicial debe ser un número.",
            "saldo_actual.required" => "El campo Saldo actual es obligatorio.",
            "saldo_actual.numeric" => "El campo Saldo actual debe ser un número.",
            "estado_caja.required" => "Debe seleccionar un Estado.",
            "estado_caja.in" => "El estado seleccionado no es válido.",
            "fk_id_suc.required" => "Debe seleccionar una Sucursal.",
            "fk_id_suc.exists" => "La sucursal seleccionada no existe.",
        ]);
    
        // Crear la nueva caja
        cajasModel::create($validatedData);
    
        // Redirigir con un mensaje de éxito
        return redirect()->route('cajas.index')->with('success', 'Caja creada exitosamente.');
    }
    public function editar(Request $request, $id_caja){
        $sucursal = SucursalModel::all();
        $cajas = cajasModel::findOrFail($id_caja);
        return view('cajas.editar', compact('cajas','sucursal'));
       
    }
    public function actualizar(Request $request, $id_caja){
        $validatedData = $request->validate([
            "nombre_caja" => "required|string|max:255",
            "saldo_inicial" => "required|numeric|min:0",
            "saldo_actual" => "required|numeric|min:0",
            "estado_caja" => "required|in:ACTIVA,INACTIVA",
            "fk_id_suc" => "required|integer|exists:sucursales,id_suc",
        ], [
            // Mensajes de error personalizados
            "nombre_caja.required" => "El campo Nombre es obligatorio.",
            "saldo_inicial.required" => "El campo Saldo inicial es obligatorio.",
            "saldo_inicial.numeric" => "El campo Saldo inicial debe ser un número.",
            "saldo_actual.required" => "El campo Saldo actual es obligatorio.",
            "saldo_actual.numeric" => "El campo Saldo actual debe ser un número.",
            "estado_caja.required" => "Debe seleccionar un Estado.",
            "estado_caja.in" => "El estado seleccionado no es válido.",
            "fk_id_suc.required" => "Debe seleccionar una Sucursal.",
            "fk_id_suc.exists" => "La sucursal seleccionada no existe.",
        ]);
        $caja = cajasModel::find($id_caja);

        if ($caja) {
            // Actualizar los datos de la caja
            $caja->nombre_caja = $validatedData['nombre_caja'];
            $caja->saldo_inicial = $validatedData['saldo_inicial'];
            $caja->saldo_actual = $validatedData['saldo_actual'];
            $caja->estado_caja = $validatedData['estado_caja'];
            $caja->fk_id_suc = $validatedData['fk_id_suc'];
    
            // Guardar los cambios
            $caja->save();
    
            // Redirigir con un mensaje de éxito
            return redirect()->route('cajas.index')->with('success', 'Caja actualizada con éxito.');
        } else {
            // Si no se encuentra la caja, redirigir con mensaje de error
            return redirect()->route('cajas.index')->with('error', 'Caja no encontrada.');
        }
    }
    public function eliminar($id_caja){
        $caja = cajasModel::find($id_caja);
        $caja->delete();
        return redirect()->route('cajas.index')->with('success', 'Caja eliminada correctamente.');
    }
    public function cajasDisponibles($id_suc)
{
    // Buscar las cajas asociadas a la sucursal que estén disponibles
    $cajas = cajasModel::where('fk_id_suc', $id_suc)
    ->where('estado_caja', 'ACTIVA') // Cambié 'DISPONIBLE' a 'ACTIVA'
    ->get(['id_caja', 'nombre_caja']);


        // Obtener solo los campos necesarios

    // Verificar si hay cajas disponibles
    if ($cajas->isEmpty()) {
        return response()->json([
            'message' => 'No hay cajas disponibles para esta sucursal.'
        ], 404); // Respuesta con código 404 si no hay cajas
    }

    // Retornar las cajas disponibles en formato JSON
    return response()->json($cajas, 200); // Respuesta con código 200 (éxito)
}
public function cambioCaja(){

    $id_usu =  auth('web')->user()->id_usu;
    $datos = cajasModel::obtenerDatosUsuario( $id_usu);
    if(!$id_usu){
        return redirect()->route('frmLogin')->with('error','debe iniciar session');
    }
    $usuario = UsuariosModel::find($id_usu);
    $sucursales = SucursalModel::all();
    $sucursalAsociada = $usuario->sucursal; 
    // // $sucursalActual = $cajaActual ? $cajaActual->sucursal : null;
    // $ultimaConexion = auth('web')->user()->last_connection;
    return view('cajas.cambio', compact('datos','usuario','sucursales','sucursalAsociada'));
}

public function cajasDisponiblesemp($id_suc)
{
    // Buscar las cajas asociadas a la sucursal que estén disponibles
    $cajas = cajasModel::where('fk_id_suc', $id_suc)
    ->where('estado_caja', 'ACTIVA') // Cambié 'DISPONIBLE' a 'ACTIVA'
    ->get(['id_caja', 'nombre_caja']);


        // Obtener solo los campos necesarios

    // Verificar si hay cajas disponibles
    if ($cajas->isEmpty()) {
        return response()->json([
            'message' => 'No hay cajas disponibles para esta sucursal.'
        ], 404); // Respuesta con código 404 si no hay cajas
    }

    // Retornar las cajas disponibles en formato JSON
    return response()->json($cajas, 200); // Respuesta con código 200 (éxito)
}
public function actualzarCaja(Request $request)
{
    $id_usu = auth('web')->user()->id_usu;
    $usuario = UsuariosModel::find($id_usu);

    // Validación de los datos del formulario
    $request->validate([
       
        "fk_id_suc" => [
            "required_if:perfil_usu,EMPLEADO", // Obligatorio si el perfil es 'EMPLEADO'
        ],
        "fk_id_caja" => [
            "required_if:perfil_usu,EMPLEADO", // Requerido solo para empleados
            "exists:cajas,id_caja", // Verifica que la caja exista en la tabla
        ],  // Validación condicional para 'fk_id_caja'
    ], [
        
    
        "fk_id_suc.required_if" => "La sucursal es obligatoria para los empleados.",
    ]);

    // Si el perfil es EMPLEADO, comprobar si hay un cambio en la caja
    $cajaAnterior = $usuario->fk_id_caja; // Caja anterior asignada al usuario
    $cajaNueva = $request->input('fk_id_caja'); // Nueva caja recibida del formulario

    // Si la caja anterior es diferente de la nueva, realizar cambios
    if ($usuario->perfil_usu == 'EMPLEADO') {

        // 1. Activar la caja anterior si es que está inactiva
        if ($cajaAnterior && $cajaAnterior != $cajaNueva) {
            $cajaAnt = cajasModel::find($cajaAnterior);
            if ($cajaAnt && $cajaAnt->estado_caja == 'INACTIVA') {
                $cajaAnt->estado_caja = 'ACTIVA';  // Activamos la caja
                $cajaAnt->save();  // Guardamos los cambios en la caja anterior
            }
        }

        // 2. Desactivar la nueva caja (si está activa)
        if ($cajaNueva) {
            $cajaNuevaObj = cajasModel::find($cajaNueva);
            if ($cajaNuevaObj && $cajaNuevaObj->estado_caja == 'ACTIVA') {
                $cajaNuevaObj->estado_caja = 'INACTIVA';  // Desactivamos la nueva caja
                $cajaNuevaObj->save();  // Guardamos los cambios en la nueva caja
            }
        }
    }

    // Actualizar los datos del usuario
    $usuario->update([
      
        'fk_id_suc' => $request->input('fk_id_suc') ?: null,  // Asigna null si fk_id_suc es vacío
        'fk_id_caja' => $cajaNueva,  // Asigna la nueva caja
    ]);

    // Redirigir a la lista de usuarios con un mensaje de éxito
    return redirect()->route('kpi.index')->with('success', 'Usuario actualizado correctamente');
}

}
