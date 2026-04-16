@extends('layouts.app')

@section('title', 'Menú | Cocinita Tany')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Nuestro <span class="text-gradient">Menú</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                Descubre los sabores auténticos de México, preparados con ingredientes frescos y mucho cariño
            </p>
        </div>

        <!-- Categorías -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('menu') }}" 
               class="px-6 py-3 {{ !request()->route('categoria') ? 'bg-gradient-to-r from-orange-500 to-pink-500 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }} rounded-full font-semibold transition-all duration-300">
                Todos
            </a>
            @foreach($categorias as $categoria)
                <a href="{{ route('menu.categoria', $categoria->slug) }}" 
                   class="px-6 py-3 {{ request()->route('categoria') == $categoria->slug ? 'bg-gradient-to-r from-orange-500 to-pink-500 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }} rounded-full font-semibold transition-all duration-300">
                    {{ $categoria->nombre }}
                </a>
            @endforeach
        </div>

        <!-- Grid de productos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($productos as $producto)
                <div class="group bg-gray-800/50 backdrop-blur-sm rounded-2xl overflow-hidden border border-gray-700 hover:border-orange-500/30 transition-all duration-500 hover:scale-105 hover:shadow-2xl hover:shadow-orange-500/20">
                    <a href="{{ route('producto.detalle', $producto->id) }}" class="block">
                        <div class="h-56 overflow-hidden relative">
                            <img src="{{ $producto->imagen_principal ?? 'https://via.placeholder.com/400x300?text=Producto' }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            @if($producto->destacado)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full shimmer">
                                        <i class="fas fa-star mr-1"></i> DESTACADO
                                    </span>
                                </div>
                            @endif
                        </div>
                    </a>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-white">
                                <a href="{{ route('producto.detalle', $producto->id) }}" class="hover:text-orange-500 transition">
                                    {{ $producto->nombre }}
                                </a>
                            </h3>
                            <span class="text-orange-500 font-bold text-xl">${{ number_format($producto->precio, 2) }}</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ $producto->descripcion }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">{{ $producto->categoria->nombre }}</span>
                            <button onclick="agregarAlCarritoGlobal({{ $producto->id }}, '{{ addslashes($producto->nombre) }}', {{ $producto->precio }}, this)" 
                                    class="flex items-center gap-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white px-4 py-2 rounded-full hover:scale-105 transition-all duration-300">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Agregar</span>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <div class="text-8xl mb-6 opacity-30">🍽️</div>
                    <h3 class="text-2xl font-bold text-white mb-4">No hay productos disponibles</h3>
                    <p class="text-gray-500">Pronto tendremos nuevas delicias para ti</p>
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
    .shimmer {
        position: relative;
        overflow: hidden;
    }
    .shimmer::before {
        content: '';
        position: absolute;
        top: 0;
        left: -150%;
        width: 200%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transform: skewX(-25deg);
        animation: shimmer 2s infinite;
    }
    @keyframes shimmer {
        0% { left: -150%; }
        50% { left: 150%; }
        100% { left: 150%; }
    }
</style>
@endsection