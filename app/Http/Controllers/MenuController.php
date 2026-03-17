<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $categorias = Categoria::where('activo', true)->orderBy('orden')->get();
        $productos = Producto::with('categoria')
                      ->where('disponible', true)
                      ->paginate(12);
        
        return view('menu', compact('categorias', 'productos'));
    }

    public function categoria($slug)
    {
        // Buscar categoría por slug
        $categoria = Categoria::where('slug', $slug)->firstOrFail();
        
        // Obtener productos de esa categoría
        $productos = Producto::where('categoria_id', $categoria->id)
                      ->where('disponible', true)
                      ->paginate(12);
        
        
        return view('menu-categoria', compact('categoria', 'productos'));
    }

    public function show($id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);
        
        // Productos relacionados (misma categoría)
        $relacionados = Producto::where('categoria_id', $producto->categoria_id)
                          ->where('id', '!=', $producto->id)
                          ->where('disponible', true)
                          ->limit(4)
                          ->get();
        
        return view('producto-detalle', compact('producto', 'relacionados'));
    }
}