<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    /**
     * Muestra el listado de productos
     */
    public function index()
    {
        $productos = Producto::with(['categoria', 'proveedor'])->paginate(10);
        return view('admin.productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto
     */
    public function create()
    {
        $categorias = Categoria::where('activo', true)->get();
        $proveedores = Proveedor::where('activo', true)->get();
        return view('admin.productos.create', compact('categorias', 'proveedores'));
    }

    /**
     * Guarda un nuevo producto en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'descripcion' => 'required',
            'precio' => 'required|numeric|min:0',
            'costo' => 'nullable|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'imagen_principal' => 'nullable|url',
            'tiempo_preparacion' => 'nullable|integer|min:1',
            'disponible' => 'boolean',
            'destacado' => 'boolean',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nombre);
        $data['codigo'] = 'PROD-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        Producto::create($data);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado exitosamente');
    }

    /**
     * Muestra los detalles de un producto específico (¡ESTE ES EL QUE FALTA!)
     */
    public function show($id)
    {
        $producto = Producto::with(['categoria', 'proveedor'])->findOrFail($id);
        return view('admin.productos.show', compact('producto'));
    }

    /**
     * Muestra el formulario para editar un producto
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::where('activo', true)->get();
        $proveedores = Proveedor::where('activo', true)->get();
        return view('admin.productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    /**
     * Actualiza un producto en la base de datos
     */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:150',
            'descripcion' => 'required',
            'precio' => 'required|numeric|min:0',
            'costo' => 'nullable|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'imagen_principal' => 'nullable|url',
            'tiempo_preparacion' => 'nullable|integer|min:1',
            'disponible' => 'boolean',
            'destacado' => 'boolean',
        ]);

        $data = $request->all();
        if ($producto->nombre != $request->nombre) {
            $data['slug'] = Str::slug($request->nombre);
        }

        $producto->update($data);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado exitosamente');
    }

    /**
     * Elimina un producto de la base de datos
     */
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado exitosamente');
    }

    /**
     * Actualiza el stock de un producto (para AJAX)
     */
    public function actualizarStock(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $producto->update(['stock' => $request->stock]);

        return response()->json(['success' => true, 'nuevo_stock' => $producto->stock]);
    }
}