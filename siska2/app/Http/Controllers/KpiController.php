<?php

namespace App\Http\Controllers;

use App\Models\cajasModel;
use App\Models\kpiModel;
use App\Models\SucursalModel;
use App\Models\UsuariosModel;
use Illuminate\Http\Request;

class KpiController extends Controller
{
    public function index()
    {
        $totalSucursalesActivas = kpiModel::totalSucursalesActivas();
        $sucursalesActivas = kpiModel::sucursalesActivas();
        $totalEmpleadosRegistrados = kpiModel::totalEmpleadosRegistrados();
        $saldoTotalCuentas = kpiModel::saldoTotalCuentas();
        $totalOrdenesCanceladasHoy = kpiModel::totalOrdenesCanceladasHoy();
        $metodosPago = kpiModel::metodosPago();
        $id_usu =  auth('web')->user()->id_usu;
        $datos = cajasModel::obtenerDatosUsuario($id_usu);
        if (!$id_usu) {
            return redirect()->route('frmLogin')->with('error', 'debe iniciar session');
        }
        $usuario = UsuariosModel::find($id_usu);
        $sucursales = SucursalModel::all();
        $sucursalAsociada = $usuario->sucursal;

        $cajas = cajasModel::where('saldo_actual', '>', 0)
            ->with(['sucursal:id_suc,nombre_suc'])
            ->get(['nombre_caja', 'fk_id_suc', 'saldo_actual']);

        // Formatear los datos para la gráfica
        $datosGrafica = $cajas->map(function ($caja) {
            return [
                'nombre' => "{$caja->nombre_caja} ({$caja->sucursal->nombre_suc})",
                'saldo' => $caja->saldo_actual
            ];
        });

        return view('kpi.index', compact(
            'totalSucursalesActivas',
            'sucursalesActivas',
            'totalEmpleadosRegistrados',
            'saldoTotalCuentas',
            'totalOrdenesCanceladasHoy',
            'metodosPago',
            'datos',
            'usuario',
            'sucursales',
            'sucursalAsociada',
            'datosGrafica'
        ));
    }
}
