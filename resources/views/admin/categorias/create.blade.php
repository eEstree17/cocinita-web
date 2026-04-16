@extends('layouts.admin')

@section('title', 'Crear Categoría')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.categorias.index') }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver
        </a>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <h1 class="text-2xl font-bold text-white mb-6">Nueva Categoría</h1>
            
            <form action="{{ route('admin.categorias.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Nombre</label>
                    <input type="text" name="nombre" required class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Descripción</label>
                    <textarea name="descripcion" rows="3" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Icono (emoji)</label>
                    <input type="text" name="icono" placeholder="🍔" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                </div>
                
                <div class="flex items-center gap-2 mb-6">
                    <input type="checkbox" name="activo" checked class="rounded bg-gray-700 border-gray-600">
                    <label class="text-gray-300">Activo</label>
                </div>
                
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-pink-500 text-white px-6 py-3 rounded-xl font-bold">
                    Crear Categoría
                </button>
            </form>
        </div>
    </div>
</div>
@endsection