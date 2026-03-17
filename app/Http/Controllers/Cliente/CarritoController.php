<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Carrito;
use App\Models\CarritoItem;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\DetallePedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = $this->getCarrito();
        return view('cliente.carrito', compact('carrito'));
    }

    public function agregar(Request $request, $productoId)
    {
        $producto = Producto::findOrFail($productoId);
        
        if (!$producto->disponible) {
            return response()->json(['error' => 'Producto no disponible'], 400);
        }

        $carrito = $this->getCarrito();
        
        $item = $carrito->items()->where('producto_id', $productoId)->first();
        
        if ($item) {
            $item->update([
                'cantidad' => $item->cantidad + ($request->cantidad ?? 1)
            ]);
        } else {
            $carrito->items()->create([
                'producto_id' => $productoId,
                'cantidad' => $request->cantidad ?? 1,
                'notas' => $request->notas,
                'modificadores' => $request->modificadores
            ]);
        }

        $carrito->load('items.producto');

        return response()->json([
            'success' => true,
            'mensaje' => 'Producto agregado al carrito',
            'cantidad' => $carrito->cantidad_items,
            'total' => $carrito->total_formateado
        ]);
    }

    public function actualizar(Request $request, $itemId)
    {
        $item = CarritoItem::findOrFail($itemId);
        
        $request->validate([
            'cantidad' => 'required|integer|min:1'
        ]);

        $item->update(['cantidad' => $request->cantidad]);

        $carrito = $item->carrito;

        return response()->json([
            'success' => true,
            'subtotal' => '$' . number_format($item->subtotal, 2),
            'total' => $carrito->total_formateado
        ]);
    }

    public function eliminar($itemId)
    {
        $item = CarritoItem::findOrFail($itemId);
        $item->delete();

        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $carrito = $this->getCarrito();

        if ($carrito->items->isEmpty()) {
            return redirect()->route('carrito')->with('error', 'El carrito está vacío');
        }

        $request->validate([
            'tipo' => 'required|in:local,domicilio,para_llevar',
            'direccion_entrega' => 'required_if:tipo,domicilio',
            'mesa_id' => 'required_if:tipo,local|exists:mesas,id',
            'notas' => 'nullable'
        ]);

        // Crear pedido
        $pedido = Pedido::create([
            'user_id' => Auth::id(),
            'mesa_id' => $request->mesa_id,
            'tipo' => $request->tipo,
            'estado' => 'pendiente',
            'subtotal' => $carrito->total,
            'impuesto' => $carrito->total * 0.16,
            'total' => $carrito->total * 1.16,
            'notas' => $request->notas,
            'direccion_entrega' => $request->direccion_entrega,
        ]);

        // Crear detalles
        foreach ($carrito->items as $item) {
            DetallePedido::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $item->producto_id,
                'cantidad' => $item->cantidad,
                'precio_unitario' => $item->producto->precio,
                'subtotal' => $item->producto->precio * $item->cantidad,
                'notas' => $item->notas,
                'modificadores' => $item->modificadores,
            ]);

            // Actualizar stock
            $item->producto->decrement('stock', $item->cantidad);
        }

        // Vaciar carrito
        $carrito->items()->delete();

        return redirect()->route('cliente.pedidos.show', $pedido->id)
            ->with('success', 'Pedido realizado exitosamente');
    }

    private function getCarrito()
    {
        if (Auth::check()) {
            $carrito = Carrito::firstOrCreate(
                ['user_id' => Auth::id()],
                ['session_id' => session()->getId()]
            );
        } else {
            $carrito = Carrito::firstOrCreate(
                ['session_id' => session()->getId()],
                ['user_id' => null]
            );
        }

        $carrito->load('items.producto');
        return $carrito;
    }
}