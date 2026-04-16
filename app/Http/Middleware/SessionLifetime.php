<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionLifetime
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $rolId = $user->rol_id ?? $user->role ?? 3;
            
            // Admin: sesión larga (120 minutos) y NO expira al cerrar navegador
            if ($rolId == 1) {
                config(['session.lifetime' => 120]);
                config(['session.expire_on_close' => false]); // 👈 Admin mantiene sesión
            } 
            // Empleados y clientes: sesión corta (30 minutos) y SÍ expira al cerrar navegador
            else {
                config(['session.lifetime' => 30]);
                config(['session.expire_on_close' => true]); // 👈 Se cierra al cerrar navegador
            }
        }
        
        return $next($request);
    }
}