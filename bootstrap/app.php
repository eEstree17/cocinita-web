<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
        \App\Http\Middleware\Localization::class,
        \App\Http\Middleware\PreventBackHistory::class,
        \App\Http\Middleware\SessionLifetime::class, // 👈 AGREGAR ESTO
    ]);
        
        // Registrar alias para middleware personalizados
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'empleado' => \App\Http\Middleware\EmpleadoMiddleware::class,
            'prevent.back' => \App\Http\Middleware\PreventBackHistory::class, // 👈 AGREGAR ESTA LÍNEA
            // 'guest' ya existe por defecto en Laravel, no es necesario registrarlo
            // 'auth' ya existe por defecto en Laravel
            'no-cache' => \App\Http\Middleware\NoCache::class, // Opcional: si creas este middleware
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();