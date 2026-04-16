@extends('layouts.app')

@section('title', $producto->nombre . ' | Cocinita Tany')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón volver -->
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-8 transition">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Imagen -->
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-r from-orange-500 to-pink-500 rounded-3xl blur-2xl opacity-30"></div>
                <img src="{{ $producto->imagen_principal ?? 'https://via.placeholder.com/600x400?text=Producto' }}" 
                     class="relative rounded-3xl shadow-2xl border-4 border-white/10 w-full object-cover h-96">
                @if($producto->destacado)
                    <div class="absolute top-4 left-4">
                        <span class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold rounded-full">
                            ⭐ DESTACADO
                        </span>
                    </div>
                @endif
            </div>

            <!-- Información -->
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ $producto->nombre }}</h1>
                
                <div class="flex items-center gap-4 mb-6">
                    <span class="text-3xl font-bold text-orange-500">${{ number_format($producto->precio, 2) }}</span>
                    <span class="px-3 py-1 {{ $producto->disponible ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }} rounded-full text-sm">
                        {{ $producto->disponible ? 'Disponible' : 'Agotado' }}
                    </span>
                </div>

                <div class="prose prose-invert max-w-none mb-8">
                    <h3 class="text-xl font-bold text-white mb-2">Descripción</h3>
                    <p class="text-gray-400 text-lg">{{ $producto->descripcion }}</p>
                </div>

                @if($producto->ingredientes)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-white mb-2">Ingredientes</h3>
                    <p class="text-gray-400">{{ is_array($producto->ingredientes) ? implode(', ', $producto->ingredientes) : $producto->ingredientes }}</p>
                </div>
                @endif

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-gray-800/50 p-4 rounded-xl text-center">
                        <span class="text-gray-400 text-sm">Tiempo de preparación</span>
                        <p class="text-white font-bold text-xl">{{ $producto->tiempo_preparacion ?? 15 }} min</p>
                    </div>
                    <div class="bg-gray-800/50 p-4 rounded-xl text-center">
                        <span class="text-gray-400 text-sm">Categoría</span>
                        <p class="text-white font-bold text-xl">{{ $producto->categoria->nombre }}</p>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="flex gap-4">
                    <button onclick="agregarAlCarrito({{ $producto->id }})" 
                            class="flex-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-4 rounded-xl hover:scale-105 transition-all duration-300 shadow-lg shadow-orange-500/30 flex items-center justify-center gap-2">
                        <i class="fas fa-shopping-cart"></i>
                        Agregar al carrito
                    </button>
                    <a href="{{ route('cliente.carrito.index') }}"
                       class="px-6 py-4 border-2 border-orange-500/30 text-orange-500 rounded-xl hover:bg-orange-500/10 transition flex items-center justify-center">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Productos relacionados -->
        @if(isset($relacionados) && $relacionados->count() > 0)
        <section class="mt-16">
            <h2 class="text-2xl font-bold text-white mb-8">Productos relacionados</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relacionados as $relacionado)
                <a href="{{ route('producto.detalle', $relacionado->id) }}" 
                   class="group bg-gray-800/30 rounded-xl overflow-hidden border border-gray-700 hover:border-orange-500/30 transition">
                    <img src="{{ $relacionado->imagen_principal ?? 'https://via.placeholder.com/300x200' }}" 
                         class="w-full h-40 object-cover group-hover:scale-110 transition duration-500">
                    <div class="p-4">
                        <h3 class="text-white font-bold">{{ $relacionado->nombre }}</h3>
                        <p class="text-orange-500 font-bold">${{ number_format($relacionado->precio, 2) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</div>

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
        });
    }
</script>
@endpush
@endsection