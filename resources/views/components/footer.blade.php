<footer class="relative bg-black border-t border-white/5 overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-64 h-64 bg-orange-500 rounded-full filter blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-pink-500 rounded-full filter blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Logo y descripción -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-2xl flex items-center justify-center">
                        <span class="text-white text-2xl">🍳</span>
                    </div>
                    <div>
                        <span class="font-black text-xl tracking-tight text-white block">COCINITA</span>
                        <span class="text-gradient-orange font-bold text-sm -mt-1 block">TANY</span>
                    </div>
                </div>
                <p class="text-gray-500 text-sm leading-relaxed max-w-md">
                    Comida casera mexicana auténtica, preparada con los ingredientes más frescos y mucho cariño. Desde 2015 sirviendo sabor a México.
                </p>
            </div>
            
            <!-- Enlaces rápidos -->
            <div>
                <h3 class="text-white font-bold text-lg mb-4">Enlaces</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-orange-500 transition">Inicio</a></li>
                    <li><a href="{{ route('menu') }}" class="text-gray-500 hover:text-orange-500 transition">Menú</a></li>
                    <li><a href="{{ route('nosotros') }}" class="text-gray-500 hover:text-orange-500 transition">Nosotros</a></li>
                    <li><a href="{{ route('contacto') }}" class="text-gray-500 hover:text-orange-500 transition">Contacto</a></li>
                </ul>
            </div>
            
            <!-- Horarios -->
            <div>
                <h3 class="text-white font-bold text-lg mb-4">Horarios</h3>
                <ul class="space-y-2 text-gray-500">
                    <li class="flex justify-between">
                        <span>Lun - Vie</span>
                        <span class="text-white">9:00 - 22:00</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Sábados</span>
                        <span class="text-white">10:00 - 23:00</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Domingos</span>
                        <span class="text-white">10:00 - 20:00</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-white/5 mt-8 pt-8 text-center">
            <p class="text-gray-600 text-sm">
                © {{ date('Y') }} Cocinita Tany. Todos los derechos reservados.
            </p>
        </div>
    </div>
</footer>

<style>
    .text-gradient-orange {
        background: linear-gradient(135deg, #ff8c00, #ff5500);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>