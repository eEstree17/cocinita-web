<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::where('user_id', Auth::id())
                    ->withCount('detalles')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        return view('cliente.pedidos.index', compact('pedidos'));
    }

    public function show($id)
    {
        $pedido = Pedido::where('user_id', Auth::id())
                    ->with(['detalles.producto', 'mesa'])
                    ->findOrFail($id);
        
        return view('cliente.pedidos.show', compact('pedido'));
    }

    public function cancelar($id)
    {
        $pedido = Pedido::where('user_id', Auth::id())
                    ->whereIn('estado', ['pendiente'])
                    ->findOrFail($id);
        
        $pedido->update(['estado' => 'cancelado']);

        return back()->with('success', 'Pedido cancelado exitosamente');
    }

    public function pagar(Request $request, $id)
    {
        $pedido = Pedido::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia'
        ]);
        
        $pedido->update([
            'metodo_pago' => $request->metodo_pago,
            'estado' => 'pagado'
        ]);
        
        return redirect()->route('cliente.pedidos.show', $pedido->id)
            ->with('success', 'Pago registrado exitosamente');
    }
}