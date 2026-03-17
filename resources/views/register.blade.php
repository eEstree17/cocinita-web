<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cocinita Tany - Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen bg-cover bg-center flex items-center justify-center" 
      style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=2070&auto=format&fit=crop');">

    <div class="absolute top-10 left-10">
        <a href="/" class="text-orange-500 font-bold flex items-center gap-2">
            ← Volver al inicio
        </a>
    </div>

    <div class="bg-[#2a1a14]/90 p-10 rounded-3xl border border-orange-500/30 w-full max-w-md shadow-2xl backdrop-blur-sm">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-orange-500">Crear cuenta</h2>
            <p class="text-gray-300">Únete a Cocinita Tany</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <input type="text" name="nombre" placeholder="Nombre completo" 
                           class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <input type="email" name="email" placeholder="Correo electrónico" 
                           class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <input type="password" name="password" placeholder="Contraseña" 
                           class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" 
                           class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white focus:outline-none focus:border-orange-500">
                </div>
                
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-orange-900/40">
                    Registrarse
                </button>
            </div>
        </form>

        <div class="text-center mt-6">
            <p class="text-sm text-gray-400">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-orange-500 font-bold">Inicia sesión</a></p>
        </div>
    </div>
</body>
</html>