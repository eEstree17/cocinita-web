@extends('layouts.app')

@section('title', 'Pedido #' . $pedido->folio)

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-24 pb-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Botón volver -->
        <a href="{{ route('cliente.pedidos') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-8 transition group">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i> Volver a mis pedidos
        </a>

        <!-- Header del pedido -->
        <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 rounded-2xl p-8 border border-orange-500/20 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Pedido <span class="text-gradient">#{{ $pedido->folio }}</span>
                    </h1>
                    <p class="text-gray-400">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 text-sm font-bold rounded-full 
                        {{ $pedido->estado == 'entregado' ? 'bg-green-500/20 text-green-500' : 
                           ($pedido->estado == 'pendiente' ? 'bg-yellow-500/20 text-yellow-500' : 
                           ($pedido->estado == 'preparando' ? 'bg-blue-500/20 text-blue-500' : 
                           'bg-red-500/20 text-red-500')) }}">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Detalles del pedido -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Productos -->
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-utensils text-orange-500"></i> Productos
                    </h2>
                    <div class="space-y-4">
                        @foreach($pedido->detalles as $detalle)
                        <div class="flex items-center gap-4 pb-4 {{ !$loop->last ? 'border-b border-gray-700' : '' }}">
                            <img src="{{ $detalle->producto->imagen_principal ?? 'https://via.placeholder.com/80x80' }}" 
                                 class="w-20 h-20 object-cover rounded-xl">
                            <div class="flex-1">
                                <h3 class="text-white font-bold">{{ $detalle->producto->nombre }}</h3>
                                <p class="text-gray-400 text-sm">Cantidad: {{ $detalle->cantidad }}</p>
                                @if($detalle->notas)
                                <p class="text-gray-500 text-xs mt-1">📝 Nota: {{ $detalle->notas }}</p>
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

                <!-- Información de entrega -->
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-truck text-orange-500"></i> Información de entrega
                    </h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 text-sm">Tipo de pedido</p>
                            <p class="text-white font-medium">{{ ucfirst($pedido->tipo) }}</p>
                        </div>
                        @if($pedido->mesa)
                        <div>
                            <p class="text-gray-400 text-sm">Mesa</p>
                            <p class="text-white font-medium">{{ $pedido->mesa->codigo }}</p>
                        </div>
                        @endif
                        @if($pedido->direccion_entrega)
                        <div class="col-span-2">
                            <p class="text-gray-400 text-sm">Dirección</p>
                            <p class="text-white font-medium">{{ $pedido->direccion_entrega }}</p>
                        </div>
                        @endif
                        @if($pedido->notas)
                        <div class="col-span-2">
                            <p class="text-gray-400 text-sm">Notas adicionales</p>
                            <p class="text-white font-medium">{{ $pedido->notas }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Resumen y pago -->
            <div class="lg:col-span-1">
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-receipt text-orange-500"></i> Resumen
                    </h2>
                    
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
                                <span class="text-white font-bold">Total a pagar</span>
                                <span class="text-orange-500 font-bold text-2xl">${{ number_format($pedido->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Estado del pago y formularios -->
                    <div class="mb-6 p-4 bg-gray-700/50 rounded-xl">
                        <p class="text-gray-400 text-sm mb-3 flex items-center gap-2">
                            <i class="fas fa-credit-card"></i> Estado del pago
                        </p>
                        
                        @if(in_array($pedido->estado, ['pagado', 'entregado', 'preparando']))
                            <div class="bg-green-500/20 rounded-xl p-3 text-center">
                                <span class="text-green-500 font-bold flex items-center justify-center gap-2">
                                    <i class="fas fa-check-circle"></i> Pagado
                                </span>
                                <p class="text-gray-500 text-xs mt-2">Método: {{ ucfirst($pedido->metodo_pago ?? 'efectivo') }}</p>
                            </div>
                        @else
                            <div x-data="pagoForm()" x-init="init()">
                                <p class="text-yellow-500 font-bold flex items-center gap-2 mb-4">
                                    <i class="fas fa-clock"></i> Pendiente de pago
                                </p>
                                
                                @if($pedido->estado != 'cancelado')
                                <form action="{{ route('cliente.pedidos.pagar', $pedido->id) }}" method="POST" class="space-y-4" @submit.prevent="validarYEnviar($event)">
                                    @csrf
                                    
                                    <!-- Selector de método de pago -->
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-2">Método de pago</label>
                                        <select name="metodo_pago" x-model="metodoPago" @change="resetFormulario()" class="w-full bg-gray-700 border border-gray-600 rounded-xl p-3 text-white" required>
                                            <option value="">Seleccionar método</option>
                                            <option value="efectivo">💵 Efectivo</option>
                                            <option value="tarjeta">💳 Tarjeta de crédito/débito</option>
                                            <option value="transferencia">🏦 Transferencia bancaria</option>
                                        </select>
                                    </div>
                                    
                                    <!-- ========================================== -->
                                    <!-- FORMULARIO PARA EFECTIVO -->
                                    <!-- ========================================== -->
                                    <div x-show="metodoPago === 'efectivo'" x-transition.duration.300ms class="bg-gray-800 rounded-xl p-5 border border-green-500/30">
                                        <div class="flex items-start gap-3">
                                            <i class="fas fa-hand-holding-usd text-3xl text-green-500"></i>
                                            <div>
                                                <p class="text-white font-medium mb-1">Pago en efectivo</p>
                                                <p class="text-gray-400 text-sm">Pagarás directamente en el restaurante al momento de recibir tu pedido.</p>
                                                <p class="text-gray-500 text-xs mt-3">✅ El pedido comenzará a prepararse inmediatamente.</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- ========================================== -->
                                    <!-- FORMULARIO PARA TARJETA CON VALIDACIONES -->
                                    <!-- ========================================== -->
                                    <div x-show="metodoPago === 'tarjeta'" x-transition.duration.300ms class="bg-gray-800 rounded-xl p-5 border border-orange-500/30">
                                        <div class="flex items-center gap-3 mb-4">
                                            <i class="fas fa-credit-card text-2xl text-orange-500"></i>
                                            <h3 class="text-white font-medium">Datos de la tarjeta</h3>
                                            <div class="flex-1"></div>
                                            <div class="flex gap-2">
                                                <i class="fab fa-cc-visa text-gray-500 text-xl"></i>
                                                <i class="fab fa-cc-mastercard text-gray-500 text-xl"></i>
                                                <i class="fab fa-cc-amex text-gray-500 text-xl"></i>
                                            </div>
                                        </div>
                                        
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-gray-400 text-sm mb-2">Número de tarjeta</label>
                                                <div class="relative">
                                                    <i class="fas fa-credit-card absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                                                    <input type="text" name="numero_tarjeta" x-model="numeroTarjeta" @input="validarNumeroTarjeta" 
                                                           class="w-full bg-gray-700 border rounded-xl p-3 pl-10 text-white"
                                                           :class="errores.numeroTarjeta ? 'border-red-500' : 'border-gray-600'"
                                                           placeholder="1234 5678 9012 3456" maxlength="19">
                                                </div>
                                                <p class="text-red-500 text-xs mt-1" x-show="errores.numeroTarjeta" x-text="errores.numeroTarjeta"></p>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-gray-400 text-sm mb-2">Fecha expiración</label>
                                                    <input type="text" name="fecha_expiracion" x-model="fechaExpiracion" @input="validarFechaExpiracion" @keydown="soloNumeros($event)"
                                                           class="w-full bg-gray-700 border rounded-xl p-3 text-white"
                                                           :class="errores.fechaExpiracion ? 'border-red-500' : 'border-gray-600'"
                                                           placeholder="MM/AA" maxlength="5">
                                                </div>
                                                <div>
                                                    <label class="block text-gray-400 text-sm mb-2">CVV</label>
                                                    <input type="password" name="cvv" x-model="cvv" @input="validarCVV" @keydown="soloNumeros($event)"
                                                           class="w-full bg-gray-700 border rounded-xl p-3 text-white"
                                                           :class="errores.cvv ? 'border-red-500' : 'border-gray-600'"
                                                           placeholder="123" maxlength="4">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-gray-400 text-sm mb-2">Nombre del titular</label>
                                                <input type="text" name="titular" x-model="titular" @input="validarTitular"
                                                       class="w-full bg-gray-700 border rounded-xl p-3 text-white"
                                                       :class="errores.titular ? 'border-red-500' : 'border-gray-600'"
                                                       placeholder="Como aparece en la tarjeta">
                                                <p class="text-red-500 text-xs mt-1" x-show="errores.titular" x-text="errores.titular"></p>
                                            </div>
                                        </div>
                                        <p class="text-orange-500 text-xs mt-4 flex items-center gap-1">
                                            <i class="fas fa-lock"></i> Pago 100% seguro
                                        </p>
                                    </div>
                                    
                                    <!-- ========================================== -->
                                    <!-- FORMULARIO PARA TRANSFERENCIA -->
                                    <!-- ========================================== -->
                                    <div x-show="metodoPago === 'transferencia'" x-transition.duration.300ms class="bg-gray-800 rounded-xl p-5 border border-blue-500/30">
                                        <div class="flex items-center gap-3 mb-4">
                                            <i class="fas fa-building text-2xl text-blue-500"></i>
                                            <h3 class="text-white font-medium">Datos bancarios</h3>
                                        </div>
                                        
                                        <div class="bg-gray-900 rounded-xl p-4 mb-4">
                                            <div class="space-y-2 text-sm">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-gray-500">Banco:</span>
                                                    <span class="text-white">BBVA México</span>
                                                </div>
                                                <div class="flex justify-between items-center">
                                                    <span class="text-gray-500">Cuenta:</span>
                                                    <span class="text-white font-mono">1234 5678 9012 3456</span>
                                                </div>
                                                <div class="flex justify-between items-center">
                                                    <span class="text-gray-500">CLABE:</span>
                                                    <span class="text-white font-mono">012 345 678 901234567</span>
                                                </div>
                                                <div class="flex justify-between items-center">
                                                    <span class="text-gray-500">Beneficiario:</span>
                                                    <span class="text-white">Cocinita Tany S.A. de C.V.</span>
                                                </div>
                                                <div class="flex justify-between items-center pt-2 border-t border-gray-700">
                                                    <span class="text-gray-500">Monto a pagar:</span>
                                                    <span class="text-orange-500 font-bold">${{ number_format($pedido->total, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-gray-400 text-sm mb-2">Número de referencia / folio</label>
                                                <input type="text" name="referencia" x-model="referencia" @input="validarReferencia"
                                                       class="w-full bg-gray-700 border rounded-xl p-3 text-white"
                                                       :class="errores.referencia ? 'border-red-500' : 'border-gray-600'"
                                                       placeholder="Ej: REF-123456789">
                                                <p class="text-red-500 text-xs mt-1" x-show="errores.referencia" x-text="errores.referencia"></p>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-yellow-500/10 rounded-xl p-3 mt-4">
                                            <p class="text-yellow-500 text-xs flex items-center gap-2">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                El pedido comenzará a prepararse hasta que se confirme el pago.
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" 
                                            x-bind:disabled="!formularioValido || enviando"
                                            :class="{'opacity-50 cursor-not-allowed': !formularioValido || enviando}"
                                            class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-bold py-3 rounded-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                                        <i class="fas fa-spinner fa-spin" x-show="enviando"></i>
                                        <i class="fas fa-check-circle" x-show="!enviando"></i>
                                        <span x-text="enviando ? 'Procesando...' : 'Confirmar pago'"></span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Acciones -->
                    @if(in_array($pedido->estado, ['pendiente', 'preparando']))
                    <form action="{{ route('cliente.pedidos.cancelar', $pedido->id) }}" method="POST" 
                          onsubmit="return confirm('¿Cancelar este pedido? Esta acción no se puede deshacer.')">
                        @csrf
                        <button type="submit" class="w-full border border-red-500 text-red-500 font-bold py-3 rounded-xl hover:bg-red-500/10 transition flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Cancelar pedido
                        </button>
                    </form>
                    @endif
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
    
    input[type="file"]::file-selector-button {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        border: none;
        border-radius: 0.75rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: white;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    input[type="file"]::file-selector-button:hover {
        transform: scale(1.02);
    }
</style>

@push('scripts')
<script>
    function pagoForm() {
        return {
            metodoPago: '',
            numeroTarjeta: '',
            fechaExpiracion: '',
            cvv: '',
            titular: '',
            referencia: '',
            enviando: false,
            formularioValido: false,
            errores: {
                numeroTarjeta: '',
                fechaExpiracion: '',
                cvv: '',
                titular: '',
                referencia: ''
            },
            
            init() {
                this.$watch('metodoPago', () => this.validarTodo());
                this.$watch('numeroTarjeta', () => this.validarTodo());
                this.$watch('fechaExpiracion', () => this.validarTodo());
                this.$watch('cvv', () => this.validarTodo());
                this.$watch('titular', () => this.validarTodo());
                this.$watch('referencia', () => this.validarTodo());
            },
            
            // Función para permitir solo números
            soloNumeros(event) {
                const key = event.key;
                if (!/^\d$/.test(key) && key !== 'Backspace' && key !== 'Tab' && key !== 'Delete' && key !== 'ArrowLeft' && key !== 'ArrowRight') {
                    event.preventDefault();
                }
            },
            
            resetFormulario() {
                this.numeroTarjeta = '';
                this.fechaExpiracion = '';
                this.cvv = '';
                this.titular = '';
                this.referencia = '';
                this.errores = {
                    numeroTarjeta: '',
                    fechaExpiracion: '',
                    cvv: '',
                    titular: '',
                    referencia: ''
                };
                this.validarTodo();
            },
            
            validarNumeroTarjeta() {
                let valor = this.numeroTarjeta.replace(/\s/g, '');
                // Solo números
                if (!/^\d*$/.test(valor)) {
                    this.errores.numeroTarjeta = 'Solo números permitidos';
                    return false;
                }
                // Formatear con espacios cada 4 dígitos
                if (valor.length > 0) {
                    let formateado = valor.match(/.{1,4}/g)?.join(' ') || valor;
                    if (formateado !== this.numeroTarjeta) {
                        this.numeroTarjeta = formateado;
                    }
                }
                // Validar largo mínimo
                if (valor.length > 0 && valor.length < 13) {
                    this.errores.numeroTarjeta = 'Número de tarjeta inválido';
                    return false;
                }
                if (valor.length > 16) {
                    this.errores.numeroTarjeta = 'Máximo 16 dígitos';
                    return false;
                }
                this.errores.numeroTarjeta = '';
                return true;
            },
            
            validarFechaExpiracion() {
                let valor = this.fechaExpiracion.replace('/', '');
                
                // Validar que solo sean números
                if (!/^\d*$/.test(valor)) {
                    this.errores.fechaExpiracion = 'Solo números permitidos';
                    return false;
                }
                
                // Auto-formatear MM/AA
                if (valor.length >= 2 && valor.length < 4) {
                    this.fechaExpiracion = valor.slice(0, 2) + (valor.length > 2 ? '/' + valor.slice(2) : '');
                } else if (valor.length >= 4) {
                    this.fechaExpiracion = valor.slice(0, 2) + '/' + valor.slice(2, 4);
                }
                
                // Validar cuando tenemos los 4 dígitos
                if (valor.length === 4) {
                    let mes = parseInt(valor.slice(0, 2), 10);
                    let anio = parseInt(valor.slice(2, 4), 10);
                    
                    // Validar mes entre 01 y 12
                    if (isNaN(mes) || mes < 1 || mes > 12) {
                        this.errores.fechaExpiracion = 'Mes inválido (01-12)';
                        return false;
                    }
                    
                    // Validar que no sea una fecha expirada
                    let fechaActual = new Date();
                    let anioActual = fechaActual.getFullYear() % 100;
                    let mesActual = fechaActual.getMonth() + 1;
                    
                    if (anio < anioActual || (anio === anioActual && mes < mesActual)) {
                        this.errores.fechaExpiracion = 'Tarjeta expirada';
                        return false;
                    }
                }
                
                this.errores.fechaExpiracion = '';
                return true;
            },
            
            validarCVV() {
                let valor = this.cvv;
                
                // Validar que solo sean números
                if (!/^\d*$/.test(valor)) {
                    this.errores.cvv = 'Solo números permitidos';
                    return false;
                }
                
                // Validar longitud
                if (valor.length > 0 && valor.length < 3) {
                    this.errores.cvv = 'CVV debe tener 3 o 4 dígitos';
                    return false;
                }
                if (valor.length > 4) {
                    this.errores.cvv = 'CVV máximo 4 dígitos';
                    return false;
                }
                
                this.errores.cvv = '';
                return true;
            },
            
            validarTitular() {
                let valor = this.titular.trim();
                if (valor.length > 0 && valor.length < 3) {
                    this.errores.titular = 'Nombre muy corto';
                    return false;
                }
                if (valor.length > 0 && !/^[a-zA-ZáéíóúñÁÉÍÓÚÑ\s]+$/.test(valor)) {
                    this.errores.titular = 'Solo letras y espacios';
                    return false;
                }
                this.errores.titular = '';
                return true;
            },
            
            validarReferencia() {
                let valor = this.referencia.trim();
                if (valor.length > 0 && valor.length < 5) {
                    this.errores.referencia = 'Referencia muy corta (mínimo 5 caracteres)';
                    return false;
                }
                this.errores.referencia = '';
                return true;
            },
            
            validarTodo() {
                if (!this.metodoPago) {
                    this.formularioValido = false;
                    return false;
                }
                
                if (this.metodoPago === 'tarjeta') {
                    const tarjetaValida = this.validarNumeroTarjeta();
                    const fechaValida = this.validarFechaExpiracion();
                    const cvvValido = this.validarCVV();
                    const titularValido = this.validarTitular();
                    
                    this.formularioValido = tarjetaValida && fechaValida && cvvValido && titularValido && 
                                           this.numeroTarjeta.length >= 19 && this.fechaExpiracion.length === 5 && 
                                           this.cvv.length >= 3 && this.titular.trim().length >= 3;
                    
                } else if (this.metodoPago === 'transferencia') {
                    const referenciaValida = this.validarReferencia();
                    this.formularioValido = referenciaValida && this.referencia.trim().length >= 5;
                    
                } else if (this.metodoPago === 'efectivo') {
                    this.formularioValido = true;
                }
                
                return this.formularioValido;
            },
            
            validarYEnviar(event) {
                if (!this.formularioValido || this.enviando) {
                    event.preventDefault();
                    return false;
                }
                
                this.enviando = true;
                const form = event.target;
                
                setTimeout(() => {
                    form.submit();
                }, 100);
            }
        }
    }
</script>
@endpush
@endsection