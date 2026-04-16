<nav class="fixed w-full z-50 transition-all duration-300 bg-black/80 backdrop-blur-md shadow-lg" 
     x-data="{ scrolled: false, mobileOpen: false, user: null, isAuthenticated: false }"
     x-init="init()"
     :class="scrolled ? 'py-2 bg-black/95' : 'py-4'">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                    <span class="text-white text-xl">🍳</span>
                </div>
                <span class="font-bold text-xl text-white drop-shadow-lg">
                    Cocinita <span class="text-orange-400">Tany</span>
                </span>
            </a>

            <!-- Menú Desktop -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md">Inicio</a>
                <a href="/menu" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md">Menú</a>
                <a href="/nosotros" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md">Nosotros</a>
                <a href="/contacto" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md">Contacto</a>
                
                <!-- Botón del carrito (solo visible cuando hay sesión) -->
                <a x-show="isAuthenticated" href="/cliente/carrito" class="relative group" style="display: none;">
                    <div class="relative">
                        <i class="fas fa-shopping-cart text-2xl text-white group-hover:text-orange-400 transition"></i>
                        <span id="cart-count-desktop" class="absolute -top-2 -right-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full min-w-[20px] h-5 px-1 flex items-center justify-center shadow-lg hidden">0</span>
                    </div>
                </a>
                
                <!-- Usuario NO autenticado (muestra botones login/register) -->
                <div x-show="!isAuthenticated" class="flex items-center space-x-3">
                    <a href="/login" class="px-5 py-2 text-white border border-orange-500 rounded-xl hover:bg-orange-500 hover:text-white transition font-medium drop-shadow-md">
                        Iniciar sesión
                    </a>
                    <a href="/register" class="px-5 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-medium hover:shadow-lg hover:shadow-orange-500/30 transition drop-shadow-md">
                        Registrarse
                    </a>
                </div>
                
                <!-- Usuario autenticado (muestra menú de usuario) -->
                <div x-show="isAuthenticated" class="flex items-center space-x-4" style="display: none;">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 bg-white/10 px-4 py-2 rounded-xl hover:bg-white/20 transition">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 flex items-center justify-center text-white font-bold" x-text="user ? user.name.charAt(0).toUpperCase() : '?'"></div>
                            <span class="text-white" x-text="user ? user.name : ''"></span>
                            <i class="fas fa-chevron-down text-xs text-gray-300"></i>
                        </button>
                        
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-56 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 overflow-hidden z-50"
                             x-transition>
                            
                            <div class="p-3 border-b border-gray-700">
                                <p class="font-bold text-white" x-text="user ? user.name : ''"></p>
                                <p class="text-xs text-gray-400" x-text="user ? user.email : ''"></p>
                            </div>
                            
                            <div class="p-2">
                                <a x-show="user && user.rol_id === 1" href="/admin/dashboard" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                    <i class="fas fa-cog w-5"></i> Panel Admin
                                </a>
                                <a x-show="user && user.rol_id === 2" href="/empleado/dashboard" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                    <i class="fas fa-utensils w-5"></i> Panel Empleado
                                </a>
                                <a x-show="user && (user.rol_id === 3 || user.rol_id === null)" href="/cliente/perfil" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                    <i class="fas fa-user w-5"></i> Mi perfil
                                </a>
                                <a x-show="user && (user.rol_id === 3 || user.rol_id === null)" href="/cliente/pedidos" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                    <i class="fas fa-clock w-5"></i> Mis pedidos
                                </a>
                                
                                <hr class="border-gray-700 my-2">
                                
                                <button type="button" @click="cerrarSesion()" class="w-full text-left px-4 py-2 text-red-400 hover:bg-gray-700 rounded-lg transition">
                                    <i class="fas fa-sign-out-alt w-5"></i> Cerrar sesión
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón móvil -->
            <button @click="mobileOpen = !mobileOpen" class="md:hidden text-white text-2xl hover:text-orange-400 transition">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Menú móvil -->
        <div x-show="mobileOpen" @click.away="mobileOpen = false" class="md:hidden mt-4 pb-4 space-y-2" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2">
            <a href="/" class="block py-2 text-white hover:text-orange-400 transition">Inicio</a>
            <a href="/menu" class="block py-2 text-white hover:text-orange-400 transition">Menú</a>
            <a href="/nosotros" class="block py-2 text-white hover:text-orange-400 transition">Nosotros</a>
            <a href="/contacto" class="block py-2 text-white hover:text-orange-400 transition">Contacto</a>
            
            <!-- Carrito móvil -->
            <a x-show="isAuthenticated" href="/cliente/carrito" class="block py-2 text-white hover:text-orange-400 transition" style="display: none;">
                <i class="fas fa-shopping-cart mr-2"></i> Mi carrito
                <span id="cart-count-mobile" class="cart-badge ml-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full px-2 py-0.5 hidden">0</span>
            </a>
            
            <!-- Usuario NO autenticado móvil -->
            <div x-show="!isAuthenticated" class="pt-4 space-y-2">
                <a href="/login" class="block w-full text-center px-4 py-2 border border-orange-500 text-orange-500 rounded-xl hover:bg-orange-500 hover:text-white transition">Iniciar sesión</a>
                <a href="/register" class="block w-full text-center px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl">Registrarse</a>
            </div>
            
            <!-- Usuario autenticado móvil -->
            <div x-show="isAuthenticated" class="pt-4 border-t border-gray-700" style="display: none;">
                <p class="text-white font-medium" x-text="user ? user.name : ''"></p>
                <button type="button" @click="cerrarSesion()" class="mt-2 text-red-400 hover:text-red-300 transition">
                    <i class="fas fa-sign-out-alt mr-1"></i> Cerrar sesión
                </button>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('navbar', () => ({
            scrolled: false,
            mobileOpen: false,
            user: null,
            isAuthenticated: false,
            
            init() {
                // Scroll listener
                window.addEventListener('scroll', () => {
                    this.scrolled = window.scrollY > 50;
                });
                
                // Cargar usuario al iniciar
                this.cargarUsuario();
                
                // Verificar sesión cuando la página se vuelve visible
                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden) {
                        this.cargarUsuario();
                    }
                });
                
                // Verificar sesión cuando se carga desde caché (botón atrás)
                window.addEventListener('pageshow', (event) => {
                    if (event.persisted) {
                        this.cargarUsuario();
                    }
                });
            },
            
            cargarUsuario() {
                fetch('/api/user', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.authenticated && data.user) {
                        this.user = data.user;
                        this.isAuthenticated = true;
                        this.cargarContadorCarrito();
                    } else {
                        this.user = null;
                        this.isAuthenticated = false;
                    }
                })
                .catch(() => {
                    this.user = null;
                    this.isAuthenticated = false;
                });
            },
            
            cargarContadorCarrito() {
                if (!this.isAuthenticated) return;
                
                fetch('/cliente/carrito/totales', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.total_items > 0) {
                        const contadores = document.querySelectorAll('#cart-count-desktop, #cart-count-mobile');
                        contadores.forEach(contador => {
                            contador.textContent = data.total_items;
                            contador.classList.remove('hidden');
                            contador.style.display = 'flex';
                        });
                    }
                })
                .catch(error => console.error('Error:', error));
            },
            
            cerrarSesion() {
                if (confirm('⚠️ ¿Estás seguro que deseas cerrar sesión?\n\nSe cerrará tu sesión actual y deberás iniciar sesión nuevamente.')) {
                    fetch('/logout-force', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(() => {
                        this.user = null;
                        this.isAuthenticated = false;
                        window.location.href = '/';
                    })
                    .catch(() => {
                        window.location.href = '/';
                    });
                }
            }
        }));
    });
</script>