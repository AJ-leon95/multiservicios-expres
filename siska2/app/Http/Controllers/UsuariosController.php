<?php

namespace App\Http\Controllers;

use App\Models\cajasModel;
use App\Models\CuentasModel;
use App\Models\SucursalModel;
use App\Models\UsuariosModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios = UsuariosModel::all();
        return view("usuarios/index", compact("usuarios"));
    }
    public function indexCli()
    {
        $usuario = UsuariosModel::where('perfil_usu', 'CLIENTE')->get();
        return view("usuarios/indexCli", compact("usuario"));
    }
    public function nuevo()
    {
        $sucursales = SucursalModel::all();
        return view("usuarios.nuevo", compact("sucursales"));
    }

    public function guardardatosAdmin(Request $request)
    {
        $request->validate([
            "nombre_usu" => "required|string|max:255",
            "correo_usu" => "required|email|max:255|unique:usuarios,correo_usu",
            "telefono_usu" => "required|numeric|digits:10|unique:usuarios,telefono_usu", // Validación única del teléfono
            "cedula_usu" => "required|numeric|digits:10|unique:usuarios,cedula_usu", // Validación única de la cédula
            "perfil_usu" => "required|in:ADMINISTRADOR,EMPLEADO",
            "contrasenia" => "required|min:8",
            "estado_usu" => "required|in:ACTIVO,INACTIVO",
            "fk_id_suc" => [
                "nullable",
                "required_if:perfil_usu,EMPLEADO",
                "exists:sucursales,id_suc",
            ],
            "fk_id_caja" => [
                "nullable",
                "required_if:perfil_usu,EMPLEADO",
                "exists:cajas,id_caja",
            ], // Validación condicional para 'fk_id_caja'
        ], [
            "telefono_usu.unique" => "El teléfono ingresado ya está registrado.",
            "cedula_usu.unique" => "La cédula ingresada ya está registrada.",
            "nombre_usu.required" => "El nombre es obligatorio.",
            "nombre_usu.string" => "El nombre debe ser una cadena de texto.",
            "nombre_usu.max" => "El nombre no debe exceder los 255 caracteres.",

            "correo_usu.required" => "El correo es obligatorio.",
            "correo_usu.email" => "Por favor, ingrese un correo válido.",
            "correo_usu.max" => "El correo no debe exceder los 255 caracteres.",
            "correo_usu.unique" => "Este correo ya está registrado en el sistema.",

            "telefono_usu.required" => "El teléfono es obligatorio.",
            "telefono_usu.numeric" => "El teléfono debe ser un número válido.",
            "telefono_usu.digits_between" => "El teléfono debe tener 10.",

            "cedula_usu.required" => "La cédula es obligatoria.",
            "cedula_usu.numeric" => "La cédula debe ser un número.",
            "cedula_usu.digits" => "La cédula debe tener exactamente 10 dígitos.",

            "perfil_usu.required" => "El perfil es obligatorio.",
            "perfil_usu.in" => "El perfil debe ser 'ADMINISTRADOR' o 'EMPLEADO'.",

            "contrasenia.required" => "La contraseña es obligatoria.",
            "contrasenia.min" => "La contraseña debe tener al menos 8 caracteres.",

            "estado_usu.required" => "El estado es obligatorio.",
            "estado_usu.in" => "El estado debe ser 'ACTIVO' o 'INACTIVO'.",

            "fk_id_suc.required_if" => "La sucursal es obligatoria para los empleados.",
            "fk_id_suc.exists" => "La sucursal seleccionada no existe en la base de datos.",

            "fk_id_caja.required_if" => "La caja es obligatoria para los empleados.",
            "fk_id_caja.exists" => "La caja seleccionada no existe en la base de datos.",
        ]);

        $hashedPassword = Hash::make($request->input("contrasenia"));

        $usuario = UsuariosModel::create([
            "nombre_usu" => $request->input("nombre_usu"),
            "correo_usu" => $request->input("correo_usu"),
            "telefono_usu" => $request->input("telefono_usu"),
            "cedula_usu" => $request->input("cedula_usu"),
            "perfil_usu" => $request->input("perfil_usu"),
            'contrasenia' => $hashedPassword,
            "estado_usu" => $request->input("estado_usu"),
            "fk_id_suc" => $request->input("fk_id_suc"),
            "fk_id_caja" => $request->input("fk_id_caja"),
        ]);
        // dd($request->all()); 
        //     // Si es un empleado y tiene asignada una caja, actualizar el estado de la caja a INACTIVA
        if ($usuario->perfil_usu == 'EMPLEADO' && $usuario->fk_id_caja) {
            // Obtener la caja asignada
            $caja = cajasModel::find($usuario->fk_id_caja);

            // Verificar que la caja exista y esté activa
            if ($caja && $caja->estado_caja == 'ACTIVA') {
                // Cambiar el estado de la caja a INACTIVA
                $caja->estado_caja = 'INACTIVA';
                $caja->save(); // Guardar los cambios
            }
        }

        // Redirigir con mensaje de éxito
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function editar($id_usu)
    {
        $usuario = UsuariosModel::find($id_usu);
        $sucursales = SucursalModel::all();
        $sucursalAsociada = $usuario->sucursal;
        return view('usuarios.editar', compact('usuario', 'sucursales', 'sucursalAsociada'));
    }

    public function actualizarAdimin(Request $request, $id_usu)
    {
        $usuario = UsuariosModel::find($id_usu);

        // Validación de los datos del formulario
        $request->validate([
            "nombre_usu" => "required|string|max:255",
            "correo_usu" => [
                "required",
                "email",
                "max:255",
                "unique:usuarios,correo_usu," . $usuario->id_usu . ",id_usu" // Permite el mismo correo del usuario actual
            ],
            "telefono_usu" => "required|numeric|digits_between:10,15",
            "cedula_usu" => "required|numeric|digits:10",
            "perfil_usu" => "required|in:ADMINISTRADOR,EMPLEADO",
            "estado_usu" => "required|in:ACTIVO,INACTIVO",
            "fk_id_suc" => [
                "nullable", // Permitir nulo
                "required_if:perfil_usu,EMPLEADO", // Obligatorio si el perfil es 'EMPLEADO'
            ],
            "fk_id_caja" => [
                "nullable", // Permitir valores nulos
                "required_if:perfil_usu,EMPLEADO", // Requerido solo para empleados
                "exists:cajas,id_caja", // Verifica que la caja exista en la tabla
            ],  // Validación condicional para 'fk_id_caja'
        ], [
            "nombre_usu.required" => "El nombre es obligatorio.",
            "nombre_usu.string" => "El nombre debe ser una cadena de texto.",
            "nombre_usu.max" => "El nombre no debe exceder los 255 caracteres.",

            "correo_usu.required" => "El correo es obligatorio.",
            "correo_usu.email" => "Por favor, ingrese un correo válido.",
            "correo_usu.max" => "El correo no debe exceder los 255 caracteres.",
            "correo_usu.unique" => "Este correo ya está registrado en el sistema.",

            "telefono_usu.required" => "El teléfono es obligatorio.",
            "telefono_usu.numeric" => "El teléfono debe ser un número válido.",
            "telefono_usu.digits_between" => "El teléfono debe tener entre 10 y 15 dígitos.",

            "cedula_usu.required" => "La cédula es obligatoria.",
            "cedula_usu.numeric" => "La cédula debe ser un número.",
            "cedula_usu.digits" => "La cédula debe tener exactamente 10 dígitos.",

            "perfil_usu.required" => "El perfil es obligatorio.",
            "perfil_usu.in" => "El perfil debe ser 'ADMINISTRADOR' o 'EMPLEADO'.",
            "estado_usu.required" => "El estado es obligatorio.",
            "estado_usu.in" => "El estado debe ser 'ACTIVO' o 'INACTIVO'.",

            "fk_id_suc.required_if" => "La sucursal es obligatoria para los empleados.",
        ]);

        // Si el perfil es EMPLEADO, comprobar si hay un cambio en la caja
        $cajaAnterior = $usuario->fk_id_caja; // Caja anterior asignada al usuario
        $cajaNueva = $request->input('fk_id_caja'); // Nueva caja recibida del formulario

        // Si la caja anterior es diferente de la nueva, realizar cambios
        if ($usuario->perfil_usu == 'EMPLEADO') {

            // 1. Activar la caja anterior si es que está inactiva
            if ($cajaAnterior && $cajaAnterior != $cajaNueva) {
                $cajaAnt = cajasModel::find($cajaAnterior);
                if ($cajaAnt && $cajaAnt->estado_caja == 'INACTIVA') {
                    $cajaAnt->estado_caja = 'ACTIVA';  // Activamos la caja
                    $cajaAnt->save();  // Guardamos los cambios en la caja anterior
                }
            }

            // 2. Desactivar la nueva caja (si está activa)
            if ($cajaNueva) {
                $cajaNuevaObj = cajasModel::find($cajaNueva);
                if ($cajaNuevaObj && $cajaNuevaObj->estado_caja == 'ACTIVA') {
                    $cajaNuevaObj->estado_caja = 'INACTIVA';  // Desactivamos la nueva caja
                    $cajaNuevaObj->save();  // Guardamos los cambios en la nueva caja
                }
            }
        }

        // Actualizar los datos del usuario
        $usuario->update([
            'nombre_usu' => $request->nombre_usu,
            'correo_usu' => $request->correo_usu,
            'telefono_usu' => $request->telefono_usu,
            'cedula_usu' => $request->cedula_usu,
            'perfil_usu' => $request->perfil_usu,
            'estado_usu' => $request->estado_usu,
            'fk_id_suc' => $request->input('fk_id_suc') ?: null,  // Asigna null si fk_id_suc es vacío
            'fk_id_caja' => $cajaNueva,  // Asigna la nueva caja
        ]);

        // Redirigir a la lista de usuarios con un mensaje de éxito
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }


    public function eliminar($id_usu)
    {
        $usuario = UsuariosModel::find($id_usu);
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'usuario eliminado correctamente');
    }


    public function obtenerInformacionUsuario($id_usu)
    {
        // Buscar al usuario
        $usuario = UsuariosModel::find($id_usu);

        // Obtener la sucursal y la caja asociadas al usuario
        $sucursal = SucursalModel::find($usuario->fk_id_suc);
        $caja = CajasModel::find($usuario->fk_id_caja);

        // Obtener todas las cuentas bancarias disponibles
        $bancos = CuentasModel::all();  // Obtiene todas las cuentas bancarias de la base de datos

        // Retornar los datos en formato JSON
        return response()->json([
            'usuario' => $usuario->nombre_usu,
            'sucursal' => $sucursal ? $sucursal->nombre_suc : 'No asignada',
            'caja' => $caja ? $caja->nombre_caja : 'No asignada',
            'saldo_actual' => $caja ? $caja->saldo_actual : 'No disponible',
            'bancos' => $bancos,  // Pasamos todas las cuentas bancarias
        ]);
    }
}
