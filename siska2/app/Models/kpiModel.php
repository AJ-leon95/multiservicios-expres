<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class kpiModel extends Model
{
    public static function sucursalesActivas()
{
    return DB::table('sucursales')
        ->select('id_suc', 'nombre_suc', 'direccion_suc')
        ->where('estado_suc', 'ACTIVA')
        ->get();
}  public static function totalSucursalesActivas()
{
    return DB::table('sucursales')
        ->where('estado_suc', 'ACTIVA')
        ->count();
}
public static function totalEmpleadosRegistrados()
{
    return DB::table('usuarios')
        ->where('perfil_usu', 'EMPLEADO')
        ->count();
}
public static function saldoTotalCuentas()
{
    return DB::table('cuentas_bancarias')
    ->where('estado_cuenta', 'ACTIVA')
        ->sum('saldo');
}
public static function totalOrdenesCanceladasHoy()
{
    return DB::table('ordenes_pago')
        ->where('estado_orde', 'CANCELADA')
        ->whereDate('fecha_orde', today())  // Filtra por la fecha de hoy
        ->count();
}
public static function metodosPago()
{
  
    return DB::table('ordenes_pago')
    ->select(
        'ordenes_pago.metodo_pago',
        DB::raw('SUM(ordenes_pago.total_orden) AS total_ingresos')
    )
    ->whereMonth('ordenes_pago.fecha_orde', '=', now()->month)  // Filtra las órdenes del mes actual
    ->whereYear('ordenes_pago.fecha_orde', '=', now()->year)  // Filtra las órdenes del año actual
    ->groupBy('ordenes_pago.metodo_pago')  // Agrupa por método de pago
    ->get();
}public static function generalCajas()
{
    return DB::table('movimientos_caja as m')
    ->join('cajas as ca', 'ca.id_caja', '=', 'm.fk_id_caja')
    ->join('usuarios as u', 'u.id_usu', '=', 'm.fk_id_usu')
    ->leftJoin('ordenes_pago as o', 'o.id_or_pa', '=', 'm.fk_id_or_pa')
    ->leftJoin('clientes as cl', 'cl.id_cli', '=', 'o.fk_id_cliente')  // Relacionar con la tabla clientes
    ->leftJoin('detalle_ordenes as d', 'd.fk_id_ord_pag', '=', 'o.id_or_pa')
    ->leftJoin('servicios as s', 's.id_ser', '=', 'd.fk_id_ser')
    ->leftJoin('sucursales as suc', 'suc.id_suc', '=', 'ca.fk_id_suc')  // Relacionar con la tabla sucursales
    ->select(
        'm.id_movimiento_caja',
        'm.tipo_movimiento',
        'm.monto',
        'm.fecha_movimiento',
        'ca.nombre_caja',
        'u.nombre_usu as empleado',
        'o.metodo_pago',
        'm.tipo_movimiento',
        'm.descripcion',
        DB::raw("GROUP_CONCAT(DISTINCT s.nombre_ser ORDER BY s.nombre_ser SEPARATOR ', ') as servicios"),  // Concatenar los servicios
        'cl.nombre_cli as cliente',  // Nombre del cliente
        'suc.nombre_suc as sucursal'  // Nombre de la sucursal
    )
    ->groupBy('m.id_movimiento_caja', 'm.tipo_movimiento', 'm.monto', 'm.fecha_movimiento', 'ca.nombre_caja', 'u.nombre_usu', 'o.metodo_pago', 'cl.nombre_cli', 'suc.nombre_suc') // Agrupar por los campos únicos
    ->orderByDesc('m.fecha_movimiento') // Ordenar por fecha de movimiento
    ->get();
}
public static function registrosDelDiaActualCaja()
{
    return DB::table('movimientos_caja as m')
    ->join('cajas as ca', 'ca.id_caja', '=', 'm.fk_id_caja')
    ->join('usuarios as u', 'u.id_usu', '=', 'm.fk_id_usu')
    ->leftJoin('ordenes_pago as o', 'o.id_or_pa', '=', 'm.fk_id_or_pa')
    ->leftJoin('clientes as cl', 'cl.id_cli', '=', 'o.fk_id_cliente')  // Relacionar con la tabla clientes
    ->leftJoin('detalle_ordenes as d', 'd.fk_id_ord_pag', '=', 'o.id_or_pa')
    ->leftJoin('servicios as s', 's.id_ser', '=', 'd.fk_id_ser')
    ->leftJoin('sucursales as suc', 'suc.id_suc', '=', 'ca.fk_id_suc')  // Relacionar con la tabla sucursales
    ->select(
        'm.id_movimiento_caja',
        'm.tipo_movimiento',
        'm.monto',
        'm.fecha_movimiento',
        'ca.nombre_caja',
        'u.nombre_usu as empleado',
        'o.metodo_pago',
        'm.tipo_movimiento',
        'm.descripcion',
        DB::raw("GROUP_CONCAT(DISTINCT s.nombre_ser ORDER BY s.nombre_ser SEPARATOR ', ') as servicios"),  // Concatenar los servicios
        'cl.nombre_cli as cliente',  // Nombre del cliente
        'suc.nombre_suc as sucursal'  // Nombre de la sucursal
    )
    ->whereDate('m.fecha_movimiento', '=', date('Y-m-d')) // Filtrar por la fecha actual
    ->groupBy('m.id_movimiento_caja', 'm.tipo_movimiento', 'm.monto', 'm.fecha_movimiento', 'ca.nombre_caja', 'u.nombre_usu', 'o.metodo_pago', 'cl.nombre_cli', 'suc.nombre_suc') // Agrupar por los campos únicos
    ->orderByDesc('m.fecha_movimiento') // Ordenar por fecha de movimiento
    ->get();
}

public static function registrosDelDiaActualCuenta()
{
    return DB::table('movimientos_cuenta as m')
        ->join('cuentas_bancarias as c', 'c.id_cuenta', '=', 'm.fk_id_cuenta')
        ->join('usuarios as u', 'u.id_usu', '=', 'm.fk_id_usu')
        ->leftJoin('detalle_ordenes as d', 'd.fk_id_ord_pag', '=', 'm.fk_id_or_pa')
        ->leftJoin('servicios as s', 's.id_ser', '=', 'd.fk_id_ser')
        ->leftJoin('ordenes_pago as o', 'o.id_or_pa', '=', 'd.fk_id_ord_pag')
        ->leftJoin('clientes as cl', 'cl.id_cli', '=', 'o.fk_id_cliente')
        ->leftJoin('cajas as ca', 'ca.id_caja', '=', 'm.fk_id_caja')  // Relacionar con caja
        ->leftJoin('sucursales as suc', 'suc.id_suc', '=', 'ca.fk_id_suc')  // Relacionar con sucursal
        ->select(
            'm.id_movimiento_cuenta',
            'm.tipo_movimiento',
            'm.monto',
            'm.fecha_movimiento',
            'c.banco_cuenta',
            'c.numero_cuenta',
            'u.nombre_usu as empleado',
            DB::raw('GROUP_CONCAT(DISTINCT s.nombre_ser ORDER BY s.nombre_ser SEPARATOR ", ") AS servicios'),
            'cl.nombre_cli as cliente',
            'ca.nombre_caja as caja',  // Nombre de la caja
            'suc.nombre_suc as sucursal'  // Nombre de la sucursal
        )
        ->whereDate('m.fecha_movimiento', '=', now()->toDateString()) // Filtrar por la fecha actual
        ->groupBy(
            'm.id_movimiento_cuenta',
            'm.tipo_movimiento',
            'm.monto',
            'm.fecha_movimiento',
            'c.banco_cuenta',
            'c.numero_cuenta',
            'u.nombre_usu',
            'cl.nombre_cli',
            'ca.nombre_caja',
            'suc.nombre_suc'
            
        )
        ->orderByDesc('m.fecha_movimiento')
        ->get();
}




}
