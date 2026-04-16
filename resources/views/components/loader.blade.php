<style>
    /* Loader container */
    .taco-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #1a1a1a 0%, #2a1a14 100%);
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        z-index: 9999;
        transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
    }
    
    .taco-loader.hide {
        opacity: 0;
        visibility: hidden;
    }
    
    /* Contenedor del taco */
    .taco-container {
        text-align: center;
        position: relative;
    }
    
    /* Taco emoji con animaciones: flota + zoom + movimiento */
    .taco-emoji {
        font-size: 250px;
        display: inline-block;
        filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));
        animation: floatZoom 2s ease-in-out infinite;
        transition: all 0.2s ease;
    }
    
    @keyframes floatZoom {
        0% { 
            transform: translateY(0px) scale(1) rotate(0deg); 
        }
        50% { 
            transform: translateY(-20px) scale(1.1) rotate(3deg); 
        }
        100% { 
            transform: translateY(0px) scale(1) rotate(0deg); 
        }
    }
    
    /* Texto de carga */
    .loading-text {
        margin-top: 50px;
        font-size: 1.8rem;
        font-weight: bold;
        background: linear-gradient(135deg, #ff8c00, #ff0080);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: textPulse 1.5s ease-in-out infinite;
    }
    
    @keyframes textPulse {
        0%, 100% { opacity: 0.7; transform: translateY(0); }
        50% { opacity: 1; transform: translateY(-5px); text-shadow: 0 0 15px rgba(255,140,0,0.5); }
    }
    
    /* Puntos animados */
    .dots {
        display: inline-block;
        width: 80px;
        text-align: left;
    }
    
    .dots span {
        animation: dotPulse 1.4s ease-in-out infinite;
        animation-fill-mode: both;
    }
    
    .dots span:nth-child(1) { animation-delay: 0s; }
    .dots span:nth-child(2) { animation-delay: 0.2s; }
    .dots span:nth-child(3) { animation-delay: 0.4s; }
    
    @keyframes dotPulse {
        0%, 80%, 100% { opacity: 0.2; }
        40% { opacity: 1; }
    }
    
    /* Barra de progreso - MÁS RÁPIDA */
    .progress-container {
        width: 280px;
        margin-top: 40px;
    }
    
    .progress-bar {
        width: 100%;
        height: 4px;
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        overflow: hidden;
    }
    
    .progress-fill {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #ff8c00, #ff0080);
        border-radius: 10px;
        animation: progressFill 1.8s ease-out forwards;  /* ← MÁS RÁPIDO */
    }
    
    @keyframes progressFill {
        0% { width: 0%; }
        100% { width: 100%; }
    }
</style>

<div class="taco-loader" id="tacoLoader">
    <div class="taco-container">
        <!-- Taco emoji animado -->
        <div class="taco-emoji" id="tacoEmoji">🌮</div>
        
        <!-- Texto de carga -->
        <div class="loading-text">
            Cargando Cocinita Tany
            <span class="dots">
                <span>.</span><span>.</span><span>.</span>
            </span>
        </div>
        
        <!-- Barra de progreso -->
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </div>
</div>

<script>
    // Función para ocultar el loader
    function hideLoader() {
        const loader = document.getElementById('tacoLoader');
        if (loader) {
            loader.classList.add('hide');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 800);
        }
    }
    
    // Ocultar cuando la página esté completamente cargada
    window.addEventListener('load', function() {
        setTimeout(hideLoader, 2200);  // También más rápido
    });
    
    // También ocultar después de 2.5 segundos por si acaso
    setTimeout(hideLoader, 2500);
</script>