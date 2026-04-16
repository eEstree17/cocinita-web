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
        // Validación mejorada con unique específico y slug
        $request->validate([
            'nombre' => 'required|unique:categorias,nombre|max:100',
            'slug' => 'nullable|unique:categorias,slug', // Validación de slug añadida
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|url',
            'icono' => 'nullable|max:10',
            'orden' => 'nullable|integer|min:0',
            'activo' => 'nullable|boolean'
        ]);

        // Generar slug único si no se proporciona o si ya existe
        $slug = $request->slug ?: Str::slug($request->nombre);
        $originalSlug = $slug;
        $counter = 1;
        
        while (Categoria::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        Categoria::create([
            'nombre' => $request->nombre,
            'slug' => $slug,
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

        // Validación mejorada con ignore para unique en actualización
        $request->validate([
            'nombre' => 'required|max:100|unique:categorias,nombre,' . $id,
            'slug' => 'nullable|unique:categorias,slug,' . $id, // Validación de slug con ignore
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|url',
            'icono' => 'nullable|max:10',
            'orden' => 'nullable|integer|min:0',
            'activo' => 'nullable|boolean'
        ]);

        $data = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'imagen' => $request->imagen,
            'icono' => $request->icono,
            'orden' => $request->orden ?? 0,
            'activo' => $request->has('activo'),
        ];

        // Actualizar slug solo si el nombre cambió o se proporcionó uno manualmente
        if ($categoria->nombre != $request->nombre || $request->slug) {
            $slug = $request->slug ?: Str::slug($request->nombre);
            
            // Verificar si el nuevo slug ya existe (excluyendo la categoría actual)
            if ($slug !== $categoria->slug) {
                $originalSlug = $slug;
                $counter = 1;
                
                while (Categoria::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
                $data['slug'] = $slug;
            }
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
        
        // Verificar si tiene productos asociados antes de eliminar
        if ($categoria->productos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar porque tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }
}