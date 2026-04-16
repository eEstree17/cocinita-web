<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pedidos = $user->pedidos()->withCount('detalles')->orderBy('created_at', 'desc')->limit(5)->get();
        
        return view('cliente.perfil', compact('user', 'pedidos'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validación permitiendo cambiar email pero con requisitos adicionales
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telefono' => 'nullable|max:20|regex:/^[0-9+\-\s]+$/',
            'direccion' => 'nullable|string|max:500',
            'current_email_password' => 'required_with:email|string', // Requerido SOLO si cambia email
        ]);

        // Si está intentando cambiar el email
        if ($request->email !== $user->email) {
            // Verificar contraseña actual
            if (!Hash::check($request->current_email_password, $user->password)) {
                return back()->withErrors(['current_email_password' => 'Contraseña incorrecta para cambiar el correo']);
            }
            
            // Opcional: Marcar email como no verificado
            $user->email_verified_at = null;
        }

        $user->update($request->only(['name', 'email', 'telefono', 'direccion']));

        return back()->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|min:8|confirmed|different:current_password',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Contraseña actualizada correctamente');
    }
}