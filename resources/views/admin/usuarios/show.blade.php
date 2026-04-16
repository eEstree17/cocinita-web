@extends('layouts.admin')

@section('title', 'Detalle de Usuario')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.usuarios.index') }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block">
            ← Volver a usuarios
        </a>

        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-2xl font-bold text-white">Detalle de Usuario</h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST" 
                          onsubmit="return confirm('¿Eliminar usuario?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-500 rounded-2xl flex items-center justify-center text-3xl text-white">
                    {{ substr($usuario->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $usuario->name }}</h2>
                    <p class="text-gray-400">{{ $usuario->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-400 text-sm">ID</p>
                    <p class="text-white">{{ $usuario->id }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Rol</p>
                    <span class="px-3 py-1 text-xs rounded-full 
                        {{ $usuario->role == 1 ? 'bg-purple-500/20 text-purple-500' : 
                           ($usuario->role == 2 ? 'bg-blue-500/20 text-blue-500' : 
                           'bg-green-500/20 text-green-500') }}">
                        {{ $usuario->role == 1 ? 'Administrador' : ($usuario->role == 2 ? 'Empleado' : 'Cliente') }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Teléfono</p>
                    <p class="text-white">{{ $usuario->telefono ?? 'No especificado' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Dirección</p>
                    <p class="text-white">{{ $usuario->direccion ?? 'No especificada' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Registro</p>
                    <p class="text-white">{{ $usuario->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Última actualización</p>
                    <p class="text-white">{{ $usuario->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Pedidos del usuario -->
            @if($usuario->pedidos->count() > 0)
            <div class="mt-8 pt-6 border-t border-gray-700">
                <h2 class="text-xl font-bold text-white mb-4">Pedidos del usuario</h2>
                <div class="space-y-2">
                    @foreach($usuario->pedidos as $pedido)
                    <div class="bg-gray-700/30 p-3 rounded-xl flex justify-between">
                        <span class="text-white">#{{ $pedido->folio }}</span>
                        <span class="text-orange-500">${{ number_format($pedido->total, 2) }}</span>
                        <span class="text-gray-400">{{ $pedido->created_at->format('d/m/Y') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection