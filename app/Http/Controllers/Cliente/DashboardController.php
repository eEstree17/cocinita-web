<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Obtener pedidos recientes
        $pedidosRecientes = $user->pedidos()
                            ->withCount('detalles')
                            ->orderBy('created_at', 'desc')
                            ->limit(3)
                            ->get();
        
        // Contar pedidos totales
        $totalPedidos = $user->pedidos()->count();
        
        // Contar pedidos activos (pendiente o preparando)
        $pedidosActivos = $user->pedidos()
                            ->whereIn('estado', ['pendiente', 'preparando'])
                            ->count();
        
        // Buscar si hay un pedido activo (el más reciente no entregado)
        $pedidoActivo = $user->pedidos()
                        ->whereIn('estado', ['pendiente', 'preparando', 'listo'])
                        ->latest()
                        ->first();
        
        return view('cliente.dashboard', compact(
            'user', 
            'pedidosRecientes', 
            'totalPedidos', 
            'pedidosActivos',
            'pedidoActivo'
        ));
    }
}