<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\cajasController;
use App\Http\Controllers\clientesController;
use App\Http\Controllers\cuentasController;
use App\Http\Controllers\detallesController;
use App\Http\Controllers\ecxelController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\movimientosCajasController;
use App\Http\Controllers\ordenesController;
use App\Http\Controllers\pdfController;
use App\Http\Controllers\serviciosController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\UsuariosController;
use App\Models\Details;
use App\Models\movimientoCajas;
use App\Models\SucursalModel;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;


Route::get('/', [AuthController::class, 'showLoginForm'])->name('frmLogin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/login', [AuthController::class, 'login'])->name('inicioSession');

Route::get('/kpi', [KpiController::class, 'index'])->name('kpi.index');  // Ruta para el controlador KpiController

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // iria la ruta q solo el admin entre
});
// Ruta para listar empresas
Route::get('empresa', [EmpresaController::class, 'index'])->name('empresa.index')->middleware('admin');

// Ruta para mostrar el formulario de edición de una empresa
Route::get('empresa/{id_emp}/editar', [EmpresaController::class, 'editar'])->name('editar.empresa')->middleware('admin');

// Ruta para procesar la actualización de la empresa
Route::post('empresa/actualizar', [EmpresaController::class, 'actualizar'])->name('empresa.actualizar')->middleware('admin');

//sucusal
Route::get('sucursal/index', [SucursalController::class, 'index'])->name('sucursal.index')->middleware('admin');
Route::get('sucusal/nuevo', [SucursalController::class, 'nuevo'])->name('sucursal.nuevo')->middleware('admin');
Route::post('sucursal/guardarDatos', [SucursalController::class, 'guardarDatos'])->name('guardarDatos')->middleware('admin');
Route::get('sucursal/editar/{id_suc}', [SucursalController::class, 'editar'])->name('sucursal.editar')->middleware('admin');
Route::post('sucursal/actualizar/{id_suc}', [SucursalController::class, 'actualizar'])->name('sucursal.actualizar')->middleware('admin');
Route::get('sucursal/eliminar/{id_suc}', [SucursalController::class, 'eliminar'])->name('sucursal.eliminar')->middleware('admin');
//usuarios
Route::get('usuarios/index', [UsuariosController::class, 'index'])->name('usuarios.index')->middleware('admin');
Route::get('usuarios/nuevo', [UsuariosController::class, 'nuevo'])->name('usuario.nuevo')->middleware('admin');
Route::post('usuarios/guardardatosAdmin', [UsuariosController::class, 'guardardatosAdmin'])->name('guardar.usuario.admin')->middleware('admin');
Route::get('/cajas/disponibles/{id_suc}', [CajasController::class, 'cajasDisponibles'])->name('cajas.disponibles');

Route::get('usuarios/editar/{id_usu}', [UsuariosController::class, 'editar'])->name('usuario.editar')->middleware('admin');
Route::post('usuarios/actualizarAdmin/{id_usu}', [UsuariosController::class, 'actualizarAdimin'])->name('actualizar.usuario.admin')->middleware('admin');
Route::get('usuarios/eliminarAdmin/{id_usu}', [UsuariosController::class, 'eliminar'])->name('usuario.eliminarAdmin')->middleware('admin');
Route::get('usuarios/indexCli', [UsuariosController::class, 'indexCli'])->name('usuarios.clientes');
Route::post('cajas/actualizarcaja', [cajasController::class, 'actualzarCaja'])->name('caja.actualizarEmp');



// rutas de servicios 

Route::get('servicios/index', [serviciosController::class, 'index'])->name('servicios.index')->middleware('admin');
Route::get('servicios/editar/{id_ser}', [serviciosController::class, 'editar'])->name('servicios.editar')->middleware('admin');
Route::post('servicios/actualizarSer/{id_ser}', [serviciosController::class, 'actualizar'])->name('servicios.actualizar')->middleware('admin');
Route::get('servicios/nuevo', [serviciosController::class, 'nuevo'])->name('servicios.nuevo')->middleware('admin');
Route::post('servicios/guardar', [serviciosController::class, 'guardar'])->name('servicios.guardar')->middleware('admin');
Route::get('servicios/eliminar/{id_ser}', [serviciosController::class, 'eliminar'])->name('servicios.eliminar')->middleware('admin');
//ordenes de pago 
Route::get('clientes/orden/{id_cli}', [ordenesController::class, 'crearOrden'])->name('ordenes.crear');
Route::get('detalles/index/', [detallesController::class, 'index'])->name('detalles.index');
Route::post('detalles/guardar', [detallesController::class, 'guardar'])->name('detalles.guardar');
Route::delete('/detalles/eliminar/{id_det_ord}', [DetallesController::class, 'eliminar'])->name('detalles.eliminar');
Route::post('orden/actualizar/{id_or_pa}', [ordenesController::class, 'actualizar'])->name('ordenes.actualizar');

