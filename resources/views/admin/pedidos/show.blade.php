@extends('layouts.admin')

@section('title', 'Detalle del Pedido')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón de regresar -->
        <a href="{{ route('admin.pedidos') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 transition mb-6">
            <i class="fas fa-arrow-left"></i> Volver a pedidos
        </a>

        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 rounded-2xl p-6 border border-orange-500/20 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Pedido <span class="text-gradient">#PED-00{{ $id ?? 1 }}</span>
                    </h1>
                    <p class="text-gray-400">{{ now()->format('d/m/Y H:i') }}</p>
                </div>
                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-print mr-2"></i>Imprimir
                    </button>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Información del pedido -->
            <div class="md:col-span-2 space-y-6">
                <!-- Productos -->
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4">Productos</h2>
                    <div class="space-y-4">
                        @for($i = 1; $i <= 3; $i++)
                        <div class="flex items-center gap-4 pb-4 {{ $i < 3 ? 'border-b border-gray-700' : '' }}">
                            <img src="https://via.placeholder.com/80x80?text=Producto+{{ $i }}" 
                                 class="w-16 h-16 object-cover rounded-xl">
                            <div class="flex-1">
                                <h3 class="text-white font-bold">Producto Demo {{ $i }}</h3>
                                <p class="text-gray-400 text-sm">Cantidad: {{ rand(1, 3) }}</p>
                                @if($i == 2)
                                <p class="text-gray-500 text-xs mt-1">Nota: Sin cebolla</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-orange-500 font-bold">${{ number_format(rand(80, 200), 2) }}</p>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>

                <!-- Historial de estados -->
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4">Historial del pedido</h2>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center text-green-500">✓</div>
                            <div>
                                <p class="text-white font-bold">Pedido recibido</p>
                                <p class="text-gray-400 text-sm">{{ now()->subHours(2)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-full flex items-center justify-center text-blue-500">👨‍🍳</div>
                            <div>
                                <p class="text-white font-bold">En preparación</p>
                                <p class="text-gray-400 text-sm">{{ now()->subHours(1)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-yellow-500/20 rounded-full flex items-center justify-center text-yellow-500">⏳</div>
                            <div>
                                <p class="text-white font-bold">Listo para servir</p>
                                <p class="text-gray-400 text-sm">Pendiente</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen y acciones -->
            <div class="md:col-span-1">
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-4">Resumen</h2>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal</span>
                            <span class="text-white">$450.00</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>IVA (16%)</span>
                            <span class="text-white">$72.00</span>
                        </div>
                        <div class="border-t border-gray-700 pt-3">
                            <div class="flex justify-between text-lg">
                                <span class="text-white font-bold">Total</span>
                                <span class="text-orange-500 font-bold text-2xl">$522.00</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-400 mb-2">Cambiar estado</label>
                        <select class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white mb-3">
                            <option value="pendiente">Pendiente</option>
                            <option value="preparando" selected>En preparación</option>
                            <option value="listo">Listo</option>
                            <option value="entregado">Entregado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                        <button class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition">
                            Actualizar estado
                        </button>
                    </div>

                    <div class="space-y-2">
                        <p class="text-gray-400 text-sm">Cliente: <span class="text-white">Juan Pérez</span></p>
                        <p class="text-gray-400 text-sm">Teléfono: <span class="text-white">555-123-4567</span></p>
                        <p class="text-gray-400 text-sm">Tipo: <span class="text-white">A domicilio</span></p>
                        <p class="text-gray-400 text-sm">Dirección: <span class="text-white">Av. Principal #123</span></p>
                    </div>
                </div>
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