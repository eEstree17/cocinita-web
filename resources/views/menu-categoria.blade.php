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
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-white">{{ $producto->nombre }}</h3>
                            <span class="text-orange-500 font-bold text-xl">${{ number_format($producto->precio, 2) }}</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ $producto->descripcion }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">{{ $categoria->nombre }}</span>
                            <button onclick="agregarAlCarrito({{ $producto->id }})" 
                                    class="flex items-center gap-2 text-orange-500 hover:text-orange-400 transition">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Agregar</span>
                            </button>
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
</style>

@push('scripts')
<script>
    function agregarAlCarrito(productoId) {
        fetch('/cliente/carrito/agregar/' + productoId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ cantidad: 1 })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Mostrar notificación
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-4 right-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slide-up';
                toast.innerHTML = '✅ Producto agregado al carrito';
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
</script>
@endpush
@endsection