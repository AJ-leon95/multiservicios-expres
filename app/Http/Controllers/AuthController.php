<?php
// es donde esta este controlador 
namespace App\Http\Controllers;
//importa request es una clase para hacer peticiones http
use Illuminate\Http\Request;
use Carbon\Carbon;
//es una fachada es una clase estatica que usa un metodo del frameword
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //esta funcion muestra o carga el loguin la cual estoy usando en web.php como la raiz cuando el proycto inicie se vera primero el loguin
    public function showLoginForm()
    {
        return view('auth.login');
    }

    
    //  
    public function login(Request $request)
    {
        // Validar los campos del formulario
        $credentials = $request->validate([
            'correo_usu' => 'required|email',
            'contrasenia' => 'required',
        ]);

        // Buscar el usuario por correo
        $user = \App\Models\UsuariosModel::where('correo_usu', $credentials['correo_usu'])->first();

        // Verificar si el correo existe
        if (!$user) {
            session()->flash('error', 'El correo electrónico no existe, debe pedirle al admin q lo registre.');
            return back();
        }

        // Intentar autenticar con el correo y la contraseña
        if (\Auth::attempt([
            'correo_usu' => $credentials['correo_usu'],
            'password' => $credentials['contrasenia']
        ])) {
            // Si la autenticación es exitosa, regenerar la sesión
            $request->session()->regenerate();
            


            // Obtener el nombre y el perfil del usuario
            $userName = $user->nombre_usu;  // Suponiendo que 'name' es el campo con el nombre del usuario
            $userProfile = $user->perfil_usu;
            // Suponiendo que 'perfil_usu' es el campo con el perfil
            $usuario = Auth::user();
            // $usuario->iniciarSesion();
            // $usuario->hora_inicio_session = Carbon::now();
            // $usuario->hora_fin_session = null;
            // $usuario->estado_usu = 'ACTIVO'; // Reiniciar cuando inicia sesión
            $usuario->save();
            // Redirigir al dashboard con un mensaje de bienvenida
            session()->flash('success', "Bienvenido, {$userName}! Tu perfil es: {$userProfile}");
            return redirect()->route('kpi.index');
        }

        // Si la contraseña es incorrecta
        session()->flash('error', 'La contraseña es incorrecta, intente otra vez.');
        return back();
    }


    //metodo para cerrar session 
    public function logout(Request $request)
    {
        

        $usuario = Auth::user();
        // $usuario->cerrarSesion();

        // $usuario->hora_fin_session = Carbon::now();
        // $usuario->estado_usu = 'INACTIVO';
        $usuario->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
