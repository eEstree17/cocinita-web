<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Mesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComandaController extends Controller
{
    public function index()
    {
        // Obtener todas las comandas (no solo pendientes/preparando/listo)
        $comandas = Pedido::with(['user', 'mesa', 'detalles.producto'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(9); // Agregar paginación de 9 por página
        
        return view('empleado.comandas.index', compact('comandas'));
    }

    public function create()
    {
        $mesas = Mesa::where('estado', 'libre')->get();
        $productos = Producto::where('disponible', true)->get();
        
        return view('empleado.comandas.create', compact('mesas', 'productos'));
    }

public function store(Request $request)
{
    $request->validate([
        'mesa_id' => 'required|exists:mesas,id',
        'productos' => 'required|array',
        'productos.*.id' => 'required|exists:productos,id',
        'productos.*.cantidad' => 'required|integer|min:1',
        'notas' => 'nullable|string',
    ]);

    // VALIDAR STOCK DE TODOS LOS PRODUCTOS
    foreach ($request->productos as $item) {
        $producto = Producto::find($item['id']);
        if ($producto->stock < $item['cantidad']) {
            return redirect()->back()->with('error', 
                "Stock insuficiente para '{$producto->nombre}'. Disponible: {$producto->stock}"
            )->withInput();
        }
    }

    // Crear pedido
    $pedido = Pedido::create([
        'user_id' => Auth::id(),
        'mesa_id' => $request->mesa_id,
        'tipo' => 'local',
        'estado' => 'pendiente',
        'subtotal' => 0,
        'impuesto' => 0,
        'total' => 0,
        'notas' => $request->notas,
    ]);

    $subtotal = 0;

    // Agregar productos y ACTUALIZAR STOCK
    foreach ($request->productos as $item) {
        $producto = Producto::find($item['id']);
        $subtotalItem = $producto->precio * $item['cantidad'];
        
        $pedido->detalles()->create([
            'producto_id' => $producto->id,
            'cantidad' => $item['cantidad'],
            'precio_unitario' => $producto->precio,
            'subtotal' => $subtotalItem,
            'notas' => $item['notas'] ?? null,
        ]);

        // RESTAR STOCK
        $producto->decrement('stock', $item['cantidad']);
        
        $subtotal += $subtotalItem;
    }

    // Actualizar totales
    $pedido->update([
        'subtotal' => $subtotal,
        'impuesto' => $subtotal * 0.16,
        'total' => $subtotal * 1.16,
    ]);

    // Actualizar estado de la mesa
    Mesa::where('id', $request->mesa_id)->update(['estado' => 'ocupada']);

    return redirect()->route('empleado.comandas.index')
        ->with('success', 'Comanda creada exitosamente');
}

    public function show($id)
    {
        $pedido = Pedido::with(['user', 'mesa', 'detalles.producto'])->findOrFail($id);
        return view('empleado.comandas.show', compact('pedido'));
    }

    public function edit($id)
    {
        $pedido = Pedido::with('detalles')->findOrFail($id);
        $productos = Producto::where('disponible', true)->get();
        
        return view('empleado.comandas.edit', compact('pedido', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);
        
        $request->validate([
            'productos' => 'required|array',
            'notas' => 'nullable|string',
        ]);

        // Eliminar detalles anteriores
        $pedido->detalles()->delete();

        $subtotal = 0;

        // Agregar nuevos detalles
        foreach ($request->productos as $item) {
            $producto = Producto::find($item['id']);
            $subtotalItem = $producto->precio * $item['cantidad'];
            
            $pedido->detalles()->create([
                'producto_id' => $producto->id,
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $producto->precio,
                'subtotal' => $subtotalItem,
                'notas' => $item['notas'] ?? null,
            ]);

            $subtotal += $subtotalItem;
        }

        // Actualizar totales
        $pedido->update([
            'subtotal' => $subtotal,
            'impuesto' => $subtotal * 0.16,
            'total' => $subtotal * 1.16,
            'notas' => $request->notas,
        ]);

        return redirect()->route('empleado.comandas.index')
            ->with('success', 'Comanda actualizada exitosamente');
    }

    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        
        // Liberar mesa si estaba ocupada
        if ($pedido->mesa_id) {
            Mesa::where('id', $pedido->mesa_id)->update(['estado' => 'libre']);
        }
        
        $pedido->detalles()->delete();
        $pedido->delete();

        return redirect()->route('empleado.comandas.index')
            ->with('success', 'Comanda eliminada exitosamente');
    }

    public function entregar($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->update([
            'estado' => 'entregado',
            'fecha_entrega' => now()
        ]);

        // Liberar mesa
        if ($pedido->mesa_id) {
            Mesa::where('id', $pedido->mesa_id)->update(['estado' => 'libre']);
        }

        return response()->json(['success' => true]);
    }

    public function cancelar($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->update(['estado' => 'cancelado']);

        // Liberar mesa
        if ($pedido->mesa_id) {
            Mesa::where('id', $pedido->mesa_id)->update(['estado' => 'libre']);
        }

        return response()->json(['success' => true]);
    }
}