<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cocinita Tany - Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="h-screen bg-cover bg-center flex items-center justify-center" 
      style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591');">

     <div class="bg-gray-900 p-8 rounded-3xl border border-orange-500 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="text-7xl mb-4">🍳</div>
            <h2 class="text-3xl font-bold text-orange-500">Crear Cuenta</h2>
            <p class="text-gray-400">Únete a la familia Cocinita Tany</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl">
                <ul class="list-disc list-inside text-red-400 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            
            <!-- NOMBRE - CON BLOQUEO FÍSICO DE NÚMEROS -->
            <div class="mb-4">
                <input type="text" 
                       name="name" 
                       id="name"
                       placeholder="Nombre completo"
                       class="w-full bg-gray-800 border-2 border-gray-700 rounded-xl p-4 text-white"
                       onkeydown="return bloqueaNumeros(event)"
                       oninput="this.value = this.value.replace(/[0-9]/g, '')">
                <div id="nameError" class="text-red-500 text-sm mt-1 hidden">❌ Solo letras, sin números</div>
                <div id="nameOk" class="text-green-500 text-sm mt-1 hidden">✓ Nombre válido</div>
            </div>

            <!-- EMAIL -->
            <div class="mb-4">
                <input type="text" 
                       name="email" 
                       id="email"
                       placeholder="Correo electrónico"
                       class="w-full bg-gray-800 border-2 border-gray-700 rounded-xl p-4 text-white">
                <div id="emailError" class="text-red-500 text-sm mt-1 hidden">❌ Correo inválido</div>
                <div id="emailOk" class="text-green-500 text-sm mt-1 hidden">✓ Correo válido</div>
            </div>

            <!-- CONTRASEÑA -->
            <div class="mb-4">
                <input type="password" 
                       name="password" 
                       id="password"
                       placeholder="Contraseña"
                       class="w-full bg-gray-800 border-2 border-gray-700 rounded-xl p-4 text-white">
                
                <div class="mt-3 space-y-1 text-sm">
                    <div id="req1" class="text-gray-500">✗ 8 caracteres mínimo</div>
                    <div id="req2" class="text-gray-500">✗ Una mayúscula</div>
                    <div id="req3" class="text-gray-500">✗ Una minúscula</div>
                    <div id="req4" class="text-gray-500">✗ Un número</div>
                    <div id="req5" class="text-gray-500">✗ Carácter especial (@$!%*#?&)</div>
                </div>
            </div>

            <!-- CONFIRMAR -->
            <div class="mb-6">
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation"
                       placeholder="Confirmar contraseña"
                       class="w-full bg-gray-800 border-2 border-gray-700 rounded-xl p-4 text-white">
                <div id="confirmError" class="text-red-500 text-sm mt-1 hidden">❌ Las contraseñas no coinciden</div>
                <div id="confirmOk" class="text-green-500 text-sm mt-1 hidden">✓ Coinciden</div>
            </div>

            <button type="submit" 
                    id="submitBtn"
                    disabled
                    class="w-full bg-orange-600 text-white font-bold py-4 rounded-xl disabled:opacity-50">
                Registrarse
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-gray-400">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-orange-500">Inicia sesión</a></p>
        </div>
    </div>

    <script>
        // FUNCIÓN PARA BLOQUEAR NÚMEROS FÍSICAMENTE
        function bloqueaNumeros(event) {
            // Teclas numéricas (arriba)
            if (event.key >= '0' && event.key <= '9') {
                event.preventDefault();
                return false;
            }
            // Teclado numérico (derecha)
            if (event.key === 'Numpad0' || event.key === 'Numpad1' || event.key === 'Numpad2' ||
                event.key === 'Numpad3' || event.key === 'Numpad4' || event.key === 'Numpad5' ||
                event.key === 'Numpad6' || event.key === 'Numpad7' || event.key === 'Numpad8' || event.key === 'Numpad9') {
                event.preventDefault();
                return false;
            }
            return true;
        }

        // Elementos
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const submitBtn = document.getElementById('submitBtn');
        
        const nameError = document.getElementById('nameError');
        const nameOk = document.getElementById('nameOk');
        const emailError = document.getElementById('emailError');
        const emailOk = document.getElementById('emailOk');
        const confirmError = document.getElementById('confirmError');
        const confirmOk = document.getElementById('confirmOk');
        
        const req1 = document.getElementById('req1');
        const req2 = document.getElementById('req2');
        const req3 = document.getElementById('req3');
        const req4 = document.getElementById('req4');
        const req5 = document.getElementById('req5');
        
        function actualizarBoton() {
            const nombreValido = nameError.style.display === 'none' && nameInput.value.length >= 3;
            const emailValido = emailError.style.display === 'none' && emailInput.value.length > 0;
            const passValido = passwordInput.value.length >= 8 && 
                               /[A-Z]/.test(passwordInput.value) && 
                               /[a-z]/.test(passwordInput.value) && 
                               /[0-9]/.test(passwordInput.value) && 
                               /[@$!%*#?&]/.test(passwordInput.value);
            const confirmValido = confirmError.style.display === 'none' && confirmInput.value.length > 0;
            
            submitBtn.disabled = !(nombreValido && emailValido && passValido && confirmValido);
        }
        
        // NOMBRE
        nameInput.addEventListener('input', function() {
            const valor = this.value.trim();
            const soloLetras = /^[a-zA-ZáéíóúñÁÉÍÓÚÑ\s]+$/;
            
            if (valor.length === 0) {
                nameError.style.display = 'none';
                nameOk.style.display = 'none';
            }
            else if (valor.length < 3) {
                nameError.style.display = 'block';
                nameError.textContent = '❌ Mínimo 3 letras';
                nameOk.style.display = 'none';
            }
            else if (!soloLetras.test(valor)) {
                nameError.style.display = 'block';
                nameError.textContent = '❌ Solo letras, sin números';
                nameOk.style.display = 'none';
            }
            else {
                nameError.style.display = 'none';
                nameOk.style.display = 'block';
            }
            actualizarBoton();
        });
        
        // EMAIL
        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email.length === 0) {
                emailError.style.display = 'none';
                emailOk.style.display = 'none';
            }
            else if (!regex.test(email)) {
                emailError.style.display = 'block';
                emailOk.style.display = 'none';
            }
            else {
                emailError.style.display = 'none';
                emailOk.style.display = 'block';
            }
            actualizarBoton();
        });
        
        // CONTRASEÑA
        function verificarPassword() {
            const pwd = passwordInput.value;
            
            req1.innerHTML = pwd.length >= 8 ? '✓ 8 caracteres mínimo' : '✗ 8 caracteres mínimo';
            req1.className = pwd.length >= 8 ? 'text-green-500' : 'text-gray-500';
            
            req2.innerHTML = /[A-Z]/.test(pwd) ? '✓ Una mayúscula' : '✗ Una mayúscula';
            req2.className = /[A-Z]/.test(pwd) ? 'text-green-500' : 'text-gray-500';
            
            req3.innerHTML = /[a-z]/.test(pwd) ? '✓ Una minúscula' : '✗ Una minúscula';
            req3.className = /[a-z]/.test(pwd) ? 'text-green-500' : 'text-gray-500';
            
            req4.innerHTML = /[0-9]/.test(pwd) ? '✓ Un número' : '✗ Un número';
            req4.className = /[0-9]/.test(pwd) ? 'text-green-500' : 'text-gray-500';
            
            req5.innerHTML = /[@$!%*#?&]/.test(pwd) ? '✓ Carácter especial' : '✗ Carácter especial';
            req5.className = /[@$!%*#?&]/.test(pwd) ? 'text-green-500' : 'text-gray-500';
            
            actualizarBoton();
        }
        
        passwordInput.addEventListener('input', function() {
            verificarPassword();
            confirmarPassword();
        });
        
        // CONFIRMAR
        function confirmarPassword() {
            const pwd = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (confirm.length === 0) {
                confirmError.style.display = 'none';
                confirmOk.style.display = 'none';
            }
            else if (pwd !== confirm) {
                confirmError.style.display = 'block';
                confirmOk.style.display = 'none';
            }
            else {
                confirmError.style.display = 'none';
                confirmOk.style.display = 'block';
            }
            actualizarBoton();
        }
        
        confirmInput.addEventListener('input', confirmarPassword);
        
        // Prevenir envío inválido
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (submitBtn.disabled) {
                e.preventDefault();
                alert('❌ Corrige los errores antes de registrar');
            }
        });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    let formSubmitted = false;
    
    form.addEventListener('submit', function(e) {
        if (formSubmitted) {
            e.preventDefault();
            return false;
        }
        
        formSubmitted = true;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registrando...';
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        
        // Si hay error del servidor, re-habilitar después de 5 segundos
        setTimeout(function() {
            if (formSubmitted) {
                formSubmitted = false;
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Registrarse';
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }, 5000);
    });
    
    // Si hay errores de validación, re-habilitar el botón
    @if($errors->any())
        formSubmitted = false;
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Registrarse';
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    @endif
});
</script>
</body>
</html>