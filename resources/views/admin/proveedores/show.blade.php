@extends('layouts.admin')

@section('title', 'Detalle de Proveedor')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.proveedores.index') }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver a proveedores
        </a>

        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-2xl font-bold text-white">Detalle de Proveedor</h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin.proveedores.edit', $proveedor->id) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <form action="{{ route('admin.proveedores.destroy', $proveedor->id) }}" method="POST" 
                          onsubmit="return confirm('¿Eliminar proveedor?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2">
                    <p class="text-gray-400 text-sm">Nombre</p>
                    <p class="text-white font-bold text-xl">{{ $proveedor->nombre }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Contacto</p>
                    <p class="text-white">{{ $proveedor->contacto ?? 'No especificado' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Teléfono</p>
                    <p class="text-white">{{ $proveedor->telefono ?? 'No especificado' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Email</p>
                    <p class="text-white">{{ $proveedor->email ?? 'No especificado' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">RFC</p>
                    <p class="text-white">{{ $proveedor->rfc ?? 'No especificado' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-gray-400 text-sm">Dirección</p>
                    <p class="text-white">{{ $proveedor->direccion ?? 'No especificada' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Estado</p>
                    <span class="px-3 py-1 text-xs rounded-full {{ $proveedor->activo ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                        {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
            </div>

            <!-- Productos de este proveedor -->
            @if($proveedor->productos->count() > 0)
            <div class="mt-8 pt-6 border-t border-gray-700">
                <h2 class="text-xl font-bold text-white mb-4">Productos de este proveedor</h2>
                <div class="grid grid-cols-1 gap-2">
                    @foreach($proveedor->productos as $producto)
                    <div class="bg-gray-700/30 p-3 rounded-xl flex justify-between">
                        <span class="text-white">{{ $producto->nombre }}</span>
                        <span class="text-orange-500">${{ number_format($producto->precio, 2) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection