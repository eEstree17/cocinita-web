@extends('layouts.app')

@section('title', 'Cocinita Tany | El Sabor del Hogar')

@section('content')
<style>
    /* ===== ANIMACIONES AVANZADAS ===== */
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(255,140,0,0.3); }
        50% { box-shadow: 0 0 40px rgba(255,140,0,0.7); }
    }
    
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes zoomIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    
    @keyframes rotateIn {
        from { opacity: 0; transform: rotate(-15deg); }
        to { opacity: 1; transform: rotate(0); }
    }
    
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }
    
    @keyframes ripple {
        0% { transform: scale(0); opacity: 1; }
        100% { transform: scale(4); opacity: 0; }
    }
    
    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Clases de animación */
    .animate-float { animation: float 6s ease-in-out infinite; }
    .animate-pulse-glow { animation: pulse-glow 3s infinite; }
    .animate-slide-left { animation: slideInLeft 1s ease-out; }
    .animate-slide-right { animation: slideInRight 1s ease-out; }
    .animate-slide-up { animation: slideInUp 1s ease-out; }
    .animate-zoom { animation: zoomIn 0.8s ease-out; }
    .animate-rotate { animation: rotateIn 0.8s ease-out; }
    
    /* Efectos especiales */
    .hero-zoom {
        animation: zoomHero 25s ease-in-out infinite alternate;
    }
    @keyframes zoomHero {
        0% { transform: scale(1); }
        100% { transform: scale(1.15); }
    }

    .text-gradient {
        background: linear-gradient(135deg, #ff8c00, #ff5500, #ff0080, #ff8c00);
        background-size: 300% 300%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradientShift 8s ease infinite;
    }

    .text-gradient-simple {
        background: linear-gradient(135deg, #ff8c00, #ff5500);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .card-hover {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    .card-hover:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 30px 50px -15px rgba(255,140,0,0.5);
    }
    .card-hover::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #ff8c00, #ff0080, transparent);
        transition: left 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        z-index: 10;
    }
    .card-hover:hover::before {
        left: 100%;
    }

    .border-glow {
        border: 2px solid transparent;
        background: linear-gradient(#1a1a1a, #1a1a1a) padding-box, 
                    linear-gradient(135deg, #ff8c00, #ff0080, #ff8c00) border-box;
        background-size: 300% 300%;
        animation: gradientShift 8s ease infinite;
        transition: transform 0.3s;
    }
    .border-glow:hover {
        transform: scale(1.05);
    }

    .price-tag {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 30px;
        background: linear-gradient(135deg, #ff8c00, #ff5500, #ff0080);
        background-size: 200% 200%;
        animation: gradientShift 3s ease infinite;
        color: white;
        font-weight: bold;
        position: relative;
        overflow: hidden;
    }

    .glow-btn {
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
        z-index: 1;
    }
    .glow-btn::before {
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
        z-index: -1;
    }
    .glow-btn:hover::before {
        width: 300px;
        height: 300px;
    }
    .glow-btn {
        animation: pulse-glow 2.5s infinite;
    }

    .reveal-text {
        position: relative;
        overflow: hidden;
    }
    .reveal-text::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,140,0,0.3), transparent);
        transform: translateX(-100%);
        animation: reveal 3s infinite;
    }
    @keyframes reveal {
        0% { transform: translateX(-100%); }
        50% { transform: translateX(100%); }
        100% { transform: translateX(100%); }
    }

    .shimmer {
        position: relative;
        overflow: hidden;
    }
    .shimmer::before {
        content: '';
        position: absolute;
        top: 0;
        left: -150%;
        width: 200%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transform: skewX(-25deg);
        animation: shimmer 3s infinite;
    }
    @keyframes shimmer {
        0% { left: -150%; }
        50% { left: 150%; }
        100% { left: 150%; }
    }

    .ripple-effect {
        position: relative;
        overflow: hidden;
    }
    .ripple-effect:after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }
    .ripple-effect:focus:not(:active)::after {
        animation: ripple 0.8s ease-out;
    }

    .typing-effect {
        border-right: 3px solid #ff8c00;
        white-space: nowrap;
        overflow: hidden;
        width: 0;
        animation: typing 3.5s steps(40, end) forwards, blink-caret 0.75s step-end infinite;
    }
    @keyframes typing {
        from { width: 0; }
        to { width: 100%; }
    }
    @keyframes blink-caret {
        from, to { border-color: transparent; }
        50% { border-color: #ff8c00; }
    }

    .floating-shape {
        position: absolute;
        background: radial-gradient(circle at 30% 30%, rgba(255,140,0,0.2), transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
        animation: float 15s ease-in-out infinite;
    }

    .particle {
        position: absolute;
        background: rgba(255,140,0,0.3);
        border-radius: 50%;
        pointer-events: none;
        animation: particleFloat 10s infinite linear;
    }
    @keyframes particleFloat {
        0% { transform: translateY(100vh) scale(0); opacity: 0; }
        50% { opacity: 1; }
        100% { transform: translateY(-100vh) scale(1); opacity: 0; }
    }

    .counter-number {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: inline-block;
    }

    .wave-divider {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    .wave-divider svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 100px;
    }

    /* Estilos para el menú flotante */
    .floating-menu-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        box-shadow: 0 5px 20px rgba(255,140,0,0.5);
        cursor: pointer;
        transition: all 0.3s;
        z-index: 40;
    }
    .floating-menu-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 25px rgba(255,140,0,0.7);
    }
