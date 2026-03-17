<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Mesa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // =============================================
        // DATOS DE MESAS
        // =============================================
        $mesas = Mesa::all(); // Todas las mesas para el grid interactivo
        $mesasOcupadas = Mesa::where('estado', 'ocupada')->count();
        $mesasLibres = Mesa::where('estado', 'libre')->count();
        $totalMesas = Mesa::count();

        // =============================================
        // DATOS DE PEDIDOS
        // =============================================
        $pedidosPendientes = Pedido::whereIn('estado', ['pendiente', 'preparando'])->count();
        $enPreparacion = Pedido::where('estado', 'preparando')->count(); // Para la tarjeta específica
        $listos = Pedido::where('estado', 'listo')->count();
        
        // Últimos 5 pedidos para la lista
        $pedidosRecientes = Pedido::with(['user', 'mesa'])
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
        
        // =============================================
        // ENVIAR TODAS LAS VARIABLES A LA VISTA
        // =============================================
        return view('empleado.dashboard', compact(
            'mesas',
            'mesasOcupadas',
            'mesasLibres',
            'totalMesas',
            'pedidosPendientes',
            'enPreparacion',
            'listos',
            'pedidosRecientes'
        ));
    }
}