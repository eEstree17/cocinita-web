<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\ContactoController;

Route::post('/contacto/enviar', [ContactoController::class, 'enviar'])->name('contacto.enviar');

/*
|--------------------------------------------------------------------------
| Autenticación Social - CON MIDDLEWARE GUEST
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    // Rutas para Google
    Route::get('/auth/google', [SocialController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialController::class, 'handleGoogleCallback']);
    
    // Rutas para Facebook
    Route::get('/auth/facebook', [SocialController::class, 'redirectToFacebook'])->name('auth.facebook');
    Route::get('/auth/facebook/callback', [SocialController::class, 'handleFacebookCallback']);
});

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $productos = \App\Models\Producto::with('categoria')
                     ->limit(6)
                     ->get();
    return view('welcome', compact('productos'));
})->name('home');

Route::get('/menu', [App\Http\Controllers\MenuController::class, 'index'])->name('menu');
Route::get('/menu/{categoria}', [App\Http\Controllers\MenuController::class, 'categoria'])->name('menu.categoria');
Route::get('/producto/{id}', [App\Http\Controllers\ProductoController::class, 'show'])->name('producto.detalle');

// Rutas públicas adicionales
Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/contacto', 'contacto')->name('contacto');

// Términos y condiciones
Route::view('/terminos', 'terminos')->name('terminos');
Route::view('/privacidad', 'privacidad')->name('privacidad');

/*
|--------------------------------------------------------------------------
| Autenticación - CON MIDDLEWARE GUEST
|--------------------------------------------------------------------------
*/
Route::middleware(['guest', 'prevent.back'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// =============================================
// RUTAS DE LOGOUT
// =============================================

// Ruta de logout normal (POST)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Ruta para forzar cierre de sesión (para el botón atrás y seguridad)
Route::post('/logout-force', function () {
    if (Auth::check()) {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        session()->flush();
    }
    return response()->json(['success' => true]);
})->name('logout.force');

// Ruta para logout automático al cerrar pestaña
Route::post('/logout-beacon', function () {
    if (Auth::check()) {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        session()->flush();
    }
    return response('', 200);
})->name('logout.beacon');

// Ruta GET de logout por si acaso (con protección)
Route::get('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    session()->flush();
    
    return redirect('/login')->withHeaders([
        'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
        'Pragma' => 'no-cache',
        'Expires' => '0'
    ]);
})->name('logout.get')->middleware('auth');

// =============================================
// RUTAS DE VERIFICACIÓN Y ERRORES
// =============================================

// Ruta para verificar autenticación (para el botón atrás)
Route::get('/check-auth', function () {
    return response()->json(['authenticated' => Auth::check()]);
})->name('check.auth');

// Ruta para obtener usuario actual (para el navbar dinámico)
Route::get('/api/user', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'rol_id' => $user->rol_id ?? $user->role ?? 3
            ]
        ]);
    }
    return response()->json(['authenticated' => false, 'user' => null]);
})->name('api.user');

// Ruta para error de sesión expirada
Route::get('/error-session', function () {
    return view('errors.419');
})->name('error.session');

// Redirección por defecto después de login según rol
Route::get('/redirect', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login');
    }
    
    switch ($user->rol_id ?? $user->role ?? 3) {
        case 1:
            return redirect()->route('admin.dashboard');
        case 2:
            return redirect()->route('empleado.dashboard');
        default:
            return redirect()->route('cliente.dashboard');
    }
})->name('redirect');

