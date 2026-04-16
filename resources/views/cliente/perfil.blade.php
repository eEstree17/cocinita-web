@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<style>
    /* Animaciones - Mantienen igual */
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
    
    .animate-slide-left {
        animation: slideInLeft 0.6s ease-out forwards;
    }
    
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    
    /* Tarjetas */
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
    
    .profile-header {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        border-radius: 28px 28px 0 0;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
        animation: pulse-glow 4s ease-in-out infinite;
    }
    
    .avatar-large {
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        border: 4px solid rgba(255,255,255,0.3);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: white;
        box-shadow: 0 20px 30px -10px rgba(0,0,0,0.3);
        transition: all 0.3s;
    }
    
    .avatar-large:hover {
        transform: scale(1.05) rotate(5deg);
        border-color: white;
    }
    
    .input-moderno {
        background: rgba(55, 65, 81, 0.5);
        border: 2px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 14px 20px;
        color: white;
        transition: all 0.3s;
        font-size: 1rem;
        width: 100%;
    }
    
    .input-moderno:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 4px rgba(255,140,0,0.2);
        background: rgba(55, 65, 81, 0.8);
    }
    
    .input-moderno:disabled,
    .input-moderno[readonly] {
        background: rgba(55, 65, 81, 0.3);
        cursor: not-allowed;
        border-color: rgba(255,140,0,0.1);
        color: rgba(255,255,255,0.5);
    }
    
    .input-moderno::placeholder {
        color: rgba(255,255,255,0.3);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(255,140,0,0.4);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 20px 40px -5px rgba(255,140,0,0.6);
    }
    
    .btn-primary::before {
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
    
    .btn-primary:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-secondary {
        background: rgba(55, 65, 81, 0.7);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,140,0,0.2);
        color: white;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-secondary:hover {
        border-color: #ff8c00;
        background: rgba(55, 65, 81, 0.9);
        transform: scale(1.02);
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
    
    .badge-entregado {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .badge-pendiente {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .badge-preparando {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .badge-cancelado {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .pedido-item {
        background: rgba(31, 41, 55, 0.5);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,140,0,0.1);
        border-radius: 20px;
        padding: 16px;
        transition: all 0.3s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .pedido-item:hover {
        background: rgba(31, 41, 55, 0.8);
        border-color: rgba(255,140,0,0.4);
        transform: translateX(5px);
    }
    
    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #ff8c00, #ff0080);
        border-radius: 4px;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .info-field {
        background: rgba(55, 65, 81, 0.3);
        border-radius: 16px;
        padding: 14px 20px;
        border: 1px solid rgba(255,140,0,0.1);
    }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #ff8c00;
        margin-bottom: 5px;
        display: block;
    }

    .info-value {
        color: white;
        font-size: 1rem;
        font-weight: 500;
    }

    /* Estilos para validación en tiempo real */
    .input-moderno.is-valid {
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
    }
    
    .input-moderno.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
    }
    
    .valid-feedback {
        color: #10b981;
        font-size: 0.75rem;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .invalid-feedback {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .password-strength {
        margin-top: 8px;
        height: 4px;
        border-radius: 4px;
        background: rgba(55, 65, 81, 0.5);
        overflow: hidden;
    }
    
    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: all 0.3s ease;
        border-radius: 4px;
    }
    
    .strength-weak { background: #ef4444; width: 25%; }
    .strength-medium { background: #f59e0b; width: 50%; }
    .strength-strong { background: #10b981; width: 75%; }
    .strength-very-strong { background: #10b981; width: 100%; }
    
    .strength-text {
        font-size: 0.7rem;
        margin-top: 5px;
    }
    
    .strength-text-weak { color: #ef4444; }
    .strength-text-medium { color: #f59e0b; }
    .strength-text-strong { color: #10b981; }
    .strength-text-very-strong { color: #10b981; }
</style>

<!-- Formas flotantes de fondo (mantén igual) -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('cliente.dashboard') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver al Dashboard
        </a>

        <!-- Tarjeta principal -->
        <div class="glass-card overflow-hidden animate-slide-up delay-1">
            
            <!-- Header -->
            <div class="profile-header p-8">
                <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
                    <div class="avatar-large animate-float">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="text-center md:text-left">
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">{{ Auth::user()->name }}</h1>
                        <p class="text-white/80 text-lg flex items-center gap-2 justify-center md:justify-start">
                            <i class="fas fa-envelope"></i> {{ Auth::user()->email }}
                        </p>
                        <p class="text-white/60 text-sm mt-2 flex items-center gap-2 justify-center md:justify-start">
                            <i class="fas fa-calendar-alt"></i> Miembro desde {{ Auth::user()->created_at->format('F Y') }}
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Contenido -->
            <div class="p-8">
                
                <!-- Mensajes de sesión -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl text-green-500 flex items-center gap-3 animate-slide-up">
                        <i class="fas fa-check-circle text-xl"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-500 animate-slide-up">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-exclamation-circle text-xl"></i>
                            <span class="font-bold">Por favor corrige los siguientes errores:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Información de la cuenta (solo lectura) -->
                <div class="mb-10 animate-slide-up delay-2">
                    <h2 class="section-title flex items-center gap-2">
                        <i class="fas fa-user-circle text-orange-500"></i>
                        Información de la cuenta
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="info-field">
                            <div class="info-label">
                                <i class="fas fa-user mr-1"></i> Nombre completo
                            </div>
                            <div class="info-value">{{ Auth::user()->name }}</div>
                        </div>
                        
                        <div class="info-field">
                            <div class="info-label">
                                <i class="fas fa-envelope mr-1"></i> Correo electrónico
                            </div>
                            <div class="info-value">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    
                    <!-- Formulario para datos editables con validaciones -->
                    <form action="{{ route('cliente.perfil.update') }}" method="POST" id="perfilForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm font-medium">
                                    <i class="fas fa-phone mr-2 text-orange-500"></i>
                                    Teléfono <span class="text-gray-500 text-xs">(solo números)</span>
                                </label>
                                <input type="tel" 
                                       name="telefono" 
                                       id="telefono"
                                       value="{{ old('telefono', Auth::user()->telefono) }}" 
                                       class="input-moderno" 
                                       placeholder="Ej. 5512345678"
                                       maxlength="15"
                                       pattern="[0-9]+"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <div class="valid-feedback" style="display: none;">
                                    <i class="fas fa-check-circle"></i> Número válido
                                </div>
                                <div class="invalid-feedback" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i> Solo se permiten números
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm font-medium">
                                    <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i>
                                    Dirección
                                </label>
                                <textarea name="direccion" 
                                          id="direccion"
                                          rows="3" 
                                          class="input-moderno resize-none" 
                                          placeholder="Calle, número, colonia, ciudad..."
                                          maxlength="500">{{ old('direccion', Auth::user()->direccion) }}</textarea>
                                <div class="text-gray-500 text-xs mt-1 flex justify-end">
                                    <span id="direccionCount">0</span>/500 caracteres
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="btn-primary" id="btnActualizar">
                                <i class="fas fa-save"></i>
                                Actualizar información
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Cambiar contraseña con validaciones -->
                <div class="mb-10 animate-slide-up delay-2">
                    <h2 class="section-title flex items-center gap-2">
                        <i class="fas fa-lock text-orange-500"></i>
                        Cambiar contraseña
                    </h2>
                    
                    <form action="{{ route('cliente.perfil.password') }}" method="POST" id="passwordForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm font-medium">
                                    <i class="fas fa-key mr-2 text-orange-500"></i>
                                    Contraseña actual
                                </label>
                                <input type="password" 
                                       name="current_password" 
                                       id="current_password"
                                       class="input-moderno" 
                                       placeholder="••••••••" 
                                       required>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-400 mb-2 text-sm font-medium">
                                        <i class="fas fa-lock mr-2 text-orange-500"></i>
                                        Nueva contraseña
                                    </label>
                                    <input type="password" 
                                           name="new_password" 
                                           id="new_password"
                                           class="input-moderno" 
                                           placeholder="Mínimo 8 caracteres" 
                                           required>
                                    <div class="password-strength">
                                        <div class="password-strength-bar" id="strengthBar"></div>
                                    </div>
                                    <div class="strength-text" id="strengthText"></div>
                                    <div class="invalid-feedback" id="passwordFeedback" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> La contraseña debe tener al menos 8 caracteres
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-400 mb-2 text-sm font-medium">
                                        <i class="fas fa-lock mr-2 text-orange-500"></i>
                                        Confirmar contraseña
                                    </label>
                                    <input type="password" 
                                           name="new_password_confirmation" 
                                           id="password_confirmation"
                                           class="input-moderno" 
                                           placeholder="Repite la contraseña" 
                                           required>
                                    <div class="valid-feedback" id="matchFeedback" style="display: none;">
                                        <i class="fas fa-check-circle"></i> Las contraseñas coinciden
                                    </div>
                                    <div class="invalid-feedback" id="matchFeedbackError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-sm text-gray-500 flex items-center gap-2">
                                <i class="fas fa-info-circle text-orange-500"></i>
                                Requisitos: mínimo 8 caracteres, al menos una mayúscula, una minúscula y un número
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="btn-secondary" id="btnCambiarPassword">
                                <i class="fas fa-exchange-alt"></i>
                                Cambiar contraseña
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Últimos pedidos (mantén igual) -->
                <div class="animate-slide-up delay-3">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="section-title flex items-center gap-2">
                            <i class="fas fa-history text-orange-500"></i>
                            Últimos pedidos
                        </h2>
                        <a href="{{ route('cliente.pedidos') }}" class="text-orange-500 hover:text-orange-400 text-sm flex items-center gap-1">
                            Ver todos <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    @if($pedidos && $pedidos->count() > 0)
                    <div class="space-y-3">
                        @foreach($pedidos as $pedido)
                        <div class="pedido-item">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                    #{{ $pedido->id }}
                                </div>
                                <div>
                                    <span class="text-white font-bold font-mono block">{{ $pedido->folio }}</span>
                                    <span class="text-gray-500 text-xs">{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <span class="text-orange-500 font-bold text-lg">${{ number_format($pedido->total, 2) }}</span>
                                
                                <span class="badge-estado 
                                    {{ $pedido->estado == 'entregado' ? 'badge-entregado' : 
                                       ($pedido->estado == 'pendiente' ? 'badge-pendiente' : 
                                       ($pedido->estado == 'preparando' ? 'badge-preparando' : 
                                       ($pedido->estado == 'cancelado' ? 'badge-cancelado' : 'badge-entregado'))) }}">
                                    <i class="fas 
                                        {{ $pedido->estado == 'entregado' ? 'fa-check-circle' : 
                                           ($pedido->estado == 'pendiente' ? 'fa-clock' : 
                                           ($pedido->estado == 'preparando' ? 'fa-fire' : 
                                           ($pedido->estado == 'cancelado' ? 'fa-times-circle' : 'fa-check-circle'))) }}"></i>
                                    {{ ucfirst($pedido->estado) }}
                                </span>
                                
                                <a href="{{ route('cliente.pedidos.show', $pedido->id) }}" 
                                   class="w-10 h-10 bg-orange-500/20 rounded-xl flex items-center justify-center text-orange-500 hover:bg-orange-500/30 transition">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8 glass-card">
                        <div class="text-5xl mb-4 opacity-30">📦</div>
                        <p class="text-gray-400 text-lg">No tienes pedidos aún</p>
                        <a href="{{ route('menu') }}" class="inline-block mt-4 text-orange-500 hover:text-orange-400">
                            Explorar menú <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validación de teléfono - Solo números
const telefonoInput = document.getElementById('telefono');
if (telefonoInput) {
    telefonoInput.addEventListener('input', function(e) {
        // Eliminar cualquier caracter que no sea número
        this.value = this.value.replace(/[^0-9]/g, '');
        
        const validFeedback = this.parentElement.querySelector('.valid-feedback');
        const invalidFeedback = this.parentElement.querySelector('.invalid-feedback');
        
        if (this.value.length > 0) {
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            if (validFeedback) validFeedback.style.display = 'flex';
            if (invalidFeedback) invalidFeedback.style.display = 'none';
        } else if (this.value.length === 0 && this.value !== '') {
            this.classList.remove('is-valid');
            this.classList.remove('is-invalid');
            if (validFeedback) validFeedback.style.display = 'none';
            if (invalidFeedback) invalidFeedback.style.display = 'none';
        }
    });
}

// Contador de caracteres para dirección
const direccionTextarea = document.getElementById('direccion');
const direccionCount = document.getElementById('direccionCount');
if (direccionTextarea && direccionCount) {
    function updateDireccionCount() {
        const count = direccionTextarea.value.length;
        direccionCount.textContent = count;
        
        if (count > 500) {
            direccionTextarea.classList.add('is-invalid');
            direccionTextarea.classList.remove('is-valid');
        } else if (count > 0) {
            direccionTextarea.classList.add('is-valid');
            direccionTextarea.classList.remove('is-invalid');
        } else {
            direccionTextarea.classList.remove('is-valid', 'is-invalid');
        }
    }
    
    direccionTextarea.addEventListener('input', updateDireccionCount);
    updateDireccionCount();
}

// Validación de fortaleza de contraseña
const newPassword = document.getElementById('new_password');
const strengthBar = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');

function checkPasswordStrength(password) {
    let strength = 0;
    
    // Mínimo 8 caracteres
    if (password.length >= 8) strength++;
    // Tiene mayúsculas
    if (password.match(/[A-Z]/)) strength++;
    // Tiene minúsculas
    if (password.match(/[a-z]/)) strength++;
    // Tiene números
    if (password.match(/[0-9]/)) strength++;
    // Tiene caracteres especiales
    if (password.match(/[^A-Za-z0-9]/)) strength++;
    
    return strength;
}

function updatePasswordStrength() {
    const password = newPassword.value;
    const strength = checkPasswordStrength(password);
    const passwordFeedback = document.getElementById('passwordFeedback');
    
    if (password.length === 0) {
        strengthBar.className = 'password-strength-bar';
        strengthText.textContent = '';
        strengthText.className = 'strength-text';
        newPassword.classList.remove('is-valid', 'is-invalid');
        if (passwordFeedback) passwordFeedback.style.display = 'none';
        return;
    }
    
    if (password.length < 8) {
        strengthBar.className = 'password-strength-bar strength-weak';
        strengthText.textContent = '❌ Demasiado corta - Mínimo 8 caracteres';
        strengthText.className = 'strength-text strength-text-weak';
        newPassword.classList.add('is-invalid');
        newPassword.classList.remove('is-valid');
        if (passwordFeedback) passwordFeedback.style.display = 'flex';
        return;
    }
    
    if (passwordFeedback) passwordFeedback.style.display = 'none';
    
    if (strength <= 2) {
        strengthBar.className = 'password-strength-bar strength-weak';
        strengthText.textContent = '⚠️ Débil - Añade mayúsculas y números';
        strengthText.className = 'strength-text strength-text-weak';
        newPassword.classList.add('is-invalid');
        newPassword.classList.remove('is-valid');
    } else if (strength <= 3) {
        strengthBar.className = 'password-strength-bar strength-medium';
        strengthText.textContent = '🟡 Media - Buena, pero puede mejorar';
        strengthText.className = 'strength-text strength-text-medium';
        newPassword.classList.add('is-valid');
        newPassword.classList.remove('is-invalid');
    } else if (strength <= 4) {
        strengthBar.className = 'password-strength-bar strength-strong';
        strengthText.textContent = '🟢 Fuerte - Muy buena contraseña';
        strengthText.className = 'strength-text strength-text-strong';
        newPassword.classList.add('is-valid');
        newPassword.classList.remove('is-invalid');
    } else {
        strengthBar.className = 'password-strength-bar strength-very-strong';
        strengthText.textContent = '💪 Muy fuerte - Excelente contraseña';
        strengthText.className = 'strength-text strength-text-very-strong';
        newPassword.classList.add('is-valid');
        newPassword.classList.remove('is-invalid');
    }
}

if (newPassword) {
    newPassword.addEventListener('input', updatePasswordStrength);
}

// Validación de coincidencia de contraseñas
const passwordConfirm = document.getElementById('password_confirmation');
const matchFeedback = document.getElementById('matchFeedback');
const matchFeedbackError = document.getElementById('matchFeedbackError');

function checkPasswordMatch() {
    const password = newPassword ? newPassword.value : '';
    const confirm = passwordConfirm ? passwordConfirm.value : '';
    
    if (confirm.length === 0) {
        if (matchFeedback) matchFeedback.style.display = 'none';
        if (matchFeedbackError) matchFeedbackError.style.display = 'none';
        if (passwordConfirm) passwordConfirm.classList.remove('is-valid', 'is-invalid');
        return;
    }
    
    if (password === confirm && password.length >= 8) {
        if (matchFeedback) matchFeedback.style.display = 'flex';
        if (matchFeedbackError) matchFeedbackError.style.display = 'none';
        if (passwordConfirm) {
            passwordConfirm.classList.add('is-valid');
            passwordConfirm.classList.remove('is-invalid');
        }
    } else if (password === confirm && password.length < 8) {
        if (matchFeedback) matchFeedback.style.display = 'none';
        if (matchFeedbackError) matchFeedbackError.style.display = 'flex';
        if (passwordConfirm) {
            passwordConfirm.classList.add('is-invalid');
            passwordConfirm.classList.remove('is-valid');
        }
    } else {
        if (matchFeedback) matchFeedback.style.display = 'none';
        if (matchFeedbackError) matchFeedbackError.style.display = 'flex';
        if (passwordConfirm) {
            passwordConfirm.classList.add('is-invalid');
            passwordConfirm.classList.remove('is-valid');
        }
    }
}

if (passwordConfirm) {
    passwordConfirm.addEventListener('input', checkPasswordMatch);
}
if (newPassword) {
    newPassword.addEventListener('input', checkPasswordMatch);
}

// Validación antes de enviar el formulario de contraseña
const passwordForm = document.getElementById('passwordForm');
if (passwordForm) {
    passwordForm.addEventListener('submit', function(e) {
        const password = newPassword ? newPassword.value : '';
        const confirm = passwordConfirm ? passwordConfirm.value : '';
        
        if (password.length < 8) {
            e.preventDefault();
            alert('La contraseña debe tener al menos 8 caracteres');
            newPassword.focus();
            return false;
        }
        
        if (password !== confirm) {
            e.preventDefault();
            alert('Las contraseñas no coinciden');
            passwordConfirm.focus();
            return false;
        }
    });
}
</script>
@endsection