@extends('layouts.app')

@section('title', 'Pedido #' . $pedido->folio)

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón volver -->
        <a href="{{ route('cliente.pedidos') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-8 transition">
            <i class="fas fa-arrow-left"></i> Volver a mis pedidos
        </a>

        <!-- Header del pedido -->
        <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 rounded-2xl p-8 border border-orange-500/20 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Pedido <span class="text-gradient">#{{ $pedido->folio }}</span>
                    </h1>
                    <p class="text-gray-400">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 text-sm font-bold rounded-full 
                        {{ $pedido->estado == 'entregado' ? 'bg-green-500/20 text-green-500' : 
                           ($pedido->estado == 'pendiente' ? 'bg-yellow-500/20 text-yellow-500' : 
                           ($pedido->estado == 'preparando' ? 'bg-blue-500/20 text-blue-500' : 
                           'bg-red-500/20 text-red-500')) }}">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Detalles del pedido -->
            <div class="md:col-span-2 space-y-6">
                <!-- Productos -->
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4">Productos</h2>
                    <div class="space-y-4">
                        @foreach($pedido->detalles as $detalle)
                        <div class="flex items-center gap-4 pb-4 {{ !$loop->last ? 'border-b border-gray-700' : '' }}">
                            <img src="{{ $detalle->producto->imagen_principal ?? 'https://via.placeholder.com/80x80' }}" 
                                 class="w-20 h-20 object-cover rounded-xl">
                            <div class="flex-1">
                                <h3 class="text-white font-bold">{{ $detalle->producto->nombre }}</h3>
                                <p class="text-gray-400 text-sm">Cantidad: {{ $detalle->cantidad }}</p>
                                @if($detalle->notas)
                                <p class="text-gray-500 text-xs mt-1">Nota: {{ $detalle->notas }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-orange-500 font-bold">${{ number_format($detalle->subtotal, 2) }}</p>
                                <p class="text-gray-500 text-xs">${{ number_format($detalle->precio_unitario, 2) }} c/u</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Información de entrega -->
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4">Información de entrega</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 text-sm">Tipo de pedido</p>
                            <p class="text-white font-medium">{{ ucfirst($pedido->tipo) }}</p>
                        </div>
                        @if($pedido->mesa)
                        <div>
                            <p class="text-gray-400 text-sm">Mesa</p>
                            <p class="text-white font-medium">{{ $pedido->mesa->codigo }}</p>
                        </div>
                        @endif
                        @if($pedido->direccion_entrega)
                        <div class="col-span-2">
                            <p class="text-gray-400 text-sm">Dirección</p>
                            <p class="text-white font-medium">{{ $pedido->direccion_entrega }}</p>
                        </div>
                        @endif
                        @if($pedido->notas)
                        <div class="col-span-2">
                            <p class="text-gray-400 text-sm">Notas</p>
                            <p class="text-white font-medium">{{ $pedido->notas }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Resumen y pago -->
            <div class="md:col-span-1">
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-4">Resumen</h2>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal</span>
                            <span class="text-white">${{ number_format($pedido->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>IVA (16%)</span>
                            <span class="text-white">${{ number_format($pedido->impuesto, 2) }}</span>
                        </div>
                        @if($pedido->descuento > 0)
                        <div class="flex justify-between text-green-500">
                            <span>Descuento</span>
                            <span>-${{ number_format($pedido->descuento, 2) }}</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-700 pt-3">
                            <div class="flex justify-between text-lg">
                                <span class="text-white font-bold">Total</span>
                                <span class="text-orange-500 font-bold text-2xl">${{ number_format($pedido->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Estado del pago -->
                    <div class="mb-6 p-4 bg-gray-700/50 rounded-xl">
                        <p class="text-gray-400 text-sm mb-2">Estado del pago</p>
                        @if($pedido->estado == 'entregado')
                            <span class="text-green-500 font-bold flex items-center gap-2">
                                <i class="fas fa-check-circle"></i> Pagado
                            </span>
                            <p class="text-gray-500 text-xs mt-2">Método: {{ ucfirst($pedido->metodo_pago ?? 'efectivo') }}</p>
                        @else
                            <div class="space-y-3">
                                <p class="text-yellow-500 font-bold flex items-center gap-2">
                                    <i class="fas fa-clock"></i> Pendiente de pago
                                </p>
                                
                                @if($pedido->estado != 'cancelado' && $pedido->estado != 'entregado')
                                <form action="{{ route('cliente.pedidos.pagar', $pedido->id) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <select name="metodo_pago" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white" required>
                                        <option value="">Seleccionar método</option>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="transferencia">Transferencia</option>
                                    </select>
                                    <button type="submit" 
                                            class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition">
                                        Pagar ahora
                                    </button>
                                </form>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Acciones -->
                    @if(in_array($pedido->estado, ['pendiente', 'preparando']))
                    <form action="{{ route('cliente.pedidos.cancelar', $pedido->id) }}" method="POST" 
                          onsubmit="return confirm('¿Cancelar este pedido?')">
                        @csrf
                        <button type="submit" class="w-full border border-red-500 text-red-500 font-bold py-3 rounded-xl hover:bg-red-500/10 transition">
                            Cancelar pedido
                        </button>
                    </form>
                    @endif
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