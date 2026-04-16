@extends('layouts.admin')

@section('title', 'Detalle de Categoría')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.categorias.index') }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver a categorías
        </a>

        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-2xl font-bold text-white">Detalle de Categoría</h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin.categorias.edit', $categoria->id) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" method="POST" 
                          onsubmit="return confirm('¿Eliminar categoría?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-400 text-sm">ID</p>
                    <p class="text-white font-bold">{{ $categoria->id }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Nombre</p>
                    <p class="text-white font-bold">{{ $categoria->nombre }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Slug</p>
                    <p class="text-white">{{ $categoria->slug }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Icono</p>
                    <p class="text-white text-2xl">{{ $categoria->icono ?? '🏷️' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-gray-400 text-sm">Descripción</p>
                    <p class="text-white">{{ $categoria->descripcion ?? 'Sin descripción' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Orden</p>
                    <p class="text-white">{{ $categoria->orden }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Estado</p>
                    <span class="px-3 py-1 text-xs rounded-full {{ $categoria->activo ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                        {{ $categoria->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Creado</p>
                    <p class="text-white">{{ $categoria->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Actualizado</p>
                    <p class="text-white">{{ $categoria->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Productos de esta categoría -->
            @if($categoria->productos->count() > 0)
            <div class="mt-8 pt-6 border-t border-gray-700">
                <h2 class="text-xl font-bold text-white mb-4">Productos en esta categoría</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($categoria->productos as $producto)
                    <div class="bg-gray-700/30 p-4 rounded-xl">
                        <h3 class="text-white font-bold">{{ $producto->nombre }}</h3>
                        <p class="text-orange-500 font-bold">${{ number_format($producto->precio, 2) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection