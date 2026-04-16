@extends('layouts.empleado')

@section('title', 'Nueva Comanda')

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
    
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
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
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    /* Estilos de tarjetas */
    .glass-card {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
        transition: all 0.3s ease;
    }
    
    .glass-card:hover {
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.3);
    }
    
    .producto-item {
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,140,0,0.1);
        border-radius: 20px;
        padding: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .producto-item:hover {
        background: rgba(31, 41, 55, 0.8);
        border-color: rgba(255,140,0,0.4);
        transform: translateX(5px) scale(1.01);
    }
    
    .producto-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,140,0,0.1), transparent);
        transition: left 0.6s;
    }
    
    .producto-item:hover::before {
        left: 100%;
    }
    
    .input-moderno {
        background: rgba(55, 65, 81, 0.5);
        border: 2px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 14px 20px;
        color: white;
        transition: all 0.3s;
        font-size: 1rem;
    }
    
    .input-moderno:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 4px rgba(255,140,0,0.2);
        background: rgba(55, 65, 81, 0.8);
    }
    
    .input-moderno::placeholder {
        color: rgba(255,255,255,0.3);
    }
    
    .select-moderno {
        background: rgba(55, 65, 81, 0.5);
        border: 2px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 14px 20px;
        color: white;
        transition: all 0.3s;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23ff8c00'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1.5em;
    }
    
    .select-moderno:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 4px rgba(255,140,0,0.2);
        background-color: rgba(55, 65, 81, 0.8);
    }
    
    .btn-agregar {
        background: linear-gradient(135deg, rgba(255,140,0,0.2), rgba(255,0,128,0.2));
        border: 2px dashed rgba(255,140,0,0.5);
        color: #ff8c00;
        padding: 16px 24px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        width: 100%;
        justify-content: center;
    }
    
    .btn-agregar:hover {
        background: linear-gradient(135deg, rgba(255,140,0,0.3), rgba(255,0,128,0.3));
        border-color: #ff8c00;
        transform: scale(1.02);
        box-shadow: 0 10px 30px -10px rgba(255,140,0,0.4);
    }
    
    .btn-eliminar {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #ef4444;
        border-radius: 50%;
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .btn-eliminar:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: #ef4444;
        transform: scale(1.1) rotate(90deg);
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        padding: 16px 40px;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(255,140,0,0.4);
    }
    
    .btn-submit:hover {
        transform: scale(1.05);
        box-shadow: 0 20px 40px -5px rgba(255,140,0,0.6);
    }
    
    .btn-submit::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-submit:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-cancelar {
        background: transparent;
        border: 2px solid rgba(255,255,255,0.1);
        color: #9ca3af;
        padding: 16px 40px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .btn-cancelar:hover {
        border-color: #ff8c00;
        color: white;
        background: rgba(255,140,0,0.1);
    }
    
    .resumen-card {
        background: linear-gradient(135deg, rgba(255,140,0,0.1), rgba(255,0,128,0.1));
        border-radius: 20px;
        padding: 20px;
        border: 1px solid rgba(255,140,0,0.3);
        margin-top: 20px;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }
</style>

<!-- Formas flotantes de fondo -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('empleado.comandas.index') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-up">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver a comandas
        </a>

        <!-- Header con efecto glass -->
        <div class="glass-card p-8 mb-8 animate-slide-up delay-1">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-4xl shadow-2xl animate-float">
                    📝
                </div>
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                        Nueva <span class="text-gradient">Comanda</span>
                    </h1>
                    <p class="text-gray-400 text-lg">Registra un nuevo pedido para el cliente</p>
                </div>
            </div>
        </div>
        
        <!-- Formulario principal -->
        <div class="glass-card p-8 animate-slide-up delay-2">
            <form id="comandaForm" action="{{ route('empleado.comandas.store') }}" method="POST">
                @csrf
                
                <!-- Selección de mesa -->
                <div class="mb-8">
                    <label class="block text-gray-300 text-lg font-medium mb-3 flex items-center gap-2">
                        <i class="fas fa-chair text-orange-500"></i>
                        Seleccionar Mesa
                    </label>
                    <select name="mesa_id" required class="select-moderno w-full">
                        <option value="" disabled selected>Elige una mesa disponible</option>
                        @foreach($mesas as $mesa)
                        <option value="{{ $mesa->id }}" class="bg-gray-800">
                            🪑 {{ $mesa->codigo }} · Capacidad: {{ $mesa->capacidad }} personas · {{ $mesa->ubicacion ?? 'Interior' }}
                        </option>
                        @endforeach
                    </select>
                    @if($mesas->isEmpty())
                    <p class="text-yellow-500 text-sm mt-2 flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        No hay mesas libres disponibles en este momento
                    </p>
                    @endif
                </div>
                
                <!-- Productos -->
                <div class="mb-8">
                    <label class="block text-gray-300 text-lg font-medium mb-3 flex items-center gap-2">
                        <i class="fas fa-utensils text-orange-500"></i>
                        Productos
                    </label>
                    
                    <div id="productos-container" class="space-y-4">
                        <div class="producto-item">
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <select name="productos[0][id]" class="select-moderno w-full" required>
                                        <option value="" disabled selected>Seleccionar producto</option>
                                        @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}" class="bg-gray-800">
                                            🍽️ {{ $producto->nombre }} · ${{ number_format($producto->precio, 2) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Cant:</span>
                                        <input type="number" name="productos[0][cantidad]" min="1" value="1" 
                                               class="input-moderno w-28 pl-14 text-center">
                                    </div>
                                    <button type="button" class="remove-producto btn-eliminar" style="{{ $productos->count() <= 1 ? 'display: none;' : '' }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3 hidden notas-container">
                                <input type="text" name="productos[0][notas]" placeholder="Notas para este producto (ej. sin cebolla)" 
                                       class="input-moderno w-full text-sm">
                            </div>
                            <div class="flex justify-end mt-2">
                                <button type="button" class="text-xs text-gray-500 hover:text-orange-500 transition agregar-notas">
                                    <i class="fas fa-plus mr-1"></i> Agregar notas
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" id="agregar-producto" class="btn-agregar mt-6">
                        <i class="fas fa-plus-circle text-xl"></i>
                        Agregar otro producto
                    </button>
                </div>
                
                <!-- Notas generales -->
                <div class="mb-8">
                    <label class="block text-gray-300 text-lg font-medium mb-3 flex items-center gap-2">
                        <i class="fas fa-comment-dots text-orange-500"></i>
                        Notas generales
                    </label>
                    <textarea name="notas" rows="4" class="input-moderno w-full" 
                              placeholder="Instrucciones especiales para toda la orden..."></textarea>
                </div>
                
                <!-- Resumen en tiempo real -->
                <div class="resumen-card mb-8" id="resumen-card" style="display: none;">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-calculator text-orange-500"></i>
                        Resumen del pedido
                    </h3>
                    <div id="productos-resumen" class="space-y-2 mb-4">
                        <!-- Aquí se llenará con JS -->
                    </div>
                    <div class="border-t border-orange-500/30 pt-4 mt-4">
                        <div class="flex justify-between items-center text-lg">
                            <span class="text-gray-400">Subtotal:</span>
                            <span class="text-white font-bold" id="resumen-subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-lg">
                            <span class="text-gray-400">IVA (16%):</span>
                            <span class="text-white" id="resumen-iva">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-2xl font-bold mt-2">
                            <span class="text-gradient">Total:</span>
                            <span class="text-orange-500" id="resumen-total">$0.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div class="flex flex-col sm:flex-row justify-end gap-4 mt-8 pt-6 border-t border-gray-700">
                    <a href="{{ route('empleado.comandas.index') }}" class="btn-cancelar text-center">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check-circle mr-2"></i>
                        Crear Comanda
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let productoIndex = 1;
    
    // Función para actualizar resumen
    function actualizarResumen() {
        const items = document.querySelectorAll('.producto-item');
        const resumenCard = document.getElementById('resumen-card');
        const productosResumen = document.getElementById('productos-resumen');
        let subtotal = 0;
        let htmlResumen = '';
        
        items.forEach((item, index) => {
            const select = item.querySelector('select');
            const cantidad = parseInt(item.querySelector('input[type="number"]').value) || 1;
            
            if (select.value) {
                const option = select.options[select.selectedIndex];
                const nombre = option.text.split('·')[0].replace('🍽️', '').trim();
                const precio = parseFloat(option.dataset.precio) || 0;
                const subtotalItem = precio * cantidad;
                subtotal += subtotalItem;
                
                htmlResumen += `
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">${cantidad}x ${nombre}</span>
                        <span class="text-white">$${subtotalItem.toFixed(2)}</span>
                    </div>
                `;
            }
        });
        
        if (subtotal > 0) {
            const iva = subtotal * 0.16;
            const total = subtotal + iva;
            
            productosResumen.innerHTML = htmlResumen;
            document.getElementById('resumen-subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('resumen-iva').textContent = '$' + iva.toFixed(2);
            document.getElementById('resumen-total').textContent = '$' + total.toFixed(2);
            resumenCard.style.display = 'block';
        } else {
            resumenCard.style.display = 'none';
        }
    }
    
    // Función para agregar evento de notas
    function agregarEventoNotas(btn) {
        btn.addEventListener('click', function() {
            const container = this.closest('.producto-item').querySelector('.notas-container');
            if (container.classList.contains('hidden')) {
                container.classList.remove('hidden');
                this.innerHTML = '<i class="fas fa-minus mr-1"></i> Quitar notas';
            } else {
                container.classList.add('hidden');
                container.querySelector('input').value = '';
                this.innerHTML = '<i class="fas fa-plus mr-1"></i> Agregar notas';
            }
        });
    }
    
    // Agregar producto
    document.getElementById('agregar-producto').addEventListener('click', function() {
        const container = document.getElementById('productos-container');
        const newItem = document.createElement('div');
        newItem.className = 'producto-item';
        newItem.innerHTML = `
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <select name="productos[${productoIndex}][id]" class="select-moderno w-full" required>
                        <option value="" disabled selected>Seleccionar producto</option>
                        @foreach($productos as $producto)
                        <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}" class="bg-gray-800">
                            🍽️ {{ $producto->nombre }} · ${{ number_format($producto->precio, 2) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Cant:</span>
                        <input type="number" name="productos[${productoIndex}][cantidad]" min="1" value="1" 
                               class="input-moderno w-28 pl-14 text-center">
                    </div>
                    <button type="button" class="remove-producto btn-eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="mt-3 hidden notas-container">
                <input type="text" name="productos[${productoIndex}][notas]" placeholder="Notas para este producto (ej. sin cebolla)" 
                       class="input-moderno w-full text-sm">
            </div>
            <div class="flex justify-end mt-2">
                <button type="button" class="text-xs text-gray-500 hover:text-orange-500 transition agregar-notas">
                    <i class="fas fa-plus mr-1"></i> Agregar notas
                </button>
            </div>
        `;
        container.appendChild(newItem);
        
        // Mostrar botón eliminar en todos los items
        document.querySelectorAll('.remove-producto').forEach(btn => {
            btn.style.display = 'flex';
        });
        
        // Agregar eventos
        const removeBtn = newItem.querySelector('.remove-producto');
        removeBtn.addEventListener('click', function() {
            if (document.querySelectorAll('.producto-item').length > 1) {
                this.closest('.producto-item').remove();
                if (document.querySelectorAll('.producto-item').length === 1) {
                    document.querySelector('.remove-producto').style.display = 'none';
                }
                actualizarResumen();
            }
        });
        
        const notasBtn = newItem.querySelector('.agregar-notas');
        agregarEventoNotas(notasBtn);
        
        newItem.querySelectorAll('select, input[type="number"]').forEach(input => {
            input.addEventListener('change', actualizarResumen);
            input.addEventListener('input', actualizarResumen);
        });
        
        productoIndex++;
        actualizarResumen();
    });
    
    // Eventos para el primer producto
    document.querySelectorAll('.remove-producto').forEach(btn => {
        btn.addEventListener('click', function() {
            if (document.querySelectorAll('.producto-item').length > 1) {
                this.closest('.producto-item').remove();
                if (document.querySelectorAll('.producto-item').length === 1) {
                    document.querySelector('.remove-producto').style.display = 'none';
                }
                actualizarResumen();
            }
        });
    });
    
    document.querySelectorAll('.agregar-notas').forEach(btn => {
        agregarEventoNotas(btn);
    });
    
    document.querySelectorAll('.producto-item select, .producto-item input[type="number"]').forEach(input => {
        input.addEventListener('change', actualizarResumen);
        input.addEventListener('input', actualizarResumen);
    });
    
    // Ocultar botón eliminar si solo hay un producto
    if (document.querySelectorAll('.producto-item').length === 1) {
        document.querySelector('.remove-producto').style.display = 'none';
    }
</script>
@endpush
@endsection