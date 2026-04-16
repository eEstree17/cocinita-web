<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class Localization
{
    public function handle(Request $request, Closure $next)
    {
        // Verificar si hay idioma en la sesión
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }
        
        // También por URL (ej: ?lang=es)
        if ($request->has('lang')) {
            $lang = $request->get('lang');
            if (in_array($lang, ['es', 'en', 'fr'])) {
                Session::put('locale', $lang);
                App::setLocale($lang);
            }
        }
        
        // Si no hay idioma, usar español por defecto
        if (!Session::has('locale')) {
            Session::put('locale', 'es');
            App::setLocale('es');
        }
        
        return $next($request);
    }
}