@extends('layouts.empleado')

@section('title', 'Detalle de Comanda')

@section('content')
<style>
    .status-badge {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .status-pendiente {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .status-preparando {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .status-listo {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-entregado {
        background: rgba(139, 92, 246, 0.15);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }
    
    .producto-item {
        transition: all 0.2s ease;
        border-radius: 16px;
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,140,0,0.1);
    }
    
    .producto-item:hover {
        background: rgba(31, 41, 55, 0.8);
        border-color: rgba(255,140,0,0.3);
        transform: translateX(5px);
    }
    
    .info-card {
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(5px);
        border-radius: 20px;
        border: 1px solid rgba(255,140,0,0.2);
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('empleado.comandas.index') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver a comandas
        </a>

        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 rounded-2xl p-8 border border-orange-500/20 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Comanda <span class="text-gradient">#{{ $pedido->folio }}</span>
                    </h1>
                    <p class="text-gray-400">
                        <i class="far fa-clock mr-2"></i> {{ $pedido->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div class="flex gap-3">
                    <span class="status-badge 
                        {{ $pedido->estado == 'pendiente' ? 'status-pendiente' : 
                           ($pedido->estado == 'preparando' ? 'status-preparando' : 
                           ($pedido->estado == 'listo' ? 'status-listo' : 'status-entregado')) }}">
                        <i class="fas 
                            {{ $pedido->estado == 'pendiente' ? 'fa-clock' : 
                               ($pedido->estado == 'preparando' ? 'fa-fire' : 
                               ($pedido->estado == 'listo' ? 'fa-check-circle' : 'fa-check-double')) }}"></i>
                        {{ ucfirst($pedido->estado) }}
                    </span>
                    <a href="{{ route('empleado.comandas.edit', $pedido->id) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-edit mr-2"></i>Editar
                    </a>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Columna izquierda: Productos -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Lista de productos -->
                <div class="info-card p-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <i class="fas fa-utensils text-orange-500"></i>
                        Productos ({{ $pedido->detalles->count() }})
                    </h2>
                    
                    <div class="space-y-4">
                        @foreach($pedido->detalles as $detalle)
                        <div class="producto-item p-4 flex items-center gap-4">
                            <img src="{{ $detalle->producto->imagen_principal ?? 'https://via.placeholder.com/60x60' }}" 
                                 class="w-16 h-16 object-cover rounded-xl">
                            <div class="flex-1">
                                <h3 class="text-white font-bold">{{ $detalle->producto->nombre }}</h3>
                                <p class="text-gray-400 text-sm">Cantidad: {{ $detalle->cantidad }}</p>
                                @if($detalle->notas)
                                <p class="text-gray-500 text-xs mt-1">
                                    <i class="fas fa-comment mr-1"></i> {{ $detalle->notas }}
                                </p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-orange-500 font-bold text-xl">${{ number_format($detalle->subtotal, 2) }}</p>
                                <p class="text-gray-500 text-xs">${{ number_format($detalle->precio_unitario, 2) }} c/u</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Historial de estados (opcional) -->
                <div class="info-card p-6">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-history text-orange-500"></i>
                        Historial del pedido
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center text-green-500">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <p class="text-white font-bold">Pedido recibido</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        @if($pedido->estado != 'pendiente')
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-full flex items-center justify-center text-blue-500">
                                <i class="fas fa-fire"></i>
                            </div>
                            <div>
                                <p class="text-white font-bold">En preparación</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if(in_array($pedido->estado, ['listo', 'entregado']))
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center text-green-500">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <p class="text-white font-bold">Listo para servir</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($pedido->estado == 'entregado')
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-purple-500/20 rounded-full flex items-center justify-center text-purple-500">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <div>
                                <p class="text-white font-bold">Entregado</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->fecha_entrega ? \Carbon\Carbon::parse($pedido->fecha_entrega)->format('d/m/Y H:i') : $pedido->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Columna derecha: Información del pedido -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Resumen -->
                <div class="info-card p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-receipt text-orange-500"></i>
                        Resumen
                    </h2>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal</span>
                            <span class="text-white">${{ number_format($pedido->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>IVA (16%)</span>
                            <span class="text-white">${{ number_format($pedido->impuesto, 2) }}</span>
                        </div>
                        <div class="border-t border-gray-700 pt-3">
                            <div class="flex justify-between text-lg">
                                <span class="text-white font-bold">Total</span>
                                <span class="text-orange-500 font-bold text-2xl">${{ number_format($pedido->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Información del cliente y mesa -->
                    <div class="space-y-4 pt-4 border-t border-gray-700">
                        <div>
                            <p class="text-gray-400 text-sm">Cliente</p>
                            <p class="text-white font-medium">{{ $pedido->user->name }}</p>
                        </div>
                        
                        @if($pedido->mesa)
                        <div>
                            <p class="text-gray-400 text-sm">Mesa</p>
                            <p class="text-white font-medium">{{ $pedido->mesa->codigo }} (Cap. {{ $pedido->mesa->capacidad }})</p>
                        </div>
                        @endif
                        
                        <div>
                            <p class="text-gray-400 text-sm">Tipo de pedido</p>
                            <p class="text-white font-medium">{{ ucfirst($pedido->tipo) }}</p>
                        </div>
                        
                        @if($pedido->direccion_entrega)
                        <div>
                            <p class="text-gray-400 text-sm">Dirección de entrega</p>
                            <p class="text-white font-medium">{{ $pedido->direccion_entrega }}</p>
                        </div>
                        @endif
                        
                        @if($pedido->notas)
                        <div>
                            <p class="text-gray-400 text-sm">Notas adicionales</p>
                            <p class="text-white font-medium">{{ $pedido->notas }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Botones de acción -->
                    <div class="space-y-3 mt-6 pt-4 border-t border-gray-700">
                        <a href="{{ route('empleado.comandas.edit', $pedido->id) }}" 
                           class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fas fa-edit"></i> Editar comanda
                        </a>
                        
                        <form action="{{ route('empleado.comandas.destroy', $pedido->id) }}" method="POST" 
                              onsubmit="return confirm('¿Cancelar esta comanda?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full border border-red-500 text-red-500 hover:bg-red-500/10 font-bold py-3 rounded-xl transition">
                                Cancelar comanda
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection