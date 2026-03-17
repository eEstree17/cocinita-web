<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::paginate(10);
        return view('admin.proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('admin.proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'contacto' => 'nullable|max:100',
            'telefono' => 'nullable|max:20',
            'email' => 'nullable|email',
            'direccion' => 'nullable',
            'rfc' => 'nullable|max:20',
        ]);

        Proveedor::create($request->all());

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor creado exitosamente');
    }

    public function edit($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:150',
            'contacto' => 'nullable|max:100',
            'telefono' => 'nullable|max:20',
            'email' => 'nullable|email',
            'direccion' => 'nullable',
            'rfc' => 'nullable|max:20',
        ]);

        $proveedor->update($request->all());

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor actualizado exitosamente');
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        
        if ($proveedor->productos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar porque tiene productos asociados');
        }

        $proveedor->delete();

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor eliminado exitosamente');
    }
}