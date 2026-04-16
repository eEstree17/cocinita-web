@extends('layouts.empleado')

@section('title', 'Preparación en Cocina')

@section('content')
<style>
    /* Animaciones */
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.05); }
    }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-pulse {
        animation: pulse 2s ease-in-out infinite;
    }
    
    .animate-slide-right {
        animation: slideInRight 0.5s ease-out forwards;
    }
    
    .animate-slide-left {
        animation: slideInLeft 0.5s ease-out forwards;
    }
    
    .animate-slide-up {
        animation: slideInUp 0.5s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    /* Tarjetas de pedidos */
    .pedido-card {
        background: rgba(17, 24, 39, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        position: relative;
    }
    
    .pedido-card:hover {
        transform: translateY(-8px) scale(1.02);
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
    
    .producto-item {
        background: rgba(31, 41, 55, 0.5);
        border: 1px solid rgba(255,140,0,0.1);
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 8px;
        transition: all 0.2s;
    }
    
    .producto-item:hover {
        background: rgba(31, 41, 55, 0.8);
        border-color: rgba(255,140,0,0.3);
        transform: translateX(5px);
    }
    
    .producto-item.listo {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .badge-tiempo {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .badge-tiempo-normal {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
    }
    
    .badge-tiempo-urgente {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
    }
    
    .badge-tiempo-muyurgente {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        animation: pulse 2s infinite;
    }
    
    .btn-listo {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
        width: 100%;
    }
    
    .btn-listo:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
    }
    
    .btn-listo:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }
    
    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 0;
        animation: pulse 10s ease-in-out infinite;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .contador-pedidos {
        background: rgba(255,140,0,0.15);
        border: 1px solid rgba(255,140,0,0.3);
        border-radius: 50px;
        padding: 4px 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: white;
        font-weight: 600;
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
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
        <a href="{{ route('empleado.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver al Dashboard
        </a>

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 animate-slide-up">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                    Preparación en <span class="text-gradient">Cocina</span>
                </h1>
                <p class="text-gray-400 text-lg">Gestiona los pedidos en preparación</p>
            </div>
            
            <div class="contador-pedidos">
                <i class="fas fa-clock text-orange-500"></i>
                <span>{{ $pedidos->count() }} pedidos en preparación</span>
            </div>
        </div>

        @if($pedidos->isEmpty())
        <!-- Estado vacío -->
        <div class="glass-card p-16 text-center animate-slide-up delay-1">
            <div class="text-8xl mb-6 opacity-30">🍳</div>
            <h3 class="text-2xl font-bold text-white mb-3">No hay pedidos en preparación</h3>
            <p class="text-gray-400 text-lg">Los pedidos aparecerán aquí cuando los clientes realicen compras</p>
        </div>
        @else
        <!-- Grid de pedidos -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($pedidos as $index => $pedido)
            <div class="pedido-card p-6 animate-slide-up delay-{{ ($index % 3) + 1 }}">
                
                <!-- Header del pedido -->
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-white">
                            Pedido #{{ $pedido->folio }}
                        </h2>
                        <p class="text-gray-400 text-sm">
                            <i class="far fa-clock mr-1"></i> 
                            {{ $pedido->created_at->format('H:i') }} hrs
                        </p>
                        @if($pedido->mesa)
                        <p class="text-gray-500 text-xs mt-1">
                            <i class="fas fa-chair mr-1"></i> Mesa {{ $pedido->mesa->codigo }}
                        </p>
                        @endif
                    </div>
                    
                    <!-- Tiempo transcurrido - CORREGIDO -->
                    @php
                        try {
                            $creado = \Carbon\Carbon::parse($pedido->created_at);
                            $ahora = \Carbon\Carbon::now();
                            
                            // Asegurar que la fecha no sea futura
                            if ($creado->gt($ahora)) {
                                $creado = $ahora;
                            }
                            
                            $minutos = $creado->diffInMinutes($ahora);
                            $minutos = max(0, (int) $minutos); // No permitir negativos ni decimales
                            
                            if ($minutos < 60) {
                                $tiempoTexto = $minutos . ' min';
                            } else {
                                $horas = floor($minutos / 60);
                                $minsRestantes = $minutos % 60;
                                $tiempoTexto = $horas . ' h ' . $minsRestantes . ' min';
                            }
                        } catch (\Exception $e) {
                            $tiempoTexto = '0 min';
                            $minutos = 0;
                        }
                    @endphp
                    <span class="badge-tiempo 
                        {{ $minutos < 10 ? 'badge-tiempo-normal' : ($minutos < 20 ? 'badge-tiempo-urgente' : 'badge-tiempo-muyurgente') }}">
                        <i class="fas fa-hourglass-{{ $minutos < 10 ? 'half' : ($minutos < 20 ? 'start' : 'end') }}"></i>
                        {{ $tiempoTexto }}
                    </span>
                </div>

                <!-- Lista de productos -->
                <div class="space-y-2 mb-4 max-h-60 overflow-y-auto pr-2">
                    @foreach($pedido->detalles as $detalle)
                    <div class="producto-item {{ $detalle->estado == 'listo' ? 'listo' : '' }}" 
                         id="producto-{{ $detalle->id }}">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-white font-medium">{{ $detalle->cantidad }}x {{ $detalle->producto->nombre }}</span>
                                @if($detalle->notas)
                                <p class="text-gray-500 text-xs mt-1">
                                    <i class="fas fa-comment mr-1"></i> {{ $detalle->notas }}
                                </p>
                                @endif
                            </div>
                            @if($detalle->estado != 'listo')
                            <button onclick="marcarListo({{ $detalle->id }})" 
                                    class="btn-listo">
                                <i class="fas fa-check mr-1"></i> Listo
                            </button>
                            @else
                            <span class="text-green-500 text-sm">
                                <i class="fas fa-check-circle"></i> Listo
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Barra de progreso -->
                @php
                    $totalProductos = $pedido->detalles->count();
                    $productosListos = $pedido->detalles->where('estado', 'listo')->count();
                    $porcentaje = $totalProductos > 0 ? round(($productosListos / $totalProductos) * 100) : 0;
                @endphp
                <div class="mt-4">
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>Progreso</span>
                        <span>{{ $productosListos }}/{{ $totalProductos }} productos listos ({{ $porcentaje }}%)</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2.5">
                        <div class="bg-gradient-to-r from-orange-500 to-pink-500 h-2.5 rounded-full transition-all duration-500" 
                             style="width: {{ $porcentaje }}%"></div>
                    </div>
                </div>

                <!-- Estado general -->
                <div class="mt-4 pt-4 border-t border-gray-700 flex justify-between items-center">
                    <span class="text-gray-400 text-sm">Estado general:</span>
                    @if($porcentaje == 100)
                        <span class="text-green-500 font-bold flex items-center gap-1">
                            <i class="fas fa-check-circle"></i> Completado
                        </span>
                    @else
                        <span class="text-orange-500 font-bold flex items-center gap-1">
                            <i class="fas fa-fire"></i> En preparación
                        </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- Notificación toast -->
<div id="toast" class="fixed bottom-4 right-4 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform translate-x-full transition-transform duration-300">
    ✅ Producto marcado como listo
</div>

@push('scripts')
<script>
    function mostrarToast(mensaje) {
        const toast = document.getElementById('toast');
        toast.innerHTML = '✅ ' + mensaje;
        toast.classList.remove('translate-x-full');
        
        setTimeout(() => {
            toast.classList.add('translate-x-full');
        }, 3000);
    }

    function marcarListo(detalleId) {
        const boton = event.target.closest('button');
        if (boton) {
            boton.disabled = true;
            boton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Procesando...';
        }
        
        fetch(`/empleado/preparacion/${detalleId}/listo`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Actualizar la UI
                const producto = document.getElementById(`producto-${detalleId}`);
                producto.classList.add('listo');
                const botonProducto = producto.querySelector('button');
                if (botonProducto) {
                    botonProducto.outerHTML = '<span class="text-green-500 text-sm"><i class="fas fa-check-circle"></i> Listo</span>';
                }
                
                mostrarToast('Producto marcado como listo');
                
                // Recargar después de 1.5 segundos para actualizar progreso
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                mostrarToast(data.message || 'Error al marcar producto');
                if (boton) {
                    boton.disabled = false;
                    boton.innerHTML = '<i class="fas fa-check mr-1"></i> Listo';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarToast('Error de conexión. Intenta de nuevo.');
            if (boton) {
                boton.disabled = false;
                boton.innerHTML = '<i class="fas fa-check mr-1"></i> Listo';
            }
        });
    }
</script>
@endpush
@endsection