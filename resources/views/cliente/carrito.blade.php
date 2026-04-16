@extends('layouts.app')

@section('title', 'Mi Carrito de Compras')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-4xl font-bold text-white mb-8">
            Mi <span class="text-gradient">Carrito</span>
        </h1>

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-500 flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-xl"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl text-green-500 flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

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
                <div class="lg:col-span-2 space-y-4" id="cart-items-container">
                    @foreach($carrito->items as $item)
                    <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 flex items-center gap-6 cart-item" 
                         id="item-{{ $item->id }}"
                         data-item-id="{{ $item->id }}"
                         data-producto-id="{{ $item->producto_id }}"
                         data-precio="{{ $item->producto->precio }}">
                        
                        <img src="{{ $item->producto->imagen_principal ?? 'https://via.placeholder.com/100x100' }}" 
                             class="w-24 h-24 object-cover rounded-xl">
                        
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-white">{{ $item->producto->nombre }}</h3>
                            <p class="text-gray-400 text-sm mb-2">${{ number_format($item->producto->precio, 2) }} c/u</p>
                            <p class="text-xs text-gray-500 mb-2">Stock disponible: <span class="stock-disponible">{{ $item->producto->stock }}</span> unidades</p>
                            
                            <div class="flex items-center gap-4">
                                <button onclick="actualizarCantidad({{ $item->id }}, -1, this)" 
                                        class="btn-cantidad w-8 h-8 bg-gray-700 rounded-full text-white hover:bg-orange-500 transition flex items-center justify-center">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="text-white font-bold cantidad" data-cantidad="{{ $item->cantidad }}">{{ $item->cantidad }}</span>
                                <button onclick="actualizarCantidad({{ $item->id }}, 1, this)" 
                                        class="btn-cantidad w-8 h-8 bg-gray-700 rounded-full text-white hover:bg-orange-500 transition flex items-center justify-center">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            
                            <div class="stock-warning text-xs text-red-400 mt-2 hidden">
                                <i class="fas fa-exclamation-triangle"></i> No puedes agregar más (stock máximo: <span class="max-stock"></span>)
                            </div>
                        </div>
                        
                        <div class="text-right">
                            <p class="text-xl font-bold text-orange-500 item-subtotal" data-subtotal="{{ $item->subtotal }}">
                                ${{ number_format($item->subtotal, 2) }}
                            </p>
                            <button onclick="eliminarItem({{ $item->id }}, this)" class="text-sm text-red-500 hover:text-red-400 mt-2">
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
                        
                        <form action="{{ route('cliente.carrito.checkout') }}" method="POST" id="checkoutForm">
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
                                <textarea name="direccion_entrega" rows="2" disabled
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
                                    id="btnConfirmar"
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

<!-- MODAL DE ÉXITO AL CONFIRMAR PEDIDO -->
<div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm hidden transition-all duration-300">
    <div class="bg-gradient-to-b from-gray-800 to-gray-900 rounded-2xl p-8 max-w-md w-full mx-4 text-center border border-green-500/30 shadow-2xl transform scale-95 transition-all duration-300">
        <div class="w-20 h-20 mx-auto mb-4 bg-green-500 rounded-full flex items-center justify-center animate-bounce">
            <i class="fas fa-check text-white text-3xl"></i>
        </div>
        
        <h3 class="text-2xl font-bold text-white mb-2">¡Pedido Confirmado!</h3>
        <p class="text-gray-400 mb-4">Tu pedido ha sido registrado exitosamente</p>
        
        <div class="bg-gray-700/50 rounded-xl p-4 mb-6 text-left">
            <p class="text-gray-300 text-sm mb-2"><strong class="text-orange-500">Número de pedido:</strong> <span id="pedidoNumero">---</span></p>
            <p class="text-gray-300 text-sm mb-2"><strong class="text-orange-500">Total:</strong> <span id="pedidoTotal">$0.00</span></p>
            <p class="text-gray-300 text-sm"><strong class="text-orange-500">Tipo:</strong> <span id="pedidoTipo">---</span></p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('cliente.pedidos') }}" 
               class="flex-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition text-center">
                Ver mis pedidos
            </a>
            <button onclick="cerrarModalYRecargar()" 
                    class="flex-1 bg-gray-700 text-white font-bold py-3 rounded-xl hover:bg-gray-600 transition">
                Seguir comprando
            </button>
        </div>
        
        <button onclick="cerrarModalYRecargar()" class="absolute top-4 right-4 text-gray-500 hover:text-white">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>
