@extends('layouts.app')

@section('title', 'Política de Privacidad | Cocinita Tany')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 to-black pt-28 pb-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-orange-500 hover:text-orange-400 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <div class="text-center mb-10">
            <div class="inline-block p-4 bg-gradient-to-br from-orange-500/20 to-pink-500/20 rounded-3xl mb-4">
                <i class="fas fa-shield-alt text-5xl text-orange-500"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-3">
                Política de <span class="text-gradient">Privacidad</span>
            </h1>
            <p class="text-gray-400">Última actualización: 27 de marzo de 2026</p>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
            <div class="space-y-6 text-gray-300">
                <div>
                    <h2 class="text-xl font-bold text-white mb-3">1. Información que recopilamos</h2>
                    <p>Recopilamos la siguiente información:</p>
                    <ul class="list-disc pl-6 mt-2 space-y-1">
                        <li>Nombre completo</li>
                        <li>Dirección de correo electrónico</li>
                        <li>Número de teléfono</li>
                        <li>Dirección de entrega</li>
                        <li>Historial de pedidos</li>
                        <li>Preferencias de consumo</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-white mb-3">2. Uso de la información</h2>
                    <p>Utilizamos su información para:</p>
                    <ul class="list-disc pl-6 mt-2 space-y-1">
                        <li>Procesar sus pedidos</li>
                        <li>Comunicarnos sobre el estado de sus pedidos</li>
                        <li>Mejorar nuestros servicios</li>
                        <li>Enviar promociones (solo con su consentimiento)</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-white mb-3">3. Protección de datos</h2>
                    <p>Implementamos medidas de seguridad técnicas y organizativas para proteger su información personal contra accesos no autorizados, pérdida o alteración.</p>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-white mb-3">4. Sus derechos</h2>
                    <p>Usted tiene derecho a acceder, rectificar, cancelar u oponerse al tratamiento de sus datos personales (derechos ARCO). Para ejercer estos derechos, contacte a <a href="mailto:privacidad@cocinitatany.com" class="text-orange-500 hover:underline">privacidad@cocinitatany.com</a>.</p>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-white mb-3">5. Contacto</h2>
                    <p>Si tiene preguntas sobre nuestra política de privacidad, contáctenos en: <a href="mailto:privacidad@cocinitatany.com" class="text-orange-500 hover:underline">privacidad@cocinitatany.com</a></p>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('terminos') }}" class="text-orange-500 hover:text-orange-400">
                ← Ver Términos y Condiciones
            </a>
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