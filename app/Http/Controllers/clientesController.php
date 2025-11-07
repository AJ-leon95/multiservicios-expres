<?php

namespace App\Http\Controllers;

use App\Models\clientesModel;
use App\Models\EmpresaModel;
use Illuminate\Http\Request;

class clientesController extends Controller
{
    public function index()
    {
        $clientes = clientesModel::all();
        $empresa = EmpresaModel::first();
        return view('clientes.index', compact('clientes','empresa'));
    }

    public function nuevo()
    {

        return view("clientes.nuevo");
    }

    public function guardar(Request $request)
    {
        $request->merge([
            'placa_usu' => strtoupper($request->input('placa_usu')), // Convertir placa a mayúsculas
        ]);

        $request->validate([
            "nombre_cli"   => "required|string|max:255", // Nombre obligatorio, cadena, máx. 255 caracteres
            'telefono_cli' => ['nullable', 'regex:/^0[0-9]{9}$/'], // Teléfono opcional, numérico, 10-15 dígitos
            "cedula_cli"   => "required|numeric|digits:10", // Cédula obligatoria, numérica, 10 dígitos exactos
            "placa_cli" => "required|regex:/^(?![ÑDF])[A-Z]{2,3}-\d{3,4}$/",
            // "ncuenta_cli"  => "required|numeric|digits:10", // Número de cuenta obligatorio, numérico, 10 dígitos exactos
            "tipo_doc"     => "required|string", // Tipo de documento obligatorio
        ], [
            "nombre_cli.required"  => "El nombre es obligatorio.",
            "nombre_cli.string"    => "El nombre debe ser una cadena de texto.",
            "nombre_cli.max"       => "El nombre no debe exceder los 255 caracteres.",
            "telefono_cli.regex" => "El formato del número de teléfono es inválido. Debe contener exactamente 10 dígitos y comenzar con 0.",
            "telefono_cli.numeric"        => "El teléfono debe ser un número válido.",
            "telefono_cli.digits_between" => "El teléfono debe tener 10 dígitos.",

            "cedula_cli.required" => "El número de cédula es obligatorio.",
            "cedula_cli.numeric"  => "La cédula debe ser un número válido.",
            "cedula_cli.digits"   => "La cédula debe tener exactamente 10 dígitos.",

            "placa_cli.required" => "La placa es obligatoria.",
            "placa_cli.regex"    => "La placa debe tener un formato válido (Ejemplo: AAA-1234, AA-1234, GAA-1234) Letras iniciales no permitidas(Ñ,D,F).",

            // "ncuenta_cli.required" => "El número de cuenta es obligatorio.",
            // "ncuenta_cli.numeric"  => "El número de cuenta debe ser un número válido.",
            // "ncuenta_cli.digits"   => "El número de cuenta debe tener exactamente 10 dígitos.",

            "tipo_doc.required" => "El tipo de documento es obligatorio.",
            "tipo_doc.string"   => "El tipo de documento debe ser una cadena de texto.",
        ]);


        // dd($request->all());
        // dd($perfil_usu);
        clientesModel::create([
            "nombre_cli" => $request->input("nombre_cli"),
            "telefono_cli" => $request->input("telefono_cli"),
            "cedula_cli" => $request->input("cedula_cli"),
            "placa_cli" => strtoupper($request->input("placa_cli")),
            "ncuenta_cli" => $request->input("ncuenta_cli"),
            "tipo_doc" => $request->input("tipo_doc"),

        ]);
        return redirect()->route('cliente.index')->with('success', 'Cliente creado exitosamente.');
    }
    public function editar($id_cli)
    {
        $cliente = clientesModel::find($id_cli);
        return view('clientes.editar', compact('cliente'));
    }
    public function actualizarCli(Request $request, $id_cli)
    {
        $usuario = clientesModel::find($id_cli);
        $request->merge([
            'placa_usu' => strtoupper($request->input('placa_usu')), // Convertir placa a mayúsculas
        ]);

        $request->validate([
            "nombre_cli" => "required|string|max:255", // Nombre es obligatorio, debe ser una cadena y no exceder los 255 caracteres
            "telefono_cli" => "nullable|numeric|digits_between:10,15", // Teléfono opcional, debe ser un número con entre 10 y 15 dígitos
            "cedula_cli" => "required|numeric|digits:10", // Cédula opcional, debe ser un número con exactamente 10 dígitos
            "placa_cli" => "required|regex:/^(?![ÑDF])[A-Z]{2,3}-\d{3,4}$/", // Placa opcional, debe seguir el formato ABCD-123
            "ncuenta_cli" => "required|numeric|digits:10",
            "tipo_doc" => "required", // Número de cuenta opcional, debe ser un número con exactamente 10 dígitos
        ], [
            "nombre_cli.required"  => "El nombre es obligatorio.",
            "nombre_cli.string"    => "El nombre debe ser una cadena de texto.",
            "nombre_cli.max"       => "El nombre no debe exceder los 255 caracteres.",

            "telefono_cli.numeric"        => "El teléfono debe ser un número válido.",
            "telefono_cli.digits_between" => "El teléfono debe tener entre 10 y 15 dígitos.",

            "cedula_cli.required" => "El número de cédula es obligatorio.",
            "cedula_cli.numeric"  => "La cédula debe ser un número válido.",
            "cedula_cli.digits"   => "La cédula debe tener exactamente 10 dígitos.",

            "placa_cli.required" => "La placa es obligatoria.",
            "placa_cli.regex"    => "La placa debe tener un formato válido (Ejemplo: AAA-1234, AA-1234, GAA-1234).",

            "ncuenta_cli.required" => "El número de cuenta es obligatorio.",
            "ncuenta_cli.numeric"  => "El número de cuenta debe ser un número válido.",
            "ncuenta_cli.digits"   => "El número de cuenta debe tener exactamente 10 dígitos.",

            "tipo_doc.required" => "El tipo de documento es obligatorio.",
            "tipo_doc.string"   => "El tipo de documento debe ser una cadena de texto.",
        ]);



        $usuario->update([
            'nombre_cli' => $request->nombre_cli,
            'telefono_cli' => $request->telefono_cli,
            'cedula_cli' => $request->cedula_cli,
            'placa_cli' => strtoupper($request->placa_cli),
            'ncuenta_cli' => $request->ncuenta_cli,
            "tipo_doc" => $request->input("tipo_doc"),

        ]);
        return redirect()->route('cliente.index')->with('success', 'usuario actualizado correctamente');
    }
}
