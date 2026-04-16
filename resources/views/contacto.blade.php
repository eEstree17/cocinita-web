@extends('layouts.app')

@section('title', 'Contacto | Cocinita Tany')

@section('content')
<style>
    /* Estilos exclusivos para la página de contacto */
    .hero-contacto {
        background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        height: 40vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        margin-bottom: -80px;
    }
    
    .tarjeta-contacto {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.2);
        transition: all 0.3s ease;
        border-radius: 20px;
        padding: 30px;
        height: 100%;
    }
    
    .tarjeta-contacto:hover {
        transform: translateY(-10px);
        border-color: #ff8c00;
        box-shadow: 0 20px 40px rgba(255,140,0,0.2);
    }
    
    .icono-contacto {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin-bottom: 20px;
        transition: all 0.3s;
    }
    
    .tarjeta-contacto:hover .icono-contacto {
        transform: scale(1.1) rotate(360deg);
    }
    
    .mapa-container {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        border: 3px solid rgba(255,140,0,0.3);
    }
    
    .input-contacto {
        width: 100%;
        padding: 15px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 12px;
        color: white;
        transition: all 0.3s;
    }
    
    .input-contacto:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 20px rgba(255,140,0,0.3);
        background: rgba(255,140,0,0.1);
    }
    
    .input-contacto.error {
        border-color: #ef4444;
    }
    
    .input-contacto.valid {
        border-color: #10b981;
    }
    
    .input-contacto::placeholder {
        color: rgba(255,255,255,0.4);
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 5px;
        margin-left: 5px;
        display: none;
    }
    
    .error-message.show {
        display: block;
    }
    
    .btn-enviar {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .btn-enviar:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px rgba(255,140,0,0.4);
    }
    
    .btn-enviar:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }
    
    .horario-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .horario-item:last-child {
        border-bottom: none;
    }
    
    .dia {
        color: #ff8c00;
        font-weight: 600;
    }
    
    .hora {
        color: white;
    }
    
    .red-social {
        width: 45px;
        height: 45px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        transition: all 0.3s;
        border: 1px solid rgba(255,140,0,0.3);
    }
    
    .red-social:hover {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        transform: translateY(-5px) scale(1.1);
        color: white;
    }
    
    .toast-notificacion {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        transform: translateX(400px);
        transition: transform 0.5s ease;
        z-index: 9999;
    }
    
    .toast-notificacion.mostrar {
        transform: translateX(0);
    }
    
    .toast-notificacion.error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }
    
    /* Estilo para el select */
    select.input-contacto {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23ff8c00'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 20px;
        cursor: pointer;
    }
    
    select.input-contacto option {
        background: #1a1a1a;
        color: white;
    }
    
    .whatsapp-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #25D366, #128C7E);
        padding: 12px 24px;
        border-radius: 50px;
        color: white;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s;
        margin-top: 15px;
    }
    
    .whatsapp-link:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
    }
</style>

<!-- HERO SECCIÓN -->
<div class="hero-contacto">
    <div class="text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
            <span style="color: #ff8c00;">Contáctanos</span>
        </h1>
        <p class="text-xl max-w-2xl mx-auto text-gray-200">
            Estamos aquí para escucharte y atenderte
        </p>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL -->
