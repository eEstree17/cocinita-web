@extends('layouts.empleado')

@section('title', 'Comandas')

@section('content')
<style>
    .comanda-card {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    
    .comanda-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.4);
    }
    
    .comanda-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #ff8c00, #ff0080, transparent);
        transition: left 0.6s;
    }
    
    .comanda-card:hover::before {
        left: 100%;
    }
    
    .status-badge {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .status-pendiente {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .status-preparando {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .status-listo {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-entregado {
        background: rgba(139, 92, 246, 0.15);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }
    
    .filtro-btn {
        transition: all 0.2s;
    }
    
    .filtro-btn.active {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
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
        <a href="{{ route('empleado.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 transition mb-6">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white">
                    Gestión de <span class="text-gradient">Comandas</span>
                </h1>
                <p class="text-gray-400 mt-2">Total: <span class="text-white font-bold">{{ $comandas ? $comandas->total() : 0 }}</span> comandas</p>
            </div>
            <a href="{{ route('empleado.comandas.create') }}" 
               class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Nueva Comanda
            </a>
        </div>

        <!-- Filtros por estado (con JavaScript) -->
        <div class="flex flex-wrap gap-2 mb-6" id="filtros-container">
            <button class="filtro-btn px-5 py-2 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition" data-estado="todos">
                Todos
            </button>
            <button class="filtro-btn px-5 py-2 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition" data-estado="pendiente">
                Pendientes
            </button>
            <button class="filtro-btn px-5 py-2 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition" data-estado="preparando">
                En preparación
            </button>
            <button class="filtro-btn px-5 py-2 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition" data-estado="listo">
                Listas
            </button>
            <button class="filtro-btn px-5 py-2 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition" data-estado="entregado">
                Entregadas
            </button>
        </div>

        <!-- Grid de comandas (DATOS REALES) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="comandas-grid">
            @forelse($comandas as $comanda)
            <div class="comanda-card bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden hover:border-orange-500/30 transition comanda-item" data-estado="{{ $comanda->estado }}">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-white">Comanda #{{ $comanda->folio }}</h3>
                            <p class="text-gray-400 text-sm">
                                <i class="far fa-clock mr-1"></i> {{ $comanda->created_at->format('d/m/Y H:i') }}
                            </p>
                            @if($comanda->mesa)
                            <p class="text-gray-500 text-xs mt-1">Mesa: {{ $comanda->mesa->codigo }}</p>
                            @endif
                        </div>
                        <span class="status-badge 
                            {{ $comanda->estado == 'pendiente' ? 'status-pendiente' : 
                               ($comanda->estado == 'preparando' ? 'status-preparando' : 
                               ($comanda->estado == 'listo' ? 'status-listo' : 'status-entregado')) }}">
                            <i class="fas 
                                {{ $comanda->estado == 'pendiente' ? 'fa-clock' : 
                                   ($comanda->estado == 'preparando' ? 'fa-fire' : 
                                   ($comanda->estado == 'listo' ? 'fa-check-circle' : 'fa-check-double')) }}"></i>
                            {{ ucfirst($comanda->estado) }}
                        </span>
                    </div>
                    
                    <div class="space-y-2 mb-4 max-h-32 overflow-y-auto">
                        @foreach($comanda->detalles->take(3) as $detalle)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-300">{{ $detalle->cantidad }}x {{ $detalle->producto->nombre }}</span>
                            <span class="text-orange-500">${{ number_format($detalle->subtotal, 2) }}</span>
                        </div>
                        @endforeach
                        @if($comanda->detalles->count() > 3)
                        <p class="text-gray-500 text-xs text-center">+{{ $comanda->detalles->count() - 3 }} productos más</p>
                        @endif
                    </div>
                    
                    <div class="flex justify-between items-center pt-4 border-t border-gray-700">
                        <div>
                            <span class="text-gray-400 text-xs">Total</span>
                            <span class="text-white font-bold text-lg ml-2">${{ number_format($comanda->total, 2) }}</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('empleado.comandas.edit', $comanda->id) }}" 
                               class="p-2 text-blue-500 hover:bg-blue-500/10 rounded-lg transition"
                               title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('empleado.comandas.show', $comanda->id) }}" 
                               class="p-2 text-green-500 hover:bg-green-500/10 rounded-lg transition"
                               title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(in_array($comanda->estado, ['pendiente', 'preparando']))
                            <form action="{{ route('empleado.comandas.destroy', $comanda->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('¿Cancelar esta comanda?')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 text-red-500 hover:bg-red-500/10 rounded-lg transition"
                                        title="Cancelar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="text-8xl mb-6 opacity-30">📋</div>
                <h3 class="text-2xl font-bold text-white mb-3">No hay comandas registradas</h3>
                <p class="text-gray-400 text-lg mb-6">Crea una nueva comanda para comenzar</p>
                <a href="{{ route('empleado.comandas.create') }}" 
                   class="inline-block px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                    + Nueva Comanda
                </a>
            </div>
            @endforelse
        </div>

        <!-- Paginación -->
        <div class="mt-8">
            {{ $comandas->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Filtrado por estado
    document.querySelectorAll('.filtro-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const estado = this.dataset.estado;
            
            // Actualizar clases activas
            document.querySelectorAll('.filtro-btn').forEach(b => {
                b.classList.remove('active', 'bg-gradient-to-r', 'from-orange-500', 'to-pink-500', 'text-white');
                b.classList.add('bg-gray-800', 'text-gray-300');
            });
            this.classList.remove('bg-gray-800', 'text-gray-300');
            this.classList.add('active', 'bg-gradient-to-r', 'from-orange-500', 'to-pink-500', 'text-white');
            
            // Filtrar comandas
            document.querySelectorAll('.comanda-item').forEach(item => {
                if (estado === 'todos' || item.dataset.estado === estado) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
@endsection