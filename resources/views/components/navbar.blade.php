<nav class="fixed w-full z-50 transition-all duration-300 bg-black/80 backdrop-blur-md shadow-lg" 
     x-data="{ scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
     :class="scrolled ? 'py-2 bg-black/95' : 'py-4'">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <!-- Logo - SIEMPRE VISIBLE -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                    <span class="text-white text-xl">🍳</span>
                </div>
                <span class="font-bold text-xl text-white drop-shadow-lg">
                    Cocinita <span class="text-orange-400">Tany</span>
                </span>
            </a>

            <!-- Menú Desktop - SIEMPRE VISIBLE con sombra -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md {{ request()->routeIs('home') ? 'text-orange-400 border-b-2 border-orange-400' : '' }}">
                    Inicio
                </a>
                <a href="{{ route('menu') }}" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md {{ request()->routeIs('menu') ? 'text-orange-400 border-b-2 border-orange-400' : '' }}">
                    Menú
                </a>
                <a href="{{ route('nosotros') }}" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md {{ request()->routeIs('nosotros') ? 'text-orange-400 border-b-2 border-orange-400' : '' }}">
                    Nosotros
                </a>
                <a href="{{ route('contacto') }}" class="text-white font-medium hover:text-orange-400 transition drop-shadow-md {{ request()->routeIs('contacto') ? 'text-orange-400 border-b-2 border-orange-400' : '' }}">
                    Contacto
                </a>
                
                @guest
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="px-5 py-2 text-white border border-orange-500 rounded-xl hover:bg-orange-500 hover:text-white transition font-medium drop-shadow-md">
                            Entrar
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-medium hover:shadow-lg hover:shadow-orange-500/30 transition drop-shadow-md">
                            Registrarse
                        </a>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        @php
                            $user = Auth::user();
                        @endphp
                        
                        @if($user->role == 3)
                        <a href="{{ route('cliente.carrito') }}" class="text-white hover:text-orange-400 relative drop-shadow-md">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            @php
                                $carrito = App\Models\Carrito::where('user_id', $user->id)->first();
                                $cantidad = $carrito ? $carrito->items->sum('cantidad') : 0;
                            @endphp
                            @if($cantidad > 0)
                            <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                                {{ $cantidad }}
                            </span>
                            @endif
                        </a>
                        @endif
                        
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 bg-white/10 px-4 py-2 rounded-xl hover:bg-white/20 transition">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 flex items-center justify-center text-white font-bold">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span class="text-white">{{ $user->name }}</span>
                                <i class="fas fa-chevron-down text-xs text-gray-300"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false"
                                 class="absolute right-0 mt-2 w-56 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 overflow-hidden z-50"
                                 x-transition>
                                
                                <div class="p-3 border-b border-gray-700">
                                    <p class="font-bold text-white">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                                
                                <div class="p-2">
                                    @if($user->role == 1)
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                            <i class="fas fa-cog w-5"></i> Panel Admin
                                        </a>
                                    @elseif($user->role == 2)
                                        <a href="{{ route('empleado.dashboard') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                            <i class="fas fa-utensils w-5"></i> Panel Empleado
                                        </a>
                                    @else
                                        <a href="{{ route('cliente.perfil') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                            <i class="fas fa-user w-5"></i> Mi Perfil
                                        </a>
                                        <a href="{{ route('cliente.pedidos') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                                            <i class="fas fa-clock w-5"></i> Mis Pedidos
                                        </a>
                                    @endif
                                    
                                    <hr class="border-gray-700 my-2">
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-red-400 hover:bg-gray-700 rounded-lg transition">
                                            <i class="fas fa-sign-out-alt w-5"></i> Cerrar Sesión
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endguest
            </div>

            <!-- Botón móvil -->
            <button @click="mobileOpen = !mobileOpen" class="md:hidden text-white text-2xl">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Menú móvil -->
        <div x-show="mobileOpen" @click.away="mobileOpen = false" class="md:hidden mt-4 pb-4 space-y-2" x-transition>
            <a href="{{ route('home') }}" class="block py-2 text-white hover:text-orange-400">Inicio</a>
            <a href="{{ route('menu') }}" class="block py-2 text-white hover:text-orange-400">Menú</a>
            <a href="{{ route('nosotros') }}" class="block py-2 text-white hover:text-orange-400">Nosotros</a>
            <a href="{{ route('contacto') }}" class="block py-2 text-white hover:text-orange-400">Contacto</a>
            
            @guest
                <div class="pt-4 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 border border-orange-500 text-orange-500 rounded-xl">Entrar</a>
                    <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl">Registrarse</a>
                </div>
            @else
                <div class="pt-4 border-t border-gray-700">
                    <p class="text-white font-medium">{{ Auth::user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="text-red-400">Cerrar sesión</button>
                    </form>
                </div>
            @endguest
        </div>
    </div>
</nav>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('navbar', () => ({
            scrolled: false,
            mobileOpen: false,
            init() {
                window.addEventListener('scroll', () => {
                    this.scrolled = window.scrollY > 50;
                });
            }
        }));
    });
</script>