/*
|--------------------------------------------------------------------------
| Rutas para CLIENTES (autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'prevent.back'])->prefix('cliente')->name('cliente.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Cliente\DashboardController::class, 'index'])->name('dashboard');
    
    // Perfil
    Route::get('/perfil', [App\Http\Controllers\Cliente\PerfilController::class, 'index'])->name('perfil');
    Route::put('/perfil', [App\Http\Controllers\Cliente\PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [App\Http\Controllers\Cliente\PerfilController::class, 'updatePassword'])->name('perfil.password');
    
    // Carrito
    Route::get('/carrito', [App\Http\Controllers\Cliente\CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{producto}', [App\Http\Controllers\Cliente\CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::put('/carrito/actualizar/{item}', [App\Http\Controllers\Cliente\CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/eliminar/{item}', [App\Http\Controllers\Cliente\CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::post('/carrito/checkout', [App\Http\Controllers\Cliente\CarritoController::class, 'checkout'])->name('carrito.checkout');
    Route::get('/carrito/totales', [App\Http\Controllers\Cliente\CarritoController::class, 'getTotales'])->name('carrito.totales');
    
    // Pedidos del cliente
    Route::get('/pedidos', [App\Http\Controllers\Cliente\PedidoController::class, 'index'])->name('pedidos');
    Route::get('/pedidos/{id}', [App\Http\Controllers\Cliente\PedidoController::class, 'show'])->name('pedidos.show');
    Route::post('/pedidos/{id}/cancelar', [App\Http\Controllers\Cliente\PedidoController::class, 'cancelar'])->name('pedidos.cancelar');
    Route::post('/pedidos/{id}/pagar', [App\Http\Controllers\Cliente\PedidoController::class, 'pagar'])->name('pedidos.pagar');
});

/*
|--------------------------------------------------------------------------
| Rutas para EMPLEADOS (meseros)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'empleado', 'prevent.back'])->prefix('empleado')->name('empleado.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Empleado\DashboardController::class, 'index'])->name('dashboard');
    
    // Mesas
    Route::get('/mesas', [App\Http\Controllers\Empleado\MesaController::class, 'index'])->name('mesas');
    Route::post('/mesas/{mesa}/ocupar', [App\Http\Controllers\Empleado\MesaController::class, 'ocupar'])->name('mesas.ocupar');
    Route::post('/mesas/{mesa}/liberar', [App\Http\Controllers\Empleado\MesaController::class, 'liberar'])->name('mesas.liberar');
    Route::get('/mesas/{mesa}/estado', [App\Http\Controllers\Empleado\MesaController::class, 'estado'])->name('mesas.estado');
    
    // Comandas (pedidos)
    Route::resource('comandas', App\Http\Controllers\Empleado\ComandaController::class);
    Route::post('/comandas/{comanda}/entregar', [App\Http\Controllers\Empleado\ComandaController::class, 'entregar'])->name('comandas.entregar');
    Route::post('/comandas/{comanda}/cancelar', [App\Http\Controllers\Empleado\ComandaController::class, 'cancelar'])->name('comandas.cancelar');
    
    // Pedidos en preparación (vista cocina)
    Route::get('/preparacion', [App\Http\Controllers\Empleado\PreparacionController::class, 'index'])->name('preparacion');
    Route::post('/preparacion/{detalle}/listo', [App\Http\Controllers\Empleado\PreparacionController::class, 'marcarListo'])->name('preparacion.listo');
});

/*
|--------------------------------------------------------------------------
| Rutas para ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin', 'prevent.back'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Productos CRUD
    Route::resource('productos', App\Http\Controllers\Admin\ProductoController::class);
    Route::post('/productos/{producto}/stock', [App\Http\Controllers\Admin\ProductoController::class, 'actualizarStock'])->name('productos.stock');
    
    // Categorías CRUD
    Route::resource('categorias', App\Http\Controllers\Admin\CategoriaController::class);
    
    // Proveedores CRUD
    Route::resource('proveedores', App\Http\Controllers\Admin\ProveedorController::class);
    
    // Usuarios
    Route::resource('usuarios', App\Http\Controllers\Admin\UsuarioController::class);
    Route::post('/usuarios/{usuario}/rol', [App\Http\Controllers\Admin\UsuarioController::class, 'cambiarRol'])->name('usuarios.rol');
    
    // MÓDULO DE ÓRDENES
    Route::get('/ordenes', [App\Http\Controllers\Admin\OrdenController::class, 'index'])->name('ordenes');
    Route::get('/ordenes/{orden}', [App\Http\Controllers\Admin\OrdenController::class, 'show'])->name('ordenes.show');
    Route::post('/ordenes/{orden}/estado', [App\Http\Controllers\Admin\OrdenController::class, 'cambiarEstado'])->name('ordenes.estado');
    Route::get('/ordenes/estadisticas/data', [App\Http\Controllers\Admin\OrdenController::class, 'estadisticas'])->name('ordenes.estadisticas');
    
    // ALIAS PARA COMPATIBILIDAD
    Route::get('/pedidos', [App\Http\Controllers\Admin\OrdenController::class, 'index'])->name('pedidos');
    Route::get('/pedidos/{pedido}', [App\Http\Controllers\Admin\OrdenController::class, 'show'])->name('pedidos.show');
    Route::post('/pedidos/{pedido}/estado', [App\Http\Controllers\Admin\OrdenController::class, 'cambiarEstado'])->name('pedidos.estado');
    
    // Reportes
    Route::get('/reportes', [App\Http\Controllers\Admin\ReporteController::class, 'index'])->name('reportes');
    Route::get('/reportes/ventas', [App\Http\Controllers\Admin\ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::get('/reportes/inventario', [App\Http\Controllers\Admin\ReporteController::class, 'inventario'])->name('reportes.inventario');
});

/*
|--------------------------------------------------------------------------
| Ruta de utilidad (limpiar caché)
|--------------------------------------------------------------------------
*/
Route::get('/clear', function() {
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    return "✅ Sistema limpiado - <a href='/'>Regresar</a>";
});