@extends('layouts.admin')

@section('title', 'Orden #' . $orden->folio)

@section('content')
<style>
    .info-card {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 24px;
        padding: 24px;
    }
    
    .producto-item {
        background: rgba(31, 41, 55, 0.5);
        border: 1px solid rgba(255,140,0,0.1);
        border-radius: 16px;
        padding: 16px;
        transition: all 0.3s;
    }
    
    .producto-item:hover {
        background: rgba(31, 41, 55, 0.8);
        border-color: #ff8c00;
        transform: translateX(5px);
    }
    
    .badge-estado {
        padding: 8px 24px;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('admin.ordenes') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver a órdenes
        </a>

        <!-- Header -->
        <div class="info-card mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Orden <span class="text-gradient">#{{ $orden->folio }}</span>
                    </h1>
                    <p class="text-gray-400">{{ $orden->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="flex gap-3">
                    <span class="badge-estado 
                        {{ $orden->estado == 'pendiente' ? 'bg-yellow-500/20 text-yellow-500 border border-yellow-500/30' : 
                           ($orden->estado == 'preparando' ? 'bg-blue-500/20 text-blue-500 border border-blue-500/30' : 
                           ($orden->estado == 'listo' ? 'bg-green-500/20 text-green-500 border border-green-500/30' : 
                           ($orden->estado == 'entregado' ? 'bg-purple-500/20 text-purple-500 border border-purple-500/30' : 
                           'bg-red-500/20 text-red-500 border border-red-500/30'))) }}">
                        <i class="fas 
                            {{ $orden->estado == 'pendiente' ? 'fa-clock' : 
                               ($orden->estado == 'preparando' ? 'fa-fire' : 
                               ($orden->estado == 'listo' ? 'fa-check-circle' : 
                               ($orden->estado == 'entregado' ? 'fa-check-double' : 'fa-times-circle'))) }} mr-2"></i>
                        {{ ucfirst($orden->estado) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Columna izquierda: Productos -->
            <div class="lg:col-span-2 space-y-6">
                <div class="info-card">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <i class="fas fa-utensils text-orange-500"></i>
                        Productos ({{ $productosUnicos }} tipos, {{ $totalProductos }} unidades)
                    </h2>
                    
                    <div class="space-y-3">
                        @foreach($orden->detalles as $detalle)
                        <div class="producto-item flex items-center gap-4">
                            <img src="{{ $detalle->producto->imagen_principal ?? 'https://via.placeholder.com/60x60' }}" 
                                 class="w-16 h-16 object-cover rounded-xl">
                            <div class="flex-1">
                                <h3 class="text-white font-bold">{{ $detalle->producto->nombre }}</h3>
                                <p class="text-gray-400 text-sm">Cantidad: {{ $detalle->cantidad }}</p>
                                @if($detalle->notas)
                                <p class="text-gray-500 text-xs mt-1">
                                    <i class="fas fa-comment"></i> {{ $detalle->notas }}
                                </p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-orange-500 font-bold text-lg">${{ number_format($detalle->subtotal, 2) }}</p>
                                <p class="text-gray-500 text-xs">${{ number_format($detalle->precio_unitario, 2) }} c/u</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Columna derecha: Información y acciones -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Resumen -->
                <div class="info-card">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-calculator text-orange-500"></i>
                        Resumen
                    </h2>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal</span>
                            <span class="text-white">${{ number_format($orden->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>IVA (16%)</span>
                            <span class="text-white">${{ number_format($orden->impuesto, 2) }}</span>
                        </div>
                        @if($orden->descuento > 0)
                        <div class="flex justify-between text-green-500">
                            <span>Descuento</span>
                            <span>-${{ number_format($orden->descuento, 2) }}</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-700 pt-3">
                            <div class="flex justify-between text-xl">
                                <span class="text-white font-bold">Total</span>
                                <span class="text-orange-500 font-bold">${{ number_format($orden->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cambiar estado -->
                    <div class="mb-6">
                        <label class="block text-gray-400 text-sm mb-2">Cambiar estado</label>
                        <select id="estado-select" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white mb-3">
                            <option value="pendiente" {{ $orden->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="preparando" {{ $orden->estado == 'preparando' ? 'selected' : '' }}>En preparación</option>
                            <option value="listo" {{ $orden->estado == 'listo' ? 'selected' : '' }}>Listo</option>
                            <option value="entregado" {{ $orden->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
                            <option value="cancelado" {{ $orden->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        <button onclick="cambiarEstado({{ $orden->id }})" 
                                class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition">
                            Actualizar estado
                        </button>
                    </div>

                    <!-- Información del cliente -->
                    <div class="pt-4 border-t border-gray-700">
                        <h3 class="text-white font-bold mb-3">Información del cliente</h3>
                        <p class="text-gray-400 text-sm mb-1">Nombre: <span class="text-white">{{ $orden->user->name }}</span></p>
                        <p class="text-gray-400 text-sm mb-1">Email: <span class="text-white">{{ $orden->user->email }}</span></p>
                        @if($orden->user->telefono)
                        <p class="text-gray-400 text-sm mb-1">Teléfono: <span class="text-white">{{ $orden->user->telefono }}</span></p>
                        @endif
                    </div>

                    <!-- Información de entrega -->
                    @if($orden->mesa || $orden->direccion_entrega)
                    <div class="pt-4 border-t border-gray-700">
                        <h3 class="text-white font-bold mb-3">Información de entrega</h3>
                        @if($orden->mesa)
                        <p class="text-gray-400 text-sm mb-1">Mesa: <span class="text-white">{{ $orden->mesa->codigo }}</span></p>
                        @endif
                        <p class="text-gray-400 text-sm mb-1">Tipo: <span class="text-white">{{ ucfirst($orden->tipo) }}</span></p>
                        @if($orden->direccion_entrega)
                        <p class="text-gray-400 text-sm">Dirección: <span class="text-white">{{ $orden->direccion_entrega }}</span></p>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function cambiarEstado(ordenId) {
        const estado = document.getElementById('estado-select').value;
        
        fetch(`/admin/ordenes/${ordenId}/estado`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ estado: estado })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
</script>
@endpush

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection