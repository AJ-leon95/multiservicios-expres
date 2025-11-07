<?php

namespace App\Http\Controllers;

use App\Models\cajasModel;
use App\Models\CuentasModel;
use App\Models\DetallesModel;
use App\Models\kpiModel;
use App\Models\movimientoCajas;
use App\Models\movimientosCuentas;
use App\Models\ordenesModel;
use Illuminate\Http\Request;

class ordenesController extends Controller
{
    public function index()
    {
        $userId = auth()->user()->id_usu;
        if (auth()->user()->perfil_usu === 'ADMINISTRADOR') {
            $ordenes = ordenesModel::with(['usuario', 'detalles', 'cliente'])
                ->whereIn('estado_orde', ['CANCELADO', 'FINALIZADO', 'EN PROCESO'])
                ->get();/* all() */
        } else {
            $userId = auth()->user()->id_usu;

            $ordenes = ordenesModel::where('fk_id_usu', $userId)
                ->whereIn('estado_orde', ['CANCELADO', 'FINALIZADO', 'EN PROCESO'])
                ->with(['usuario', 'detalles', 'cliente'])->orderBy('created_at', 'asc')
                ->get();
        }

        return view('ordenes.index', compact('ordenes'));
    }
    public function crearOrden($id_cli)
    {
        // Crear la orden
        $orden = OrdenesModel::create([
            'comicion_total' => 0,
            'total_orden' => 0,
            'numero_servicios' => 0,
            'estado_orde' => 'PENDIENTE',
            'fecha_orde' => now()->toDateString(),
            'hora_orde' => now()->toTimeString(),
            'fk_id_usu' => auth('web')->user()->id_usu,
            'fk_id_cliente' => $id_cli,
            'metodo_pago' => null,
        ]);

        // Redirigir con ambos parámetros
        return redirect()->route('detalles.index', [
            'id_cli' => $id_cli,
            'id_or_pa' => $orden->id_or_pa, // Asegúrate de pasar el id_or_pa correctamente
        ]);
    }



