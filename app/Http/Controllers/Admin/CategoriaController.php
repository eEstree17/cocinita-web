<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriaController extends Controller
{
    /**
     * Muestra el listado de categorías
     */
    public function index()
    {
        $categorias = Categoria::orderBy('orden')->paginate(10);
        return view('admin.categorias.index', compact('categorias'));
    }

    /**
     * Muestra el formulario para crear una nueva categoría
     */
    public function create()
    {
        return view('admin.categorias.create');
    }

    /**
     * Guarda una nueva categoría en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:categorias|max:100',
            'descripcion' => 'nullable',
            'imagen' => 'nullable|url',
            'icono' => 'nullable|max:10',
            'orden' => 'integer',
        ]);

        Categoria::create([
            'nombre' => $request->nombre,
            'slug' => Str::slug($request->nombre),
            'descripcion' => $request->descripcion,
            'imagen' => $request->imagen,
            'icono' => $request->icono,
            'orden' => $request->orden ?? 0,
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Muestra los detalles de una categoría específica
     * ¡ESTE MÉTODO ES EL QUE FALTABA!
     */
    public function show($id)
    {
        $categoria = Categoria::with('productos')->findOrFail($id);
        return view('admin.categorias.show', compact('categoria'));
    }

    /**
     * Muestra el formulario para editar una categoría
     */
    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categorias.edit', compact('categoria'));
    }

    /**
     * Actualiza una categoría en la base de datos
     */
    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:100|unique:categorias,nombre,' . $id,
            'descripcion' => 'nullable',
            'imagen' => 'nullable|url',
            'icono' => 'nullable|max:10',
            'orden' => 'integer',
        ]);

        $data = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'imagen' => $request->imagen,
            'icono' => $request->icono,
            'orden' => $request->orden ?? 0,
            'activo' => $request->has('activo'),
        ];

        if ($categoria->nombre != $request->nombre) {
            $data['slug'] = Str::slug($request->nombre);
        }

        $categoria->update($data);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    /**
     * Elimina una categoría de la base de datos
     */
    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        
        if ($categoria->productos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar porque tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }
}