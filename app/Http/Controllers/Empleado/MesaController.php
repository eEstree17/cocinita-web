<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::orderBy('codigo')->get();
        return view('empleado.mesas.index', compact('mesas'));
    }

    public function ocupar(Request $request, $id)
    {
        $mesa = Mesa::findOrFail($id);
        
        if ($mesa->estado != 'libre') {
            return response()->json(['error' => 'La mesa no está libre'], 400);
        }

        $request->validate([
            'numero_personas' => 'required|integer|min:1|max:' . $mesa->capacidad,
        ]);

        $mesa->update(['estado' => 'ocupada']);

        // Crear pedido para la mesa
        $pedido = Pedido::create([
            'user_id' => auth()->id(),
            'mesa_id' => $mesa->id,
            'tipo' => 'local',
            'estado' => 'pendiente',
            'subtotal' => 0,
            'impuesto' => 0,
            'total' => 0,
            'notas' => "Mesa ocupada por {$request->numero_personas} personas",
        ]);

        return response()->json([
            'success' => true,
            'mesa' => $mesa,
            'pedido_id' => $pedido->id
        ]);
    }

    public function liberar($id)
    {
        $mesa = Mesa::findOrFail($id);
        
        $pedidoActivo = $mesa->pedidoActivo;
        if ($pedidoActivo && $pedidoActivo->estado != 'entregado') {
            return response()->json(['error' => 'La mesa tiene un pedido activo'], 400);
        }

        $mesa->update(['estado' => 'libre']);

        return response()->json(['success' => true]);
    }

    public function estado($id)
    {
        $mesa = Mesa::findOrFail($id);
        return response()->json($mesa);
    }
}