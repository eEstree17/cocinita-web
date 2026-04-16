<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Muestra el listado de productos (para admin)
     */
    public function index()
    {
        $productos = Producto::all();
        return view('admin.productos', compact('productos'));
    }

    /**
     * Muestra los detalles de un producto específico (público)
     */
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

    /**
     * Almacena un nuevo producto
     */
    public function store(Request $request)
    {
        // Validación completa con nombre único y código único
        $validated = $request->validate([
            'nombre' => 'required|max:255|unique:productos,nombre',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria' => 'required',
            'codigo' => 'nullable|unique:productos,codigo',
            'descripcion' => 'nullable|string'
        ]);

        // Generar código único automáticamente si no se proporcionó
        if (empty($request->codigo)) {
            do {
                $codigo = 'PROD-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (Producto::where('codigo', $codigo)->exists());
            $validated['codigo'] = $codigo;
        }

        // Crear el producto
        $producto = new Producto($validated);
        $producto->descripcion = $request->descripcion ?? 'Sin descripción';
        $producto->imagen = $this->getEmojiByCategory($request->categoria);
        $producto->save();

        return redirect()->back()->with('success', 'Producto agregado con éxito');
    }

    /**
     * Elimina un producto
     */
    public function destroy($id)
    {
        Producto::destroy($id);
        return redirect()->back()->with('success', 'Producto eliminado');
    }

    /**
     * Obtiene un emoji según la categoría
     */
    private function getEmojiByCategory($categoria)
    {
        $emojis = [
            'comida' => '🍕',
            'bebida' => '🥤',
            'postre' => '🍰',
            'entrada' => '🥗'
        ];
        return $emojis[$categoria] ?? '🍽️';
    }
}