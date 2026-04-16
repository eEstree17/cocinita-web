<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Closure;
use Illuminate\Session\TokenMismatchException;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        //
    ];

    public function handle($request, Closure $next)
    {
        try {
            return parent::handle($request, $next);
        } catch (TokenMismatchException $e) {
            // Para peticiones AJAX
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Sesión expirada, recarga la página'], 419);
            }
            
            // Redirigir a la página de error amigable
            return redirect('/error-session')
                ->with('error', 'Tu sesión expiró. Por favor, inicia sesión nuevamente.');
        }
    }
}