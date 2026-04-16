<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            
            $user = Auth::user();
            $rolId = $user->rol_id ?? $user->role ?? 3;
            
            // 👈 Para ADMIN: sesión larga (120 minutos)
            if ($rolId == 1) {
                // Configurar sesión larga para admin
                config(['session.lifetime' => 120]);
                config(['session.expire_on_close' => false]);
                
                // Aplicar configuración manualmente
                session()->put('_laravel_session', session()->getId());
            }
            
            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flush();
        
        return redirect('/login')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate, private, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => 'Mon, 26 Jul 1997 05:00:00 GMT'
            ]);
    }
    
    private function redirectBasedOnRole($user)
    {
        $rolId = $user->rol_id ?? $user->role ?? 3;
        
        switch ($rolId) {
            case 1:
                return redirect()->route('admin.dashboard');
            case 2:
                return redirect()->route('empleado.dashboard');
            default:
                return redirect()->route('cliente.dashboard');
        }
    }
}