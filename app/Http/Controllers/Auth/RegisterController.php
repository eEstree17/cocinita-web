<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validar con los nombres correctos de los campos del formulario
        $request->validate([
            'name' => ['required', 'string', 'max:100'], // Cambiado de 'nombre' a 'name'
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Crear usuario con los campos correctos
        $user = User::create([
            'name' => $request->name, // Cambiado de 'nombre' a 'name'
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => Rol::CLIENTE, // Por defecto, clientes
        ]);

        Auth::login($user);

        return redirect('/cliente/dashboard')->with('success', 'Registro exitoso');
    }
}