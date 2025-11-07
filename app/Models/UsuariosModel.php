<?php
//esta en la carpeta 
namespace App\Models;

use Carbon\Carbon;
//si es de loguin necesita heredar de esta clase 
use Illuminate\Foundation\Auth\User as Authenticatable;
//si hereda de esta clase es capas de manjar correos en tiemoi real investigar
use Illuminate\Notifications\Notifiable;
//aqui esta la herencia investiga
class UsuariosModel extends Authenticatable
{

    public $timestamps = false;

    use Notifiable; //habilia las notificaciones
    protected $table = 'usuarios'; //nombre de la tabla
    protected $primaryKey = 'id_usu';
    //array proteguidos para hacer un create o un update debe llamarse asi el array para esto si un atributo no esta aqui se debe llara manualmente 
    protected $fillable = [
        'id_usu',
        'nombre_usu',
        'correo_usu',
        'telefono_usu',
        'placa_usu',
        'cedula_usu',
        'perfil_usu',
        'contrasenia',
        'ncuenta_usu',
        'fk_id_suc',
        'estado_usu',
        'fk_id_caja',
        'hora_inicio_session',
        'hora_fin_session',
        'tiempo_acumulado'
    ];
    // este atributo se debe llamar asi ya que esto no hace visible la informacion sencible
    protected $hidden = [
        'contrasenia',
        'remember_token',
    ];

    public function caja(){
        return $this->belongsTo(cajasModel::class,'fk_id_caja');
    }

    public function iniciarSesion()
    {
        if ($this->tiempo_acumulado >= 28800) { // 8 horas en segundos
            $this->tiempo_acumulado = 0; // Reinicia el contador
        }

        $this->hora_inicio_session = Carbon::now();
        $this->estado_usu = 'ACTIVO';
        $this->save();
    }

    public function cerrarSesion()
    {
        if ($this->estado_usu === 'ACTIVO' && $this->hora_inicio_session) {
            $tiempoTranscurrido = Carbon::parse($this->hora_inicio_session)->diffInSeconds(Carbon::now());
            $this->tiempo_acumulado += $tiempoTranscurrido;

            if ($this->tiempo_acumulado >= 28800) {
                $this->tiempo_acumulado = 28800; // Máximo 8 horas
            }

            $this->estado_usu = 'INACTIVO';
            $this->save();
        }
    }

    public function getTiempoActivo()
    {
        if ($this->tiempo_acumulado >= 28800) {
            return 'Jornada Completa';
        }

        if ($this->estado_usu === 'ACTIVO' && $this->hora_inicio_session) {
            $tiempoActual = Carbon::parse($this->hora_inicio_session)->diffInSeconds(Carbon::now());
            $totalTiempo = $this->tiempo_acumulado + $tiempoActual;

            if ($totalTiempo >= 28800) {
                return 'Jornada Completa';
            }

            return gmdate("H:i:s", $totalTiempo); // Convierte segundos a HH:MM:SS
        }

        return gmdate("H:i:s", $this->tiempo_acumulado);
    }

    /**
     * funcion especial larvel para la el login  busca email y password y como en mi tabla se llama contraseña lo que hace 
     * esta fucnion es sobreescribir o decirle a laravel que use a contrasenia en es de password y por eso no se debe cambiar el nombre 
     * de la funcion  se deberia hacer lo mosmo para el email pero como en confic/auth.php editamos los provites 
     */
    public function getAuthPassword()
    {
        return $this->contrasenia;
    }

    /**
     * Encripta la contraseña automáticamente al asignarla.
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['contrasenia'] = bcrypt(value: $value);
    }
    public function sucursal()
    {
        return $this->belongsTo(SucursalModel::class, 'fk_id_suc', 'id_suc');
    }
}
