@extends('layouts.admin')

@section('title', 'Reporte de Ventas')

@section('content')
<style>
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-slide-up {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 24px;
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        padding: 24px;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #ff8c00;
        box-shadow: 0 10px 30px -10px rgba(255,140,0,0.3);
    }
    
    .stat-card-accent {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 24px;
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
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('admin.reportes') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition animate-slide-up">
            <i class="fas fa-arrow-left"></i> Volver a reportes
        </a>

        <!-- Header con filtros -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 animate-slide-up">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                    Reporte de <span class="text-gradient">Ventas</span>
                </h1>
                <p class="text-gray-400 text-lg">Análisis detallado de ventas por período</p>
            </div>
            
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex items-center gap-2">
                    <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" 
                           class="filtro-input">
                    <span class="text-gray-400">a</span>
                    <input type="date" name="fecha_fin" value="{{ $fechaFin }}" 
                           class="filtro-input">
                </div>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl hover:scale-105 transition">
                    <i class="fas fa-search mr-2"></i>Filtrar
                </button>
            </form>
        </div>

        <!-- Tarjetas de resumen -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stat-card stat-card-accent animate-slide-up delay-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-white/80 text-sm mb-1">Total ventas</p>
                        <p class="text-3xl font-bold text-white">${{ number_format($totalVentas, 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-white text-2xl">
                        💰
                    </div>
                </div>
            </div>
            
            <div class="stat-card animate-slide-up delay-2">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Total pedidos</p>
                        <p class="text-3xl font-bold text-white">{{ number_format($totalPedidos) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center text-blue-500 text-2xl">
                        📋
                    </div>
                </div>
            </div>
            
            <div class="stat-card animate-slide-up delay-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Promedio por pedido</p>
                        <p class="text-3xl font-bold text-white">${{ number_format($promedioPorPedido, 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center text-purple-500 text-2xl">
                        📊
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico de ventas por día -->
        <div class="glass-card p-6 mb-8 animate-slide-up delay-2">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                <i class="fas fa-chart-line text-orange-500"></i>
                Ventas por día
            </h2>
            
            @if($ventasPorDia->count() > 0)
                @php
                    $maxVenta = $ventasPorDia->max('total') ?: 1;
                @endphp
                
                <div class="h-80 flex items-end justify-between gap-2 overflow-x-auto pb-4">
                    @foreach($ventasPorDia as $venta)
                    <div class="flex-1 min-w-[60px] flex flex-col items-center group">
                        <div class="relative w-full">
                            <div class="w-full bg-gradient-to-t from-orange-500 to-pink-500 rounded-t-lg transition-all hover:opacity-80" 
                                 style="height: {{ ($venta->total / $maxVenta) * 200 }}px"></div>
                            <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap border border-gray-700">
                                ${{ number_format($venta->total) }}
                            </div>
                        </div>
                        <span class="text-gray-400 text-xs mt-2">{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m') }}</span>
                        <span class="text-gray-500 text-xs">{{ $venta->cantidad }} pedidos</span>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4 opacity-30">📊</div>
                    <p class="text-gray-400">No hay ventas en este período</p>
                </div>
            @endif
        </div>

        <!-- Tabla detallada de ventas por día -->
        <div class="glass-card p-6 animate-slide-up delay-3">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                <i class="fas fa-table text-orange-500"></i>
                Detalle por día
            </h2>
            
            @if($ventasPorDia->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Fecha</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Cantidad pedidos</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-medium">Total ventas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ventasPorDia as $venta)
                        <tr class="border-b border-gray-700/50 hover:bg-gray-700/20 transition">
                            <td class="py-4 px-4 text-white">{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}</td>
                            <td class="py-4 px-4 text-white">{{ $venta->cantidad }}</td>
                            <td class="py-4 px-4 text-orange-500 font-bold">${{ number_format($venta->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-gray-700">
                            <td class="py-4 px-4 text-gray-400 font-bold">Totales</td>
                            <td class="py-4 px-4 text-white font-bold">{{ $ventasPorDia->sum('cantidad') }}</td>
                            <td class="py-4 px-4 text-orange-500 font-bold">${{ number_format($ventasPorDia->sum('total'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-8">No hay datos para mostrar</p>
            @endif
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