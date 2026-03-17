@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<style>
    /* Estilos exclusivos para el dashboard */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(255,140,0,0.2); }
        50% { box-shadow: 0 0 40px rgba(255,140,0,0.4); }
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
    
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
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
    .delay-5 { animation-delay: 0.5s; opacity: 0; }
    .delay-6 { animation-delay: 0.6s; opacity: 0; }
    
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: rgba(17, 24, 39, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.8s;
        z-index: 1;
    }
    
    .stat-card:hover::before {
        left: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-12px) scale(1.02);
        border-color: #ff8c00;
        box-shadow: 0 30px 40px -15px rgba(255,140,0,0.4);
    }
    
    .stat-card-accent {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
    }
    
    .action-card {
        transition: all 0.3s ease;
        background: rgba(17, 24, 39, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 24px;
        overflow: hidden;
    }
    
    .action-card:hover {
        transform: translateY(-8px);
        border-color: #ff8c00;
        background: rgba(17, 24, 39, 0.8);
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.3);
    }
    
    .progress-bar {
        height: 8px;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        overflow: hidden;
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #ff8c00, #ff0080);
        border-radius: 10px;
        transition: width 1.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    
    .badge-success {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-warning {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .badge-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .badge-info {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .badge-purple {
        background: rgba(139, 92, 246, 0.15);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }
    
    .empty-state {
        background: rgba(17, 24, 39, 0.4);
        backdrop-filter: blur(8px);
        border-radius: 32px;
        border: 2px dashed rgba(255,140,0,0.3);
        padding: 60px 20px;
        text-align: center;
    }
    
    .empty-state-icon {
        font-size: 5rem;
        opacity: 0.5;
        margin-bottom: 1.5rem;
        animation: float 4s ease-in-out infinite;
    }
    
    .shimmer-effect {
        background: linear-gradient(90deg, rgba(255,140,0,0.1), rgba(255,0,128,0.1), rgba(255,140,0,0.1));
        background-size: 1000px 100%;
        animation: shimmer 3s infinite;
    }
    
    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: white;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 70px;
        height: 4px;
        background: linear-gradient(90deg, #ff8c00, #ff0080);
        border-radius: 4px;
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.2;
    }
    
    .stat-label {
        font-size: 1rem;
        color: rgba(255,255,255,0.6);
        letter-spacing: 0.02em;
    }
    
    .table-custom {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    
    .table-custom tr {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(5px);
        border-radius: 16px;
        transition: all 0.2s;
    }
    
    .table-custom tr:hover {
        background: rgba(17, 24, 39, 0.8);
        transform: scale(1.01);
    }
    
    .table-custom td {
        padding: 16px 20px;
        font-size: 1rem;
    }
    
    .table-custom td:first-child {
        border-top-left-radius: 16px;
        border-bottom-left-radius: 16px;
    }
    
    .table-custom td:last-child {
        border-top-right-radius: 16px;
        border-bottom-right-radius: 16px;
    }
</style>

<!-- Fondo con partículas y gradiente -->
<div class="fixed inset-0 bg-gradient-to-br from-gray-900 via-purple-900/20 to-black pointer-events-none z-0">
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-20 left-10 w-72 h-72 bg-orange-500 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-pink-600 rounded-full filter blur-3xl animate-pulse animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-purple-600 rounded-full filter blur-3xl animate-pulse animation-delay-4000"></div>
    </div>
    
    <!-- Partículas -->
    @for($i = 0; $i < 30; $i++)
    <div class="absolute w-1 h-1 bg-white rounded-full opacity-20"
         style="left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; 
                animation: float {{ rand(8, 20) }}s linear infinite;
                animation-delay: {{ rand(0, 5) }}s;"></div>
    @endfor
</div>

<div class="relative z-10 min-h-screen pt-20 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- HEADER CON BIENVENIDA - MÁS GRANDE Y LLAMATIVO -->
        <div class="mb-10 animate-slide-up">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-4 mb-2">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-2xl animate-pulse-glow">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                                ¡Bienvenido, <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-pink-500">{{ Auth::user()->name }}</span>!
                            </h1>
                            <p class="text-gray-400 text-lg">{{ now()->format('l, d \\d\\e F \\d\\e Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('admin.reportes') }}" class="px-6 py-3 bg-gray-800/80 hover:bg-gray-700/80 backdrop-blur-sm rounded-xl text-gray-300 transition flex items-center gap-2 border border-gray-700 text-base">
                        <i class="fas fa-download text-orange-500 text-lg"></i>
                        <span>Exportar reporte</span>
                    </a>
                    <a href="{{ route('admin.productos.create') }}" class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-600 hover:from-orange-600 hover:to-pink-700 rounded-xl text-white transition flex items-center gap-2 shadow-lg shadow-orange-500/30 text-base">
                        <i class="fas fa-plus"></i>
                        <span>Nuevo producto</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- KPI CARDS - GRANDES Y LLAMATIVAS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Ventas hoy -->
            <div class="stat-card stat-card-accent p-8 animate-slide-up delay-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-orange-100 text-lg font-medium mb-2">Ventas hoy</p>
                        <p class="stat-value text-white">${{ number_format($totalVentasHoy ?? 2850, 2) }}</p>
                        <p class="text-orange-200 text-base mt-3 flex items-center gap-2">
                            <i class="fas fa-arrow-up bg-white/20 p-1 rounded-full text-xs"></i> 
                            <span>+12% vs ayer</span>
                        </p>
                    </div>
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-white text-4xl backdrop-blur-sm animate-float">
                        💰
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.pedidos') }}" class="text-white/80 hover:text-white text-base flex items-center gap-2">
                        Ver detalles <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
            
            <!-- Pedidos pendientes -->
            <div class="stat-card p-8 animate-slide-up delay-2">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label text-lg mb-2">Pedidos pendientes</p>
                        <p class="stat-value text-white">{{ $pedidosPendientes ?? 0 }}</p>
                        @if(($pedidosPendientes ?? 0) > 0)
                        <p class="text-yellow-500 text-base mt-3 flex items-center gap-2">
                            <i class="fas fa-clock"></i> 
                            <span>{{ min($pedidosPendientes, 3) }} requieren atención</span>
                        </p>
                        @else
                        <p class="text-green-500 text-base mt-3 flex items-center gap-2">
                            <i class="fas fa-check-circle"></i> 
                            <span>Todo al día</span>
                        </p>
                        @endif
                    </div>
                    <div class="w-16 h-16 bg-yellow-500/20 rounded-2xl flex items-center justify-center text-yellow-500 text-4xl">
                        ⏳
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.pedidos') }}" class="text-orange-500 hover:text-orange-400 text-base flex items-center gap-2">
                        Gestionar <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
            
            <!-- Productos bajo stock -->
            <div class="stat-card p-8 animate-slide-up delay-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label text-lg mb-2">Productos bajo stock</p>
                        <p class="stat-value text-white">{{ $productosBajoStock ?? 0 }}</p>
                        @if(($productosBajoStock ?? 0) > 0)
                        <p class="text-red-500 text-base mt-3 flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <span>Reabastecer urgente</span>
                        </p>
                        @else
                        <p class="text-green-500 text-base mt-3 flex items-center gap-2">
                            <i class="fas fa-check-circle"></i> 
                            <span>Stock saludable</span>
                        </p>
                        @endif
                    </div>
                    <div class="w-16 h-16 bg-red-500/20 rounded-2xl flex items-center justify-center text-red-500 text-4xl">
                        ⚠️
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.productos.index') }}" class="text-orange-500 hover:text-orange-400 text-base flex items-center gap-2">
                        Ver inventario <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
            
            <!-- Usuarios registrados -->
            <div class="stat-card p-8 animate-slide-up delay-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label text-lg mb-2">Usuarios registrados</p>
                        <p class="stat-value text-white">{{ $usuariosRegistrados ?? 0 }}</p>
                        @if(($nuevosUsuarios ?? 3) > 0)
                        <p class="text-green-500 text-base mt-3 flex items-center gap-2">
                            <i class="fas fa-user-plus"></i> 
                            <span>+{{ $nuevosUsuarios ?? 3 }} esta semana</span>
                        </p>
                        @else
                        <p class="text-gray-400 text-base mt-3">Sin nuevos usuarios</p>
                        @endif
                    </div>
                    <div class="w-16 h-16 bg-blue-500/20 rounded-2xl flex items-center justify-center text-blue-500 text-4xl">
                        👥
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.usuarios.index') }}" class="text-orange-500 hover:text-orange-400 text-base flex items-center gap-2">
                        Gestionar <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- GRÁFICO DE VENTAS Y PRODUCTOS DESTACADOS -->
        <div class="grid lg:grid-cols-3 gap-6 mb-10">
            <!-- Gráfico de ventas semanales -->
            <div class="lg:col-span-2 bg-gray-800/40 backdrop-blur-md rounded-3xl p-8 border border-gray-700/50 animate-slide-left delay-2">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="section-title text-2xl flex items-center gap-3">
                        <i class="fas fa-chart-line text-orange-500 text-2xl"></i>
                        Ventas de la semana
                    </h2>
                    <div class="flex gap-2">
                        <span class="badge badge-success text-base">+23%</span>
                        <span class="badge badge-info text-base">vs semana anterior</span>
                    </div>
                </div>
                
                @php
                    $dias = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
                    $ventas = $ventasSemanales ?? [1200, 1500, 1800, 2200, 2800, 3200, 2900];
                    $max = max($ventas);
                    $hayVentas = array_sum($ventas) > 0;
                @endphp
                
                @if($hayVentas)
                <div class="h-72 flex items-end justify-between gap-3">
                    @foreach($dias as $index => $dia)
                    <div class="flex-1 flex flex-col items-center group">
                        <div class="relative w-full">
                            <div class="w-full bg-gradient-to-t from-orange-500 to-pink-500 rounded-t-xl transition-all duration-500 group-hover:from-orange-600 group-hover:to-pink-600" 
                                 style="height: {{ ($ventas[$index] / $max) * 200 }}px"></div>
                            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-sm py-2 px-3 rounded-lg opacity-0 group-hover:opacity-100 transition shadow-xl whitespace-nowrap border border-gray-700">
                                ${{ number_format($ventas[$index]) }}
                            </div>
                        </div>
                        <span class="text-gray-400 text-base mt-3 font-medium">{{ $dia }}</span>
                    </div>
                    @endforeach
                </div>
                
                <div class="flex justify-between mt-8 pt-6 border-t border-gray-700">
                    <div>
                        <p class="text-gray-400 text-base">Total semana</p>
                        <p class="text-white font-bold text-3xl">${{ number_format(array_sum($ventas)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-base">Promedio diario</p>
                        <p class="text-white font-bold text-3xl">${{ number_format(array_sum($ventas) / 7) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-base">Mejor día</p>
                        <p class="text-white font-bold text-3xl">{{ $dias[array_search($max, $ventas)] }}</p>
                    </div>
                </div>
                @else
                <div class="empty-state py-16">
                    <div class="empty-state-icon">📊</div>
                    <h3 class="text-2xl font-bold text-white mb-3">No hay ventas registradas</h3>
                    <p class="text-gray-400 text-lg mb-6">Los datos de ventas aparecerán aquí cuando haya actividad</p>
                    <div class="shimmer-effect h-32 w-full rounded-2xl"></div>
                </div>
                @endif
            </div>

            <!-- Productos más vendidos -->
            <div class="bg-gray-800/40 backdrop-blur-md rounded-3xl p-8 border border-gray-700/50 animate-slide-right delay-2">
                <h2 class="section-title text-2xl flex items-center gap-3 mb-8">
                    <i class="fas fa-trophy text-orange-500 text-2xl"></i>
                    Productos más vendidos
                </h2>
                
                @if(!empty($productosMasVendidos) && count($productosMasVendidos) > 0)
                <div class="space-y-6">
                    @foreach($productosMasVendidos as $producto)
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            {{ $loop->iteration }}
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between mb-2">
                                <span class="text-white font-medium text-lg">{{ $producto->nombre }}</span>
                                <span class="text-orange-500 font-bold text-base">{{ $producto->total_vendido }} vendidos</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ min(($producto->total_vendido / 100) * 100, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state py-12">
                    <div class="empty-state-icon text-7xl">🍽️</div>
                    <h3 class="text-2xl font-bold text-white mb-3">Sin ventas aún</h3>
                    <p class="text-gray-400 text-lg">Los productos más vendidos aparecerán aquí</p>
                    <div class="mt-6 space-y-4">
                        <div class="shimmer-effect h-16 w-full rounded-xl"></div>
                        <div class="shimmer-effect h-16 w-full rounded-xl"></div>
                        <div class="shimmer-effect h-16 w-full rounded-xl"></div>
                    </div>
                </div>
                @endif
                
                <div class="mt-8 pt-4 border-t border-gray-700">
                    <a href="{{ route('admin.reportes') }}" class="text-orange-500 hover:text-orange-400 text-base flex items-center justify-center gap-2">
                        Ver reporte completo <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- PEDIDOS RECIENTES -->
        <div class="mb-10 animate-slide-up delay-3">
            <div class="flex items-center justify-between mb-6">
                <h2 class="section-title text-2xl flex items-center gap-3">
                    <i class="fas fa-clipboard-list text-orange-500 text-2xl"></i>
                    Pedidos recientes
                </h2>
                <a href="{{ route('admin.pedidos') }}" class="text-orange-500 hover:text-orange-400 text-base flex items-center gap-2">
                    Ver todos <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            @if(!empty($pedidosRecientes) && count($pedidosRecientes) > 0)
            <div class="bg-gray-800/30 backdrop-blur-md rounded-3xl p-6 border border-gray-700/50">
                <table class="table-custom">
                    <thead>
                        <tr class="bg-transparent">
                            <td class="text-gray-400 text-sm font-semibold uppercase tracking-wider pb-4">Pedido</td>
                            <td class="text-gray-400 text-sm font-semibold uppercase tracking-wider pb-4">Cliente</td>
                            <td class="text-gray-400 text-sm font-semibold uppercase tracking-wider pb-4">Fecha</td>
                            <td class="text-gray-400 text-sm font-semibold uppercase tracking-wider pb-4">Total</td>
                            <td class="text-gray-400 text-sm font-semibold uppercase tracking-wider pb-4">Estado</td>
                            <td class="text-gray-400 text-sm font-semibold uppercase tracking-wider pb-4">Acción</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedidosRecientes as $pedido)
                        <tr>
                            <td class="text-white font-mono font-bold">#{{ $pedido->folio }}</td>
                            <td class="text-white text-base">{{ $pedido->user->name }}</td>
                            <td class="text-gray-400 text-base">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-orange-500 font-bold text-lg">${{ number_format($pedido->total, 2) }}</td>
                            <td>
                                <span class="badge text-sm 
                                    {{ $pedido->estado == 'entregado' ? 'badge-success' : 
                                       ($pedido->estado == 'pendiente' ? 'badge-warning' : 
                                       ($pedido->estado == 'preparando' ? 'badge-info' : 'badge-purple')) }}">
                                    {{ ucfirst($pedido->estado) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.pedidos.show', $pedido->id) }}" class="text-orange-500 hover:text-orange-400 text-base flex items-center gap-1">
                                    Ver <i class="fas fa-eye ml-1"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state">
                <div class="empty-state-icon text-7xl">📋</div>
                <h3 class="text-2xl font-bold text-white mb-3">No hay pedidos recientes</h3>
                <p class="text-gray-400 text-lg mb-8">Los pedidos aparecerán aquí cuando los clientes realicen compras</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                    <div class="shimmer-effect h-24 rounded-xl"></div>
                    <div class="shimmer-effect h-24 rounded-xl"></div>
                    <div class="shimmer-effect h-24 rounded-xl"></div>
                </div>
            </div>
            @endif
        </div>

        <!-- ACCIONES RÁPIDAS - MÁS GRANDES Y LLAMATIVAS -->
        <div class="mb-10">
            <h2 class="section-title text-2xl flex items-center gap-3 mb-8">
                <i class="fas fa-bolt text-orange-500 text-2xl"></i>
                Acciones rápidas
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Gestión de productos -->
                <div class="action-card p-8 animate-slide-up delay-4">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-3xl">
                            📦
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-800 px-3 py-1 rounded-full">PRODUCTOS</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Gestión de productos</h3>
                    <p class="text-gray-400 text-base mb-6">Administra tu catálogo, stock y precios</p>
                    <div class="space-y-3">
                        <a href="{{ route('admin.productos.index') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Ver todos los productos</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <a href="{{ route('admin.productos.create') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Agregar nuevo producto</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Categorías -->
                <div class="action-card p-8 animate-slide-up delay-4">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-3xl">
                            🏷️
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-800 px-3 py-1 rounded-full">CATEGORÍAS</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Categorías</h3>
                    <p class="text-gray-400 text-base mb-6">Organiza tu menú por categorías</p>
                    <div class="space-y-3">
                        <a href="{{ route('admin.categorias.index') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Ver categorías</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <a href="{{ route('admin.categorias.create') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Nueva categoría</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Proveedores -->
                <div class="action-card p-8 animate-slide-up delay-4">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-3xl">
                            🚚
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-800 px-3 py-1 rounded-full">PROVEEDORES</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Proveedores</h3>
                    <p class="text-gray-400 text-base mb-6">Gestiona tus proveedores y contactos</p>
                    <div class="space-y-3">
                        <a href="{{ route('admin.proveedores.index') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Ver proveedores</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <a href="{{ route('admin.proveedores.create') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Nuevo proveedor</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Usuarios -->
                <div class="action-card p-8 animate-slide-up delay-4">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-3xl">
                            👥
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-800 px-3 py-1 rounded-full">USUARIOS</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Usuarios</h3>
                    <p class="text-gray-400 text-base mb-6">Administra clientes y empleados</p>
                    <div class="space-y-3">
                        <a href="{{ route('admin.usuarios.index') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Ver usuarios</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <a href="{{ route('admin.usuarios.create') }}" class="block text-orange-500 hover:text-orange-400 text-base flex items-center justify-between group">
                            <span>Crear usuario</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ALERTAS Y NOTIFICACIONES -->
        @if(($productosBajoStock ?? 0) > 0 || ($pedidosPendientes ?? 0) > 0)
        <div class="grid md:grid-cols-2 gap-6 animate-slide-up delay-5">
            @if(($productosBajoStock ?? 0) > 0)
            <div class="bg-red-500/10 backdrop-blur-md border border-red-500/30 rounded-2xl p-6 flex items-center gap-5">
                <div class="w-14 h-14 bg-red-500/20 rounded-full flex items-center justify-center text-red-500 text-3xl">
                    ⚠️
                </div>
                <div class="flex-1">
                    <p class="text-white text-xl font-bold mb-1">Productos con stock bajo</p>
                    <p class="text-gray-300 text-base">Hay <span class="text-red-500 font-bold text-xl">{{ $productosBajoStock }}</span> productos que necesitan reabastecimiento</p>
                </div>
                <a href="{{ route('admin.productos.index') }}" class="px-5 py-3 bg-red-500/20 text-red-500 rounded-xl hover:bg-red-500/30 transition text-base font-medium">
                    Revisar
                </a>
            </div>
            @endif
            
            @if(($pedidosPendientes ?? 0) > 0)
            <div class="bg-yellow-500/10 backdrop-blur-md border border-yellow-500/30 rounded-2xl p-6 flex items-center gap-5">
                <div class="w-14 h-14 bg-yellow-500/20 rounded-full flex items-center justify-center text-yellow-500 text-3xl">
                    ⏳
                </div>
                <div class="flex-1">
                    <p class="text-white text-xl font-bold mb-1">Pedidos pendientes</p>
                    <p class="text-gray-300 text-base">Tienes <span class="text-yellow-500 font-bold text-xl">{{ $pedidosPendientes }}</span> pedidos por atender</p>
                </div>
                <a href="{{ route('admin.pedidos') }}" class="px-5 py-3 bg-yellow-500/20 text-yellow-500 rounded-xl hover:bg-yellow-500/30 transition text-base font-medium">
                    Ver
                </a>
            </div>
            @endif
        </div>
        @else
        <!-- Mensaje cuando todo está bien -->
        <div class="bg-green-500/10 backdrop-blur-md border border-green-500/30 rounded-2xl p-6 flex items-center gap-5 animate-slide-up delay-5">
            <div class="w-14 h-14 bg-green-500/20 rounded-full flex items-center justify-center text-green-500 text-3xl">
                ✅
            </div>
            <div class="flex-1">
                <p class="text-white text-xl font-bold mb-1">Todo en orden</p>
                <p class="text-gray-300 text-base">No hay alertas pendientes. Tu negocio funciona correctamente.</p>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Script para animaciones de contadores (opcional) -->
@push('scripts')
<script>
    // Animación para contadores (si quieres que los números cambien)
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.stat-value');
        counters.forEach(counter => {
            const target = parseInt(counter.innerText.replace(/[^0-9]/g, ''));
            if (target > 0) {
                let count = 0;
                const updateCounter = () => {
                    if (count < target) {
                        count += Math.ceil(target / 50);
                        counter.innerText = counter.innerText.includes('$') 
                            ? '$' + count.toLocaleString() 
                            : count.toLocaleString();
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.innerText = counter.innerText.includes('$') 
                            ? '$' + target.toLocaleString() 
                            : target.toLocaleString();
                    }
                };
                updateCounter();
            }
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
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
@endsection