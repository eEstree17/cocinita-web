<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Cocinita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#120a07] text-gray-200 font-sans">
    <div class="flex h-screen">
        <aside class="w-64 bg-[#1a0f0a] border-r border-orange-900/30 flex flex-col">
            <div class="p-6 border-b border-orange-900/20">
                <h1 class="text-orange-500 font-bold text-2xl flex items-center gap-2">
                    <i class="fas fa-utensils"></i> Cocinita Tany
                </h1>
                <p class="text-xs text-orange-300/50 uppercase tracking-widest mt-1">Panel Administrativo</p>
            </div>
            
            <nav class="flex-1 p-4 space-y-2">
                <a href="/admin/dashboard" class="flex items-center gap-3 p-3 rounded-xl hover:bg-orange-600/10 hover:text-orange-500 transition {{ request()->is('admin') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/20' : '' }}">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="/admin/productos" class="flex items-center gap-3 p-3 rounded-xl hover:bg-orange-600/10 hover:text-orange-500 transition {{ request()->is('admin/productos') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/20' : '' }}">
                    <i class="fas fa-box"></i> Inventario
                </a>
                <a href="/admin/usuarios" class="flex items-center gap-3 p-3 rounded-xl hover:bg-orange-600/10 hover:text-orange-500 transition">
                    <i class="fas fa-users"></i> Clientes
                </a>
                <a href="/admin/pedidos" class="flex items-center gap-3 p-3 rounded-xl hover:bg-orange-600/10 hover:text-orange-500 transition">
                    <i class="fas fa-shopping-basket"></i> Pedidos
                </a>
            </nav>

            <div class="p-4 border-t border-orange-900/20">
                <a href="/" class="flex items-center gap-3 p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>