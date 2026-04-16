@extends('layouts.admin')

@section('title', 'Editar Proveedor')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.proveedores.show', $proveedor->id) }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver al detalle
        </a>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <h1 class="text-2xl font-bold text-white mb-6">Editar Proveedor: {{ $proveedor->nombre }}</h1>
            
            <form action="{{ route('admin.proveedores.update', $proveedor->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Contacto</label>
                        <input type="text" name="contacto" value="{{ old('contacto', $proveedor->contacto) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $proveedor->email) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Dirección</label>
                        <textarea name="direccion" rows="2" 
                                  class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">{{ old('direccion', $proveedor->direccion) }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">RFC</label>
                        <input type="text" name="rfc" value="{{ old('rfc', $proveedor->rfc) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="activo" {{ $proveedor->activo ? 'checked' : '' }} 
                               class="rounded bg-gray-700 border-gray-600 text-orange-500">
                        <label class="text-gray-300">Activo</label>
                    </div>
                </div>
                
                <div class="flex justify-end gap-4 mt-6">
                    <a href="{{ route('admin.proveedores.show', $proveedor->id) }}" 
                       class="px-6 py-3 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        Actualizar Proveedor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection