<?php

namespace App\Http\Controllers;
use App\Models\kpiModel;
use App\Models\OrdenesModel;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class pdfController extends Controller
{
    

    public function generarPDF()
    {
        // Obtener los registros del día actual (ya filtrados)
        $reportes = kpiModel::registrosDelDiaActualCaja(); // O el nombre de tu función para obtener los reportes del día
        
        // Cargar la vista PDF y pasar los datos
        $pdf = PDF::loadView('pdf.dia', compact('reportes'));
    
        // Establecer el tamaño del papel en vertical (A4)
        $pdf->setPaper('A4', 'portrait');
    
        // Configurar opciones de renderizado para evitar saltos de página innecesarios y habilitar HTML5
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,  // Habilitar el parser HTML5
            'isPhpEnabled' => true,         // Habilitar PHP (si es necesario para tu lógica)
            'isHtml5ParserEnabled' => true, // Habilitar soporte para etiquetas HTML5
            'no-images' => false            // Permitir imágenes (si las tienes)
        ]);
    
        // Establecer márgenes para evitar cortes en los bordes del contenido
        $pdf->setOption('margin-top', 10);
        $pdf->setOption('margin-bottom', 10);
        $pdf->setOption('margin-left', 5);
        $pdf->setOption('margin-right', 5);
    
        // Descargar el PDF
        return $pdf->download('servicios_' . date('d_m_Y') . '.pdf');
    }
    

    public function pdfCajasGeneral()
    {
        // Obtener los registros del día actual (ya filtrados)
        $reportes = kpiModel::generalCajas(); // O el nombre de tu función para obtener los reportes del día
        
        // Cargar la vista PDF y pasar los datos
        $pdf = PDF::loadView('pdf.generalCajas', compact('reportes'));
    
        // Establecer el tamaño del papel en vertical (A4)
        $pdf->setPaper('A4', 'portrait');
    
        // Configurar opciones de renderizado para evitar saltos de página innecesarios y habilitar HTML5
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,  // Habilitar el parser HTML5
            'isPhpEnabled' => true,         // Habilitar PHP (si es necesario para tu lógica)
            'isHtml5ParserEnabled' => true, // Habilitar soporte para etiquetas HTML5
            'no-images' => false            // Permitir imágenes (si las tienes)
        ]);
    
        // Establecer márgenes para evitar cortes en los bordes del contenido
        $pdf->setOption('margin-top', 10);
        $pdf->setOption('margin-bottom', 10);
        $pdf->setOption('margin-left', 5);
        $pdf->setOption('margin-right', 5);
    
        // Descargar el PDF
        return $pdf->download('servicios_' . date('d_m_Y') . '.pdf');
    }
public function notaVenta($id_or_pa)
{
    // Obtener la orden de pago por el ID de la nota de venta
    $orden = OrdenesModel::with(['cliente', 'detalles.servicio']) // Asegúrate de que las relaciones estén definidas en tus modelos
                ->where('id_or_pa', $id_or_pa) // Buscar por ID de la orden
                ->first();

    if (!$orden) {
        return redirect()->back()->with('error', 'Orden no encontrada');
    }

    // Generar el PDF con los datos de la orden
    $pdf = PDF::loadView('pdf.nota', compact('orden'));

    // Retornar el PDF para su descarga
    return $pdf->download('nota_venta_' . $orden->id_orden . '.pdf');
}

    
}
