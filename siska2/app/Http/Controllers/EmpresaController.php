<?php

namespace App\Http\Controllers;

use App\Models\EmpresaModel;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresa = EmpresaModel::first();
        return view("empresa/index", compact("empresa"));
    }
    public function editar(Request $request)
    {
        // Validar que el id_emp esté presente y sea un entero
        // $request->validate([
        //     'id_emp' => 'required|integer|exists:empresas,id_emp',
        // ]);

        // Obtener la empresa usando el ID
        $empresa = EmpresaModel::findOrFail($request->id_emp);

        // Pasar la empresa a la vista de edición
        return view("empresa.editar", compact("empresa"));
        // dd($empresa);
    }

    public function actualizar(Request $request)
    {
        // Validar el RUC antes de continuar
        if (!$this->validarRucEcuador($request->ruc)) {
            return back()->withErrors(['ruc' => 'El RUC ingresado no es válido.'])->withInput();
        }

        // Validar los demás campos del formulario
        $request->validate([
            'id_emp' => 'required|integer|exists:empresas,id_emp',
            'nombre' => 'required|string|max:255',
            'ruc' => 'required|digits:13',
            'hora_entrada' => 'required',
            'hora_salida' => 'required'
        ], [
            'id_emp.required' => 'El campo ID de la empresa es obligatorio.',
            'id_emp.integer' => 'El ID de la empresa debe ser un número entero.',
            'nombre.required' => 'El nombre de la empresa es obligatorio.',
            'nombre.string' => 'El nombre de la empresa debe ser una cadena de texto.',
            'nombre.max' => 'El nombre de la empresa no debe exceder los 255 caracteres.',
            'ruc.required' => 'El RUC es obligatorio.',
            'ruc.digits' => 'El RUC debe tener exactamente 13 dígitos.',
        ]);

        try {
            // Obtener la empresa y actualizar los datos
            $empresa = EmpresaModel::findOrFail($request->id_emp);
            $empresa->nombre = $request->nombre;
            $empresa->ruc = $request->ruc;
            $empresa->hora_entrada = $request->hora_entrada;
            $empresa->hora_salida = $request->hora_salida;
            $empresa->save();

            // Redirigir con mensaje de éxito
            return redirect()->route('empresa.index')
                ->with('success', 'Los datos de la empresa se actualizaron correctamente.');
        } catch (\Exception $e) {
            // Log de error y redirección con mensaje de fallo
            logger()->error('Error al actualizar empresa:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Ocurrió un error al actualizar la empresa.');
        }
    }

    /**
     * Valida un RUC de Ecuador.
     */
    private function validarRucEcuador($ruc)
    {
        if (!preg_match('/^\d{13}$/', $ruc)) {
            return false;
        }

        $provincia = (int) substr($ruc, 0, 2);
        if ($provincia < 1 || $provincia > 24) {
            return false;
        }

        $tercerDigito = (int) $ruc[2];

        if ($tercerDigito < 6) { // Persona natural
            return $this->validarCedula(substr($ruc, 0, 10));
        } elseif ($tercerDigito == 6) { // Institución pública
            return $this->validarModulo11(substr($ruc, 0, 9), [3, 2, 7, 6, 5, 4, 3, 2]);
        } elseif ($tercerDigito == 9) { // Sociedad privada
            return $this->validarModulo11(substr($ruc, 0, 10), [4, 3, 2, 7, 6, 5, 4, 3, 2]);
        }

        return false;
    }

    /**
     * Valida un número de cédula de Ecuador.
     */
    private function validarCedula($cedula)
    {
        $coeficientes = [2, 1, 2, 1, 2, 1, 2, 1, 2];
        $suma = 0;

        for ($i = 0; $i < 9; $i++) {
            $valor = (int) $cedula[$i] * $coeficientes[$i];
            if ($valor >= 10) $valor -= 9;
            $suma += $valor;
        }

        $digitoVerificador = (10 - ($suma % 10)) % 10;
        return $digitoVerificador == (int) $cedula[9];
    }

    /**
     * Valida un número de RUC usando el algoritmo de Módulo 11.
     */
    private function validarModulo11($rucBase, $coeficientes)
    {
        $suma = 0;
        $longitud = count($coeficientes);

        for ($i = 0; $i < $longitud; $i++) {
            $suma += (int) $rucBase[$i] * $coeficientes[$i];
        }

        $digitoVerificador = 11 - ($suma % 11);
        if ($digitoVerificador == 11) $digitoVerificador = 0;
        if ($digitoVerificador == 10) $digitoVerificador = 1;

        return $digitoVerificador == (int) $rucBase[$longitud];
    }
}
