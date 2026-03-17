<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Muestra la página principal
     */
    public function welcome()
    {
        // Aquí puedes pasar datos a la vista
        // Por ejemplo: $productos = Producto::where('destacado', true)->get();
        
        return view('welcome');
    }
}