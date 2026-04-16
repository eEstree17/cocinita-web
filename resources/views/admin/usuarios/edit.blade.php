@extends('layouts.admin')

@section('title', 'Editar Usuario')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.usuarios.show', $usuario->id) }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver al detalle
        </a>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <h1 class="text-2xl font-bold text-white mb-6">Editar Usuario: {{ $usuario->name }}</h1>
            
            <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Contraseña (dejar vacío para no cambiar)</label>
                        <input type="password" name="password" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Rol</label>
                        <select name="role" required class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                            @foreach($roles as $rol)
                            <option value="{{ $rol->id }}" {{ $usuario->role == $rol->id ? 'selected' : '' }}>
                                {{ $rol->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $usuario->telefono) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-gray-400 mb-2">Dirección</label>
                        <textarea name="direccion" rows="2" 
                                  class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white focus:border-orange-500">{{ old('direccion', $usuario->direccion) }}</textarea>
                    </div>
                </div>
                
                <div class="flex justify-end gap-4 mt-6 pt-6 border-t border-gray-700">
                    <a href="{{ route('admin.usuarios.show', $usuario->id) }}" 
                       class="px-6 py-3 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection