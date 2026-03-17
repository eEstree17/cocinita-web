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
        // Usar withCount para contar detalles sin cargarlos
        $pedidos = $user->pedidos()->withCount('detalles')->orderBy('created_at', 'desc')->limit(5)->get();
        
        return view('cliente.perfil', compact('user', 'pedidos'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telefono' => 'nullable|max:20',
            'direccion' => 'nullable|max:255',
        ]);

        $user->update($request->only(['name', 'email', 'telefono', 'direccion']));

        return back()->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Contraseña actualizada correctamente');
    }
}