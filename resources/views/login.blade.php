<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cocinita Tany - Iniciar Sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .bg-pattern {
            background-image: radial-gradient(rgba(255,140,0,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        @media (max-width: 640px) {
            .login-card {
                margin: 1rem;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body class="h-screen bg-cover bg-center flex items-center justify-center relative overflow-hidden" 
      style="background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=2070');">

    <!-- Elementos decorativos flotantes -->
    <div class="absolute top-20 left-20 text-8xl opacity-10 float-animation">🌮</div>
    <div class="absolute bottom-20 right-20 text-8xl opacity-10 float-animation" style="animation-delay: 2s;">🍳</div>
    <div class="absolute inset-0 bg-pattern opacity-20"></div>

    <!-- Botón volver -->
    <div class="absolute top-8 left-8 z-20">
        <a href="{{ route('home') }}" class="group flex items-center gap-3 text-orange-500 hover:text-orange-400 transition-all duration-300 bg-black/30 backdrop-blur-sm px-6 py-3 rounded-full border border-orange-500/30">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            <span>Volver al inicio</span>
        </a>
    </div>

    <!-- Logo flotante -->
    <div class="absolute top-8 right-8 text-4xl opacity-20 md:opacity-100 md:opacity-10">
        🍳
    </div>

    <!-- Formulario de login -->
    <div class="relative z-10 bg-gradient-to-br from-[#1a1a1a] to-[#2a1a14] p-8 md:p-10 rounded-3xl border border-orange-500/30 w-full max-w-md shadow-2xl backdrop-blur-xl login-card">
        
        <div class="text-center mb-8">
            <div class="text-7xl mb-4 inline-block p-4 bg-gradient-to-br from-orange-500/20 to-pink-500/20 rounded-3xl float-animation">
                🍳
            </div>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-orange-500 to-pink-500 bg-clip-text text-transparent">
                Cocinita Tany
            </h2>
            <p class="text-gray-400 mt-2">¡Bienvenido de nuevo!</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                <div class="flex items-center gap-3 text-red-500">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="text-sm">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        @if(session('status'))
            <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-xl">
                <div class="flex items-center gap-3 text-green-500">
                    <i class="fas fa-check-circle"></i>
                    <span class="text-sm">{{ session('status') }}</span>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Correo electrónico</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           placeholder="admin@cocinitatany.com" 
                           class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-4 pl-12 pr-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500 focus:bg-white/10 transition @error('email') border-red-500 @enderror"
                           required>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Contraseña</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    <input type="password" 
                           name="password"
                           placeholder="••••••••" 
                           class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-4 pl-12 pr-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500 focus:bg-white/10 transition @error('password') border-red-500 @enderror"
                           required>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0">
                    <span class="text-sm text-gray-400 group-hover:text-gray-300 transition">Recordarme</span>
                </label>
                
                <a href="#" class="text-sm text-orange-500/70 hover:text-orange-500 transition italic">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>
            
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-bold py-4 rounded-xl transition-all transform hover:scale-[1.02] shadow-lg shadow-orange-500/30">
                Iniciar sesión
            </button>
        </form>

        <div class="text-center mt-8 space-y-3">
            <p class="text-gray-400">
                ¿No tienes cuenta? 
                <a href="{{ route('register') }}" class="text-orange-500 font-bold hover:text-orange-400 transition">
                    Regístrate
                </a>
            </p>
            
            <!-- Separador -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-white/5"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="px-4 bg-[#1a1a1a] text-gray-600">o continúa con</span>
                </div>
            </div>

            <!-- Botones sociales con enlaces funcionales -->
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('auth.google') }}" 
                   class="flex items-center justify-center gap-2 p-3 bg-white/5 rounded-xl hover:bg-white/10 transition border border-white/5 group">
                    <i class="fab fa-google text-red-500 text-xl group-hover:scale-110 transition"></i>
                    <span class="text-gray-300 text-sm">Google</span>
                </a>
                <a href="{{ route('auth.facebook') }}" 
                   class="flex items-center justify-center gap-2 p-3 bg-white/5 rounded-xl hover:bg-white/10 transition border border-white/5 group">
                    <i class="fab fa-facebook-f text-blue-500 text-xl group-hover:scale-110 transition"></i>
                    <span class="text-gray-300 text-sm">Facebook</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Prevenir que el formulario se envíe múltiples veces
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Iniciando sesión...';
            }
        });
    </script>
</body>
</html>