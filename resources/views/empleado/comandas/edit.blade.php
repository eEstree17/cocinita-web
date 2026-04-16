@extends('layouts.empleado')

@section('title', 'Editar Comanda')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón de regresar -->
        <a href="{{ route('empleado.comandas.index') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 transition mb-6">
            <i class="fas fa-arrow-left"></i> Volver a comandas
        </a>

        <h1 class="text-3xl font-bold text-white mb-8">
            Editar <span class="text-gradient">Comanda #COM-00{{ $id ?? 1 }}</span>
        </h1>
        
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
            <form id="comandaForm" action="{{ route('empleado.comandas.update', $id ?? 1) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-6">
                    <label class="block text-gray-400 mb-2">Mesa</label>
                    <select name="mesa_id" required class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                        <option value="1" selected>Mesa 1 (Cap. 2)</option>
                        <option value="2">Mesa 2 (Cap. 4)</option>
                        <option value="3">Mesa 3 (Cap. 4)</option>
                        <option value="4">Mesa 4 (Cap. 6)</option>
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-400 mb-2">Productos</label>
                    <div id="productos-container" class="space-y-4">
                        @for($i = 1; $i <= 2; $i++)
                        <div class="producto-item flex gap-4">
                            <select name="productos[{{ $i-1 }}][id]" class="flex-1 bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                                <option value="1" {{ $i == 1 ? 'selected' : '' }}>Chilaquiles Verdes - $89.00</option>
                                <option value="2" {{ $i == 2 ? 'selected' : '' }}>Tacos al Pastor - $120.00</option>
                                <option value="3">Enchiladas de Mole - $135.00</option>
                                <option value="4">Huevos Rancheros - $95.00</option>
                            </select>
                            <input type="number" name="productos[{{ $i-1 }}][cantidad]" min="1" value="{{ $i }}" 
                                   class="w-24 bg-gray-700 border border-gray-600 rounded-xl p-3 text-white text-center">
                            <button type="button" class="remove-producto text-red-500 hover:text-red-400 p-3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        @endfor
                    </div>
                    
                    <button type="button" id="agregar-producto" class="mt-4 text-orange-500 hover:text-orange-400">
                        <i class="fas fa-plus mr-2"></i>Agregar otro producto
                    </button>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-400 mb-2">Notas</label>
                    <textarea name="notas" rows="3" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">Cliente prefiere tortillas de maíz</textarea>
                </div>

                <!-- Resumen actualizado en tiempo real -->
                <div class="bg-gray-700/30 rounded-xl p-4 mb-6">
                    <h3 class="text-white font-bold mb-2">Resumen del pedido</h3>
                    <div class="flex justify-between text-gray-300">
                        <span>Subtotal:</span>
                        <span class="text-white" id="subtotal">$329.00</span>
                    </div>
                    <div class="flex justify-between text-gray-300">
                        <span>IVA (16%):</span>
                        <span class="text-white" id="impuesto">$52.64</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold mt-2 pt-2 border-t border-gray-600">
                        <span class="text-white">Total:</span>
                        <span class="text-orange-500" id="total">$381.64</span>
                    </div>
                </div>
                
                <div class="flex justify-end gap-4">
                    <a href="{{ route('empleado.comandas.index') }}" 
                       class="px-6 py-3 border border-gray-600 text-gray-300 rounded-xl hover:bg-gray-700 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-bold hover:scale-105 transition">
                        Actualizar Comanda
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let productoIndex = 2;
    
    document.getElementById('agregar-producto').addEventListener('click', function() {
        const container = document.getElementById('productos-container');
        const newItem = document.createElement('div');
        newItem.className = 'producto-item flex gap-4';
        newItem.innerHTML = `
            <select name="productos[${productoIndex}][id]" class="flex-1 bg-gray-700 border border-gray-600 rounded-xl p-3 text-white">
                <option value="1">Chilaquiles Verdes - $89.00</option>
                <option value="2">Tacos al Pastor - $120.00</option>
                <option value="3">Enchiladas de Mole - $135.00</option>
                <option value="4">Huevos Rancheros - $95.00</option>
            </select>
            <input type="number" name="productos[${productoIndex}][cantidad]" min="1" value="1" 
                   class="w-24 bg-gray-700 border border-gray-600 rounded-xl p-3 text-white text-center">
            <button type="button" class="remove-producto text-red-500 hover:text-red-400 p-3">
                <i class="fas fa-trash"></i>
            </button>
        `;
        container.appendChild(newItem);
        productoIndex++;
        
        newItem.querySelector('.remove-producto').addEventListener('click', function() {
            newItem.remove();
            actualizarResumen();
        });
        
        newItem.querySelectorAll('select, input').forEach(input => {
            input.addEventListener('change', actualizarResumen);
        });
        
        actualizarResumen();
    });
    
    document.querySelectorAll('.remove-producto').forEach(btn => {
        btn.addEventListener('click', function() {
            if (document.querySelectorAll('.producto-item').length > 1) {
                this.closest('.producto-item').remove();
                actualizarResumen();
            } else {
                alert('Debe haber al menos un producto');
            }
        });
    });
    
    document.querySelectorAll('.producto-item select, .producto-item input').forEach(input => {
        input.addEventListener('change', actualizarResumen);
    });
    
    function actualizarResumen() {
        let subtotal = 0;
        document.querySelectorAll('.producto-item').forEach(item => {
            const select = item.querySelector('select');
            const cantidad = parseInt(item.querySelector('input[type="number"]').value) || 1;
            const precio = select.value == 1 ? 89 : (select.value == 2 ? 120 : (select.value == 3 ? 135 : 95));
            subtotal += precio * cantidad;
        });
        
        const impuesto = subtotal * 0.16;
        const total = subtotal + impuesto;
        
        document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('impuesto').textContent = '$' + impuesto.toFixed(2);
        document.getElementById('total').textContent = '$' + total.toFixed(2);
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