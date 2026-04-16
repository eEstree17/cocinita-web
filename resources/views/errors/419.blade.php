<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión expirada - Cocinita Tany</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        // Recargar automáticamente después de 3 segundos
        setTimeout(function() {
            window.location.href = '/login';
        }, 3000);
    </script>
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen">
    <div class="text-center p-8 bg-gray-800 rounded-xl max-w-md mx-4">
        <div class="text-6xl mb-4">🍳</div>
        <div class="text-6xl mb-4">⏰</div>
        <h1 class="text-2xl font-bold text-orange-500 mb-4">Sesión Expirada</h1>
        <p class="text-gray-300 mb-4">Tu sesión expiró por inactividad.</p>
        <p class="text-gray-400 mb-6 text-sm">Serás redirigido al inicio de sesión...</p>
        
        <div class="space-y-3">
            <a href="{{ url('/login') }}" class="block w-full bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg transition">
                <i class="fas fa-sign-in-alt mr-2"></i> Ir a iniciar sesión
            </a>
        </div>
    </div>
</body>
</html>