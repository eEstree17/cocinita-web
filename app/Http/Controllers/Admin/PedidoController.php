<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pedido::with(['user', 'mesa']);

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        $pedidos = $query->orderBy('created_at', 'desc')->paginate(15);

        $estados = ['pendiente', 'preparando', 'listo', 'entregado', 'cancelado'];

        return view('admin.pedidos.index', compact('pedidos', 'estados'));
    }

    public function show($id)
    {
        $pedido = Pedido::with(['user', 'mesa', 'detalles.producto'])->findOrFail($id);
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function cambiarEstado(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $request->validate([
            'estado' => 'required|in:pendiente,preparando,listo,entregado,cancelado',
        ]);

        $pedido->update(['estado' => $request->estado]);

        if ($request->estado == 'entregado') {
            $pedido->update(['fecha_entrega' => now()]);
        }

        return response()->json(['success' => true]);
    }
}