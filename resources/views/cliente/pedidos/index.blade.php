@extends('layouts.app')

@section('title', 'Mis Pedidos')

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
    
    /* Tarjetas de pedidos */
    .pedido-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .pedido-card:hover {
        transform: translateY(-8px) scale(1.01);
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.4);
    }
    
    .pedido-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #ff8c00, #ff0080, transparent);
        transition: left 0.6s;
        z-index: 10;
    }
    
    .pedido-card:hover::before {
        left: 100%;
    }
    
    /* Badges de estado */
    .badge-estado {
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        backdrop-filter: blur(5px);
        border: 1px solid transparent;
        transition: all 0.3s;
    }
    
    .badge-pendiente {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border-color: rgba(245, 158, 11, 0.3);
    }
    
    .badge-pendiente:hover {
        background: rgba(245, 158, 11, 0.25);
        box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);
    }
    
    .badge-preparando {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .badge-preparando:hover {
        background: rgba(59, 130, 246, 0.25);
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
    }
    
    .badge-listo {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .badge-listo:hover {
        background: rgba(16, 185, 129, 0.25);
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
    }
    
    .badge-entregado {
        background: rgba(139, 92, 246, 0.15);
        color: #8b5cf6;
        border-color: rgba(139, 92, 246, 0.3);
    }
    
    .badge-entregado:hover {
        background: rgba(139, 92, 246, 0.25);
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
    }
    
    .badge-cancelado {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border-color: rgba(239, 68, 68, 0.3);
    }
    
    .badge-cancelado:hover {
        background: rgba(239, 68, 68, 0.25);
        box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
    }
    
    /* Botones de filtro */
    .filtro-btn {
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        cursor: pointer;
        border: none;
        font-size: 0.95rem;
        position: relative;
        overflow: hidden;
    }
    
    .filtro-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .filtro-btn:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .filtro-btn.active {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        box-shadow: 0 10px 20px -5px rgba(255,140,0,0.4);
    }
    
    .filtro-btn:not(.active) {
        background: rgba(55, 65, 81, 0.5);
        backdrop-filter: blur(5px);
        color: #9ca3af;
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .filtro-btn:not(.active):hover {
        background: rgba(55, 65, 81, 0.8);
        color: white;
        border-color: #ff8c00;
    }
    
    /* Icono de folio */
    .folio-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, rgba(255,140,0,0.2), rgba(255,0,128,0.2));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
        color: white;
        border: 1px solid rgba(255,140,0,0.3);
        transition: all 0.3s;
    }
    
    .pedido-card:hover .folio-icon {
        transform: scale(1.1) rotate(5deg);
        background: linear-gradient(135deg, rgba(255,140,0,0.3), rgba(255,0,128,0.3));
        border-color: #ff8c00;
    }
    
    /* Botón ver detalles */
    .btn-detalles {
        padding: 10px 24px;
        background: rgba(255,140,0,0.1);
        border: 1px solid rgba(255,140,0,0.3);
        border-radius: 50px;
        color: #ff8c00;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-detalles:hover {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        transform: scale(1.05);
        box-shadow: 0 10px 20px -5px rgba(255,140,0,0.4);
    }
    
    .btn-detalles:hover i {
        transform: translateX(5px);
    }
    
    /* Estado vacío */
    .empty-state {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 2px dashed rgba(255,140,0,0.3);
        border-radius: 40px;
        padding: 80px 20px;
        text-align: center;
        transition: all 0.3s;
    }
    
    .empty-state:hover {
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.3);
    }
    
    /* Paginación */
    .pagination {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-top: 40px;
    }
    
    .pagination-item {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: rgba(55, 65, 81, 0.5);
        backdrop-filter: blur(5px);
        color: #9ca3af;
        transition: all 0.3s;
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .pagination-item:hover,
    .pagination-item.active {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        transform: scale(1.1);
        box-shadow: 0 10px 20px -5px rgba(255,140,0,0.4);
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
        <a href="{{ route('cliente.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver al Dashboard
        </a>

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 animate-slide-up">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                    Mis <span class="text-gradient">Pedidos</span>
                </h1>
                <p class="text-gray-400 text-lg">Historial completo de tus compras</p>
            </div>
            
            <!-- Contador de pedidos -->
            <div class="bg-orange-500/20 px-5 py-3 rounded-xl border border-orange-500/30">
                <i class="fas fa-shopping-bag text-orange-500 mr-2"></i>
                <span class="text-white font-bold">{{ $pedidos->total() }} pedidos</span>
            </div>
        </div>

        <!-- Filtros funcionales con JavaScript -->
        <div class="flex flex-wrap gap-3 mb-8 animate-slide-up delay-1" id="filtros-container">
            <button class="filtro-btn active" data-estado="todos">
                <i class="fas fa-list-ul mr-2"></i>Todos
            </button>
            <button class="filtro-btn" data-estado="pendiente">
                <i class="fas fa-clock mr-2"></i>Pendientes
            </button>
            <button class="filtro-btn" data-estado="preparando">
                <i class="fas fa-fire mr-2"></i>Preparando
            </button>
            <button class="filtro-btn" data-estado="listo">
                <i class="fas fa-check-circle mr-2"></i>Listos
            </button>
            <button class="filtro-btn" data-estado="entregado">
                <i class="fas fa-check-double mr-2"></i>Entregados
            </button>
            <button class="filtro-btn" data-estado="cancelado">
                <i class="fas fa-times-circle mr-2"></i>Cancelados
            </button>
        </div>

        <!-- Lista de pedidos -->
        <div class="space-y-4" id="pedidos-container">
            @forelse($pedidos as $index => $pedido)
            <div class="pedido-card p-6 animate-slide-up delay-{{ ($index % 3) + 2 }}" data-estado="{{ $pedido->estado }}">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <!-- Información izquierda -->
                    <div class="flex items-center gap-4 flex-1">
                        <div class="folio-icon">
                            #{{ $pedido->id }}
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-bold text-white font-mono">{{ $pedido->folio }}</h3>
                                <span class="badge-estado 
                                    {{ $pedido->estado == 'pendiente' ? 'badge-pendiente' : 
                                       ($pedido->estado == 'preparando' ? 'badge-preparando' : 
                                       ($pedido->estado == 'listo' ? 'badge-listo' : 
                                       ($pedido->estado == 'entregado' ? 'badge-entregado' : 'badge-cancelado'))) }}">
                                    <i class="fas 
                                        {{ $pedido->estado == 'pendiente' ? 'fa-clock' : 
                                           ($pedido->estado == 'preparando' ? 'fa-fire' : 
                                           ($pedido->estado == 'listo' ? 'fa-check-circle' : 
                                           ($pedido->estado == 'entregado' ? 'fa-check-double' : 'fa-times-circle'))) }}"></i>
                                    {{ ucfirst($pedido->estado) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 text-sm">
                                <span class="text-gray-400">
                                    <i class="far fa-calendar-alt mr-1"></i> {{ $pedido->created_at->format('d/m/Y') }}
                                </span>
                                <span class="text-gray-400">
                                    <i class="far fa-clock mr-1"></i> {{ $pedido->created_at->format('H:i') }}
                                </span>
                                <span class="text-gray-400">
                                    <i class="fas fa-box mr-1"></i> {{ $pedido->detalles_count }} productos
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información derecha -->
                    <div class="flex items-center gap-6">
                        <div class="text-right">
                            <p class="text-gray-400 text-sm mb-1">Total</p>
                            <p class="text-orange-500 font-bold text-3xl">${{ number_format($pedido->total, 2) }}</p>
                        </div>
                        
                        <a href="{{ route('cliente.pedidos.show', $pedido->id) }}" 
                           class="btn-detalles">
                            Ver detalles
                            <i class="fas fa-arrow-right transition-transform"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Barra de progreso (opcional) -->
                @if(in_array($pedido->estado, ['pendiente', 'preparando', 'listo']))
                <div class="mt-4 pt-4 border-t border-gray-700">
                    <div class="flex justify-between text-xs text-gray-400 mb-2">
                        <span class="{{ $pedido->estado == 'pendiente' ? 'text-orange-500' : '' }}">Pendiente</span>
                        <span class="{{ $pedido->estado == 'preparando' ? 'text-orange-500' : '' }}">Preparando</span>
                        <span class="{{ $pedido->estado == 'listo' ? 'text-orange-500' : '' }}">Listo</span>
                        <span>Entregado</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        @php
                            $progreso = $pedido->estado == 'pendiente' ? 25 : 
                                       ($pedido->estado == 'preparando' ? 50 : 
                                       ($pedido->estado == 'listo' ? 75 : 100));
                        @endphp
                        <div class="bg-gradient-to-r from-orange-500 to-pink-500 h-2 rounded-full transition-all duration-1000" 
                             style="width: {{ $progreso }}%"></div>
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="empty-state animate-slide-up delay-2">
                <div class="text-9xl mb-8 opacity-30 animate-float">📦</div>
                <h3 class="text-3xl font-bold text-white mb-4">No tienes pedidos aún</h3>
                <p class="text-gray-400 text-xl mb-8">Explora nuestro menú y haz tu primer pedido</p>
                <a href="{{ route('menu') }}" class="inline-block px-10 py-5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold text-lg hover:scale-105 transition-all duration-300 shadow-xl">
                    <i class="fas fa-utensils mr-2"></i>
                    Ver menú
                </a>
            </div>
            @endforelse
        </div>

        <!-- Paginación personalizada -->
        @if($pedidos->hasPages())
        <div class="mt-12 animate-slide-up delay-3">
            {{ $pedidos->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Filtrado de pedidos por estado
    document.querySelectorAll('.filtro-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const estado = this.dataset.estado;
            
            // Actualizar clases activas
            document.querySelectorAll('.filtro-btn').forEach(b => {
                b.classList.remove('active');
            });
            this.classList.add('active');
            
            // Filtrar pedidos
            document.querySelectorAll('.pedido-card').forEach(card => {
                if (estado === 'todos' || card.dataset.estado === estado) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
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