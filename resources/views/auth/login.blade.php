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
    </style>
</head>
<body class="h-screen bg-cover bg-center flex items-center justify-center relative overflow-hidden" 
      style="background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=2070');">

    <!-- Elementos decorativos flotantes -->
    <div class="absolute top-20 left-20 text-8xl opacity-10 float-animation">🌮</div>
    <div class="absolute bottom-20 right-20 text-8xl opacity-10 float-animation" style="animation-delay: 2s;">🍳</div>
    <div class="absolute top-40 right-40 text-6xl opacity-10 float-animation" style="animation-delay: 4s;">🌶️</div>
    
    <!-- Patrón de fondo -->
    <div class="absolute inset-0 bg-pattern opacity-20"></div>

    <!-- Botón volver mejorado -->
    <div class="absolute top-8 left-8 z-20">
        <a href="{{ route('home') }}" class="group flex items-center gap-3 text-orange-500 hover:text-orange-400 transition-all duration-300 bg-black/30 backdrop-blur-sm px-6 py-3 rounded-full border border-orange-500/30">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            <span>Volver al inicio</span>
        </a>
    </div>

    <!-- Logo flotante -->
    <div class="absolute top-8 right-8 text-4xl bg-orange-500/10 p-4 rounded-2xl backdrop-blur-sm border border-orange-500/30">
        🍳
    </div>

    <div class="relative z-10 bg-gradient-to-br from-[#1a1a1a] to-[#2a1a14] p-10 rounded-3xl border border-orange-500/30 w-full max-w-md shadow-2xl backdrop-blur-sm transform hover:scale-[1.02] transition-all duration-500">
        
        <!-- Header con ícono animado -->
        <div class="text-center mb-8">
            <div class="text-7xl mb-4 inline-block p-4 bg-gradient-to-br from-orange-500/20 to-pink-500/20 rounded-3xl float-animation">
                🍳
            </div>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-orange-500 to-pink-500 bg-clip-text text-transparent">
                Cocinita Tany
            </h2>
            <p class="text-gray-400 mt-2">¡Bienvenido de nuevo!</p>
        </div>

        <!-- Mensajes de error -->
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                <div class="flex items-center gap-3 text-red-500">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="text-sm">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <!-- Mensaje de éxito (ej: registro exitoso) -->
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
            
            <!-- Campo Email -->
            <div>
                <label class="block text-gray-300 text-sm mb-2 font-medium">
                    <i class="fas fa-envelope mr-2 text-orange-500"></i>
                    Correo electrónico
                </label>
                <div class="relative group">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-orange-500 transition-colors"></i>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           placeholder="admin@cocinitatany.com" 
                           class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-4 pl-12 pr-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500 focus:bg-white/10 transition-all @error('email') border-red-500 @enderror"
                           required
                           autofocus>
                </div>
            </div>
            
            <!-- Campo Contraseña -->
            <div>
                <label class="block text-gray-300 text-sm mb-2 font-medium">
                    <i class="fas fa-lock mr-2 text-orange-500"></i>
                    Contraseña
                </label>
                <div class="relative group">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-orange-500 transition-colors"></i>
                    <input type="password" 
                           name="password"
                           placeholder="••••••••" 
                           class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-4 pl-12 pr-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500 focus:bg-white/10 transition-all @error('password') border-red-500 @enderror"
                           required>
                </div>
            </div>

            <!-- Recordarme y Olvidé contraseña -->
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0">
                    <span class="text-sm text-gray-400 group-hover:text-gray-300 transition">Recordarme</span>
                </label>
                
                <a href="#" class="text-sm text-orange-500/70 hover:text-orange-500 transition italic">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>
            
            <!-- Botón de login -->
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-bold py-4 rounded-xl transition-all transform hover:scale-[1.02] hover:shadow-lg hover:shadow-orange-500/30 relative overflow-hidden group">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    Iniciar sesión
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-orange-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </button>

            <!-- Credenciales de prueba (solo desarrollo) -->
            @if(app()->environment('local'))
                <div class="mt-6 p-4 bg-white/5 rounded-xl border border-white/10">
                    <p class="text-xs text-gray-500 mb-3 flex items-center gap-2">
                        <i class="fas fa-flask text-orange-500"></i>
                        Credenciales de prueba:
                    </p>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-2 bg-black/30 rounded-lg">
                            <p class="text-orange-500 font-bold mb-1">Administrador</p>
                            <p class="text-gray-400">admin@cocinitatany.com</p>
                            <p class="text-gray-600">••••••••</p>
                        </div>
                        <div class="p-2 bg-black/30 rounded-lg">
                            <p class="text-orange-500 font-bold mb-1">Cliente</p>
                            <p class="text-gray-400">cliente@test.com</p>
                            <p class="text-gray-600">••••••••</p>
                        </div>
                    </div>
                </div>
            @endif
        </form>

        <!-- Enlace a registro -->
        <div class="text-center mt-8 pt-6 border-t border-white/5">
            <p class="text-gray-400">
                ¿No tienes cuenta? 
                <a href="{{ route('register') }}" class="text-orange-500 font-bold hover:text-orange-400 transition hover:underline">
                    Regístrate aquí
                </a>
            </p>
            
            <!-- Separador con íconos -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-white/5"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-4 bg-[#1a1a1a] text-gray-600 text-sm">o continúa con</span>
                </div>
            </div>

            <!-- Botones sociales -->
            <div class="grid grid-cols-2 gap-3">
                <button class="p-3 bg-white/5 rounded-xl hover:bg-white/10 transition-all border border-white/5 hover:border-orange-500/30 group">
                    <i class="fab fa-google text-gray-400 group-hover:text-orange-500 transition-colors"></i>
                </button>
                <button class="p-3 bg-white/5 rounded-xl hover:bg-white/10 transition-all border border-white/5 hover:border-orange-500/30 group">
                    <i class="fab fa-facebook-f text-gray-400 group-hover:text-orange-500 transition-colors"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        // Animación para el input focus
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-orange-500/50', 'rounded-xl');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-orange-500/50', 'rounded-xl');
            });
        });
    </script>
</body>
</html>