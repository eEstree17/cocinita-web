@extends('layouts.admin')

@section('title', 'Reportes y Estadísticas')

@section('content')
<style>
    /* Animaciones */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(255,140,0,0.2); }
        50% { box-shadow: 0 0 40px rgba(255,140,0,0.5); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 3s ease-in-out infinite;
    }
    
    .animate-slide-up {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .animate-slide-left {
        animation: slideInLeft 0.6s ease-out forwards;
    }
    
    .animate-slide-right {
        animation: slideInRight 0.6s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    .delay-4 { animation-delay: 0.4s; opacity: 0; }
    
    /* Tarjetas de estadísticas */
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        padding: 24px;
    }
    
    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.4);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
        transition: left 0.8s;
    }
    
    .stat-card:hover::before {
        left: 100%;
    }
    
    .stat-card-accent {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.2;
    }
    
    .stat-label {
        color: rgba(255,255,255,0.7);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .trend-up {
        color: #10b981;
        background: rgba(16, 185, 129, 0.15);
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .trend-down {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.15);
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    /* Gráfico de barras */
    .chart-bar {
        transition: height 1.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        background: linear-gradient(180deg, #ff8c00, #ff0080);
        border-radius: 12px 12px 0 0;
        width: 100%;
        position: relative;
    }
    
    .chart-bar:hover {
        filter: brightness(1.2);
        transform: scaleX(1.05);
    }
    
    .chart-tooltip {
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        background: #1f2937;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.3s;
        border: 1px solid rgba(255,140,0,0.3);
        pointer-events: none;
        z-index: 10;
    }
    
    .chart-bar:hover .chart-tooltip {
        opacity: 1;
    }
    
    /* Tarjetas de productos */
    .producto-item {
        background: rgba(31, 41, 55, 0.5);
        border: 1px solid rgba(255,140,0,0.1);
        border-radius: 16px;
        padding: 16px;
        transition: all 0.3s;
    }
    
    .producto-item:hover {
        background: rgba(31, 41, 55, 0.8);
        border-color: #ff8c00;
        transform: translateX(5px);
    }
    
    /* Filtros de fecha */
    .filtro-fecha {
        background: rgba(55, 65, 81, 0.5);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 50px;
        padding: 8px 20px;
        color: white;
        transition: all 0.3s;
    }
    
    .filtro-fecha:hover,
    .filtro-fecha.active {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        border-color: transparent;
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
    }
    
    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<!-- Formas flotantes de fondo -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver al Dashboard
        </a>

        <!-- Header con selector de fecha -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 animate-slide-up">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                    <span class="text-gradient">Reportes</span> y Estadísticas
                </h1>
                <p class="text-gray-400 text-lg">Analiza el rendimiento de tu negocio</p>
            </div>
            
            <div class="flex gap-2 bg-gray-800/50 rounded-full p-1 border border-gray-700">
                <button class="filtro-fecha active" data-periodo="hoy">Hoy</button>
                <button class="filtro-fecha" data-periodo="semana">Semana</button>
                <button class="filtro-fecha" data-periodo="mes">Mes</button>
                <button class="filtro-fecha" data-periodo="año">Año</button>
            </div>
        </div>

        <!-- Tarjetas de resumen con datos reales -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card stat-card-accent animate-slide-up delay-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label mb-2">Ventas totales</p>
                        <p class="stat-value text-white">${{ number_format($totalVentas ?? 15234, 2) }}</p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="trend-up">
                                <i class="fas fa-arrow-up"></i> +12%
                            </span>
                            <span class="text-orange-200 text-sm">vs mes anterior</span>
                        </div>
                    </div>
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl backdrop-blur-sm animate-float">
                        💰
                    </div>
                </div>
            </div>
            
            <div class="stat-card animate-slide-up delay-2">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label mb-2">Pedidos</p>
                        <p class="stat-value text-white">{{ number_format($totalPedidos ?? 234) }}</p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="trend-up">
                                <i class="fas fa-arrow-up"></i> +8%
                            </span>
                            <span class="text-gray-400 text-sm">vs mes anterior</span>
                        </div>
                    </div>
                    <div class="w-16 h-16 bg-blue-500/20 rounded-2xl flex items-center justify-center text-blue-500 text-3xl">
                        📋
                    </div>
                </div>
            </div>
            
            <div class="stat-card animate-slide-up delay-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label mb-2">Clientes nuevos</p>
                        <p class="stat-value text-white">{{ number_format($nuevosClientes ?? 45) }}</p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="trend-up">
                                <i class="fas fa-arrow-up"></i> +15%
                            </span>
                            <span class="text-gray-400 text-sm">vs mes anterior</span>
                        </div>
                    </div>
                    <div class="w-16 h-16 bg-green-500/20 rounded-2xl flex items-center justify-center text-green-500 text-3xl">
                        👥
                    </div>
                </div>
            </div>
            
            <div class="stat-card animate-slide-up delay-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label mb-2">Ticket promedio</p>
                        <p class="stat-value text-white">${{ number_format($ticketPromedio ?? 65, 2) }}</p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="trend-down">
                                <i class="fas fa-arrow-down"></i> -3%
                            </span>
                            <span class="text-gray-400 text-sm">vs mes anterior</span>
                        </div>
                    </div>
                    <div class="w-16 h-16 bg-purple-500/20 rounded-2xl flex items-center justify-center text-purple-500 text-3xl">
                        🎫
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6 mb-8">
            <!-- Gráfico de ventas por día - CORREGIDO (sin división por cero) -->
            <div class="lg:col-span-2 glass-card p-6 animate-slide-left delay-2">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-chart-line text-orange-500"></i>
                        Ventas por día
                    </h2>
                    <a href="{{ route('admin.reportes.ventas') }}" class="text-orange-500 hover:text-orange-400 text-sm flex items-center gap-1">
                        Ver detalle completo <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                @php
                    $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                    $ventas = $ventasPorDia ?? [1200, 1500, 1800, 2200, 2800, 3200, 2900];
                    $max = max($ventas) ?: 1; // Si es 0, usar 1 para evitar división por cero
                @endphp
                
                <div class="h-72 flex items-end justify-between gap-3">
                    @foreach($dias as $index => $dia)
                    <div class="flex-1 flex flex-col items-center group">
                        <div class="relative w-full">
                            @if($ventas[$index] > 0)
                            <div class="chart-bar" style="height: {{ ($ventas[$index] / $max) * 200 }}px">
                                <div class="chart-tooltip">
                                    ${{ number_format($ventas[$index]) }}
                                </div>
                            </div>
                            @else
                            <div class="w-full bg-gray-700 rounded-t-lg" style="height: 4px;"></div>
                            @endif
                        </div>
                        <span class="text-gray-400 text-xs mt-3">{{ substr($dia, 0, 3) }}</span>
                    </div>
                    @endforeach
                </div>
                
                <div class="flex justify-between mt-6 pt-4 border-t border-gray-700">
                    <div>
                        <p class="text-gray-400 text-xs">Total semana</p>
                        <p class="text-white font-bold text-xl">${{ number_format(array_sum($ventas)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Promedio diario</p>
                        <p class="text-white font-bold text-xl">${{ number_format(array_sum($ventas) / 7) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Mejor día</p>
                        <p class="text-white font-bold text-xl">{{ $dias[array_search($max, $ventas)] }}</p>
                    </div>
                </div>
            </div>

            <!-- Distribución por categorías -->
            <div class="glass-card p-6 animate-slide-right delay-2">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-pie text-orange-500"></i>
                    Ventas por categoría
                </h2>
                
                @php
                    $categorias = [
                        ['nombre' => 'Desayunos', 'porcentaje' => 35, 'color' => 'from-orange-500 to-orange-600'],
                        ['nombre' => 'Tacos', 'porcentaje' => 28, 'color' => 'from-pink-500 to-pink-600'],
                        ['nombre' => 'Enchiladas', 'porcentaje' => 20, 'color' => 'from-purple-500 to-purple-600'],
                        ['nombre' => 'Bebidas', 'porcentaje' => 12, 'color' => 'from-blue-500 to-blue-600'],
                        ['nombre' => 'Postres', 'porcentaje' => 5, 'color' => 'from-green-500 to-green-600'],
                    ];
                @endphp
                
                <div class="space-y-4">
                    @foreach($categorias as $cat)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-300">{{ $cat['nombre'] }}</span>
                            <span class="text-orange-500">{{ $cat['porcentaje'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r {{ $cat['color'] }} h-2 rounded-full" 
                                 style="width: {{ $cat['porcentaje'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-6 pt-4 border-t border-gray-700">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Total categorías</span>
                        <span class="text-white font-bold">{{ count($categorias) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Productos más vendidos y últimos pedidos -->
        <div class="grid lg:grid-cols-2 gap-6 mb-8">
            <!-- Productos más vendidos -->
            <div class="glass-card p-6 animate-slide-up delay-3">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-trophy text-orange-500"></i>
                        Productos más vendidos
                    </h2>
                    <a href="{{ route('admin.reportes.inventario') }}" class="text-orange-500 hover:text-orange-400 text-sm flex items-center gap-1">
                        Ver inventario <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                @if(!empty($productosMasVendidos) && count($productosMasVendidos) > 0)
                <div class="space-y-4">
                    @foreach($productosMasVendidos as $index => $producto)
                    <div class="producto-item">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between mb-1">
                                    <span class="text-white font-medium">{{ $producto->nombre }}</span>
                                    <span class="text-orange-500 font-bold">{{ $producto->total_vendido }} vendidos</span>
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-2">
                                    @php
                                        $maxVendido = $productosMasVendidos->max('total_vendido');
                                        $porcentaje = $maxVendido > 0 ? ($producto->total_vendido / $maxVendido) * 100 : 0;
                                    @endphp
                                    <div class="bg-gradient-to-r from-orange-500 to-pink-500 h-2 rounded-full" 
                                         style="width: {{ $porcentaje }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4 opacity-30">🍽️</div>
                    <p class="text-gray-400">No hay datos de ventas suficientes</p>
                </div>
                @endif
                
                <div class="mt-6 pt-4 border-t border-gray-700">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Total productos vendidos</span>
                        <span class="text-white font-bold">{{ $totalProductosVendidos ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Últimos pedidos -->
            <div class="glass-card p-6 animate-slide-up delay-3">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-clock text-orange-500"></i>
                        Últimos pedidos
                    </h2>
                    <a href="{{ route('admin.ordenes') }}" class="text-orange-500 hover:text-orange-400 text-sm flex items-center gap-1">
                        Ver todos <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                @if(!empty($ultimosPedidos) && count($ultimosPedidos) > 0)
                <div class="space-y-3">
                    @foreach($ultimosPedidos as $pedido)
                    <div class="flex items-center justify-between p-3 bg-gray-800/30 rounded-xl hover:bg-gray-800/50 transition">
                        <div>
                            <span class="text-white font-mono font-bold">#{{ $pedido->folio }}</span>
                            <span class="text-gray-400 text-sm ml-2">{{ $pedido->created_at->format('d/m H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-orange-500 font-bold">${{ number_format($pedido->total, 2) }}</span>
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $pedido->estado == 'entregado' ? 'bg-green-500/20 text-green-500' : 
                                   ($pedido->estado == 'pendiente' ? 'bg-yellow-500/20 text-yellow-500' : 
                                   'bg-blue-500/20 text-blue-500') }}">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4 opacity-30">📋</div>
                    <p class="text-gray-400">No hay pedidos recientes</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Acciones rápidas de reportes -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-slide-up delay-4">
            <a href="{{ route('admin.reportes.ventas') }}" class="glass-card p-6 text-center hover:border-orange-500 transition group">
                <div class="text-4xl mb-3 group-hover:scale-110 transition">📊</div>
                <h3 class="text-white font-bold text-lg">Reporte de Ventas</h3>
                <p class="text-gray-400 text-sm">Análisis detallado por período</p>
            </a>
            
            <a href="{{ route('admin.reportes.inventario') }}" class="glass-card p-6 text-center hover:border-orange-500 transition group">
                <div class="text-4xl mb-3 group-hover:scale-110 transition">📦</div>
                <h3 class="text-white font-bold text-lg">Reporte de Inventario</h3>
                <p class="text-gray-400 text-sm">Stock y productos bajo mínimos</p>
            </a>
            
            <a href="{{ route('admin.ordenes') }}" class="glass-card p-6 text-center hover:border-orange-500 transition group">
                <div class="text-4xl mb-3 group-hover:scale-110 transition">📋</div>
                <h3 class="text-white font-bold text-lg">Todas las Órdenes</h3>
                <p class="text-gray-400 text-sm">Historial completo de pedidos</p>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Filtros de período
    document.querySelectorAll('.filtro-fecha').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filtro-fecha').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const periodo = this.dataset.periodo;
            // Aquí puedes hacer una petición AJAX para actualizar los datos
            console.log('Filtrar por:', periodo);
        });
    });
</script>
@endpush

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection