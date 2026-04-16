@extends('layouts.empleado')

@section('title', 'Panel de Empleado')

@section('content')
<style>
    /* Animaciones personalizadas */
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(2deg); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(255,140,0,0.2); }
        50% { box-shadow: 0 0 40px rgba(255,140,0,0.5); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes backgroundMove {
        0% { background-position: 0% 0%; }
        50% { background-position: 100% 100%; }
        100% { background-position: 0% 0%; }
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
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    .delay-4 { animation-delay: 0.4s; opacity: 0; }
    
    /* Fondo de comida animado */
    .food-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        opacity: 0.1;
        background-image: url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        animation: backgroundMove 30s ease-in-out infinite alternate;
    }
    
    .food-background::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 100%);
    }
    
    /* Tarjetas de stats */
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.3);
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
    
    /* Tarjetas de mesas */
    .mesa-card {
        transition: all 0.3s ease;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .mesa-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.4);
    }
    
    .mesa-card-libre {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .mesa-card-ocupada {
        background: rgba(245, 158, 11, 0.15);
        border-color: rgba(245, 158, 11, 0.3);
    }
    
    .mesa-card-reservada {
        background: rgba(59, 130, 246, 0.15);
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .mesa-numero {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
    }
    
    .mesa-estado {
        font-size: 0.9rem;
        padding: 4px 12px;
        border-radius: 50px;
        display: inline-block;
        margin-top: 8px;
    }
    
    .estado-libre {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
    }
    
    .estado-ocupada {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
    }
    
    .estado-reservada {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }
    
    /* Botón de acción rápida */
    .action-card {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 28px;
        overflow: hidden;
        position: relative;
    }
    
    .action-card:hover {
        transform: translateY(-10px) scale(1.02);
    }
    
    .action-card-gestion {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
    }
    
    .action-card-comanda {
        background: rgba(31, 41, 55, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.3);
    }
    
    /* Notificaciones */
    .notificacion-item {
        transition: all 0.2s;
        border-radius: 16px;
        padding: 15px;
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .notificacion-item:hover {
        background: rgba(31, 41, 55, 0.8);
        transform: translateX(5px);
    }
    
    /* Gradientes */
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .glass-effect {
        backdrop-filter: blur(12px);
        background: rgba(17, 24, 39, 0.7);
        border: 1px solid rgba(255,140,0,0.2);
    }
</style>

<!-- Fondo animado de comida -->
<div class="food-background"></div>

<div class="relative z-10 min-h-screen pt-20 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- HEADER CON BIENVENIDA -->
        <div class="mb-10 animate-slide-up">
            <div class="glass-effect rounded-3xl p-8 border border-orange-500/30">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-2xl animate-pulse-glow">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-3xl md:text-4xl font-bold text-white">
                                ¡Bienvenido, <span class="text-gradient">{{ Auth::user()->name }}</span>!
                            </h1>
                            <p class="text-gray-400 text-lg">{{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</p>
                            <p class="text-gray-500 text-sm mt-1">Panel de Empleado - Gestión de mesas y pedidos</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <div class="bg-orange-500/20 px-4 py-2 rounded-xl border border-orange-500/30">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                            <span class="text-white">{{ now()->format('H:i') }} hrs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATS CARDS CON DATOS REALES -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Mesas Ocupadas -->
            <div class="stat-card stat-card-accent p-6 animate-slide-up delay-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium mb-1">Mesas Ocupadas</p>
                        <p class="text-4xl font-bold text-white">{{ $mesasOcupadas ?? 0 }}<span class="text-lg text-orange-200 ml-1">/{{ $totalMesas ?? 12 }}</span></p>
                        @php
                            $porcentaje = $totalMesas > 0 ? round(($mesasOcupadas / $totalMesas) * 100) : 0;
                        @endphp
                        <p class="text-orange-200 text-xs mt-2">{{ $porcentaje }}% de ocupación</p>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl backdrop-blur-sm animate-float">
                        🪑
                    </div>
                </div>
                <div class="mt-4 w-full bg-white/20 rounded-full h-1.5">
                    <div class="bg-white h-1.5 rounded-full" style="width: {{ $porcentaje }}%"></div>
                </div>
            </div>
            
            <!-- Pedidos Pendientes -->
            <div class="stat-card glass-effect p-6 animate-slide-up delay-2">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Pedidos Pendientes</p>
                        <p class="text-4xl font-bold text-white">{{ $pedidosPendientes ?? 0 }}</p>
                        @if(($pedidosPendientes ?? 0) > 0)
                        <p class="text-yellow-500 text-xs mt-2 flex items-center gap-1">
                            <i class="fas fa-clock"></i> Requieren atención
                        </p>
                        @else
                        <p class="text-green-500 text-xs mt-2">✓ Todo al día</p>
                        @endif
                    </div>
                    <div class="w-14 h-14 bg-yellow-500/20 rounded-2xl flex items-center justify-center text-yellow-500 text-3xl">
                        ⏳
                    </div>
                </div>
            </div>
            
            <!-- En Preparación -->
            <div class="stat-card glass-effect p-6 animate-slide-up delay-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">En Preparación</p>
                        <p class="text-4xl font-bold text-white">{{ $enPreparacion ?? 0 }}</p>
                        <p class="text-blue-500 text-xs mt-2">👨‍🍳 En cocina</p>
                    </div>
                    <div class="w-14 h-14 bg-blue-500/20 rounded-2xl flex items-center justify-center text-blue-500 text-3xl">
                        🍳
                    </div>
                </div>
            </div>
            
            <!-- Listos para servir -->
            <div class="stat-card glass-effect p-6 animate-slide-up delay-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Listos para servir</p>
                        <p class="text-4xl font-bold text-white">{{ $listos ?? 0 }}</p>
                        <p class="text-green-500 text-xs mt-2">✅ Entregar ahora</p>
                    </div>
                    <div class="w-14 h-14 bg-green-500/20 rounded-2xl flex items-center justify-center text-green-500 text-3xl">
                        🍽️
                    </div>
                </div>
            </div>
        </div>

        <!-- MAPA DE MESAS INTERACTIVO (CON DATOS REALES) -->
        <div class="glass-effect rounded-3xl p-8 border border-orange-500/30 mb-10 animate-slide-up delay-1">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-utensils text-orange-500"></i>
                        Estado de Mesas en Tiempo Real
                    </h2>
                    <p class="text-gray-400 text-sm mt-1">Visualiza y gestiona el estado de cada mesa</p>
                </div>
                <a href="{{ route('empleado.mesas') }}" class="px-5 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl hover:scale-105 transition flex items-center gap-2">
                    <span>Gestión completa</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                @forelse($mesas ?? [] as $mesa)
                <div class="mesa-card {{ $mesa->estado == 'libre' ? 'mesa-card-libre' : ($mesa->estado == 'ocupada' ? 'mesa-card-ocupada' : 'mesa-card-reservada') }}"
                     onclick="window.location.href='{{ route('empleado.mesas') }}'">
                    <div class="mesa-numero text-white">{{ $mesa->codigo }}</div>
                    <div class="text-3xl my-2">
                        @if($mesa->estado == 'libre')
                            🟢
                        @elseif($mesa->estado == 'ocupada')
                            🟠
                        @else
                            🔵
                        @endif
                    </div>
                    <div class="text-gray-300 text-sm">Cap. {{ $mesa->capacidad }} pers.</div>
                    <div class="mesa-estado {{ $mesa->estado == 'libre' ? 'estado-libre' : ($mesa->estado == 'ocupada' ? 'estado-ocupada' : 'estado-reservada') }}">
                        {{ ucfirst($mesa->estado) }}
                    </div>
                </div>
                @empty
                    <!-- Si no hay mesas, mostrar mensaje -->
                    <div class="col-span-full text-center py-8">
                        <p class="text-gray-400">No hay mesas configuradas</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- PEDIDOS RECIENTES Y ACCIONES RÁPIDAS -->
        <div class="grid lg:grid-cols-3 gap-6 mb-10">
            <!-- Lista de pedidos recientes -->
            <div class="lg:col-span-2 glass-effect rounded-3xl p-6 border border-orange-500/30 animate-slide-up delay-2">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-clipboard-list text-orange-500"></i>
                        Pedidos Recientes
                    </h2>
                    <a href="{{ route('empleado.comandas.index') }}" class="text-orange-500 hover:text-orange-400 text-sm flex items-center gap-1">
                        Ver todos <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="space-y-3">
                    @forelse($pedidosRecientes ?? [] as $pedido)
                    <div class="notificacion-item flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm
                                {{ $pedido->estado == 'pendiente' ? 'bg-yellow-500' : 
                                   ($pedido->estado == 'preparando' ? 'bg-blue-500' : 
                                   ($pedido->estado == 'listo' ? 'bg-green-500' : 'bg-gray-500')) }}">
                                #{{ $pedido->id }}
                            </div>
                            <div>
                                <h4 class="text-white font-medium">Mesa {{ $pedido->mesa->codigo ?? 'N/A' }}</h4>
                                <p class="text-gray-400 text-xs">{{ $pedido->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-orange-500 font-bold">${{ number_format($pedido->total, 2) }}</span>
                            <span class="px-3 py-1 text-xs rounded-full
                                {{ $pedido->estado == 'pendiente' ? 'bg-yellow-500/20 text-yellow-500' : 
                                   ($pedido->estado == 'preparando' ? 'bg-blue-500/20 text-blue-500' : 
                                   ($pedido->estado == 'listo' ? 'bg-green-500/20 text-green-500' : 'bg-gray-500/20 text-gray-500')) }}">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                            <a href="{{ route('empleado.comandas.show', $pedido->id) }}" class="text-orange-500 hover:text-orange-400">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <div class="text-5xl mb-4 opacity-30">📋</div>
                        <p class="text-gray-400">No hay pedidos recientes</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Acciones rápidas -->
            <div class="glass-effect rounded-3xl p-6 border border-orange-500/30 animate-slide-up delay-3">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fas fa-bolt text-orange-500"></i>
                    Acciones Rápidas
                </h2>
                
                <div class="space-y-4">
                    <a href="{{ route('empleado.comandas.create') }}" class="action-card action-card-comanda p-5 flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl group-hover:scale-110 transition">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg">Nueva Comanda</h3>
                            <p class="text-gray-400 text-sm">Tomar pedido a cliente</p>
                        </div>
                        <i class="fas fa-arrow-right text-orange-500 ml-auto group-hover:translate-x-2 transition"></i>
                    </a>
                    
                    <a href="{{ route('empleado.mesas') }}" class="action-card action-card-comanda p-5 flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl group-hover:scale-110 transition">
                            <i class="fas fa-chair"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg">Gestionar Mesas</h3>
                            <p class="text-gray-400 text-sm">Ocupar / Liberar mesas</p>
                        </div>
                        <i class="fas fa-arrow-right text-orange-500 ml-auto group-hover:translate-x-2 transition"></i>
                    </a>
                    
                    <a href="{{ route('empleado.preparacion') }}" class="action-card action-card-comanda p-5 flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl group-hover:scale-110 transition">
                            <i class="fas fa-kitchen-set"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg">Vista Cocina</h3>
                            <p class="text-gray-400 text-sm">Ver pedidos en preparación</p>
                        </div>
                        <i class="fas fa-arrow-right text-orange-500 ml-auto group-hover:translate-x-2 transition"></i>
                    </a>
                </div>
                
                <!-- Notificación de turno -->
                <div class="mt-6 pt-4 border-t border-gray-700">
                    <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 rounded-xl p-4">
                        <p class="text-gray-400 text-sm flex items-center gap-2">
                            <i class="fas fa-info-circle text-orange-500"></i>
                            Tu turno inició a las {{ now()->format('H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- NOTIFICACIONES Y ALERTAS (si hay) -->
        @if(($listos ?? 0) > 0 || ($pedidosPendientes ?? 0) > 0)
        <div class="grid md:grid-cols-2 gap-6 animate-slide-up delay-4">
            @if(($listos ?? 0) > 0)
            <div class="bg-green-500/10 backdrop-blur-md border border-green-500/30 rounded-2xl p-5 flex items-center gap-4">
                <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center text-green-500 text-2xl">
                    ✅
                </div>
                <div class="flex-1">
                    <p class="text-white font-bold text-lg">{{ $listos }} pedido(s) listo(s) para servir</p>
                    <p class="text-gray-400 text-sm">Entregar lo antes posible</p>
                </div>
                <a href="{{ route('empleado.comandas.index', ['estado' => 'listo']) }}" class="px-4 py-2 bg-green-500/20 text-green-500 rounded-xl hover:bg-green-500/30 transition">
                    Ver
                </a>
            </div>
            @endif
            
            @if(($pedidosPendientes ?? 0) > 0)
            <div class="bg-yellow-500/10 backdrop-blur-md border border-yellow-500/30 rounded-2xl p-5 flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-500/20 rounded-full flex items-center justify-center text-yellow-500 text-2xl">
                    ⏳
                </div>
                <div class="flex-1">
                    <p class="text-white font-bold text-lg">{{ $pedidosPendientes }} pedido(s) pendiente(s)</p>
                    <p class="text-gray-400 text-sm">Requieren atención</p>
                </div>
                <a href="{{ route('empleado.comandas.index', ['estado' => 'pendiente']) }}" class="px-4 py-2 bg-yellow-500/20 text-yellow-500 rounded-xl hover:bg-yellow-500/30 transition">
                    Ver
                </a>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Script para actualizar datos en tiempo real (opcional) -->
@push('scripts')
<script>
    // Actualizar cada 30 segundos
    setInterval(function() {
        location.reload();
    }, 30000); // 30 segundos
</script>
@endpush
@endsection