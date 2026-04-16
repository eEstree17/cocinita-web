<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cocinita Tany - Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="h-screen bg-cover bg-center flex items-center justify-center" 
      style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591');">

    <div class="absolute top-10 left-10">
        <a href="/" class="text-orange-500 font-bold flex items-center gap-2">
            ← Volver al inicio
        </a>
    </div>

    <div class="bg-[#2a1a14]/90 p-10 rounded-3xl border border-orange-500/30 w-full max-w-md shadow-2xl backdrop-blur-sm">
        <div class="text-center mb-8">
            <div class="text-7xl mb-4">🍳</div>
            <h2 class="text-3xl font-bold text-orange-500">Crear Cuenta</h2>
            <p class="text-gray-300">Únete a la familia Cocinita Tany</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                <ul class="list-disc list-inside text-red-400 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            
            <div>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nombre completo" required
                       class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white">
            </div>

            <div>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo electrónico" required
                       class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white">
            </div>

            <div>
                <input type="password" name="password" placeholder="Contraseña" required
                       class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white">
            </div>

            <div>
                <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required
                       class="w-full bg-white/10 border border-orange-500/20 rounded-xl p-4 text-white">
            </div>
            
            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-xl transition">
                Registrarse
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-gray-400">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-orange-500 font-bold">Inicia sesión</a></p>
        </div>
    </div>
</body>
</html>