<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- 👇👇👇 ESTAS 3 LÍNEAS SON LAS QUE AGREGUE 👇👇👇 -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <!-- 👆👆👆 ESTAS 3 LÍNEAS SON LAS QUE AGREGUE 👆👆👆 -->
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-authenticated" content="{{ Auth::check() ? 'true' : 'false' }}">
    <title>@yield('title', 'Cocinita Tany')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js para interactividad -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <style>
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translate(-50%, -100%);
            }
            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-black text-white">
    <!-- ========== LOADER DE TACO ========== -->
    @include('components.loader')
    
    @include('components.navbar')
    
    <main>
        @yield('content')
    </main>
    
    @include('components.footer')
    
    <!-- TOAST DE NOTIFICACIÓN GLOBAL -->
    <div id="globalToast" class="fixed bottom-4 right-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform translate-x-full transition-all duration-500">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="toastMessage">Producto agregado</span>
    </div>
    
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Función global para mostrar toast
        window.mostrarToast = function(mensaje, esError = false) {
            const toast = document.getElementById('globalToast');
            const toastMsg = document.getElementById('toastMessage');
            
            toastMsg.textContent = mensaje;
            
            if (esError) {
                toast.classList.remove('bg-gradient-to-r', 'from-orange-500', 'to-pink-500');
                toast.classList.add('bg-red-500');
            } else {
                toast.classList.remove('bg-red-500');
                toast.classList.add('bg-gradient-to-r', 'from-orange-500', 'to-pink-500');
            }
            
            toast.classList.remove('translate-x-full');
            toast.classList.add('translate-x-0');
            
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
            }, 3000);
        };
        
        // Función global para agregar al carrito
        window.agregarAlCarritoGlobal = function(productoId, nombre, precio, buttonElement) {
            // Verificar si ya hay una petición en curso
            if (window.activeRequests && window.activeRequests['agregar_carrito']) {
                mostrarToast('Espera un momento...', false);
                return false;
            }
            
            // Verificar si el usuario está autenticado
            const isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
            
            if (!isAuthenticated) {
                mostrarToast('Debes iniciar sesión para agregar productos al carrito', true);
                setTimeout(() => {
                    window.location.href = '{{ route("login") }}';
                }, 1500);
                return false;
            }
            
            // Deshabilitar botón y mostrar loading
            if (buttonElement) {
                buttonElement.disabled = true;
                const originalText = buttonElement.innerHTML;
                buttonElement.dataset.originalText = originalText;
                buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';
            }
            
            if (!window.activeRequests) window.activeRequests = {};
            window.activeRequests['agregar_carrito'] = true;
            
            fetch('{{ route("cliente.carrito.agregar", 0) }}'.replace('/0', '/' + productoId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ cantidad: 1 })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    mostrarToast(data.message || 'Producto agregado al carrito');
                    actualizarContadorCarrito(data.total_items);
                } else {
                    let mensaje = data.message || 'Error al agregar al carrito';
                    if (data.error === 'sin_stock') {
                        mensaje = data.message;
                    } else if (data.error === 'stock_excedido') {
                        mensaje = data.message;
                    }
                    mostrarToast(mensaje, true);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarToast('Error de conexión. Intenta de nuevo.', true);
            })
            .finally(() => {
                window.activeRequests['agregar_carrito'] = false;
                if (buttonElement) {
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = buttonElement.dataset.originalText || '<i class="fas fa-shopping-cart"></i> Agregar';
                }
            });
            
            return true;
        };
        
        // Función para actualizar el contador del carrito
        window.actualizarContadorCarrito = function(totalItems) {
            const contadores = document.querySelectorAll('.cart-count, .cart-badge, .carrito-contador, #cart-count');
            contadores.forEach(contador => {
                if (totalItems > 0) {
                    contador.textContent = totalItems;
                    contador.classList.remove('hidden');
                    contador.style.display = 'flex';
                } else {
                    contador.classList.add('hidden');
                    contador.style.display = 'none';
                }
            });
        };
        
        // Función para obtener el total actual del carrito
        window.actualizarTotalesCarrito = function() {
            fetch('{{ route("cliente.carrito.totales") }}', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.total_items !== undefined) {
                    actualizarContadorCarrito(data.total_items);
                }
            })
            .catch(error => console.error('Error al obtener totales:', error));
        };
        
        // =============================================
        // PROTECCIÓN CONTRA DOBLE CLIC EN TODOS LOS BOTONES
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar contador del carrito al iniciar
            actualizarTotalesCarrito();
            
            // 1. Proteger todos los botones de tipo submit dentro de formularios
            const forms = document.querySelectorAll('form');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const buttons = this.querySelectorAll('button[type="submit"], input[type="submit"]');
                    buttons.forEach(btn => {
                        if (!btn.disabled) {
                            btn.disabled = true;
                            const originalText = btn.innerHTML;
                            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Procesando...';
                            
                            // Restaurar después de 10 segundos (por si acaso)
                            setTimeout(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            }, 10000);
                        }
                    });
                });
            });
            
            // 2. Proteger botones AJAX (con clase .ajax-btn)
            const ajaxBtns = document.querySelectorAll('.ajax-btn');
            ajaxBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (this.disabled) {
                        e.preventDefault();
                        e.stopPropagation();
                        return;
                    }
                    this.disabled = true;
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    
                    // Restaurar después de 5 segundos
                    setTimeout(() => {
                        this.disabled = false;
                        this.innerHTML = originalText;
                    }, 5000);
                });
            });
            
            // 3. Proteger botones normales (sin formulario)
            const normalBtns = document.querySelectorAll('button:not([type="submit"]):not(.ajax-btn)');
            normalBtns.forEach(btn => {
                // Solo si no es un enlace o tiene onclick
                if (btn.getAttribute('onclick') || btn.classList.contains('no-protect') === false) {
                    btn.addEventListener('click', function(e) {
                        if (this.disabled) {
                            e.preventDefault();
                            e.stopPropagation();
                            return;
                        }
                        this.disabled = true;
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        
                        setTimeout(() => {
                            this.disabled = false;
                            this.innerHTML = originalText;
                        }, 3000);
                    });
                }
            });
        });
        
        // Variable global para controlar peticiones AJAX manuales
        let activeRequests = {};
        
        function preventDoubleClick(actionName, callback) {
            if (activeRequests[actionName]) {
                console.log('⏳ Espera, procesando ' + actionName + '...');
                return false;
            }
            
            activeRequests[actionName] = true;
            
            // Mostrar loading en el botón que disparó el evento
            const btn = event?.target?.closest('button');
            const originalText = btn?.innerHTML;
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            }
            
            callback(() => {
                activeRequests[actionName] = false;
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            });
            
            return true;
        }

        // =============================================
        // CIERRE DE SESIÓN - SOLO MANUAL (NADA AUTOMÁTICO)
        // =============================================
        let logoutEnProceso = false;

        // 🔥 NO HAY beforeunload - NO molesta al login
        // 🔥 NO HAY unload - NO cierra sesión automáticamente

        // Solo cierra sesión al retroceder (botón atrás)
        window.addEventListener('pageshow', function(event) {
            if (event.persisted && !logoutEnProceso) {
                verificarSesionYCerrar();
            }
        });

        function verificarSesionYCerrar() {
            fetch('/check-auth', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.authenticated) {
                    // No hay sesión, no hacer nada
                    return;
                } else {
                    // Hay sesión, cerrarla por seguridad
                    cerrarSesionPorSeguridad();
                }
            })
            .catch(() => {
                // Error, asumir que no hay sesión
            });
        }

        function cerrarSesionPorSeguridad() {
            if (logoutEnProceso) return;
            logoutEnProceso = true;
            
            mostrarMensajeSeguridad();
            
            fetch('/logout-force', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(() => {
                setTimeout(() => {
                    window.location.href = '/';
                }, 1500);
            })
            .catch(() => {
                window.location.href = '/';
            });
        }

        function mostrarMensajeSeguridad() {
            const mensaje = document.createElement('div');
            mensaje.innerHTML = `
                <div id="securityAlert" class="fixed top-4 left-1/2 transform -translate-x-1/2 bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl z-50" style="min-width: 320px; text-align: center; z-index: 9999; animation: slideDown 0.3s ease-out forwards;">
                    <i class="fas fa-shield-alt text-2xl mr-2"></i>
                    <strong>🔒 Sesión cerrada por seguridad</strong>
                    <p class="text-sm mt-1">Tu sesión se ha cerrado automáticamente.</p>
                </div>
            `;
            document.body.appendChild(mensaje);
            
            setTimeout(() => {
                const alert = document.getElementById('securityAlert');
                if (alert) alert.remove();
            }, 3000);
        }

        // Cierre de sesión manual (desde el navbar)
        window.cerrarSesion = function() {
            if (logoutEnProceso) return false;
            
            if (confirm('⚠️ ¿Estás seguro que deseas cerrar sesión?\n\nSe cerrará tu sesión actual y deberás iniciar sesión nuevamente.')) {
                logoutEnProceso = true;
                
                fetch('/logout-force', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(() => {
                    window.location.href = '/';
                })
                .catch(() => {
                    window.location.href = '/';
                });
            }
            return false;
        };

        // =============================================
        // MANEJAR ERROR 419 (PÁGINA EXPIRADA)
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('session_expired') === '1') {
                mostrarMensajeExpiracion();
            }
        });

        // Interceptar errores fetch
        const originalFetch = window.fetch;
        window.fetch = function(...args) {
            return originalFetch.apply(this, args)
                .then(response => {
                    if (response.status === 419) {
                        mostrarMensajeExpiracion();
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }
                    return response;
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    return Promise.reject(error);
                });
        };

        function mostrarMensajeExpiracion() {
            const mensaje = document.createElement('div');
            mensaje.innerHTML = `
                <div id="expiredAlert" class="fixed top-4 left-1/2 transform -translate-x-1/2 bg-orange-500 text-white px-6 py-4 rounded-xl shadow-2xl z-50" style="min-width: 300px; text-align: center; z-index: 9999; animation: slideDown 0.3s ease-out forwards;">
                    <i class="fas fa-hourglass-half text-2xl mr-2"></i>
                    <strong>⏰ Sesión expirada</strong>
                    <p class="text-sm mt-1">Recargando página para renovar tu sesión...</p>
                </div>
            `;
            document.body.appendChild(mensaje);
            
            setTimeout(() => {
                const alert = document.getElementById('expiredAlert');
                if (alert) alert.remove();
            }, 2000);
        }
    </script>
    
    @stack('scripts')
    
</body>
</html>