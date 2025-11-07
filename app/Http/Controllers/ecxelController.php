<?php

namespace App\Http\Controllers;

use App\Exports\ReportesDia;
use App\Models\kpiModel;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class ecxelController extends Controller
{
    public function exportarExcel()
    {
        // Llamar al modelo para obtener los datos
    $datos = kpiModel::registrosDelDiaActualCaja();

    // Crear un archivo Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Encabezados
    $encabezados = [
        'Cliente', 'Empleado', 'Caja',  'Entrada/Salida',
        'Descripcion','Metodo de pago','Fecha-hora', 'Monto', 'Sucursal',
        'Servicio'
    ];
    $sheet->fromArray($encabezados, null, 'A1');

    // Agregar datos
    $fila = 2; // Iniciar después de los encabezados
    foreach ($datos as $dato) {
         
        $sheet->fromArray([
          
            $dato->cliente,
            $dato->empleado,
            $dato->nombre_caja,
            $dato->tipo_movimiento,
            $dato->descripcion,
            $dato->metodo_pago,
            $dato->fecha_movimiento,
            $dato->monto,
            $dato->sucursal,
            $dato->servicios,
        ], null, "A{$fila}");
        $fila++;
    }

    // Generar archivo para descarga
    $writer = new Xlsx($spreadsheet);
    $nombreArchivo = "Reporte_" . date('Y-m-d_H-i-s') . ".xlsx";
    $rutaArchivo = storage_path($nombreArchivo);

    // Guardar archivo temporalmente
    $writer->save($rutaArchivo);

    // Descargar archivo
    return response()->download($rutaArchivo)->deleteFileAfterSend(true);
    }
    public function exportarExcelCajasGeneral()
    {
        // Llamar al modelo para obtener los datos
    $datos = kpiModel::generalCajas();

    // Crear un archivo Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Encabezados
    $encabezados = [
        'Cliente', 'Empleado', 'Caja',  'Entrada/Salida',
        'Descripcion','Metodo de pago','Fecha-hora', 'Monto', 'Sucursal',
        'Servicio'
    ];
    $sheet->fromArray($encabezados, null, 'A1');

    // Agregar datos
    $fila = 2; // Iniciar después de los encabezados
    foreach ($datos as $dato) {
         
        $sheet->fromArray([
          
            $dato->cliente,
            $dato->empleado,
            $dato->nombre_caja,
            $dato->tipo_movimiento,
            $dato->descripcion,
            $dato->metodo_pago,
            $dato->fecha_movimiento,
            $dato->monto,
            $dato->sucursal,
            $dato->servicios,
        ], null, "A{$fila}");
        $fila++;
    }

    // Generar archivo para descarga
    $writer = new Xlsx($spreadsheet);
    $nombreArchivo = "Reporte_" . date('Y-m-d_H-i-s') . ".xlsx";
    $rutaArchivo = storage_path($nombreArchivo);

    // Guardar archivo temporalmente
    $writer->save($rutaArchivo);

    // Descargar archivo
    return response()->download($rutaArchivo)->deleteFileAfterSend(true);
    }
}
