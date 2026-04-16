@extends('layouts.admin')

@section('title', 'Administrar Productos')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white">
                    Gestión de <span class="text-gradient">Productos</span>
                </h1>
                <p class="text-gray-400 mt-2">Administra el catálogo de productos</p>
            </div>
            <a href="{{ route('admin.productos.create') }}" 
               class="group relative px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold overflow-hidden hover:scale-105 transition-all duration-300 shadow-lg shadow-orange-500/30">
                <span class="relative z-10 flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    Nuevo Producto
                </span>
            </a>
        </div>

        <!-- Tabla de productos -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Imagen</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Precio</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($productos as $producto)
                        <tr class="hover:bg-gray-700/30 transition">
                            <td class="px-6 py-4 text-white">{{ $producto->id }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ $producto->imagen_principal ?? 'https://via.placeholder.com/50x50?text=Producto' }}" 
                                     class="w-12 h-12 object-cover rounded-lg">
                            </td>
                            <td class="px-6 py-4 text-white font-medium">{{ $producto->nombre }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                            <td class="px-6 py-4">
                                <span class="text-orange-500 font-bold">${{ number_format($producto->precio, 2) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="{{ $producto->stock <= $producto->stock_minimo ? 'text-red-500' : 'text-green-500' }}">
                                    {{ $producto->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs rounded-full {{ $producto->disponible ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                                    {{ $producto->disponible ? 'Disponible' : 'Agotado' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.productos.edit', $producto->id) }}" 
                                       class="text-blue-500 hover:text-blue-400 transition p-2 hover:bg-blue-500/10 rounded-lg"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.productos.show', $producto->id) }}" 
                                       class="text-green-500 hover:text-green-400 transition p-2 hover:bg-green-500/10 rounded-lg"
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.productos.destroy', $producto->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('¿Eliminar producto?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-500 hover:text-red-400 transition p-2 hover:bg-red-500/10 rounded-lg"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="text-6xl mb-4 opacity-30">📦</div>
                                <p class="text-gray-500 text-lg">No hay productos registrados</p>
                                <a href="{{ route('admin.productos.create') }}" 
                                   class="inline-block mt-4 px-6 py-2 bg-orange-500/20 text-orange-500 rounded-lg hover:bg-orange-500/30 transition">
                                    Crear primer producto
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paginación -->
        <div class="mt-6">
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
@endsection