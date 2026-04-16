<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Empleado | Cocinita Tany')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* ========== ESTILOS GLOBALES ========== */
        :root {
            --primary: #ff8c00;
            --primary-dark: #e07a00;
            --secondary: #ff0080;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1a1a2e;
            --darker: #0f0f1a;
            --gray: #2d2d3d;
            --light-gray: #4a4a5a;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            color: #fff;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, rgba(26,26,46,0.98) 0%, rgba(15,15,26,0.98) 100%);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255,140,0,0.2);
            transition: all 0.3s ease;
            z-index: 50;
            overflow-y: auto;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: var(--gray);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
        .sidebar.collapsed {
            width: 80px;
        }
        
        .sidebar.collapsed .sidebar-link span,
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .user-name {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 12px;
        }
        
        .sidebar.collapsed .logo-icon {
            margin-right: 0;
        }
        
        /* Contenido principal */
        .main-content {
            margin-left: 280px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        .main-content.expanded {
            margin-left: 80px;
        }
        
        /* Tarjetas */
        .stat-card {
            background: rgba(26, 26, 46, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,140,0,0.2);
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 30px -10px rgba(255,140,0,0.3);
        }
        
        /* Botones */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(255,140,0,0.4);
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Notificaciones */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            font-size: 10px;
            font-weight: bold;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Scrollbar personalizado */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--gray);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body x-data="{ sidebarCollapsed: false, mobileOpen: false }" :class="{'sidebar-collapsed': sidebarCollapsed}">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" :class="{'collapsed': sidebarCollapsed, 'mobile-open': mobileOpen}">
        <!-- Logo -->
        <div class="flex items-center justify-between p-5 border-b border-gray-700">
            <a href="{{ route('empleado.dashboard') }}" class="flex items-center gap-3">
                <div class="logo-icon w-10 h-10 bg-gradient-to-r from-orange-500 to-pink-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-utensils text-white text-xl"></i>
                </div>
                <span class="logo-text font-bold text-xl text-white">
                    Cocinita <span class="text-orange-500">Tany</span>
                </span>
            </a>
            <button @click="sidebarCollapsed = !sidebarCollapsed" class="hidden md:block text-gray-400 hover:text-white transition">
                <i class="fas fa-chevron-left" :class="{'rotate-180': sidebarCollapsed}"></i>
            </button>
            <button @click="mobileOpen = false" class="md:hidden text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Perfil del usuario -->
        <div class="p-4 border-b border-gray-700" :class="{'text-center': sidebarCollapsed}">
            <div class="flex items-center gap-3" :class="{'justify-center': sidebarCollapsed}">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 flex items-center justify-center text-xl font-bold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div x-show="!sidebarCollapsed" class="user-info">
                    <p class="font-bold text-white">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400">Empleado</p>
                </div>
            </div>
        </div>
        
        <!-- Menú de navegación -->
        <nav class="p-4 space-y-2">
            <p class="text-gray-500 text-xs uppercase tracking-wider px-3 mb-2" x-show="!sidebarCollapsed">Principal</p>
            
            <a href="{{ route('empleado.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-gray-300 hover:bg-orange-500/10 hover:text-orange-500 transition group {{ request()->routeIs('empleado.dashboard') ? 'bg-orange-500/20 text-orange-500' : '' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('empleado.mesas') }}" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-gray-300 hover:bg-orange-500/10 hover:text-orange-500 transition group {{ request()->routeIs('empleado.mesas*') ? 'bg-orange-500/20 text-orange-500' : '' }}">
                <i class="fas fa-chair w-5"></i>
                <span>Mesas</span>
            </a>
            
            <a href="{{ route('empleado.comandas.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-gray-300 hover:bg-orange-500/10 hover:text-orange-500 transition group {{ request()->routeIs('empleado.comandas*') ? 'bg-orange-500/20 text-orange-500' : '' }}">
                <i class="fas fa-receipt w-5"></i>
                <span>Comandas</span>
                <span class="ml-auto bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full" x-show="!sidebarCollapsed">Nuevo</span>
            </a>
            
            <a href="{{ route('empleado.preparacion') }}" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-gray-300 hover:bg-orange-500/10 hover:text-orange-500 transition group {{ request()->routeIs('empleado.preparacion') ? 'bg-orange-500/20 text-orange-500' : '' }}">
                <i class="fas fa-fire w-5"></i>
                <span>Cocina</span>
            </a>

            
            <p class="text-gray-500 text-xs uppercase tracking-wider px-3 mb-2" x-show="!sidebarCollapsed">Cuenta</p>
            
            <a href="{{ route('cliente.perfil') }}" class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-gray-300 hover:bg-orange-500/10 hover:text-orange-500 transition group {{ request()->routeIs('empleado.perfil*') ? 'bg-orange-500/20 text-orange-500' : '' }}">
                <i class="fas fa-user w-5"></i>
                <span>Mi perfil</span>
            </a>
            
            <form method="POST" action="{{ route('logout') }}" class="sidebar-link w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-3 py-3 rounded-xl text-gray-300 hover:bg-red-500/10 hover:text-red-500 transition w-full">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Cerrar sesión</span>
                </button>
            </form>
        </nav>
    </aside>
    
    <!-- ========== MAIN CONTENT ========== -->
    <main class="main-content" :class="{'expanded': sidebarCollapsed}">
        
        <!-- Header superior -->
        <header class="bg-dark/50 backdrop-blur-md border-b border-gray-700 sticky top-0 z-40">
            <div class="px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button @click="mobileOpen = true" class="md:hidden text-white text-2xl">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="text-xl font-bold text-white">
                        @yield('header_title', 'Panel de Empleado')
                    </h1>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Notificaciones -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-gray-300 hover:text-white transition relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-badge" x-show="false">3</span>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-80 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 z-50"
                             x-transition>
                            <div class="p-3 border-b border-gray-700">
                                <p class="font-bold text-white">Notificaciones</p>
                            </div>
                            <div class="p-3 text-center text-gray-500">
                                No hay notificaciones nuevas
                            </div>
                        </div>
                    </div>
                    
                    <!-- Fecha y hora -->
                    <div class="hidden md:block text-right">
                        <p class="text-sm text-gray-400" id="fechaActual"></p>
                        <p class="text-xs text-gray-500" id="horaActual"></p>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Contenido dinámico -->
        <div class="p-6">
            @yield('content')
        </div>
        
    </main>
    
    <!-- Toast de notificación -->
    <div id="globalToast" class="fixed bottom-4 right-4 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform translate-x-full transition-all duration-500">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="toastMessage">Operación exitosa</span>
    </div>
    
    <script>
        // Mostrar fecha y hora actual
        function actualizarFechaHora() {
            const ahora = new Date();
            const opcionesFecha = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const fechaElement = document.getElementById('fechaActual');
            const horaElement = document.getElementById('horaActual');
            
            if (fechaElement) {
                fechaElement.textContent = ahora.toLocaleDateString('es-MX', opcionesFecha);
            }
            if (horaElement) {
                horaElement.textContent = ahora.toLocaleTimeString('es-MX');
            }
        }
        
        actualizarFechaHora();
        setInterval(actualizarFechaHora, 1000);
        
        // Toast global
        window.mostrarToast = function(mensaje, esError = false) {
            const toast = document.getElementById('globalToast');
            const toastMsg = document.getElementById('toastMessage');
            
            toastMsg.textContent = mensaje;
            
            if (esError) {
                toast.classList.remove('bg-gradient-to-r', 'from-green-500', 'to-green-600');
                toast.classList.add('bg-red-500');
            } else {
                toast.classList.remove('bg-red-500');
                toast.classList.add('bg-gradient-to-r', 'from-green-500', 'to-green-600');
            }
            
            toast.classList.remove('translate-x-full');
            toast.classList.add('translate-x-0');
            
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
            }, 3000);
        };
        
        // Prevenir regreso al login
        (function() {
            const isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
            const rutasProhibidas = ['/login', '/register'];
            const urlActual = window.location.pathname;
            
            if (isAuthenticated && rutasProhibidas.includes(urlActual)) {
                window.location.replace('/');
            }
            
            if (isAuthenticated) {
                history.replaceState(null, '', window.location.href);
                history.pushState(null, '', window.location.href);
                
                window.addEventListener('popstate', function() {
                    const currentPath = window.location.pathname;
                    if (rutasProhibidas.includes(currentPath)) {
                        window.location.replace('/');
                    } else {
                        history.pushState(null, '', window.location.href);
                    }
                });
            }
        })();
    </script>
    
    @stack('scripts')
</body>
</html>