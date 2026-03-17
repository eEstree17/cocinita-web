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
    
    .input-contacto::placeholder {
        color: rgba(255,255,255,0.4);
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
    
    .btn-enviar::before {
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
    
    .btn-enviar:hover::before {
        width: 300px;
        height: 300px;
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
        
        <!-- TARJETAS DE CONTACTO - 3 COLUMNAS -->
        <div class="grid md:grid-cols-3 gap-6 mb-16">
            <!-- Teléfono -->
            <div class="tarjeta-contacto text-center">
                <div class="icono-contacto mx-auto">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Teléfono</h3>
                <p class="text-gray-400 mb-2">Llámanos directamente</p>
                <p class="text-2xl font-bold text-orange-500">555-123-4567</p>
                <p class="text-gray-500 text-sm mt-4">Lun-Dom 9:00 - 18:00 hrs</p>
            </div>
            
            <!-- Email -->
            <div class="tarjeta-contacto text-center">
                <div class="icono-contacto mx-auto">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Correo Electrónico</h3>
                <p class="text-gray-400 mb-2">Escríbenos tus dudas</p>
                <p class="text-xl font-bold text-orange-500 break-all">info@cocinitatany.com</p>
                <p class="text-gray-500 text-sm mt-4">Respuesta en 24-48 horas</p>
            </div>
            
            <!-- Ubicación -->
            <div class="tarjeta-contacto text-center">
                <div class="icono-contacto mx-auto">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Ubicación</h3>
                <p class="text-gray-400 mb-2">Visítanos</p>
                <p class="text-lg font-bold text-orange-500">Av. Principal #123</p>
                <p class="text-white">Colonia Centro, Ciudad de México</p>
            </div>
        </div>

        <!-- MAPA + FORMULARIO - 2 COLUMNAS -->
        <div class="grid lg:grid-cols-2 gap-8 mb-16">
            <!-- Mapa interactivo -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-map-marked-alt text-orange-500 mr-3"></i>
                    Encuéntranos
                </h2>
                <div class="mapa-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.801202218403!2d-99.1748896845796!3d19.425546046785775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff35f5bd1563%3A0x6c7a8b5b3b3b3b3b!2sZ%C3%B3calo%20-%20Plaza%20de%20la%20Constituci%C3%B3n!5e0!3m2!1ses-419!2smx!4v1709765432100!5m2!1ses-419!2smx"
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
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
                        <span class="hora">9:00 - 22:00</span>
                    </div>
                    <div class="horario-item">
                        <span class="dia">Sábados</span>
                        <span class="hora">10:00 - 23:00</span>
                    </div>
                    <div class="horario-item">
                        <span class="dia">Domingos</span>
                        <span class="hora">10:00 - 20:00</span>
                    </div>
                </div>
            </div>
            
            <!-- Formulario de contacto -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-paper-plane text-orange-500 mr-3"></i>
                    Envíanos un mensaje
                </h2>
                
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
                    <form id="formContacto" onsubmit="return enviarFormulario(event)">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm">Nombre completo</label>
                                <input type="text" id="nombre" class="input-contacto" placeholder="Ej. Juan Pérez" required>
                            </div>
                            <div>
                                <label class="block text-gray-400 mb-2 text-sm">Correo electrónico</label>
                                <input type="email" id="email" class="input-contacto" placeholder="ejemplo@correo.com" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-400 mb-2 text-sm">Teléfono (opcional)</label>
                            <input type="tel" id="telefono" class="input-contacto" placeholder="55 1234 5678">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-400 mb-2 text-sm">Asunto</label>
                            <select id="asunto" class="input-contacto" required>
                                <option value="" disabled selected>Selecciona un asunto</option>
                                <option value="reservacion">Reservación</option>
                                <option value="queja">Queja o sugerencia</option>
                                <option value="informacion">Información general</option>
                                <option value="trabajo">Oportunidad de trabajo</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-400 mb-2 text-sm">Mensaje</label>
                            <textarea id="mensaje" rows="5" class="input-contacto" placeholder="Escribe tu mensaje aquí..." required></textarea>
                        </div>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <input type="checkbox" id="terminos" class="w-5 h-5 rounded bg-gray-700 border-gray-600 text-orange-500" required>
                            <label for="terminos" class="text-gray-400 text-sm">
                                Acepto los <a href="#" class="text-orange-500 hover:underline">términos y condiciones</a>
                            </label>
                        </div>
                        
                        <button type="submit" class="btn-enviar w-full">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Enviar mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- REDES SOCIALES -->
        <div class="text-center">
            <h2 class="text-2xl font-bold text-white mb-6">
                <i class="fas fa-hashtag text-orange-500 mr-3"></i>
                Síguenos en redes sociales
            </h2>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#" class="red-social" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="red-social" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="red-social" target="_blank">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="red-social" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="#" class="red-social" target="_blank">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="#" class="red-social" target="_blank">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
            
            <p class="text-gray-500 text-sm mt-6">
                ¡Síguenos y entérate de promociones exclusivas!
            </p>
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
    function mostrarToast(mensaje, esError = false) {
        const toast = document.getElementById('toast');
        const toastMsg = document.getElementById('toast-mensaje');
        
        if (esError) {
            toast.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
        } else {
            toast.style.background = 'linear-gradient(135deg, #10b981, #059669)';
        }
        
        toastMsg.textContent = mensaje;
        toast.classList.add('mostrar');
        
        setTimeout(() => {
            toast.classList.remove('mostrar');
        }, 5000);
    }

    function enviarFormulario(event) {
        event.preventDefault();
        
        // Obtener datos del formulario
        const nombre = document.getElementById('nombre').value;
        const email = document.getElementById('email').value;
        const telefono = document.getElementById('telefono').value;
        const asunto = document.getElementById('asunto').value;
        const mensaje = document.getElementById('mensaje').value;
        const terminos = document.getElementById('terminos').checked;
        
        // Validaciones básicas
        if (!nombre || !email || !asunto || !mensaje || !terminos) {
            mostrarToast('Por favor completa todos los campos requeridos', true);
            return false;
        }
        
        if (!email.includes('@') || !email.includes('.')) {
            mostrarToast('Por favor ingresa un correo electrónico válido', true);
            return false;
        }
        
        // Aquí iría la petición AJAX para enviar el formulario
        // Por ahora simulamos el envío
        
        mostrarToast('¡Mensaje enviado con éxito! Te contactaremos pronto.');
        
        // Limpiar formulario
        document.getElementById('formContacto').reset();
        
        return false;
    }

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