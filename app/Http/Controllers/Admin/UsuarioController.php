<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Muestra el listado de usuarios
     */
    public function index()
    {
        $usuarios = User::with('rol')->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario
     */
    public function create()
    {
        $roles = Rol::all();
        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * Guarda un nuevo usuario en la base de datos
     */
    public function store(Request $request)
    {
        // Validación completa
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|exists:roles,id',
            'telefono' => 'nullable|max:20|regex:/^[0-9+\-\s]+$/',
            'direccion' => 'nullable|string|max:500',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Muestra los detalles de un usuario específico
     */
    public function show($id)
    {
        $usuario = User::with('rol')->findOrFail($id);
        return view('admin.usuarios.show', compact('usuario'));
    }

    /**
     * Muestra el formulario para editar un usuario
     */
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        $roles = Rol::all();
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualiza un usuario en la base de datos
     */
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        // Validación con unique que ignora el usuario actual
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $id, // ✅ Validación que pediste
            'role' => 'required|exists:roles,id',
            'telefono' => 'nullable|max:20|regex:/^[0-9+\-\s]+$/',
            'direccion' => 'nullable|string|max:500',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ];

        // Si se proporciona nueva contraseña, la actualiza
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed'
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    /**
     * Elimina un usuario de la base de datos
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        
        // Evitar que se elimine a sí mismo
        if ($usuario->id == auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propio usuario');
        }

        // Verificar si tiene pedidos asociados (relación existe en tu modelo)
        if ($usuario->pedidos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar porque tiene pedidos asociados');
        }

        // Verificar si tiene carrito asociado
        if ($usuario->carrito) {
            $usuario->carrito()->delete();
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado exitosamente');
    }

    /**
     * Cambia el rol de un usuario
     */
    public function cambiarRol(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        
        $request->validate([
            'role' => 'required|exists:roles,id',
        ]);

        // No permitir cambiar el rol del propio usuario a uno inferior (opcional)
        if ($usuario->id == auth()->id()) {
            return response()->json(['error' => 'No puedes cambiar tu propio rol'], 403);
        }

        $usuario->update(['role' => $request->role]);

        return response()->json(['success' => true]);
    }
}