</style>

<!-- PARTICULAS DE FONDO (Efecto visual) -->
@for($i = 0; $i < 20; $i++)
    <div class="particle" 
         style="left: {{ rand(0, 100) }}%; width: {{ rand(2, 8) }}px; height: {{ rand(2, 8) }}px; 
                background: rgba(255, {{ rand(100, 200) }}, 0, {{ rand(1, 5)/10 }});
                animation-delay: {{ rand(0, 5) }}s; animation-duration: {{ rand(8, 20) }}s;">
    </div>
@endfor

<!-- FORMAS FLOTANTES DE FONDO -->
<div class="floating-shape" style="top: 10%; left: 5%; width: 300px; height: 300px; animation-delay: 0s;"></div>
<div class="floating-shape" style="bottom: 10%; right: 5%; width: 400px; height: 400px; animation-delay: -5s; background: radial-gradient(circle at 30% 30%, rgba(255,0,128,0.15), transparent 70%);"></div>

<!-- HERO SECTION CON PARALLAX -->
<section class="relative h-screen min-h-[800px] overflow-hidden flex items-center justify-center">
    <!-- Imagen de fondo con zoom -->
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=2070" 
             class="w-full h-full object-cover hero-zoom opacity-50"
             alt="Comida mexicana">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/70"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-transparent to-black/60"></div>
    </div>
    
    <!-- Patrón de fondo sutil -->
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.2'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <!-- Contenido del Hero -->
    <div class="relative z-10 text-center px-6 max-w-6xl mx-auto">
        <!-- Badge animado con shimmer -->
        <div class="inline-block mb-8 animate-slide-up">
            <span class="px-6 py-3 bg-gradient-to-r from-orange-500/20 to-pink-500/20 rounded-full border border-orange-500/30 text-sm text-orange-400 backdrop-blur-sm inline-flex items-center gap-2 shimmer">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                🍽️ ¡Nuevo menú de temporada 2026!
            </span>
        </div>

        <!-- Título principal con efecto de escritura -->
        <h1 class="text-6xl md:text-8xl font-black text-white mb-6 leading-[1.1]">
            <span class="block typing-effect mx-auto" style="width: fit-content; animation: typing 3.5s steps(40, end) forwards, blink-caret 0.75s step-end infinite;">El Sabor</span>
            <span class="text-gradient text-7xl md:text-9xl block mt-4 animate-zoom">del Hogar</span>
        </h1>
        
        <!-- Descripción con reveal -->
        <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto reveal-text animate-slide-up" style="animation-delay: 0.3s;">
            Los únicos y auténticos chilaquiles que te harán sentir en casa. 
            Comida casera mexicana con 10 años de tradición y el sazón de la abuela.
        </p>
        
        <!-- Botones de acción con efectos -->
        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center animate-slide-up" style="animation-delay: 0.5s;">
            <a href="#menu" 
               class="group relative px-10 py-5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-bold text-lg overflow-hidden glow-btn ripple-effect"
               onclick="event.preventDefault(); document.querySelector('#menu').scrollIntoView({behavior: 'smooth'});">
                <span class="relative z-10 flex items-center gap-2">
                    Ver menú completo
                    <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                </span>
            </a>
            
            <a href="#historia" 
               class="px-10 py-5 border-2 border-orange-500/50 text-orange-500 rounded-full font-bold text-lg hover:bg-orange-500/10 transition-all hover:scale-105 backdrop-blur-sm flex items-center gap-2 group"
               onclick="event.preventDefault(); document.querySelector('#historia').scrollIntoView({behavior: 'smooth'});">
                <span>Nuestra Historia</span>
                <i class="fas fa-heart group-hover:text-pink-500 transition-colors"></i>
            </a>
        </div>

        <!-- Stats flotantes con contadores animados -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 max-w-3xl mx-auto mt-20">
            <div class="text-center border-glow p-6 rounded-2xl animate-slide-up" style="animation-delay: 0.7s;">
                <div class="counter-number counter" data-target="10">0</div>
                <div class="text-sm text-gray-400 mt-2">Años de tradición</div>
            </div>
            <div class="text-center border-glow p-6 rounded-2xl animate-slide-up" style="animation-delay: 0.9s;">
                <div class="counter-number counter" data-target="50">0</div>
                <div class="text-sm text-gray-400 mt-2">Platillos únicos</div>
            </div>
            <div class="text-center border-glow p-6 rounded-2xl animate-slide-up" style="animation-delay: 1.1s;">
                <div class="counter-number counter" data-target="15">0</div>
                <div class="text-sm text-gray-400 mt-2">Años de tradición</div>
            </div>
        </div>
    </div>

    <!-- Wave Divider -->
    <div class="wave-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="url(#gradient)"></path>
            <path d="M0,0V15.81C13,21.25,27.93,25.74,44.52,29.33c79.26,18.14,162.5,9.62,240.83-9.08C360.94,3,437.46-7.5,514.33,7.86c77,15.37,151.82,37.83,227.53,42.32,80.07,4.76,160.56-9.21,240.09-28.67,31.19-7.63,62-16.92,92.57-27.57C1112.49,2.59,1200-16.5,1200-16.5V0Z" opacity=".5" fill="url(#gradient)"></path>
            <defs>
                <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" style="stop-color:#ff8c00;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#ff0080;stop-opacity:1" />
                </linearGradient>
            </defs>
        </svg>
    </div>
    
    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce cursor-pointer z-20"
         onclick="document.querySelector('#historia').scrollIntoView({behavior: 'smooth'});">
        <div class="w-10 h-16 border-2 border-orange-500/30 rounded-full flex justify-center hover:border-orange-500 transition-colors">
            <div class="w-1.5 h-4 bg-gradient-to-b from-orange-500 to-pink-500 rounded-full mt-2 animate-pulse"></div>
        </div>
    </div>
</section>

<!-- SECCIÓN HISTORIA MEJORADA -->
<section id="historia" class="relative py-32 overflow-hidden bg-gradient-to-b from-black to-zinc-950">
    <!-- Fondo decorativo -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-500 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-pink-500 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Columna izquierda: Texto -->
            <div data-aos="fade-right" data-aos-duration="1000">
                <div class="inline-block mb-6 animate-slide-left">
                    <span class="text-orange-500 font-bold tracking-[0.3em] uppercase text-sm bg-orange-500/10 px-4 py-2 rounded-full">
                        👨‍🍳 Nuestra esencia
                    </span>
                </div>
                
                <h2 class="text-5xl font-bold text-white mt-6 mb-8 animate-slide-left" style="animation-delay: 0.2s;">
                    Bienvenidos a<br>
                    <span class="text-gradient relative">
                        Cocinita Tany
                        <span class="absolute -bottom-2 left-0 w-full h-1 bg-gradient-to-r from-orange-500 to-pink-500 rounded-full shimmer"></span>
                    </span>
                </h2>
                
                <div class="space-y-6 text-gray-400 text-lg leading-relaxed animate-slide-left" style="animation-delay: 0.4s;">
                    <p class="reveal-text">
                        Somos una fondita de corazón mexicano donde cada platillo se prepara con ingredientes frescos, tradición y mucho cariño.
                    </p>
                    <p class="reveal-text" style="animation-delay: 0.5s;">
                        Aquí no solo servimos comida, servimos recuerdos. Cada bocado te transportará a la cocina de la abuela.
                    </p>
                </div>
                
                <!-- Valores con tarjetas 3D -->
                <div class="grid grid-cols-3 gap-4 mt-12">
                    <div class="border-glow p-5 rounded-2xl text-center hover:scale-105 transition card-hover">
                        <div class="text-3xl mb-2 animate-float">🍅</div>
                        <h4 class="font-bold text-white text-sm">Frescura</h4>
                        <p class="text-xs text-gray-500 italic">100% natural</p>
                    </div>
                    <div class="border-glow p-5 rounded-2xl text-center hover:scale-105 transition card-hover">
                        <div class="text-3xl mb-2 animate-float" style="animation-delay: 0.5s;">⏰</div>
                        <h4 class="font-bold text-white text-sm">Horarios</h4>
                        <p class="text-xs text-gray-500 italic">Lun-Dom 9-18h</p>
                    </div>
                    <div class="border-glow p-5 rounded-2xl text-center hover:scale-105 transition card-hover">
                        <div class="text-3xl mb-2 animate-float" style="animation-delay: 1s;">🚚</div>
                        <h4 class="font-bold text-white text-sm">Envío</h4>
                        <p class="text-xs text-gray-500 italic">A domicilio</p>
                    </div>
                </div>
            </div>
            
            <!-- Columna derecha: Imagen con efecto flotante -->
            <div class="relative flex justify-center animate-slide-right">
                <div class="relative w-full max-w-md">
                    <div class="absolute inset-0 bg-gradient-to-r from-orange-500 to-pink-500 rounded-3xl blur-2xl opacity-30 animate-pulse"></div>
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c" 
                         class="rounded-3xl shadow-2xl border-4 border-white/10 relative z-10 animate-float">
                    <div class="absolute -bottom-8 -right-8 w-24 h-24 bg-gradient-to-br from-orange-600 to-pink-600 rounded-full flex items-center justify-center text-5xl shadow-2xl border-4 border-black animate-rotate">
                        🌮
                    </div>
                    <div class="absolute -top-8 -left-8 w-16 h-16 bg-gradient-to-br from-orange-500 to-pink-500 rounded-full flex items-center justify-center text-3xl shadow-2xl border-4 border-black animate-bounce">
                        🍳
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECCIÓN MENÚ CON PRODUCTOS -->
<section id="menu" class="py-32 bg-gradient-to-b from-zinc-950 to-black">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Header -->
        <div class="text-center mb-16">
            <span class="px-6 py-2 bg-gradient-to-r from-orange-500/10 to-pink-500/10 text-orange-500 rounded-full text-sm font-bold border border-orange-500/20 inline-block mb-6 shimmer">
                🔥 LO MÁS PEDIDO
            </span>
            
            <h2 class="text-5xl font-bold text-white mb-6">
                Descubre nuestras<br>
                <span class="text-gradient relative">
                    especialidades
                    <span class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-orange-500 to-pink-500 rounded-full shimmer"></span>
                </span>
            </h2>
            
            <p class="text-gray-400 text-lg max-w-2xl mx-auto animate-slide-up">
                Platillos preparados con ingredientes frescos y el sazón que solo la abuela Tany sabe dar
            </p>
        </div>
        
        <!-- Grid de productos -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($productos ?? [] as $index => $producto)
                <div class="bg-gradient-to-b from-zinc-900/50 to-zinc-900/80 rounded-3xl overflow-hidden border border-white/5 card-hover"
                     style="animation: slideInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                    <div class="h-56 overflow-hidden relative">
                        <img src="{{ $producto->imagen ?? 'https://via.placeholder.com/400x300?text=Cocinita+Tany' }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                             alt="{{ $producto->nombre }}">
                        
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full flex items-center gap-1 shimmer">
                                <i class="fas fa-fire"></i> POPULAR
                            </span>
                        </div>
                        
                        <div class="absolute bottom-4 right-4 px-3 py-1 bg-black/70 backdrop-blur-sm text-white text-xs rounded-full border border-white/10">
                            <i class="far fa-clock mr-1"></i> {{ $producto->tiempo_preparacion ?? 15 }} min
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-xl font-bold text-white">{{ $producto->nombre }}</h3>
                            <div class="flex text-orange-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= 5 ? 'text-orange-500' : 'text-gray-600' }}"></i>
                                @endfor
                            </div>
                        </div>
                        
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            {{ $producto->descripcion ?? 'Delicioso platillo tradicional mexicano' }}
                        </p>
                        
                        <div class="flex justify-between items-center pt-4 border-t border-white/5">
                            <div>
                                <span class="text-xs text-gray-600 block">Desde</span>
                                <span class="price-tag text-xl">
                                    ${{ number_format($producto->precio, 2) }}
                                </span>
                            </div>
                            
                            <div class="flex gap-2">
                                <button class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center text-orange-500 hover:bg-orange-500 hover:text-white transition-all hover:scale-110"
                                        onclick="agregarAlCarrito({{ $producto->id }})"
                                        data-tooltip="Agregar al carrito">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                
                                <a href="{{ route('producto.detalle', $producto->id) }}" 
                                   class="w-10 h-10 bg-gradient-to-r from-orange-500 to-pink-500 rounded-full flex items-center justify-center text-white hover:scale-110 transition"
                                   data-tooltip="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Cards de ejemplo con animaciones -->
                @php
                    $ejemplos = [
                        ['nombre' => 'Chilaquiles Verdes', 'precio' => 89.00, 'descripcion' => 'Totopos crujientes con salsa verde, crema, queso fresco y cebolla', 'imagen' => 'https://patijinich.com/es/wp-content/uploads/sites/3/2017/07/207-chilaquiles-verdes.jpg'],
                        ['nombre' => 'Tacos al Pastor', 'precio' => 120.00, 'descripcion' => 'Tortilla de maíz con pastor, piña, cebolla y cilantro', 'imagen' => 'https://images.unsplash.com/photo-1599974579688-8dbdd335c77f'],
                        ['nombre' => 'Enchiladas de Mole', 'precio' => 135.00, 'descripcion' => 'Tortillas bañadas en mole poblano con pollo deshebrado', 'imagen' => 'https://comedera.com/wp-content/uploads/sites/9/2025/10/enmoladas-de-pollo.jpg'],
                        ['nombre' => 'Huevos Rancheros', 'precio' => 95.00, 'descripcion' => 'Huevos estrellados sobre tortilla con salsa ranchera', 'imagen' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8'],
                        ['nombre' => 'Pozole Rojo', 'precio' => 145.00, 'descripcion' => 'Caldo tradicional con maíz cacahuazintle y carne de cerdo', 'imagen' => 'https://www.cocinavital.mx/wp-content/uploads/2024/05/pozole-rojo-1-634x420.jpg'],
                        ['nombre' => 'Flan Napolitano', 'precio' => 65.00, 'descripcion' => 'Postre tradicional de huevo con caramelo', 'imagen' => 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjqjMREXFNkfAtrZ2-MCFc1iQAOXIC-d7QjMPvXLeLlMeEDuMuXLqmnbXp_-pIAHIusNl7J2ognvuKKlG-XvAkXKsKTr0AjtDYy4EARgXJH9d9h88dYGZv26NeU4RlsQaf_RSHIt-gFEQk//?imgmax=800'],
                    ];
                @endphp
                
                @foreach($ejemplos as $index => $item)
                    <div class="bg-gradient-to-b from-zinc-900/50 to-zinc-900/80 rounded-3xl overflow-hidden border border-white/5 card-hover"
                         style="animation: slideInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                        <div class="h-56 overflow-hidden relative">
                            <img src="{{ $item['imagen'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full flex items-center gap-1 shimmer">
                                    <i class="fas fa-fire"></i> POPULAR
                                </span>
                            </div>
                            <div class="absolute bottom-4 right-4 px-3 py-1 bg-black/70 backdrop-blur-sm text-white text-xs rounded-full border border-white/10">
                                <i class="far fa-clock mr-1"></i> 15 min
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-xl font-bold text-white">{{ $item['nombre'] }}</h3>
                                <div class="flex text-orange-500 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-orange-500"></i>
                                    @endfor
                                </div>
                            </div>
                            
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                                {{ $item['descripcion'] }}
                            </p>
                            
                            <div class="flex justify-between items-center pt-4 border-t border-white/5">
                                <div>
                                    <span class="text-xs text-gray-600 block">Desde</span>
                                    <span class="price-tag text-xl">
                                        ${{ number_format($item['precio'], 2) }}
                                    </span>
                                </div>
                                
                                <div class="flex gap-2">
                                    <button class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center text-orange-500 hover:bg-orange-500 hover:text-white transition-all hover:scale-110"
                                            onclick="agregarAlCarrito({{ $index }})"
                                            data-tooltip="Agregar al carrito">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                    
                                    <a href="{{ route('producto.detalle', $index) }}" 
                                       class="w-10 h-10 bg-gradient-to-r from-orange-500 to-pink-500 rounded-full flex items-center justify-center text-white hover:scale-110 transition"
                                       data-tooltip="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
        
        <!-- Botón ver más -->
        <div class="text-center mt-16">
            <a href="{{ route('menu') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-bold hover:shadow-2xl hover:shadow-orange-500/30 transition-all hover:scale-105 group">
                Ver menú completo
                <i class="fas fa-arrow-right group-hover:translate-x-2 transition"></i>
            </a>
        </div>
    </div>
</section>

<!-- SECCIÓN TESTIMONIOS -->
<section class="py-32 bg-black relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-orange-500 to-pink-500 rounded-full filter blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-orange-500 font-bold tracking-[0.3em] uppercase text-sm">TESTIMONIOS</span>
            <h2 class="text-4xl font-bold text-white mt-4">
                Lo que dicen <span class="text-gradient">nuestros clientes</span>
            </h2>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @for($i = 1; $i <= 3; $i++)
            <div class="bg-gradient-to-b from-zinc-900/50 to-zinc-900/80 p-8 rounded-3xl border border-white/5 hover:border-orange-500/30 transition card-hover"
                 style="animation: slideInUp 0.5s ease-out {{ $i * 0.1 }}s both;">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 flex items-center justify-center text-2xl">
                        {{ chr(64 + $i) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-white">Cliente Feliz</h4>
                        <div class="text-orange-500 text-sm">
                            @for($j = 1; $j <= 5; $j++)
                                <i class="fas fa-star"></i>
                            @endfor
                        </div>
                    </div>
                </div>
                <p class="text-gray-400 italic">
                    "Los mejores chilaquiles que he probado. El sabor es increíble y la atención es maravillosa. 100% recomendado."
                </p>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- SECCIÓN CTA -->
<section class="relative py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/95 to-black"></div>
    </div>
    
    <div class="relative max-w-4xl mx-auto text-center px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6" data-aos="fade-up">
            ¿Listo para una <span class="text-gradient">experiencia</span> única?
        </h2>
        
        <p class="text-xl text-gray-300 mb-12" data-aos="fade-up" data-aos-delay="100">
            Visítanos o pide a domicilio. Te esperamos con los brazos abiertos y la mesa puesta.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center" data-aos="fade-up" data-aos-delay="200">
            <a href="#" class="px-10 py-5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-bold text-lg hover:shadow-2xl hover:shadow-orange-500/30 transition-all hover:scale-105 group">
                <i class="fas fa-map-pin mr-2"></i>
                Cómo llegar
            </a>
            <a href="#" class="px-10 py-5 border-2 border-orange-500/50 text-orange-500 rounded-full font-bold text-lg hover:bg-orange-500/10 transition-all hover:scale-105 group">
                <i class="fab fa-whatsapp mr-2"></i>
                Pedir por WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- BOTÓN FLOTANTE DE ACCIÓN -->
<div class="floating-menu-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
    <i class="fas fa-arrow-up"></i>
</div>

<!-- TOOLTIP Y NOTIFICACIONES -->
<div id="toast" class="fixed bottom-4 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 to-pink-500 text-white px-6 py-3 rounded-full shadow-lg z-50 transition-all duration-500 opacity-0 translate-y-10">
    🎉 Producto agregado al carrito
</div>
@endsection

@push('scripts')
<script>
    // Contadores animados
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            let count = 0;
            const updateCounter = () => {
                if (count < target) {
                    count++;
                    counter.innerText = count + (target >= 1000 ? 'k+' : '+');
                    setTimeout(updateCounter, 50);
                } else {
                    counter.innerText = target + (target >= 1000 ? 'k+' : '+');
                }
            };
            updateCounter();
        });
    }

    // Función para mostrar toast
    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.querySelector('span')?.remove();
        toast.innerHTML = `🎉 ${message}`;
        toast.classList.remove('opacity-0', 'translate-y-10');
        toast.classList.add('opacity-100', 'translate-y-0');
        
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-10');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 3000);
    }

    // Función para agregar al carrito
    function agregarAlCarrito(productoId) {
        showToast('Producto agregado al carrito');
        
        // Aquí puedes agregar la lógica real del carrito
        console.log('Producto agregado:', productoId);
    }

    // Smooth scroll para los enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Inicializar contadores cuando sean visibles
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    });

    document.querySelectorAll('.counter').forEach(counter => {
        observer.observe(counter);
    });

    // Efecto parallax en el scroll
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const heroImage = document.querySelector('.hero-zoom');
        if (heroImage) {
            heroImage.style.transform = `scale(${1 + scrolled / 5000})`;
        }
    });

    // Efecto de ripple en botones
    document.querySelectorAll('.ripple-effect').forEach(button => {
        button.addEventListener('click', function(e) {
            const x = e.clientX - e.target.offsetLeft;
            const y = e.clientY - e.target.offsetTop;
            
            const ripple = document.createElement('span');
            ripple.style.position = 'absolute';
            ripple.style.width = '0px';
            ripple.style.height = '0px';
            ripple.style.backgroundColor = 'rgba(255,255,255,0.5)';
            ripple.style.borderRadius = '50%';
            ripple.style.transform = 'translate(-50%, -50%)';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.transition = 'width 0.5s, height 0.5s, opacity 0.5s';
            ripple.style.pointerEvents = 'none';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.style.width = '200px';
                ripple.style.height = '200px';
                ripple.style.opacity = '0';
            }, 10);
            
            setTimeout(() => {
                ripple.remove();
            }, 500);
        });
    });
</script>
@endpush