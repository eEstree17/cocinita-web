@extends('layouts.app')

@section('title', 'Mi Carrito de Compras')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-4xl font-bold text-white mb-8">
            Mi <span class="text-gradient">Carrito</span>
        </h1>

        @if(!isset($carrito) || $carrito->items->isEmpty())
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-16 text-center border border-gray-700">
                <div class="text-8xl mb-6 opacity-30">🛒</div>
                <h2 class="text-2xl font-bold text-white mb-4">Tu carrito está vacío</h2>
                <p class="text-gray-400 mb-8">¿Listo para ordenar? Explora nuestro menú</p>
                <a href="{{ route('menu') }}" 
                   class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-bold hover:scale-105 transition">
                    Ver menú
                </a>
            </div>
        @else
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Items del carrito -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($carrito->items as $item)
                    <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 flex items-center gap-6" id="item-{{ $item->id }}">
                        <img src="{{ $item->producto->imagen_principal ?? 'https://via.placeholder.com/100x100' }}" 
                             class="w-24 h-24 object-cover rounded-xl">
                        
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-white">{{ $item->producto->nombre }}</h3>
                            <p class="text-gray-400 text-sm mb-2">${{ number_format($item->producto->precio, 2) }} c/u</p>
                            
                            <div class="flex items-center gap-4">
                                <button onclick="actualizarCantidad({{ $item->id }}, -1)" 
                                        class="w-8 h-8 bg-gray-700 rounded-full text-white hover:bg-orange-500 transition flex items-center justify-center">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="text-white font-bold cantidad">{{ $item->cantidad }}</span>
                                <button onclick="actualizarCantidad({{ $item->id }}, 1)" 
                                        class="w-8 h-8 bg-gray-700 rounded-full text-white hover:bg-orange-500 transition flex items-center justify-center">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-right">
                            <p class="text-xl font-bold text-orange-500 item-subtotal">${{ number_format($item->subtotal, 2) }}</p>
                            <button onclick="eliminarItem({{ $item->id }})" class="text-sm text-red-500 hover:text-red-400 mt-2">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Resumen y checkout -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 sticky top-24">
                        <h2 class="text-xl font-bold text-white mb-6">Resumen del pedido</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-400">
                                <span>Subtotal</span>
                                <span class="text-white" id="subtotal">${{ number_format($carrito->total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>IVA (16%)</span>
                                <span class="text-white" id="impuesto">${{ number_format($carrito->total * 0.16, 2) }}</span>
                            </div>
                            <div class="border-t border-gray-700 pt-3">
                                <div class="flex justify-between text-lg">
                                    <span class="text-white font-bold">Total</span>
                                    <span class="text-orange-500 font-bold text-2xl" id="total">${{ number_format($carrito->total * 1.16, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <form action="{{ route('cliente.carrito.checkout') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="block text-gray-400 mb-2">Tipo de pedido</label>
                                <select name="tipo" id="tipo_pedido" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white" required>
                                    <option value="local">Comer aquí</option>
                                    <option value="para_llevar">Para llevar</option>
                                    <option value="domicilio">A domicilio</option>
                                </select>
                            </div>
                            
                            <div id="direccion_field" class="mb-4 hidden">
                                <label class="block text-gray-400 mb-2">Dirección de entrega</label>
                                <textarea name="direccion_entrega" rows="2" 
                                          class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white"
                                          placeholder="Calle, número, colonia..."></textarea>
                            </div>
                            
                            <div class="mb-6">
                                <label class="block text-gray-400 mb-2">Notas adicionales</label>
                                <textarea name="notas" rows="2" 
                                          class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white"
                                          placeholder="Ej: Sin cebolla, bien cocido..."></textarea>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-4 rounded-xl hover:scale-105 transition-all duration-300 shadow-lg shadow-orange-500/30">
                                Confirmar pedido
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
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

@push('scripts')
<script>
    document.getElementById('tipo_pedido').addEventListener('change', function() {
        document.getElementById('direccion_field').classList.toggle('hidden', this.value !== 'domicilio');
    });

    function actualizarCantidad(itemId, cambio) {
        const itemDiv = document.getElementById(`item-${itemId}`);
        const cantidadSpan = itemDiv.querySelector('.cantidad');
        const nuevaCantidad = parseInt(cantidadSpan.textContent) + cambio;
        
        if (nuevaCantidad < 1) return;
        
        fetch(`/cliente/carrito/actualizar/${itemId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ cantidad: nuevaCantidad })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                cantidadSpan.textContent = nuevaCantidad;
                itemDiv.querySelector('.item-subtotal').textContent = data.subtotal;
                document.getElementById('subtotal').textContent = data.total;
                const totalNum = parseFloat(data.total.replace('$', '').replace(',', ''));
                document.getElementById('impuesto').textContent = '$' + (totalNum * 0.16).toFixed(2);
                document.getElementById('total').textContent = '$' + (totalNum * 1.16).toFixed(2);
            }
        });
    }

    function eliminarItem(itemId) {
        if (!confirm('¿Eliminar producto del carrito?')) return;
        
        fetch(`/cliente/carrito/eliminar/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById(`item-${itemId}`).remove();
                if (document.querySelectorAll('[id^="item-"]').length === 0) {
                    location.reload();
                }
            }
        });
    }
</script>
@endpush
@endsection