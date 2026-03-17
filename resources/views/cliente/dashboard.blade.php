@extends('layouts.app')

@section('title', 'Mi Panel')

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
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    /* Tarjetas */
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        backdrop-filter: blur(10px);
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
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.4);
    }
    
    .stat-card-accent {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
    }
    
    .pedido-activo-card {
        background: linear-gradient(135deg, rgba(255,140,0,0.1), rgba(255,0,128,0.1));
        backdrop-filter: blur(12px);
        border: 2px solid rgba(255,140,0,0.3);
        border-radius: 28px;
        position: relative;
        overflow: hidden;
    }
    
    .pedido-activo-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,140,0,0.1) 0%, transparent 70%);
        animation: pulse-glow 4s ease-in-out infinite;
    }
    
    .badge-estado {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(5px);
    }
    
    .badge-pendiente {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .badge-preparando {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .badge-listo {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-entregado {
        background: rgba(139, 92, 246, 0.2);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }
    
    .badge-cancelado {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .action-card {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
        padding: 30px;
        text-align: center;
    }
    
    .action-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.4);
        background: rgba(31, 41, 55, 0.8);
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
    
    .empty-state {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 2px dashed rgba(255,140,0,0.3);
        border-radius: 28px;
        padding: 60px 20px;
        text-align: center;
    }
</style>

<!-- Formas flotantes de fondo -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header con saludo personalizado -->
        <div class="glass-card p-8 mb-8 animate-slide-left">
            <div class="flex flex-col md:flex-row md:items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-4xl shadow-2xl animate-pulse-glow">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white">
                            ¡Hola, <span class="text-gradient">{{ Auth::user()->name }}</span>!
                        </h1>
                        <p class="text-gray-400 text-lg">{{ now()->format('l, d \\d\\e F \\d\\e Y') }}</p>
                    </div>
                </div>
                
                <div class="md:ml-auto">
                    <div class="bg-orange-500/20 px-4 py-2 rounded-xl border border-orange-500/30">
                        <i class="fas fa-crown text-orange-500 mr-2"></i>
                        <span class="text-white">Cliente desde {{ Auth::user()->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards (con datos REALES) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stat-card stat-card-accent p-6 animate-slide-up delay-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium mb-1">Pedidos Totales</p>
                        <p class="text-4xl font-bold text-white">{{ $totalPedidos ?? 0 }}</p>
                        <p class="text-orange-200 text-xs mt-2">
                            <i class="fas fa-calendar-alt mr-1"></i> Historial completo
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl backdrop-blur-sm animate-float">
                        📋
                    </div>
                </div>
            </div>
            
            <div class="stat-card glass-effect p-6 animate-slide-up delay-2">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Pedidos Activos</p>
                        <p class="text-4xl font-bold text-white">{{ $pedidosActivos ?? 0 }}</p>
                        @if(($pedidosActivos ?? 0) > 0)
                        <p class="text-yellow-500 text-xs mt-2 flex items-center gap-1">
                            <i class="fas fa-clock"></i> En proceso
                        </p>
                        @else
                        <p class="text-gray-500 text-xs mt-2">Sin pedidos activos</p>
                        @endif
                    </div>
                    <div class="w-14 h-14 bg-yellow-500/20 rounded-2xl flex items-center justify-center text-yellow-500 text-3xl">
                        ⏳
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('cliente.pedidos') }}" class="text-orange-500 hover:text-orange-400 text-sm flex items-center gap-1">
                        Ver todos <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="stat-card glass-effect p-6 animate-slide-up delay-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Puntos Acumulados</p>
                        <p class="text-4xl font-bold text-white">{{ $puntos ?? 0 }}</p>
                        @php
                            $siguienteNivel = 100 - ($puntos ?? 0);
                        @endphp
                        @if(($puntos ?? 0) > 0)
                        <p class="text-green-500 text-xs mt-2">{{ $siguienteNivel > 0 ? "Faltan $siguienteNivel para el siguiente nivel" : '¡Nivel máximo!' }}</p>
                        @else
                        <p class="text-gray-500 text-xs mt-2">Haz pedidos para ganar puntos</p>
                        @endif
                    </div>
                    <div class="w-14 h-14 bg-green-500/20 rounded-2xl flex items-center justify-center text-green-500 text-3xl">
                        ⭐
                    </div>
                </div>
                @if(($puntos ?? 0) > 0)
                <div class="mt-4 w-full bg-gray-700 rounded-full h-1.5">
                    <div class="bg-gradient-to-r from-orange-500 to-pink-500 h-1.5 rounded-full" style="width: {{ min(($puntos ?? 0), 100) }}%"></div>
                </div>
                @endif
            </div>
        </div>

        <!-- Pedido activo (si existe) -->
        @if($pedidoActivo)
        <div class="pedido-activo-card p-6 mb-8 animate-slide-up delay-1">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-fire text-orange-500 animate-pulse"></i>
                        Pedido en curso
                    </h2>
                    <p class="text-gray-400 text-sm">Pedido #{{ $pedidoActivo->folio }}</p>
                </div>
                <span class="badge-estado 
                    {{ $pedidoActivo->estado == 'pendiente' ? 'badge-pendiente' : 
                       ($pedidoActivo->estado == 'preparando' ? 'badge-preparando' : 
                       ($pedidoActivo->estado == 'listo' ? 'badge-listo' : 'badge-entregado')) }}">
                    <i class="fas 
                        {{ $pedidoActivo->estado == 'pendiente' ? 'fa-clock' : 
                           ($pedidoActivo->estado == 'preparando' ? 'fa-fire' : 
                           ($pedidoActivo->estado == 'listo' ? 'fa-check-circle' : 'fa-check-double')) }}"></i>
                    {{ ucfirst($pedidoActivo->estado) }}
                </span>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-gray-400 text-sm mb-3">{{ $pedidoActivo->created_at->format('d/m/Y H:i') }}</p>
                    <div class="space-y-2">
                        @foreach($pedidoActivo->detalles->take(3) as $detalle)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-300">{{ $detalle->cantidad }}x {{ $detalle->producto->nombre }}</span>
                            <span class="text-white">${{ number_format($detalle->subtotal, 2) }}</span>
                        </div>
                        @endforeach
                        @if($pedidoActivo->detalles->count() > 3)
                        <p class="text-gray-500 text-sm">Y {{ $pedidoActivo->detalles->count() - 3 }} productos más...</p>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-gray-400 text-sm mb-1">Total:</p>
                    <p class="text-orange-500 font-bold text-3xl">${{ number_format($pedidoActivo->total, 2) }}</p>
                    <a href="{{ route('cliente.pedidos.show', $pedidoActivo->id) }}" 
                       class="inline-block mt-4 px-6 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl hover:scale-105 transition">
                        Ver detalles
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>

            <!-- Barra de progreso -->
            @php
                $estados = ['pendiente', 'preparando', 'listo', 'entregado'];
                $estadoActual = array_search($pedidoActivo->estado, $estados);
                $progreso = ($estadoActual + 1) * 25;
            @endphp
            <div class="mt-6 pt-4 border-t border-orange-500/30">
                <div class="flex justify-between text-xs text-gray-400 mb-2">
                    <span class="{{ $estadoActual >= 0 ? 'text-orange-500' : '' }}">📥 Recibido</span>
                    <span class="{{ $estadoActual >= 1 ? 'text-orange-500' : '' }}">👨‍🍳 Preparando</span>
                    <span class="{{ $estadoActual >= 2 ? 'text-orange-500' : '' }}">✅ Listo</span>
                    <span class="{{ $estadoActual >= 3 ? 'text-orange-500' : '' }}">🏁 Entregado</span>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-3">
                    <div class="bg-gradient-to-r from-orange-500 to-pink-500 h-3 rounded-full transition-all duration-1000" 
                         style="width: {{ $progreso }}%"></div>
                </div>
            </div>
        </div>
        @else
        <!-- Mensaje cuando no hay pedido activo -->
        <div class="glass-card p-8 mb-8 text-center animate-slide-up delay-1">
            <div class="text-7xl mb-4 opacity-30">🍽️</div>
            <h3 class="text-xl font-bold text-white mb-2">No tienes pedidos activos</h3>
            <p class="text-gray-400 mb-6">¿Listo para ordenar? Explora nuestro menú</p>
            <a href="{{ route('menu') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                Ver menú
            </a>
        </div>
        @endif

        <!-- Acciones rápidas -->
        <h2 class="text-2xl font-bold text-white mb-6 animate-slide-up delay-2">Acciones rápidas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="{{ route('menu') }}" class="action-card group animate-slide-up delay-2">
                <div class="text-7xl mb-4 group-hover:rotate-12 transition-transform duration-300">🍽️</div>
                <h3 class="text-2xl font-bold text-white mb-2">Ver Menú</h3>
                <p class="text-gray-400">Explora nuestros platillos</p>
                <div class="mt-4 text-orange-500 group-hover:translate-x-2 transition-transform">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
            
            <a href="{{ route('cliente.pedidos') }}" class="action-card group animate-slide-up delay-2">
                <div class="text-7xl mb-4 group-hover:scale-110 transition-transform duration-300">📋</div>
                <h3 class="text-2xl font-bold text-white mb-2">Mis Pedidos</h3>
                <p class="text-gray-400">Historial de compras</p>
                <div class="mt-4 text-orange-500 group-hover:translate-x-2 transition-transform">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
            
            <a href="{{ route('cliente.perfil') }}" class="action-card group animate-slide-up delay-2">
                <div class="text-7xl mb-4 group-hover:scale-110 transition-transform duration-300">👤</div>
                <h3 class="text-2xl font-bold text-white mb-2">Mi Perfil</h3>
                <p class="text-gray-400">Actualizar información</p>
                <div class="mt-4 text-orange-500 group-hover:translate-x-2 transition-transform">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
        </div>

        <!-- Últimos pedidos -->
        <h2 class="text-2xl font-bold text-white mb-6 animate-slide-up delay-3">Últimos pedidos</h2>
        
        @if($pedidosRecientes && $pedidosRecientes->count() > 0)
        <div class="glass-card overflow-hidden animate-slide-up delay-3">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Pedido</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($pedidosRecientes as $pedido)
                        <tr class="hover:bg-gray-700/30 transition">
                            <td class="px-6 py-4">
                                <span class="text-white font-mono font-bold">#{{ $pedido->folio }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-300">{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-orange-500 font-bold">${{ number_format($pedido->total, 2) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="badge-estado 
                                    {{ $pedido->estado == 'pendiente' ? 'badge-pendiente' : 
                                       ($pedido->estado == 'preparando' ? 'badge-preparando' : 
                                       ($pedido->estado == 'listo' ? 'badge-listo' : 
                                       ($pedido->estado == 'entregado' ? 'badge-entregado' : 'badge-cancelado'))) }}">
                                    {{ ucfirst($pedido->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('cliente.pedidos.show', $pedido->id) }}" 
                                   class="text-orange-500 hover:text-orange-400 flex items-center gap-1">
                                    Ver <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="empty-state animate-slide-up delay-3">
            <div class="text-8xl mb-6 opacity-30">📦</div>
            <h3 class="text-2xl font-bold text-white mb-3">No tienes pedidos aún</h3>
            <p class="text-gray-400 text-lg mb-6">Explora nuestro menú y haz tu primer pedido</p>
            <a href="{{ route('menu') }}" class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                Ver menú
            </a>
        </div>
        @endif
    </div>
</div>

<style>
    .glass-effect {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection