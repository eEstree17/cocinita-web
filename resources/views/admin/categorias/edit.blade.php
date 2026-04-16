@extends('layouts.admin')

@section('title', 'Editar Categoría')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.categorias.show', $categoria->id) }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver al detalle
        </a>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <h1 class="text-2xl font-bold text-white mb-6">Editar Categoría: {{ $categoria->nombre }}</h1>
            
            <form action="{{ route('admin.categorias.update', $categoria->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required 
                           class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Descripción</label>
                    <textarea name="descripcion" rows="3" 
                              class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Icono (emoji)</label>
                    <input type="text" name="icono" value="{{ old('icono', $categoria->icono) }}" 
                           placeholder="🍔" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Orden</label>
                    <input type="number" name="orden" value="{{ old('orden', $categoria->orden) }}" 
                           class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                </div>
                
                <div class="flex items-center gap-2 mb-6">
                    <input type="checkbox" name="activo" {{ $categoria->activo ? 'checked' : '' }} 
                           class="rounded bg-gray-700 border-gray-600 text-orange-500">
                    <label class="text-gray-300">Activo</label>
                </div>
                
                <div class="flex justify-end gap-4">
                    <a href="{{ route('admin.categorias.show', $categoria->id) }}" 
                       class="px-6 py-3 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        Actualizar Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection