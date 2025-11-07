<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Autenticacion
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Registrar contenido de la sesión (opcional, para depuración)
            logger()->info('Contenido de la sesión:', session()->all());
    
            // Verificar si el usuario está autenticado
            if (auth()->check()) {
                $user = auth()->user();
    
                logger()->info('Usuario autenticado:', [
                    'id' => $user->id_usu,
                    'nombre' => $user->nombre_usu,
                    'perfil' => $user->perfil_usu,
                ]);
    
                // Verificar si el perfil es "ADMINISTRADOR"
                if ($user->perfil_usu !== 'ADMINISTRADOR') {
                    logger()->warning('Acceso denegado para el usuario no administrador.', [
                        'id' => $user->id_usu,
                        'perfil' => $user->perfil_usu,
                    ]);
    
                    return redirect()->route('kpi.index')->with('error', 'No tienes permisos para acceder a esta página.');
                }
            } else {
                // Si no está autenticado, redirigir al inicio de sesión
                logger()->warning('No hay usuario autenticado.');
                return redirect()->route('kpi.index')->with('error', 'Debes iniciar sesión para acceder.');
            }
        } catch (\Exception $e) {
            // Registrar cualquier error en el middleware
            logger()->error('Error en el middleware:', ['error' => $e->getMessage()]);
            return redirect()->route('kpi.index')->with('error', 'Ocurrió un error.');
        }
    
        // Permitir acceso a la página
        return $next($request);
    }
    
    
    }

