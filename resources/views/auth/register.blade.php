<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cocinita Tany - Registro</title>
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
        .error-feedback {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            margin-left: 0.5rem;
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

    <!-- Formulario de registro -->
    <div class="relative z-10 bg-gradient-to-br from-[#1a1a1a] to-[#2a1a14] p-10 rounded-3xl border border-orange-500/30 w-full max-w-md shadow-2xl backdrop-blur-sm">
        
        <div class="text-center mb-8">
            <div class="text-7xl mb-4 inline-block p-4 bg-gradient-to-br from-orange-500/20 to-pink-500/20 rounded-3xl float-animation">
                🍳
            </div>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-orange-500 to-pink-500 bg-clip-text text-transparent">
                Crear Cuenta
            </h2>
            <p class="text-gray-400 mt-2">Únete a la familia Cocinita Tany</p>
        </div>

        <!-- Mostrar errores de validación -->
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                <div class="flex items-center gap-3 text-red-500 mb-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="text-sm font-bold">Por favor corrige los siguientes errores:</span>
                </div>
                <ul class="list-disc list-inside text-red-400 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulario -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            
            <!-- Nombre completo -->
            <div>
                <label class="block text-gray-300 text-sm mb-2 font-medium">
                    <i class="fas fa-user mr-2 text-orange-500"></i>
                    Nombre completo
                </label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required
                       class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-orange-500 focus:bg-white/10 transition @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="error-feedback"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-300 text-sm mb-2 font-medium">
                    <i class="fas fa-envelope mr-2 text-orange-500"></i>
                    Correo electrónico
                </label>
                <input type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required
                       class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-orange-500 focus:bg-white/10 transition @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="error-feedback"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Contraseña -->
            <div>
                <label class="block text-gray-300 text-sm mb-2 font-medium">
                    <i class="fas fa-lock mr-2 text-orange-500"></i>
                    Contraseña
                </label>
                <input type="password" 
                       name="password" 
                       required
                       class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-orange-500 focus:bg-white/10 transition @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="error-feedback"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar contraseña -->
            <div>
                <label class="block text-gray-300 text-sm mb-2 font-medium">
                    <i class="fas fa-lock mr-2 text-orange-500"></i>
                    Confirmar contraseña
                </label>
                <input type="password" 
                       name="password_confirmation" 
                       required
                       class="w-full bg-white/5 border border-orange-500/20 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-orange-500 focus:bg-white/10 transition">
            </div>
            
            <!-- Botón de registro -->
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-bold py-4 rounded-xl transition-all transform hover:scale-[1.02] hover:shadow-lg hover:shadow-orange-500/30 mt-6">
                Registrarse
            </button>
        </form>

        <!-- Enlace a login -->
        <div class="text-center mt-8 pt-6 border-t border-white/5">
            <p class="text-gray-400">
                ¿Ya tienes cuenta? 
                <a href="{{ route('login') }}" class="text-orange-500 font-bold hover:text-orange-400 transition hover:underline">
                    Inicia sesión
                </a>
            </p>
        </div>
    </div>
</body>
</html>