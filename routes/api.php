<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí puedes registrar rutas API para tu aplicación. Estas rutas son
| cargadas por RouteServiceProvider y están asignadas al grupo "api".
|
*/

// Rutas API públicas
Route::get('/test', function () {
    return response()->json(['message' => 'API funcionando']);
});

// Rutas API protegidas (opcional)
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });