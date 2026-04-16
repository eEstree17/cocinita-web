@extends('layouts.app')

@section('title', $categoria->nombre . ' | Cocinita Tany')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón volver -->
        <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver al menú completo
        </a>

        <!-- Header de la categoría -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                <span class="text-gradient">{{ $categoria->nombre }}</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                {{ $categoria->descripcion ?? 'Descubre nuestras delicias' }}
            </p>
        </div>

        <!-- Grid de productos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($productos as $producto)
            <div class="group bg-gray-800/50 backdrop-blur-sm rounded-2xl overflow-hidden border border-gray-700 hover:border-orange-500/30 transition-all duration-500 hover:scale-105">
                <a href="{{ route('producto.detalle', $producto->id) }}" class="block">
                    <div class="h-56 overflow-hidden relative">
                        <img src="{{ $producto->imagen_principal ?? 'https://via.placeholder.com/400x300?text=Producto' }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        @if($producto->destacado)
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full">
                                    ⭐ DESTACADO
                                </span>
                            </div>
                        @endif
                        @if($producto->stock <= 0)
                            <div class="absolute inset-0 bg-black/70 flex items-center justify-center">
                                <span class="px-4 py-2 bg-red-500 text-white font-bold rounded-full">AGOTADO</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-white">{{ $producto->nombre }}</h3>
                            <span class="text-orange-500 font-bold text-xl">${{ number_format($producto->precio, 2) }}</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-2 line-clamp-2">{{ $producto->descripcion }}</p>
                        <p class="text-xs text-gray-500 mb-4">
                            Stock disponible: <span class="stock-disponible-{{ $producto->id }}">{{ $producto->stock }}</span> unidades
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">{{ $categoria->nombre }}</span>
                            @if($producto->stock > 0)
                            <button onclick="agregarAlCarrito({{ $producto->id }})" 
                                    class="btn-agregar-{{ $producto->id }} flex items-center gap-2 text-orange-500 hover:text-orange-400 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                    data-producto-id="{{ $producto->id }}">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Agregar</span>
                            </button>
                            @else
                            <button disabled class="flex items-center gap-2 text-gray-500 cursor-not-allowed">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Agotado</span>
                            </button>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="text-8xl mb-6 opacity-30">🍽️</div>
                <h3 class="text-2xl font-bold text-white mb-4">No hay productos en esta categoría</h3>
                <p class="text-gray-500 mb-8">Pronto tendremos nuevas delicias para ti</p>
                <a href="{{ route('menu') }}" class="inline-block px-6 py-3 bg-orange-500/20 text-orange-500 rounded-xl hover:bg-orange-500/30 transition">
                    Ver otras categorías
                </a>
            </div>
            @endforelse
        </div>

        <!-- Paginación -->
        <div class="mt-12">
            {{ $productos->links() }}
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
    
    /* Toast notification */
    .toast-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    /* Modal overlay */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(8px);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.2s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .modal-content {
        background: linear-gradient(135deg, #1f2937, #111827);
        border-radius: 28px;
        max-width: 400px;
        width: 90%;
        padding: 32px;
        text-align: center;
        border: 1px solid rgba(255, 140, 0, 0.3);
        animation: scaleIn 0.3s ease-out;
    }
    
    @keyframes scaleIn {
        from {
            transform: scale(0.9);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

@push('scripts')
<script>
    // Variable para controlar el estado de carga de cada botón
    const botonesCargando = new Set();

    function mostrarToast(mensaje, tipo = 'success') {
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        
        const colors = {
            success: 'bg-gradient-to-r from-green-500 to-emerald-500',
            error: 'bg-gradient-to-r from-red-500 to-rose-500',
            warning: 'bg-gradient-to-r from-yellow-500 to-orange-500',
            info: 'bg-gradient-to-r from-blue-500 to-cyan-500'
        };
        
        toast.className = `toast-notification ${colors[tipo] || colors.success} text-white px-6 py-3 rounded-xl shadow-lg`;
        
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        
        toast.innerHTML = `${icons[tipo] || icons.success} ${mensaje}`;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideInRight 0.3s ease-out reverse';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function mostrarModalLogin() {
        // Eliminar modal existente si hay
        const modalExistente = document.querySelector('.modal-overlay');
        if (modalExistente) modalExistente.remove();
        
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="text-6xl mb-4">🔒</div>
                <h3 class="text-2xl font-bold text-white mb-3">Inicia sesión</h3>
                <p class="text-gray-400 mb-6">Debes iniciar sesión para agregar productos al carrito</p>
                <div class="flex gap-4 justify-center">
                    <a href="{{ route('login') }}" class="px-6 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        Iniciar sesión
                    </a>
                    <button onclick="this.closest('.modal-overlay').remove()" class="px-6 py-2 bg-gray-700 text-white rounded-xl font-bold hover:bg-gray-600 transition">
                        Cerrar
                    </button>
                </div>
            </div>
        `;
        
        // Cerrar modal al hacer click fuera
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.remove();
        });
        
        document.body.appendChild(modal);
    }

    function agregarAlCarrito(productoId) {
        // Prevenir múltiples clicks mientras se procesa
        const boton = document.querySelector(`.btn-agregar-${productoId}`);
        if (!boton || botonesCargando.has(productoId)) return;
        
        // Deshabilitar botón temporalmente
        botonesCargando.add(productoId);
        const textoOriginal = boton.innerHTML;
        boton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';
        boton.disabled = true;
        
        fetch(`/cliente/carrito/agregar/${productoId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ cantidad: 1 })
        })
        .then(async res => {
            const data = await res.json();
            
            if (!res.ok) {
                throw { status: res.status, data };
            }
            return data;
        })
        .then(data => {
            if (data.success) {
                mostrarToast(`✅ ${data.producto} agregado al carrito`, 'success');
                
                // Actualizar contador del carrito si existe
                const carritoBadge = document.querySelector('.carrito-badge');
                if (carritoBadge && data.total_items) {
                    carritoBadge.textContent = data.total_items;
                    carritoBadge.classList.remove('hidden');
                }
                
                // Actualizar stock mostrado
                const stockSpan = document.querySelector(`.stock-disponible-${productoId}`);
                if (stockSpan && data.stock_restante !== undefined) {
                    stockSpan.textContent = data.stock_restante;
                    
                    // Si el stock llega a 0, deshabilitar el botón permanentemente
                    if (data.stock_restante <= 0) {
                        const btn = document.querySelector(`.btn-agregar-${productoId}`);
                        if (btn) {
                            btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Agotado';
                            btn.disabled = true;
                            btn.classList.add('opacity-50', 'cursor-not-allowed');
                        }
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            if (error.status === 401 || (error.data && error.data.error === 'no_auth')) {
                mostrarModalLogin();
            } else if (error.data && (error.data.error === 'sin_stock' || error.data.error === 'stock_excedido')) {
                mostrarToast(error.data.message, 'error');
            } else {
                mostrarToast('Error al agregar el producto. Intenta de nuevo.', 'error');
            }
        })
        .finally(() => {
            // Restaurar botón después de 1 segundo
            setTimeout(() => {
                botonesCargando.delete(productoId);
                if (boton) {
                    boton.innerHTML = '<i class="fas fa-shopping-cart"></i> <span>Agregar</span>';
                    // Solo habilitar si hay stock
                    const stockSpan = document.querySelector(`.stock-disponible-${productoId}`);
                    if (stockSpan && parseInt(stockSpan.textContent) > 0) {
                        boton.disabled = false;
                    }
                }
            }, 1000);
        });
    }
</script>
@endpush
@endsection