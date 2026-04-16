@extends('layouts.admin')

@section('title', 'Crear Proveedor')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.proveedores.index') }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver
        </a>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <h1 class="text-2xl font-bold text-white mb-6">Nuevo Proveedor</h1>
            
            <form action="{{ route('admin.proveedores.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Nombre</label>
                        <input type="text" name="nombre" required class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Contacto</label>
                        <input type="text" name="contacto" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Teléfono</label>
                        <input type="text" name="telefono" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Email</label>
                        <input type="email" name="email" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Dirección</label>
                        <textarea name="direccion" rows="2" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">RFC</label>
                        <input type="text" name="rfc" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="activo" checked class="rounded bg-gray-700 border-gray-600">
                        <label class="text-gray-300">Activo</label>
                    </div>
                </div>
                
                <button type="submit" class="mt-6 bg-gradient-to-r from-orange-500 to-pink-500 text-white px-6 py-3 rounded-xl font-bold">
                    Crear Proveedor
                </button>
            </form>
        </div>
    </div>
</div>
@endsection