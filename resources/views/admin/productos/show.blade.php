@extends('layouts.admin')

@section('title', 'Pedido #' . $pedido->folio)

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón de regresar -->
        <a href="{{ route('admin.pedidos') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver a pedidos
        </a>

        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 rounded-2xl p-6 border border-orange-500/20 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Pedido <span class="text-gradient">#{{ $pedido->folio }}</span>
                    </h1>
                    <p class="text-gray-400">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="flex gap-2">
                    <button onclick="imprimirPedido()" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition flex items-center gap-2">
                        <i class="fas fa-print"></i> Imprimir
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
                        @foreach($pedido->detalles as $detalle)
                        <div class="flex items-center gap-4 pb-4 {{ !$loop->last ? 'border-b border-gray-700' : '' }}">
                            <img src="{{ $detalle->producto->imagen_principal ?? 'https://via.placeholder.com/80x80' }}" 
                                 class="w-16 h-16 object-cover rounded-xl">
                            <div class="flex-1">
                                <h3 class="text-white font-bold">{{ $detalle->producto->nombre }}</h3>
                                <p class="text-gray-400 text-sm">Cantidad: {{ $detalle->cantidad }}</p>
                                @if($detalle->notas)
                                <p class="text-gray-500 text-xs mt-1">Nota: {{ $detalle->notas }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-orange-500 font-bold">${{ number_format($detalle->subtotal, 2) }}</p>
                                <p class="text-gray-500 text-xs">${{ number_format($detalle->precio_unitario, 2) }} c/u</p>
                            </div>
                        </div>
                        @endforeach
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
                                <p class="text-gray-400 text-sm">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @if($pedido->estado != 'pendiente')
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-full flex items-center justify-center text-blue-500">👨‍🍳</div>
                            <div>
                                <p class="text-white font-bold">En preparación</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        @if(in_array($pedido->estado, ['listo', 'entregado']))
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-yellow-500/20 rounded-full flex items-center justify-center text-yellow-500">✅</div>
                            <div>
                                <p class="text-white font-bold">Listo para servir</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        @if($pedido->estado == 'entregado')
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center text-green-500">🏁</div>
                            <div>
                                <p class="text-white font-bold">Entregado</p>
                                <p class="text-gray-400 text-sm">{{ $pedido->fecha_entrega ? \Carbon\Carbon::parse($pedido->fecha_entrega)->format('d/m/Y H:i') : $pedido->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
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
                            <span class="text-white">${{ number_format($pedido->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>IVA (16%)</span>
                            <span class="text-white">${{ number_format($pedido->impuesto, 2) }}</span>
                        </div>
                        @if($pedido->descuento > 0)
                        <div class="flex justify-between text-green-500">
                            <span>Descuento</span>
                            <span>-${{ number_format($pedido->descuento, 2) }}</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-700 pt-3">
                            <div class="flex justify-between text-lg">
                                <span class="text-white font-bold">Total</span>
                                <span class="text-orange-500 font-bold text-2xl">${{ number_format($pedido->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cambiar estado -->
                    <div class="mb-6">
                        <label class="block text-gray-400 mb-2">Cambiar estado</label>
                        <select id="estado-select" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white mb-3">
                            <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="preparando" {{ $pedido->estado == 'preparando' ? 'selected' : '' }}>En preparación</option>
                            <option value="listo" {{ $pedido->estado == 'listo' ? 'selected' : '' }}>Listo</option>
                            <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
                            <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        <button id="btn-actualizar-estado" 
                                class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition">
                            Actualizar estado
                        </button>
                    </div>

                    <!-- Información del cliente -->
                    <div class="space-y-2 pt-4 border-t border-gray-700">
                        <p class="text-gray-400 text-sm">Cliente: <span class="text-white">{{ $pedido->user->name }}</span></p>
                        <p class="text-gray-400 text-sm">Teléfono: <span class="text-white">{{ $pedido->user->telefono ?? 'No especificado' }}</span></p>
                        <p class="text-gray-400 text-sm">Tipo: <span class="text-white">{{ ucfirst($pedido->tipo) }}</span></p>
                        @if($pedido->direccion_entrega)
                        <p class="text-gray-400 text-sm">Dirección: <span class="text-white">{{ $pedido->direccion_entrega }}</span></p>
                        @endif
                        @if($pedido->mesa)
                        <p class="text-gray-400 text-sm">Mesa: <span class="text-white">{{ $pedido->mesa->codigo }}</span></p>
                        @endif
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

@push('scripts')
<script>
    // Función para imprimir
    function imprimirPedido() {
        const contenido = document.querySelector('.bg-gray-800\\/50').cloneNode(true);
        contenido.querySelectorAll('button, form, .flex.gap-2').forEach(el => el.remove());
        
        const ventana = window.open('', '_blank');
        ventana.document.write(`
            <html>
                <head>
                    <title>Pedido #{{ $pedido->folio }}</title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            padding: 30px;
                            background: white;
                            color: black;
                        }
                        .header { 
                            text-align: center; 
                            margin-bottom: 30px;
                            border-bottom: 2px solid #ff8c00;
                            padding-bottom: 20px;
                        }
                        .producto { 
                            margin-bottom: 15px;
                            padding: 10px;
                            border-bottom: 1px solid #eee;
                        }
                        .total { 
                            font-weight: bold; 
                            color: #ff8c00;
                            font-size: 1.2em;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        td {
                            padding: 8px;
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>Cocinita Tany</h1>
                        <h2>Pedido #{{ $pedido->folio }}</h2>
                        <p>Fecha: {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    ${contenido.outerHTML}
                </body>
            </html>
        `);
        ventana.document.close();
        setTimeout(() => {
            ventana.print();
        }, 500);
    }

    // Función para actualizar estado
    document.getElementById('btn-actualizar-estado')?.addEventListener('click', function() {
        const select = document.getElementById('estado-select');
        const estado = select.value;
        const pedidoId = {{ $pedido->id }};
        
        // Mostrar carga
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Actualizando...';
        
        fetch(`/admin/pedidos/${pedidoId}/estado`, {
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
                // Mostrar notificación
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50';
                toast.innerHTML = '✅ Estado actualizado correctamente';
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.remove();
                    location.reload();
                }, 2000);
            } else {
                alert('Error al actualizar el estado');
                this.disabled = false;
                this.innerHTML = 'Actualizar estado';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión');
            this.disabled = false;
            this.innerHTML = 'Actualizar estado';
        });
    });
</script>
@endpush
@endsection