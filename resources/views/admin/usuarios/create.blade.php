@extends('layouts.admin')

@section('title', 'Crear Usuario')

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
    
    /* Estilos de tarjetas */
    .glass-card {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 32px;
        transition: all 0.3s ease;
    }
    
    .glass-card:hover {
        border-color: #ff8c00;
        box-shadow: 0 20px 40px -15px rgba(255,140,0,0.3);
    }
    
    /* Inputs modernos */
    .input-group {
        position: relative;
        margin-bottom: 20px;
    }
    
    .input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #ff8c00;
        font-size: 1.1rem;
        z-index: 10;
    }
    
    .input-field {
        width: 100%;
        background: rgba(55, 65, 81, 0.5);
        border: 2px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 16px 16px 16px 48px;
        color: white;
        font-size: 1rem;
        transition: all 0.3s;
    }
    
    .input-field:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 4px rgba(255,140,0,0.2);
        background: rgba(55, 65, 81, 0.8);
    }
    
    .input-field::placeholder {
        color: rgba(255,255,255,0.3);
    }
    
    .input-field.error {
        border-color: #ef4444;
    }
    
    .textarea-field {
        background: rgba(55, 65, 81, 0.5);
        border: 2px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 16px;
        color: white;
        width: 100%;
        transition: all 0.3s;
        resize: none;
    }
    
    .textarea-field:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 4px rgba(255,140,0,0.2);
        background: rgba(55, 65, 81, 0.8);
    }
    
    /* Select personalizado */
    .select-moderno {
        background: rgba(55, 65, 81, 0.5);
        border: 2px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 16px;
        color: white;
        width: 100%;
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
    
    /* Botones */
    .btn-primary {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        padding: 16px 32px;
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
        background: transparent;
        border: 2px solid rgba(255,140,0,0.3);
        color: #9ca3af;
        padding: 16px 32px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-secondary:hover {
        border-color: #ff8c00;
        color: white;
        background: rgba(255,140,0,0.1);
        transform: translateY(-2px);
    }
    
    /* Badge de requisitos de contraseña */
    .password-requirements {
        background: rgba(31, 41, 55, 0.5);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 16px;
        padding: 16px;
        margin-top: 8px;
    }
    
    .requirement-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        padding: 4px 0;
    }
    
    .requirement-item.valid {
        color: #10b981;
    }
    
    .requirement-item.invalid {
        color: #ef4444;
    }
    
    /* Mensajes de error */
    .error-message {
        color: #ef4444;
        font-size: 0.85rem;
        margin-top: 4px;
        margin-left: 16px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    /* Avatar decorativo */
    .avatar-decorativo {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(255,140,0,0.2), rgba(255,0,128,0.2));
        border: 2px solid rgba(255,140,0,0.3);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin: 0 auto 20px;
        animation: float 6s ease-in-out infinite;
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
</style>

<!-- Formas flotantes de fondo -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px;"></div>
    <div class="floating-shape" style="bottom: 20%; right: 10%; width: 400px; height: 400px; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>
</div>

<div class="relative z-10 min-h-screen bg-gradient-to-b from-transparent via-transparent to-transparent pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Botón de regresar -->
        <a href="{{ route('admin.usuarios.index') }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition group animate-slide-left">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            Volver a usuarios
        </a>

        <!-- Tarjeta principal -->
        <div class="glass-card overflow-hidden animate-slide-up delay-1">
            
            <!-- Header decorativo -->
            <div class="bg-gradient-to-r from-orange-500/10 to-pink-500/10 p-8 border-b border-gray-700">
                <div class="flex items-center gap-4">
                    <div class="avatar-decorativo">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                            Crear <span class="text-gradient">Usuario</span>
                        </h1>
                        <p class="text-gray-400 text-lg">Agrega un nuevo usuario al sistema</p>
                    </div>
                </div>
            </div>
            
            <!-- Formulario -->
            <div class="p-8">
                @if($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl animate-slide-up">
                    <div class="flex items-center gap-3 text-red-500 mb-2">
                        <i class="fas fa-exclamation-circle text-xl"></i>
                        <span class="font-bold">Por favor corrige los siguientes errores:</span>
                    </div>
                    <ul class="list-disc list-inside text-red-400 text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.usuarios.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre completo -->
                        <div class="md:col-span-2 input-group">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required
                                   placeholder="Nombre completo"
                                   class="input-field @error('name') error @enderror">
                            @error('name')
                                <span class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </span>
                            @enderror
                        </div>
                        
                        <!-- Email -->
                        <div class="md:col-span-2 input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required
                                   placeholder="Correo electrónico"
                                   class="input-field @error('email') error @enderror">
                            @error('email')
                                <span class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </span>
                            @enderror
                        </div>
                        
                        <!-- Contraseña -->
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   required
                                   placeholder="Contraseña"
                                   class="input-field @error('password') error @enderror">
                            @error('password')
                                <span class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </span>
                            @enderror
                        </div>
                        
                        <!-- Confirmar contraseña -->
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation"
                                   required
                                   placeholder="Confirmar contraseña"
                                   class="input-field">
                        </div>
                        
                        <!-- Requisitos de contraseña (dinámico) -->
                        <div class="md:col-span-2 password-requirements" id="passwordRequirements">
                            <p class="text-white text-sm mb-2 flex items-center gap-2">
                                <i class="fas fa-shield-alt text-orange-500"></i>
                                La contraseña debe cumplir:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <div class="requirement-item" id="req-length">
                                    <i class="fas fa-circle"></i>
                                    Mínimo 8 caracteres
                                </div>
                                <div class="requirement-item" id="req-match">
                                    <i class="fas fa-circle"></i>
                                    Coincidir con la confirmación
                                </div>
                            </div>
                        </div>
                        
                        <!-- Rol -->
                        <div>
                            <label class="block text-gray-400 text-sm mb-2 ml-2">
                                <i class="fas fa-tag text-orange-500 mr-2"></i>
                                Rol de usuario
                            </label>
                            <select name="role" required class="select-moderno">
                                <option value="" disabled selected>Seleccionar rol</option>
                                @foreach($roles as $rol)
                                <option value="{{ $rol->id }}" class="bg-gray-800">
                                    {{ $rol->nombre }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Teléfono -->
                        <div class="input-group">
                            <i class="fas fa-phone-alt input-icon"></i>
                            <input type="text" 
                                   name="telefono" 
                                   value="{{ old('telefono') }}"
                                   placeholder="Teléfono (opcional)"
                                   class="input-field">
                        </div>
                        
                        <!-- Dirección -->
                        <div class="md:col-span-2">
                            <label class="block text-gray-400 text-sm mb-2 ml-2">
                                <i class="fas fa-map-marker-alt text-orange-500 mr-2"></i>
                                Dirección (opcional)
                            </label>
                            <textarea name="direccion" 
                                      rows="3" 
                                      placeholder="Calle, número, colonia, ciudad..."
                                      class="textarea-field">{{ old('direccion') }}</textarea>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex flex-col sm:flex-row justify-end gap-4 mt-8 pt-6 border-t border-gray-700">
                        <a href="{{ route('admin.usuarios.index') }}" 
                           class="btn-secondary justify-center">
                            <i class="fas fa-times"></i>
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="btn-primary justify-center">
                            <i class="fas fa-save"></i>
                            Crear Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tarjeta de ayuda (opcional) -->
        <div class="glass-card p-6 mt-6 animate-slide-up delay-3">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-1">Información importante</h3>
                    <p class="text-gray-400 text-sm">
                        Los usuarios creados recibirán un correo de bienvenida. 
                        Pueden cambiar su contraseña desde su perfil.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Validación de contraseña en tiempo real
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');
    const reqLength = document.getElementById('req-length');
    const reqMatch = document.getElementById('req-match');
    
    function validatePassword() {
        // Validar longitud
        if (password.value.length >= 8) {
            reqLength.classList.add('valid');
            reqLength.classList.remove('invalid');
            reqLength.querySelector('i').className = 'fas fa-check-circle';
        } else {
            reqLength.classList.add('invalid');
            reqLength.classList.remove('valid');
            reqLength.querySelector('i').className = 'fas fa-times-circle';
        }
        
        // Validar coincidencia
        if (password.value && passwordConfirm.value && password.value === passwordConfirm.value) {
            reqMatch.classList.add('valid');
            reqMatch.classList.remove('invalid');
            reqMatch.querySelector('i').className = 'fas fa-check-circle';
        } else {
            reqMatch.classList.add('invalid');
            reqMatch.classList.remove('valid');
            reqMatch.querySelector('i').className = 'fas fa-times-circle';
        }
    }
    
    password.addEventListener('input', validatePassword);
    passwordConfirm.addEventListener('input', validatePassword);
    
    // Animación de entrada para los campos
    document.querySelectorAll('.input-field, .select-moderno, .textarea-field').forEach((field, index) => {
        field.style.opacity = '0';
        field.style.transform = 'translateY(20px)';
        field.style.transition = 'all 0.5s ease';
        
        setTimeout(() => {
            field.style.opacity = '1';
            field.style.transform = 'translateY(0)';
        }, 200 + (index * 50));
    });
</script>
@endpush

<style>
    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .requirement-item.valid {
        color: #10b981;
    }
    
    .requirement-item.invalid {
        color: #ef4444;
    }
    
    .requirement-item i {
        width: 18px;
    }
</style>
@endsection