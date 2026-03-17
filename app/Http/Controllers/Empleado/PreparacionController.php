<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\DetallePedido;
use Illuminate\Http\Request;

class PreparacionController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['detalles.producto', 'mesa'])
                    ->whereIn('estado', ['pendiente', 'preparando'])
                    ->orderBy('created_at', 'asc')
                    ->get();
        
        return view('empleado.preparacion.index', compact('pedidos'));
    }

    public function marcarListo($detalleId)
    {
        $detalle = DetallePedido::findOrFail($detalleId);
        $detalle->update(['estado' => 'listo']);

        // Verificar si todos los detalles del pedido están listos
        $pedido = $detalle->pedido;
        $todosListos = $pedido->detalles()->where('estado', '!=', 'listo')->count() === 0;
        
        if ($todosListos) {
            $pedido->update(['estado' => 'listo']);
        }

        return response()->json(['success' => true]);
    }
}