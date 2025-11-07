<?php

namespace App\Http\Controllers;

use App\Models\clientesModel;
use App\Models\CuentasModel;
use App\Models\DetallesModel;
use App\Models\movimientosCuentas;
use App\Models\OrdenesModel;
use App\Models\ServiciosModel;
use App\Models\UsuariosModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class detallesController extends Controller
{
    public function index(Request $request)
    {
        // Obtener los parámetros desde la URL
        $id_cli = $request->query('id_cli');
        $id_or_pa = $request->query('id_or_pa');

        // Validar que id_cli esté presente
      
        $orden = OrdenesModel::where('id_or_pa', $id_or_pa)
            ->where('fk_id_cliente', $id_cli)
            ->first();
        // Validar que id_or_pa esté presente
        if ($id_or_pa) {
            // Buscar la orden por el id_or_pa


            // Si no se encuentra la orden, redirigir
            if (!$orden) {
                return redirect()->route('cliente.index')->with('error', 'No se encontró la orden especificada para este cliente.');
            }
        } else {
            // Si no se proporciona id_or_pa, buscar la primera orden del cliente
            $orden = OrdenesModel::where('fk_id_usu', $id_cli)->first();

            // Si no hay una orden, redirige
            if (!$orden) {
                return redirect()->route('cliente.index')->with('error', 'No se encontró una orden para este cliente.');
            }
        }

        // Buscar el cliente
        $cliente = clientesModel::find($id_cli);
        if (!$cliente) {
            return redirect()->route('cliente.index')->with('error', 'Cliente no encontrado.');
        }

        // Buscar los detalles y los servicios relacionados con la orden
        $detalles = $orden->detalles()->with('servicio')->get();
        // $servicios = ServiciosModel::whereNotNull('nombre_ser')
        //     ->where('nombre_ser', '!=', '')
        //     ->distinct('codigo_ser')
        //     ->get();
        $servicios = ServiciosModel::whereNotNull('nombre_ser')
        ->where('nombre_ser', '!=', '')
        ->get()
        ->unique('codigo_ser')
        ->sortBy('nombre_ser')  // aquí se ordena alfabéticamente
        ->values();
    

        $bancos = CuentasModel::all();
        // Mostrar la vista con los datos
        return view('detalles.index', compact('orden', 'detalles', 'cliente', 'servicios', 'id_cli', 'id_or_pa', 'bancos'));
    }

    public function guardar(Request $request)
    {
        // Estructuramos los datos del formulario en un array organizado
        $data = [
            '_token' => $request->_token,
            'fk_id_ord_pag' => $request->fk_id_ord_pag,
            'id_cli' => $request->id_cli,
            'id_or_pa' => $request->id_or_pa,
            'detalles' => []
        ];

        foreach ($request->fk_id_ser as $index => $fk_id_ser) {
            $data['detalles'][] = [
                'fk_id_ser' => $fk_id_ser,
                'costo_comicion' => $request->costo_comicion[$index],
                'costo_local' => $request->costo_local[$index],
                'costo_emp' => $request->costo_emp[$index],
                'costo_total' => $request->costo_total[$index]
            ];
        }

        // Validamos los datos
        $validatedData = Validator::make($data, [
            'fk_id_ord_pag' => 'required|integer',
            'id_cli' => 'required|integer',
            'id_or_pa' => 'required|integer',
            'detalles' => 'required|array|min:1',
            'detalles.*.fk_id_ser' => 'required|integer',
            'detalles.*.costo_comicion' => 'required|numeric',
            'detalles.*.costo_local' => 'required|numeric',
            'detalles.*.costo_emp' => 'required|numeric',
            'detalles.*.costo_total' => 'required|numeric',
        ])->validate();

        // Guardamos cada fila en la base de datos
        foreach ($data['detalles'] as $detalle) {
            DetallesModel::create([
                'fk_id_ord_pag' => $data['fk_id_ord_pag'],
                'id_cli' => $data['id_cli'],
                'id_or_pa' => $data['id_or_pa'],
                'fk_id_ser' => $detalle['fk_id_ser'],
                'costo_comicion' => $detalle['costo_comicion'],
                'costo_local' => $detalle['costo_local'],
                'costo_emp' => $detalle['costo_emp'],
                'costo_total' => $detalle['costo_total'],
                'fecha_de' => now(), // Fecha actuals
                'hora_de' => now()->format('H:i:s'), // Solo hora actual
            ]);
        }

        return redirect()->route('detalles.index', ['id_cli' => $data['id_cli'], 'id_or_pa' => $data['id_or_pa']])->with('success', 'Detalle guardado correctamente.');
    }
    public function eliminar(Request $request, $id_det_ord)
    {
        $detalle = DetallesModel::find($id_det_ord);
        $detalle->delete();
        $id_cli = $request->id_cli;
        $id_or_pa = $request->id_or_pa;
        return redirect()->route('detalles.index', ['id_cli' => $id_cli, 'id_or_pa' => $id_or_pa])
            ->with('success', 'Detalle eliminado correctamente.');
    }
    public function pagosDetalles(Request $request)
    {
        // Validar los campos requeridos
        $request->validate([
            'id_det_ord' => 'required|exists:detalle_ordenes,id_det_ord', // Verifica que exista el detalle de orden en la base de datos
            'costo_emp' => 'required|numeric|min:0', // Verifica que el costo sea un número mayor o igual a 0
            'id_cuenta' => 'required|exists:cuentas_bancarias,id_cuenta', // Verifica que la cuenta exista en la base de datos
            
        ], [
            'id_det_ord.required' => 'El ID del detalle de orden es obligatorio.',
            'id_det_ord.exists' => 'El detalle de orden seleccionado no existe.',
            'costo_emp.required' => 'El costo es obligatorio.',
            'costo_emp.numeric' => 'El costo debe ser un valor numérico.',
            'costo_emp.min' => 'El costo debe ser al menos 0.',
            'id_cuenta.required' => 'La cuenta es obligatoria.',
            'id_cuenta.exists' => 'La cuenta seleccionada no existe.',
        ]);

        // Obtener los datos del request
        $id_det_ord = $request->input('id_det_ord'); // ID del detalle de orden
        $costo_emp = $request->input('costo_emp'); // Costo del detalle
        $id_cuenta = $request->input('id_cuenta'); // ID de la cuenta seleccionada

        // Validar que los datos sean correctos
        if (!$id_det_ord || !$id_cuenta || !$costo_emp) {
            return redirect()->back()->with('error', 'Datos incompletos.');
        }

        // Buscar el detalle de la orden
        $detalle = DetallesModel::with('servicio')->find($id_det_ord);
        if (!$detalle) {
            return redirect()->back()->with('error', 'Detalle no encontrado.');
        }

        // Buscar la cuenta seleccionada
        $cuenta = CuentasModel::find($id_cuenta);
        if (!$cuenta) {
            return redirect()->back()->with('error', 'Cuenta no encontrada.');
        }

        // Validar que la cuenta tenga suficiente saldo
        if ($cuenta->saldo < $costo_emp) {
            return redirect()->back()->with('error', 'Saldo insuficiente en la cuenta seleccionada.');
        }

        // Actualizar el estado del detalle a "CANCELADO"
        $detalle->estado_det = 'CANCELADO';
        $detalle->save();

        // Restar el costo al saldo de la cuenta
        $cuenta->saldo -= $costo_emp;
        $cuenta->save();
        
        // Crear un registro en la tabla movimientos_cuenta
        movimientosCuentas::create([
            'fk_id_cuenta' => $id_cuenta,
            'tipo_movimiento' => 'SALIDA',
            'monto' => $costo_emp,
            'descripcion' => 'Pago del servicio ' . $detalle->servicio->nombre_ser,
            'fecha_movimiento' => now(),
            'fk_id_usu' => auth('web')->user()->id_usu,
        ]);

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Pago realizado con éxito y movimiento registrado.');
    }
}
