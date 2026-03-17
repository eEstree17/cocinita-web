@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.productos.index') }}" class="text-orange-500 hover:text-orange-400 flex items-center gap-2 mb-4">
                <i class="fas fa-arrow-left"></i> Volver a productos
            </a>
            <h1 class="text-3xl md:text-4xl font-bold text-white">
                Crear <span class="text-gradient">Producto</span>
            </h1>
        </div>

        <!-- Formulario -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700 p-8">
            <form action="{{ route('admin.productos.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Nombre del producto</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" required
                               class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500 focus:outline-none transition">
                    </div>

                    <!-- Descripción -->
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Descripción</label>
                        <textarea name="descripcion" rows="4" required
                                  class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500 focus:outline-none transition">{{ old('descripcion') }}</textarea>
                    </div>

                    <!-- Precio -->
                    <div>
                        <label class="block text-gray-400 mb-2">Precio</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                            <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" required
                                   class="w-full bg-gray-700/50 border border-gray-600 rounded-xl pl-8 p-3 text-white focus:border-orange-500 focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Categoría -->
                    <div>
                        <label class="block text-gray-400 mb-2">Categoría</label>
                        <select name="categoria_id" required 
                                class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500 focus:outline-none transition">
                            <option value="">Seleccionar categoría</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Stock -->
                    <div>
                        <label class="block text-gray-400 mb-2">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" required
                               class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500 focus:outline-none transition">
                    </div>

                    <!-- Stock Mínimo -->
                    <div>
                        <label class="block text-gray-400 mb-2">Stock Mínimo</label>
                        <input type="number" name="stock_minimo" value="{{ old('stock_minimo', 5) }}" required
                               class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500 focus:outline-none transition">
                    </div>

                    <!-- URL Imagen -->
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">URL de la imagen</label>
                        <input type="url" name="imagen_principal" value="{{ old('imagen_principal') }}"
                               class="w-full bg-gray-700/50 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500 focus:outline-none transition"
                               placeholder="https://ejemplo.com/imagen.jpg">
                    </div>

                    <!-- Checkboxes -->
                    <div class="col-span-2 flex items-center gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="disponible" checked 
                                   class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-orange-500 focus:ring-orange-500">
                            <span class="text-gray-300">Disponible</span>
                        </label>
                        
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="destacado" 
                                   class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-orange-500 focus:ring-orange-500">
                            <span class="text-gray-300">Destacado</span>
                        </label>
                    </div>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-700">
                    <a href="{{ route('admin.productos.index') }}" 
                       class="px-6 py-3 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition-all duration-300 shadow-lg shadow-orange-500/30">
                        Crear Producto
                    </button>
                </div>
            </form>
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