    public function actualizar($id_or_pa, Request $request)
    {
        // Encuentra la orden por su ID
        $orden = ordenesModel::find($id_or_pa);
        $caja = CajasModel::find(auth('web')->user()->fk_id_caja);
        $banco = CuentasModel::find($request->banco);
        // Validación
        $request->validate([
            'metodo_pago' => 'required|string',
            'estado_orde' => 'required|string',
            'costo_total' => 'required|numeric',
            'banco' => 'required_if:metodo_pago,TRANSFERENCIA|nullable', // Requerido solo si es transferencia
            'valor_efectivo' => 'required_if:metodo_pago,MIXTO|nullable|numeric|min:0', // Solo requerido si es MIXTO
            'valor_trasferencia' => 'required_if:metodo_pago,MIXTO|nullable|numeric|min:0', // Solo requerido si es MIXTO
        ], [
            'metodo_pago.required' => 'El método de pago es obligatorio.',
            'estado_orde.required' => 'El estado de la orden es obligatorio.',
            'costo_total.required' => 'El costo total es obligatorio.',
            'banco.required_if' => 'Debe seleccionar un banco para la transferencia.',
            'valor_efectivo.required_if' => 'Debe especificar un valor en efectivo para el método mixto.',
            'valor_trasferencia.required_if' => 'Debe especificar un valor en transferencia para el método mixto.',
        ]);

        // dd($request);
        //   Validación adicional para método mixto
        if ($request->metodo_pago === 'MIXTO') {
            $totalMixto = $request->valor_efectivo + $request->valor_trasferencia;
            if ($totalMixto != $request->costo_total) {
                return redirect()->back()->with('error', ' transferencia debe ser igual al costo total.');
            }
        }
        // Actualiza los datos de la orden
        $orden->update([
            'metodo_pago' => $request->metodo_pago,
            'estado_orde' => $request->estado_orde,
            'total_orden' => $request->costo_total,
            'valor_efectivo' => $request->valor_efectivo,
            'valor_trasferencia' => $request->valor_trasferencia,
        ]);

        // Verificar si el método de pago es efectivo
        if ($request->metodo_pago === 'EFECTIVO') {
            // Obtener la caja del usuario autenticado
            $caja = CajasModel::find(auth('web')->user()->fk_id_caja);

            // Registrar el movimiento en la caja
            MovimientoCajas::create([
                'fk_id_caja' => auth('web')->user()->fk_id_caja,
                'tipo_movimiento' => 'ENTRADA',
                'monto' => $request->costo_total,
                'descripcion' => 'Ingreso por orden #' . $orden->id_or_pa,
                'fk_id_usu' => auth('web')->user()->id_usu,
                'fk_id_or_pa' => $request->fk_id_or_pa,
            ]);

            // Actualizar el saldo de la caja
            $caja->saldo_actual += $request->costo_total;
            $caja->save();
        }

        // Verificar si el método de pago es transferencia
        if ($request->metodo_pago === 'TRANSFERENCIA') {
            // Obtener la cuenta bancaria seleccionada
            $banco = CuentasModel::find($request->banco);

            // Validación de saldo en banco
            if ($banco->saldo < $request->costo_total) {
                return redirect()->route('usuarios.clientes')->with('error', 'Saldo insuficiente en la cuenta bancaria para completar la transferencia.');
            }

            // Registrar el movimiento de entrada
            movimientosCuentas::create([
                'fk_id_caja' => $caja->id_caja,
                'tipo_movimiento' => 'ENTRADA',
                'monto' => $request->costo_total,
                'descripcion' => 'Transferencia recibida por orden #' . $orden->id_or_pa,
                'fk_id_usu' => auth('web')->user()->id_usu,
                'fk_id_cuenta' => $request->banco,
                'fk_id_or_pa' => $request->fk_id_or_pa,
            ]);

            // Restar del saldo de la cuenta bancaria
            $banco->saldo += $request->costo_total;
            $banco->save();
            // $caja = CajasModel::find(auth('web')->user()->fk_id_caja);
            // // Actualizar el saldo de la caja
            // $caja->saldo_actual += $request->costo_total;
            // $caja->save();
        }
        if ($request->metodo_pago === 'MIXTO') {
            $caja = CajasModel::find(auth('web')->user()->fk_id_caja);
            $banco = CuentasModel::find($request->banco);
            // Validar saldo en la cuenta bancaria para la transferencia parcial
            // if ($banco->saldo < $request->valor_trasferencia) {
            //     return redirect()->back()->with('error', 'Saldo insuficiente en la cuenta bancaria para la transferencia parcial.');
            // }

            // Registrar movimiento por efectivo
            if ($request->valor_efectivo > 0) {
                MovimientoCajas::create([
                    'fk_id_caja' => $caja->id_caja,
                    'tipo_movimiento' => 'ENTRADA',
                    'monto' => $request->valor_efectivo,
                    'descripcion' => 'Ingreso en efectivo por orden #' . $orden->id_or_pa,
                    'fk_id_usu' => auth('web')->user()->id_usu,
                    'fk_id_or_pa' => $request->fk_id_or_pa,
                ]);
                $caja->saldo_actual += $request->valor_efectivo;
            }

            // Registrar movimiento por transferencia
            if ($request->valor_trasferencia > 0) {
                movimientosCuentas::create([
                    'fk_id_caja' => $caja->id_caja,
                    'tipo_movimiento' => 'ENTRADA',
                    'monto' =>  $request->valor_trasferencia,
                    'descripcion' => 'Transferencia recibida por orden #' . $orden->id_or_pa,
                    'fk_id_usu' => auth('web')->user()->id_usu,
                    'fk_id_cuenta' => $request->banco,
                    'fk_id_or_pa' => $request->fk_id_or_pa,
                ]);
                $banco->saldo += $request->valor_trasferencia;
                $banco->save();
                // $caja->saldo_actual += $request->valor_trasferencia;
            }

            // Guardar cambios en la caja
            $caja->save();
        }
        // Redirigir con mensaje de éxito
        return redirect()->route('ordenes.index')->with('success', 'Orden y movimiento registrados correctamente.');
    }

    public function general()
    {
        $reportes = kpiModel::generalCajas();
        return view("ordenes.general", compact('reportes'));
    }
    public function registrosDelDiaActualCaja()
    {
        $reportes = kpiModel::registrosDelDiaActualCaja();
        return view("ordenes.diario", compact('reportes'));
    }
    public function registrosDiaCuentas()
    {
        $reportes = kpiModel::registrosDelDiaActualCuenta();
        return view("ordenes.diarioCuenta", compact('reportes'));
    }

    public function detalles($id_or_pa)
    {
        // Obtener los detalles de la orden específica
        $detalles = DetallesModel::with(['orden', 'servicio'])->where('fk_id_ord_pag', $id_or_pa)->get();
        $cuentas = CuentasModel::where('estado_cuenta', 'ACTIVA')->get();
        $orden = ordenesModel::with(['usuario', 'detalles', 'cliente'])
            ->where('id_or_pa', $id_or_pa)
            ->first();
        // Retornar la vista con los detalles obtenidos
        return view('ordenes.detalles', compact('detalles', 'orden', 'cuentas'));
    }
}
