@extends('layouts.empleado')

@section('title', 'Gestión de Mesas')

@section('content')
<style>
    /* Animaciones */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(255,140,0,0.2); }
        50% { box-shadow: 0 0 40px rgba(255,140,0,0.5); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 3s ease-in-out infinite;
    }
    
    .animate-slide-up {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .animate-slide-left {
        animation: slideInLeft 0.6s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    .delay-4 { animation-delay: 0.4s; opacity: 0; }
    
    /* Estilos de mesas */
    .mesa-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        backdrop-filter: blur(10px);
        cursor: pointer;
    }
    
    .mesa-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.8s;
        z-index: 1;
    }
    
    .mesa-card:hover::before {
        left: 100%;
    }
    
    .mesa-card:hover {
        transform: translateY(-12px) scale(1.02);
    }
    
    .mesa-libre {
        background: rgba(16, 185, 129, 0.1);
        border: 2px solid rgba(16, 185, 129, 0.3);
        box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.3);
    }
    
    .mesa-libre:hover {
        border-color: #10b981;
        box-shadow: 0 20px 40px -10px rgba(16, 185, 129, 0.5);
    }
    
    .mesa-ocupada {
        background: rgba(245, 158, 11, 0.1);
        border: 2px solid rgba(245, 158, 11, 0.3);
        box-shadow: 0 10px 30px -10px rgba(245, 158, 11, 0.3);
    }
    
    .mesa-ocupada:hover {
        border-color: #f59e0b;
        box-shadow: 0 20px 40px -10px rgba(245, 158, 11, 0.5);
    }
    
    .mesa-reservada {
        background: rgba(59, 130, 246, 0.1);
        border: 2px solid rgba(59, 130, 246, 0.3);
        box-shadow: 0 10px 30px -10px rgba(59, 130, 246, 0.3);
    }
    
    .mesa-reservada:hover {
        border-color: #3b82f6;
        box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.5);
    }
    
    .mesa-numero {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
        background: linear-gradient(135deg, white, #e5e7eb);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .badge-estado {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(5px);
    }
    
    .badge-libre {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-ocupada {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .badge-reservada {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .btn-mesa {
        padding: 12px 20px;
        border-radius: 16px;
        font-weight: 600;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        width: 100%;
        text-align: center;
        border: none;
        cursor: pointer;
    }
    
    .btn-mesa::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-mesa:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-mesa:hover {
        transform: scale(1.05);
    }
    
    .btn-ocupar {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
    }
    
    .btn-liberar {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        box-shadow: 0 10px 20px -5px rgba(245, 158, 11, 0.4);
    }
    
    .btn-comanda {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
    }
    
    .stats-card {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 24px;
        padding: 20px;
        transition: all 0.3s;
    }
    
    .stats-card:hover {
        border-color: #ff8c00;
        transform: translateY(-5px);
        box-shadow: 0 20px 30px -10px rgba(255,140,0,0.3);
    }
    
    .glass-card {
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
    }
    
    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.8);
        backdrop-filter: blur(5px);
        z-index: 1000;
        display: none;
        justify-content: center;
        align-items: center;
    }
    
    .modal-content {
        background: rgba(17, 24, 39, 0.95);
        backdrop-filter: blur(12px);
        border: 2px solid rgba(255,140,0,0.3);
        border-radius: 32px;
        padding: 30px;
        max-width: 400px;
        width: 90%;
        animation: slideInUp 0.3s ease-out;
    }
</style>

<!-- Formas flotantes de fondo -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('empleado.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver al Dashboard
        </a>

        <!-- Header -->
        <div class="glass-card p-8 mb-8 animate-slide-up delay-1">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-4xl shadow-2xl animate-float">
                        🪑
                    </div>
                    <div>
                        <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                            Gestión de <span class="text-gradient">Mesas</span>
                        </h1>
                        <p class="text-gray-400 text-lg">Visualiza y administra el estado de las mesas</p>
                    </div>
                </div>
                
                <!-- Estadísticas rápidas -->
                <div class="flex gap-4">
                    <div class="stats-card text-center">
                        <span class="text-3xl font-bold text-green-500">{{ $mesas->where('estado', 'libre')->count() }}</span>
                        <p class="text-gray-400 text-sm">Libres</p>
                    </div>
                    <div class="stats-card text-center">
                        <span class="text-3xl font-bold text-orange-500">{{ $mesas->where('estado', 'ocupada')->count() }}</span>
                        <p class="text-gray-400 text-sm">Ocupadas</p>
                    </div>
                    <div class="stats-card text-center">
                        <span class="text-3xl font-bold text-blue-500">{{ $mesas->where('estado', 'reservada')->count() }}</span>
                        <p class="text-gray-400 text-sm">Reservadas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid de mesas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($mesas as $index => $mesa)
            <div class="mesa-card {{ $mesa->estado == 'libre' ? 'mesa-libre' : ($mesa->estado == 'ocupada' ? 'mesa-ocupada' : 'mesa-reservada') }} p-6 animate-slide-up delay-{{ ($index % 4) + 1 }}"
                 onclick="mostrarDetalles({{ $mesa->id }})">
                
                <!-- Número de mesa grande -->
                <div class="text-center mb-4">
                    <div class="mesa-numero">{{ $mesa->codigo }}</div>
                </div>
                
                <!-- Icono según estado -->
                <div class="text-center mb-4">
                    @if($mesa->estado == 'libre')
                        <div class="text-5xl animate-float">🟢</div>
                    @elseif($mesa->estado == 'ocupada')
                        <div class="text-5xl animate-pulse-glow">🟠</div>
                    @else
                        <div class="text-5xl">🔵</div>
                    @endif
                </div>
                
                <!-- Información -->
                <div class="text-center mb-4">
                    <p class="text-gray-300 text-sm">
                        <i class="fas fa-users mr-1"></i> Capacidad: {{ $mesa->capacidad }} personas
                    </p>
                    <p class="text-gray-400 text-xs mt-1">
                        <i class="fas fa-map-pin mr-1"></i> {{ $mesa->ubicacion ?? 'Interior' }}
                    </p>
                </div>
                
                <!-- Badge de estado -->
                <div class="text-center mb-4">
                    <span class="badge-estado {{ $mesa->estado == 'libre' ? 'badge-libre' : ($mesa->estado == 'ocupada' ? 'badge-ocupada' : 'badge-reservada') }}">
                        @if($mesa->estado == 'libre')
                            <i class="fas fa-check-circle"></i> Libre
                        @elseif($mesa->estado == 'ocupada')
                            <i class="fas fa-chair"></i> Ocupada
                        @else
                            <i class="fas fa-clock"></i> Reservada
                        @endif
                    </span>
                </div>
                
                <!-- Botones de acción (se muestran al hacer hover) -->
                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 space-y-2 mt-4" id="acciones-{{ $mesa->id }}" style="display: none;">
                    @if($mesa->estado == 'libre')
                        <button onclick="event.stopPropagation(); ocuparMesa({{ $mesa->id }})" 
                                class="btn-mesa btn-ocupar">
                            <i class="fas fa-check-circle mr-2"></i> Ocupar mesa
                        </button>
                    @elseif($mesa->estado == 'ocupada')
                        <button onclick="event.stopPropagation(); liberarMesa({{ $mesa->id }})" 
                                class="btn-mesa btn-liberar">
                            <i class="fas fa-undo-alt mr-2"></i> Liberar mesa
                        </button>
                        <a href="{{ route('empleado.comandas.create', ['mesa_id' => $mesa->id]) }}" 
                           onclick="event.stopPropagation()"
                           class="btn-mesa btn-comanda inline-block">
                            <i class="fas fa-plus-circle mr-2"></i> Tomar comanda
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 glass-card">
                <div class="text-8xl mb-6 opacity-30">🪑</div>
                <h3 class="text-2xl font-bold text-white mb-3">No hay mesas configuradas</h3>
                <p class="text-gray-400 text-lg">Contacta al administrador para configurar las mesas</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal para ocupar mesa -->
<div id="modal-ocupar" class="modal-overlay">
    <div class="modal-content">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
            <i class="fas fa-chair text-orange-500"></i>
            Ocupar Mesa <span id="modal-mesa-codigo"></span>
        </h2>
        
        <form id="form-ocupar">
            @csrf
            <input type="hidden" id="modal-mesa-id">
            
            <div class="mb-6">
                <label class="block text-gray-400 mb-2 text-sm">Número de personas</label>
                <div class="relative">
                    <i class="fas fa-users absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    <input type="number" id="modal-personas" min="1" max="12" value="2" 
                           class="w-full bg-gray-700/50 border border-gray-600 rounded-xl py-4 pl-12 pr-4 text-white focus:border-orange-500 focus:outline-none">
                </div>
                <p class="text-gray-500 text-xs mt-2">Máximo 12 personas por mesa</p>
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="cerrarModal()" 
                        class="flex-1 py-3 border border-gray-600 text-gray-400 rounded-xl hover:bg-gray-700 transition">
                    Cancelar
                </button>
                <button type="submit" 
                        class="flex-1 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                    Confirmar
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .mesa-card {
        cursor: pointer;
    }
    
    .mesa-card:hover #acciones-{{ $mesa->id }} {
        display: block !important;
    }
</style>

@push('scripts')
<script>
    let mesaSeleccionada = null;

    function mostrarDetalles(mesaId) {
        // Aquí puedes mostrar más detalles de la mesa si lo deseas
        console.log('Mesa seleccionada:', mesaId);
    }

    function ocuparMesa(mesaId) {
        event.stopPropagation();
        const mesaCard = event.target.closest('.mesa-card');
        const codigo = mesaCard.querySelector('.mesa-numero').textContent;
        
        document.getElementById('modal-mesa-id').value = mesaId;
        document.getElementById('modal-mesa-codigo').textContent = codigo;
        document.getElementById('modal-ocupar').style.display = 'flex';
    }

    function cerrarModal() {
        document.getElementById('modal-ocupar').style.display = 'none';
    }

    document.getElementById('form-ocupar').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const mesaId = document.getElementById('modal-mesa-id').value;
        const personas = document.getElementById('modal-personas').value;
        
        fetch(`/empleado/mesas/${mesaId}/ocupar`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ numero_personas: personas })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                cerrarModal();
                location.reload();
            } else {
                alert(data.error || 'Error al ocupar mesa');
            }
        });
    });

    function liberarMesa(mesaId) {
        event.stopPropagation();
        if (!confirm('¿Estás seguro de liberar esta mesa?')) return;
        
        fetch(`/empleado/mesas/${mesaId}/liberar`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }

    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        const modal = document.getElementById('modal-ocupar');
        if (event.target === modal) {
            cerrarModal();
        }
    }
</script>
@endpush
@endsection