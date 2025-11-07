<?php

namespace App\Http\Controllers;

use App\Models\cajasModel;
use App\Models\movimientoCajas;
use Illuminate\Http\Request;

class movimientosCajasController extends Controller
{


    public function salidaDinero(Request $request)
    {
        // Validar los datos de entrada
        $validatedData = $request->validate([
            'monto' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required'
        ], [
            'monto.required' => 'El campo monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número válido.',
            'monto.min' => 'El monto no puede ser negativo.',
            'descripcion.required' => 'El campo descripción es obligatorio.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede exceder los 255 caracteres.',
        ]);

        // Obtener la caja actual del usuario autenticado
        $caja = cajasModel::find(auth('web')->user()->fk_id_caja);

        // Verificar si la caja fue encontrada
        if (!$caja) {
            return redirect()->back()->with('error', 'No se encontró la caja asociada.');
        }

        movimientoCajas::create([
            'fk_id_caja' => $caja->id_caja, // Corregir los espacios extras
            'tipo_movimiento' => $validatedData['tipo'],  // Corregir los espacios extras
            'monto' => $validatedData['monto'],  // Usar el monto validado
            'descripcion' => $validatedData['descripcion'],  // Usar la descripción validada
            'fecha_movimiento' => now(),  // Fecha actual
            'fk_id_usu' => auth('web')->user()->id_usu,  // Usuario autenticado
        ]);

        // Actualizar el saldo de la caja
        if ($validatedData['tipo'] === 'SALIDA') {
            $caja->saldo_actual -= $validatedData['monto'];
        } else {
            $caja->saldo_actual += $validatedData['monto'];
        }
        $caja->save();

        // Retornar respuesta positiva
        return redirect()->back()->with('success', 'Se registró la salida de dinero exitosamente.');
    }
}
