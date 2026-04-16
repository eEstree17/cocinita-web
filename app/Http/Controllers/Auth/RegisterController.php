<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache; // 👈 AGREGAR ESTA LÍNEA

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('cliente.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 👈 AGREGAR: Protección contra clicks múltiples (inicio)
        $cacheKey = 'registration_attempt_' . md5($request->ip() . $request->email);
        
        // Si intentó registrarse en los últimos 5 segundos
        if (Cache::has($cacheKey)) {
            return back()->withInput()->withErrors([
                'error' => 'Por favor espera unos segundos antes de intentar nuevamente'
            ]);
        }
        
        Cache::put($cacheKey, true, 5);
        // 👈 AGREGAR: Protección contra clicks múltiples (fin)

        $request->validate([
            'name' => [
                'required', 'string', 'min:3', 'max:100',
                'regex:/^[a-zA-ZáéíóúñÁÉÍÓÚÑ\s]+$/'
            ],
            'email' => [
                'required', 'string', 'email', 'max:100', 'unique:users',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/'
            ],
            'password' => [
                'required', 'string', 'min:8', 'confirmed',
                'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[@$!%*#?&]/'
            ],
        ]);

        try {
            $clienteRol = Rol::where('nombre', 'Cliente')->first();
            
            if (!$clienteRol) {
                $clienteRol = Rol::create([
                    'nombre' => 'Cliente',
                    'descripcion' => 'Rol de cliente estándar'
                ]);
            }

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ];
            
            $columns = Schema::getColumnListing('users');
            
            if (in_array('rol_id', $columns)) {
                $userData['rol_id'] = $clienteRol->id;
            } elseif (in_array('role', $columns)) {
                $userData['role'] = $clienteRol->id;
            }

            $user = User::create($userData);
            Auth::login($user);
            
            $request->session()->regenerate();
            $request->session()->regenerateToken();

            // 👈 AGREGAR: Eliminar el cache después de registro exitoso
            Cache::forget($cacheKey);

            return redirect()->route('cliente.dashboard')
                ->with('success', '¡Registro exitoso! Bienvenido a Cocinita Tany 🍳');

        } catch (\Exception $e) {
            // 👈 AGREGAR: Eliminar el cache si hay error también
            Cache::forget($cacheKey);
            
            return back()->withInput()->withErrors([
                'error' => 'Ocurrió un error al registrar el usuario. Por favor, intenta de nuevo.'
            ]);
        }
    }
}