<div class="bg-gradient-to-b from-gray-900 to-black py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- TARJETAS DE CONTACTO - 3 COLUMNAS ACTUALIZADAS -->
        <div class="grid md:grid-cols-3 gap-6 mb-16">
            <!-- Teléfono -->
            <div class="tarjeta-contacto text-center">
                <div class="icono-contacto mx-auto">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Teléfono</h3>
                <p class="text-gray-400 mb-2">Llámanos directamente</p>
                <p class="text-2xl font-bold text-orange-500">722 729 4599</p>
                <p class="text-gray-500 text-sm mt-4">Lun-Dom 9:00 - 18:00 hrs</p>
            </div>
            
            <!-- WhatsApp -->
            <div class="tarjeta-contacto text-center">
                <div class="icono-contacto mx-auto">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">WhatsApp</h3>
                <p class="text-gray-400 mb-2">Pedidos y consultas</p>
                <p class="text-2xl font-bold text-green-500">722 729 4599</p>
                <a href="https://wa.me/7227294599?text=Hola%2C%20quisiera%20hacer%20un%20pedido" 
                   target="_blank"
                   class="whatsapp-link">
                    <i class="fab fa-whatsapp"></i> Enviar mensaje
                </a>
            </div>
            
            <!-- Ubicación -->
            <div class="tarjeta-contacto text-center">
                <div class="icono-contacto mx-auto">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Ubicación</h3>
                <p class="text-gray-400 mb-2">Visítanos</p>
                <p class="text-lg font-bold text-orange-500">Cocina Tania</p>
                <p class="text-white">Estado de México, México</p>
                <a href="https://www.google.com/maps/dir/?api=1&destination=Cocina+Tania" 
                   target="_blank"
                   class="inline-block mt-4 text-orange-500 hover:text-orange-400 text-sm">
                    <i class="fas fa-directions"></i> Cómo llegar
                </a>
            </div>
        </div>

        <!-- MAPA + FORMULARIO - 2 COLUMNAS -->
        <div class="grid lg:grid-cols-2 gap-8 mb-16">
            <!-- Mapa interactivo - MAPA CORRECTO DE COCINA TANIA -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-map-marked-alt text-orange-500 mr-3"></i>
                    Encuéntranos
                </h2>
                <div class="mapa-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.0161016208262!2d-99.49953412573927!3d19.28166598196568!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cdf5a91afbe2c3%3A0x7a82d03cddefc25b!2sCocina%20Tania!5e0!3m2!1ses!2smx!4v1776184694226!5m2!1ses!2smx" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <!-- Horarios -->
                <div class="mt-6 bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-700">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-clock text-orange-500 mr-3"></i>
                        Horarios de atención
                    </h3>
                    
                    <div class="horario-item">
                        <span class="dia">Lunes a Viernes</span>
                        <span class="hora">9:00 - 18:00</span>
                    </div>
                    <div class="horario-item">
                        <span class="dia">Sábados</span>
                        <span class="hora">9:00 - 18:00</span>
                    </div>
                    <div class="horario-item">
                        <span class="dia">Domingos</span>
                        <span class="hora">9:00 - 18:00</span>
                    </div>
                </div>  
            </div>
            
            <!-- Formulario de contacto con validaciones reales -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-paper-plane text-orange-500 mr-3"></i>
                    Envíanos un mensaje
                </h2>
                
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
                    <form id="formContacto">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm">Nombre completo *</label>
                                <input type="text" id="nombre" class="input-contacto" placeholder="Ej. Juan Pérez" 
                                       onkeyup="validarNombre()" onblur="validarNombre()">
                                <div class="error-message" id="error-nombre">
                                    <i class="fas fa-exclamation-circle mr-1"></i> Solo letras y espacios (mínimo 3 caracteres)
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm">Correo electrónico *</label>
                                <input type="email" id="email" class="input-contacto" placeholder="ejemplo@correo.com"
                                       onkeyup="validarEmail()" onblur="validarEmail()">
                                <div class="error-message" id="error-email">
                                    <i class="fas fa-exclamation-circle mr-1"></i> Ingresa un correo válido (ejemplo@dominio.com)
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-400 mb-2 text-sm">Teléfono (opcional)</label>
                            <input type="tel" id="telefono" class="input-contacto" placeholder="7227294599" maxlength="10"
                                   onkeypress="return soloNumeros(event)" onkeyup="validarTelefono()" onblur="validarTelefono()">
                            <div class="error-message" id="error-telefono">
                                <i class="fas fa-exclamation-circle mr-1"></i> Debe tener exactamente 10 dígitos numéricos
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-400 mb-2 text-sm">Asunto *</label>
                            <select id="asunto" class="input-contacto" onchange="validarAsunto()" onblur="validarAsunto()">
                                <option value="" disabled selected>Selecciona un asunto</option>
                                <option value="reservacion">📅 Reservación</option>
                                <option value="pedido">🍽️ Pedido a domicilio</option>
                                <option value="queja">📝 Queja o sugerencia</option>
                                <option value="informacion">ℹ️ Información general</option>
                                <option value="trabajo">💼 Oportunidad de trabajo</option>
                                <option value="otro">❓ Otro</option>
                            </select>
                            <div class="error-message" id="error-asunto">
                                <i class="fas fa-exclamation-circle mr-1"></i> Selecciona un asunto
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-400 mb-2 text-sm">Mensaje *</label>
                            <textarea id="mensaje" rows="5" class="input-contacto" placeholder="Escribe tu mensaje aquí..."
                                      onkeyup="validarMensaje()" onblur="validarMensaje()"></textarea>
                            <div class="error-message" id="error-mensaje">
                                <i class="fas fa-exclamation-circle mr-1"></i> El mensaje debe tener al menos 10 caracteres
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <input type="checkbox" id="terminos" class="w-5 h-5 rounded bg-gray-700 border-gray-600 text-orange-500" onchange="validarTerminos()">
                            <label for="terminos" class="text-gray-400 text-sm">
                                Acepto los <a href="{{ route('terminos') }}" target="_blank" class="text-orange-500 hover:underline">términos y condiciones</a>
                            </label>
                        </div>
                        <div class="error-message" id="error-terminos" style="margin-top: -10px; margin-bottom: 10px;">
                            <i class="fas fa-exclamation-circle mr-1"></i> Debes aceptar los términos y condiciones
                        </div>
                        
                        <button type="submit" id="btnSubmit" class="btn-enviar w-full" disabled>
                            <i class="fas fa-paper-plane mr-2"></i>
                            Enviar mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NOTIFICACIÓN TOAST -->