Route::get('cajas/index', [cajasController::class, 'index'])->name('cajas.index')->middleware('admin');
Route::get('cajas/nuevo', [cajasController::class, 'nuevo'])->name('cajas.nuevo')->middleware('admin');
Route::post('cajas/guardar', [cajasController::class, 'guardar'])->name('caja.guardar')->middleware('admin');
Route::get('caajas/editar/{id_caja}', [cajasController::class, 'editar'])->name('cajas.editar')->middleware('admin');
Route::post('cajas/actualizar/{id_caja}', [cajasController::class, 'actualizar'])->name('caja.actualizar')->middleware('admin');
Route::get('cajas/eliminar/{id_caja}', [cajasController::class, 'eliminar'])->name('cajas.eliminar')->middleware('admin');

//cuentas
Route::get('cuentas/index', [cuentasController::class, 'index'])->name('cuentas.index')->middleware('admin');
Route::get('cuentas/nuevo', [cuentasController::class, 'nuevo'])->name('cuentas.nuevo')->middleware('admin');
Route::post('cuentas/guardar', [cuentasController::class, 'guardar'])->name('cuentas.guardar')->middleware('admin');
Route::get('cuentas/editar/{id_cuenta}', [cuentasController::class, 'editar'])->name('cuentas.editar')->middleware('admin');
Route::post('cuentas/actualizar/{id_cuenta}', [cuentasController::class, 'actualizar'])->name('cuentas.actualizar')->middleware('admin');
Route::get('cuentas/eliminar/{id_cuenta}', [cuentasController::class, 'eliminar'])->name('cuentas.eliminar')->middleware('admin');
Route::get('/usuario/{id_usu}/info', [UsuariosController::class, 'obtenerInformacionUsuario'])->name('usuario.info');
// clientes
Route::get('clientes/index', [clientesController::class, 'index'])->name('cliente.index');
Route::get('clientes/nuevo', [clientesController::class, 'nuevo'])->name('cliente.nuevo');
Route::post('clientes/guardar', [clientesController::class, 'guardar'])->name('cliente.guardar');
Route::get('clientes/editar/{id_cli}', [clientesController::class, 'editar'])->name('clientes.editar');
Route::post('clientes/actualizar/{id_cli}', [clientesController::class, 'actualizarCli'])->name('clientes.actualizar');
Route::get('ordenes/general', [ordenesController::class, 'general'])->name('ordenes.general');
Route::get('ordenes/diario', [ordenesController::class, 'registrosDelDiaActualCaja'])->name('ordenes.diario');
Route::get('ordenes/diarioCuenta', [ordenesController::class, 'registrosDiaCuentas'])->name('ordenes.diario.cuenta');

Route::get('pdf/dia-caja', [pdfController::class, 'generarPDF'])->name('reportes.diario.caja');
Route::get('pdf/dia', [pdfController::class, 'pdfCajasGeneral'])->name('reportes.general.cajas');
Route::get('cajas/cambio', [cajasController::class, 'cambioCaja'])->name('cambio.caja');
Route::get('ordenes/index', [ordenesController::class, 'index'])->name('ordenes.index');
Route::get('ordenes/detalles/{id_or_pa}', [ordenesController::class, 'detalles'])->name('ordenes.detalles');
Route::post('detalles/pagos', [detallesController::class, 'pagosDetalles'])->name('detalles.pagos');
Route::get('detalles/nota/{id_or_pa}', [pdfController::class, 'notaVenta'])->name('nota.venta');
Route::post('salidas/dinero', [movimientosCajasController::class, 'salidaDinero'])->name('salida.dinero');
Route::get('/exportar-dia', [ecxelController::class, 'exportarExcel'])->name('diario.excel');
Route::get('/exportar-general', [ecxelController::class, 'exportarExcelCajasGeneral'])->name('general.excel.cajas');

Route::get('empleados', function () {
    return view('employees.view');
})->name('empleados');
Route::get('detalles', function () {
    return view('employees.process');
})->name('detalles');

Route::get('reporteCaja', function () {
    $data = Details::where('usuario', auth()->user()->nombre_usu)->firstOrFail();

    $saldo = $data->valor_final;
    $billetes = [50, 20, 10, 5, 1]; // Billetes disponibles
    $monedas = [0.25, 0.1, 0.05, 0.01]; // Monedas disponibles

    $billetesResult = [];
    $monedasResult = [];

    // Calcular billetes
    foreach ($billetes as $billete) {
        $cantidadBilletes = floor($saldo / $billete);
        if ($cantidadBilletes > 0) {
            $billetesResult[] = ['billete' => $billete, 'cantidad' => $cantidadBilletes];
            $saldo -= $cantidadBilletes * $billete;
        }
    }

    // Calcular monedas
    foreach ($monedas as $moneda) {
        $cantidadMonedas = floor($saldo / $moneda);
        if ($cantidadMonedas > 0) {
            $monedasResult[] = ['moneda' => $moneda, 'cantidad' => $cantidadMonedas];
            $saldo -= $cantidadMonedas * $moneda;
        }
    }
    // Generar el PDF
    $pdf = PDF::loadView('pdf.reporte', compact('data','billetesResult','monedasResult'));

    // Descargar el PDF
    return $pdf->download('reporte_actividades.pdf');
})->name('reporteCaja');