</div>

<!-- MODAL DE ERROR -->
<div id="errorModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm hidden transition-all duration-300">
    <div class="bg-gradient-to-b from-gray-800 to-gray-900 rounded-2xl p-8 max-w-md w-full mx-4 text-center border border-red-500/30">
        <div class="w-20 h-20 mx-auto mb-4 bg-red-500 rounded-full flex items-center justify-center">
            <i class="fas fa-times text-white text-3xl"></i>
        </div>
        
        <h3 class="text-2xl font-bold text-white mb-2">Error al procesar</h3>
        <p class="text-gray-400 mb-6" id="errorMensaje">Ocurrió un error al procesar tu pedido. Por favor, intenta de nuevo.</p>
        
        <button onclick="cerrarModalError()" 
                class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition">
            Intentar de nuevo
        </button>
    </div>
</div>

<!-- TOAST DE ÉXITO FLOTANTE -->
<div id="successToast" class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform translate-x-full transition-all duration-500">
    <i class="fas fa-check-circle mr-2"></i>
    <span id="toastMessage">Pedido confirmado con éxito</span>
</div>

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .btn-cantidad {
        transition: all 0.2s ease;
    }
    
    .btn-cantidad:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }
    
    .btn-loading {
        position: relative;
        pointer-events: none;
        opacity: 0.7;
    }
    
    .btn-loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
        margin-left: 10px;
    }
    
    .btn-deleting {
        opacity: 0.5;
        pointer-events: none;
    }
    
    .btn-deleting i {
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .item-removing {
        animation: slideOut 0.3s ease forwards;
    }
    
    @keyframes slideOut {
        0% { opacity: 1; transform: translateX(0); }
        100% { opacity: 0; transform: translateX(-100%); display: none; }
    }
</style>

@push('scripts')
<script>
    let isLoading = false;
    
    document.getElementById('tipo_pedido')?.addEventListener('change', function() {
    const direccionField = document.getElementById('direccion_field');
    const direccionTextarea = document.querySelector('textarea[name="direccion_entrega"]');
    
    if (this.value === 'domicilio') {
        direccionField.classList.remove('hidden');
        direccionTextarea.disabled = false;
    } else {
        direccionField.classList.add('hidden');
        direccionTextarea.disabled = true; // No se envía al servidor
    }
});

    // Función para actualizar cantidad con AJAX
    window.actualizarCantidad = function(itemId, cambio, buttonElement) {
        if (isLoading) return;
        
        const itemDiv = document.getElementById(`item-${itemId}`);
        if (!itemDiv) return;
        
        const cantidadSpan = itemDiv.querySelector('.cantidad');
        const botones = itemDiv.querySelectorAll('.btn-cantidad');
        const stockDisponible = parseInt(itemDiv.querySelector('.stock-disponible')?.textContent || '0');
        const cantidadActual = parseInt(cantidadSpan.textContent);
        const nuevaCantidad = cantidadActual + cambio;
        
        if (nuevaCantidad < 1) return;
        if (nuevaCantidad > stockDisponible) {
            const warningDiv = itemDiv.querySelector('.stock-warning');
            const maxStockSpan = warningDiv.querySelector('.max-stock');
            maxStockSpan.textContent = stockDisponible;
            warningDiv.classList.remove('hidden');
            setTimeout(() => warningDiv.classList.add('hidden'), 3000);
            return;
        }
        
        itemDiv.querySelector('.stock-warning')?.classList.add('hidden');
        botones.forEach(btn => btn.disabled = true);
        isLoading = true;
        
        if (buttonElement) buttonElement.classList.add('btn-loading');
        
        fetch(`/cliente/carrito/actualizar/${itemId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ cantidad: nuevaCantidad })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                cantidadSpan.textContent = nuevaCantidad;
                cantidadSpan.setAttribute('data-cantidad', nuevaCantidad);
                
                const precioUnitario = parseFloat(itemDiv.dataset.precio);
                const nuevoSubtotal = precioUnitario * nuevaCantidad;
                const subtotalSpan = itemDiv.querySelector('.item-subtotal');
                subtotalSpan.textContent = `$${nuevoSubtotal.toFixed(2)}`;
                subtotalSpan.setAttribute('data-subtotal', nuevoSubtotal);
                
                actualizarResumenCarrito();
                
                if (data.stock_restante !== undefined) {
                    const stockSpan = itemDiv.querySelector('.stock-disponible');
                    if (stockSpan) {
                        stockSpan.textContent = data.stock_restante;
                        itemDiv.dataset.stock = data.stock_restante;
                    }
                }
            } else {
                showError(data.message || 'Error al actualizar cantidad');
                cantidadSpan.textContent = cantidadActual;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Ocurrió un error. Intenta de nuevo.');
            cantidadSpan.textContent = cantidadActual;
        })
        .finally(() => {
            botones.forEach(btn => btn.disabled = false);
            if (buttonElement) buttonElement.classList.remove('btn-loading');
            isLoading = false;
        });
    };

    window.eliminarItem = function(itemId, buttonElement) {
        if (!confirm('¿Eliminar producto del carrito?')) return;
        
        const itemDiv = document.getElementById(`item-${itemId}`);
        if (!itemDiv) return;
        
        if (buttonElement) {
            buttonElement.disabled = true;
            buttonElement.classList.add('btn-deleting');
        }
        
        itemDiv.classList.add('item-removing');
        
        fetch(`/cliente/carrito/eliminar/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                setTimeout(() => {
                    itemDiv.remove();
                    const itemsRestantes = document.querySelectorAll('.cart-item').length;
                    if (itemsRestantes === 0) {
                        location.reload();
                    } else {
                        actualizarResumenCarrito();
                        showSuccess('Producto eliminado del carrito');
                    }
                }, 300);
            } else {
                itemDiv.classList.remove('item-removing');
                showError(data.message || 'Error al eliminar producto');
                if (buttonElement) {
                    buttonElement.disabled = false;
                    buttonElement.classList.remove('btn-deleting');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            itemDiv.classList.remove('item-removing');
            showError('Ocurrió un error. Intenta de nuevo.');
            if (buttonElement) {
                buttonElement.disabled = false;
                buttonElement.classList.remove('btn-deleting');
            }
        });
    };

    function actualizarResumenCarrito() {
        const items = document.querySelectorAll('.cart-item');
        let subtotal = 0;
        
        items.forEach(item => {
            const subtotalText = item.querySelector('.item-subtotal')?.getAttribute('data-subtotal');
            if (subtotalText) {
                subtotal += parseFloat(subtotalText);
            } else {
                const cantidad = parseInt(item.querySelector('.cantidad')?.textContent || '0');
                const precio = parseFloat(item.dataset.precio || '0');
                subtotal += cantidad * precio;
            }
        });
        
        const iva = subtotal * 0.16;
        const total = subtotal + iva;
        
        const subtotalElement = document.getElementById('subtotal');
        const impuestoElement = document.getElementById('impuesto');
        const totalElement = document.getElementById('total');
        
        if (subtotalElement) subtotalElement.textContent = `$${subtotal.toFixed(2)}`;
        if (impuestoElement) impuestoElement.textContent = `$${iva.toFixed(2)}`;
        if (totalElement) totalElement.textContent = `$${total.toFixed(2)}`;
    }

    function showError(message) {
        let errorToast = document.querySelector('.error-toast');
        if (errorToast) errorToast.remove();
        
        const toast = document.createElement('div');
        toast.className = 'error-toast fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-pulse';
        toast.innerHTML = `<i class="fas fa-exclamation-circle mr-2"></i> ${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
    
    function showSuccess(message) {
        let successToast = document.querySelector('.success-toast');
        if (successToast) successToast.remove();
        
        const toast = document.createElement('div');
        toast.className = 'success-toast fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50';
        toast.innerHTML = `<i class="fas fa-check-circle mr-2"></i> ${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    }

    function mostrarModalExito(pedidoData) {
        document.getElementById('pedidoNumero').textContent = pedidoData.id || '---';
        document.getElementById('pedidoTotal').textContent = pedidoData.total || '$0.00';
        
        let tipoTexto = '';
        switch(pedidoData.tipo) {
            case 'local': tipoTexto = 'Comer aquí'; break;
            case 'domicilio': tipoTexto = 'A domicilio'; break;
            case 'para_llevar': tipoTexto = 'Para llevar'; break;
            default: tipoTexto = pedidoData.tipo;
        }
        document.getElementById('pedidoTipo').textContent = tipoTexto;
        
        const modal = document.getElementById('successModal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.querySelector('.bg-gradient-to-b').classList.remove('scale-95');
            modal.querySelector('.bg-gradient-to-b').classList.add('scale-100');
        }, 10);
    }

    function cerrarModalYRecargar() {
        window.location.href = '{{ route("cliente.pedidos") }}';
    }
    
    function cerrarModalError() {
        const modal = document.getElementById('errorModal');
        modal.classList.add('hidden');
        const btn = document.getElementById('btnConfirmar');
        btn.disabled = false;
        btn.classList.remove('btn-loading');
        btn.textContent = 'Confirmar pedido';
    }
    
    function mostrarModalError(mensaje) {
        document.getElementById('errorMensaje').textContent = mensaje;
        const modal = document.getElementById('errorModal');
        modal.classList.remove('hidden');
    }

    function mostrarToast(message, isSuccess = true) {
        const toast = document.getElementById('successToast');
        const toastMsg = document.getElementById('toastMessage');
        toastMsg.textContent = message;
        if (!isSuccess) {
            toast.classList.add('bg-red-500');
            toast.classList.remove('bg-green-500');
        } else {
            toast.classList.add('bg-green-500');
            toast.classList.remove('bg-red-500');
        }
        toast.classList.remove('translate-x-full');
        toast.classList.add('translate-x-0');
        setTimeout(() => {
            toast.classList.remove('translate-x-0');
            toast.classList.add('translate-x-full');
        }, 4000);
    }

    // Envío del formulario con AJAX para mostrar modal de éxito
    document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('btnConfirmar');
        const items = document.querySelectorAll('.cart-item');
        let hayError = false;
        
        items.forEach(item => {
            const cantidad = parseInt(item.querySelector('.cantidad')?.textContent || '0');
            const stockSpan = item.querySelector('.stock-disponible');
            const stock = parseInt(stockSpan?.textContent || '0');
            
            if (cantidad > stock) {
                hayError = true;
                const warningDiv = item.querySelector('.stock-warning');
                if (warningDiv) {
                    const maxStockSpan = warningDiv.querySelector('.max-stock');
                    if (maxStockSpan) maxStockSpan.textContent = stock;
                    warningDiv.classList.remove('hidden');
                }
            }
        });
        
        if (hayError) {
            mostrarToast('Hay productos con cantidades mayores al stock disponible', false);
            return false;
        }
        
        btn.disabled = true;
        btn.classList.add('btn-loading');
        btn.textContent = 'Procesando...';
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                mostrarModalExito(data.pedido);
            } else {
                mostrarModalError(data.message || 'Error al procesar el pedido');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarModalError('Error de conexión. Intenta de nuevo más tarde.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.classList.remove('btn-loading');
            btn.textContent = 'Confirmar pedido';
        });
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.cart-item').forEach(item => {
            const precioTexto = item.querySelector('.item-subtotal')?.getAttribute('data-subtotal');
            const cantidad = parseInt(item.querySelector('.cantidad')?.textContent || '1');
            if (precioTexto && !item.dataset.precio) {
                const precio = parseFloat(precioTexto) / cantidad;
                item.dataset.precio = precio;
            }
        });
    });
</script>
@endpush

@endsection