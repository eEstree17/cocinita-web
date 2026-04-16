@extends('layouts.app')

@section('title', 'Términos y Condiciones | Cocinita Tany')

@section('content')
<style>
    .terms-container {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .terms-section {
        background: rgba(17, 24, 39, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,140,0,0.2);
        border-radius: 28px;
        padding: 32px;
        margin-bottom: 24px;
        transition: all 0.3s;
    }
    
    .terms-section:hover {
        border-color: #ff8c00;
        box-shadow: 0 10px 30px -10px rgba(255,140,0,0.2);
    }
    
    .terms-title {
        font-size: 1.5rem;
        font-weight: bold;
        color: #ff8c00;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .terms-title i {
        font-size: 1.8rem;
    }
    
    .terms-content {
        color: #d1d5db;
        line-height: 1.6;
    }
    
    .terms-content p {
        margin-bottom: 1rem;
    }
    
    .terms-content ul {
        list-style: disc;
        padding-left: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .terms-content li {
        margin-bottom: 0.5rem;
    }
    
    .last-updated {
        text-align: center;
        color: #6b7280;
        font-size: 0.875rem;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .btn-accept {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        color: white;
        padding: 12px 32px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
    }
    
    .btn-accept:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px -5px rgba(255,140,0,0.4);
    }
    
    .btn-decline {
        background: transparent;
        border: 2px solid rgba(255,140,0,0.3);
        color: #9ca3af;
        padding: 12px 32px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .btn-decline:hover {
        border-color: #ff8c00;
        color: white;
        background: rgba(255,140,0,0.1);
    }
    
    .sticky-buttons {
        position: sticky;
        bottom: 20px;
        background: rgba(0,0,0,0.8);
        backdrop-filter: blur(10px);
        border-radius: 60px;
        padding: 12px 24px;
        display: flex;
        justify-content: center;
        gap: 20px;
        width: fit-content;
        margin: 0 auto;
        border: 1px solid rgba(255,140,0,0.3);
        z-index: 100;
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-28 pb-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 terms-container">
        
        <!-- Botón de regresar -->
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <!-- Header -->
        <div class="text-center mb-10">
            <div class="inline-block p-4 bg-gradient-to-br from-orange-500/20 to-pink-500/20 rounded-3xl mb-4">
                <i class="fas fa-file-contract text-5xl text-orange-500"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-3">
                Términos y <span class="text-gradient">Condiciones</span>
            </h1>
            <p class="text-gray-400">Fecha de última actualización: 27 de marzo de 2026</p>
        </div>

        <!-- Sección 1: Aceptación de términos -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-check-circle"></i>
                <span>1. Aceptación de los Términos</span>
            </div>
            <div class="terms-content">
                <p>Al acceder y utilizar el sitio web de <strong>Cocinita Tany</strong>, usted acepta cumplir con estos Términos y Condiciones. Si no está de acuerdo con alguna parte de estos términos, no debe utilizar nuestros servicios.</p>
                <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Las modificaciones entrarán en vigor inmediatamente después de su publicación en el sitio web.</p>
            </div>
        </div>

        <!-- Sección 2: Servicios ofrecidos -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-utensils"></i>
                <span>2. Servicios Ofrecidos</span>
            </div>
            <div class="terms-content">
                <p>Cocinita Tany ofrece los siguientes servicios:</p>
                <ul>
                    <li>Venta de alimentos y bebidas para consumo en el establecimiento, para llevar o a domicilio.</li>
                    <li>Sistema de pedidos en línea a través de la plataforma web.</li>
                    <li>Gestión de reservaciones de mesas.</li>
                    <li>Programa de fidelización y puntos acumulables.</li>
                </ul>
                <p>Nos reservamos el derecho de modificar, suspender o discontinuar cualquier servicio sin previo aviso.</p>
            </div>
        </div>

        <!-- Sección 3: Proceso de pedido -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-shopping-cart"></i>
                <span>3. Proceso de Pedido</span>
            </div>
            <div class="terms-content">
                <p>Al realizar un pedido a través de nuestra plataforma, usted acepta que:</p>
                <ul>
                    <li>La información proporcionada es verdadera, precisa y completa.</li>
                    <li>El pedido está sujeto a disponibilidad de productos.</li>
                    <li>Los precios mostrados son los vigentes al momento de realizar el pedido.</li>
                    <li>Nos reservamos el derecho de rechazar o cancelar cualquier pedido por motivos de disponibilidad, errores en precios o cualquier otra razón.</li>
                </ul>
                <p>Una vez confirmado el pedido, recibirá un correo electrónico con los detalles del mismo.</p>
            </div>
        </div>

        <!-- Sección 4: Precios y pagos -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-tag"></i>
                <span>4. Precios y Pagos</span>
            </div>
            <div class="terms-content">
                <p><strong>Precios:</strong> Todos los precios están expresados en pesos mexicanos (MXN) e incluyen el Impuesto al Valor Agregado (IVA) correspondiente, a menos que se indique lo contrario.</p>
                <p><strong>Formas de pago:</strong> Aceptamos los siguientes métodos de pago:</p>
                <ul>
                    <li>Efectivo (en el establecimiento)</li>
                    <li>Tarjetas de débito y crédito (Visa, MasterCard, American Express)</li>
                    <li>Transferencia bancaria</li>
                    <li>Pago por aplicación (PayPal, Mercado Pago - próximamente)</li>
                </ul>
                <p><strong>Facturación:</strong> Si requiere factura, deberá proporcionar sus datos fiscales completos (RFC, razón social, etc.) al momento de realizar el pedido.</p>
            </div>
        </div>

        <!-- Sección 5: Entregas y tiempos -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-truck"></i>
                <span>5. Entregas y Tiempos</span>
            </div>
            <div class="terms-content">
                <p><strong>Para consumo local:</strong> El tiempo de preparación estimado es de 15 a 25 minutos, dependiendo de la complejidad del pedido.</p>
                <p><strong>Para llevar:</strong> Recoge tu pedido en el mostrador de Cocinita Tany. Te notificaremos cuando esté listo.</p>
                <p><strong>Domicilio:</strong> Las entregas a domicilio se realizan en un radio de 5 km desde nuestro establecimiento. El tiempo estimado de entrega es de 30 a 45 minutos. El costo de envío se calcula según la distancia.</p>
                <p><strong>Retrasos:</strong> En caso de retrasos por causas ajenas a nuestra voluntad (tráfico, condiciones climáticas, etc.), nos comunicaremos con usted para informar el nuevo tiempo estimado.</p>
            </div>
        </div>

        <!-- Sección 6: Cancelaciones y reembolsos -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-undo-alt"></i>
                <span>6. Cancelaciones y Reembolsos</span>
            </div>
            <div class="terms-content">
                <p><strong>Cancelación de pedido:</strong> Puede cancelar su pedido sin costo hasta antes de que comience su preparación. Una vez que el pedido está en preparación, no se aceptarán cancelaciones.</p>
                <p><strong>Reembolsos:</strong> Los reembolsos se procesarán dentro de los siguientes 5 a 7 días hábiles, dependiendo del método de pago utilizado. El reembolso se aplicará al mismo método de pago utilizado en la compra.</p>
                <p><strong>Productos defectuosos o incorrectos:</strong> Si recibió un producto en mal estado o diferente al solicitado, comuníquese con nosotros dentro de los 30 minutos posteriores a la entrega para gestionar el reemplazo o reembolso.</p>
            </div>
        </div>

        <!-- Sección 7: Datos personales y privacidad -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-shield-alt"></i>
                <span>7. Datos Personales y Privacidad</span>
            </div>
            <div class="terms-content">
                <p>El tratamiento de sus datos personales se realiza conforme a nuestra <a href="{{ route('privacidad') }}" class="text-orange-500 hover:underline">Política de Privacidad</a>. Al utilizar nuestros servicios, usted consiente la recopilación y uso de su información según dicha política.</p>
                <p>Sus datos serán utilizados exclusivamente para:</p>
                <ul>
                    <li>Procesar sus pedidos</li>
                    <li>Comunicarnos con usted sobre el estado de sus pedidos</li>
                    <li>Enviarle promociones y ofertas especiales (solo si acepta recibir comunicaciones)</li>
                    <li>Mejorar nuestros servicios y experiencia de usuario</li>
                </ul>
            </div>
        </div>

        <!-- Sección 8: Responsabilidad -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-gavel"></i>
                <span>8. Limitación de Responsabilidad</span>
            </div>
            <div class="terms-content">
                <p>Cocinita Tany no será responsable por:</p>
                <ul>
                    <li>Daños indirectos, incidentales o consecuentes derivados del uso de nuestros servicios.</li>
                    <li>Retrasos o incumplimientos debido a causas fuera de nuestro control (fuerza mayor, desastres naturales, huelgas, etc.).</li>
                    <li>Errores en la información proporcionada por el usuario.</li>
                    <li>Pérdida de datos o interrupción del servicio debido a mantenimiento o actualizaciones.</li>
                </ul>
                <p>En ningún caso nuestra responsabilidad excederá el monto total pagado por el pedido correspondiente.</p>
            </div>
        </div>

        <!-- Sección 9: Propiedad intelectual -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-copyright"></i>
                <span>9. Propiedad Intelectual</span>
            </div>
            <div class="terms-content">
                <p>Todo el contenido de este sitio web, incluyendo pero no limitado a textos, imágenes, logotipos, diseños, fotografías, videos y software, es propiedad de Cocinita Tany o de sus licenciantes y está protegido por las leyes de propiedad intelectual aplicables.</p>
                <p>Queda prohibida la reproducción, distribución, modificación o uso no autorizado de cualquier contenido sin el consentimiento expreso por escrito de Cocinita Tany.</p>
            </div>
        </div>

        <!-- Sección 10: Ley aplicable -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-balance-scale"></i>
                <span>10. Ley Aplicable</span>
            </div>
            <div class="terms-content">
                <p>Estos términos se rigen por las leyes de los Estados Unidos Mexicanos. Cualquier controversia derivada de estos términos será resuelta por los tribunales competentes de la Ciudad de México.</p>
            </div>
        </div>

        <!-- Sección 11: Contacto -->
        <div class="terms-section">
            <div class="terms-title">
                <i class="fas fa-envelope"></i>
                <span>11. Contacto</span>
            </div>
            <div class="terms-content">
                <p>Si tiene alguna pregunta sobre estos Términos y Condiciones, puede contactarnos a través de:</p>
                <ul>
                    <li><i class="fas fa-envelope mr-2 text-orange-500"></i> Email: legal@cocinitatany.com</li>
                    <li><i class="fas fa-phone mr-2 text-orange-500"></i> Teléfono: 555-123-4567</li>
                    <li><i class="fas fa-map-marker-alt mr-2 text-orange-500"></i> Dirección: Av. Principal #123, Centro, Ciudad de México</li>
                </ul>
            </div>
        </div>

        <!-- Botones de acción sticky -->
        <div class="sticky-buttons">
            <a href="{{ route('register') }}" class="btn-accept">
                <i class="fas fa-check-circle"></i> Acepto los términos
            </a>
            <a href="{{ route('home') }}" class="btn-decline">
                <i class="fas fa-times-circle"></i> No acepto
            </a>
        </div>

        <div class="last-updated">
            <i class="fas fa-sync-alt mr-1"></i> Última actualización: 27 de marzo de 2026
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
</style>
@endsection