<div id="toast" class="toast-notificacion">
    <i class="fas fa-check-circle mr-2"></i>
    <span id="toast-mensaje">Mensaje enviado con éxito</span>
</div>

@push('scripts')
<script>
    // Función para solo números
    function soloNumeros(event) {
        const charCode = event.which ? event.which : event.keyCode;
        if (charCode < 48 || charCode > 57) {
            event.preventDefault();
            return false;
        }
        return true;
    }
    
    // Validación de nombre (solo letras y espacios)
    function validarNombre() {
        const nombre = document.getElementById('nombre');
        const error = document.getElementById('error-nombre');
        const valor = nombre.value.trim();
        const regex = /^[a-zA-ZáéíóúñÁÉÍÓÚÑ\s]{3,}$/;
        
        if (valor === '') {
            nombre.classList.add('error');
            nombre.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else if (!regex.test(valor)) {
            nombre.classList.add('error');
            nombre.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else {
            nombre.classList.remove('error');
            nombre.classList.add('valid');
            error.classList.remove('show');
            return true;
        }
    }
    
    // Validación de email
    function validarEmail() {
        const email = document.getElementById('email');
        const error = document.getElementById('error-email');
        const valor = email.value.trim();
        const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        
        if (valor === '') {
            email.classList.add('error');
            email.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else if (!regex.test(valor)) {
            email.classList.add('error');
            email.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else {
            email.classList.remove('error');
            email.classList.add('valid');
            error.classList.remove('show');
            return true;
        }
    }
    
    // Validación de teléfono (10 dígitos)
    function validarTelefono() {
        const telefono = document.getElementById('telefono');
        const error = document.getElementById('error-telefono');
        const valor = telefono.value.trim();
        
        if (valor === '') {
            telefono.classList.remove('error');
            telefono.classList.remove('valid');
            error.classList.remove('show');
            return true; // Opcional, no es obligatorio
        } else if (valor.length !== 10 || !/^\d+$/.test(valor)) {
            telefono.classList.add('error');
            telefono.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else {
            telefono.classList.remove('error');
            telefono.classList.add('valid');
            error.classList.remove('show');
            return true;
        }
    }
    
    // Validación de asunto
    function validarAsunto() {
        const asunto = document.getElementById('asunto');
        const error = document.getElementById('error-asunto');
        const valor = asunto.value;
        
        if (valor === '') {
            asunto.classList.add('error');
            asunto.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else {
            asunto.classList.remove('error');
            asunto.classList.add('valid');
            error.classList.remove('show');
            return true;
        }
    }
    
    // Validación de mensaje
    function validarMensaje() {
        const mensaje = document.getElementById('mensaje');
        const error = document.getElementById('error-mensaje');
        const valor = mensaje.value.trim();
        
        if (valor === '') {
            mensaje.classList.add('error');
            mensaje.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else if (valor.length < 10) {
            mensaje.classList.add('error');
            mensaje.classList.remove('valid');
            error.classList.add('show');
            return false;
        } else {
            mensaje.classList.remove('error');
            mensaje.classList.add('valid');
            error.classList.remove('show');
            return true;
        }
    }
    
    // Validación de términos
    function validarTerminos() {
        const terminos = document.getElementById('terminos');
        const error = document.getElementById('error-terminos');
        
        if (!terminos.checked) {
            error.classList.add('show');
            return false;
        } else {
            error.classList.remove('show');
            return true;
        }
    }
    
    // Validar todo el formulario
    function validarFormulario() {
        const nombreValido = validarNombre();
        const emailValido = validarEmail();
        const telefonoValido = validarTelefono();
        const asuntoValido = validarAsunto();
        const mensajeValido = validarMensaje();
        const terminosValido = document.getElementById('terminos').checked;
        
        const btn = document.getElementById('btnSubmit');
        
        if (nombreValido && emailValido && telefonoValido && asuntoValido && mensajeValido && terminosValido) {
            btn.disabled = false;
            return true;
        } else {
            btn.disabled = true;
            return false;
        }
    }
    
    // Mostrar toast
    function mostrarToast(mensaje, esError = false) {
        const toast = document.getElementById('toast');
        const toastMsg = document.getElementById('toast-mensaje');
        
        if (esError) {
            toast.classList.add('error');
        } else {
            toast.classList.remove('error');
        }
        
        toastMsg.textContent = mensaje;
        toast.classList.add('mostrar');
        
        setTimeout(() => {
            toast.classList.remove('mostrar');
        }, 5000);
    }
    
    // Enviar formulario (real)
    function enviarFormulario(event) {
        event.preventDefault();
        
        if (!validarFormulario()) {
            mostrarToast('Por favor completa todos los campos correctamente', true);
            return false;
        }
        
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Enviando...';
        
        const datos = {
            nombre: document.getElementById('nombre').value,
            email: document.getElementById('email').value,
            telefono: document.getElementById('telefono').value,
            asunto: document.getElementById('asunto').value,
            mensaje: document.getElementById('mensaje').value,
            _token: '{{ csrf_token() }}'
        };
        
        fetch('{{ route("contacto.enviar") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                mostrarToast('¡Mensaje enviado con éxito! Te contactaremos pronto.');
                document.getElementById('formContacto').reset();
                document.querySelectorAll('.input-contacto').forEach(input => {
                    input.classList.remove('valid', 'error');
                });
            } else {
                mostrarToast(data.message || 'Error al enviar el mensaje', true);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarToast('Error de conexión. Intenta de nuevo más tarde.', true);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Enviar mensaje';
        });
        
        return false;
    }
    
    // Asignar eventos
    document.getElementById('nombre').addEventListener('input', validarFormulario);
    document.getElementById('email').addEventListener('input', validarFormulario);
    document.getElementById('telefono').addEventListener('input', validarFormulario);
    document.getElementById('asunto').addEventListener('change', validarFormulario);
    document.getElementById('mensaje').addEventListener('input', validarFormulario);
    document.getElementById('terminos').addEventListener('change', validarFormulario);
    document.getElementById('formContacto').addEventListener('submit', enviarFormulario);
    
    // Inicializar validaciones
    validarFormulario();
    
    // Animación al hacer scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    document.querySelectorAll('.tarjeta-contacto').forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = `all 0.5s ease ${index * 0.1}s`;
        observer.observe(el);
    });
</script>
@endpush

@endsection