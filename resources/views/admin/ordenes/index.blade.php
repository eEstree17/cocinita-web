@extends('layouts.admin')

@section('title', 'Gestión de Órdenes')

@section('content')
<style>
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 20px;
        padding: 20px;
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #ff8c00;
        box-shadow: 0 10px 30px -10px rgba(255,140,0,0.3);
    }
    
    .badge-estado {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .badge-pendiente {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .badge-preparando {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .badge-listo {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-entregado {
        background: rgba(139, 92, 246, 0.15);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }
    
    .badge-cancelado {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .filtro-input {
        background: rgba(55, 65, 81, 0.5);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 12px;
        padding: 10px 16px;
        color: white;
        transition: all 0.3s;
    }
    
    .filtro-input:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 3px rgba(255,140,0,0.2);
    }
    
    .table-ordenes {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    
    .table-ordenes tbody tr {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(8px);
        border-radius: 16px;
        transition: all 0.3s;
    }
    
    .table-ordenes tbody tr:hover {
        background: rgba(17, 24, 39, 0.8);
        transform: scale(1.01);
    }
    
    .table-ordenes td {
        padding: 16px 20px;
    }
    
    .table-ordenes td:first-child {
        border-top-left-radius: 16px;
        border-bottom-left-radius: 16px;
    }
    
    .table-ordenes td:last-child {
        border-top-right-radius: 16px;
        border-bottom-right-radius: 16px;
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                    Gestión de <span class="text-gradient">Órdenes</span>
                </h1>
                <p class="text-gray-400">Administra todas las órdenes del sistema</p>
            </div>
        </div>

        <!-- Estadísticas rápidas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="stat-card">
                <p class="text-gray-400 text-sm mb-1">Total órdenes</p>
                <p class="text-3xl font-bold text-white">{{ $estadisticas['total'] }}</p>
            </div>
            <div class="stat-card">
                <p class="text-gray-400 text-sm mb-1">Pendientes</p>
                <p class="text-3xl font-bold text-yellow-500">{{ $estadisticas['pendientes'] }}</p>
            </div>
            <div class="stat-card">
                <p class="text-gray-400 text-sm mb-1">Completadas</p>
                <p class="text-3xl font-bold text-green-500">{{ $estadisticas['completados'] }}</p>
            </div>
            <div class="stat-card">
                <p class="text-gray-400 text-sm mb-1">Canceladas</p>
                <p class="text-3xl font-bold text-red-500">{{ $estadisticas['cancelados'] }}</p>
            </div>
        </div>

        <!-- Filtros -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 mb-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Estado</label>
                    <select name="estado" class="filtro-input w-full">
                        <option value="">Todos los estados</option>
                        @foreach($estados as $estado)
                        <option value="{{ $estado }}" {{ request('estado') == $estado ? 'selected' : '' }}>
                            {{ ucfirst($estado) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Fecha inicio</label>
                    <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" class="filtro-input w-full">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Fecha fin</label>
                    <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" class="filtro-input w-full">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Cliente</label>
                    <input type="text" name="cliente" value="{{ request('cliente') }}" placeholder="Nombre del cliente" class="filtro-input w-full">
                </div>
                
                <div class="md:col-span-4 flex justify-end gap-3">
                    <a href="{{ route('admin.ordenes') }}" class="px-6 py-2 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Limpiar
                    </a>
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl hover:scale-105 transition">
                        <i class="fas fa-search mr-2"></i>Filtrar
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabla de órdenes -->
        <div class="bg-gray-800/30 backdrop-blur-sm rounded-3xl p-6 border border-gray-700/50">
            <table class="table-ordenes">
                <thead>
                    <tr>
                        <th class="text-gray-400 text-xs uppercase tracking-wider">Folio</th>
                        <th class="text-gray-400 text-xs uppercase tracking-wider">Cliente</th>
                        <th class="text-gray-400 text-xs uppercase tracking-wider">Fecha</th>
                        <th class="text-gray-400 text-xs uppercase tracking-wider">Total</th>
                        <th class="text-gray-400 text-xs uppercase tracking-wider">Estado</th>
                        <th class="text-gray-400 text-xs uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordenes as $orden)
                    <tr>
                        <td>
                            <span class="font-mono font-bold text-orange-500">#{{ $orden->folio }}</span>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-pink-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ substr($orden->user->name, 0, 1) }}
                                </div>
                                <span class="text-white">{{ $orden->user->name }}</span>
                            </div>
                        </td>
                        <td class="text-gray-400">
                            {{ $orden->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-orange-500 font-bold">
                            ${{ number_format($orden->total, 2) }}
                        </td>
                        <td>
                            <span class="badge-estado 
                                {{ $orden->estado == 'pendiente' ? 'badge-pendiente' : 
                                   ($orden->estado == 'preparando' ? 'badge-preparando' : 
                                   ($orden->estado == 'listo' ? 'badge-listo' : 
                                   ($orden->estado == 'entregado' ? 'badge-entregado' : 'badge-cancelado'))) }}">
                                {{ ucfirst($orden->estado) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.ordenes.show', $orden->id) }}" 
                               class="text-orange-500 hover:text-orange-400 flex items-center gap-1">
                                Ver detalles <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12">
                            <div class="text-6xl mb-4 opacity-30">📋</div>
                            <p class="text-gray-500 text-lg">No hay órdenes registradas</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-8">
            {{ $ordenes->appends(request()->query())->links() }}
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