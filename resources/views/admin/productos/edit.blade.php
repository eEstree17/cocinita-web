@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.productos.show', $producto->id) }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver al detalle
        </a>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <h1 class="text-2xl font-bold text-white mb-6">Editar Producto: {{ $producto->nombre }}</h1>
            
            <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Descripción</label>
                        <textarea name="descripcion" rows="4" required 
                                  class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">{{ old('descripcion', $producto->descripcion) }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Precio</label>
                        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Costo</label>
                        <input type="number" step="0.01" name="costo" value="{{ old('costo', $producto->costo) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Categoría</label>
                        <select name="categoria_id" required class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                            <option value="">Seleccionar</option>
                            @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Proveedor</label>
                        <select name="proveedor_id" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                            <option value="">Sin proveedor</option>
                            @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" {{ $producto->proveedor_id == $proveedor->id ? 'selected' : '' }}>
                                {{ $proveedor->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Stock Mínimo</label>
                        <input type="number" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">URL Imagen</label>
                        <input type="url" name="imagen_principal" value="{{ old('imagen_principal', $producto->imagen_principal) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Tiempo preparación (min)</label>
                        <input type="number" name="tiempo_preparacion" value="{{ old('tiempo_preparacion', $producto->tiempo_preparacion) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="col-span-2 flex items-center gap-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="disponible" {{ $producto->disponible ? 'checked' : '' }} 
                                   class="rounded bg-gray-700 border-gray-600 text-orange-500">
                            <span class="text-gray-300">Disponible</span>
                        </label>
                        
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="destacado" {{ $producto->destacado ? 'checked' : '' }} 
                                   class="rounded bg-gray-700 border-gray-600 text-orange-500">
                            <span class="text-gray-300">Destacado</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-700">
                    <a href="{{ route('admin.productos.show', $producto->id) }}" 
                       class="px-6 py-3 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        Actualizar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection