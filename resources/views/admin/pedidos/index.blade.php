@extends('layouts.admin')

@section('title', 'Gestión de Pedidos')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header con botón de regresar -->
        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 transition mb-4">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
            <h1 class="text-3xl md:text-4xl font-bold text-white">
                Gestión de <span class="text-gradient">Pedidos</span>
            </h1>
            <p class="text-gray-400 mt-2">Administra todos los pedidos del sistema</p>
        </div>

        <!-- Filtros -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-4 border border-gray-700 mb-6">
            <form method="GET" class="flex flex-wrap gap-4">
                <select name="estado" class="bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 text-white">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="preparando">Preparando</option>
                    <option value="listo">Listo</option>
                    <option value="entregado">Entregado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
                
                <input type="date" name="fecha_inicio" class="bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 text-white">
                <input type="date" name="fecha_fin" class="bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 text-white">
                
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-pink-500 text-white px-6 py-2 rounded-xl font-bold">
                    Filtrar
                </button>
            </form>
        </div>

        <!-- Tabla de pedidos -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase">Folio</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase">Cliente</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase">Fecha</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase">Estado</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($pedidos ?? [] as $pedido)
                    <tr class="hover:bg-gray-700/30 transition">
                        <td class="px-6 py-4 text-white font-mono">#{{ $pedido->folio ?? 'PED-001' }}</td>
                        <td class="px-6 py-4 text-white">{{ $pedido->user->name ?? 'Cliente Demo' }}</td>
                        <td class="px-6 py-4 text-gray-300">{{ now()->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-orange-500 font-bold">${{ number_format(rand(150, 500), 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full 
                                {{ rand(0,4) == 0 ? 'bg-yellow-500/20 text-yellow-500' : 
                                   (rand(0,4) == 1 ? 'bg-blue-500/20 text-blue-500' : 
                                   (rand(0,4) == 2 ? 'bg-green-500/20 text-green-500' : 
                                   'bg-red-500/20 text-red-500')) }}">
                                {{ ['pendiente', 'preparando', 'listo', 'entregado', 'cancelado'][rand(0,4)] }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.pedidos.show', $pedido->id ?? 1) }}" 
                               class="text-orange-500 hover:text-orange-400 transition flex items-center gap-1">
                                Ver detalles <i class="fas fa-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <!-- Datos simulados -->
                    @for($i = 1; $i <= 5; $i++)
                    <tr class="hover:bg-gray-700/30 transition">
                        <td class="px-6 py-4 text-white font-mono">#PED-00{{ $i }}</td>
                        <td class="px-6 py-4 text-white">Cliente Demo {{ $i }}</td>
                        <td class="px-6 py-4 text-gray-300">{{ now()->subDays($i)->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-orange-500 font-bold">${{ number_format(rand(150, 500), 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full 
                                {{ $i == 1 ? 'bg-yellow-500/20 text-yellow-500' : 
                                   ($i == 2 ? 'bg-blue-500/20 text-blue-500' : 
                                   ($i == 3 ? 'bg-green-500/20 text-green-500' : 
                                   'bg-red-500/20 text-red-500')) }}">
                                {{ $i == 1 ? 'pendiente' : ($i == 2 ? 'preparando' : ($i == 3 ? 'listo' : 'entregado')) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.pedidos.show', $i) }}" 
                               class="text-orange-500 hover:text-orange-400 transition flex items-center gap-1">
                                Ver detalles <i class="fas fa-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                    @endfor
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación simulada -->
        <div class="mt-6 flex justify-between items-center">
            <p class="text-gray-400">Mostrando 1-5 de 15 pedidos</p>
            <div class="flex gap-2">
                <button class="px-4 py-2 bg-gray-700 text-white rounded-xl hover:bg-gray-600 transition">Anterior</button>
                <button class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl">1</button>
                <button class="px-4 py-2 bg-gray-700 text-white rounded-xl hover:bg-gray-600 transition">2</button>
                <button class="px-4 py-2 bg-gray-700 text-white rounded-xl hover:bg-gray-600 transition">3</button>
                <button class="px-4 py-2 bg-gray-700 text-white rounded-xl hover:bg-gray-600 transition">Siguiente</button>
            </div>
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