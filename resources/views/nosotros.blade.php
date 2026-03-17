@extends('layouts.app')

@section('title', 'Nosotros | Cocinita Tany')

@section('content')
<style>
    /* Estilos exclusivos para la página Nosotros */
    .hero-nosotros {
        background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1502301103665-0b95ccb2a2e4?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 30px;
        border-left: 3px solid #ff8c00;
        margin-bottom: 30px;
    }
    
    .timeline-item:before {
        content: '';
        position: absolute;
        left: -9px;
        top: 0;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        border: 2px solid white;
    }
    
    .timeline-date {
        font-size: 0.9rem;
        color: #ff8c00;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .carrusel-nosotros {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }
    
    .carrusel-slide {
        display: none;
    }
    
    .carrusel-slide.active {
        display: block;
        animation: fadeIn 0.8s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    
    .carrusel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        background: rgba(255,140,0,0.3);
        backdrop-filter: blur(5px);
        border: 2px solid rgba(255,140,0,0.5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s;
        z-index: 10;
    }
    
    .carrusel-btn:hover {
        background: #ff8c00;
        transform: translateY(-50%) scale(1.1);
    }
    
    .carrusel-indicators {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 10;
    }
    
    .indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .indicator.active {
        background: #ff8c00;
        transform: scale(1.3);
    }
    
    .valor-card {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,140,0,0.2);
        transition: all 0.3s;
    }
    
    .valor-card:hover {
        border-color: #ff8c00;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255,140,0,0.2);
    }
    
    .text-mexicano {
        font-family: 'Georgia', serif;
        letter-spacing: 2px;
    }
    
    .badge-tradicion {
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        padding: 5px 15px;
        border-radius: 30px;
        color: white;
        font-weight: bold;
        font-size: 0.9rem;
        display: inline-block;
        transform: rotate(-2deg);
        box-shadow: 0 5px 15px rgba(255,140,0,0.3);
    }
</style>

<!-- HERO SECCIÓN - DIFERENTE AL INICIO -->
<div class="hero-nosotros">
    <div class="text-center text-white px-4">
        <span class="badge-tradicion mb-6">🍳 TRADICIÓN DESDE 2015</span>
        <h1 class="text-5xl md:text-7xl font-bold mb-6 text-mexicano" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
            Nuestra <span style="color: #ff8c00;">Historia</span>
        </h1>
        <p class="text-xl max-w-2xl mx-auto text-gray-200">
            Más de una década compartiendo el verdadero sabor de México
        </p>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL -->
<div class="bg-gradient-to-b from-gray-900 to-black py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- INTRODUCCIÓN - 2 COLUMNAS -->
        <div class="grid md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h2 class="text-3xl font-bold text-white mb-6">
                    <span class="border-b-4 border-orange-500 pb-2">¿Quiénes somos?</span>
                </h2>
                <p class="text-gray-300 text-lg leading-relaxed mb-6">
                    <span class="text-orange-500 font-bold text-2xl">C</span>ocinita Tany nació del sueño de una abuela mexicana que quería compartir sus recetas secretas con el mundo. Lo que empezó como un pequeño puesto en el mercado local, hoy es un lugar de encuentro para los amantes de la auténtica comida casera.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    Cada platillo que servimos lleva ingredientes frescos del mercado, técnicas heredadas y mucho cariño. No solo alimentamos cuerpos, alimentamos almas con sabores que recuerdan al hogar.
                </p>
                
                <div class="mt-8 flex items-center gap-4">
                    <div class="flex -space-x-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-12 h-12 rounded-full border-2 border-orange-500">
                        <img src="https://randomuser.me/api/portraits/men/46.jpg" class="w-12 h-12 rounded-full border-2 border-orange-500">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-12 h-12 rounded-full border-2 border-orange-500">
                    </div>
                    <div class="text-gray-400">
                        <span class="text-white font-bold">+15,000</span> clientes satisfechos
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-4">
                    <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?q=80&w=1740&auto=format&fit=crop" class="rounded-2xl h-48 w-full object-cover shadow-xl">
                    <img src="https://images.unsplash.com/photo-1626082927388-49a097cd2b6d?q=80&w=1740&auto=format&fit=crop" class="rounded-2xl h-64 w-full object-cover shadow-xl">
                </div>
                <div class="space-y-4 mt-8">
                    <img src="https://images.unsplash.com/photo-1599974579688-8dbdd335c77f?q=80&w=1780&auto=format&fit=crop" class="rounded-2xl h-64 w-full object-cover shadow-xl">
                    <img src="https://images.unsplash.com/photo-1525351484163-7529414344d8?q=80&w=1780&auto=format&fit=crop" class="rounded-2xl h-48 w-full object-cover shadow-xl">
                </div>
            </div>
        </div>
        
        <!-- CARRUSEL DE FOTOS DE COMIDA (NUEVO) -->
        <div class="mb-20">
            <div class="text-center mb-10">
                <span class="text-orange-500 font-bold tracking-widest uppercase text-sm">GALERÍA</span>
                <h2 class="text-3xl font-bold text-white mt-2">Nuestros <span class="text-orange-500">Platillos</span></h2>
                <p class="text-gray-400 mt-2">Así se ve la magia en nuestra cocina</p>
            </div>
            
            <div class="carrusel-nosotros relative" id="carrusel">
                <!-- Slides -->
                <div class="carrusel-slide active">
                    <img src="https://images.unsplash.com/photo-1590419690008-905895e8fe0d?q=80&w=2070&auto=format&fit=crop" 
                         class="w-full h-[500px] object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-8">
                        <h3 class="text-3xl font-bold text-white">Chilaquiles Verdes</h3>
                        <p class="text-gray-300">Totopos crujientes con salsa verde, crema y queso fresco</p>
                    </div>
                </div>
                
                <div class="carrusel-slide">
                    <img src="https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?q=80&w=2070&auto=format&fit=crop" 
                         class="w-full h-[500px] object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-8">
                        <h3 class="text-3xl font-bold text-white">Tacos al Pastor</h3>
                        <p class="text-gray-300">Tortilla de maíz con pastor, piña y cilantro</p>
                    </div>
                </div>
                
                <div class="carrusel-slide">
                    <img src="https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?q=80&w=2070&auto=format&fit=crop" 
                         class="w-full h-[500px] object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-8">
                        <h3 class="text-3xl font-bold text-white">Enchiladas de Mole</h3>
                        <p class="text-gray-300">Tortillas bañadas en mole poblano con pollo</p>
                    </div>
                </div>
                
                <div class="carrusel-slide">
                    <img src="https://images.unsplash.com/photo-1613514785940-daed07799d9b?q=80&w=2070&auto=format&fit=crop" 
                         class="w-full h-[500px] object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-8">
                        <h3 class="text-3xl font-bold text-white">Pozole Rojo</h3>
                        <p class="text-gray-300">Caldo tradicional con maíz cacahuazintle y carne de cerdo</p>
                    </div>
                </div>
                
                <div class="carrusel-slide">
                    <img src="https://images.unsplash.com/photo-1571115177098-24ec42ed204d?q=80&w=2070&auto=format&fit=crop" 
                         class="w-full h-[500px] object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-8">
                        <h3 class="text-3xl font-bold text-white">Flan Napolitano</h3>
                        <p class="text-gray-300">Postre tradicional de huevo con caramelo</p>
                    </div>
                </div>
                
                <!-- Botones del carrusel -->
                <button class="carrusel-btn left-4" onclick="carruselAnterior()">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carrusel-btn right-4" onclick="carruselSiguiente()">
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <!-- Indicadores -->
                <div class="carrusel-indicators">
                    <span class="indicator active" onclick="irASlide(0)"></span>
                    <span class="indicator" onclick="irASlide(1)"></span>
                    <span class="indicator" onclick="irASlide(2)"></span>
                    <span class="indicator" onclick="irASlide(3)"></span>
                    <span class="indicator" onclick="irASlide(4)"></span>
                </div>
            </div>
        </div>
        
        <!-- LÍNEA DE TIEMPO (HISTORIA) -->
        <div class="mb-20">
            <div class="text-center mb-10">
                <span class="text-orange-500 font-bold tracking-widest uppercase text-sm">CRONOLOGÍA</span>
                <h2 class="text-3xl font-bold text-white mt-2">Nuestra <span class="text-orange-500">Trayectoria</span></h2>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <div class="timeline-item">
                    <div class="timeline-date">2015</div>
                    <h3 class="text-xl font-bold text-white">El sueño comienza</h3>
                    <p class="text-gray-400">La abuela Tany abre un pequeño puesto en el mercado Juárez con solo 3 recetas: chilaquiles, tacos y enchiladas.</p>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2017</div>
                    <h3 class="text-xl font-bold text-white">Primer local</h3>
                    <p class="text-gray-400">Gracias a la fidelidad de nuestros clientes, abrimos nuestro primer local con capacidad para 20 personas.</p>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2019</div>
                    <h3 class="text-xl font-bold text-white">Expansión del menú</h3>
                    <p class="text-gray-400">Incorporamos pozole, flan y aguas frescas. La familia crece y contratamos a nuestros primeros ayudantes.</p>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2022</div>
                    <h3 class="text-xl font-bold text-white">Reconocimiento local</h3>
                    <p class="text-gray-400">Ganamos el premio al "Mejor sabor tradicional" otorgado por la cámara de comercio.</p>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2025</div>
                    <h3 class="text-xl font-bold text-white">Cocinita Tany hoy</h3>
                    <p class="text-gray-400">Más de 15,000 clientes atendidos, 8 empleados y el mismo sazón de siempre. ¡Y esto apenas comienza!</p>
                </div>
            </div>
        </div>
        
        <!-- VALORES (DIFERENTES A LA PÁGINA DE INICIO) -->
        <div class="grid md:grid-cols-4 gap-4 mb-20">
            <div class="valor-card p-6 rounded-2xl text-center">
                <div class="text-5xl mb-4">🌶️</div>
                <h3 class="text-white font-bold">Autenticidad</h3>
                <p class="text-gray-400 text-sm">Recetas originales sin modificaciones</p>
            </div>
            
            <div class="valor-card p-6 rounded-2xl text-center">
                <div class="text-5xl mb-4">👩‍🍳</div>
                <h3 class="text-white font-bold">Tradición</h3>
                <p class="text-gray-400 text-sm">Técnicas heredadas por generaciones</p>
            </div>
            
            <div class="valor-card p-6 rounded-2xl text-center">
                <div class="text-5xl mb-4">🌽</div>
                <h3 class="text-white font-bold">Frescura</h3>
                <p class="text-gray-400 text-sm">Ingredientes del mercado cada mañana</p>
            </div>
            
            <div class="valor-card p-6 rounded-2xl text-center">
                <div class="text-5xl mb-4">❤️</div>
                <h3 class="text-white font-bold">Pasión</h3>
                <p class="text-gray-400 text-sm">Cocinamos con el corazón</p>
            </div>
        </div>
        
        <!-- VISÍTANOS -->
        <div class="bg-gradient-to-r from-orange-900/30 to-pink-900/30 rounded-3xl p-10 border border-orange-500/30 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">¿Quieres conocernos?</h2>
            <p class="text-gray-300 mb-8 max-w-2xl mx-auto">
                Te esperamos con los brazos abiertos y la mesa puesta. Ven a disfrutar de la comida que sabe a hogar.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <div class="bg-gray-800/50 px-6 py-3 rounded-xl border border-gray-700">
                    <i class="fas fa-map-pin text-orange-500 mr-2"></i>
                    <span class="text-white">Av. Principal #123, Centro</span>
                </div>
                <div class="bg-gray-800/50 px-6 py-3 rounded-xl border border-gray-700">
                    <i class="fas fa-clock text-orange-500 mr-2"></i>
                    <span class="text-white">Lun-Dom 9:00 - 18:00 hrs</span>
                </div>
                <div class="bg-gray-800/50 px-6 py-3 rounded-xl border border-gray-700">
                    <i class="fas fa-phone text-orange-500 mr-2"></i>
                    <span class="text-white">555-123-4567</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para el carrusel -->
@push('scripts')
<script>
    let slideActual = 0;
    const slides = document.querySelectorAll('.carrusel-slide');
    const indicators = document.querySelectorAll('.indicator');
    const totalSlides = slides.length;

    function mostrarSlide(index) {
        // Ocultar todos los slides
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(ind => ind.classList.remove('active'));
        
        // Mostrar el slide seleccionado
        slides[index].classList.add('active');
        indicators[index].classList.add('active');
        slideActual = index;
    }

    function carruselSiguiente() {
        slideActual = (slideActual + 1) % totalSlides;
        mostrarSlide(slideActual);
    }

    function carruselAnterior() {
        slideActual = (slideActual - 1 + totalSlides) % totalSlides;
        mostrarSlide(slideActual);
    }

    function irASlide(index) {
        mostrarSlide(index);
    }

    // Auto-play cada 5 segundos
    setInterval(carruselSiguiente, 5000);
</script>
@endpush

@endsection